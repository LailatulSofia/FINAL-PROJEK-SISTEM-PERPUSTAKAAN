<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;
use App\Models\Buku;
use App\Models\Kategori;
use App\Rules\KodeBukuFormat;
use Illuminate\Http\Request;
use App\Exports\BukuExport;
use Maatwebsite\Excel\Facades\Excel;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua data buku dari database
        $bukus = Buku::latest()->get();
        
        // Statistik untuk card
        $totalBuku = Buku::count();
        $bukuTersedia = Buku::where('stok', '>', 0)->count();
        $bukuHabis = Buku::where('stok', 0)->count();
        
        // Return view dengan data
        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBukuRequest $request)
    {
        $kategori = Kategori::find($request->kategori);
        $namaKategori = $kategori ? $kategori->nama_kategori : '';

        $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string',
            'kode_buku' => ['required', new KodeBukuFormat()],
            'kategori' => 'required',
            'tahun_terbit' => 'required|integer',
            'harga' => 'required|numeric',
            
            // Validasi Bersyarat 1: Jika kategori Programming, bahasa harus Inggris
            'bahasa' => [
                'required',
                function ($attribute, $value, $fail) use ($namaKategori) {
                    if (strtolower($namaKategori) === 'programming' && strtolower($value) !== 'inggris') {
                        $fail('Jika kategori adalah Programming, field bahasa harus diisi Inggris.');
                    }
                }
            ],
            
            // Validasi Bersyarat 2: Jika tahun terbit < 2000, stok maksimal 5
            'stok' => [
                'required',
                'integer',
                'min:0',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->tahun_terbit < 2000 && $value > 5) {
                        $fail('Buku terbitan di bawah tahun 2000 stoknya maksimal adalah 5.');
                    }
                }
            ],
        ], [
            // Custom Error Messages Indonesia
            'judul.required' => 'Judul buku wajib diisi.',
            'pengarang.required' => 'Nama pengarang wajib diisi.',
            'kode_buku.required' => 'Kode buku tidak boleh kosong.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'harga.required' => 'Harga buku wajib diisi.',
            'bahasa.required' => 'Bahasa buku wajib diisi.',
            'stok.required' => 'Jumlah stok wajib diisi.',
        ]);

        try {
            // Create buku baru dengan validated data
            Buku::create($request->validated());
            
            // Redirect dengan success message
            return redirect()->route('buku.index')
                            ->with('success', 'Buku berhasil ditambahkan!');
                            
        } catch (\Exception $e) {
            // Redirect dengan error message jika gagal
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Gagal menambahkan buku: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Find buku by ID, throw 404 if not found
        $buku = Buku::findOrFail($id);
        
        // Return view detail buku
        return view('buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBukuRequest $request, string $id)
    {
        try {
            $buku = Buku::findOrFail($id);
            
            // Update buku dengan validated data
            $buku->update($request->validated());
            
            // Redirect dengan success message
            return redirect()->route('buku.show', $buku->id)
                            ->with('success', 'Buku berhasil diupdate!');
                            
        } catch (\Exception $e) {
            // Redirect dengan error message jika gagal
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Gagal mengupdate buku: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $buku = Buku::findOrFail($id);
            $judulBuku = $buku->judul;
            
            // Delete buku
            $buku->delete();
            
            // Redirect dengan success message
            return redirect()->route('buku.index')
                            ->with('success', "Buku '{$judulBuku}' berhasil dihapus!");
                            
        } catch (\Exception $e) {
            // Redirect dengan error message jika gagal
            return redirect()->back()
                            ->with('error', 'Gagal menghapus buku: ' . $e->getMessage());
        }
    }

    public function filterKategori($kategori)
    {
        $bukus = Buku::where('kategori', $kategori)->latest()->get();
        
        $totalBuku = $bukus->count();
        $bukuTersedia = $bukus->where('stok', '>', 0)->count();
        $bukuHabis = $bukus->where('stok', 0)->count();
        
        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis',
            'kategori'
        ));
    }

    public function search(Request $request)
    {
        $query = Buku::query();

        // Filter keyword (judul, pengarang, penerbit)
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;

            $query->where(function ($q) use ($keyword) {
                $q->where('judul', 'like', '%' . $keyword . '%')
                ->orWhere('pengarang', 'like', '%' . $keyword . '%')
                ->orWhere('penerbit', 'like', '%' . $keyword . '%');
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter tahun
        if ($request->filled('tahun')) {
            $query->where('tahun_terbit', $request->tahun);
        }

        // Filter status stok
        if ($request->filled('status')) {
            if ($request->status == 'tersedia') {
                $query->where('stok', '>', 0);
            } elseif ($request->status == 'habis') {
                $query->where('stok', 0);
            }
        }

        // Ambil hasil filter
        $bukus = $query->latest()->get();

        // Statistik berdasarkan hasil filter
        $totalBuku = $bukus->count();
        $bukuTersedia = $bukus->where('stok', '>', 0)->count();
        $bukuHabis = $bukus->where('stok', 0)->count();

        return view('buku.index', compact(
            'bukus',
            'totalBuku',
            'bukuTersedia',
            'bukuHabis'
        ));
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->buku_ids;
        Buku::whereIn('id', $ids)->delete();
        return redirect()->route('buku.index')
                        ->with('success', count($ids) . ' buku berhasil dihapus!');
    }

    public function export()
    {
        return Excel::download(
            new BukuExport,
            'buku_' . date('Y-m-d_His') . '.xlsx'
        );
    }
    
    // public function export()
    // {
    //     $bukus = Buku::all();
        
    //     $filename = 'buku_' . date('Y-m-d_His') . '.csv';
    //     $headers = [
    //         'Content-Type' => 'text/csv',
    //         'Content-Disposition' => 'attachment; filename="' . $filename . '"',
    //     ];
        
    //     $callback = function() use ($bukus) {
    //         $file = fopen('php://output', 'w');
            
    //         // Header CSV
    //         fputcsv($file, [
    //             'Kode Buku', 'Judul', 'Kategori', 'Pengarang', 
    //             'Penerbit', 'Tahun', 'ISBN', 'Harga', 'Stok'
    //         ]);
            
    //         // Data
    //         foreach ($bukus as $buku) {
    //             fputcsv($file, [
    //                 $buku->kode_buku,
    //                 $buku->judul,
    //                 $buku->kategori,
    //                 $buku->pengarang,
    //                 $buku->penerbit,
    //                 $buku->tahun_terbit,
    //                 $buku->isbn,
    //                 $buku->harga,
    //                 $buku->stok,
    //             ]);
    //         }
            
    //         fclose($file);
    //     };
        
    //     return response()->stream($callback, 200, $headers);
    // }
}