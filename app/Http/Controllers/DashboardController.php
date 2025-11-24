<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Pengarang;
use App\Models\Peminjaman;
use Akaunting\Apexcharts\Chart;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $bukuCount = Buku::count();
        $kategoriCount = KategoriBuku::count();
        $pengarangCount = Pengarang::count();
        $peminjamanCount = Peminjaman::count();

        $chart = new Chart('bar', 'apexcharts');
        $chart->setTitle('Data Buku per Kategori');
        $chart->setSubtitle('Jumlah Buku berdasarkan Kategori');
        $chart->setLabels(KategoriBuku::pluck('nama_kategori')->toArray());
        $chart->setDataset('Income by Category', 'donut', [1907, 1923]);

        return view('project.dashboard', compact('bukuCount', 'kategoriCount', 'pengarangCount', 'peminjamanCount', 'chart'));
    }
}
