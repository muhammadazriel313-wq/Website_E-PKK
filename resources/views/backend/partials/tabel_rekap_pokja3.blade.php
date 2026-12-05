@php
  $rekapPokja3 = $rekapPokja3 ?? collect();
  $tot = [
    'kader_pangan' => 0, 'kader_sandang' => 0, 'kader_tata_laksana' => 0,
    'beras' => 0, 'non_beras' => 0, 'peternakan' => 0, 'perikanan' => 0,
    'warung_hidup' => 0, 'lumbung_hidup' => 0, 'toga' => 0, 'tanaman_keras' => 0, 'tanaman_lainnya' => 0,
    'industri_pangan' => 0, 'industri_sandang' => 0, 'industri_jasa' => 0,
    'rumah_layak' => 0, 'rumah_tidak_layak' => 0,
  ];
@endphp

<h3 style="background: none; padding: 0 0 6px 0; margin: 0 0 8px 0; font-size: 14px; font-weight: bold;">POKJA III</h3>
<table style="width: 100%; border-collapse: collapse; font-size: 9px; margin-bottom: 25px; text-align: center;">
  <thead>
    <tr style="background: #f8fafc; font-weight: bold;">
      <th rowspan="3" style="vertical-align: middle; width: 26px;">NO</th>
      <th rowspan="3" style="vertical-align: middle; min-width: 90px;">NAMA WILAYAH</th>
      <th colspan="3" style="vertical-align: middle;">JUMLAH KADER</th>
      <th colspan="9" style="vertical-align: middle;">PANGAN</th>
      <th colspan="3" style="vertical-align: middle;">JUMLAH INDUSTRI RUMAH</th>
      <th colspan="2" style="vertical-align: middle;">JUMLAH RUMAH</th>
      <th rowspan="3" style="vertical-align: middle; min-width: 70px;">KETERANGAN</th>
    </tr>
    <tr style="background: #f8fafc; font-weight: bold;">
      <th rowspan="2" style="vertical-align: middle;">PANGAN</th>
      <th rowspan="2" style="vertical-align: middle;">SANDANG</th>
      <th rowspan="2" style="vertical-align: middle;">TATA LAKSANA RUMAH TANGGA</th>
      <th colspan="2" style="vertical-align: middle;">MAKANAN</th>
      <th colspan="7" style="vertical-align: middle;">PEMANFAATAN PEKARANGAN/HATINYA PKK</th>
      <th rowspan="2" style="vertical-align: middle;">PANGAN</th>
      <th rowspan="2" style="vertical-align: middle;">SANDANG</th>
      <th rowspan="2" style="vertical-align: middle;">JASA</th>
      <th rowspan="2" style="vertical-align: middle;">SEHAT DAN LAYAK HUNI</th>
      <th rowspan="2" style="vertical-align: middle;">TIDAK SEHAT DAN TIDAK LAYAK HUNI</th>
    </tr>
    <tr style="background: #f8fafc; font-weight: bold;">
      <th style="vertical-align: middle;">BERAS</th>
      <th style="vertical-align: middle;">NON BERAS</th>
      <th style="vertical-align: middle;">PETERNAKAN</th>
      <th style="vertical-align: middle;">PERIKANAN</th>
      <th style="vertical-align: middle;">WARUNG HIDUP</th>
      <th style="vertical-align: middle;">LUMBUNG HIDUP</th>
      <th style="vertical-align: middle;">TOGA</th>
      <th style="vertical-align: middle;">TANAMAN KERAS</th>
      <th style="vertical-align: middle;">LAINNYA</th>
    </tr>
    <tr style="background: #f1f5f9; font-weight: bold;">
      @for ($col = 1; $col <= 20; $col++)
        <th>{{ $col }}</th>
      @endfor
    </tr>
  </thead>
  <tbody>
    @forelse ($rekapPokja3 as $idx => $row)
      @php
        foreach ($tot as $k => $v) {
          $tot[$k] += (int) ($row[$k] ?? 0);
        }
      @endphp
      <tr>
        <td>{{ $idx + 1 }}</td>
        <td style="text-align: left;">{{ $row['nama_wilayah'] ?? '-' }}</td>
        <td>{{ $row['kader_pangan'] ?? 0 }}</td>
        <td>{{ $row['kader_sandang'] ?? 0 }}</td>
        <td>{{ $row['kader_tata_laksana'] ?? 0 }}</td>
        <td>{{ $row['beras'] ?? 0 }}</td>
        <td>{{ $row['non_beras'] ?? 0 }}</td>
        <td>{{ $row['peternakan'] ?? 0 }}</td>
        <td>{{ $row['perikanan'] ?? 0 }}</td>
        <td>{{ $row['warung_hidup'] ?? 0 }}</td>
        <td>{{ $row['lumbung_hidup'] ?? 0 }}</td>
        <td>{{ $row['toga'] ?? 0 }}</td>
        <td>{{ $row['tanaman_keras'] ?? 0 }}</td>
        <td>{{ $row['tanaman_lainnya'] ?? 0 }}</td>
        <td>{{ $row['industri_pangan'] ?? 0 }}</td>
        <td>{{ $row['industri_sandang'] ?? 0 }}</td>
        <td>{{ $row['industri_jasa'] ?? 0 }}</td>
        <td>{{ $row['rumah_layak'] ?? 0 }}</td>
        <td>{{ $row['rumah_tidak_layak'] ?? 0 }}</td>
        <td style="text-align: left;">{{ $row['keterangan'] ?? '-' }}</td>
      </tr>
    @empty
      <tr>
        <td colspan="20" style="padding: 12px;"><i>Tidak ada data laporan untuk dicetak pada periode ini</i></td>
      </tr>
    @endforelse
  </tbody>
  <tfoot>
    <tr style="background: #f2f2f2; font-weight: bold;">
      <td></td>
      <td>JUMLAH</td>
      <td>{{ $tot['kader_pangan'] }}</td>
      <td>{{ $tot['kader_sandang'] }}</td>
      <td>{{ $tot['kader_tata_laksana'] }}</td>
      <td>{{ $tot['beras'] }}</td>
      <td>{{ $tot['non_beras'] }}</td>
      <td>{{ $tot['peternakan'] }}</td>
      <td>{{ $tot['perikanan'] }}</td>
      <td>{{ $tot['warung_hidup'] }}</td>
      <td>{{ $tot['lumbung_hidup'] }}</td>
      <td>{{ $tot['toga'] }}</td>
      <td>{{ $tot['tanaman_keras'] }}</td>
      <td>{{ $tot['tanaman_lainnya'] }}</td>
      <td>{{ $tot['industri_pangan'] }}</td>
      <td>{{ $tot['industri_sandang'] }}</td>
      <td>{{ $tot['industri_jasa'] }}</td>
      <td>{{ $tot['rumah_layak'] }}</td>
      <td>{{ $tot['rumah_tidak_layak'] }}</td>
      <td></td>
    </tr>
  </tfoot>
</table>
