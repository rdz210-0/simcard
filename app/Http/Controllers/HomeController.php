<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = \App\Models\Product::where('is_active', true)
            ->with('thumbnail')
            ->latest()
            ->take(4)
            ->get();

        return view('welcome', compact('products'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function about()
    {
        return view('about');
    }
}
