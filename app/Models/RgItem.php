<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RgItem extends Model
{
    protected $table = 'rg_items';
    protected $guarded = [];
    protected $casts = [
        'is_checked' => 'boolean',
        'is_essential' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(RgCategory::class, 'category_id');
    }
}