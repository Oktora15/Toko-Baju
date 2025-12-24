<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $umkmCount = \App\Models\Umkm::count();
        $productCount = \App\Models\Product::count();
        $categoryCount = \App\Models\Category::count();

        return view('admin.dashboard', compact('umkmCount', 'productCount', 'categoryCount'));
    }
}
