<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class Pokja1SpreadsheetExportData
{
    private const PENGHAYATAN_FIELDS = [
        'kisah_kegiatan', 'kisah_vol', 'kisah_metode', 'kisah_sasaran',
        'krisan_kegiatan', 'krisan_vol', 'krisan_metode', 'krisan_sasaran',
        'kilas_kegiatan', 'kilas_vol', 'kilas_metode', 'kilas_sasaran',
        'kiat_kegiatan', 'kiat_vol', 'kiat_metode', 'kiat_sasaran',
        'kisak_kegiatan', 'kisak_vol', 'kisak_metode', 'kisak_sasaran',
        'pkbn_kegiatan', 'pkbn_vol', 'pkbn_metode', 'pkbn_sasaran',
    ];

    public function get(int $tahun, ?int $bulan, string $bidang): array
    {
        return $this->build($tahun, $bulan, $bidang, null);
    }

    public function getForDistrict(int $tahun, ?int $bulan, string $bidang, int $idSubdistrict, array $statuses): array
    {
        return $this->build($tahun, $bulan, $bidang, [
            'id_subdistrict' => $idSubdistrict,
            'statuses' => $statuses,
        ]);
    }

    private function build(int $tahun, ?int $bulan, string $bidang, ?array $district): array
    {
        if (!in_array($bidang, ['semua', 'penghayatan'], true)) {
            throw ValidationException::withMessages(['bidang' => 'Bidang yang dipilih tidak valid.']);
        }

        return [
            'penghayatan' => $this->penghayatan($tahun, $bulan, $district),
        ];
    }

    private function baseQuery(string $table, int $tahun, ?int $bulan, ?array $district = null)
    {
        $query = DB::table($table . ' as laporan')
            ->leftJoin('users_mobile as pengguna', 'laporan.id_user', '=', 'pengguna.id')
            ->leftJoin('subdistrict as kecamatan', 'pengguna.id_subdistrict', '=', 'kecamatan.id')
            ->leftJoin('village as desa', 'pengguna.id_village', '=', 'desa.id')
            ->whereYear('laporan.created_at', $tahun)
            ->when($bulan !== null, fn ($query) => $query->whereMonth('laporan.created_at', $bulan))
            ->select('laporan.*', 'kecamatan.name as nama_kecamatan', 'desa.name as nama_desa');

        if ($district === null) {
            return $query->where('laporan.status', 'Disetujui2');
        }

        return $query->where(function ($groupedQuery) use ($district) {
            $groupedQuery->where(function ($q) use ($district) {
                $q->where('pengguna.id_role', 1)
                    ->where('pengguna.id_subdistrict', $district['id_subdistrict'])
                    ->whereIn('laporan.status', $district['statuses']);
            })->orWhere(function ($q) use ($district) {
                $q->where('pengguna.id_role', 2)
                    ->where('pengguna.id_subdistrict', $district['id_subdistrict'])
                    ->whereIn('laporan.status', ['Proses', 'proses', 'PROSES', 'Disetujui2']);
            });
        });
    }

    private function orderQuery($query, ?array $district, string $primaryKey)
    {
        if ($district !== null) {
            return $query->orderBy('desa.name')->orderBy('laporan.created_at')->orderBy('laporan.' . $primaryKey);
        }

        return $query->orderBy('laporan.created_at')->orderBy('laporan.' . $primaryKey);
    }

    private function penghayatan(int $tahun, ?int $bulan, ?array $district = null): array
    {
        $rows = $this->orderQuery($this->baseQuery('laporan_penghayatan_n_pengamalan', $tahun, $bulan, $district), $district, 'id_pokja1_bidang1')
            ->get();

        $kaderRows = $this->kader($tahun, $bulan, $district);
        $kaderPerDesa = [];
        foreach ($kaderRows as $kader) {
            $kaderPerDesa[$this->desaKey($kader['kecamatan'], $kader['desa'])][] = $kader;
        }

        $desaSudahTampil = [];
        $result = $rows->map(function ($item) use (&$desaSudahTampil, $kaderPerDesa) {
            $key = $this->desaKey($item->nama_kecamatan, $item->nama_desa);
            $desaSudahTampil[$key] = true;
            $kader = $this->closestKader($kaderPerDesa[$key] ?? [], $item->created_at);

            $row = [
                'id' => 'penghayatan:' . $item->id_pokja1_bidang1,
                'kecamatan' => $item->nama_kecamatan,
                'desa' => $item->nama_desa,
                'jumlah_kader' => $kader['jumlah_kader'] ?? '-',
            ];
            foreach (self::PENGHAYATAN_FIELDS as $field) {
                $row[$field] = $item->{$field};
            }
            $row['status'] = $item->status;
            $row['tanggal'] = $item->created_at;

            return $row;
        })->all();

        foreach (array_reverse($kaderRows) as $kader) {
            $key = $this->desaKey($kader['kecamatan'], $kader['desa']);
            if (isset($desaSudahTampil[$key])) {
                continue;
            }
            $desaSudahTampil[$key] = true;

            $row = [
                'id' => $kader['id'],
                'kecamatan' => $kader['kecamatan'],
                'desa' => $kader['desa'],
                'jumlah_kader' => $kader['jumlah_kader'] ?? '-',
            ];
            foreach (self::PENGHAYATAN_FIELDS as $field) {
                $row[$field] = '-';
            }
            $row['status'] = $kader['status'];
            $row['tanggal'] = $kader['tanggal'];

            $result[] = $row;
        }

        return $result;
    }

    private function closestKader(array $kaders, $targetTanggal): ?array
    {
        if (empty($kaders)) {
            return null;
        }

        $targetTs = $targetTanggal ? strtotime((string) $targetTanggal) : false;
        if ($targetTs === false) {
            return end($kaders) ?: null;
        }

        $best = null;
        $bestDiff = PHP_INT_MAX;
        foreach ($kaders as $kader) {
            $kaderTs = !empty($kader['tanggal']) ? strtotime((string) $kader['tanggal']) : false;
            $diff = $kaderTs !== false ? abs($kaderTs - $targetTs) : PHP_INT_MAX;
            if ($best === null || $diff <= $bestDiff) {
                $best = $kader;
                $bestDiff = $diff;
            }
        }

        return $best;
    }

    private function desaKey(?string $kecamatan, ?string $desa): string
    {
        return strtolower(trim(($kecamatan ?? '') . '|' . ($desa ?? '')));
    }

    private function kader(int $tahun, ?int $bulan, ?array $district = null): array
    {
        $hasJumlahKader = Schema::hasColumn('laporan_kader_pokja1', 'jumlah_kader');
        $hasKaderUmum = Schema::hasColumn('laporan_kader_pokja1', 'kader_umum');
        $hasKaderKhusus = Schema::hasColumn('laporan_kader_pokja1', 'kader_khusus');

        $query = $this->orderQuery($this->baseQuery('laporan_kader_pokja1', $tahun, $bulan, $district), $district, 'id_kader_pokja1');

        if (!$hasJumlahKader || !$hasKaderUmum || !$hasKaderKhusus) {
            $columns = [
                'laporan.id_kader_pokja1',
                'laporan.created_at',
                'laporan.status',
                'kecamatan.name as nama_kecamatan',
                'desa.name as nama_desa',
            ];
            if ($hasJumlahKader) $columns[] = 'laporan.jumlah_kader';
            if ($hasKaderUmum) $columns[] = 'laporan.kader_umum';
            if ($hasKaderKhusus) $columns[] = 'laporan.kader_khusus';
            $query->select($columns);
        }

        return $query->get()->map(function ($item) use ($hasJumlahKader, $hasKaderUmum, $hasKaderKhusus) {
            $jumlahKader = $hasJumlahKader ? ($item->jumlah_kader ?? null) : null;
            if ($jumlahKader === null && (($hasKaderUmum && $item->kader_umum !== null) || ($hasKaderKhusus && $item->kader_khusus !== null))) {
                $jumlahKader = (int) ($item->kader_umum ?? 0) + (int) ($item->kader_khusus ?? 0);
            }

            return [
                'id' => 'kader:' . $item->id_kader_pokja1,
                'kecamatan' => $item->nama_kecamatan,
                'desa' => $item->nama_desa,
                'jumlah_kader' => $jumlahKader,
                'status' => $item->status,
                'tanggal' => $item->created_at,
            ];
        })->all();
    }
}
