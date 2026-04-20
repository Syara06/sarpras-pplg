<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ToolController extends Controller
{
    /**
     * Display a listing of all tools.
     */
    public function index()
    {
        $tools = Tool::with('category')->paginate(10);
        return view('admin.tools.index', [
            'tools' => $tools,
        ]);
    }

    /**
     * Show the form for creating a new tool.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.tools.create', compact('categories'));
    }

    /**
     * Store a newly created tool in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:tools,code',
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'stok_baik' => 'required|integer|min:0',
            'stok_diperbaiki' => 'required|integer|min:0',
            'stok_rusak' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('tools', 'public');
            $validated['image'] = $path;
        }

        Tool::create($validated);

        return redirect()->route('admin.tools.index')->with('success', 'Alat berhasil ditambahkan!');
    }

    /**
     * Display the specified tool.
     */
    public function show(Tool $tool)
    {
        return view('admin.tools.show', ['tool' => $tool]);
    }

    /**
     * Show the form for editing the specified tool.
     */
    public function edit(Tool $tool)
    {
        $categories = Category::all();
        return view('admin.tools.edit', compact('tool', 'categories'));
    }

    /**
     * Update the specified tool in database.
     */
    public function update(Request $request, Tool $tool)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:tools,code,' . $tool->id,
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'stok_baik' => 'required|integer|min:0',
            'stok_diperbaiki' => 'required|integer|min:0',
            'stok_rusak' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('image')) {
            if ($tool->image) {
                Storage::disk('public')->delete($tool->image);
            }
            $path = $request->file('image')->store('tools', 'public');
            $validated['image'] = $path;
        }

        $tool->update($validated);

        return redirect()->route('admin.tools.index')->with('success', 'Alat berhasil diperbarui!');
    }

    /**
     * Remove the specified tool from database.
     */
    public function destroy(Tool $tool)
    {
        $tool->delete();
        return redirect()->route('admin.tools.index')->with('success', 'Alat berhasil dihapus!');
    }

    /**
     * Remove tool from a category (nullify category_id).
     */
    public function removeFromCategory(Tool $tool)
    {
        $tool->update(['category_id' => null]);
        return redirect()->back()->with('success', 'Alat berhasil dihapus dari kategori!');
    }
}