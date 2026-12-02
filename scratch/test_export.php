<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$req = Illuminate\Http\Request::create('/pokja3/export-excel', 'GET', [
    'bidang' => 'semua',
    'tahun'  => '2026'
]);

$ctrl = new App\Http\Controllers\backend\Pokja3Controller();
$res = $ctrl->exportExcel($req);

echo "HTTP STATUS: " . $res->getStatusCode() . PHP_EOL;
echo "CONTENT-TYPE: " . $res->headers->get('Content-Type') . PHP_EOL;
echo "CONTENT LENGTH: " . strlen($res->getContent()) . " bytes" . PHP_EOL;
echo "SAMPLE CONTENT (FIRST 400 CHARS):" . PHP_EOL;
echo substr($res->getContent(), 0, 400) . PHP_EOL;
