# Panduan Deploy Google Apps Script & Integrasi Google Sheets

Panduan ini dipakai untuk menghubungkan fitur ekspor laporan Website E-PKK ke Google Spreadsheet tujuan
(`SHEETS_SPREADSHEET_URL`). Kode skrip ada di [`apps_script/Code.gs`](file:///c:/xampp/htdocs/Website_E-PKK/apps_script/Code.gs).

---

## Cara Kerja Skrip

- Website (server Laravel) mengirim POST JSON `{ token, pokja, bidang, sub_bidang, bulan, tahun, data[], spreadsheet_id }` ke Web App.
- Untuk Pokja 4, `token` wajib sama dengan `TRIGGER_TOKEN` di `Code.gs`; request tanpa token ditolak.
- Kode skrip tidak lagi dipanggil langsung dari browser, sehingga URL `/exec` dan token tidak terlihat di halaman web.
- Skrip membuka spreadsheet sesuai `spreadsheet_id` yang dikirim website (fallback: ID default `1Pkb…`).
- **Pokja 4** ditulis ke tab template yang sudah ada start baris **6**, dengan periode di sel **A2**:

  | Bidang website | Tab tujuan |
  | --- | --- |
  | kesehatan | Kesehatan |
  | kelestarian | Kelestarian Lingkungan Hidup |
  | perencanaan | Perencanaan Sehat |
  | kader | Kader Pokja 4 |
  | inovasi_prioritas + rekap_tahunan | Inovasi Prioritas |
  | inovasi_unggulan + rekap_tahunan | Inovasi Unggulan |

- Pokja lain / kombinasi yang tidak punya tab template akan ditulis ke tab dinamis `POKJA X - BIDANG`
  dengan header di baris 1.

---

## Langkah 1: Buka Editor Apps Script

**Opsi A — dari spreadsheet tujuan (disarankan).**
1. Buka spreadsheet tujuan (`docs.google.com/spreadsheets/d/1Pkb…/edit`) dengan akun pemilik.
2. Klik **Ekstensi (Extensions)** > **Apps Script**.

**Opsi B — project skrip yang sudah ada.**
1. Buka [script.google.com](https://script.google.com/) dengan akun yang sama seperti saat deploy sebelumnya.
2. Buka project skrip yang URL `/exec`-nya terpasang di `.env` (`SHEETS_APPS_SCRIPT_URL`).

---

## Langkah 2: Tempelkan Kode `Code.gs`

1. Di editor file `Code.gs`, hapus seluruh kode lama.
2. Salin seluruh isi [`apps_script/Code.gs`](file:///c:/xampp/htdocs/Website_E-PKK/apps_script/Code.gs) dari project ini.
3. Tempelkan ke editor Apps Script, lalu klik **Simpan (Ctrl + S)**.
4. Jika diminta otorisasi, klik **Authorize access** dan izinkan akses ke Google Sheets.

---

## Langkah 3: Deploy / Perbarui Deployment

**Jika memakai project skrip yang sudah ada (URL `.env` tetap sama):**
1. Klik **Deploy** > **Manage deployments (Kelola penerapan)**.
2. Klik ikon pensil pada deployment aktif.
3. Pada **Version (Versi)** pilih **New version (Versi baru)**.
4. Klik **Deploy**. URL `/exec` tidak berubah, jadi `.env` tidak perlu diubah.

**Jika membuat deployment baru:**
1. Klik **Deploy** > **New deployment**.
2. Pilih jenis **Web app**.
3. Atur:
   - **Execute as**: **Me (email Anda)**
   - **Who has access**: **Anyone**
4. Klik **Deploy**, lalu salin URL yang berakhiran `/exec`.
5. Perbarui `SHEETS_APPS_SCRIPT_URL` di `.env` dengan URL tersebut.

> Akses **Anyone** wajib agar server Laravel bisa mengirim data tanpa login Google.

---

## Langkah 4: Samakan Token di `.env` dan `Code.gs`

Ekspor Pokja 4 dikirim dari **server Laravel** (bukan browser) dan wajib membawa token.

1. Di `Code.gs` ada baris:
   ```js
   var TRIGGER_TOKEN = '...';
   ```
2. Di `.env` harus ada baris dengan nilai **sama persis**:
   ```env
   SHEETS_TRIGGER_TOKEN=...
   ```
3. Jika Anda mengganti token, ganti di kedua tempat lalu deploy ulang (New version) dan `php artisan config:clear`.

---

## Langkah 5: Bersihkan Cache Laravel

```bash
php artisan config:clear
```

---

## Langkah 6: Uji Ekspor

1. Login admin, buka menu Pokja 4.
2. Klik **Cetak Laporan**, pilih bulan/tahun, satu bidang (mis. Kesehatan), format **📊 Google Sheets (Online)**.
3. Setelah dialog sukses, klik **Buka Langsung Tab Laporan**.
4. Data harus muncul mulai baris 6 tab **Kesehatan**, dan baris 2 menampilkan periode.

---

## Catatan

- Ekspor menimpa isi data lama pada rentang baris yang sama (tidak menumpuk duplikat).
- Baris judul/header template (baris 1–5) tidak diubah, hanya periode di A2 dan data mulai baris 6.
- Jika muncul error "tab … tidak ditemukan", pastikan nama tab di spreadsheet sama persis dengan tabel di atas
  (skrip tetap akan membuat tab baru dengan header baris 1 bila tab template tidak ada).
