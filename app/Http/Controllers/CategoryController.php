<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with('tools')->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tools = Tool::with('category')->get();
        return view('admin.categories.create', compact('tools'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:categories,name',
            'tools' => 'nullable|array',
            'tools.*' => 'exists:tools,id',
        ]);

        $category = Category::create(['name' => $validated['name']]);

        // Assign selected tools to this category
        if (!empty($validated['tools'])) {
            Tool::whereIn('id', $validated['tools'])->update(['category_id' => $category->id]);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $assignedTools = $category->tools()->pluck('id')->toArray();
        $availableTools = Tool::with('category')->get();

        return view('admin.categories.edit', compact('category', 'availableTools', 'assignedTools'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $category->load('tools'); 
        
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:categories,name,' . $category->id,
            'tools' => 'nullable|array',
            'tools.*' => 'exists:tools,id',
        ]);

        $category->update(['name' => $validated['name']]);

        // Remove all tools from this category first
        $category->tools()->update(['category_id' => null]);

        // Assign selected tools to this category
        if (!empty($validated['tools'])) {
            Tool::whereIn('id', $validated['tools'])->update(['category_id' => $category->id]);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // Remove category from all tools
        $category->tools()->update(['category_id' => null]);
        
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
