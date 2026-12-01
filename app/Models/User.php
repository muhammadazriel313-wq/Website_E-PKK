<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, CanResetPassword;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nomer_telepon',
        'alamat',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Normalisasi nomor telepon ke format WhatsApp internasional (628...).
     */
    public static function normalizeWhatsAppNumber($rawNumber): string
    {
        $digits = preg_replace('/\D/', '', (string) $rawNumber);

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        // Kolom nomer_telepon bertipe bigint sehingga angka 0 di depan bisa terpotong (mis. 82142568403)
        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        if (!str_starts_with($digits, '62')) {
            return '62' . $digits;
        }

        return $digits;
    }

    /**
     * Ambil data akun Admin utama beserta nomor WhatsApp aktifnya.
     */
    public static function getPrimaryAdminContact(): array
    {
        $envPhone = env('ADMIN_WHATSAPP_NUMBER');
        $fallbackNumber = '6285732425272';
        $adminName = 'Admin E-PKK Kabupaten Nganjuk';

        if (!empty($envPhone)) {
            $normalized = self::normalizeWhatsAppNumber($envPhone);
            if (strlen($normalized) >= 10) {
                return [
                    'phone_number' => $normalized,
                    'display_number' => '0' . substr($normalized, 2),
                    'name' => $adminName,
                ];
            }
        }

        try {
            $admin = self::query()
                ->whereNotNull('nomer_telepon')
                ->where('nomer_telepon', '>', 0)
                ->orderByRaw("CASE WHEN email = 'pkknganjuk3005@gmail.com' THEN 0 ELSE 1 END")
                ->orderBy('id', 'asc')
                ->first();

            if ($admin) {
                $normalized = self::normalizeWhatsAppNumber($admin->nomer_telepon);
                if (strlen($normalized) >= 10) {
                    return [
                        'phone_number' => $normalized,
                        'display_number' => '0' . substr($normalized, 2),
                        'name' => $admin->name ?: $adminName,
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Gunakan fallback jika database tidak dapat diakses
        }

        return [
            'phone_number' => $fallbackNumber,
            'display_number' => '0' . substr($fallbackNumber, 2),
            'name' => $adminName,
        ];
    }

    /**
     * Ambil nomor WhatsApp admin format 628...
     */
    public static function getAdminWhatsAppNumber(): string
    {
        return self::getPrimaryAdminContact()['phone_number'];
    }

    /**
     * Bangun tautan WhatsApp admin (wa.me) beserta pesan opsional.
     */
    public static function getAdminWhatsAppUrl(?string $message = null): string
    {
        $number = self::getAdminWhatsAppNumber();
        $defaultMessage = $message ?? 'Halo Admin E-PKK Kabupaten Nganjuk, saya lupa kata sandi akun saya. Mohon bantuan untuk reset kata sandi.';

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($defaultMessage);
    }
}
