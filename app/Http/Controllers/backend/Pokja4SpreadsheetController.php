<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class Pokja4SpreadsheetController extends Controller
{
    public function export(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'tahun' => ['required', 'integer', 'min:2021', 'max:' . (now()->year + 1)],
            'bulan' => ['nullable', 'integer', 'between:1,12', 'required_if:bidang,rekap_buku_bulanan'],
            'bidang' => ['required', 'in:rekap_buku_bulanan,rekap_buku_tahunan,kader,inovasi_prioritas,inovasi_unggulan'],
            'sub_bidang' => ['nullable', 'in:semua,rekap_bulanan,rekap_tahunan,posyandu,kegiatan_pokja4'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Periksa pilihan bulan, tahun, dan bidang.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $scriptUrl = (string) config('services.sheets.script_url', '');
        $triggerToken = (string) config('services.sheets.trigger_token', '');
        $spreadsheetUrl = (string) config('services.sheets.spreadsheet_url', '');
        $spreadsheetId = preg_match('~/d/([A-Za-z0-9_-]{20,})~', $spreadsheetUrl, $matches) ? $matches[1] : '';

        if ($scriptUrl === '' || $triggerToken === '' || $spreadsheetId === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Integrasi spreadsheet belum dikonfigurasi. Hubungi pengelola aplikasi.',
            ], 503);
        }

        $exported = app(Pokja4Controller::class)->getExportData($request)->getData(true);
        if (($exported['status'] ?? null) === 'empty') {
            return response()->json([
                'status' => 'empty',
                'message' => $exported['message'] ?? 'Tidak ada data laporan yang valid pada periode tersebut.',
            ]);
        }
        if (($exported['status'] ?? null) !== 'success' || !is_array($exported['data'] ?? null)) {
            return response()->json([
                'status' => 'error',
                'message' => $exported['message'] ?? 'Data laporan tidak dapat dibaca.',
            ], 422);
        }

        $filters = $validator->validated();
        $tahun = (int) $filters['tahun'];
        $bulan = isset($filters['bulan']) ? (int) $filters['bulan'] : null;
        $bidang = $filters['bidang'];
        $subBidang = $filters['sub_bidang'] ?? 'semua';
        $rows = $exported['data'];

        try {
            $options = ['allow_redirects' => ['max' => 5, 'strict' => false]];
            $caBundle = $this->caBundlePath();
            if ($caBundle !== null) {
                $options['verify'] = $caBundle;
            }

            $response = Http::timeout(120)
                ->withOptions($options)
                ->asJson()
                ->post($scriptUrl, [
                    'token' => $triggerToken,
                    'pokja' => 'POKJA 4',
                    'bidang' => $bidang,
                    'sub_bidang' => $subBidang,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'spreadsheet_id' => $spreadsheetId,
                    'spreadsheet_url' => $spreadsheetUrl,
                    'data' => $rows,
                ]);

            if (!$response->successful()) {
                Log::warning('Pokja 4 spreadsheet Web App returned an unsuccessful HTTP status.', ['status' => $response->status()]);
                return response()->json([
                    'status' => 'error',
                    'message' => 'Spreadsheet tidak dapat diperbarui. Coba lagi atau hubungi pengelola aplikasi.',
                ], 502);
            }

            $result = $response->json();
            if (!is_array($result)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Spreadsheet mengembalikan respons yang tidak dapat dibaca.',
                ], 502);
            }
            if (($result['status'] ?? null) === 'empty') {
                return response()->json([
                    'status' => 'empty',
                    'message' => $result['message'] ?? 'Tidak ada data laporan yang valid pada periode tersebut.',
                ]);
            }
            if (($result['status'] ?? null) !== 'success') {
                return response()->json([
                    'status' => 'error',
                    'message' => isset($result['message']) ? (string) $result['message'] : 'Spreadsheet menolak permintaan ekspor.',
                ], 502);
            }

            $sheetId = $result['sheet_id'] ?? null;
            $count = $result['count'] ?? null;
            if (!is_int($sheetId) || $sheetId < 0 || !is_int($count) || $count !== count($rows)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Spreadsheet mengembalikan hasil yang tidak lengkap.',
                ], 502);
            }

            $baseUrl = preg_replace('~/edit(?:[?#].*)?$~', '/edit', $spreadsheetUrl) ?: rtrim($spreadsheetUrl, '/');

            return response()->json([
                'status' => 'success',
                'message' => isset($result['message']) ? (string) $result['message'] : 'Spreadsheet berhasil diperbarui.',
                'count' => $count,
                'tab_url' => $baseUrl . '#gid=' . $sheetId,
            ]);
        } catch (Throwable $exception) {
            Log::error('Pokja 4 spreadsheet export failed.', [
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);
            return response()->json([
                'status' => 'error',
                'message' => 'Spreadsheet tidak dapat diperbarui. Periksa koneksi dan coba lagi.',
            ], 502);
        }
    }

    // XAMPP: php.ini tanpa curl.cainfo membuat cURL menolak HTTPS Google.
    private function caBundlePath(): ?string
    {
        if (ini_get('curl.cainfo') !== '') {
            return null;
        }

        $xamppRoot = dirname(PHP_BINARY, 2);
        $candidates = [
            $xamppRoot . DIRECTORY_SEPARATOR . 'apache' . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'curl-ca-bundle.crt',
            dirname(PHP_BINARY) . DIRECTORY_SEPARATOR . 'extras' . DIRECTORY_SEPARATOR . 'ssl' . DIRECTORY_SEPARATOR . 'cacert.pem',
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }
}