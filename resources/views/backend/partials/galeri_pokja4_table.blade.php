@php
    $showKategori = $showKategori ?? false;
    $colCount = $showKategori ? 9 : 8;
@endphp

@include('backend.includes.kesehatan_table_css')

<style>
    .tbl-galeri-kes {
        min-width: 920px !important;
    }

    .tbl-galeri-kes thead th.k-header {
        background: #d4e9f7;
        color: #0b4a6b;
    }

    .tbl-galeri-kes thead th.k-header-main {
        background: #c4e4f5;
        color: #08425f;
    }

    .tbl-galeri-kes thead th.k-header-extra {
        background: #e6eef5;
        color: #0b4a6b;
    }

    .gallery-image-table {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #c5dff0;
        display: block;
        margin: 0 auto;
    }

    .galeri-date {
        display: block;
        font-weight: 600;
        color: #0b4a6b;
        font-size: 12.5px;
        white-space: nowrap;
    }

    .galeri-time {
        display: block;
        color: #6b8aa0;
        font-size: 11.5px;
        white-space: nowrap;
    }
</style>

<main id="main" class="main">
    <div class="pagetitle">
        <div class="d-flex align-items-center gap-3 mb-3">
            <a href="{{ route('galeripokja4.index') }}"
                class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center"
                style="width: 40px; height: 40px; padding: 0; flex: 0 0 40px;"
                aria-label="Kembali"
                title="Kembali">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h1 class="mb-0">{{ $title }}</h1>
        </div>
    </div>

    @if ($message = Session::get('success'))
    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if ($message = Session::get('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
        <i class="bi bi-exclamation-triangle me-1"></i> {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card mt-2">
        <div class="card-body">
            <div class="tbl-kes-wrap mt-3">
                <table class="tbl-kes tbl-galeri-kes">
                    <thead>
                        <tr>
                            <th class="k-no" style="width: 56px; min-width: 56px;">No</th>
                            <th class="k-header" style="width: 112px;">Gambar</th>
                            <th class="k-header-main">Nama Kegiatan</th>
                            <th class="k-header-main">Nama Peserta</th>
                            @if($showKategori)
                            <th class="k-header">Kategori</th>
                            @endif
                            <th class="k-header-main">Lokasi Kegiatan</th>
                            <th class="k-header-extra" style="width: 110px;">Tanggal</th>
                            <th class="k-header-extra" style="width: 110px;">Status</th>
                            <th class="k-header-extra" style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @forelse ($data as $tampil)
                        <tr>
                            <th scope="row" class="text-center k-angka" style="background: transparent;">{{ $no++ }}</th>
                            <td class="text-center">
                                <img
                                    src="{{ asset('storage/gallery/' . $tampil->gambar) }}"
                                    alt="{{ $tampil->deskripsi }}"
                                    class="gallery-image-table">
                            </td>
                            <td class="k-teks" style="max-width: 210px; word-break: break-word; font-weight: 500; color: #0b4a6b;">
                                {{ $tampil->deskripsi }}
                            </td>
                            <td class="k-teks" style="max-width: 200px; word-break: break-word;">
                                @php
                                    $peserta = json_decode($tampil->nama_peserta, true);
                                @endphp
                                @if(!empty($peserta) && is_array($peserta))
                                    <ol class="mb-0 ps-3" style="font-size: 12.5px;">
                                        @foreach($peserta as $p)
                                            <li>{{ $p }}</li>
                                        @endforeach
                                    </ol>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            @if($showKategori)
                            <td class="text-center" style="font-weight: 500;">{{ $tampil->bidang }}</td>
                            @endif
                            <td class="k-teks" style="max-width: 210px; word-break: break-word;">
                                {{ $tampil->lokasi ?? '-' }}
                            </td>
                            <td class="text-center">
                                <span class="galeri-date">{{ \Carbon\Carbon::parse($tampil->created_at)->format('d/m/Y') }}</span>
                                <span class="galeri-time">{{ \Carbon\Carbon::parse($tampil->created_at)->format('H:i') }}</span>
                            </td>
                            <td class="text-center">
                                @if(strtolower($tampil->status) == 'upload1')
                                    <span class="badge bg-success">Upload1</span>
                                @elseif(strtolower($tampil->status) == 'upload2')
                                    <span class="badge bg-primary">Upload2</span>
                                @else
                                    <span class="badge bg-warning text-dark">Proses</span>
                                @endif
                            </td>
                            <td class="text-center" style="white-space: nowrap;">
                                {{-- WEB KECAMATAN --}}
                                @if(auth()->guard('pengguna')->check())
                                    @if(strtolower($tampil->status) == 'proses')
                                        <a href="{{ route($routePrefix . '.edit', $tampil->id) }}"
                                            class="btn btn-sm btn-info text-white me-1"
                                            data-bs-toggle="tooltip"
                                            title="Review Data">
                                            <i class="bi bi-search"></i>
                                        </a>
                                    @endif
                                @endif

                                {{-- WEB KABUPATEN --}}
                                @if(auth()->guard('web')->check())
                                    @if(strtolower($tampil->status) == 'upload1' || strtolower($tampil->status) == 'proses')
                                        <a href="{{ route($routePrefix . '.edit', $tampil->id) }}"
                                            class="btn btn-sm btn-info text-white me-1"
                                            data-bs-toggle="tooltip"
                                            title="Publish Data">
                                            <i class="bi bi-search"></i>
                                        </a>
                                    @endif
                                @endif

                                {{-- HAPUS --}}
                                <form action="{{ route($routePrefix . '.destroy', $tampil->id) }}"
                                    method="POST"
                                    class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                        class="btn btn-sm btn-danger"
                                        onclick="confirmDelete(this)"
                                        data-bs-toggle="tooltip"
                                        title="Hapus Data">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ $colCount }}" class="text-center py-5">
                                <div class="alert alert-danger mb-0">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Tidak ada data galeri.
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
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
