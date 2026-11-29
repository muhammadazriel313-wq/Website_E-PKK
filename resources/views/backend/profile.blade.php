@extends('backend.layouts.template')

@section('content1')

<style>
  * { font-family: 'Poppins', sans-serif !important; }
  .page-heading { font-size: 24px; font-weight: 600; color: #1e293b; margin-bottom: 20px; }
  
  /* Styling Card seperti Program Kerja / Kelompok Kerja */
  .profile-card {
    background: white;
    border-radius: 16px !important;
    padding: 24px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    border: 1px solid #eef2f6;
  }
  .profile-card:hover {
    box-shadow: 0 8px 16px rgba(0,0,0,0.1) !important;
  }
  
  .profile-card-header {
    cursor: pointer;
    user-select: none;
  }
  
  .pokja-icon-box {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 16px;
    flex-shrink: 0;
  }
  
  .profile-card-title {
    font-weight: 600;
    font-size: 16px;
    color: #1e293b;
    margin: 0;
    line-height: 1.4;
  }
  
  .profile-card-subtitle {
    font-size: 13px;
    color: #94a3b8;
    margin: 0;
    margin-top: 3px;
  }
  
  .profile-action-pill {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 6px 14px;
    font-size: 12px;
    font-weight: 500;
    color: #64748b;
    display: inline-flex;
    align-items: center;
    transition: all 0.2s ease;
  }
  
  .profile-card-header:hover .profile-action-pill {
    background: #f1f5f9;
    color: #1e293b;
    border-color: #cbd5e1;
  }
  
  .toggle-icon {
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-block;
  }
  
  .profile-card-header[aria-expanded="true"] .toggle-icon {
    transform: rotate(180deg);
  }
  
  .btn-kirim {
    background: #016AA3;
    color: #fff;
    border: none;
    padding: 9px 24px;
    border-radius: 8px;
    font-weight: 500;
    font-size: 14px;
    transition: all 0.2s ease;
  }
  
  .btn-kirim:hover {
    background: #01507d;
    transform: translateY(-1px);
    color: #fff;
  }

  /* Modal Edit Profile */
  .edit-profile-popup {
    border-radius: 16px !important;
    padding: 32px !important;
  }
  
  .edit-profile-title {
    padding: 0 !important;
    margin-bottom: 24px !important;
  }
  
  .edit-profile-content {
    margin: 0 !important;
    padding: 0 !important;
  }
  
  .edit-profile-confirm-btn {
    background-color: #0369a1 !important;
    color: white !important;
    font-family: 'Poppins', sans-serif !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    padding: 10px 32px !important;
    border-radius: 6px !important;
    border: none !important;
    cursor: pointer !important;
    transition: all 0.2s !important;
    margin-top: 20px !important;
  }
  
  .edit-profile-confirm-btn:hover {
    background-color: #0284c7 !important;
  }
  
  .edit-profile-close-btn {
    background-color: #ef4444 !important;
    color: white !important;
    width: 32px !important;
    height: 32px !important;
    border-radius: 6px !important;
    font-size: 18px !important;
    font-weight: bold !important;
    transition: all 0.2s !important;
  }
  
  .edit-profile-close-btn:hover {
    background-color: #dc2626 !important;
  }
</style>

<main id="main" class="main">
  <section class="section">
    <div class="row">
      <div class="col-12 mb-3">
        <h1 class="page-heading mb-1">Pengaturan Profil & Akun</h1>

        {{-- NOTIFIKASI UMUM --}}
        @if ($message = Session::get('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if ($message = Session::get('successs'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

        @if ($message = Session::get('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif
      </div>

      {{-- ======================================================== --}}
      {{-- 1. CARD PROGRAM KERJA: INFORMASI PRIBADI                 --}}
      {{-- ======================================================== --}}
      <div class="col-12 mb-4">
        <div class="form-card profile-card" id="cardInfoPribadi">
          {{-- Header Card (Klik untuk menampilkan / menyembunyikan detail) --}}
          <div class="profile-card-header d-flex justify-content-between align-items-center" 
               role="button" 
               data-bs-toggle="collapse" 
               data-bs-target="#detailInfoPribadi" 
               aria-expanded="{{ Session::has('success') ? 'true' : 'false' }}" 
               aria-controls="detailInfoPribadi">
            <div class="d-flex align-items-center">
              <div class="pokja-icon-box" style="background:#e0f2fe;">
                <i class="bi bi-person-lines-fill" style="font-size:26px; color:#0284c7;"></i>
              </div>
              <div>
                <h5 class="profile-card-title">Informasi Pribadi</h5>
                <p class="profile-card-subtitle">Klik untuk menampilkan biodata dan informasi profil Anda</p>
              </div>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="profile-action-pill">
                <span class="detail-label" data-default="Lihat Detail">{{ Session::has('success') ? 'Tutup Detail' : 'Lihat Detail' }}</span>
                <i class="bi bi-chevron-down toggle-icon ms-1"></i>
              </span>
            </div>
          </div>

          {{-- Konten Detail Informasi Pribadi --}}
          <div id="detailInfoPribadi" class="collapse {{ Session::has('success') ? 'show' : '' }}">
            <div class="pt-4 mt-3" style="border-top: 1px solid #f1f5f9;">
              <div class="info-content">
                <div class="row py-3 border-bottom" style="border-color: #f1f5f9 !important;">
                  <div class="col-sm-3 col-md-2" style="font-weight: 500; color: #64748b;">Nama lengkap :</div>
                  <div class="col-sm-9 col-md-10" style="color: #1e293b; font-weight: 600;">
                    {{ $userType == 'pengguna' ? $user->full_name : $user->name }}
                  </div>
                </div>
                
                @if($userType == 'user')
                  <div class="row py-3 border-bottom" style="border-color: #f1f5f9 !important;">
                    <div class="col-sm-3 col-md-2" style="font-weight: 500; color: #64748b;">Email :</div>
                    <div class="col-sm-9 col-md-10" style="color: #1e293b; font-weight: 600;">{{ $user->email }}</div>
                  </div>
                @endif
                
                <div class="row py-3 border-bottom" style="border-color: #f1f5f9 !important;">
                  <div class="col-sm-3 col-md-2" style="font-weight: 500; color: #64748b;">Nomor telepon :</div>
                  <div class="col-sm-9 col-md-10" style="color: #1e293b; font-weight: 600;">
                    {{ $userType == 'pengguna' ? $user->phone_number : $user->nomer_telepon }}
                  </div>
                </div>
                
                @if($userType == 'user')
                  <div class="row py-3" style="border-color: #f1f5f9 !important;">
                    <div class="col-sm-3 col-md-2" style="font-weight: 500; color: #64748b;">Alamat :</div>
                    <div class="col-sm-9 col-md-10" style="color: #1e293b; font-weight: 600;">{{ $user->alamat }}</div>
                  </div>
                @endif
              </div>

              <div class="text-end pt-3 border-top mt-4" style="border-color: #f1f5f9 !important;">
                <button class="btn-kirim" type="button" onclick="openEditModal()">
                  <i class="bi bi-pencil-square me-1"></i> Edit Informasi
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- ======================================================== --}}
      {{-- 2. CARD PROGRAM KERJA: UBAH KATA SANDI                   --}}
      {{-- ======================================================== --}}
      <div class="col-12 mb-4">
        <div class="form-card profile-card" id="cardUbahKataSandi">
          {{-- Header Card (Klik untuk menampilkan / menyembunyikan detail) --}}
          <div class="profile-card-header d-flex justify-content-between align-items-center"
               role="button"
               data-bs-toggle="collapse"
               data-bs-target="#detailUbahKataSandi"
               aria-expanded="{{ (isset($errors) && $errors->any() || Session::has('error') || Session::has('successs')) ? 'true' : 'false' }}"
               aria-controls="detailUbahKataSandi">
            <div class="d-flex align-items-center">
              <div class="pokja-icon-box" style="background:#fef9c3;">
                <i class="bi bi-shield-lock-fill" style="font-size:26px; color:#ca8a04;"></i>
              </div>
              <div>
                <h5 class="profile-card-title">Ubah Kata Sandi</h5>
                <p class="profile-card-subtitle">Klik untuk memperbarui kata sandi akun Anda</p>
              </div>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="profile-action-pill">
                <span class="detail-label" data-default="Kelola Sandi">{{ (isset($errors) && $errors->any() || Session::has('error') || Session::has('successs')) ? 'Tutup Detail' : 'Kelola Sandi' }}</span>
                <i class="bi bi-chevron-down toggle-icon ms-1"></i>
              </span>
            </div>
          </div>

          {{-- Konten Detail Form Ubah Kata Sandi --}}
          <div id="detailUbahKataSandi" 
               class="collapse {{ (isset($errors) && $errors->any() || Session::has('error') || Session::has('successs')) ? 'show' : '' }}">
            <div class="pt-4 mt-3" style="border-top: 1px solid #f1f5f9;">
              <form action="{{ route('change_password.update', $user->id) }}" method="POST">
                @method('PUT')
                @csrf

                <div class="row g-3">
                  <div class="col-md-4">
                    <div class="form-group mb-2">
                      <label for="currentPassword" class="form-label fw-semibold" style="font-size: 13px; color: #475569;">
                        Kata Sandi Saat Ini <span class="text-danger">*</span>
                      </label>
                      <input name="currentPassword" type="password" minlength="8"
                        class="form-control @error('currentPassword') is-invalid @enderror" id="currentPassword"
                        required placeholder="Masukkan kata sandi saat ini"
                        style="border-radius: 8px; border-color: #cbd5e1; padding: 10px 14px; font-size: 14px;">
                      @error('currentPassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-4">
                    <div class="form-group mb-2">
                      <label for="newpassword" class="form-label fw-semibold" style="font-size: 13px; color: #475569;">
                        Kata Sandi Baru <span class="text-danger">*</span>
                      </label>
                      <input name="newpassword" type="password" minlength="8"
                        class="form-control @error('newpassword') is-invalid @enderror" id="newPassword"
                        placeholder="Minimal 8 karakter" required
                        style="border-radius: 8px; border-color: #cbd5e1; padding: 10px 14px; font-size: 14px;">
                      @error('newpassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>

                  <div class="col-md-4">
                    <div class="form-group mb-2">
                      <label for="renewpassword" class="form-label fw-semibold" style="font-size: 13px; color: #475569;">
                        Konfirmasi Kata Sandi Baru <span class="text-danger">*</span>
                      </label>
                      <input name="renewpassword" type="password" minlength="8"
                        class="form-control @error('renewpassword') is-invalid @enderror" id="renewPassword"
                        placeholder="Ulangi kata sandi baru" required
                        style="border-radius: 8px; border-color: #cbd5e1; padding: 10px 14px; font-size: 14px;">
                      @error('renewpassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                </div>

                <div class="text-end pt-3 border-top mt-4" style="border-color: #f1f5f9 !important;">
                  <button class="btn-kirim" type="submit">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan Kata Sandi
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  function openEditModal() {
    Swal.fire({
      title: '<span style="font-family: \'Poppins\', sans-serif; font-weight: 600; font-size: 24px; color: #2d3748;">Edit Profil</span>',
      html: `
        <form id="editProfileForm" action="{{ route('profile.update', $user->id) }}" method="POST">
          @method('PUT')
          @csrf
          
          <div style="text-align: left; margin-bottom: 16px;">
            <label style="display: block; font-family: 'Poppins', sans-serif; font-size: 14px; font-weight: 500; color: #6b7280; margin-bottom: 6px;">Nama Lengkap :</label>
            <input name="name" type="text" class="swal2-input" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e0; border-radius: 6px; font-family: 'Poppins', sans-serif; font-size: 14px; margin: 0;" value="{{ $userType == 'pengguna' ? $user->full_name : $user->name }}" required>
          </div>
          
          @if($userType == 'user')
          <div style="text-align: left; margin-bottom: 16px;">
            <label style="display: block; font-family: 'Poppins', sans-serif; font-size: 14px; font-weight: 500; color: #6b7280; margin-bottom: 6px;">Email :</label>
            <input name="email" type="text" class="swal2-input" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e0; border-radius: 6px; font-family: 'Poppins', sans-serif; font-size: 14px; margin: 0; background-color: #f3f4f6;" value="{{ $user->email }}" readonly>
          </div>
          @endif
          
          <div style="text-align: left; margin-bottom: 16px;">
            <label style="display: block; font-family: 'Poppins', sans-serif; font-size: 14px; font-weight: 500; color: #6b7280; margin-bottom: 6px;">Nomor Telepon :</label>
            <input name="nomer_telepon" type="tel" maxlength="13" inputmode="numeric" pattern="^08\\d{10,13}$" class="swal2-input" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e0; border-radius: 6px; font-family: 'Poppins', sans-serif; font-size: 14px; margin: 0;" value="{{ $userType == 'pengguna' ? $user->phone_number : $user->nomer_telepon }}" placeholder="08xxxxxxxxxx" required>
          </div>
          
          @if($userType == 'user')
          <div style="text-align: left; margin-bottom: 16px;">
            <label style="display: block; font-family: 'Poppins', sans-serif; font-size: 14px; font-weight: 500; color: #6b7280; margin-bottom: 6px;">Alamat :</label>
            <textarea name="alamat" class="swal2-textarea" style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e0; border-radius: 6px; font-family: 'Poppins', sans-serif; font-size: 14px; margin: 0; min-height: 80px;" required>{{ $user->alamat }}</textarea>
          </div>
          @endif
        </form>
      `,
      width: '600px',
      showCancelButton: false,
      showConfirmButton: true,
      showCloseButton: true,
      confirmButtonText: 'Simpan',
      customClass: {
        popup: 'edit-profile-popup',
        title: 'edit-profile-title',
        htmlContainer: 'edit-profile-content',
        confirmButton: 'edit-profile-confirm-btn',
        closeButton: 'edit-profile-close-btn'
      },
      buttonsStyling: false,
      didOpen: () => {
        document.querySelector('input[name="name"]').focus();
      },
      preConfirm: () => {
        const form = document.getElementById('editProfileForm');
        const formData = new FormData(form);
        
        const nomorTelepon = formData.get('nomer_telepon');
        if (!/^08\d{10,13}$/.test(nomorTelepon)) {
          Swal.showValidationMessage('Nomor telepon harus diawali dengan 08 dan diikuti 10-13 digit angka');
          return false;
        }
        
        return true;
      }
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('editProfileForm').submit();
      }
    });
  }

  // Sinkronkan text label dan rotasi chevron saat collapse terbuka / tertutup
  document.querySelectorAll('.profile-card-header').forEach(function(header) {
    const targetId = header.getAttribute('data-bs-target');
    const targetEl = document.querySelector(targetId);
    const labelEl = header.querySelector('.detail-label');
    const defaultText = labelEl ? (labelEl.getAttribute('data-default') || 'Lihat Detail') : '';

    if (targetEl && labelEl) {
      targetEl.addEventListener('show.bs.collapse', function () {
        header.setAttribute('aria-expanded', 'true');
        labelEl.textContent = 'Tutup Detail';
      });
      targetEl.addEventListener('hide.bs.collapse', function () {
        header.setAttribute('aria-expanded', 'false');
        labelEl.textContent = defaultText;
      });
    }
  });
</script>

@endsection
