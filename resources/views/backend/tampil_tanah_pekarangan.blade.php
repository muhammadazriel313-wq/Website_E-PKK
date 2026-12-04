<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Review Laporan Pemanfaatan Tanah Pekarangan</title>

  <link href="{{ asset('backend/assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('backend/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
  <link href="{{ asset('backend/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('backend/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('backend/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('backend/assets/css/style.css') }}" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="{{ asset('fontawesome/css/all.min.css') }}">

  <style>
    * { font-family: "Poppins", sans-serif !important; }
    body { background: #f6f9ff !important; }
    .header { background: #0baaff !important; box-shadow: 0 2px 4px rgba(0,0,0,0.08) !important; height: 70px !important; padding: 0 20px !important; z-index: 998 !important; }
    .header .logo { min-width: auto; padding: 0; margin-left: 15px; }
    .header .logo img { max-height: 50px; width: 50px; border-radius: 50%; margin-right: 15px; flex-shrink: 0; }
    .header .logo span { font-size: 15px; font-weight: 700; line-height: 1.3; color: #ffffff; white-space: nowrap; display: inline-block; }
    .toggle-sidebar-btn { color: #ffffff !important; font-size: 24px !important; cursor: pointer !important; padding: 10px 15px !important; }
    .sidebar { width: 300px !important; top: 70px !important; background: #fff !important; border-right: 1px solid #e5e7eb !important; z-index: 997 !important; }
    #main { margin-left: 300px !important; margin-top: 70px !important; padding: 25px 35px !important; background: #f6f9ff !important; min-height: calc(100vh - 70px) !important; }
    i, .bi, [class^="bi-"], [class*=" bi-"], [class^="fa"], [class*=" fa-"] { font-family: unset !important; }
  </style>
</head>

<body>
  <header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center w-100">
      <i class="bi bi-list toggle-sidebar-btn"></i>
      <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center" style="text-decoration:none;">
        <img src="{{ asset('backend/assets/img/pkk.png') }}" alt="PKK">
        <span class="d-none d-lg-block">Pemberdayaan Kesejahteraan Keluarga<br>Kabupaten Nganjuk</span>
      </a>
    </div>
  </header>

  @include('backend.includes.sidebar')

  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Review Laporan Pemanfaatan Tanah Pekarangan / AKU HATINYA PKK</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('pokja3.index') }}">Pokja 3</a></li>
          <li class="breadcrumb-item"><a href="{{ route('tanah-pekarangan.index') }}">Tanah Pekarangan</a></li>
          <li class="breadcrumb-item active">Review</li>
        </ol>
      </nav>
    </div>

    <div class="card">
      <div class="card-body p-4">
        <div class="row mb-3">
          <div class="col-md-4 mb-2">
            <label class="form-label fw-semibold">Kecamatan</label>
            <input type="text" class="form-control" value="{{ $data->nama_kec ?? '-' }}" readonly>
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label fw-semibold">Desa</label>
            <input type="text" class="form-control" value="{{ $data->nama_desa ?? '-' }}" readonly>
          </div>
          <div class="col-md-4 mb-2">
            <label class="form-label fw-semibold">Tanggal Pengiriman</label>
            <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($data->created_at)->format('d/m/Y H:i') }}" readonly>
          </div>
        </div>

        <h6 class="fw-bold mt-3 mb-2">Rincian Pemanfaatan Tanah Pekarangan / AKU HATINYA PKK</h6>
        <div class="table-responsive mb-4">
          <table class="table table-bordered">
            <thead class="table-light">
              <tr>
                <th class="text-center" style="width:60px;">NO</th>
                <th class="text-center">KATEGORI</th>
                <th class="text-center">KOMODITI</th>
                <th class="text-center">JUMLAH</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($data->details as $d)
                <tr>
                  <td class="text-center">{{ $loop->iteration }}</td>
                  <td>{{ $d->kategori }}</td>
                  <td>{{ $d->komoditi }}</td>
                  <td class="text-center">{{ $d->jumlah }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center text-muted">Tidak ada rincian komoditi.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <form action="{{ route('tanah-pekarangan.update', $data->id) }}" method="POST" onsubmit="return confirmStatus(event)">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
            <select name="status" id="status" class="form-select" required>
              <option value="">-- Pilih Status --</option>
              <option value="Revisi" {{ $data->status == 'Revisi' ? 'selected' : '' }}>Revisi</option>
              @if (Auth::guard('web')->check())
                <option value="Disetujui2" {{ $data->status == 'Disetujui2' ? 'selected' : '' }}>Disetujui (Kabupaten)</option>
              @else
                <option value="Disetujui1" {{ $data->status == 'Disetujui1' ? 'selected' : '' }}>Disetujui (Kecamatan)</option>
              @endif
            </select>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Catatan</label>
            <textarea name="catatan" id="catatan" class="form-control" rows="3" placeholder="Tuliskan catatan jika perlu perbaikan...">{{ $data->catatan }}</textarea>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('tanah-pekarangan.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Hasil Review</button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <script src="{{ asset('backend/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('backend/assets/js/main.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    function confirmStatus(e) {
      e.preventDefault();
      var status = document.getElementById('status').value;
      var catatan = document.getElementById('catatan').value.trim();

      if (!status) {
        Swal.fire('Perhatian', 'Harap pilih status terlebih dahulu.', 'warning');
        return false;
      }
      if (status === 'Revisi' && catatan === '') {
        Swal.fire('Perhatian', 'Catatan wajib diisi jika status adalah Revisi.', 'warning');
        return false;
      }

      Swal.fire({
        title: 'Konfirmasi',
        text: 'Simpan status menjadi ' + status + '?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) e.target.submit();
      });
      return false;
    }
  </script>
</body>
</html>
