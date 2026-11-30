@php
    // Nama bulan (Indonesia)
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    // Kolom angka yang dijumlahkan (urutan sama dengan kolom di tabel)
    $fields = [
        'dusun_lingkungan', 'PKK_RW', 'PKK_RT', 'desa_wisma', 'KRT', 'KK',
        'jiwa_laki', 'jiwa_perempuan',
        'anggota_laki', 'anggota_perempuan',
        'umum_laki', 'umum_perempuan',
        'khusus_laki', 'khusus_perempuan',
        'honorer_laki', 'honorer_perempuan',
        'bantuan_laki', 'bantuan_perempuan',
    ];

    // Hitung total tiap kolom dari sekumpulan baris
    $hitungTotal = function ($rows) use ($fields) {
        $t = [];
        foreach ($fields as $f) {
            $t[$f] = 0;
            foreach ($rows as $r) {
                $t[$f] += (int) ($r->$f ?? 0);
            }
        }
        return $t;
    };

    // PERBAIKAN: kelompokkan data per bulan, hanya bulan yang ada isinya
    $bulanData = collect($bidangumum)
        ->groupBy(function ($i) {
            return (int) \Carbon\Carbon::parse($i->created_at)->format('n');
        })
        ->sortKeys();

    $jumlahKolomLabel = Auth::guard('web')->check() ? 3 : 2;
@endphp
<!DOCTYPE html>
<html>

