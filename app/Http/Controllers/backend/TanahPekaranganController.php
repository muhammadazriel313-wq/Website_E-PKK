<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\DetailTanahPekarangan;
use App\Models\Subdistrict;
use App\Models\TanahPekarangan;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TanahPekaranganController extends Controller
{
    private function baseQuery()
    {
        return TanahPekarangan::with('details')
            ->leftJoin('users_mobile', 'laporan_tanah_pekarangan.id_user', '=', 'users_mobile.id')
            ->leftJoin('subdistrict', DB::raw('COALESCE(laporan_tanah_pekarangan.kecamatan_id, users_mobile.id_subdistrict)'), '=', 'subdistrict.id')
            ->leftJoin('village', DB::raw('COALESCE(laporan_tanah_pekarangan.desa_id, users_mobile.id_village)'), '=', 'village.id')
            ->select('laporan_tanah_pekarangan.*', 'subdistrict.name as nama_kec', 'village.name as nama_desa');
    }

    private function applyWaitingFilter($query)
    {
        if (Auth::guard('web')->check()) {
            return $query->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->where(function ($r) {
                        $r->where('users_mobile.id_role', 1)->orWhereNull('users_mobile.id_role');
                    })->whereIn('laporan_tanah_pekarangan.status', ['Disetujui1', 'disetujui1', 'DISETUJUI1']);
                })->orWhere(function ($sub) {
                    $sub->where('users_mobile.id_role', 2)
                        ->whereIn('laporan_tanah_pekarangan.status', ['Menunggu', 'menunggu', 'MENUNGGU', 'Proses', 'proses', 'PROSES']);
                });
            });
        }

        if (Auth::guard('pengguna')->check()) {
            $user = Auth::guard('pengguna')->user();
            if ($user->id_role == 2) {
                return $query->whereRaw('COALESCE(laporan_tanah_pekarangan.kecamatan_id, users_mobile.id_subdistrict) = ?', [$user->id_subdistrict])
                    ->where(function ($r) {
                        $r->where('users_mobile.id_role', 1)->orWhereNull('users_mobile.id_role');
                    })
                    ->whereIn('laporan_tanah_pekarangan.status', ['Menunggu', 'menunggu', 'MENUNGGU', 'Proses', 'proses', 'PROSES', 'Revisi', 'revisi', 'REVISI']);
            }

            return $query->where('laporan_tanah_pekarangan.id_user', $user->id)
                ->whereIn('laporan_tanah_pekarangan.status', ['Menunggu', 'menunggu', 'MENUNGGU', 'Proses', 'proses', 'PROSES', 'Revisi', 'revisi', 'REVISI']);
        }

        return $query;
    }

    private function applyApprovedFilter($query)
    {
        if (Auth::guard('web')->check()) {
            return $query->whereIn('laporan_tanah_pekarangan.status', ['Disetujui2', 'disetujui2', 'DISETUJUI2']);
        }

        if (Auth::guard('pengguna')->check()) {
            $user = Auth::guard('pengguna')->user();
            if ($user->id_role == 2) {
                return $query->whereRaw('COALESCE(laporan_tanah_pekarangan.kecamatan_id, users_mobile.id_subdistrict) = ?', [$user->id_subdistrict])
                    ->where(function ($r) {
                        $r->where('users_mobile.id_role', 1)->orWhereNull('users_mobile.id_role');
                    })
                    ->whereIn('laporan_tanah_pekarangan.status', ['Disetujui1', 'disetujui1', 'DISETUJUI1', 'Disetujui2', 'disetujui2', 'DISETUJUI2']);
            }

            return $query->where('laporan_tanah_pekarangan.id_user', $user->id)
                ->whereIn('laporan_tanah_pekarangan.status', ['Disetujui1', 'disetujui1', 'DISETUJUI1', 'Disetujui2', 'disetujui2', 'DISETUJUI2']);
        }

        return $query;
    }

    public function hub()
    {
        $countMenunggu = $this->applyWaitingFilter($this->baseQuery())->count();
        $countDisetujui = $this->applyApprovedFilter($this->baseQuery())->count();

        return view('backend.acc_tanah_pekarangan', compact('countMenunggu', 'countDisetujui'));
    }

    public function index()
    {
        $data = $this->applyWaitingFilter($this->baseQuery())
            ->orderBy('laporan_tanah_pekarangan.id', 'desc')
            ->get();

        $pageMode = 'menunggu';
        return view('backend.tanah_pekarangan', compact('data', 'pageMode'));
    }

    public function approved()
    {
        $data = $this->applyApprovedFilter($this->baseQuery())
            ->orderBy('laporan_tanah_pekarangan.id', 'desc')
            ->get();

        $pageMode = 'disetujui';
        return view('backend.tanah_pekarangan', compact('data', 'pageMode'));
    }

    public function create()
    {
        $kecamatanList = Subdistrict::orderBy('name', 'asc')->get();
        $desaList = Village::orderBy('name', 'asc')->get();

        return view('backend.input_tanah_pekarangan', compact('kecamatanList', 'desaList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kecamatan_id' => 'required',
            'desa_id'      => 'required',
            'kategori'     => 'required|array|min:1',
            'kategori.*'   => 'required|string|max:100',
            'komoditi.*'   => 'required|string|max:255',
            'jumlah.*'     => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $laporan = TanahPekarangan::create([
                'id_user'      => Auth::guard('pengguna')->check() ? Auth::guard('pengguna')->id() : null,
                'kecamatan_id' => $request->kecamatan_id,
                'desa_id'      => $request->desa_id,
                'status'       => 'Menunggu',
            ]);

            foreach ($request->kategori as $i => $kat) {
                DetailTanahPekarangan::create([
                    'laporan_id' => $laporan->id,
                    'kategori'   => $kat,
                    'komoditi'   => $request->komoditi[$i] ?? '-',
                    'jumlah'     => max(0, (int) ($request->jumlah[$i] ?? 0)),
                ]);
            }
        });

        return redirect()->route('tanah-pekarangan.index')->with('success', 'Laporan Tanah Pekarangan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $data = $this->baseQuery()->findOrFail($id);

        return view('backend.tampil_tanah_pekarangan', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $laporan = TanahPekarangan::findOrFail($id);

        $status = $request->status;
        if (in_array($status, ['Disetujui', 'Disetujui1', 'Disetujui2'])) {
            $status = Auth::guard('web')->check() ? 'Disetujui2' : 'Disetujui1';
        }

        $laporan->update([
            'status'  => $status,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('tanah-pekarangan.index')->with('success', 'Status laporan berhasil diperbarui menjadi ' . $status . '!');
    }

    public function destroy($id)
    {
        TanahPekarangan::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus!');
    }
}
