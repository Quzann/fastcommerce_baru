<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class MarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('seller');

        // Fitur Pencarian Nama
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Fitur Filter Kategori
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $produks = $query->latest()->get();
        $categories = Product::select('category')->distinct()->pluck('category');

        return view('marketplace', compact('produks', 'categories'));
    }
}