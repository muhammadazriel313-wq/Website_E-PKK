@extends('backend.layouts.template')

@section('content1')
<style>
  * { font-family: 'Poppins', sans-serif !important; }
  .page-heading { font-size: 24px; font-weight: 600; color: #1e293b; margin-bottom: 20px; }
  .pokja-card:hover { transform: translateY(-4px); box-shadow: 0 8px 16px rgba(0,0,0,0.12) !important; }
</style>

<main id="main" class="main">
  <section class="section">
    <h1 class="page-heading">Laporan Pokja 3</h1>

    @if (session('error'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
      <strong>Perhatian!</strong> {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- CARDS LAPORAN --}}
    <div class="row mb-3">
      
      {{-- PROGRAM PANGAN --}}
      <div class="col-md-6 col-lg-4 mb-3">
        <a href="{{ route('accpangan.index') }}" style="text-decoration:none;">
          <div class="form-card pokja-card" style="background:white; border-radius:16px; padding:24px; box-shadow:0 1px 4px rgba(0,0,0,0.08); transition:all 0.3s; cursor:pointer; height: 100%;">
            <div class="d-flex align-items-center mb-3">
              <div style="background:#fef9c3; width:56px; height:56px; border-radius:14px; display:flex; align-items:center; justify-content:center; margin-right:16px; flex-shrink:0;">
                <i class="bi bi-basket2-fill" style="font-size:26px; color:#ca8a04;"></i>
              </div>
              <h5 style="font-weight:600; font-size:14px; color:#1e293b; margin:0; line-height:1.4;">Program Pangan</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
              <span style="font-size:28px; font-weight:600; color:#0369a1;">{{ $modelPertama ?? 0 }}</span>
              <span style="font-size:13px; color:#94a3b8;">Jumlah total laporan</span>
            </div>
          </div>
        </a>
      </div>

      {{-- PROGRAM SANDANG --}}
      <div class="col-md-6 col-lg-4 mb-3">
        <a href="{{ route('accsandang.index') }}" style="text-decoration:none;">
          <div class="form-card pokja-card" style="background:white; border-radius:16px; padding:24px; box-shadow:0 1px 4px rgba(0,0,0,0.08); transition:all 0.3s; cursor:pointer; height: 100%;">
            <div class="d-flex align-items-center mb-3">
              <div style="background:#fce7f3; width:56px; height:56px; border-radius:14px; display:flex; align-items:center; justify-content:center; margin-right:16px; flex-shrink:0;">
                <i class="bi bi-tag-fill" style="font-size:26px; color:#db2777;"></i>
              </div>
              <h5 style="font-weight:600; font-size:14px; color:#1e293b; margin:0; line-height:1.4;">Program Sandang</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
              <span style="font-size:28px; font-weight:600; color:#0369a1;">{{ $modelKedua ?? 0 }}</span>
              <span style="font-size:13px; color:#94a3b8;">Jumlah total laporan</span>
            </div>
          </div>
        </a>
      </div>

      {{-- PERUMAHAN --}}
      <div class="col-md-6 col-lg-4 mb-3">
        <a href="{{ route('accperumahan.index') }}" style="text-decoration:none;">
          <div class="form-card pokja-card" style="background:white; border-radius:16px; padding:24px; box-shadow:0 1px 4px rgba(0,0,0,0.08); transition:all 0.3s; cursor:pointer; height: 100%;">
            <div class="d-flex align-items-center mb-3">
              <div style="background:#ffedd5; width:56px; height:56px; border-radius:14px; display:flex; align-items:center; justify-content:center; margin-right:16px; flex-shrink:0;">
                <i class="bi bi-house-fill" style="font-size:26px; color:#ea580c;"></i>
              </div>
              <h5 style="font-weight:600; font-size:14px; color:#1e293b; margin:0; line-height:1.4;">Program Perumahan Dan Tata Laksana Rumah Tangga</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
              <span style="font-size:28px; font-weight:600; color:#0369a1;">{{ $modelKetiga ?? 0 }}</span>
              <span style="font-size:13px; color:#94a3b8;">Jumlah total laporan</span>
            </div>
          </div>
        </a>
      </div>

      {{-- KADER POKJA 3 --}}
      <div class="col-md-6 col-lg-4 mb-3">
        <a href="{{ route('acclaporanpokja3.index') }}" style="text-decoration:none;">
          <div class="form-card pokja-card" style="background:white; border-radius:16px; padding:24px; box-shadow:0 1px 4px rgba(0,0,0,0.08); transition:all 0.3s; cursor:pointer; height: 100%;">
            <div class="d-flex align-items-center mb-3">
              <div style="background:#e0f2fe; width:56px; height:56px; border-radius:14px; display:flex; align-items:center; justify-content:center; margin-right:16px; flex-shrink:0;">
                <i class="bi bi-person-badge-fill" style="font-size:26px; color:#0284c7;"></i>
              </div>
              <h5 style="font-weight:600; font-size:14px; color:#1e293b; margin:0; line-height:1.4;">Kader Pokja 3</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
              <span style="font-size:28px; font-weight:600; color:#0369a1;">{{ $modelKeempat ?? 0 }}</span>
              <span style="font-size:13px; color:#94a3b8;">Jumlah total laporan</span>
            </div>
          </div>
        </a>
      </div>

      {{-- KATEGORI INDUSTRI RUMAH TANGGA --}}
      <div class="col-md-6 col-lg-4 mb-3">
        <a href="{{ route('accindustri-rt.index') }}" style="text-decoration:none;">
          <div class="form-card pokja-card" style="background:white; border-radius:16px; padding:24px; box-shadow:0 1px 4px rgba(0,0,0,0.08); transition:all 0.3s; cursor:pointer; height: 100%;">
            <div class="d-flex align-items-center mb-3">
              <div style="background:#f3e8ff; width:56px; height:56px; border-radius:14px; display:flex; align-items:center; justify-content:center; margin-right:16px; flex-shrink:0;">
                <i class="bi bi-shop" style="font-size:26px; color:#9333ea;"></i>
              </div>
              <h5 style="font-weight:600; font-size:14px; color:#1e293b; margin:0; line-height:1.4;">Kategori Industri Rumah Tangga</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
              <span style="font-size:28px; font-weight:600; color:#0369a1;">{{ $modelKelima ?? 0 }}</span>
              <span style="font-size:13px; color:#94a3b8;">Jumlah total laporan</span>
            </div>
          </div>
        </a>
      </div>

      {{-- PEMANFAATAN TANAH PEKARANGAN / AKU HATINYA PKK --}}
      <div class="col-md-6 col-lg-4 mb-3">
        <a href="{{ route('acctanah-pekarangan.index') }}" style="text-decoration:none;">
          <div class="form-card pokja-card" style="background:white; border-radius:16px; padding:24px; box-shadow:0 1px 4px rgba(0,0,0,0.08); transition:all 0.3s; cursor:pointer; height: 100%;">
            <div class="d-flex align-items-center mb-3">
              <div style="background:#dcfce7; width:56px; height:56px; border-radius:14px; display:flex; align-items:center; justify-content:center; margin-right:16px; flex-shrink:0;">
                <i class="bi bi-tree-fill" style="font-size:26px; color:#16a34a;"></i>
              </div>
              <h5 style="font-weight:600; font-size:14px; color:#1e293b; margin:0; line-height:1.4;">Pemanfaatan Tanah Pekarangan / AKU HATINYA PKK</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
              <span style="font-size:28px; font-weight:600; color:#0369a1;">{{ $modelKeenam ?? 0 }}</span>
              <span style="font-size:13px; color:#94a3b8;">Jumlah total laporan</span>
            </div>
          </div>
        </a>
      </div>

    </div>

    {{-- CARD CETAK --}}
    <div class="row">
      <div class="col-12">
        <div class="form-card" style="background:white; border-radius:12px; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
          <h5 style="font-weight:600; font-size:16px; color:#2d3748; margin-bottom:6px;">Laporan Pokja 3</h5>
          <p style="font-size:13px; color:#6b7280; margin-bottom:16px;">Cetak laporan berdasarkan bulan, tahun, bidang dan format file</p>
          <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalLaporanPokja3" style="padding: 8px 20px; border-radius: 8px;">
            <i class="bi bi-file-earmark-arrow-down me-1"></i> Cetak Laporan
          </button>
        </div>
      </div>
    </div>
  </section>
</main>

{{-- MODAL CETAK LAPORAN POKJA 3 --}}
<div class="modal fade" id="modalLaporanPokja3" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius: 12px;">
      <div class="modal-header">
        <h5 class="modal-title" style="font-weight: 600;">Cetak Laporan Pokja 3</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formExportPokja3">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label style="font-size: 13px; font-weight: 500;">Bulan <span class="text-muted" style="font-size: 11px;">(Opsional)</span></label>
            <select name="bulan" class="form-select">
              <option value="">-- Pilih Bulan --</option>
              <option value="1">Januari</option><option value="2">Februari</option>
              <option value="3">Maret</option><option value="4">April</option>
              <option value="5">Mei</option><option value="6">Juni</option>
              <option value="7">Juli</option><option value="8">Agustus</option>
              <option value="9">September</option><option value="10">Oktober</option>
              <option value="11">November</option><option value="12">Desember</option>
            </select>
          </div>
          <div class="mb-3">
            <label style="font-size: 13px; font-weight: 500;">Tahun <span class="text-danger">*</span></label>
            <select name="tahun" class="form-select" required>
              <option value="">-- Pilih Tahun --</option>
              @for ($year = now()->year; $year >= 2021; $year--)
                <option value="{{ $year }}">{{ $year }}</option>
              @endfor
            </select>
          </div>
          <div class="mb-3">
            <label style="font-size: 13px; font-weight: 500;">Bidang <span class="text-danger">*</span></label>
            <select name="bidang" class="form-select" required>
              <option value="">-- Pilih Bidang --</option>
              <option value="semua">Semua Bidang (Rekap Total)</option>
              <option value="pangan">Program Pangan</option>
              <option value="sandang">Program Sandang</option>
              <option value="perumahan">Perumahan dan Tata Laksana Rumah Tangga</option>
              <option value="kader">Kader Pokja 3</option>
            </select>
          </div>
          <div class="mb-3">
            <label style="font-size: 13px; font-weight: 500;">Format <span class="text-danger">*</span></label>
            <select name="format" id="formatExportPokja3" class="form-select" required>
              <option value="">-- Pilih Format --</option>
              <option value="pdf">📄 PDF (Download / Print)</option>
              <option value="excel_download">📥 File Excel Resmi (.xls Multi-Sheet)</option>
              <option value="excel">📊 Google Sheets (Online)</option>
            </select>
          </div>
          <div class="alert alert-primary mt-3" id="infoLinkSheet" style="display:none; border-left:4px solid #0d6efd; background-color: #f0f7ff;">
            <h6 class="alert-heading fw-bold mb-1" style="font-size:13px;"><i class="bi bi-link-45deg"></i> Link Spreadsheet Tujuan</h6>
            <p class="mb-2" style="font-size:12px; color:#475569;">Data akan diekspor ke dalam tab di Google Sheets berikut:</p>
            {{-- [PERUBAHAN 2026-10-09] Mengambil URL Spreadsheet dari config services; URL hardcode dinonaktifkan --}}
            {{-- <a href="https://docs.google.com/spreadsheets/d/1nxDW_CFMIVG2odpZksMeXN7EDblhhlH5SZWTMYkYgN0/edit?usp=sharing" target="_blank" class="btn btn-sm btn-light text-primary" style="font-size:12px; font-weight:600; border: 1px solid #cce3fd;"> --}}
            <a id="linkSheetPokja3" href="{{ config('services.pokja3.spreadsheet_url') ?: '#' }}" target="_blank" class="btn btn-sm btn-light text-primary" style="font-size:12px; font-weight:600; border: 1px solid #cce3fd;">
              <i class="bi bi-box-arrow-up-right"></i> Buka Spreadsheet Pokja 3
            </a>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success" id="btnExportPokja3"><i class="bi bi-download"></i> <span id="btnTextPokja3">Export</span></button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  // [PERUBAHAN 2026-10-09] Mengambil URL Apps Script dan Spreadsheet dari config services; URL hardcode dinonaktifkan
  // const APPS_SCRIPT_URL_POKJA3 = "https://script.google.com/macros/s/AKfycbz0xapMUg_F6YJ-PVWdQn9gHoC5EGxJPodwaxX0G8C9K3In74RYEBVJ4Wve_s6krM5N6A/exec";
  const APPS_SCRIPT_URL_POKJA3 = "{{ config('services.pokja3.script_url') }}";
  // const SHEET_HREF = "https://docs.google.com/spreadsheets/d/1nxDW_CFMIVG2odpZksMeXN7EDblhhlH5SZWTMYkYgN0/edit?usp=sharing";
  const SHEET_HREF = "{{ config('services.pokja3.spreadsheet_url') }}";

  // [PERUBAHAN 2026-10-09] Fungsi navigasi langsung ke tab Google Sheets Pokja 3
  function updateLinkPokja3() {
    const b = document.querySelector("#formExportPokja3 select[name='bidang']")?.value || '';
    const saved = localStorage.getItem('sheet_tab_pokja3_' + b) || localStorage.getItem('sheet_tab_pokja3') || SHEET_HREF;
    const el = document.getElementById("linkSheetPokja3");
    if (el && saved) el.href = saved;
  }

  document.getElementById("formatExportPokja3").addEventListener("change", function() {
    const isExcel = this.value === "excel";
    document.getElementById("infoLinkSheet").style.display = isExcel ? "block" : "none";
    if (isExcel) updateLinkPokja3();
  });

  document.querySelector("#formExportPokja3 select[name='bidang']")?.addEventListener("change", updateLinkPokja3);
  updateLinkPokja3();

  document.getElementById("formExportPokja3").addEventListener("submit", async function(e) {
    e.preventDefault();
    const format = document.getElementById("formatExportPokja3").value;
    const btn = document.getElementById("btnExportPokja3");
    const btnText = document.getElementById("btnTextPokja3");
    const form = e.target;
    const formData = new FormData(form);
    
    const bulan = formData.get('bulan');
    const tahun = formData.get('tahun');
    const bidang = formData.get('bidang');

    if (!format) { Swal.fire({ icon: 'warning', title: 'Pilih Format!', text: 'Silakan pilih format export terlebih dahulu' }); return; }

    // ==========================================
    // PERBAIKAN LOGIKA CETAK PDF / PRINT (Buka di tab baru)
    // ==========================================
    if (format === "pdf") {
      let params = new URLSearchParams();
      params.append('bidang', bidang);
      params.append('tahun', tahun);

      // Cek apakah cetak perbulan atau pertahun
      if (bulan) {
          params.append('tipe_cetak', 'perbulan');
          params.append('bulan', bulan);
      } else {
          params.append('tipe_cetak', 'tahunan');
      }

      // Tutup modal agar rapi
      bootstrap.Modal.getInstance(document.getElementById('modalLaporanPokja3'))?.hide();
      
      // FIX: Arahkan langsung ke fungsi cetak di Pokja3Controller
      window.open("{{ route('pokja3.cetak') }}?" + params.toString(), "_blank");
      return;
    }

    if (format === "excel_download") {
      let params = new URLSearchParams();
      params.append('bidang', bidang);
      params.append('tahun', tahun);
      if (bulan) params.append('bulan', bulan);
      
      bootstrap.Modal.getInstance(document.getElementById('modalLaporanPokja3'))?.hide();
      window.location.href = "{{ route('pokja3.exportExcel') }}?" + params.toString();
      return;
    }

    if (format === "excel") {
      // [PERUBAHAN 2026-10-09] Validasi URL Apps Script dari .env
      if (!APPS_SCRIPT_URL_POKJA3 || APPS_SCRIPT_URL_POKJA3.trim() === '') {
        Swal.fire({
          icon: 'warning',
          title: 'URL Belum Diatur!',
          text: 'URL Google Sheets belum diatur di .env'
        });
        return;
      }

      // (Biar gak eror milih 'semua' pas ekspor ke Google Sheets)
      if (bidang === 'semua') {
         Swal.fire('Perhatian!', 'Untuk export ke Google Sheets, silakan pilih bidang spesifik satu per satu.', 'warning');
         return;
      }

      const confirmExport = await Swal.fire({
        title: 'Mulai Ekspor?',
        html: `Data akan dikirim ke <b>Google Sheets Pokja 3</b>.<br><br><a href="${SHEET_HREF}" target="_blank" style="text-decoration:none; color:#0d6efd; font-weight:600;">Pratinjau Spreadsheet</a>`,
        icon: 'question', showCancelButton: true,
        confirmButtonColor: '#198754', cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Ekspor!', cancelButtonText: 'Batal', reverseButtons: true
      });
      if (!confirmExport.isConfirmed) return;

      btn.disabled = true;
      btnText.innerHTML = '<span class="spinner-border spinner-border-sm"></span>...';
      Swal.fire({ title: 'Mengekspor data...', text: 'Sedang memproses...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

      try {
        const urlTarget = `{{ route('pokja3.exportJson') }}?bulan=${bulan}&tahun=${tahun}&bidang=${bidang}`;
        const dbResponse = await fetch(urlTarget);
        if (!dbResponse.ok) {
            const textError = await dbResponse.text();
            let realErrorMsg = `Status HTTP: ${dbResponse.status}`;
            try {
                const jsonError = JSON.parse(textError);
                if(jsonError.message) realErrorMsg = jsonError.message;
            } catch(e) {
                realErrorMsg = `Laravel Error 500. Pastikan nama tabel Pokja 3 di database sudah benar.`;
            }
            throw new Error(realErrorMsg);
        }
        
        const dbResult = await dbResponse.json();
        if (dbResult.status === 'empty' || !dbResult.data || dbResult.data.length === 0) {
          Swal.fire('Data Kosong', 'Tidak ada data laporan yang valid pada periode tersebut.', 'info');
          btn.disabled = false; btnText.textContent = 'Export'; return;
        }

        // [PERUBAHAN 2026-10-09] Lengkapi metadata identitas pokja dan periode
        dbResult.pokja = 'POKJA 3';
        dbResult.bulan = bulan;
        dbResult.tahun = tahun;

        const googleResponse = await fetch(APPS_SCRIPT_URL_POKJA3, {
          method: 'POST', redirect: 'follow',
          headers: { 'Content-Type': 'text/plain;charset=utf-8' },
          body: JSON.stringify(dbResult)
        });
        
        const textResult = await googleResponse.text();
        try {
            const result = JSON.parse(textResult);
            if (result.status === "success") {
              const directTabUrl = result.tab_url || SHEET_HREF;
              if (result.tab_url) {
                try {
                  localStorage.setItem('sheet_tab_pokja3_' + bidang, result.tab_url);
                  localStorage.setItem('sheet_tab_pokja3', result.tab_url);
                  const el = document.getElementById("linkSheetPokja3");
                  if (el) el.href = result.tab_url;
                } catch(e) {}
              }
              Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                html: `✅ ${result.message}<br><br><a href="${directTabUrl}" target="_blank" class="btn btn-sm btn-primary text-white" style="font-weight:600;"><i class="bi bi-box-arrow-up-right"></i> Buka Langsung Tab Laporan</a>`,
                confirmButtonText: 'Tutup'
              }).then(() => {
                form.reset();
                document.getElementById("infoLinkSheet").style.display = "none";
                bootstrap.Modal.getInstance(document.getElementById('modalLaporanPokja3'))?.hide();
              });
            } else { throw new Error(result.message); }
        } catch(e) {
            let debugHTML = textResult.substring(0, 150).replace(/</g, "&lt;").replace(/>/g, "&gt;");
            throw new Error(`Google Apps Script Error. Pastikan Deploy as Web App di-set ke 'Anyone'.<br><br><small style="color:red;">${debugHTML}...</small>`);
        }

      } catch (error) {
        Swal.fire({ icon: 'error', title: 'Gagal!', html: `<code>${error.message}</code>` });
      } finally {
        btn.disabled = false; btnText.textContent = 'Export';
      }
    }
  });
</script>
@endsection