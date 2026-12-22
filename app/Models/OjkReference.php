<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OjkReference extends Model
{
    use HasFactory;

    protected $table = 'dss_ojk_references';

    protected $fillable = [
        'brand_name',
        'company_name',
        'ojk_status',
        'category',
        'website',
        'contact_info',
        'description',
        'suggested_c1',
        'suggested_c2',
        'suggested_c3',
        'suggested_c4',
        'source_note',
    ];

    protected $casts = [
        'suggested_c1' => 'integer',
        'suggested_c2' => 'integer',
        'suggested_c3' => 'integer',
        'suggested_c4' => 'integer',
    ];
}
