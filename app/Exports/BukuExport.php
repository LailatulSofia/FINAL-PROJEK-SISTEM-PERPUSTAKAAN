<?php

namespace App\Exports;

use App\Models\Buku;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BukuExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Buku::all();
    }

    public function headings(): array
    {
        return [
            'Kode Buku',
            'Judul',
            'Pengarang',
            'Penerbit',
            'Kategori',
            'Tahun',
            'Stok',
            'Harga',
        ];
    }

    public function map($buku): array
    {
        return [
            $buku->kode_buku,
            $buku->judul,
            $buku->pengarang,
            $buku->penerbit,
            $buku->kategori,
            $buku->tahun_terbit,
            $buku->stok,
            $buku->harga,
        ];
    }
}