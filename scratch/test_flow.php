<?php
require "vendor/autoload.php";
$app = require_once "bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Pangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

echo "=== 1. TEST UPDATE PANGAN CONTROLLER KE DITOLAK ===" . PHP_EOL;
$controller = app(\App\Http\Controllers\backend\PanganController::class);

$request = new Request([
    'status' => 'Ditolak',
    'catatan' => 'Data perlu dicek kembali bagian industri pangan',
    'kader_pangan' => 2,
    'industri_pangan' => 25
]);

$response = $controller->update($request, '13');
$pangan = Pangan::find(13);
echo "Status setelah update admin: " . $pangan->status . PHP_EOL;
echo "Catatan: " . $pangan->catatan . PHP_EOL;

if ($pangan->status !== 'Ditolak') {
    echo "ERROR: status bukan Ditolak!" . PHP_EOL;
    exit(1);
}
echo "BERHASIL: Status berubah menjadi Ditolak!" . PHP_EOL;

echo PHP_EOL . "=== 2. TEST UPDATE TANPA CATATAN (OPSIONAL) ===" . PHP_EOL;
$requestNoCatatan = new Request([
    'status' => 'Ditolak',
    'catatan' => null,
    'kader_pangan' => 2,
    'industri_pangan' => 25
]);
$controller->update($requestNoCatatan, '13');
$pangan = Pangan::find(13);
echo "Status tanpa catatan: " . $pangan->status . PHP_EOL;
echo "Catatan bernilai: " . var_export($pangan->catatan, true) . PHP_EOL;

echo PHP_EOL . "=== 3. TEST MOBILE UPLOAD ULANG VIA API /report/update ===" . PHP_EOL;
$riwayatController = app(\App\Http\Controllers\Api\RiwayatController::class);

$apiRequest = new Request([
    'uuid' => 'KP3B2-AI0RWJ',
    'org_id' => 3,
    'data' => [
        'industri_pangan' => 30,
        'status' => 'Proses'
    ]
]);

$apiResponse = $riwayatController->updateLaporan($apiRequest);
$apiData = json_decode($apiResponse->getContent(), true);
echo "API Response: " . json_encode($apiData) . PHP_EOL;

$panganAfter = Pangan::find(13);
echo "Status setelah desa upload ulang: " . $panganAfter->status . PHP_EOL;
echo "Industri pangan setelah desa upload ulang: " . $panganAfter->industri_pangan . PHP_EOL;

if ($panganAfter->status === 'Proses' && $panganAfter->industri_pangan === 30) {
    echo "BERHASIL: Alur lengkap berjalan 100%!" . PHP_EOL;
} else {
    echo "ERROR: Alur tidak sesuai harapan!" . PHP_EOL;
}

// Reset kembali industri_pangan ke 25 untuk data asli
$panganAfter->industri_pangan = 25;
$panganAfter->save();
echo "Data industri pangan di-reset ke 25." . PHP_EOL;

