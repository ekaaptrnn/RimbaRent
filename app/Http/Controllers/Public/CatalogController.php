<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $selectedCategory = $request->query('kategori');
        $search = $request->query('cari');

        $query = Equipment::where('is_active', true)->with('category');

        if (!empty($selectedCategory)) {
            $query->where('category_id', $selectedCategory);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $equipments = $query->paginate(12)->withQueryString();

        return view('public.catalog.index', compact('equipments', 'categories', 'selectedCategory', 'search'));
    }

    public function show(string $id)
    {
        $equipment = Equipment::with('category')->where('is_active', true)->findOrFail($id);

        $related = Equipment::where('is_active', true)
            ->where('category_id', $equipment->category_id)
            ->where('id', '!=', $id)
            ->take(3)
            ->get();

        return view('public.catalog.show', compact('equipment', 'related'));
    }
}
