<?php

namespace App\Http\Controllers\backend;

use App\Models\ProgramUnggulan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProgramUnggulanController extends Controller
{
    public function index()
    {
        $data = collect();

        if (Auth::guard('web')->check()) {
            $data = DB::table('laporan_program_unggulan')
                ->leftJoin('users_mobile', 'laporan_program_unggulan.id_user', '=', 'users_mobile.id')
                ->leftJoin('subdistrict', 'users_mobile.id_subdistrict', '=', 'subdistrict.id')
                ->leftJoin('village', 'users_mobile.id_village', '=', 'village.id')
                ->select('laporan_program_unggulan.*', 'subdistrict.name as nama_kec', 'village.name as nama_desa')
                ->where(function ($query) {
                    // LAPORAN DARI DESA
                    $query->where(function ($q) {
                        $q->where('users_mobile.id_role', 1)
                            ->whereIn(
                                'laporan_program_unggulan.status',
                                ['Disetujui1', 'disetujui1', 'DISETUJUI1']
                            );
                    })
                        // LAPORAN DARI MOBILE KECAMATAN
                        ->orWhere(function ($q) {
                            $q->where('users_mobile.id_role', 2)
                                ->whereIn(
                                    'laporan_program_unggulan.status',
                                    ['Proses', 'proses', 'PROSES', 'Menunggu', 'menunggu', 'MENUNGGU']
                                );
                        });
                })
                ->orderBy('laporan_program_unggulan.id_pokja4_bidang4', 'desc')
                ->get();

            return view('backend.programunggulan', compact('data'));
        }
        if (Auth::guard('pengguna')->check()) {
            $user = Auth::guard('pengguna')->user();

            if ($user->id_role == 2) { // KECAMATAN
                $data = DB::table('laporan_program_unggulan')
                    ->leftJoin('users_mobile', 'laporan_program_unggulan.id_user', '=', 'users_mobile.id')
                    ->leftJoin('subdistrict', 'users_mobile.id_subdistrict', '=', 'subdistrict.id')
                    ->leftJoin('village', 'users_mobile.id_village', '=', 'village.id')
                    ->select('laporan_program_unggulan.*', 'subdistrict.name as nama_kec', 'village.name as nama_desa')
                    ->where('users_mobile.id_subdistrict', $user->id_subdistrict)
                    ->where('users_mobile.id_role', 1)
                    ->whereIn('laporan_program_unggulan.status', ['proses', 'Proses', 'PROSES', 'menunggu', 'Menunggu', 'MENUNGGU'])
                    ->orderBy('laporan_program_unggulan.id_pokja4_bidang4', 'desc')
                    ->get();
            }

            return view('backend.programunggulan', compact('data'));
        }

        return view('backend.programunggulan', compact('data'));
    }

    public function edit($id)
    {
        $data = ProgramUnggulan::where('id_pokja4_bidang4', $id)->firstOrFail();
        return view('backend.tampil_programunggulan', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = ProgramUnggulan::where('id_pokja4_bidang4', $id)->firstOrFail();
        $status = $request->status;

        if (in_array(strtolower($status), ['disetujui', 'disetujui1', 'disetujui2'])) {
            $status = Auth::guard('web')->check() ? 'Disetujui2' : 'Disetujui1';
        }

        $data->update([
            'kesehatan' => $request->kesehatan ?? $data->kesehatan,
            'kelestarian_lingkungan_hidup' => $request->kelestarian_lingkungan_hidup ?? $data->kelestarian_lingkungan_hidup,
            'perencanaan_sehat' => $request->perencanaan_sehat ?? $data->perencanaan_sehat,
            'status' => $status,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('programunggulan.index')->with('success', 'Berhasil Mengubah Status');
    }

    public function destroy($id)
    {
        ProgramUnggulan::where('id_pokja4_bidang4', $id)->delete();
        return redirect()->route('programunggulan.index')->with('success', 'Laporan Berhasil Dihapus');
    }
}
