<?php
require "vendor/autoload.php";
$app = require_once "bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$tables = ["laporan_pangan", "laporan_sandang", "laporan_perumahan", "laporan_penghayatan_n_pengamalan", "laporan_kesehatan"];
foreach($tables as $t) {
    echo $t . ": " . json_encode(Illuminate\Support\Facades\DB::table($t)->pluck("status")->unique()->values()) . PHP_EOL;
}

