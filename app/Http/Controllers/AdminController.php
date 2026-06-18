<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category; // Tambahkan import Model Category
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        // Mengambil hitungan total data dari database
        $totalProducts = Product::count();
        $totalCategories = Category::count();

        // Mengambil hitungan data yang aktif saja sebagai info tambahan
        $activeProducts = Product::where('status', 'active')->count();
        $activeCategories = Category::where('is_active', true)->count();

        // Kirim semua variabel ke file blade dashboard
        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'activeProducts',
            'activeCategories'
        ));
    }
}
