<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name','brand', 'price', 'description', 'image', 'stock'];

    public function variants()
    {
        return $this->hasMany('App\\Models\\ProductVariant');
    }
}