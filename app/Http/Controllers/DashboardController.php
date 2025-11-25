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
        // ======= KARTU =======
        $bukuCount = Buku::count();
        $kategoriCount = KategoriBuku::count();
        $pengarangCount = Pengarang::count();
        $peminjamanCount = Peminjaman::count();

        // ======= PEMINJAMAN PER BULAN =======
        $peminjamanBulanan = Peminjaman::selectRaw('MONTH(tanggal_peminjaman) as bulan, COUNT(*) as total')
            ->whereYear('tanggal_peminjaman', date('Y'))
            ->groupBy('bulan')
            ->pluck('total', 'bulan')
            ->toArray();
        // Isi 12 bulan
        $dataChart = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataChart[] = $peminjamanBulanan[$i] ?? 0;
        }

        // ======= CHART =======
        $chart = new Chart;
        $chart->setType('area')
            ->setHeight(350)
            ->setTitle('Statistik Peminjaman Buku')
            ->setLabels([
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ])
            ->setDataset('Total Peminjaman', 'area', $dataChart);

        return view('project.dashboard', compact(
            'bukuCount',
            'kategoriCount',
            'pengarangCount',
            'peminjamanCount',
            'chart'
        ));
    }
}
