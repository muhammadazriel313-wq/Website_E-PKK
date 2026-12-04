<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Rekap Buku Data Kegiatan PKK Pokja 4</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 25px;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
            vertical-align: middle;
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

        .header h2 {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 14px;
            margin: 0;
        }

        .header h4 {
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

        .container-grid {
            width: 100%;
            border: none;
            padding: 5px;
            margin-top: 40px;
            box-sizing: border-box;
            display: grid;
            grid-template-columns: 50% 50%;
            font-size: 14px;
        }

        h3 {
            background-color: #f8f9fa;
            padding: 10px;
            font-size: 16px;
        }

        .nama {
            margin-top: 60px;
            text-decoration: underline;
            font-weight: bold;
        }

        @page {
            size: landscape;
            margin: 10mm;
        }

        @media print {
            body {
                margin: 5mm;
                font-size: 9px;
            }

            table {
                font-size: 8px;
                table-layout: auto;
                word-wrap: break-word;
            }

            th,
            td {
                padding: 2px 3px;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="container">
        <div class="header">
            <div class="logo-container">
                <img class="logo"
                    src="{{ asset('frontend/assets/img/favicon.png') }}"
                    alt="Logo PKK">
                <div>
                    <h1>Pemberdayaan Kesejahteraan Keluarga</h1>
                    <p>Kab. Nganjuk, Jawa Timur</p>
                </div>
            </div>
            <h2>Rekap Buku Data Kegiatan PKK Pokja 4</h2>
            <h4>
                {{ $tipeCetak == 'perbulan' ? 'Laporan Perbulan : Bulan ' : 'Laporan Pertahun : Tahun ' }}
                {{ $tanggal }}
            </h4>
        </div>

        <div class="separator"></div>

        <div class="signature">
            <p>
                Tanggal Cetak :
                {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            </p>
        </div>

        @php
            $rekapBuku = collect($rekapBuku ?? []);
            $isWeb = Auth::guard('web')->check();
            $colCount = $isWeb ? 28 : 27;
        @endphp

        <table>
            <thead>
                <tr style="background:#e0f2fe;">
                    <th rowspan="3">No</th>
                    @if ($isWeb)
                        <th rowspan="3">Kecamatan</th>
                        <th rowspan="3">Desa</th>
                    @else
                        <th rowspan="3">Desa</th>
                    @endif
                    <th colspan="9">Kesehatan</th>
                    <th colspan="7">Kelestarian Lingkungan Hidup</th>
                    <th colspan="6">Perencanaan Sehat</th>
                    <th colspan="3">Program Unggulan (GKSTTB)</th>
                </tr>
                <tr style="background:#e0f2fe;">
                    <th colspan="5">Jumlah Kader</th>
                    <th rowspan="2">Posyandu</th>
                    <th rowspan="2">Imunisasi / Vaksinasi<br>Bayi / Balita</th>
                    <th rowspan="2">PKG</th>
                    <th rowspan="2">TBC</th>

                    <th colspan="3">Jumlah Rumah yang Memiliki</th>
                    <th rowspan="2">Jumlah MCK</th>
                    <th colspan="3">Jumlah KRT yang Menggunakan Air</th>

                    <th rowspan="2">Jml PUS</th>
                    <th rowspan="2">Jml WUS</th>
                    <th colspan="2">Jml Akseptor KB</th>
                    <th rowspan="2">Jml KK yang Memiliki<br>Tabungan Keluarga</th>
                    <th rowspan="2">Jml KK yang Memiliki<br>Asuransi Kesehatan</th>

                    <th rowspan="2">Kesehatan</th>
                    <th rowspan="2">Kelestarian Lingkungan</th>
                    <th rowspan="2">Perencanaan Sehat</th>
                </tr>
                <tr style="background:#e0f2fe;">
                    <th>Kader<br>Kesehatan</th>
                    <th>Gizi</th>
                    <th>Kesling</th>
                    <th>PHBS</th>
                    <th>KB</th>

                    <th>Jamban (WC)</th>
                    <th>SPAL</th>
                    <th>TPS</th>

                    <th>PDAM</th>
                    <th>Sumur</th>
                    <th>Lain-lain</th>

                    <th>L</th>
                    <th>P</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @forelse($rekapBuku as $item)
                <tr>
                    <td>{{ $no++ }}</td>
                    @if ($isWeb)
                        <td>{{ $item->nama_kec ?? '-' }}</td>
                        <td>{{ $item->nama_desa ?? '-' }}</td>
                    @else
                        <td>{{ $item->nama_desa ?? '-' }}</td>
                    @endif

                    <td>{{ $item->kader_kesehatan }}</td>
                    <td>{{ $item->kader_gizi }}</td>
                    <td>{{ $item->kader_kesling }}</td>
                    <td>{{ $item->kader_phbs }}</td>
                    <td>{{ $item->kader_kb }}</td>
                    <td>{{ $item->posyandu }}</td>
                    <td>{{ $item->imunisasi_vaksinasi }}</td>
                    <td>{{ $item->pkg }}</td>
                    <td>{{ $item->tbc }}</td>

                    <td>{{ $item->jamban }}</td>
                    <td>{{ $item->spal }}</td>
                    <td>{{ $item->tps }}</td>
                    <td>{{ $item->mck }}</td>
                    <td>{{ $item->pdam }}</td>
                    <td>{{ $item->sumur }}</td>
                    <td>{{ $item->dll }}</td>

                    <td>{{ $item->J_Psubur }}</td>
                    <td>{{ $item->J_Wsubur }}</td>
                    <td>{{ $item->Kb_p }}</td>
                    <td>{{ $item->Kb_w }}</td>
                    <td>{{ $item->Kk_tbg }}</td>
                    <td>{{ $item->Kk_asuransi }}</td>

                    <td>{{ $item->kesehatan }}</td>
                    <td>{{ $item->kelestarian_lingkungan_hidup }}</td>
                    <td>{{ $item->perencanaan_sehat }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $colCount }}">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background:#f2f2f2; font-weight:bold;">
                    <td colspan="{{ $isWeb ? 3 : 2 }}">Total</td>

                    <td>{{ $rekapBuku->sum('kader_kesehatan') }}</td>
                    <td>{{ $rekapBuku->sum('kader_gizi') }}</td>
                    <td>{{ $rekapBuku->sum('kader_kesling') }}</td>
                    <td>{{ $rekapBuku->sum('kader_phbs') }}</td>
                    <td>{{ $rekapBuku->sum('kader_kb') }}</td>
                    <td>{{ $rekapBuku->sum('posyandu') }}</td>
                    <td>{{ $rekapBuku->sum('imunisasi_vaksinasi') }}</td>
                    <td>{{ $rekapBuku->sum('pkg') }}</td>
                    <td>{{ $rekapBuku->sum('tbc') }}</td>

                    <td>{{ $rekapBuku->sum('jamban') }}</td>
                    <td>{{ $rekapBuku->sum('spal') }}</td>
                    <td>{{ $rekapBuku->sum('tps') }}</td>
                    <td>{{ $rekapBuku->sum('mck') }}</td>
                    <td>{{ $rekapBuku->sum('pdam') }}</td>
                    <td>{{ $rekapBuku->sum('sumur') }}</td>
                    <td>{{ $rekapBuku->sum('dll') }}</td>

                    <td>{{ $rekapBuku->sum('J_Psubur') }}</td>
                    <td>{{ $rekapBuku->sum('J_Wsubur') }}</td>
                    <td>{{ $rekapBuku->sum('Kb_p') }}</td>
                    <td>{{ $rekapBuku->sum('Kb_w') }}</td>
                    <td>{{ $rekapBuku->sum('Kk_tbg') }}</td>
                    <td>{{ $rekapBuku->sum('Kk_asuransi') }}</td>

                    <td>{{ $rekapBuku->sum('kesehatan') }}</td>
                    <td>{{ $rekapBuku->sum('kelestarian_lingkungan_hidup') }}</td>
                    <td>{{ $rekapBuku->sum('perencanaan_sehat') }}</td>
                </tr>
            </tfoot>
        </table>

        @php
            $wakil = collect($wakil)->first();
            $ketua = collect($ketua)->first();
        @endphp

        <div class="container-grid">
            <div style="text-align: left;">
                <div style="text-align: center;">
                    @if ($wakil)
                        <a>Mengetahui</a><br>
                        <a>TIM PENGGERAK PKK KABUPATEN NGANJUK</a><br>
                        <a>{{ $wakil->jabatan }}</a><br><br><br><br>
                        <a style="font-weight: bold; text-decoration: underline;">
                            {{ $wakil->nama_terang }}
                        </a>
                    @endif
                </div>
            </div>

            <div style="text-align: right;">
                <div style="text-align: center;">
                    @if ($ketua)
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
