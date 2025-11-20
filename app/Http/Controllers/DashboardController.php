<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Pengarang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $bukuCount = Buku::count();
        $kategoriCount = KategoriBuku::count();
        $pengarangCount = Pengarang::count();
        $peminjamanCount = Peminjaman::count();

        return view('project.dashboard', compact('bukuCount', 'kategoriCount', 'pengarangCount', 'peminjamanCount'));
    }
}
