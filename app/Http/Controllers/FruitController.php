<?php

namespace App\Http\Controllers;

use App\Models\Fruit;
use App\Models\Category;
use App\Models\Supplier;

class FruitController extends Controller
{
    // Page 1: Show all fruits with category & supplier
    public function index()
    {
        $fruits = Fruit::with('category', 'supplier')->get();
        return view('fruits.index', compact('fruits'));
    }

    // Page 2: Show only categories
    public function categories()
    {
        $categories = Category::with('fruits')->get();
        return view('fruits.categories', compact('categories'));
    }

    // Page 3: Show only suppliers
    public function suppliers()
    {
        $suppliers = Supplier::with('fruit')->get();
        return view('fruits.suppliers', compact('suppliers'));
    }
}
