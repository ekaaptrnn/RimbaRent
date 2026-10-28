<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Package;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::where('is_active', true)
            ->with(['items.equipment'])
            ->get();

        return view('public.packages.index', compact('packages'));
    }
}
