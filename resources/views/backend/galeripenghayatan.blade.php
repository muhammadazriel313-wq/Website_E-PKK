@extends('backend.layouts.template')

@section('content1')

<style>
    .table-ttd td,
    .table-ttd th {
        vertical-align: middle !important;
    }

    .table-ttd td {
        padding: 18px 14px;
    }

    .gallery-image-table {
        width: 110px;
        height: 110px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        display: block;
        margin: auto;
    }

    /* DESKRIPSI / NAMA KEGIATAN */
    .table-desc {
        min-width: 230px;
        max-width: 290px;
        white-space: normal;
        word-break: normal;
        overflow-wrap: break-word;
        font-weight: 500;
        line-height: 1.6;
        color: #1e293b;
    }

    /* LOKASI */
    .table-lokasi {
        min-width: 180px;
        max-width: 240px;
        white-space: normal;
        word-break: normal;
        overflow-wrap: break-word;
        color: #475569;
        line-height: 1.5;
    }

    /* STATUS */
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

    /* AKSI */
    .table-aksi {
        text-align: center;
        vertical-align: middle !important;
    }

    .table-aksi-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        min-height: 110px;
    }

    /* BADGE */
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

    /* Kolom Aksi tetap terlihat walau tabel lebih lebar dari layar */
    .table-card {
        overflow-x: auto !important;
    }

    .table-ttd th:last-child,
    .table-ttd td:last-child {
        position: sticky;
        right: 0;
        background: #fff;
        box-shadow: -6px 0 10px -6px rgba(15, 23, 42, 0.18);
        z-index: 1;
    }

    .table-ttd thead th:last-child {
        background: #f7fafc;
    }
</style>

<main id="main" class="main">

    <section class="section">

        <div class="d-flex align-items-center gap-3 mb-3">
          <a href="{{ route('galeripokja1.index') }}"
             class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center"
             style="width: 40px; height: 40px; padding: 0; flex: 0 0 40px;" aria-label="Kembali" title="Kembali">
            <i class="bi bi-arrow-left"></i>
          </a>
          <h1 class="page-heading mb-0">Kegiatan Penghayatan dan Pengamalan Pancasila - Gotong Royong</h1>
        </div>

        @if ($message = Session::get('success'))

        <div class="alert alert-success alert-dismissible fade show" role="alert">

            {{ $message }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
            </button>

        </div>

        @endif

        @if ($message = Session::get('error'))

        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            {{ $message }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
            </button>

        </div>

        @endif

        <div class="table-card" style="max-width: 100%; overflow: hidden;">
            <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">

            <table class="table-ttd" style="min-width: 1120px; width: 100%;">

                <thead>

                    <tr>

                        <th style="width: 50px;">
                            No
                        </th>

                        <th style="width: 135px;">
                            Gambar
                        </th>

                        <th style="min-width: 230px;">
                            Nama Kegiatan
                        </th>
                        <th style="min-width: 140px;">
                            Nama Peserta
                        </th>

                        <th style="min-width: 180px;">
                            Lokasi Kegiatan
                        </th>

                        <th style="width: 140px;">
                            Tanggal
                        </th>

                        <th style="width: 110px;">
                            Status
                        </th>

                        <th style="width: 130px; text-align:center;">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @php
                    $no = 1;
                    @endphp

                    @forelse ($data as $tampil)

                    <tr>

                        <td>
                            {{ $no++ }}
                        </td>

                        <td>

                            <img
                                src="{{ asset('storage/gallery/' . $tampil->gambar) }}"
                                alt="{{ $tampil->deskripsi }}"
                                class="gallery-image-table">

                        </td>

                        <td class="table-desc">

                            {{ $tampil->deskripsi }}

                        </td>

                        <td>
                            @php
                                $peserta = json_decode($tampil->nama_peserta, true);
                            @endphp
                            @if(!empty($peserta) && is_array($peserta))
                                <ol class="mb-0 ps-3" style="font-size: 13px;">
                                    @foreach($peserta as $p)
                                        <li>{{ $p }}</li>
                                    @endforeach
                                </ol>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td class="table-lokasi">

                            {{ $tampil->lokasi ?? '-' }}

                        </td>

                        <td>

                            {{ \Carbon\Carbon::parse($tampil->created_at)->format('d-m-Y H:i') }}

                        </td>

                        <td class="table-status">

                            @if(strtolower($tampil->status) == 'upload1')

                            <span class="status-upload">
                                Upload1
                            </span>

                            @elseif(strtolower($tampil->status) == 'upload2')

                            <span class="status-upload2">
                                Upload2
                            </span>

                            @else

                            <span class="status-proses">
                                Proses
                            </span>

                            @endif

                        </td>

                        <td class="table-aksi">

                            <div class="table-aksi-wrapper">

                                {{-- WEB KECAMATAN --}}
                                @if(auth()->guard('pengguna')->check())

                                @if(strtolower($tampil->status) == 'proses')

                                <a href="{{ route('galeripenghayatan.edit', $tampil->id) }}"
                                    class="btn btn-sm btn-review-custom d-flex align-items-center gap-1 px-3 py-2 border-0 rounded"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Review Data">

                                    <i class="bi bi-search"></i>

                                </a>

                                @endif

                                @endif


                                {{-- WEB KABUPATEN --}}
                                @if(auth()->guard('web')->check())

                                @if(strtolower($tampil->status) == 'upload1' || strtolower($tampil->status) == 'proses')

                                <a href="{{ route('galeripenghayatan.edit', $tampil->id) }}"
                                    class="btn btn-sm btn-review-custom d-flex align-items-center gap-1 px-3 py-2 border-0 rounded"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Publish Data">

                                    <i class="bi bi-search"></i>

                                </a>

                                @endif

                                @endif


                                {{-- HAPUS --}}
                                <form action="{{ route('galeripenghayatan.destroy', $tampil->id)}}"
                                    method="POST"
                                    class="d-inline delete-form">

                                    @csrf
                                    @method('DELETE')

                                    <button type="button"
                                        class="btn btn-sm btn-delete-custom d-flex align-items-center justify-content-center px-3 py-2 border-0 rounded"
                                        onclick="confirmDelete(this)"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Hapus Data">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7"
                            style="text-align:center; padding:40px; color:#9ca3af;">

                            <i class="bi bi-inbox"
                                style="font-size:48px; display:block; margin-bottom:10px;">
                            </i>

                            Tidak ada data galeri

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>
            </div>

        </div>

    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })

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