<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Pangan;
use App\Models\Sandang;
use App\Models\Subdistrict;
use App\Models\Village;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

$user = User::first();
Auth::guard('web')->setUser($user);

$kec = Subdistrict::first();
$des = Village::where('id_subdistrict', $kec->id)->first() ?? Village::first();

DB::beginTransaction();

try {
    echo "--- TESTING CREATE & STORE PANGAN ---\n";
    $panganCtrl = new App\Http\Controllers\backend\PanganController();
    $reqPangan = new Request([
        'kecamatan_id'     => $kec->id,
        'desa_id'          => $des->id,
        'kader_pangan'     => 15,
        'beras'            => 100,
        'non_beras'        => 20,
        'peternakan'       => 5,
        'perikanan'        => 3,
        'warung_hidup'     => 12,
        'lumbung_hidup'    => 2,
        'toga'             => 8,
        'tanaman_keras'    => 25,
        'tanaman_lainnya'  => 10,
        'industri_pangan'  => 4,
        'catatan'          => 'Uji coba otomatis',
    ]);
    $resStoreP = $panganCtrl->store($reqPangan);
    $newP = Pangan::where('catatan', 'Uji coba otomatis')->first();
    echo "[OK] Laporan Pangan created with ID: {$newP->id}, UUID: {$newP->uuid}, Status: {$newP->status}\n";

    echo "--- TESTING UPDATE STATUS PANGAN (APPROVAL) ---\n";
    $reqApproveP = new Request([
        'status'  => 'Disetujui2',
        'catatan' => 'Disetujui oleh admin kabupaten'
    ]);
    $panganCtrl->update($reqApproveP, $newP->id);
    $newP->refresh();
    echo "[OK] Laporan Pangan updated to: {$newP->status}, Approved By: {$newP->approved_by}, Approved At: {$newP->approved_at}\n";

    echo "--- TESTING CREATE & STORE SANDANG ---\n";
    $sandangCtrl = new App\Http\Controllers\backend\SandangController();
    $reqSandang = new Request([
        'kecamatan_id'     => $kec->id,
        'desa_id'          => $des->id,
        'kader_sandang'    => 10,
        'industri_sandang' => 7,
        'jasa'             => 3,
        'catatan'          => 'Uji coba otomatis sandang',
    ]);
    $resStoreS = $sandangCtrl->store($reqSandang);
    $newS = Sandang::where('catatan', 'Uji coba otomatis sandang')->first();
    echo "[OK] Laporan Sandang created with ID: {$newS->id}, UUID: {$newS->uuid}, Status: {$newS->status}\n";

    echo "--- TESTING UPDATE STATUS SANDANG (APPROVAL) ---\n";
    $reqApproveS = new Request([
        'status'  => 'Disetujui2',
        'catatan' => 'Disetujui oleh admin kabupaten sandang'
    ]);
    $sandangCtrl->update($reqApproveS, $newS->id);
    $newS->refresh();
    echo "[OK] Laporan Sandang updated to: {$newS->status}, Approved By: {$newS->approved_by}, Approved At: {$newS->approved_at}\n";

    // Clean up test data rollback
    DB::rollBack();
    echo "\n=== ALL CRUD WORKFLOW TESTS PASSED (DATABASE SAFELY ROLLED BACK) ===\n";

} catch (\Throwable $e) {
    DB::rollBack();
    echo "[ERROR] " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine() . "\n";
}