<head>
    {{-- PERBAIKAN CETAK: judul tab/nama file PDF --}}
    <title>Laporan Bidang Umum</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            padding: 6px;
            border: 1px solid black;
        }

        tr {
            page-break-inside: avoid;
        }

        body {
            font-family: Arial, sans-serif;
        }

        .container {
            width: 100%;
            margin: 0 auto;
        }

        .header {
            margin-bottom: 20px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .logo {
            max-width: 100px;
            height: auto;
            margin-right: 20px;
        }

        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 14px;
            margin: 0;
        }

        .separator {
            margin-bottom: 10px;
            border-top: 2px solid #000;
        }

        .signature {
            margin-top: 20px;
            text-align: right;
            font-size: 13px;
        }

        .signature p {
            margin-bottom: 5px;
        }

        /* PERBAIKAN: judul tiap bulan */
        .judul-bulan {
            width: 100%;
            background: #b5b5b5;
            text-align: center;
            padding: 8px;
            font-size: 15px;
            font-weight: bold;
            margin-top: 25px;
            margin-bottom: 8px;
            box-sizing: border-box;
            page-break-after: avoid;
        }

        .container-grid {
            width: 100%;
            border: none;
            padding: 5px;
            margin-top: 30px;
            box-sizing: border-box;
            display: grid;
            grid-template-columns: 50% 50%;
            font-size: 14px;
            page-break-inside: avoid;
        }

        /* PERBAIKAN CETAK: margin 0 supaya browser tidak mencetak
           tanggal, judul halaman, dan alamat URL (header/footer bawaan).
           Mode landscape tetap dipakai. */
        @page {
            size: landscape;
            margin: 0;
        }

        /* PERBAIKAN CETAK: jarak tepi kertas diganti padding */
        @media print {
            body {
                margin: 0;
                padding: 10mm;
                box-sizing: border-box;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo-container">
                <img class="logo" src="{{ asset('frontend/assets/img/favicon.png') }}" alt="Logo PKK">
                <div>
                    <h1>Pemberdayaan Kesejahteraan Keluarga</h1>
                    <p>Kab. Nganjuk, Jawa Timur</p>
                </div>
            </div>
            <h2>Laporan Pertahun</h2>
            <h4>Tahun : {{ $tanggal ?? date('Y') }}</h4>
        </div>

        <div class="separator"></div>
        <div class="signature">
            <p>Tanggal Cetak : {{ $formattedDate ?? date('d F Y') }}</p>
        </div>

        {{-- PERBAIKAN: satu blok per bulan, hanya bulan yang ada isinya --}}
        @forelse($bulanData as $bulanKe => $rows)

        @php
            $total = $hitungTotal($rows);
            $no = 1;
            $bulanTerakhir = $loop->last;
        @endphp

        <div class="judul-bulan">
            Bulan {{ $namaBulan[$bulanKe] ?? $bulanKe }} {{ $tanggal ?? date('Y') }}
        </div>

        <table align="center">
            <thead>
                <tr style="background: #e0f2fe;">
                    <th scope="col" rowspan="3" align="center" style="vertical-align: middle;">NO</th>
                    @if (Auth::guard('web')->check())
                    <th scope="col" rowspan="3" align="center" style="vertical-align: middle;">Kecamatan</th>
                    <th scope="col" rowspan="3" align="center" style="vertical-align: middle;">Desa</th>
                    @elseif (Auth::guard('pengguna')->check())
                    <th scope="col" rowspan="3" align="center" style="vertical-align: middle;">Desa</th>
                    @endif
                    <th scope="col" colspan="4" align="center">JUMLAH KELOMPOK</th>
                    <th scope="col" colspan="2" align="center">JUMLAH</th>
                    <th scope="col" colspan="2" align="center">JUMLAH JIWA</th>
                    <th scope="col" colspan="6" align="center">JUMLAH KADER</th>
                    <th scope="col" colspan="4" align="center">JUMLAH TENAGA SEKRETARIAT</th>
                </tr>
                <tr style="background: #e0f2fe;">
                    <th scope="col" rowspan="2" align="center" style="vertical-align: middle;">Dusun/<br>Lingkungan</th>
                    <th scope="col" rowspan="2" align="center" style="vertical-align: middle;">PKK/<br>RW</th>
                    <th scope="col" rowspan="2" align="center" style="vertical-align: middle;">PKK/<br>RT</th>
                    <th scope="col" rowspan="2" align="center" style="vertical-align: middle;">Desa/<br>Wisma</th>
                    <th scope="col" rowspan="2" align="center" style="vertical-align: middle;">KRT</th>
                    <th scope="col" rowspan="2" align="center" style="vertical-align: middle;">KK</th>
                    <th scope="col" rowspan="2" align="center" style="vertical-align: middle;">Laki-laki</th>
                    <th scope="col" rowspan="2" align="center" style="vertical-align: middle;">Perempuan</th>
                    <th scope="col" colspan="2" align="center">ANGGOTA TP PKK</th>
                    <th scope="col" colspan="2" align="center">UMUM</th>
                    <th scope="col" colspan="2" align="center">KHUSUS</th>
                    <th scope="col" colspan="2" align="center">HONORER</th>
                    <th scope="col" colspan="2" align="center">BANTUAN</th>
                </tr>
                <tr style="background: #e0f2fe;">
                    <th scope="col" align="center">L</th>
                    <th scope="col" align="center">P</th>
                    <th scope="col" align="center">L</th>
                    <th scope="col" align="center">P</th>
                    <th scope="col" align="center">L</th>
                    <th scope="col" align="center">P</th>
                    <th scope="col" align="center">L</th>
                    <th scope="col" align="center">P</th>
                    <th scope="col" align="center">L</th>
                    <th scope="col" align="center">P</th>
                </tr>
            </thead>

            <tbody>
                @foreach($rows as $item)
                <tr>
                    <td align="center">{{ $no++ }}</td>
                    @if (Auth::guard('web')->check())
                    <td align="center">{{ $item->nama_kec ?? '-' }}</td>
                    <td align="center">{{ $item->nama_desa ?? '-' }}</td>
                    @elseif (Auth::guard('pengguna')->check())
                    <td align="center">{{ $item->nama_desa ?? '-' }}</td>
                    @endif
                    @foreach($fields as $idx => $f)
                    <td align="center">{{ $item->$f ?? ($idx < 6 ? '-' : '0') }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>

            <tfoot>
                {{-- Total bulan ini --}}
                <tr style="background-color: #f2f2f2;">
                    <td colspan="{{ $jumlahKolomLabel }}" align="center"><b>TOTAL BULAN {{ strtoupper($namaBulan[$bulanKe] ?? $bulanKe) }}</b></td>
                    @foreach($fields as $f)
                    <td align="center"><b>{{ $total[$f] }}</b></td>
                    @endforeach
                </tr>

                {{-- Total keseluruhan tahun, hanya di tabel bulan terakhir (jika lebih dari satu bulan) --}}
                @if($bulanTerakhir && $bulanData->count() > 1)
                @php $totalTahun = $hitungTotal($bidangumum); @endphp
                <tr style="background-color: #d9d9d9;">
                    <td colspan="{{ $jumlahKolomLabel }}" align="center"><b>TOTAL KESELURUHAN TAHUN {{ $tanggal ?? date('Y') }}</b></td>
                    @foreach($fields as $f)
                    <td align="center"><b>{{ $totalTahun[$f] }}</b></td>
                    @endforeach
                </tr>
                @endif
            </tfoot>
        </table>

        @empty

        <p align="center"><i>Tidak ada data laporan untuk dicetak</i></p>

        @endforelse

        @php

        $wakil = \Illuminate\Support\Facades\DB::table('ttds')
        ->whereNull('pokja')
        ->first();

        $ketua = \Illuminate\Support\Facades\DB::table('ttds')
        ->where('pokja', 'Bidang Umum')
        ->where('jabatan', 'Sekretaris')
        ->first();

        @endphp

        <div class="container-grid">

            {{-- KIRI --}}
            <div style="text-align: left;">
                <div style="text-align: center;">

                    @if($wakil)

                    <a>Mengetahui</a><br>
                    <a>TIM PENGGERAK PKK KABUPATEN NGANJUK</a><br>
                    <a>{{ $wakil->jabatan }}</a><br><br><br><br>

                    <a style="font-weight: bold; text-decoration: underline;">
                        {{ $wakil->nama_terang }}
                    </a>

                    @endif

                </div>
            </div>


            {{-- KANAN --}}
            <div style="text-align: right;">
                <div style="text-align: center;">

                    @if($ketua)

                    <a>
                        Nganjuk,
                        {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                    </a><br>

                    <a>{{ $ketua->pokja }}</a><br>
                    <a>{{ $ketua->jabatan }}</a><br><br><br><br>

                    <a style="font-weight: bold; text-decoration: underline;">
                        {{ $ketua->nama_terang }}
                    </a>

                    @endif

                </div>
            </div>

        </div>

        <script>
            window.onload = function() {
                window.print();
            };
        </script>
    </div>
</body>

</html>
