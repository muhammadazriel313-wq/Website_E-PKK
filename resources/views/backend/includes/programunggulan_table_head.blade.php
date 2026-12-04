{{-- Header tabel Program Unggulan (GKSTTB) sesuai Buku 4 Pokja IV (kolom 25-27).
     Parameter opsional:
       $extra   = daftar judul kolom tambahan di kanan, mis. ['Catatan','Status','Tanggal','Aksi']
       $showKec = true/false, default: true jika login sebagai kabupaten (guard web) --}}
@php
  $extra   = $extra ?? [];
  $showKec = $showKec ?? Auth::guard('web')->check();
@endphp
<thead>
  <tr>
    <th rowspan="2" class="k-no">No</th>
    @if ($showKec)
      <th rowspan="2" class="k-wil">Kecamatan</th>
      <th rowspan="2" class="k-wil">Desa</th>
    @else
      <th rowspan="2" class="k-wil">Desa</th>
    @endif
    <th colspan="3" class="k-main">Program Unggulan (GKSTTB)</th>
    @foreach ($extra as $label)
      <th rowspan="2" class="k-extra">{{ $label }}</th>
    @endforeach
  </tr>
  <tr>
    <th class="k-leaf">Kesehatan</th>
    <th class="k-leaf">Kelestarian Lingkungan Hidup</th>
    <th class="k-leaf">Perencanaan Sehat</th>
  </tr>
  {{-- Baris nomor kolom, seperti di Buku 4 --}}
  <tr class="k-num">
    <th>1</th>
    <th @if ($showKec) colspan="2" @endif>2</th>
    @for ($i = 25; $i <= 27; $i++)
      <th>{{ $i }}</th>
    @endfor
    @foreach ($extra as $label)
      <th>-</th>
    @endforeach
  </tr>
</thead>
