<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RgHistory extends Model
{
    protected $table = 'rg_histories';
    protected $guarded = [];
    protected $casts = [
        'is_complete' => 'boolean',
        'completed_at' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(RgCategory::class, 'category_id');
    }
}