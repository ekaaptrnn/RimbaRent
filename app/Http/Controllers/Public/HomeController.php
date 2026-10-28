<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Package;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['equipment' => function ($q) {
            $q->where('is_active', true);
        }])->get();

        $featuredPackages = Package::where('is_active', true)
            ->with(['items.equipment'])
            ->take(3)
            ->get();

        $featuredEquipments = Equipment::where('is_active', true)
            ->with('category')
            ->take(6)
            ->get();

        $recentArticles = Article::whereNotNull('published_at')
            ->with('author')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        return view('public.home', compact('categories', 'featuredPackages', 'featuredEquipments', 'recentArticles'));
    }
}
