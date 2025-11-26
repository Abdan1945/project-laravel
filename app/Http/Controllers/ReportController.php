<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use PDF;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->from;
        $to   = $request->to;

        // Query dasar + eager loading
        $query = Peminjaman::with(['bukus', 'bukus.pengarangs', 'bukus.kategoriBuku']);

        // Filter bulan jika diinput
        if ($from && $to) {
            $startDate = $from;
            $endDate   = $to;

            $query->whereBetween('tanggal_peminjaman', [$startDate, $endDate]);
        }

        // Ambil data
        $peminjaman = $query->orderBy('tanggal_peminjaman', 'DESC')->get();

        Alert::
        return view('project.reports.index', compact('peminjaman'));
    }

    public function cetak_pdf(Request $request)
    {
        // Agar PDF ikut filter
        $from = $request->from;
        $to   = $request->to;

        $query = Peminjaman::with(['bukus', 'bukus.pengarangs', 'bukus.kategoriBuku']);

        if ($from && $to) {
            $startDate = $from;
            $endDate   = $to;
            $query->whereBetween('tanggal_peminjaman', [$startDate, $endDate]);
        }

        $peminjaman = $query->get();

        $pdf = PDF::loadView('project.reports.peminjaman_pdf', [
            'peminjaman' => $peminjaman
        ]);

        return $pdf->stream();
    }
}
