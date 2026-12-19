<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fact extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'category',
        'label',
        'description',
        'step_number',
        'input_type',
        'sort_order',
    ];

    protected $casts = [
        'step_number' => 'integer',
        'sort_order' => 'integer',
    ];

    public function rules(): BelongsToMany
    {
        return $this->belongsToMany(Rule::class, 'rule_facts');
    }
}
