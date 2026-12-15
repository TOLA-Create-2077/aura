<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    // Add this line to allow mass assignment
    protected $fillable = ['name', 'slug'];

    // If you already have relationships like menuItems, keep them below:
    public function menuItems()
    {
        return $this->hasMany(MenuItem::class, 'category_id');
    }
}