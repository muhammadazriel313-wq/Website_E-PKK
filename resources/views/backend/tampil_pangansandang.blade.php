{{-- @extends('backend/layouts.template') --}}
{{-- @section('content1') --}}

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Review Laporan Program Pangan & Industri Rumah Tangga</title>

  <link href="{{ asset('backend/assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('backend/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <link href="https://fonts.gstatic.com" rel="preconnect">

  <link
    href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
    rel="stylesheet">

  <!-- Vendor CSS -->
  <link href="{{ asset('backend/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('backend/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('backend/assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('backend/assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('backend/assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
  <link href="{{ asset('backend/assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('backend/assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">

  <!-- Main CSS -->
  <link href="{{ asset('backend/assets/css/style.css') }}" rel="stylesheet">

  <!-- Fontawesome -->
  <link rel="stylesheet" type="text/css" href="{{ asset('fontawesome/css/all.min.css') }}">

  <style>
    * { font-family: "Poppins", sans-serif !important; }
    body { background: #f6f9ff !important; }
    .header { background: #0baaff !important; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08) !important; height: 70px !important; padding: 0 20px !important; z-index: 998 !important; }
    .header .logo { min-width: auto; padding: 0; margin-left: 15px; }
    .header .logo img { max-height: 50px; width: 50px; border-radius: 50%; margin-right: 15px; flex-shrink: 0; }
    .header .logo span { font-size: 15px; font-weight: 700; line-height: 1.3; color: #ffffff; white-space: nowrap; display: inline-block; }
    .toggle-sidebar-btn { color: #ffffff !important; font-size: 24px !important; cursor: pointer !important; padding: 10px 15px !important; }
    .sidebar { width: 300px !important; top: 70px !important; background: #fff !important; border-right: 1px solid #e5e7eb !important; z-index: 997 !important; }
    .toggle-sidebar .sidebar { width: 80px !important; }
    .toggle-sidebar .sidebar .nav-link span { display: none !important; }
    .toggle-sidebar .sidebar .nav-link { justify-content: center !important; padding: 12px 0 !important; }
    #main { margin-left: 300px !important; margin-top: 70px !important; padding: 25px 35px !important; background: #f6f9ff !important; min-height: calc(100vh - 70px) !important; }
    .toggle-sidebar #main { margin-left: 80px !important; }
    .sidebar-nav .nav-link:not(.collapsed) { background: #e8ecff; color: #4154f1; border-radius: 6px; }
    .sidebar-nav .nav-link:not(.collapsed) i { color: #4154f1; }
    .sidebar-nav .nav-item { margin-bottom: 4px; }
    .sidebar-nav .nav-link { display: flex; align-items: center; padding: 12px 20px; font-size: 15px; font-weight: 400; font-family: "Poppins", sans-serif !important; color: #4b5563; transition: all 0.3s; }
    .sidebar-nav .nav-link i { font-size: 18px; margin-right: 12px; color: #6b7280; }
    .sidebar-nav .nav-link:hover { background: #f3f4f6; color: #4154f1; }
    i, .bi, [class^="bi-"], [class*=" bi-"], [class^="fa"], [class*=" fa-"] { font-family: unset !important; }

    .section-header {
      font-weight: 600;
      font-size: 15px;
      color: #1e293b;
      padding: 10px 0 6px 0;
      margin-top: 16px;
      border-bottom: 2px solid #e2e8f0;
    }
  </style>
</head>

<body>

  <!-- Header -->
  <header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center w-100">
      <i class="bi bi-list toggle-sidebar-btn"></i>

      <a href="{{ route('dashboard') }}"
        class="logo d-flex align-items-center"
        style="text-decoration:none;">

        <img src="{{ asset('backend/assets/img/pkk.png') }}" alt="PKK">

        <span class="d-none d-lg-block">
          Pemberdayaan Kesejahteraan Keluarga<br>
          Kabupaten Nganjuk
        </span>

      </a>
    </div>

    <nav class="header-nav ms-auto"></nav>
  </header>

  <!-- Sidebar -->
  @include('backend.includes.sidebar')

  <!-- Main -->
  <main id="main" class="main">

    <section class="section">

      <div class="row">

        <div class="col-md-12 mx-auto mt-2">

          <div class="pagetitle">
            <div class="d-flex align-items-center gap-3 mb-2">
          <a href="{{ route('pangansandang.index') }}"
             class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center"
             style="width: 40px; height: 40px; padding: 0; flex: 0 0 40px;" aria-label="Kembali" title="Kembali">
            <i class="bi bi-arrow-left"></i>
          </a>
          <h1>Review Laporan Program Pangan & Industri Rumah Tangga</h1>
        </div>
          </div>

          <div class="card">

            <div class="card-body mt-4">

              <form action="{{ route('pangansandang.update', $data->id_pangan_sandang) }}"
                method="POST"
                enctype="multipart/form-data"
                onsubmit="event.preventDefault(); confirmSubmission(event)">

                @csrf
                @method('PUT')

                <div class="form-outline mb-4">

                  <div class="form-outline mb-4 mt-3">
                    <label for="id_pangan_sandang" class="form-label">
                      ID Laporan
                    </label>
                    <input type="text"
                      name="id_pangan_sandang"
                      id="id_pangan_sandang"
                      class="form-control"
                      required readonly
                      value="{{ $data->id_pangan_sandang }}" />
                  </div>

                  {{-- ============================================ --}}
                  {{-- SECTION: PANGAN --}}
                  {{-- ============================================ --}}
                  <h5 class="section-header" style="font-size: 16px; color: #1e293b; border-bottom: 2px solid #ca8a04;">
                    <i class="bi bi-basket2-fill me-1" style="color:#ca8a04;"></i> Data Program Pangan
                  </h5>

                  {{-- SUB-SECTION: MAKANAN POKOK --}}
                  <div class="p-3 mb-3 rounded-3" style="background-color: #fefce8; border: 1px solid #fef08a;">
                    <h6 class="fw-bold mb-2 text-dark" style="font-size: 13px;">
                      <i class="bi bi-circle-fill text-warning me-1" style="font-size: 8px;"></i> MAKANAN POKOK
                    </h6>
                    <div class="row g-2">
                      <div class="col-md-6">
                        <label for="beras" class="form-label fw-semibold text-secondary mb-1">Beras</label>
                        <input type="text" name="beras" id="beras" class="form-control text-center fw-bold bg-white" required readonly value="{{ $data->beras ?? 0 }}" />
                      </div>
                      <div class="col-md-6">
                        <label for="non_beras" class="form-label fw-semibold text-secondary mb-1">Non Beras</label>
                        <input type="text" name="non_beras" id="non_beras" class="form-control text-center fw-bold bg-white" required readonly value="{{ $data->non_beras ?? 0 }}" />
                      </div>
                    </div>
                  </div>

                  {{-- SUB-SECTION: PEMANFAATAN PEKARANGAN / HATINYA PKK --}}
                  <div class="p-3 mb-3 rounded-3" style="background-color: #f0fdf4; border: 1px solid #bbf7d0;">
                    <h6 class="fw-bold mb-2 text-dark" style="font-size: 13px;">
                      <i class="bi bi-circle-fill text-success me-1" style="font-size: 8px;"></i> PEMANFAATAN PEKARANGAN / HATINYA PKK
                    </h6>
                    <div class="row g-2 mb-2">
                      <div class="col-md-4">
                        <label for="peternakan" class="form-label fw-semibold text-secondary mb-1">Peternakan</label>
                        <input type="text" name="peternakan" id="peternakan" class="form-control text-center fw-bold bg-white" required readonly value="{{ $data->peternakan ?? 0 }}" />
                      </div>
                      <div class="col-md-4">
                        <label for="perikanan" class="form-label fw-semibold text-secondary mb-1">Perikanan</label>
                        <input type="text" name="perikanan" id="perikanan" class="form-control text-center fw-bold bg-white" required readonly value="{{ $data->perikanan ?? 0 }}" />
                      </div>
                      <div class="col-md-4">
                        <label for="warung_hidup" class="form-label fw-semibold text-secondary mb-1">Warung Hidup</label>
                        <input type="text" name="warung_hidup" id="warung_hidup" class="form-control text-center fw-bold bg-white" required readonly value="{{ $data->warung_hidup ?? 0 }}" />
                      </div>
                    </div>
                    <div class="row g-2">
                      <div class="col-md-3">
                        <label for="lumbung_hidup" class="form-label fw-semibold text-secondary mb-1">Lumbung Hidup</label>
                        <input type="text" name="lumbung_hidup" id="lumbung_hidup" class="form-control text-center fw-bold bg-white" required readonly value="{{ $data->lumbung_hidup ?? 0 }}" />
                      </div>
                      <div class="col-md-3">
                        <label for="toga" class="form-label fw-semibold text-secondary mb-1">Toga</label>
                        <input type="text" name="toga" id="toga" class="form-control text-center fw-bold bg-white" required readonly value="{{ $data->toga ?? 0 }}" />
                      </div>
                      <div class="col-md-3">
                        <label for="tanaman_keras" class="form-label fw-semibold text-secondary mb-1">Tan. Keras</label>
                        <input type="text" name="tanaman_keras" id="tanaman_keras" class="form-control text-center fw-bold bg-white" required readonly value="{{ $data->tanaman_keras ?? 0 }}" />
                      </div>
                      <div class="col-md-3">
                        <label for="tanaman_lainnya" class="form-label fw-semibold text-secondary mb-1">Tan. Lainnya</label>
                        <input type="text" name="tanaman_lainnya" id="tanaman_lainnya" class="form-control text-center fw-bold bg-white" required readonly value="{{ $data->tanaman_lainnya ?? 0 }}" />
                      </div>
                    </div>
                  </div>

                  {{-- ============================================ --}}
                  {{-- SECTION: INDUSTRI RUMAH TANGGA --}}
                  {{-- ============================================ --}}
                  <h5 class="section-header mt-4" style="font-size: 16px; color: #1e293b; border-bottom: 2px solid #db2777;">
                    <i class="bi bi-bag-heart-fill me-1" style="color:#db2777;"></i> Data Industri Rumah Tangga
                  </h5>

                  <div class="p-3 mb-3 rounded-3" style="background-color: #fdf2f8; border: 1px solid #fbcfe8;">
                    <div class="row g-2">
                      <div class="col-md-4">
                        <label for="industri_pangan" class="form-label fw-semibold text-secondary mb-1">Pangan</label>
                        <input type="text" name="industri_pangan" id="industri_pangan" class="form-control text-center fw-bold bg-white" required readonly value="{{ $data->industri_pangan ?? 0 }}" />
                      </div>
                      <div class="col-md-4">
                        <label for="industri_sandang" class="form-label fw-semibold text-secondary mb-1">Sandang</label>
                        <input type="text" name="industri_sandang" id="industri_sandang" class="form-control text-center fw-bold bg-white" required readonly value="{{ $data->industri_sandang ?? 0 }}" />
                      </div>
                      <div class="col-md-4">
                        <label for="jasa" class="form-label fw-semibold text-secondary mb-1">Jasa</label>
                        <input type="text" name="jasa" id="jasa" class="form-control text-center fw-bold bg-white" required readonly value="{{ $data->jasa ?? 0 }}" />
                      </div>
                    </div>
                  </div>

                  {{-- ============================================ --}}
                  {{-- SECTION: STATUS & CATATAN --}}
                  {{-- ============================================ --}}
                  <h5 class="section-header mt-4" style="font-size: 16px; color: #1e293b; border-bottom: 2px solid #4154f1;">
                    <i class="bi bi-clipboard-check me-1" style="color:#4154f1;"></i> Status Verifikasi & Catatan
                  </h5>

                  <div id="statusAlert" class="alert alert-danger d-none mt-3" role="alert">
                    Harap pilih status laporan.
                  </div>

                  <div class="row g-3 mt-1">
                    <div class="col-md-6">
                      <label for="status" class="form-label fw-semibold">Pilih Status Tindakan <span class="text-danger">*</span></label>
                      <select name="status" class="form-select form-select-lg" onchange="toggleCatatan(this.value);" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Revisi">Revisi</option>
                        @if(Auth::guard('pengguna')->check())
                          <option value="Disetujui1">Disetujui (Kecamatan)</option>
                        @else
                          <option value="Disetujui2">Disetujui (Kabupaten)</option>
                        @endif
                      </select>
                    </div>

                    <div class="col-md-6">
                      <label for="catatan" class="form-label fw-semibold">Catatan Review</label>
                      <input type="text" name="catatan" id="catatan" class="form-control form-control-lg" placeholder="Tuliskan catatan jika perlu perbaikan..." value="{{ $data->catatan }}" />
                      <small class="text-muted d-block mt-1">*Catatan wajib diisi jika status laporan adalah <b>Revisi</b>.</small>
                    </div>
                  </div>

                  <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary px-4 py-2 fw-semibold">Kembali</a>
                    <button class="btn btn-primary px-4 py-2 fw-semibold" type="submit">
                      <i class="bi bi-check-lg me-1"></i> Simpan Hasil Review
                    </button>
                  </div>
                </div>

              </form>

            </div>

          </div>

        </div>

      </div>

    </section>

  </main>

  <!-- Back To Top -->
  <a href="#"
    class="back-to-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
  </a>

  <!-- Vendor JS -->
  <script src="{{ asset('backend/assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('backend/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('backend/assets/vendor/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('backend/assets/vendor/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('backend/assets/vendor/quill/quill.min.js') }}"></script>
  <script src="{{ asset('backend/assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
  <script src="{{ asset('backend/assets/vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('backend/assets/vendor/php-email-form/validate.js') }}"></script>

  <!-- Main JS -->
  <script src="{{ asset('backend/assets/js/main.js') }}"></script>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    function toggleCatatan(val) {
      if (val === 'Revisi') {
        document.getElementById('catatan').focus();
      }
    }

    function confirmSubmission(e) {

      var status = document.querySelector('select[name="status"]').value;
      var catatan = document.getElementById('catatan').value;
      var alertBox = document.getElementById('statusAlert');

      alertBox.classList.add('d-none');

      if (status === "Revisi") {
        var catatanInput = document.querySelector('input[name="catatan"], textarea[name="catatan"]');
        var catatanVal = catatanInput ? catatanInput.value.trim() : '';
        if (!catatanVal) {
          alertBox.classList.remove('d-none');
          alertBox.innerText = 'Catatan wajib diisi jika status laporan adalah Revisi.';
          if (catatanInput) catatanInput.focus();
          return;
        }
        alertBox.classList.add('d-none');

        if (catatan.trim() === '') {

          Swal.fire(
            'Catatan Kosong',
            'Harap isi alasan revisi di kolom catatan.',
            'warning'
          );

          return false;
        }

        Swal.fire({
          title: 'Konfirmasi Revisi',
          text: 'Apakah Anda yakin ingin mengubah status menjadi Revisi?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Ya, Ubah',
          cancelButtonText: 'Batal',
        }).then((result) => {

          if (result.isConfirmed) {
            e.target.submit();
          }

        });

        return false;

      } else if (
        status === "Disetujui1" ||
        status === "Disetujui2"
      ) {

        Swal.fire({
          title: 'Konfirmasi Persetujuan',
          text: 'Apakah Anda yakin ingin menyetujui laporan ini?',
          icon: 'question',
          showCancelButton: true,
          confirmButtonText: 'Ya, Setujui',
          cancelButtonText: 'Batal',
        }).then((result) => {

          if (result.isConfirmed) {
            e.target.submit();
          }

        });

        return false;

      } else {

        alertBox.classList.remove('d-none');
        alertBox.innerText = 'Harap pilih status laporan.';
        return false;
      }
    }
  </script>

</body>

</html>

{{-- @endsection --}}
