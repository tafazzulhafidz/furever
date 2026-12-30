<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Animal; // Pastikan Model Animal di-import
use Illuminate\Support\Facades\DB; // Pastikan DB facade di-import

class DashboardController extends Controller
{
    public function index()
    {
        // Query untuk mengelompokkan hewan berdasarkan spesies (kategori) dan menghitung jumlahnya
        $speciesCounts = Animal::select('species', DB::raw('count(*) as total'))
                               ->groupBy('species')
                               ->get();

        // Kirim datanya ke view
        return view('admin.dashboard', compact('speciesCounts'));
    }
}