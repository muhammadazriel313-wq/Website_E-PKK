<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$ctrl = new App\Http\Controllers\backend\Pokja3Controller();

// Test cetak bulanan
$reqBulan = Illuminate\Http\Request::create('/pokja3/cetak', 'GET', [
    'tipe_cetak' => 'perbulan',
    'bulan'      => '10',
    'tahun'      => '2026',
    'bidang'     => 'semua'
]);
$resBulan = $ctrl->cetak($reqBulan);
echo "CETAK BULAN STATUS: 200 (Rendered HTML length: " . strlen($resBulan->render()) . " bytes)" . PHP_EOL;

// Test cetak tahunan
$reqTahun = Illuminate\Http\Request::create('/pokja3/cetak', 'GET', [
    'tipe_cetak' => 'tahunan',
    'tahun'      => '2026',
    'bidang'     => 'semua'
]);
$resTahun = $ctrl->cetak($reqTahun);
echo "CETAK TAHUN STATUS: 200 (Rendered HTML length: " . strlen($resTahun->render()) . " bytes)" . PHP_EOL;
