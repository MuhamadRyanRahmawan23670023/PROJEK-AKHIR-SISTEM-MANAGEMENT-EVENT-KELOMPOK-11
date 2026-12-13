<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('events')->latest()->get();
        return view('admin.category', compact('categories'));
    }

    public function create()
    {
        return view('admin.categorycreate');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|min:3',
        ]);

        Category::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.category')->with(['success' => 'Data Kategori Berhasil Disimpan']);
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categoryedit', compact('category'));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'name' => 'required|min:3',
        ]);

        $category = Category::findOrFail($id);

        $category->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.category')->with(['success' => 'Data Kategori Berhasil Diubah']);
    }

    public function destroy(string $id): RedirectResponse
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.category')->with(['success' => 'Data Kategori Berhasil Dihapus']);
    }
}