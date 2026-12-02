const fs = require('fs');

const matches = JSON.parse(fs.readFileSync('scratch/detailed_matches.json', 'utf8'));

const rows = [];
matches.forEach((m, idx) => {
  const f = m.file;
  const l = m.line;
  const raw = m.raw;
  const trimmed = m.trimmed;

  let menu = '';
  let jenis = '';
  let teksSekarang = trimmed;
  let teksBaru = '-';
  let cakupan = 'Tidak';
  let alasan = '';

  if (f.includes('bidangumum')) menu = 'Bidang Umum';
  else if (f.includes('penghayatan')) menu = 'Pokja 1 - Penghayatan Dan Pengamalan Pancasila';
  else if (f.includes('gotongroyong')) menu = 'Pokja 1 - Gotong Royong';
  else if (f.includes('laporanpokja1')) menu = 'Pokja 1 - Kader Pokja 1';
  else if (f.includes('pokja1')) menu = 'Pokja 1 (Semua Sub-bidang)';
  else if (f.includes('pendidikan')) menu = 'Pokja 2 - Pendidikan Dan Ketrampilan';
  else if (f.includes('pengembangan')) menu = 'Pokja 2 - Pengembangan Kehidupan Berkoperasi';
  else if (f.includes('pokja2')) menu = 'Pokja 2 (Semua Sub-bidang)';
  else if (f.includes('pangan')) menu = 'Pokja 3 - Pangan';
  else if (f.includes('sandang')) menu = 'Pokja 3 - Sandang';
  else if (f.includes('perumahan')) menu = 'Pokja 3 - Perumahan dan Tata Laksana Rumah Tangga';
  else if (f.includes('laporanpokja3')) menu = 'Pokja 3 - Kader Pokja 3';
  else if (f.includes('pokja3')) menu = 'Pokja 3 (Semua Sub-bidang)';
  else if (f.includes('kesehatan')) menu = 'Pokja 4 - Kesehatan';
  else if (f.includes('kelestarian')) menu = 'Pokja 4 - Kelestarian Lingkungan Hidup';
  else if (f.includes('perencanaan')) menu = 'Pokja 4 - Perencanaan Sehat';
  else if (f.includes('laporanpokja4')) menu = 'Pokja 4 - Kader Pokja 4';
  else if (f.includes('pokja4')) menu = 'Pokja 4 (Semua Sub-bidang)';
  else if (f.includes('inovasi')) menu = 'Inovasi / Kegiatan Khusus';
  else if (f.includes('berita')) menu = 'Berita';
  else if (f.includes('pengumuman')) menu = 'Pengumuman';

  if (f.includes('berita') || f.includes('pengumuman')) {
    cakupan = 'Tidak';
    alasan = 'Bukan halaman Kegiatan (modul ' + menu + ')';
    jenis = 'Luar Cakupan (' + menu + ')';
  } else if (trimmed.startsWith('{{--') || trimmed.startsWith('/*')) {
    cakupan = 'Tidak';
    alasan = 'Komentar kode';
    jenis = 'Komentar';
  } else if (trimmed.includes('alt=') || trimmed.includes('data-title=')) {
    cakupan = 'Tidak';
    alasan = 'Atribut HTML img alt / data-title';
    jenis = 'Atribut HTML';
  } else if (trimmed.includes('{{ $') || trimmed.includes('value="{{ $')) {
    cakupan = 'Tidak';
    alasan = 'Variabel/nilai data kolom database ($item->deskripsi)';
    jenis = 'Binding Nilai Data';
  } else if (trimmed.includes('name="deskripsi"') || trimmed.includes('id="deskripsi"')) {
    cakupan = 'Tidak';
    alasan = 'Nama field form/ID elemen (tidak boleh diubah)';
    jenis = 'Atribut Form';
  } else if (trimmed.includes('oninvalid=')) {
    cakupan = 'Tidak';
    alasan = 'Pesan validasi HTML5 form (tidak boleh diubah)';
    jenis = 'Validasi Form';
  } else if (trimmed.includes('placeholder=')) {
    cakupan = 'Tidak';
    alasan = 'Placeholder form input (tidak boleh diubah)';
    jenis = 'Placeholder';
  } else if (trimmed === 'Deskripsi' || trimmed === '<th width="30%">Deskripsi</th>' || trimmed === '<th width="47%">Deskripsi</th>') {
    if (f.startsWith('resources/views/backend/cetak_')) {
      jenis = 'Header Tabel Cetak';
      teksSekarang = trimmed;
      if (trimmed === 'Deskripsi') {
        teksBaru = 'Nama Kegiatan';
      } else {
        teksBaru = trimmed.replace('Deskripsi', 'Nama Kegiatan');
      }
      cakupan = 'Ya';
      alasan = 'Header kolom cetak/PDF kegiatan';
    } else if (f.startsWith('resources/views/backend/galeri')) {
      jenis = 'Header Tabel Kegiatan';
      teksSekarang = 'Deskripsi';
      teksBaru = 'Nama Kegiatan';
      cakupan = 'Ya';
      alasan = 'Header kolom tabel halaman Kegiatan';
    }
  } else if (trimmed.includes('Deskripsi :') || trimmed.includes('Deskripsi:')) {
    jenis = 'Label Form Detail';
    teksSekarang = trimmed;
    teksBaru = trimmed.replace(/Deskripsi(\s*:)/, 'Nama Kegiatan$1');
    cakupan = 'Ya';
    alasan = 'Label tampilan form detail kegiatan';
  } else if (trimmed.includes('<label for="deskripsi"')) {
    cakupan = 'Tidak';
    alasan = 'Tag pembuka label (teks label ada di baris berikutnya)';
    jenis = 'Tag HTML';
  } else {
    jenis = 'Lainnya';
    alasan = 'Perlu cek manual';
  }

  rows.push({
    file: f,
    line: l,
    menu: menu,
    jenis: jenis,
    teksSekarang: teksSekarang,
    teksBaru: teksBaru,
    cakupan: cakupan,
    alasan: alasan
  });
});

console.log('Total categorized:', rows.length);
const yaRows = rows.filter(r => r.cakupan === 'Ya');
console.log('Total Cakupan = YA:', yaRows.length);
const tidakRows = rows.filter(r => r.cakupan === 'Tidak');
console.log('Total Cakupan = TIDAK:', tidakRows.length);

fs.writeFileSync('scratch/categorized_table.json', JSON.stringify(rows, null, 2));

console.log('\n--- DAFTAR CAKUPAN = YA ---');
yaRows.forEach((r, i) => {
  console.log((i+1) + '. ' + r.file + ':' + r.line + ' | ' + r.menu + ' | ' + r.jenis + ' | \"' + r.teksSekarang + '\" -> \"' + r.teksBaru + '\"');
});

