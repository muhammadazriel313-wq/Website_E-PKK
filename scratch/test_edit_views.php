<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
if ($user) {
    Illuminate\Support\Facades\Auth::guard('web')->setUser($user);
}

$pangan = App\Models\Pangan::first();
$sandang = App\Models\Sandang::first();

if ($pangan) {
    $c = new App\Http\Controllers\backend\PanganController();
    $view = $c->edit($pangan->id);
    echo "[OK] PanganController@edit (Rendered: " . strlen($view->render()) . " bytes)\n";
} else {
    echo "[WARN] No Pangan data found\n";
}

if ($sandang) {
    $c = new App\Http\Controllers\backend\SandangController();
    $view = $c->edit($sandang->id);
    echo "[OK] SandangController@edit (Rendered: " . strlen($view->render()) . " bytes)\n";
} else {
    echo "[WARN] No Sandang data found\n";
}
