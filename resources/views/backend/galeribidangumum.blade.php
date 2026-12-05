@extends('backend.layouts.template')

@section('content1')

@php
    // Jabatan tampil Romawi (nilai di database tetap angka)
    $jabatanRomawi = function ($j) {
        $map = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];
        return preg_replace_callback('/\b(\d+)\b/', function ($m) use ($map) {
            return $map[(int) $m[1]] ?? $m[0];
        }, (string) $j);
    };
@endphp

<style>
    /* Pembungkus scroll horizontal sendiri */
    .table-card {
        overflow: visible !important;
    }

    .table-scroll {
        width: 100%;
        max-width: 100%;
        overflow-x: auto !important;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 10px;
    }

    .table-scroll::-webkit-scrollbar {
        height: 12px;
    }

    .table-scroll::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 8px;
    }

    .table-scroll::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 8px;
    }

    /* PERBAIKAN: lebar total 1370px (kolom Tanda Tangan dihapus) */
    .table-ttd {
        table-layout: fixed !important;
        width: 1370px !important;
        min-width: 1370px !important;
    }

    .table-ttd td,
    .table-ttd th {
        vertical-align: middle !important;
    }

    .table-ttd td {
        padding: 20px 16px !important;
        line-height: 1.6 !important;
        font-size: 14px;
        white-space: normal !important;
        word-break: normal !important;
        overflow-wrap: break-word !important;
    }

    /* Header bertingkat seperti Buku Kegiatan:
       NO | NAMA | JABATAN | KEGIATAN (TANGGAL, TEMPAT, URAIAN) | FOTO KEGIATAN */
    .table-ttd thead th {
        text-align: center !important;
        border: 1px solid #e2e8f0 !important;
        padding: 14px 10px !important;
    }

    .table-ttd thead tr:first-child {
        border-bottom: 1px solid #e2e8f0 !important;
    }

    .gallery-image-table {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        display: block;
        margin: auto;
    }

    .table-desc {
        font-weight: 500;
    }

    .table-lokasi {
        color: #475569;
    }

    .table-status {
        text-align: center;
        vertical-align: middle !important;
    }

    .table-status span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 85px;
        height: 34px;
    }

    .table-aksi {
        text-align: center;
        vertical-align: middle !important;
    }

    .table-aksi-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        min-height: 0;
    }

    .status-upload {
        background-color: #22c55e;
        color: white;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-proses {
        background-color: #f59e0b;
        color: white;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-upload2 {
        background-color: #2563eb;
        color: white;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-review-custom {
        background: #06b6d4;
        color: white !important;
        transition: 0.2s;
    }

    .btn-review-custom:hover {
        background: #0891b2 !important;
        color: white !important;
        transform: translateY(-1px);
    }

    .btn-delete-custom {
        background: #ef4444;
        color: white !important;
        transition: 0.2s;
    }

    .btn-delete-custom:hover {
        background: #dc2626 !important;
        color: white !important;
        transform: translateY(-1px);
    }
</style>

<main id="main" class="main">

    <section class="section">

        <h1 class="page-heading">Kegiatan Bidang Umum</h1>

        @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        @if ($message = Session::get('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        {{-- TOMBOL CETAK MODAL --}}
        <div class="form-card" style="padding: 24px; margin-bottom: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 style="font-family: 'Poppins', sans-serif; font-weight: 700; color: #0f172a; margin-bottom: 6px; font-size: 18px;">Cetak Laporan Bidang Umum</h4>
                    <p style="font-family: 'Poppins', sans-serif; color: #64748b; margin-bottom: 0; font-size: 13px;">Cetak seluruh laporan galeri bidang umum berdasarkan bulan dan tahun.</p>
                </div>
                <button type="button" class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalCetak" style="font-family: 'Poppins', sans-serif; padding: 10px 20px; font-weight: 500; border-radius: 8px; background-color: #2563eb; border: none;">
                    <i class="bi bi-printer"></i> Cetak Laporan
                </button>
            </div>
        </div>

        {{-- MODAL CETAK --}}
        <div class="modal fade" id="modalCetak" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
                    <div class="modal-header" style="border-bottom: 1px solid #e2e8f0; padding: 20px 24px;">
                        <h5 class="modal-title" style="font-family: 'Poppins', sans-serif; font-weight: 600; color: #0f172a; font-size: 16px;">Cetak Laporan Bidang Umum</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form action="{{ route('galeribidangumum.cetak') }}" method="GET" target="_blank">
                        <div class="modal-body" style="padding: 24px;">
                            <div class="mb-3">
                                <label class="form-label" style="font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 500; color: #475569;">Tipe Cetak</label>
                                <select name="tipe_cetak" id="tipeCetak" class="form-select" style="font-family: 'Poppins', sans-serif; font-size: 14px; height: 42px;" required>
                                    <option value="tahunan">Tahunan</option>
                                    <option value="perbulan">Per Bulan</option>
                                </select>
                            </div>

                            <div class="mb-3" id="wrapBulan" style="display: none;">
                                <label class="form-label" style="font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 500; color: #475569;">Bulan</label>
                                <select name="bulan" id="bulanSelect" class="form-select" style="font-family: 'Poppins', sans-serif; font-size: 14px; height: 42px;">
                                    <option value="">-- Pilih Bulan --</option>
                                    @for($i=1; $i<=12; $i++)
                                        <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}">{{ \Carbon\Carbon::create()->month($i)->isoFormat('MMMM') }}</option>
                                    @endfor
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" style="font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 500; color: #475569;">Tahun</label>
                                <select name="tahun" class="form-select" style="font-family: 'Poppins', sans-serif; font-size: 14px; height: 42px;" required>
                                    <option value="">-- Pilih Tahun --</option>
                                    @for($y=date('Y'); $y>=2023; $y--)
                                        <option value="{{ $y }}">{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer" style="border-top: 1px solid #e2e8f0; padding: 16px 24px;">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 500; padding: 8px 16px;">Batal</button>
                            <button type="submit" class="btn btn-success" style="font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 500; padding: 8px 16px; background-color: #10b981; border-color: #10b981;"><i class="bi bi-printer me-1"></i> Cetak PDF</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- TABEL KEGIATAN (mengikuti format Buku Kegiatan) --}}
        <div class="table-card">

            {{-- Pembungkus yang bisa digeser ke samping --}}
            <div class="table-scroll">

            <table class="table-ttd">

                {{-- PERBAIKAN: kolom Tanda Tangan dihapus (total 1370px) --}}
                <colgroup>
                    <col style="width: 60px;">   {{-- NO --}}
                    <col style="width: 200px;">  {{-- NAMA --}}
                    <col style="width: 150px;">  {{-- JABATAN --}}
                    <col style="width: 130px;">  {{-- TANGGAL --}}
                    <col style="width: 220px;">  {{-- TEMPAT --}}
                    <col style="width: 280px;">  {{-- URAIAN --}}
                    <col style="width: 160px;">  {{-- FOTO KEGIATAN --}}
                    <col style="width: 170px;">  {{-- AKSI --}}
                </colgroup>

                <thead>

                    {{-- KEGIATAN membawahi 3 kolom (TANGGAL, TEMPAT, URAIAN) --}}
                    <tr>
                        <th rowspan="2">NO</th>
                        <th rowspan="2">NAMA</th>
                        <th rowspan="2">JABATAN</th>
                        <th colspan="3">KEGIATAN</th>
                        <th rowspan="2">FOTO KEGIATAN</th>
                        <th rowspan="2">AKSI</th>
                    </tr>

                    <tr>
                        <th>TANGGAL</th>
                        <th>TEMPAT</th>
                        <th>URAIAN</th>
                    </tr>

                </thead>

                <tbody>

                    @php
                    $no = 1;
                    @endphp

                    @forelse ($data as $tampil)

                    @php
                        $peserta = json_decode($tampil->nama_peserta, true);
                    @endphp

                    <tr>

                        {{-- NO --}}
                        <td>{{ $no++ }}</td>

                        {{-- NAMA --}}
                        <td>
                            @if(!empty($peserta) && is_array($peserta))
                                <ol class="mb-0 ps-3">
                                    @foreach($peserta as $p)
                                        <li>{{ $p }}</li>
                                    @endforeach
                                </ol>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- JABATAN (Romawi) --}}
                        <td>{{ $tampil->jabatan ? $jabatanRomawi($tampil->jabatan) : '-' }}</td>

                        {{-- KEGIATAN: TANGGAL --}}
                        <td>
                            {{ \Carbon\Carbon::parse($tampil->tanggal ?: $tampil->created_at)->format('d-m-Y') }}
                        </td>

                        {{-- KEGIATAN: TEMPAT --}}
                        <td class="table-lokasi">{{ $tampil->lokasi ?? '-' }}</td>

                        {{-- KEGIATAN: URAIAN --}}
                        <td class="table-desc">{{ $tampil->deskripsi }}</td>

                        {{-- FOTO KEGIATAN --}}
                        <td>
                            @if($tampil->gambar)
                                <a href="{{ asset('storage/gallery/' . $tampil->gambar) }}" target="_blank">
                                    <img
                                        src="{{ asset('storage/gallery/' . $tampil->gambar) }}"
                                        alt="{{ $tampil->deskripsi }}"
                                        class="gallery-image-table">
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- AKSI: status + tombol (tidak ikut tercetak) --}}
                        <td>

                            <div class="table-status">
                                @if(strtolower($tampil->status) == 'upload1')
                                    <span class="status-upload">Upload1</span>
                                @elseif(strtolower($tampil->status) == 'upload2')
                                    <span class="status-upload2">Upload2</span>
                                @else
                                    <span class="status-proses">Proses</span>
                                @endif
                            </div>

                            <div class="table-aksi mt-2">
                                <div class="table-aksi-wrapper">

                                    @if(auth()->guard('pengguna')->check())
                                        @if(strtolower($tampil->status) == 'proses')
                                            <a href="{{ route('galeribidangumum.edit', $tampil->id) }}"
                                                class="btn btn-sm btn-review-custom d-flex align-items-center gap-1 px-3 py-2 border-0 rounded">
                                                <i class="bi bi-search"></i>
                                            </a>
                                        @endif
                                    @endif

                                    @if(auth()->guard('web')->check())
                                        @if(strtolower($tampil->status) == 'upload1' || strtolower($tampil->status) == 'proses')
                                            <a href="{{ route('galeribidangumum.edit', $tampil->id) }}"
                                                class="btn btn-sm btn-review-custom d-flex align-items-center gap-1 px-3 py-2 border-0 rounded">
                                                <i class="bi bi-search"></i>
                                            </a>
                                        @endif
                                    @endif

                                    <form action="{{ route('galeribidangumum.destroy', $tampil->id) }}"
                                        method="POST"
                                        class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button"
                                            class="btn btn-sm btn-delete-custom d-flex align-items-center justify-content-center px-3 py-2 border-0 rounded"
                                            onclick="confirmDelete(this)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        {{-- PERBAIKAN: colspan 8 (sebelumnya 9) --}}
                        <td colspan="8" style="text-align:center; padding:40px; color:#9ca3af;">
                            <i class="bi bi-inbox" style="font-size:48px; display:block; margin-bottom:10px;"></i>
                            Tidak ada data galeri
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

            </div>{{-- /table-scroll --}}

        </div>

    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Tampilkan pilihan bulan hanya jika tipe cetak "Per Bulan"
    document.getElementById('tipeCetak').addEventListener('change', function () {
        const wrapBulan = document.getElementById('wrapBulan');
        const bulanSelect = document.getElementById('bulanSelect');

        if (this.value === 'perbulan') {
            wrapBulan.style.display = 'block';
            bulanSelect.setAttribute('required', 'required');
        } else {
            wrapBulan.style.display = 'none';
            bulanSelect.removeAttribute('required');
            bulanSelect.value = '';
        }
    });

    function confirmDelete(button) {
        Swal.fire({
            title: 'Yakin hapus data?',
            text: "Data yang dihapus tidak bisa dikembalikan.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                button.closest('form').submit();
            }
        });
    }
</script>

@endsection