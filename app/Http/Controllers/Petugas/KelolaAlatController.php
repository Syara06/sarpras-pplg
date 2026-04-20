<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Tool;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KelolaAlatController extends Controller
{
    public function index()
    {
        $tools = Tool::with('category')->paginate(10);
        return view('petugas.tool-stock.index', compact('tools'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('petugas.tool-stock.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:tools,code',
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'stok_baik' => 'required|integer|min:0',
            'stok_perbaikan' => 'required|integer|min:0',
            'stok_rusak' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validasi foto
        ]);

        $validated['stock'] = $validated['stok_baik'];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('tools', 'public');
            $validated['image'] = $path;
        }

        Tool::create($validated);

        return redirect()->route('petugas.tool-stock.index')
            ->with('success', 'Alat berhasil ditambahkan!');
    }

    public function edit(Tool $toolStockLog) // Tetap pakai nama variabel lama agar tidak perlu ubah banyak di Blade
    {
        $categories = Category::all();
        return view('petugas.tool-stock.edit', compact('toolStockLog', 'categories'));
    }

    public function update(Request $request, Tool $toolStockLog)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:tools,code,' . $toolStockLog->id,
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'stok_baik' => 'required|integer|min:0',
            'stok_perbaikan' => 'required|integer|min:0',
            'stok_rusak' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $validated['stock'] = $validated['stok_baik'];

        if ($request->hasFile('image')) {
            // Hapus foto lama kalau ada biar nggak menuhin storage
            if ($toolStockLog->image) {
                Storage::disk('public')->delete($toolStockLog->image);
            }
            
            $path = $request->file('image')->store('tools', 'public');
            $validated['image'] = $path;
        }

        $toolStockLog->update($validated);

        return redirect()->route('petugas.tool-stock.index')
            ->with('success', 'Alat berhasil diperbarui!');
    }

    public function destroy(Tool $toolStockLog)
    {
        if ($toolStockLog->image) {
            Storage::disk('public')->delete($toolStockLog->image);
        }

        $toolStockLog->delete();

        return redirect()->route('petugas.tool-stock.index')
            ->with('success', 'Alat berhasil dihapus!');
    }
}