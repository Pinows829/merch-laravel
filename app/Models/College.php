<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class College extends Model
{
    protected $guarded = [];

    public function products() { return $this->hasMany(Product::class); }
    public function users()    { return $this->hasMany(User::class); }
}