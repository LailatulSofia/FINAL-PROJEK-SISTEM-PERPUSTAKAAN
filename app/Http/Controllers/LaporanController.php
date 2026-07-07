<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Anggota;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
 
class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['anggota', 'buku']);
 
        // Filter berdasarkan tanggal
        if ($request->filled('dari')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->sampai);
        }
 
        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
 
        // Filter berdasarkan anggota
        if ($request->filled('anggota_id')) {
            $query->where('anggota_id', $request->anggota_id);
        }
 
        $transaksis = $query->latest()->get();
 
        // Statistik ringkasan
        $summary = [
            'total'          => $transaksis->count(),
            'dipinjam'       => $transaksis->where('status', 'Dipinjam')->count(),
            'dikembalikan'   => $transaksis->where('status', 'Dikembalikan')->count(),
            'total_denda'    => $transaksis->sum('denda'),
        ];
 
        $anggotas = Anggota::orderBy('nama')->get();
 
        return view('laporan.index', compact('transaksis', 'summary', 'anggotas'));
    }

    public function laporan(Request $request)
    {
        $query = Transaksi::with(['anggota', 'buku']);

        // Filter tanggal
        if ($request->tanggal_awal && $request->tanggal_akhir) {
            $query->whereBetween('tanggal_pinjam', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        // Filter status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter anggota
        if ($request->anggota_id) {
            $query->where('anggota_id', $request->anggota_id);
        }

        $transaksis = $query->latest()->get();

        $anggotas = Anggota::orderBy('nama')->get();
        $totalTransaksi = $transaksis->count();
        $totalDenda = 0;

        foreach ($transaksis as $transaksi) {
            if ($transaksi->status == 'Dikembalikan') {
                $totalDenda += $transaksi->denda;
            } else {

                if (now()->greaterThan($transaksi->tanggal_kembali)) {
                    $hari = $transaksi->tanggal_kembali
                                ->copy()
                                ->startOfDay()
                                ->diffInDays(now()->startOfDay());

                    $totalDenda += $hari * 5000;
                }
            }
        }

        return view('laporan.index', compact(
            'transaksis',
            'anggotas',
            'totalTransaksi',
            'totalDenda'
        ));
    }
    
    public function exportPdf(Request $request)
    {
        $query = Transaksi::with(['anggota', 'buku']);

        // Filter tanggal
        if ($request->tanggal_awal && $request->tanggal_akhir) {
            $query->whereBetween('tanggal_pinjam', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        // Filter status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter anggota
        if ($request->anggota_id) {
            $query->where('anggota_id', $request->anggota_id);
        }

        $transaksis = $query->latest()->get();
        $totalDenda = 0;

        foreach ($transaksis as $transaksi) {
            if ($transaksi->status == 'Dikembalikan') {
                $totalDenda += $transaksi->denda;
            } else {

                if (now()->greaterThan($transaksi->tanggal_kembali)) {
                    $hari = $transaksi->tanggal_kembali
                        ->copy()
                        ->startOfDay()
                        ->diffInDays(now()->startOfDay());

                    $totalDenda += $hari * 5000;
                }
            }
        }

        $pdf = Pdf::loadView('transaksi.pdf', compact(
            'transaksis',
            'totalDenda'
        ));
        return $pdf->download('laporan-transaksi.pdf');
    }
}