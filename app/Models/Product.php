<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'family', 'note', 'price', 'image', 'description', 'collection'
    ];
}
