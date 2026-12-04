<!DOCTYPE html>
<html>

<head>
    <title>Cetak Kegiatan Tahunan Pokja I</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        body {
            font-family: Arial, sans-serif;
            color: #000;
            margin: 0;
            padding: 0;
            font-size: 11px;
        }

        .container {
            width: 100%;
            margin: 0 auto;
            padding: 0;
            box-sizing: border-box;
        }

        /* =========================
           HEADER
        ========================= */

        .header {
            width: 100%;
            margin-bottom: 20px;
        }

        .logo-wrapper {
            display: flex;
            align-items: center;
        }

        .logo {
            width: 85px;
            margin-right: 18px;
        }

        .instansi h2 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }

        .instansi p {
            margin-top: 5px;
            font-size: 16px;
        }

        /* =========================
           JUDUL
        ========================= */

        .judul {
            text-align: center;
            margin-top: 10px;
            margin-bottom: 12px;
        }

        .judul h1 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }

        .judul h2 {
            margin: 2px 0 0;
            font-size: 16px;
            font-weight: bold;
        }

        .judul h3 {
            margin: 2px 0 0;
            font-size: 14px;
            font-weight: bold;
        }

        /* =========================
           GARIS
        ========================= */

        .separator {
            border-top: 2px solid #000;
            margin-top: 20px;
            margin-bottom: 20px;
        }

        /* =========================
           TANGGAL CETAK
        ========================= */

        .tanggal-cetak {
            text-align: right;
            font-size: 16px;
            margin-bottom: 20px;
        }

        /* =========================
           JUDUL BULAN
        ========================= */

        .judul-bulan {
            width: 100%;
            background: #b5b5b5;
            text-align: center;
            padding: 7px;
            font-size: 13px;
            font-weight: bold;
            margin-top: 14px;
            margin-bottom: 6px;
            box-sizing: border-box;
            page-break-after: avoid;
        }

        /* =========================
           TABEL
        ========================= */

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 18px;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        table th {
            background: #d9d9d9;
            border: 1px solid #000;
            padding: 6px;
            font-size: 11px;
            text-align: center;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        table td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 11px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .center {
            text-align: center;
        }

        /* =========================
           TTD
        ========================= */

        .ttd-wrapper {
            width: 100%;
            margin-top: 28px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .ttd {
            width: 320px;
            margin-left: auto;
            text-align: center;
            line-height: 1.6;
            font-size: 12px;
        }

        .nama-ttd {
            margin-top: 55px;
            font-weight: bold;
            text-decoration: underline;
        }
    </style>

</head>

<body>

    <div class="container">

        {{-- =========================
         HEADER
    ========================== --}}

        <div class="header">

            <div class="logo-wrapper">

                <img
                    class="logo"
                    src="{{ asset('frontend/assets/img/favicon.png') }}"
                    alt="Logo PKK">

                <div class="instansi">

                    <h2>
                        Pemberdayaan Kesejahteraan Keluarga
                    </h2>

                    <p>
                        Kab. Nganjuk, Jawa Timur
                    </p>

                </div>

            </div>

            <div class="judul">

                <h1>
                    REKAPITULASI GALERI
                </h1>

                <h2>
                    JADWAL KEGIATAN KELOMPOK KERJA I
                </h2>

                <h3>
                    TIM PENGGERAK PKK
                </h3>

                @if(Auth::guard('pengguna')->check())

                <h3>
                    KECAMATAN
                    {{ strtoupper(Auth::guard('pengguna')->user()->name ?? '') }}
                </h3>

                @endif

                <h3>
                    TAHUN {{ $tanggal2 }}
                </h3>

            </div>

        </div>

        <div class="separator"></div>

        {{-- =========================
         TANGGAL CETAK
    ========================== --}}

        <div class="tanggal-cetak">

            Tanggal Cetak :
            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}

        </div>

        {{-- =========================
         ARRAY BULAN
    ========================== --}}

        @php

        $bulanData = [

        'Januari' => $jan,
        'Februari' => $feb,
        'Maret' => $mar,
        'April' => $apr,
        'Mei' => $mei,
        'Juni' => $jun,
        'Juli' => $jul,
        'Agustus' => $agu,
        'September' => $sep,
        'Oktober' => $okt,
        'November' => $nov,
        'Desember' => $des,

        ];

        @endphp

        {{-- =========================
         LOOP BULAN
    ========================== --}}

        @php $adaDataTahunan = false; @endphp
        @foreach($bulanData as $namaBulan => $dataBulan)
        @if($dataBulan->isNotEmpty())
        @php $adaDataTahunan = true; @endphp

        <div class="judul-bulan">

            Bulan {{ $namaBulan }}

        </div>

        <table>

            <thead>

                <tr>

                    <th width="5%">No</th>
                    <th width="13%">Gambar</th>
                    <th width="25%">Nama Kegiatan</th>
                    <th width="18%">Nama Peserta</th>
                    <th width="17%">Lokasi Kegiatan</th>
                    <th width="10%">Bidang</th>
                    <th width="12%">Tanggal</th>

                </tr>

            </thead>

            <tbody>

                @php
                $no = 1;
                @endphp

                @forelse($dataBulan as $item)

                <tr>

                    <td class="center">
                        {{ $no++ }}
                    </td>

                    <td class="center">
                        @if(!empty($item->gambar) && file_exists(public_path('storage/gallery/' . $item->gambar)))
                            <img src="{{ asset('storage/gallery/' . $item->gambar) }}" alt="{{ $item->deskripsi }}" style="width: 70px; height: 70px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc; display: block; margin: auto;">
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        {{ $item->deskripsi }}
                    </td>

                    <td>
                        @php
                            $peserta = json_decode($item->nama_peserta, true);
                        @endphp
                        @if(!empty($peserta) && is_array($peserta))
                            <ol style="margin: 0; padding-left: 15px;">
                                @foreach($peserta as $p)
                                    <li>{{ $p }}</li>
                                @endforeach
                            </ol>
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        {{ $item->lokasi ?? '-' }}
                    </td>

                    <td class="center">
                        {{ $item->bidang ?? '-' }}
                    </td>

                    <td class="center">
                        {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d F Y') }}
                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="center">

                        <i>
                            Tidak ada data pada bulan ini.
                        </i>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        @endif
        @endforeach

        @if(!$adaDataTahunan)
        <p class="center" style="margin: 24px 0; font-style: italic;">Tidak ada data kegiatan pada tahun ini.</p>
        @endif

        {{-- =========================
         TANDA TANGAN
    ========================== --}}

        <div class="ttd-wrapper">

            <div class="ttd">

                @forelse($ketua as $ketuaa)

                <div>

                    Nganjuk,
                    {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}

                </div>

                <div>
                    TP PKK Kabupaten Nganjuk
                </div>

                <div>
                    {{ $ketuaa->pokja }}
                </div>

                <div>
                    {{ $ketuaa->jabatan }}
                </div>

                <div class="nama-ttd">

                    {{ $ketuaa->nama_terang }}

                </div>

                @empty

                <div>
                    Tidak ada data pimpinan
                </div>

                @endforelse

            </div>

        </div>

    </div>

    <script>
        window.onload = function() {

            window.print();

        }
    </script>

</body>

</html>