<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'is_admin']);
    }

    // List categories
    public function index()
    {
        $categories = Category::paginate(10);
        // $categories = Category::all();
        // dd($category);
        return view('categories.index', compact('categories'));
    }

    // Show create form
    public function create()
    {
        return view('categories.form', ['category' => new Category()]);
    }

    // Store new category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        // Audit log
        AuditLog::create([
            'admin_id' => Auth::id(),
            'model_changed' => 'Category',
            'action' => 'create',
            'changes' => $category->toArray(),
        ]);

        return redirect()->route('categories.index')->with('message', 'Category created successfully');
    }

    // Show edit form
    public function edit(Category $category)
    {
        return view('categories.form', compact('category'));
    }

    // Update category
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $before = $category->toArray();

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        // Audit log
        AuditLog::create([
            'admin_id' => Auth::id(),
            'model_changed' => 'Category',
            'action' => 'update',
            'changes' => ['before' => $before, 'after' => $category->toArray()],
        ]);

        return redirect()->route('categories.index')->with('message', 'Category updated successfully');
    }

    // Delete category
    public function destroy(Category $category)
    {
        $before = $category->toArray();
        $category->delete();

        AuditLog::create([
            'admin_id' => Auth::id(),
            'model_changed' => 'Category',
            'action' => 'delete',
            'changes' => $before,
        ]);

        return redirect()->route('categories.index')->with('message', 'Category deleted successfully');
    }
}
