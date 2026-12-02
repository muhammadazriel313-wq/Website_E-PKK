<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pengguna;

class SyncPenggunaStatusCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pengguna:sync-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sinkronisasi status akun pengguna (Active / Inactive) berdasarkan riwayat postingan terakhir (tidak posting >= 1 bulan menjadi Inactive)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai sinkronisasi status pengguna...');

        $users = Pengguna::all();
        $total = $users->count();

        if ($total === 0) {
            $this->warn('Tidak ada data pengguna yang ditemukan.');
            return Command::SUCCESS;
        }

        Pengguna::syncUsersStatus($users);

        $activeCount = Pengguna::where('status', 'Active')->count();
        $inactiveCount = Pengguna::where('status', 'Inactive')->count();

        $this->info("Sinkronisasi selesai! Total: {$total} | Aktif: {$activeCount} | Inactive: {$inactiveCount}");

        return Command::SUCCESS;
    }
}
