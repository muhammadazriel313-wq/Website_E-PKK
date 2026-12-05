<?php
require "vendor/autoload.php";
$app = require_once "bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Pangan;
use Illuminate\Http\Request;

echo "=== TEST GENUINE PANGAN (KP3B1-2CABWF, ID: 8) ===" . PHP_EOL;
$controller = app(\App\Http\Controllers\backend\PanganController::class);

// 1. Admin menolak laporan
$requestTolak = new Request([
    'status' => 'Ditolak',
    'catatan' => 'Perbaiki jumlah kader pangan',
    'kader_pangan' => 5
]);

$controller->update($requestTolak, '8');
$p = Pangan::find(8);
echo "1. Status setelah Admin tolak: " . $p->status . " | Catatan: " . $p->catatan . PHP_EOL;

// 2. Desa upload ulang lewat API
$riwayatController = app(\App\Http\Controllers\Api\RiwayatController::class);
$apiRequest = new Request([
    'uuid' => $p->uuid,
    'org_id' => 3,
    'data' => [
        'kader_pangan' => 10,
    ]
]);

$apiResponse = $riwayatController->updateLaporan($apiRequest);
echo "2. API Response: " . $apiResponse->getContent() . PHP_EOL;

$pAfter = Pangan::find(8);
echo "3. Status setelah Desa upload ulang: " . $pAfter->status . " | Kader pangan: " . $pAfter->kader_pangan . PHP_EOL;

if ($pAfter->status === 'Proses' && $pAfter->kader_pangan === 10) {
    echo "SUCCESS: 100% BERHASIL!" . PHP_EOL;
} else {
    echo "FAILED!" . PHP_EOL;
}

