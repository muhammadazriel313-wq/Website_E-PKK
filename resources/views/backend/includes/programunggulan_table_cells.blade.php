{{-- 3 sel data Program Unggulan (GKSTTB) untuk satu baris laporan: $item --}}
<td class="k-angka">{{ $item->kesehatan ?? 0 }}</td>
<td class="k-angka">{{ $item->kelestarian_lingkungan_hidup ?? 0 }}</td>
<td class="k-angka">{{ $item->perencanaan_sehat ?? 0 }}</td>
