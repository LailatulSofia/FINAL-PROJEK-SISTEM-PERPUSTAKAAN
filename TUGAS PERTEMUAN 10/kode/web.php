<?php

use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\PerpustakaanController;
use App\Models\Anggota;
use App\Models\Buku;

Route::get('/', function () {
    return view('welcome');
});
 
Route::get('/buku', function () {
    $bukus = Buku::all();

    $html = '<h1>Daftar Buku</h1>';
    $html .= '<table border="1" cellpadding="10">';
    $html .= '
        <tr>
            <th>ID</th>
            <th>Kode</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>';

    foreach ($bukus as $buku) {
        $html .= '
        <tr>
            <td>'.$buku->id.'</td>
            <td>'.$buku->kode_buku.'</td>
            <td>'.$buku->judul.'</td>
            <td>'.$buku->kategori.'</td>
            <td>'.$buku->harga_format.'</td>
            <td>'.$buku->stok.'</td>
            <td><a href="/buku/'.$buku->id.'">Detail</a></td>
        </tr>';
    }

    $html .= '</table>';

    return $html;
});

// Route test koneksi database
Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        $dbName = DB::connection()->getDatabaseName();
        
        return "Koneksi database berhasil!<br />Database: <strong>{$dbName}</strong>";
    } catch (\Exception $e) {
        return "Koneksi database gagal!<br />Error: " . $e->getMessage();
    }
});

// route menggunakan controller
Route::get('/perpustakaan', [PerpustakaanController::class, 'index']);
Route::get('/buku/{id}', [PerpustakaanController::class, 'show']);
Route::get('/about', [PerpustakaanController::class, 'about']);

// Route::get('/anggota', function () {

//     $anggota_list = [
//         [
//             'id' => 1,
//             'kode' => 'AGT-001',
//             'nama' => 'Budi Santoso',
//             'email' => 'budi@email.com',
//             'telepon' => '081234567890',
//             'alamat' => 'Jakarta',
//             'status' => 'Aktif'
//         ],
//         [
//             'id' => 2,
//             'kode' => 'AGT-002',
//             'nama' => 'Siti Aminah',
//             'email' => 'siti@email.com',
//             'telepon' => '081234567891',
//             'alamat' => 'Bandung',
//             'status' => 'Aktif'
//         ],
//         [
//             'id' => 3,
//             'kode' => 'AGT-003',
//             'nama' => 'Andi Saputra',
//             'email' => 'andi@email.com',
//             'telepon' => '081234567892',
//             'alamat' => 'Surabaya',
//             'status' => 'Aktif'
//         ],
//         [
//             'id' => 4,
//             'kode' => 'AGT-004',
//             'nama' => 'Dewi Lestari',
//             'email' => 'dewi@email.com',
//             'telepon' => '081234567893',
//             'alamat' => 'Semarang',
//             'status' => 'Nonaktif'
//         ],
//         [
//             'id' => 5,
//             'kode' => 'AGT-005',
//             'nama' => 'Rizky Pratama',
//             'email' => 'rizky@email.com',
//             'telepon' => '081234567894',
//             'alamat' => 'Yogyakarta',
//             'status' => 'Aktif'
//         ],
//     ];

//     return view('anggota.index', compact('anggota_list'));
// });

// Route::get('/anggota/{id}', function ($id) {

//     $anggota_list = [
//         [
//             'id' => 1,
//             'kode' => 'AGT-001',
//             'nama' => 'Budi Santoso',
//             'email' => 'budi@email.com',
//             'telepon' => '081234567890',
//             'alamat' => 'Jakarta',
//             'status' => 'Aktif'
//         ],
//         [
//             'id' => 2,
//             'kode' => 'AGT-002',
//             'nama' => 'Siti Aminah',
//             'email' => 'siti@email.com',
//             'telepon' => '081234567891',
//             'alamat' => 'Bandung',
//             'status' => 'Aktif'
//         ],
//         [
//             'id' => 3,
//             'kode' => 'AGT-003',
//             'nama' => 'Andi Saputra',
//             'email' => 'andi@email.com',
//             'telepon' => '081234567892',
//             'alamat' => 'Surabaya',
//             'status' => 'Aktif'
//         ],
//         [
//             'id' => 4,
//             'kode' => 'AGT-004',
//             'nama' => 'Dewi Lestari',
//             'email' => 'dewi@email.com',
//             'telepon' => '081234567893',
//             'alamat' => 'Semarang',
//             'status' => 'Nonaktif'
//         ],
//         [
//             'id' => 5,
//             'kode' => 'AGT-005',
//             'nama' => 'Rizky Pratama',
//             'email' => 'rizky@email.com',
//             'telepon' => '081234567894',
//             'alamat' => 'Yogyakarta',
//             'status' => 'Aktif'
//         ],
//     ];

//     $anggota = collect($anggota_list)->firstWhere('id', $id);

//     return view('anggota.show', compact('anggota'));
// });

Route::get('/hello', function () {
    return 'Hello dari Laravel!';
});

Route::get('/info', function () {
    return '<h1>Sistem Perpustakaan</h1><p>Selamat datang!</p>';
});

// Route::get('/buku', function () {
//     return [
//         'judul' => 'Laravel Programming',
//         'pengarang' => 'John Doe',
//         'harga' => 150000
//     ];
// });

Route::get('/kategori', [KategoriController::class, 'index']);
Route::get('/kategori/{id}', [KategoriController::class, 'show']);
Route::get('/kategori/search/{keyword}', [KategoriController::class, 'search']);

