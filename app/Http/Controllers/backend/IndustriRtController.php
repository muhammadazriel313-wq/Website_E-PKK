<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\DetailIndustriRt;
use App\Models\IndustriRt;
use App\Models\Subdistrict;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IndustriRtController extends Controller
{
    private function baseQuery()
    {
        return IndustriRt::with('details')
            ->leftJoin('users_mobile', 'laporan_industri_rt.id_user', '=', 'users_mobile.id')
            ->leftJoin('subdistrict', DB::raw('COALESCE(laporan_industri_rt.kecamatan_id, users_mobile.id_subdistrict)'), '=', 'subdistrict.id')
            ->leftJoin('village', DB::raw('COALESCE(laporan_industri_rt.desa_id, users_mobile.id_village)'), '=', 'village.id')
            ->select('laporan_industri_rt.*', 'subdistrict.name as nama_kec', 'village.name as nama_desa');
    }

    private function applyWaitingFilter($query)
    {
        if (Auth::guard('web')->check()) {
            return $query->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->where(function ($r) {
                        $r->where('users_mobile.id_role', 1)->orWhereNull('users_mobile.id_role');
                    })->whereIn('laporan_industri_rt.status', ['Disetujui1', 'disetujui1', 'DISETUJUI1']);
                })->orWhere(function ($sub) {
                    $sub->where('users_mobile.id_role', 2)
                        ->whereIn('laporan_industri_rt.status', ['Menunggu', 'menunggu', 'MENUNGGU', 'Proses', 'proses', 'PROSES']);
                });
            });
        }

        if (Auth::guard('pengguna')->check()) {
            $user = Auth::guard('pengguna')->user();
            if ($user->id_role == 2) {
                return $query->whereRaw('COALESCE(laporan_industri_rt.kecamatan_id, users_mobile.id_subdistrict) = ?', [$user->id_subdistrict])
                    ->where(function ($r) {
                        $r->where('users_mobile.id_role', 1)->orWhereNull('users_mobile.id_role');
                    })
                    ->whereIn('laporan_industri_rt.status', ['Menunggu', 'menunggu', 'MENUNGGU', 'Proses', 'proses', 'PROSES', 'Revisi', 'revisi', 'REVISI']);
            }

            return $query->where('laporan_industri_rt.id_user', $user->id)
                ->whereIn('laporan_industri_rt.status', ['Menunggu', 'menunggu', 'MENUNGGU', 'Proses', 'proses', 'PROSES', 'Revisi', 'revisi', 'REVISI']);
        }

        return $query;
    }

    private function applyApprovedFilter($query)
    {
        if (Auth::guard('web')->check()) {
            return $query->whereIn('laporan_industri_rt.status', ['Disetujui2', 'disetujui2', 'DISETUJUI2']);
        }

        if (Auth::guard('pengguna')->check()) {
            $user = Auth::guard('pengguna')->user();
            if ($user->id_role == 2) {
                return $query->whereRaw('COALESCE(laporan_industri_rt.kecamatan_id, users_mobile.id_subdistrict) = ?', [$user->id_subdistrict])
                    ->where(function ($r) {
                        $r->where('users_mobile.id_role', 1)->orWhereNull('users_mobile.id_role');
                    })
                    ->whereIn('laporan_industri_rt.status', ['Disetujui1', 'disetujui1', 'DISETUJUI1', 'Disetujui2', 'disetujui2', 'DISETUJUI2']);
            }

            return $query->where('laporan_industri_rt.id_user', $user->id)
                ->whereIn('laporan_industri_rt.status', ['Disetujui1', 'disetujui1', 'DISETUJUI1', 'Disetujui2', 'disetujui2', 'DISETUJUI2']);
        }

        return $query;
    }

    public function hub()
    {
        $countMenunggu = $this->applyWaitingFilter($this->baseQuery())->count();
        $countDisetujui = $this->applyApprovedFilter($this->baseQuery())->count();

        return view('backend.acc_industri_rt', compact('countMenunggu', 'countDisetujui'));
    }

    public function index()
    {
        $data = $this->applyWaitingFilter($this->baseQuery())
            ->orderBy('laporan_industri_rt.id', 'desc')
            ->get();

        $pageMode = 'menunggu';
        return view('backend.industri_rt', compact('data', 'pageMode'));
    }

    public function approved()
    {
        $data = $this->applyApprovedFilter($this->baseQuery())
            ->orderBy('laporan_industri_rt.id', 'desc')
            ->get();

        $pageMode = 'disetujui';
        return view('backend.industri_rt', compact('data', 'pageMode'));
    }

    public function create()
    {
        $kecamatanList = Subdistrict::orderBy('name', 'asc')->get();
        $desaList = Village::orderBy('name', 'asc')->get();

        return view('backend.input_industri_rt', compact('kecamatanList', 'desaList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kecamatan_id' => 'required',
            'desa_id'      => 'required',
            'kategori'     => 'required|array|min:1',
            'kategori.*'   => 'required|string|max:100',
            'komoditi.*'   => 'required|string|max:255',
            'volume.*'     => 'required|string|max:100',
        ]);

        DB::transaction(function () use ($request) {
            $laporan = IndustriRt::create([
                'id_user'      => Auth::guard('pengguna')->check() ? Auth::guard('pengguna')->id() : null,
                'kecamatan_id' => $request->kecamatan_id,
                'desa_id'      => $request->desa_id,
                'status'       => 'Menunggu',
            ]);

            foreach ($request->kategori as $i => $kat) {
                DetailIndustriRt::create([
                    'laporan_id' => $laporan->id,
                    'kategori'   => $kat,
                    'komoditi'   => $request->komoditi[$i] ?? '-',
                    'volume'     => $request->volume[$i] ?? '0',
                ]);
            }
        });

        return redirect()->route('industri-rt.index')->with('success', 'Laporan Industri Rumah Tangga berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = $this->baseQuery()->findOrFail($id);

        return view('backend.tampil_industri_rt', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $laporan = IndustriRt::findOrFail($id);

        $status = $request->status;
        if (in_array($status, ['Disetujui', 'Disetujui1', 'Disetujui2'])) {
            $status = Auth::guard('web')->check() ? 'Disetujui2' : 'Disetujui1';
        }

        $laporan->update([
            'status'  => $status,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('industri-rt.index')->with('success', 'Status laporan berhasil diperbarui menjadi ' . $status . '!');
    }

    public function destroy($id)
    {
        IndustriRt::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus!');
    }
}
