<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th {
            background: #f2f2f2;
            text-align: center;
            padding: 8px;
        }

        td {
            padding: 6px;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h2>LAPORAN TRANSAKSI PERPUSTAKAAN</h2>

    <p>
        Dicetak pada :
        {{ now()->format('d-m-Y H:i') }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>

        <tbody>
            @foreach($transaksis as $transaksi)
                @php
                    if ($transaksi->status == 'Dikembalikan') {
                        $denda = $transaksi->denda;
                    } else {
                        if (now()->greaterThan($transaksi->tanggal_kembali)) {
                            $hari = $transaksi->tanggal_kembali
                                ->copy()
                                ->startOfDay()
                                ->diffInDays(now()->startOfDay());

                            $denda = $hari * 5000;
                        } else {
                            $denda = 0;
                        }
                    }
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $transaksi->kode_transaksi }}</td>
                    <td>{{ $transaksi->anggota->nama }}</td>
                    <td>{{ $transaksi->buku->judul }}</td>
                    <td>{{ $transaksi->tanggal_pinjam->format('d-m-Y') }}</td>
                    <td>{{ $transaksi->tanggal_kembali->format('d-m-Y') }}</td>
                    <td>{{ $transaksi->status }}</td>
                    <td>
                        @if($denda > 0)
                            Rp {{ number_format($denda, 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Total Transaksi :
        {{ $transaksis->count() }}

        <br><br>

        Total Denda :
        Rp {{ number_format($totalDenda, 0, ',', '.') }}
    </div>

</body>
</html>