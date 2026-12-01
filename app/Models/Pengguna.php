<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, CanResetPassword;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users_mobile';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'uuid',
        'phone_number',
        'full_name',
        'foto',
        'password',
        'kode_otp',
        'status',
        'id_subdistrict',
        'id_village',
        'id_role',
        'id_organization'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'kode_otp'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Tambahkan di model Pengguna
    protected $appends = ['name', 'nomer_telepon', 'foto_url', 'pokja_label'];

    public function getNameAttribute()
    {
        return $this->full_name;
    }

    public function getNomerTeleponAttribute()
    {
        return $this->phone_number;
    }

    /**
     * URL Foto profil pengguna dari mobile.
     */
    public function getFotoUrlAttribute()
    {
        if (empty($this->foto)) {
            return null;
        }

        // Jika foto sudah berupa URL penuh (misal Cloud / storage eksternal)
        if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
            return $this->foto;
        }

        // Jika file ada di folder public/storage/profile
        if (file_exists(public_path('storage/profile/' . $this->foto))) {
            return asset('storage/profile/' . $this->foto);
        }

        // Fallback ke endpoint API foto profil
        return url('/api/profile/photo/' . $this->foto);
    }

    /**
     * Label Pokja kader / pengurus.
     */
    public function getPokjaLabelAttribute()
    {
        if ($this->relationLoaded('organization') && $this->organization && !empty($this->organization->name)) {
            return $this->organization->name;
        }

        $map = [
            1 => 'Kader Pokja I',
            2 => 'Kader Pokja II',
            3 => 'Kader Pokja III',
            4 => 'Kader Pokja IV',
            5 => 'Bidang Umum',
        ];

        if (!empty($this->id_organization) && isset($map[$this->id_organization])) {
            return $map[$this->id_organization];
        }

        if ($this->id_role == 2) {
            return 'TP PKK Kecamatan';
        }

        return 'Kader / Pengurus Desa';
    }

    /**
     * Relasi ke tabel role_organization (Pokja / Bidang Organisasi)
     */
    public function organization()
    {
        return $this->belongsTo(RoleOrganization::class, 'id_organization');
    }

    /**
     * Relasi ke tabel subdistrict (Kecamatan)
     */
    public function subdistrict()
    {
        return $this->belongsTo(Subdistrict::class, 'id_subdistrict');
    }

    /**
     * Relasi ke tabel village (Desa / Kelurahan)
     */
    public function village()
    {
        return $this->belongsTo(Village::class, 'id_village');
    }

    /**
     * Mendapatkan tanggal postingan terakhir dari pengguna dari seluruh tabel laporan & galeri.
     */
    public function getLatestPostingDate()
    {
        $tables = [
            'galerys',
            'laporan_umum',
            'laporan_penghayatan_n_pengamalan',
            'laporan_gotong_royong',
            'laporan_kader_pokja1',
            'laporan_pendidikan_n_keterampilan',
            'laporan_pengembangan_kehidupan',
            'laporan_pangan',
            'laporan_sandang',
            'laporan_perumahan',
            'laporan_kader_pokja3',
            'laporan_bidang_kesehatan',
            'laporan_kelestarian_lingkungan_hidup',
            'laporan_perencanaan_sehat',
            'laporan_kader_pokja4',
            'kegiatan_pokja4',
            'posyandu',
        ];

        $latest = null;

        foreach ($tables as $table) {
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
                    $date = \Illuminate\Support\Facades\DB::table($table)
                        ->where('id_user', $this->id)
                        ->max('created_at');

                    if ($date && (!$latest || $date > $latest)) {
                        $latest = $date;
                    }
                }
            } catch (\Throwable $e) {
                // Lewati jika terjadi kendala akses tabel
            }
        }

        return $latest;
    }

    /**
     * Memeriksa dan memperbarui status aktif/inaktif pengguna otomatis.
     * Jika pengguna sudah 1 bulan atau lebih (>= 30 hari) tidak posting, status otomatis 'Inactive'.
     */
    public function syncActiveStatus()
    {
        $oneMonthAgo = now()->subDays(30);

        // Cari tanggal postingan terakhir
        $latestPost = $this->getLatestPostingDate();

        // Jika pernah posting: patokan adalah tanggal postingan terakhir.
        // Jika belum pernah posting: patokan adalah tanggal terdaftar akun (created_at).
        $referenceDate = $latestPost 
            ? \Carbon\Carbon::parse($latestPost) 
            : ($this->created_at ? \Carbon\Carbon::parse($this->created_at) : null);

        $computedStatus = 'Active';

        if ($referenceDate && $referenceDate->lt($oneMonthAgo)) {
            $computedStatus = 'Inactive';
        }

        if ($this->status !== $computedStatus) {
            $this->status = $computedStatus;
            try {
                $this->saveQuietly();
            } catch (\Throwable $e) {}
        }

        return $computedStatus;
    }

    /**
     * Sinkronisasi status aktif/inaktif untuk sekumpulan pengguna sekaligus (batch / paginated).
     */
    public static function syncUsersStatus($users)
    {
        if (!$users || $users->isEmpty()) {
            return;
        }

        $userIds = $users->pluck('id')->filter()->toArray();
        if (empty($userIds)) {
            return;
        }

        $oneMonthAgo = now()->subDays(30);

        $tables = [
            'galerys',
            'laporan_umum',
            'laporan_penghayatan_n_pengamalan',
            'laporan_gotong_royong',
            'laporan_kader_pokja1',
            'laporan_pendidikan_n_keterampilan',
            'laporan_pengembangan_kehidupan',
            'laporan_pangan',
            'laporan_sandang',
            'laporan_perumahan',
            'laporan_kader_pokja3',
            'laporan_bidang_kesehatan',
            'laporan_kelestarian_lingkungan_hidup',
            'laporan_perencanaan_sehat',
            'laporan_kader_pokja4',
            'kegiatan_pokja4',
            'posyandu',
        ];

        $latestPostings = [];
        foreach ($userIds as $id) {
            $latestPostings[$id] = null;
        }

        foreach ($tables as $table) {
            try {
                if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
                    $rows = \Illuminate\Support\Facades\DB::table($table)
                        ->select('id_user', \Illuminate\Support\Facades\DB::raw('MAX(created_at) as max_created'))
                        ->whereIn('id_user', $userIds)
                        ->groupBy('id_user')
                        ->get();

                    foreach ($rows as $row) {
                        $uId = $row->id_user;
                        $dt = $row->max_created;
                        if ($dt && (!$latestPostings[$uId] || $dt > $latestPostings[$uId])) {
                            $latestPostings[$uId] = $dt;
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Lewati jika tabel tidak dapat diakses
            }
        }

        foreach ($users as $user) {
            $lastPost = $latestPostings[$user->id] ?? null;
            $refDate = $lastPost 
                ? \Carbon\Carbon::parse($lastPost) 
                : ($user->created_at ? \Carbon\Carbon::parse($user->created_at) : null);

            $computedStatus = 'Active';
            if ($refDate && $refDate->lt($oneMonthAgo)) {
                $computedStatus = 'Inactive';
            }

            if ($user->status !== $computedStatus) {
                $user->status = $computedStatus;
                try {
                    $user->saveQuietly();
                } catch (\Throwable $e) {}
            }

            $user->latest_post_date = $lastPost;
        }
    }
}
