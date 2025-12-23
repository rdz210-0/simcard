<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Models\Product;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['media', 'thumbnail']);

        // 1. Search Filter
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('operator', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        // 2. Operator Filter
        if ($request->has('operators') && is_array($request->operators)) {
            $query->whereIn('operator', $request->operators);
        }

        // 3. Price Filter
        if ($request->has('price_min') && $request->price_min != '') {
            $query->where('base_price', '>=', $request->price_min);
        }
        if ($request->has('price_max') && $request->price_max != '') {
            $query->where('base_price', '<=', $request->price_max);
        }

        // 4. MOQ Filter
        if ($request->has('moq') && $request->moq != '') {
            $moq = $request->moq;
            if ($moq == '<50') {
                $query->where('min_order_default', '<', 50);
            } elseif ($moq == '50-100') {
                $query->whereBetween('min_order_default', [50, 100]);
            } elseif ($moq == '>100') {
                $query->where('min_order_default', '>', 100);
            }
        }

        // 5. Sort
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'lowest_price':
                    $query->orderBy('base_price', 'asc');
                    break;
                case 'highest_price':
                    $query->orderBy('base_price', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    // Paling Relevan (default) - bisa pakai ID atau sorting lain
                    $query->orderBy('id', 'desc');
                    break;
            }
        } else {
            $query->orderBy('id', 'desc');
        }

        $products = $query->get()->map(function ($product) {

            // Map Operator untuk styling
            $brand = $product->operator;
            $bg = 'bg-primary';
            if (str_contains($brand, 'Telkomsel'))
                $bg = 'bg-gradient-telkomsel';
            elseif (str_contains($brand, 'Indosat'))
                $bg = 'bg-gradient-indosat';
            elseif (str_contains($brand, 'XL'))
                $bg = 'bg-gradient-xl';
            elseif (str_contains($brand, 'Tri'))
                $bg = 'bg-gradient-tri';
            elseif (str_contains($brand, 'Smartfren'))
                $bg = 'bg-gradient-smartfren';

            return [
                'id' => $product->id,
                'brand' => $product->operator,
                'bg' => $bg,
                'tag' => null, // Bisa dilogikakan nanti (misal is_active)
                'category' => 'Internet Data', // Bisa diambil dari kolom lain
                'name' => $product->name,
                'price' => 'Rp ' . number_format($product->base_price, 0, ',', '.'),
                'old_price' => 'Harga Normal',
                'stock' => $product->stock,
                'min_order' => $product->min_order_default . 'pcs',
                'slug' => $product->slug,
                'image' => $product->thumbnail ? $product->thumbnail->file_path : null,
            ];
        });

        return view('catalog', compact('products'));
    }
    public function show($slug)
    {
        $product = Product::with(['media', 'thumbnail'])->where('slug', $slug)->firstOrFail();

        // Map operator info (similar logic to index, or moving to model accessor would be better)
        // For now, let's just pass the product and handle presentation in view or quick map here

        return view('products.show', compact('product'));
    }
}
