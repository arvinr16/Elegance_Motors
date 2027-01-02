<?php

namespace App\Services;

use App\Models\OjkReference;
use RuntimeException;
use ZipArchive;

class OjkSpreadsheetService
{
    /**
     * Baca file Excel (.xlsx) atau CSV (.csv/.txt) dan ubah menjadi daftar preview terstruktur
     * untuk halaman Master Asuransi (mendukung format file OJK asli maupun template Elegance Motors).
     *
     * @return array<string, mixed>
     */
    public function parseFile(string $filePath, string $extension, string $originalName): array
    {
        $ext = mb_strtolower(trim($extension));

        if ($ext === 'xlsx') {
            $rawRows = $this->readXlsxRows($filePath);
        } elseif (in_array($ext, ['csv', 'txt'], true)) {
            $rawRows = $this->readCsvRows($filePath);
        } else {
            throw new RuntimeException('Format file tidak didukung. Gunakan file Excel (.xlsx) atau CSV (.csv).');
        }

        if (count($rawRows) < 2) {
            throw new RuntimeException('File tidak memiliki baris header dan data yang cukup untuk diimpor.');
        }

        // Deteksi baris header otomatis (file Excel OJK asli sering punya 2-6 baris judul di atas)
        [$headerRowIndex, $headers] = $this->detectHeaderRow($rawRows);
        $colMap = $this->mapColumns($headers);

        if ($colMap['name'] === null && $colMap['company'] === null) {
            throw new RuntimeException(
                'Kolom nama perusahaan tidak terdeteksi. Pastikan file memiliki kolom seperti "Nama Perusahaan", "Nama Merek", atau gunakan Template Excel yang tersedia.'
            );
        }

        // Siapkan peta data Master Asuransi eksisting untuk deteksi anti-duplikat
        $existingMasters = OjkReference::query()->get();
        $existingByBrand = [];
        $existingByCompany = [];
        foreach ($existingMasters as $m) {
            $existingByBrand[mb_strtolower(trim($m->brand_name))] = $m;
            $existingByCompany[mb_strtolower(trim($m->company_name))] = $m;
        }

        $parsedRows = [];
        $seenBrands = [];
        $newCount = 0;
        $updateCount = 0;
        $skippedEmpty = 0;

        for ($i = $headerRowIndex + 1; $i < count($rawRows); $i++) {
            $cols = $rawRows[$i];
            if (!is_array($cols)) {
                continue;
            }

            $rawBrand = $colMap['name'] !== null ? trim((string) ($cols[$colMap['name']] ?? '')) : '';
            $rawCompany = $colMap['company'] !== null ? trim((string) ($cols[$colMap['company']] ?? '')) : '';

            if ($rawBrand === '' && $rawCompany === '') {
                $skippedEmpty++;
                continue;
            }

            // Lewati baris catatan footer/sumber khas file Excel OJK
            $checkLine = mb_strtolower($rawBrand !== '' ? $rawBrand : $rawCompany);
            if (
                str_starts_with($checkLine, 'sumber:') ||
                str_starts_with($checkLine, 'catatan:') ||
                str_starts_with($checkLine, 'total ') ||
                str_starts_with($checkLine, 'jumlah ')
            ) {
                $skippedEmpty++;
                continue;
            }

            $companyName = $rawCompany !== '' ? $rawCompany : $rawBrand;
            $brandName = $rawBrand !== '' ? $rawBrand : $this->deriveBrandFromCompany($companyName);

            if ($brandName === '') {
                $skippedEmpty++;
                continue;
            }

            $brandKey = mb_strtolower($brandName);
            $companyKey = mb_strtolower($companyName);

            // Hindari baris duplikat di dalam file Excel yang sama
            if (isset($seenBrands[$brandKey])) {
                continue;
            }
            $seenBrands[$brandKey] = true;

            $existing = $existingByBrand[$brandKey] ?? $existingByCompany[$companyKey] ?? null;
            $status = $existing ? 'update' : 'new';

            // Jika file OJK mentah tidak memiliki kolom Nama Merek terpisah, pertahankan nama merek Master yang sudah ada
            if ($existing && $rawBrand === '') {
                $brandName = $existing->brand_name;
            }

            $ojkStatus = $colMap['ojk_status'] !== null ? trim((string) ($cols[$colMap['ojk_status']] ?? '')) : '';
            $category = $colMap['category'] !== null ? trim((string) ($cols[$colMap['category']] ?? '')) : '';
            $contact = $colMap['contact'] !== null ? trim((string) ($cols[$colMap['contact']] ?? '')) : '';
            $address = $colMap['address'] !== null ? trim((string) ($cols[$colMap['address']] ?? '')) : '';
            $website = $colMap['website'] !== null ? trim((string) ($cols[$colMap['website']] ?? '')) : '';
            $description = $colMap['description'] !== null ? trim((string) ($cols[$colMap['description']] ?? '')) : '';

            if ($contact === '' && $address !== '') {
                $contact = mb_substr($address, 0, 150);
            }
            if ($description === '' && $address !== '') {
                $description = 'Perusahaan asuransi umum berizin OJK. Alamat: ' . mb_substr($address, 0, 220);
            }

            $c1 = $this->parseOptionalScore($colMap['c1'] !== null ? ($cols[$colMap['c1']] ?? null) : null);
            $c2 = $this->parseOptionalScore($colMap['c2'] !== null ? ($cols[$colMap['c2']] ?? null) : null);
            $c3 = $this->parseOptionalScore($colMap['c3'] !== null ? ($cols[$colMap['c3']] ?? null) : null);
            $c4 = $this->parseOptionalScore($colMap['c4'] !== null ? ($cols[$colMap['c4']] ?? null) : null);
            $hasFileScores = ($c1 !== null || $c2 !== null || $c3 !== null || $c4 !== null);

            // Jika data lama diperbarui dari Excel OJK mentah tanpa kolom skor, pertahankan skor lama yang sudah dikurasi
            $finalC1 = $c1 ?? ($existing?->suggested_c1 ?? 3);
            $finalC2 = $c2 ?? ($existing?->suggested_c2 ?? 3);
            $finalC3 = $c3 ?? ($existing?->suggested_c3 ?? 3);
            $finalC4 = $c4 ?? ($existing?->suggested_c4 ?? 3);

            if ($status === 'new') {
                $newCount++;
            } else {
                $updateCount++;
            }

            $parsedRows[] = [
                'row_index' => count($parsedRows),
                'status' => $status,
                'existing_id' => $existing?->id,
                'brand_name' => mb_substr($brandName, 0, 120),
                'company_name' => mb_substr($companyName, 0, 180),
                'ojk_status' => mb_substr($ojkStatus !== '' ? $ojkStatus : ($existing?->ojk_status ?: 'Terdaftar & Diawasi OJK — Asuransi Umum'), 0, 140),
                'category' => mb_substr($category !== '' ? $category : ($existing?->category ?: 'Asuransi Umum'), 0, 60),
                'contact_info' => mb_substr($contact !== '' ? $contact : ($existing?->contact_info ?? ''), 0, 150),
                'website' => mb_substr($website !== '' ? $website : ($existing?->website ?? ''), 0, 180),
                'description' => mb_substr($description !== '' ? $description : ($existing?->description ?? ''), 0, 1000),
                'c1' => $finalC1,
                'c2' => $finalC2,
                'c3' => $finalC3,
                'c4' => $finalC4,
                'has_file_scores' => $hasFileScores,
            ];
        }

        if (empty($parsedRows)) {
            throw new RuntimeException('Tidak ditemukan baris data perusahaan asuransi yang valid di dalam file.');
        }

        return [
            'filename' => $originalName,
            'extension' => strtoupper($ext),
            'header_row_number' => $headerRowIndex + 1,
            'detected_headers' => array_values(array_filter(array_map('trim', $headers))),
            'total_rows' => count($parsedRows),
            'new_count' => $newCount,
            'update_count' => $updateCount,
            'skipped_empty' => $skippedEmpty,
            'rows' => $parsedRows,
        ];
    }

