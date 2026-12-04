<?php

namespace App\Http\Controllers\backend;

use App\Models\ProgramUnggulan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DecProgramUnggulanController extends Controller
{
    public function index()
    {
        $data2 = collect();

        if (Auth::guard('web')->check()) {
            // ADMIN: Lihat yang sudah Final (Disetujui2)
            $data2 = DB::table('laporan_program_unggulan')
                ->join('users_mobile', 'laporan_program_unggulan.id_user', '=', 'users_mobile.id')
                ->join('subdistrict', 'users_mobile.id_subdistrict', '=', 'subdistrict.id')
                ->join('village', 'users_mobile.id_village', '=', 'village.id')
                ->select('laporan_program_unggulan.*', 'subdistrict.name as nama_kec', 'village.name as nama_desa')
                ->where('laporan_program_unggulan.status', 'Disetujui2')
                ->orderBy('id_pokja4_bidang4', 'desc')->get();
        } elseif (Auth::guard('pengguna')->check()) {
            $user = Auth::guard('pengguna')->user();
            if ($user->id_role == 2) {
                // KECAMATAN: Lihat yang sudah mereka ACC (Disetujui1)
                $data2 = DB::table('laporan_program_unggulan')
                    ->join('users_mobile', 'laporan_program_unggulan.id_user', '=', 'users_mobile.id')
                    ->join('subdistrict', 'users_mobile.id_subdistrict', '=', 'subdistrict.id')
                    ->join('village', 'users_mobile.id_village', '=', 'village.id')
                    ->select('laporan_program_unggulan.*', 'subdistrict.name as nama_kec', 'village.name as nama_desa')
                    ->where('users_mobile.id_subdistrict', $user->id_subdistrict)
                    ->where('laporan_program_unggulan.status', 'Disetujui1')
                    ->orderBy('id_pokja4_bidang4', 'desc')->get();
            } else {
                // DESA: Lihat milik sendiri yang sudah di-ACC
                $data2 = DB::table('laporan_program_unggulan')
                    ->join('users_mobile', 'laporan_program_unggulan.id_user', '=', 'users_mobile.id')
                    ->join('subdistrict', 'users_mobile.id_subdistrict', '=', 'subdistrict.id')
                    ->join('village', 'users_mobile.id_village', '=', 'village.id')
                    ->select('laporan_program_unggulan.*', 'subdistrict.name as nama_kec', 'village.name as nama_desa')
                    ->where('laporan_program_unggulan.id_user', $user->id)
                    ->whereIn('laporan_program_unggulan.status', ['Disetujui1', 'Disetujui2'])
                    ->orderBy('id_pokja4_bidang4', 'desc')->get();
            }
        }

        return view('backend.decprogramunggulan', compact('data2'));
    }

    public function destroy(string $id_pokja4_bidang4)
    {
        ProgramUnggulan::where('id_pokja4_bidang4', $id_pokja4_bidang4)->delete();
        return redirect()->route('decprogramunggulan.index')->with(['success' => 'Riwayat Berhasil Dihapus']);
    }
}
