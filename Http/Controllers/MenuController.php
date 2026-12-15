<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        // Limit menu items per category (e.g., take 20 max) to prevent browser lag
        $categories = Category::with(['menuItems' => function($query) {
            $query->take(20); // Adjust this number if you want more or fewer items per category
        }])->get();

        // Passes data to resources/views/menu.blade.php
        return view('menu', compact('categories'));
    }
}