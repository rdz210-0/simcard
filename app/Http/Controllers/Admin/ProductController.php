<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:products-view')->only('index');
        $this->middleware('permission:products-create')->only('create', 'store');
        $this->middleware('permission:products-edit')->only('edit', 'update');
        $this->middleware('permission:products-destroy')->only('destroy');
    }
    public function index(Request $request)
    {
        $query = Product::with('thumbnail');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('operator', 'like', "%{$search}%");
            });
        }

        // Filter by operator
        if ($request->filled('operator')) {
            $query->where('operator', $request->operator);
        }

        // Filter by status (based on stock)
        if ($request->filled('status')) {
            if ($request->status === 'tersedia') {
                $query->where('stock', '>', 50);
            } elseif ($request->status === 'menipis') {
                $query->whereBetween('stock', [1, 50]);
            } elseif ($request->status === 'habis') {
                $query->where('stock', 0);
            }
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(10);
        $operators = Product::distinct()->pluck('operator');

        return view('admin.products.index', compact('products', 'operators'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'operator' => 'required|string|max:100',
            'base_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_order_default' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . Str::random(5),
            'operator' => $request->operator,
            'base_price' => $request->base_price,
            'stock' => $request->stock,
            'min_order_default' => $request->min_order_default,
            'description' => $request->description,
        ]);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $path = $file->store('products', 'public');

            $media = ProductMedia::create([
                'product_id' => $product->id,
                'file_path' => '/storage/' . $path,
                'media_type' => 'image',
            ]);

            $product->update(['thumbnail_media_id' => $media->id]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return redirect()->route('admin.products.edit', $product);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'operator' => 'required|string|max:100',
            'base_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_order_default' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product->update([
            'name' => $request->name,
            'operator' => $request->operator,
            'base_price' => $request->base_price,
            'stock' => $request->stock,
            'min_order_default' => $request->min_order_default,
            'description' => $request->description,
        ]);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $path = $file->store('products', 'public');

            $media = ProductMedia::create([
                'product_id' => $product->id,
                'file_path' => '/storage/' . $path,
                'media_type' => 'image',
            ]);

            $product->update(['thumbnail_media_id' => $media->id]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }
}