// Route dg parameter required
// Dikomentari karena sudah menggunakan controller
// Route::get('/buku/{id}', function ($id) {
//     return "Detail buku dengan ID: " . $id;
// });

// // Route dg parameter optional
// Route::get('/kategori/{nama?}', function ($nama = 'Semua Kategori') {
//     return "Menampilkan kategori: " . $nama;
// });

// // Route dg multiple parameters
// Route::get('/search/{kategori}/{keyword}', function ($kategori, $keyword) {
//     return "Cari buku kategori: $kategori dengan keyword: $keyword";
// });

// named route
// Route::get('/perpustakaan', function () {
//     return 'Halaman Perpustakaan';
// })->name('perpus.home');

// gunakan named route
// Route::get('/test-route', function () {
//     $url = route('perpus.home');
//     return "URL perpustakaan: " . $url;
// });

// Dikomentari karena sudah menggunakan controller
// Route::get('/perpustakaan', function () {
//     // data untuk dikirim ke view
//     $nama_sistem = "Sistem Perpustakaan Laravel";
//     $versi = "12.x";
//     $total_buku = 5;

//     $buku_list = [
//         [
//             'judul' => 'Pemrograman PHP',
//             'pengarang' => 'Budi Raharjo',
//             'harga' => 75000,
//             'stok' => 10
//         ],
//         [
//             'judul' => 'Laravel Framework',
//             'pengarang' => 'Andi Nugroho',
//             'harga' => 125000,
//             'stok' => 5
//         ],
//         [
//             'judul' => 'MySQL Database',
//             'pengarang' => 'Siti Aminah',
//             'harga' => 95000,
//             'stok' => 0
//         ],
//         [
//             'judul' => 'Web Design',
//             'pengarang' => 'Dedi Santoso',
//             'harga' => 85000,
//             'stok' => 8
//         ],
//         [
//             'judul' => 'JavaScript Modern',
//             'pengarang' => 'Rina Wijaya',
//             'harga' => 80000,
//             'stok' => 12
//         ]
//     ];

//     return view('perpustakaan.index', compact(
//         'nama_sistem',
//         'versi',
//         'total_buku',
//         'buku_list'
//     ));
// });

Route::get('/test-accessor-scope', function () {
    // Load Bootstrap agar badge tampil indah saat dicek dosen
    $html = '
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <div class="container mt-5">
        <h1 class="mb-4 text-center fw-bold text-primary">Testing Accessor & Scope</h1>
        <hr class="mb-5">';
    
    // 1. Buku dengan status_stok_badge & tahun_label
    $html .= '<h3 class="text-secondary fw-semibold">1. Semua Buku (Dengan Accessor Badge & Label)</h3>';
    $html .= '<table class="table table-bordered table-striped mb-4"><thead class="table-dark"><tr><th>Judul</th><th>Stok</th><th>Status Stok</th><th>Tahun</th><th>Label Tahun</th></tr></thead><tbody>';
    foreach (Buku::all() as $buku) {
        $html .= "<tr><td>{$buku->judul}</td><td>{$buku->stok}</td><td>{$buku->status_stok_badge}</td><td>{$buku->tahun_terbit}</td><td><span class='badge bg-dark'>{$buku->tahun_label}</span></td></tr>";
    }
    $html .= '</tbody></table>';

    // 2. Buku Terbaru (Scope)
    $html .= '<h3 class="text-secondary fw-semibold">2. Buku Terbaru (Scope tahun_terbit >= 2024)</h3><ul>';
    foreach (Buku::terbaru()->get() as $buku) {
        $html .= "<li>{$buku->judul} ({$buku->tahun_terbit})</li>";
    }
    $html .= '</ul><div class="mb-4"></div>';

    // 3. Buku Stok Menipis (Scope)
    $html .= '<h3 class="text-secondary fw-semibold">3. Buku Stok Menipis (Scope stok < 5)</h3><ul>';
    foreach (Buku::stokMenipis()->get() as $buku) {
        $html .= "<li>{$buku->judul} (Sisa Stok: {$buku->stok})</li>";
    }
    $html .= '</ul><div class="mb-4"></div><hr class="my-5">';

    // 4. Anggota dengan status_badge & kategori_usia
    $html .= '<h3 class="text-secondary fw-semibold">4. Semua Anggota (Dengan Accessor Status & Usia)</h3>';
    $html .= '<table class="table table-bordered table-striped mb-4"><thead class="table-info"><tr><th>Nama</th><th>Status</th><th>Umur</th><th>Kategori Usia</th></tr></thead><tbody>';
    foreach (Anggota::all() as $agt) {
        $html .= "<tr><td>{$agt->nama}</td><td>{$agt->status_badge}</td><td>{$agt->umur} Tahun</td><td><span class='badge bg-primary'>{$agt->kategori_usia}</span></td></tr>";
    }
    $html .= '</tbody></table>';

    // 5. Anggota Terdaftar Bulan Ini (Scope)
    $html .= '<h3 class="text-secondary fw-semibold">5. Anggota Terdaftar Bulan Ini (Scope)</h3><ul>';
    foreach (Anggota::terdaftarBulanIni()->get() as $agt) {
        $html .= "<li>{$agt->nama} (Terdaftar: {$agt->tanggal_daftar->format('Y-m-d')})</li>";
    }
    $html .= '</ul></div>';
    
    return $html;
});