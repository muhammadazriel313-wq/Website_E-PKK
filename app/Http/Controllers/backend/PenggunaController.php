<?php

namespace App\Http\Controllers\backend;

use App\Models\Pengguna;
use App\Models\Subdistrict;
use App\Models\Village;
use App\Models\RoleOrganization;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    /**
     * Memastikan hanya Admin Kabupaten atau Admin Kecamatan yang dapat mengakses controller ini.
     */
    private function checkAccess()
    {
        if (!Auth::guard('web')->check()) {
            if (!Auth::guard('pengguna')->check() || (int)Auth::guard('pengguna')->user()->id_role !== 2) {
                abort(403, 'Akses ditolak. Halaman ini hanya untuk Admin Kabupaten atau Kecamatan.');
            }
        }
    }

    /**
     * Menampilkan daftar pengguna tingkat Desa dan Kecamatan.
     * Untuk Web Kabupaten: Menampilkan tab Kecamatan dan tab Desa se-kabupaten.
     * Untuk Web Kecamatan: Menampilkan akun pengguna Desa di wilayah kecamatan yang sedang login.
     */
    public function index(Request $request)
    {
        $this->checkAccess();
        $isKecamatan = false;
        $currentKecamatan = null;
        $subdistrictName = null;

        // Cek apakah login sebagai akun Kecamatan (guard 'pengguna' dengan id_role = 2)
        if (Auth::guard('pengguna')->check()) {
            $currentUser = Auth::guard('pengguna')->user();
            if ((int)$currentUser->id_role === 2) {
                $isKecamatan = true;
                $currentKecamatan = $currentUser;
                $subdistrictName = $currentUser->subdistrict ? $currentUser->subdistrict->name : null;
            }
        }

        // ========================================================
        // 1. JIKA LOGIN SEBAGAI WEB KECAMATAN
        // ========================================================
        if ($isKecamatan) {
            $tab = 'desa';
            $idSubdistrict = $currentKecamatan->id_subdistrict;

            // Hitung total pengguna desa di kecamatan ini
            $totalDesa = Pengguna::where('id_role', 1)
                ->where('id_subdistrict', $idSubdistrict)
                ->count();
            $totalKecamatan = 0;
            $totalSemua = $totalDesa;

            $subdistricts = Subdistrict::where('id', $idSubdistrict)->get();

            // Query Pengguna Desa di Kecamatan ini
            $queryDesa = Pengguna::with(['subdistrict', 'village', 'organization'])
                ->where('id_role', 1)
                ->where('id_subdistrict', $idSubdistrict);

            // Filter Pencarian (Nama Lengkap / Nomor HP / Nama Desa)
            if ($request->filled('search')) {
                $search = trim($request->search);
                $cleanSearch = trim(preg_replace('/^(desa|kelurahan|kecamatan|kec\.)\s+/i', '', $search));
                if (empty($cleanSearch)) {
                    $cleanSearch = $search;
                }

                $queryDesa->where(function ($q) use ($search, $cleanSearch) {
                    $q->where('full_name', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%")
                        ->orWhereHas('village', function ($vq) use ($search, $cleanSearch) {
                            $vq->where('name', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$cleanSearch}%");
                        });
                });
            }

            // Filter berdasarkan Desa
            if ($request->filled('id_village')) {
                $queryDesa->where('id_village', $request->id_village);
            }

            // Filter berdasarkan Status
            if ($request->filled('status')) {
                $queryDesa->where('status', $request->status);
            }

            $penggunaDesa = $queryDesa->latest('created_at')
                ->paginate(10, ['*'], 'page_desa')
                ->appends(array_merge($request->query(), ['tab' => 'desa']));

            // Paginator kosong untuk tab kecamatan
            $penggunaKecamatan = Pengguna::whereRaw('1=0')->paginate(10, ['*'], 'page_kecamatan');

            // Sinkronisasi status aktif/inaktif otomatis
            Pengguna::syncUsersStatus($penggunaDesa->getCollection());

            return view('backend.pengguna', compact(
                'isKecamatan',
                'subdistrictName',
                'tab',
                'totalKecamatan',
                'totalDesa',
                'totalSemua',
                'subdistricts',
                'penggunaKecamatan',
                'penggunaDesa'
            ));
        }

        // ========================================================
        // 2. JIKA LOGIN SEBAGAI WEB KABUPATEN
        // ========================================================
        // Menentukan tab yang aktif (default: 'kecamatan')
        $tab = $request->get('tab', 'kecamatan');

        // Hitung total pengguna (semua, kecamatan, dan desa)
        $totalKecamatan = Pengguna::where('id_role', 2)->count();
        $totalDesa = Pengguna::where('id_role', 1)->count();
        $totalSemua = Pengguna::count();

        // Daftar Kecamatan untuk opsi dropdown filter
        $subdistricts = Subdistrict::orderBy('name', 'asc')->get();

        // 1. Query Pengguna Kecamatan (id_role = 2)
        $queryKecamatan = Pengguna::with(['subdistrict', 'village', 'organization'])
            ->where('id_role', 2);

        // 2. Query Pengguna Desa (id_role = 1)
        $queryDesa = Pengguna::with(['subdistrict', 'village', 'organization'])
            ->where('id_role', 1);

        // Filter Pencarian (Nama Lengkap / Nomor HP / Wilayah)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $cleanSearch = trim(preg_replace('/^(desa|kelurahan|kecamatan|kec\.)\s+/i', '', $search));
            if (empty($cleanSearch)) {
                $cleanSearch = $search;
            }

            // 1. Pencarian untuk Pengguna Kecamatan:
            $queryKecamatan->where(function ($q) use ($search, $cleanSearch) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhereHas('subdistrict', function ($sq) use ($search, $cleanSearch) {
                        $sq->where('name', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$cleanSearch}%");
                    });
            });

            // 2. Pencarian untuk Pengguna Desa:
            $queryDesa->where(function ($q) use ($search, $cleanSearch) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhereHas('village', function ($vq) use ($search, $cleanSearch) {
                        $vq->where('name', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$cleanSearch}%");
                    });
            });
        }

        // Filter berdasarkan Kecamatan
        if ($request->filled('id_subdistrict')) {
            $queryKecamatan->where('id_subdistrict', $request->id_subdistrict);
            $queryDesa->where('id_subdistrict', $request->id_subdistrict);
        }

        // Filter berdasarkan Status
        if ($request->filled('status')) {
            $queryKecamatan->where('status', $request->status);
            $queryDesa->where('status', $request->status);
        }

        // Ambil data dengan pagination terpisah per tab
        $penggunaKecamatan = $queryKecamatan->latest('created_at')
            ->paginate(10, ['*'], 'page_kecamatan')
            ->appends(array_merge($request->query(), ['tab' => 'kecamatan']));

        $penggunaDesa = $queryDesa->latest('created_at')
            ->paginate(10, ['*'], 'page_desa')
            ->appends(array_merge($request->query(), ['tab' => 'desa']));

        // Sinkronisasi status aktif/inaktif otomatis (jika tidak posting >= 1 bulan => Inactive)
        Pengguna::syncUsersStatus($penggunaKecamatan->getCollection());
        Pengguna::syncUsersStatus($penggunaDesa->getCollection());

        return view('backend.pengguna', compact(
            'isKecamatan',
            'subdistrictName',
            'tab',
            'totalKecamatan',
            'totalDesa',
            'totalSemua',
            'subdistricts',
            'penggunaKecamatan',
            'penggunaDesa'
        ));
    }

    /**
     * Menampilkan detail informasi pengguna.
     */
    public function show(string $id)
    {
        $this->checkAccess();
        $pengguna = Pengguna::with(['subdistrict', 'village', 'organization'])->findOrFail($id);

        if (Auth::guard('pengguna')->check()) {
            $user = Auth::guard('pengguna')->user();
            if ((int)$user->id_role === 2 && ($pengguna->id_subdistrict != $user->id_subdistrict || (int)$pengguna->id_role !== 1)) {
                abort(403, 'Anda tidak memiliki akses ke data akun ini.');
            }
        }

        $pengguna->syncActiveStatus();
        return view('backend.detail_pengguna', compact('pengguna'));
    }

    /**
     * Menampilkan form edit data pengguna.
     */
    public function edit(string $id)
    {
        $this->checkAccess();
        $pengguna = Pengguna::with(['subdistrict', 'village', 'organization'])->findOrFail($id);

        $isKecamatan = false;
        if (Auth::guard('pengguna')->check()) {
            $user = Auth::guard('pengguna')->user();
            if ((int)$user->id_role === 2) {
                if ($pengguna->id_subdistrict != $user->id_subdistrict || (int)$pengguna->id_role !== 1) {
                    abort(403, 'Anda tidak memiliki akses untuk mengedit akun ini.');
                }
                $isKecamatan = true;
            }
        }

        $pengguna->syncActiveStatus();

        if ($isKecamatan) {
            $subdistricts = Subdistrict::where('id', Auth::guard('pengguna')->user()->id_subdistrict)->get();
        } else {
            $subdistricts = Subdistrict::orderBy('name', 'asc')->get();
        }

        $villages = $pengguna->id_subdistrict
            ? Village::where('id_subdistrict', $pengguna->id_subdistrict)->orderBy('name', 'asc')->get()
            : collect();
        $organizations = RoleOrganization::orderBy('id', 'asc')->get();

        return view('backend.edit_pengguna', compact('pengguna', 'subdistricts', 'villages', 'organizations', 'isKecamatan'));
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(Request $request, string $id)
    {
        $this->checkAccess();
        $pengguna = Pengguna::findOrFail($id);

        $isKecamatan = false;
        if (Auth::guard('pengguna')->check()) {
            $user = Auth::guard('pengguna')->user();
            if ((int)$user->id_role === 2) {
                if ($pengguna->id_subdistrict != $user->id_subdistrict || (int)$pengguna->id_role !== 1) {
                    abort(403, 'Anda tidak memiliki akses untuk mengubah akun ini.');
                }
                $isKecamatan = true;
                $request->merge(['id_subdistrict' => $user->id_subdistrict]);
            }
        }

        $request->validate([
            'full_name'        => 'required|string|max:255',
            'phone_number'     => 'required|string|max:20|unique:users_mobile,phone_number,' . $id,
            'status'           => 'required|in:Active,Inactive',
            'id_subdistrict'   => 'nullable|exists:subdistrict,id',
            'id_village'       => 'nullable|exists:village,id',
            'id_organization'  => 'nullable|integer',
            'password'         => 'nullable|string|min:6',
        ], [
            'full_name.required'    => 'Nama lengkap wajib diisi.',
            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'phone_number.unique'   => 'Nomor telepon sudah digunakan oleh akun lain.',
            'status.required'       => 'Status akun wajib dipilih.',
            'password.min'          => 'Password minimal harus 6 karakter.',
        ]);

        // Validasi batasan 1 akun per wilayah
        if ((int)$pengguna->id_role === 1 && $request->filled('id_village')) {
            $villageTaken = Pengguna::where('id_role', 1)
                ->where('id_village', $request->id_village)
                ->where('id', '!=', $pengguna->id)
                ->exists();

            if ($villageTaken) {
                return back()->withErrors([
                    'id_village' => 'Desa tersebut sudah memiliki akun terdaftar. Setiap wilayah hanya diperbolehkan memiliki satu akun.'
                ])->withInput();
            }
        } elseif ((int)$pengguna->id_role === 2 && $request->filled('id_subdistrict')) {
            $subdistrictTaken = Pengguna::where('id_role', 2)
                ->where('id_subdistrict', $request->id_subdistrict)
                ->where('id', '!=', $pengguna->id)
                ->exists();

            if ($subdistrictTaken) {
                return back()->withErrors([
                    'id_subdistrict' => 'Kecamatan tersebut sudah memiliki akun terdaftar. Setiap wilayah hanya diperbolehkan memiliki satu akun.'
                ])->withInput();
            }
        }

        $pengguna->full_name = $request->full_name;
        $pengguna->phone_number = $request->phone_number;
        $pengguna->status = $request->status;
        $pengguna->id_subdistrict = $request->id_subdistrict;
        $pengguna->id_organization = $request->id_organization;

        // Jika peran tingkat kecamatan (id_role = 2), kosongkan id_village
        if ((int)$pengguna->id_role === 2) {
            $pengguna->id_village = null;
        } else {
            $pengguna->id_village = $request->id_village;
        }

        if ($request->filled('password')) {
            $pengguna->password = Hash::make($request->password);
        }

        $pengguna->save();

        $tab = (int)$pengguna->id_role === 2 ? 'kecamatan' : 'desa';
        return redirect()->route('pengguna.index', ['tab' => $tab])
            ->with('success', "Data pengguna {$pengguna->full_name} berhasil diperbarui.");
    }

    /**
     * Menghapus data pengguna.
     */
    public function destroy(string $id)
    {
        $this->checkAccess();
        try {
            $pengguna = Pengguna::findOrFail($id);

            if (Auth::guard('pengguna')->check()) {
                $user = Auth::guard('pengguna')->user();
                if ((int)$user->id_role === 2) {
                    if ($pengguna->id_subdistrict != $user->id_subdistrict || (int)$pengguna->id_role !== 1) {
                        abort(403, 'Anda tidak memiliki akses untuk menghapus akun ini.');
                    }
                }
            }

            $tab = (int)$pengguna->id_role === 2 ? 'kecamatan' : 'desa';
            $nama = $pengguna->full_name;

            $pengguna->delete();

            return redirect()->route('pengguna.index', ['tab' => $tab])
                ->with('success', "Akun pengguna \"{$nama}\" berhasil dihapus.");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus pengguna: ' . $e->getMessage());
        }
    }

    /**
     * Mengambil daftar desa berdasarkan id kecamatan via AJAX.
     */
    public function getVillages($id_subdistrict)
    {
        $this->checkAccess();
        $villages = Village::where('id_subdistrict', $id_subdistrict)->orderBy('name', 'asc')->get();
        return response()->json($villages);
    }
}
