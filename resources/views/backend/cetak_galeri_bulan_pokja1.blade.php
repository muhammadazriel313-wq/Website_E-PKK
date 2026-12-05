<!DOCTYPE html>
<html>

<head>
    <title>Cetak Kegiatan Bulanan Pokja I</title>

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
            box-sizing: border-box;
        }

        /* =========================
           HEADER
        ========================= */

        .header {
            margin-bottom: 20px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .logo {
            width: 90px;
            margin-right: 20px;
        }

        .instansi h2 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }

        .instansi p {
            margin: 5px 0 0;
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
            margin: 20px 0;
        }

        /* =========================
           TANGGAL CETAK
        ========================= */

        .tanggal-cetak {
            text-align: right;
            margin-bottom: 20px;
            font-size: 16px;
        }

        /* =========================
           BOX BIDANG
        ========================= */

        .judul-bidang {
            background: #b5b5b5;
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            padding: 7px;
            margin-top: 14px;
            margin-bottom: 6px;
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

        .container-grid {
            width: 100%;
            margin-top: 28px;
            display: grid;
            grid-template-columns: 50% 50%;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .ttd {
            text-align: center;
            font-size: 12px;
            line-height: 1.6;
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

            <div class="logo-container">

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

                <h1>REKAPITULASI</h1>

                <h2>
                    JADWAL KEGIATAN TIM PENGGERAK PKK
                </h2>

                <h3>
                    KABUPATEN NGANJUK
                </h3>

                <h3>
                    TAHUN {{ $tanggal2 ?? date('Y') }}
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
         BULAN
    ========================== --}}

        <div class="judul-bidang">

            Bulan {{ $tanggal }}

        </div>

        {{-- =========================
         PENGHAYATAN
    ========================== --}}

        <div class="judul-bidang">
            Bidang : Penghayatan & Pengamalan Pancasila - Gotong Royong
        </div>

        <table>

            <thead>

                <tr>

                    <th width="5%">No</th>
                    <th width="13%">Gambar</th>
                    <th width="28%">Nama Kegiatan</th>
                    <th width="20%">Nama Peserta</th>
                    <th width="20%">Lokasi Kegiatan</th>
                    <th width="14%">Tanggal</th>

                </tr>

            </thead>

            <tbody>

                @php $no = 1; @endphp

                @forelse($penghayatan as $tampil)

                <tr>

                    <td class="center">
                        {{ $no++ }}
                    </td>

                    <td class="center">
                        @if(!empty($tampil->gambar) && file_exists(public_path('storage/gallery/' . $tampil->gambar)))
                            <img src="{{ asset('storage/gallery/' . $tampil->gambar) }}" alt="{{ $tampil->deskripsi }}" style="width: 70px; height: 70px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc; display: block; margin: auto;">
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        {{ $tampil->deskripsi }}
                    </td>

                    <td>
                        @php
                            $peserta = json_decode($tampil->nama_peserta, true);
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
                        {{ $tampil->lokasi ?? '-' }}
                    </td>

                    <td class="center">
                        {{ \Carbon\Carbon::parse($tampil->created_at)->isoFormat('D MMMM Y') }}
                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="center">
                        Tidak ada data pada bidang ini.
                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        {{-- =========================
         KADER POKJA 1
    ========================== --}}

        <div class="judul-bidang">
            Bidang : Kader Pokja 1
        </div>

        <table>

            <thead>

                <tr>

                    <th width="5%">No</th>
                    <th width="13%">Gambar</th>
                    <th width="28%">Nama Kegiatan</th>
                    <th width="20%">Nama Peserta</th>
                    <th width="20%">Lokasi Kegiatan</th>
                    <th width="14%">Tanggal</th>

                </tr>

            </thead>

            <tbody>

                @php $no = 1; @endphp

                @forelse($kader as $tampil1)

                <tr>

                    <td class="center">
                        {{ $no++ }}
                    </td>

                    <td class="center">
                        @if(!empty($tampil1->gambar) && file_exists(public_path('storage/gallery/' . $tampil1->gambar)))
                            <img src="{{ asset('storage/gallery/' . $tampil1->gambar) }}" alt="{{ $tampil1->deskripsi }}" style="width: 70px; height: 70px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc; display: block; margin: auto;">
                        @else
                            -
                        @endif
                    </td>

                    <td>
                        {{ $tampil1->deskripsi }}
                    </td>

                    <td>
                        @php
                            $peserta = json_decode($tampil1->nama_peserta, true);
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
                        {{ $tampil1->lokasi ?? '-' }}
                    </td>

                    <td class="center">
                        {{ \Carbon\Carbon::parse($tampil1->created_at)->isoFormat('D MMMM Y') }}
                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="center">
                        Tidak ada data pada bidang ini.
                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

        {{-- =========================
         TANDA TANGAN
    ========================== --}}

        <div class="container-grid">

            <div></div>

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
                    Tidak ada data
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