    /**
     * Buat file Template Excel (.xlsx) murni tanpa dependency eksternal menggunakan ZipArchive.
     */
    public function createTemplateXlsx(): string
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi PHP ZipArchive tidak aktif pada server ini.');
        }

        $rows = [
            [
                'Nama Merek',
                'Nama Perusahaan (PT)',
                'Status / Nomor Izin OJK',
                'Kategori',
                'Kontak / Telepon',
                'Website',
                'Deskripsi Singkat',
                'C1',
                'C2',
                'C3',
                'C4',
            ],
            [
                'BCA Insurance',
                'PT Asuransi Umum BCA',
                'Terdaftar & Diawasi OJK — Asuransi Umum',
                'Asuransi Umum',
                'Halo BCA 1 500 888',
                'https://www.bcainsurance.co.id',
                'Anak usaha Bank BCA dengan layanan klaim terintegrasi dan jaringan bengkel rekanan luas.',
                4,
                5,
                3,
                4,
            ],
            [
                'Sompo Insurance',
                'PT Sompo Insurance Indonesia',
                'Terdaftar & Diawasi OJK — Asuransi Umum',
                'Asuransi Umum',
                '1 4051 • customer@sompo.co.id',
                'https://www.sompo.co.id',
                'Produk AutoFirst dengan standar perbaikan bengkel rekanan rapi dan proses klaim transparan.',
                4,
                4,
                3,
                4,
            ],
            [
                'Tokio Marine Indonesia',
                'PT Asuransi Tokio Marine Indonesia',
                'Terdaftar & Diawasi OJK — Asuransi Umum',
                'Asuransi Umum',
                '(021) 572 8888',
                'https://www.tokiomarine.com/id',
                'Jaringan global Jepang dengan reputasi persetujuan klaim kendaraan premium yang sangat baik.',
                5,
                5,
                2,
                4,
            ],
        ];

        $tmpFile = tempnam(sys_get_temp_dir(), 'em_ojk_tpl_') . '.xlsx';
        $zip = new ZipArchive();
        if ($zip->open($tmpFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat file template Excel (.xlsx).');
        }

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>');

        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');

        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Master Asuransi OJK" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>');

        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE23644"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '</cellXfs>'
            . '</styleSheet>');

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols>'
            . '<col min="1" max="1" width="24" customWidth="1"/>'
            . '<col min="2" max="2" width="34" customWidth="1"/>'
            . '<col min="3" max="3" width="38" customWidth="1"/>'
            . '<col min="4" max="4" width="16" customWidth="1"/>'
            . '<col min="5" max="5" width="26" customWidth="1"/>'
            . '<col min="6" max="6" width="28" customWidth="1"/>'
            . '<col min="7" max="7" width="46" customWidth="1"/>'
            . '<col min="8" max="11" width="8" customWidth="1"/>'
            . '</cols>'
            . '<sheetData>';

        foreach ($rows as $rIdx => $row) {
            $rowNum = $rIdx + 1;
            $sheetXml .= '<row r="' . $rowNum . '">';
            foreach ($row as $cIdx => $val) {
                $colLetter = $this->indexToColLetter($cIdx);
                $cellRef = $colLetter . $rowNum;
                $styleAttr = $rIdx === 0 ? ' s="1"' : '';
                if (is_int($val) || is_float($val)) {
                    $sheetXml .= '<c r="' . $cellRef . '"' . $styleAttr . '><v>' . $val . '</v></c>';
                } else {
                    $escaped = htmlspecialchars((string) $val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                    $sheetXml .= '<c r="' . $cellRef . '" t="inlineStr"' . $styleAttr . '><is><t>' . $escaped . '</t></is></c>';
                }
            }
            $sheetXml .= '</row>';
        }

        $sheetXml .= '</sheetData></worksheet>';
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        return $tmpFile;
    }

    /**
     * Baca baris dari file .xlsx (Office Open XML) memakai ZipArchive + SimpleXML bawaan PHP.
     *
     * @return array<int, array<int, string>>
     */
    private function readXlsxRows(string $filePath): array
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('Server PHP belum mengaktifkan ekstensi ZipArchive untuk membaca file .xlsx. Gunakan format .csv sebagai alternatif.');
        }

        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new RuntimeException('File Excel (.xlsx) tidak valid atau rusak. Pastikan file disimpan dalam format Excel Workbook (.xlsx).');
        }

        try {
            // 1. Baca Shared Strings jika ada
            $sharedStrings = [];
            $sharedXmlRaw = $zip->getFromName('xl/sharedStrings.xml');
            if ($sharedXmlRaw !== false) {
                $sst = @simplexml_load_string($sharedXmlRaw);
                if ($sst !== false) {
                    $sst->registerXPathNamespace('s', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                    foreach ($sst->si as $si) {
                        $text = '';
                        if (isset($si->t)) {
                            $text = (string) $si->t;
                        } elseif (isset($si->r)) {
                            foreach ($si->r as $run) {
                                $text .= (string) $run->t;
                            }
                        }
                        $sharedStrings[] = $text;
                    }
                }
            }

            // 2. Temukan path sheet pertama dari workbook.xml
            $sheetPath = 'xl/worksheets/sheet1.xml';
            $wbXmlRaw = $zip->getFromName('xl/workbook.xml');
            $relsXmlRaw = $zip->getFromName('xl/_rels/workbook.xml.rels');
            if ($wbXmlRaw !== false && $relsXmlRaw !== false) {
                $wb = @simplexml_load_string($wbXmlRaw);
                $rels = @simplexml_load_string($relsXmlRaw);
                if ($wb !== false && $rels !== false && isset($wb->sheets->sheet[0])) {
                    $rAttrs = $wb->sheets->sheet[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                    $relId = isset($rAttrs['id']) ? (string) $rAttrs['id'] : null;
                    if ($relId) {
                        foreach ($rels->Relationship as $rel) {
                            if ((string) $rel['Id'] === $relId) {
                                $target = ltrim((string) $rel['Target'], '/');
                                $sheetPath = str_starts_with($target, 'xl/') ? $target : ('xl/' . $target);
                                break;
                            }
                        }
                    }
                }
            }

            $sheetXmlRaw = $zip->getFromName($sheetPath);
            if ($sheetXmlRaw === false) {
                throw new RuntimeException('Worksheet utama tidak ditemukan di dalam file Excel (.xlsx).');
            }

            $sheet = @simplexml_load_string($sheetXmlRaw);
            if ($sheet === false || !isset($sheet->sheetData)) {
                throw new RuntimeException('Isi worksheet Excel (.xlsx) tidak dapat dibaca.');
            }

            $rows = [];
            foreach ($sheet->sheetData->row as $rowNode) {
                $rowArr = [];
                $maxCol = -1;
                foreach ($rowNode->c as $cell) {
                    $ref = (string) $cell['r'];
                    $colIdx = $ref !== '' ? $this->colRefToIndex($ref) : ($maxCol + 1);
                    $type = (string) $cell['t'];

                    $value = '';
                    if ($type === 's') {
                        $idx = (int) ((string) $cell->v);
                        $value = $sharedStrings[$idx] ?? '';
                    } elseif ($type === 'inlineStr') {
                        if (isset($cell->is->t)) {
                            $value = (string) $cell->is->t;
                        } elseif (isset($cell->is->r)) {
                            foreach ($cell->is->r as $run) {
                                $value .= (string) $run->t;
                            }
                        }
                    } elseif ($type === 'b') {
                        $value = ((string) $cell->v) === '1' ? '1' : '0';
                    } else {
                        $value = (string) $cell->v;
                    }

                    $rowArr[$colIdx] = trim($value);
                    if ($colIdx > $maxCol) {
                        $maxCol = $colIdx;
                    }
                }

                if ($maxCol >= 0) {
                    $dense = [];
                    for ($c = 0; $c <= $maxCol; $c++) {
                        $dense[$c] = $rowArr[$c] ?? '';
                    }
                    $rows[] = $dense;
                }
            }

            return $rows;
        } finally {
            $zip->close();
        }
    }

    /**
     * Baca baris dari file CSV (mendukung koma maupun titik koma khas Excel Indonesia).
     *
     * @return array<int, array<int, string>>
     */
    private function readCsvRows(string $filePath): array
    {
        $rawContent = file_get_contents($filePath);
        if ($rawContent === false || trim($rawContent) === '') {
            throw new RuntimeException('File CSV kosong atau tidak dapat dibaca.');
        }

        $rawContent = preg_replace('/^\xEF\xBB\xBF/', '', $rawContent);
        $lines = preg_split('/\r\n|\r|\n/', trim($rawContent));
        if (!$lines) {
            return [];
        }

        // Deteksi pemisah ; vs , dari 5 baris pertama yang tidak kosong
        $sample = implode("\n", array_slice($lines, 0, 5));
        $delimiter = substr_count($sample, ';') > substr_count($sample, ',') ? ';' : ',';

        $rows = [];
        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }
            $rows[] = array_map(fn ($v) => trim((string) $v), str_getcsv($line, $delimiter));
        }

        return $rows;
    }

    /**
     * Cari baris header pada 15 baris pertama (menangani baris kop/judul di Excel OJK asli).
     *
     * @param  array<int, array<int, string>>  $rows
     * @return array{0: int, 1: array<int, string>}
     */
    private function detectHeaderRow(array $rows): array
    {
        $bestIdx = 0;
        $bestScore = -1;
        $limit = min(15, count($rows));

        $keywords = [
            'nama perusahaan', 'nama_perusahaan', 'nama merek', 'nama_merek', 'brand', 'company',
            'perusahaan', 'asuransi', 'nama', 'ojk', 'izin', 'kategori', 'alamat', 'telepon',
            'kontak', 'website', 'deskripsi', 'c1', 'c2', 'c3', 'c4',
        ];

        for ($i = 0; $i < $limit; $i++) {
            $score = 0;
            foreach ($rows[$i] as $cell) {
                $norm = mb_strtolower(trim($cell));
                if ($norm === '' || mb_strlen($norm) > 60) {
                    continue;
                }
                foreach ($keywords as $kw) {
                    if ($norm === $kw || str_contains($norm, $kw)) {
                        $score++;
                        break;
                    }
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestIdx = $i;
            }
        }

        return [$bestIdx, $rows[$bestIdx]];
    }

    /**
     * Petakan indeks kolom dari berbagai variasi nama header Excel OJK & Template kita.
     *
     * @param  array<int, string>  $headers
     * @return array<string, int|null>
     */
    private function mapColumns(array $headers): array
    {
        $map = [
            'name' => null,
            'company' => null,
            'ojk_status' => null,
            'category' => null,
            'contact' => null,
            'address' => null,
            'website' => null,
            'description' => null,
            'c1' => null,
            'c2' => null,
            'c3' => null,
            'c4' => null,
        ];

        foreach ($headers as $idx => $rawHeader) {
            $h = mb_strtolower(trim(preg_replace('/\s+/', ' ', $rawHeader)));
            $hSlug = str_replace([' ', '-', '/', '(', ')'], '_', $h);

            if ($map['name'] === null && (
                str_contains($h, 'nama merek') ||
                str_contains($h, 'brand') ||
                $hSlug === 'merek' ||
                $hSlug === 'nama_asuransi' ||
                $hSlug === 'nama'
            )) {
                $map['name'] = $idx;
                continue;
            }

            if ($map['company'] === null && (
                str_contains($h, 'nama perusahaan') ||
                str_contains($h, 'badan usaha') ||
                str_contains($h, 'company') ||
                str_contains($h, 'perusahaan') ||
                str_contains($h, 'pelaku usaha') ||
                str_contains($h, 'nama lembaga') ||
                $hSlug === 'nama_perusahaan' ||
                $hSlug === 'name'
            )) {
                $map['company'] = $idx;
                continue;
            }

            if ($map['ojk_status'] === null && (
                str_contains($h, 'izin') ||
                str_contains($h, 'ojk') ||
                str_contains($h, 'kep-') ||
                str_contains($h, 'legalitas') ||
                str_contains($h, 'nomor sk')
            )) {
                $map['ojk_status'] = $idx;
                continue;
            }

            if ($map['category'] === null && (str_contains($h, 'kategori') || str_contains($h, 'jenis') || str_contains($h, 'sektor'))) {
                $map['category'] = $idx;
                continue;
            }

            if ($map['contact'] === null && (
                str_contains($h, 'kontak') ||
                str_contains($h, 'telepon') ||
                str_contains($h, 'telp') ||
                str_contains($h, 'phone') ||
                str_contains($h, 'call center') ||
                str_contains($h, 'email')
            )) {
                $map['contact'] = $idx;
                continue;
            }

            if ($map['address'] === null && (str_contains($h, 'alamat') || str_contains($h, 'address'))) {
                $map['address'] = $idx;
                continue;
            }

            if ($map['website'] === null && (str_contains($h, 'website') || str_contains($h, 'situs') || str_contains($h, 'url'))) {
                $map['website'] = $idx;
                continue;
            }

            if ($map['description'] === null && (str_contains($h, 'deskripsi') || str_contains($h, 'keterangan') || str_contains($h, 'profil') || str_contains($h, 'catatan'))) {
                $map['description'] = $idx;
                continue;
            }

            foreach (['c1', 'c2', 'c3', 'c4'] as $code) {
                if ($map[$code] === null && (
                    $h === $code ||
                    str_starts_with($h, $code . ' ') ||
                    str_starts_with($hSlug, $code . '_') ||
                    str_ends_with($hSlug, '_' . $code)
                )) {
                    $map[$code] = $idx;
                    break;
                }
            }
        }

        return $map;
    }

    private function deriveBrandFromCompany(string $company): string
    {
        $clean = trim(preg_replace('/^\s*PT\.?\s+/i', '', $company));
        $clean = trim(preg_replace('/\s*\(Persero\)\s*$/i', '', $clean));
        $clean = trim(preg_replace('/\s+Tbk\.?\s*$/i', '', $clean));

        return $clean !== '' ? $clean : trim($company);
    }

    private function parseOptionalScore(mixed $value): ?int
    {
        if ($value === null) {
            return null;
        }
        $str = trim((string) $value);
        if ($str === '' || !is_numeric($str)) {
            return null;
        }

        return max(1, min(5, (int) round((float) $str)));
    }

    private function colRefToIndex(string $cellRef): int
    {
        $letters = preg_replace('/[^A-Z]/i', '', strtoupper($cellRef));
        $idx = 0;
        $len = strlen($letters);
        for ($i = 0; $i < $len; $i++) {
            $idx = $idx * 26 + (ord($letters[$i]) - ord('A') + 1);
        }
        return max(0, $idx - 1);
    }

    private function indexToColLetter(int $index): string
    {
        $letter = '';
        $index++;
        while ($index > 0) {
            $rem = ($index - 1) % 26;
            $letter = chr(65 + $rem) . $letter;
            $index = intdiv($index - 1, 26);
        }
        return $letter;
    }
}
