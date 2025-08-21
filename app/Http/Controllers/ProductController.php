<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // List products with filters
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('featured')) {
            $query->where('featured', true);
        }

        $products = $query->paginate(10);
        $categories = Category::all();
// dd('hello');
        return view('products.index', compact('products', 'categories'));
    }

    // Show Add/Edit form
    public function create()
    {
        $categories = Category::all();
        return view('products.form', ['product' => new Product(), 'categories' => $categories]);
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.form', compact('product', 'categories'));
    }

    // Store new product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'stock_count' => 'required|integer',
            'status' => 'required|in:active,inactive',
            'featured' => 'boolean',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
        
        $images = [];
        if($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $images[] = $img->store('products','public');
            }
        }
        
        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'stock_count' => $request->stock_count,
            'status' => $request->status,
            'featured' => $request->has('featured'),
            'images' => $images,
        ]);
        
        // dd('products');
        // Audit Log
        AuditLog::create([
            'admin_id' => Auth::id(),
            'model_changed' => 'Product',
            'action' => 'create',
            'changes' => $product->toArray(),
        ]);

        return redirect()->route('products.index')->with('message', 'Product added');
    }

    // Update existing product
    public function update(Request $request, Product $product)
    {
        $before = $product->toArray();

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'stock_count' => 'required|integer',
            'status' => 'required|in:active,inactive',
            'featured' => 'boolean',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $images = $product->images ?? [];
        if($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $images[] = $img->store('products','public');
            }
        }

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'stock_count' => $request->stock_count,
            'status' => $request->status,
            'featured' => $request->has('featured'),
            'images' => $images,
        ]);

        AuditLog::create([
            'admin_id' => Auth::id(),
            'model_changed' => 'Product',
            'action' => 'update',
            'changes' => ['before' => $before, 'after' => $product->toArray()],
        ]);

        return redirect()->route('products.index')->with('message', 'Product updated');
    }

    // Delete product
    public function destroy(Product $product)
    {
        // dd('delete');
        // dd($product->all());
        $before = $product->toArray();
        $product->delete();

        AuditLog::create([
            'admin_id' => Auth::id(),
            'model_changed' => 'Product',
            'action' => 'delete',
            'changes' => $before,
        ]);

        return redirect()->route('products.index')->with('message', 'Product deleted');
    }

    // Bulk update
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
            'action' => 'required|string',
            'value' => 'required',
        ]);

        $products = Product::whereIn('id', $request->products)->get();

        foreach ($products as $product) {
            $before = $product->toArray();
            switch ($request->action) {
                case 'update_price':
                    $product->price = $request->value;
                    break;
                case 'update_stock':
                    $product->stock_count = $request->value;
                    break;
                case 'update_status':
                    $product->status = $request->value;
                    break;
            }
            $product->save();

            AuditLog::create([
                'admin_id' => Auth::id(),
                'model_changed' => 'Product',
                'action' => 'update',
                'changes' => ['before' => $before, 'after' => $product->toArray()],
            ]);
        }

        return redirect()->route('products.index')->with('message', 'Bulk update completed');
    }

    // Import products via CSV
    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $file = fopen($request->file('csv_file'), 'r');
        $header = fgetcsv($file);

        $rows = [];
        while (($data = fgetcsv($file)) !== FALSE) {
            $rows[] = array_combine($header, $data);
        }
        fclose($file);

        DB::transaction(function() use ($rows) {
            foreach ($rows as $row) {
                // Auto-create category if missing
                $category = Category::firstOrCreate(['name' => $row['category']], [
                    'slug' => Str::slug($row['category']),
                ]);

                $product = Product::updateOrCreate(
                    ['name' => $row['name'], 'category_id' => $category->id],
                    [
                        'description' => $row['description'] ?? '',
                        'price' => $row['price'] ?? 0,
                        'stock_count' => $row['stock_count'] ?? 0,
                        'status' => $row['status'] ?? 'active',
                        'featured' => $row['featured'] ?? false,
                        'images' => [],
                    ]
                );

                AuditLog::create([
                    'admin_id' => Auth::id(),
                    'model_changed' => 'Product',
                    'action' => 'import',
                    'changes' => $product->toArray(),
                ]);
            }
        });

        return redirect()->route('products.index')->with('message', 'CSV import completed');
    }
}
