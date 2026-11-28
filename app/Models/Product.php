<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];

    public function college() { return $this->belongsTo(College::class); }
    public function sizes()   { return $this->hasMany(ProductSize::class); }
}