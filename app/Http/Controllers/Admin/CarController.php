<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarType;
use App\Models\Brand;
use App\Models\CarImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::with(['brand', 'primaryImage', 'carType'])->latest()->paginate(12);
        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        $brands = Brand::orderBy('name')->get();
        $carTypes = Schema::hasTable('car_types') ? CarType::orderBy('code')->get() : collect();
        return view('admin.cars.create', compact('brands', 'carTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'brand_id'        => 'required|exists:brands,id',
            'car_type_id'     => 'nullable|exists:car_types,id',
            'name'            => 'required|string|max:150',
            'price'           => 'required|numeric|min:0',
            'year'            => 'required|integer|min:1990|max:' . date('Y'),
            'description'     => 'required|string',
            'status'          => 'required|in:available,sold',
            'transmission'    => 'nullable|string|max:40',
            'fuel_type'       => 'nullable|string|max:40',
            'seats'           => 'nullable|integer|min:1|max:20',
            'engine_capacity' => 'nullable|string|max:50',
            'short_specs'     => 'nullable|string|max:255',
            'mileage'         => 'nullable|integer|min:0',
            'gallery'         => 'nullable|array|max:6',
            'gallery.*'       => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'primary_index'   => 'nullable|integer|min:0|max:5',
        ]);

        $baseSlug = Str::slug($data['name'] . '-' . $data['year']);
        $slug = $baseSlug;
        $counter = 2;
        while (Car::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }
        $data['slug'] = $slug;

        $car = Car::create($data);

        $galleryFiles = $request->file('gallery') ?? [];
        $primaryIndex = (int) ($data['primary_index'] ?? 0);

        foreach ($galleryFiles as $index => $file) {
            CarImage::create([
                'car_id'     => $car->id,
                'image'      => $file->store('cars/gallery', 'public'),
                'is_primary' => ($index === $primaryIndex) ? 1 : 0,
                'sort_order' => $index,
            ]);
        }

        session()->flash('success', 'Mobil berhasil ditambahkan dan terhubung dengan katalog Sistem Pakar!');
        return redirect()->route('admin.cars.index');
    }

    public function edit(Car $car)
    {
        $brands = Brand::orderBy('name')->get();
        $carTypes = Schema::hasTable('car_types') ? CarType::orderBy('code')->get() : collect();
        $car->load('images');
        return view('admin.cars.edit', compact('car', 'brands', 'carTypes'));
    }

    public function update(Request $request, Car $car)
    {
        try {
            $data = $request->validate([
                'brand_id'        => 'required|exists:brands,id',
                'car_type_id'     => 'nullable|exists:car_types,id',
                'name'            => 'required|string|max:150',
                'price'           => 'required|numeric|min:0',
                'year'            => 'required|integer|min:1990|max:' . date('Y'),
                'description'     => 'required|string',
                'status'          => 'required|in:available,sold',
                'transmission'    => 'nullable|string|max:40',
                'fuel_type'       => 'nullable|string|max:40',
                'seats'           => 'nullable|integer|min:1|max:20',
                'engine_capacity' => 'nullable|string|max:50',
                'short_specs'     => 'nullable|string|max:255',
                'mileage'         => 'nullable|integer|min:0',
                'gallery'         => 'nullable|array|max:6',
                'gallery.*'       => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);

            $baseSlug = Str::slug($data['name'] . '-' . $data['year']);
            $slug = $baseSlug;
            $counter = 2;
            while (Car::where('slug', $slug)->where('id', '!=', $car->id)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $data['slug'] = $slug;
            unset($data['gallery']);

            $car->update($data);

            $galleryFiles = $request->file('gallery') ?? [];
            $currentCount = $car->images()->count();

            foreach ($galleryFiles as $index => $file) {
                if ($currentCount + $index >= 6) break;

                CarImage::create([
                    'car_id'     => $car->id,
                    'image'      => $file->store('cars/gallery', 'public'),
                    'is_primary' => ($currentCount === 0 && $index === 0) ? 1 : 0,
                    'sort_order' => $currentCount + $index,
                ]);
            }

            return redirect()->route('admin.cars.index')
                ->with('success', 'Data mobil berhasil diperbarui!');
        } catch (\Exception $e) {
            Log::error('UPDATE ERROR: ' . $e->getMessage());

            return back()
                ->with('error', 'Gagal update: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Car $car)
    {
        foreach ($car->images as $img) {
            if ($img->image) {
                Storage::disk('public')->delete($img->image);
            }
            $img->delete();
        }

        $car->delete();
        return redirect()->route('admin.cars.index')
            ->with('success', 'Mobil berhasil dihapus!');
    }

    public function setPrimary(CarImage $image)
    {
        $carId = $image->car_id;
        $targetId = $image->id;

        $allImages = CarImage::where('car_id', $carId)->get();

        foreach ($allImages as $img) {
            $img->is_primary = ($img->id == $targetId) ? 1 : 0;
            $img->save();
        }

        return back()->with('success', 'Foto utama berhasil diubah!');
    }

    public function deleteImage(CarImage $image)
    {
        $wasPrimary = $image->is_primary;
        $carId = $image->car_id;

        if ($image->image) {
            Storage::disk('public')->delete($image->image);
        }

        $image->delete();

        if ($wasPrimary) {
            $firstImage = CarImage::where('car_id', $carId)
                ->orderBy('sort_order')
                ->first();

            if ($firstImage) {
                $firstImage->is_primary = 1;
                $firstImage->save();
            }
        }

        return back()->with('success', 'Foto berhasil dihapus!');
    }
}
