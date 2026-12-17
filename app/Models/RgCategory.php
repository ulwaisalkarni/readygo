<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RgCategory extends Model
{
    protected $table = 'rg_categories';
    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(RgItem::class, 'category_id');
    }
}