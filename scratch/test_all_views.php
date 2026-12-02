<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first();
if ($user) {
    Illuminate\Support\Facades\Auth::guard('web')->setUser($user);
}

$views = [
    'backend.pokja3' => function() {
        $c = new App\Http\Controllers\backend\Pokja3Controller();
        return $c->index();
    },
    'backend.accpangan' => function() {
        $c = new App\Http\Controllers\backend\AccPanganController();
        return $c->index();
    },
    'backend.accsandang' => function() {
        $c = new App\Http\Controllers\backend\AccSandangController();
        return $c->index();
    },
    'backend.pangan' => function() {
        $c = new App\Http\Controllers\backend\PanganController();
        return $c->index();
    },
    'backend.sandang' => function() {
        $c = new App\Http\Controllers\backend\SandangController();
        return $c->index();
    },
    'backend.input_pangan' => function() {
        $c = new App\Http\Controllers\backend\PanganController();
        return $c->create();
    },
    'backend.input_sandang' => function() {
        $c = new App\Http\Controllers\backend\SandangController();
        return $c->create();
    },
    'backend.decpangan' => function() {
        $c = new App\Http\Controllers\backend\DecPanganController();
        return $c->index();
    },
    'backend.decsandang' => function() {
        $c = new App\Http\Controllers\backend\DecSandangController();
        return $c->index();
    },
];

$allPassed = true;
foreach ($views as $name => $fn) {
    try {
        $res = $fn();
        if ($res instanceof Illuminate\View\View) {
            $html = $res->render();
            echo "[OK] {$name} (Rendered: " . strlen($html) . " bytes)\n";
        } else {
            echo "[OK] {$name} (Response type: " . get_class($res) . ")\n";
        }
    } catch (\Throwable $e) {
        $allPassed = false;
        echo "[ERROR] {$name}: " . $e->getMessage() . "\n";
        echo "  in " . $e->getFile() . ":" . $e->getLine() . "\n";
    }
}

if ($allPassed) {
    echo "\n=== ALL 9 POKJA 3 VIEWS RENDERED SUCCESSFULLY WITHOUT ERROR! ===\n";
}
