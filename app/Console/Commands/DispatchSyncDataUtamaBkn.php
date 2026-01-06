<?php

namespace App\Console\Commands;
use Carbon\Carbon;

use Illuminate\Console\Command;
use App\Models\DataUtama;
use App\Jobs\SyncDataUtamaBknJob;

class DispatchSyncDataUtamaBkn extends Command
{
    protected $signature = 'bkn:dispatch-data-utama {--limit=100 : Jumlah data yang disinkronkan per batch}';
    protected $description = 'Dispatch job sinkronisasi Data Utama BKN dari database';

    public function handle(): int
    {
        $limit = (int)  $this->option('limit');
        $this->info('Mulai dispatch job BKN...');

        // DataUtama::select('nip_baru')
        //     ->whereNotNull('nip_baru')
        //     ->limit($limit)
        //     ->chunk(50, function ($rows) {
        //         foreach ($rows as $row) {
        //             SyncDataUtamaBknJob::dispatch($row->nip_baru);
        //             sleep(1);
        //         }
        //     });
         $today = Carbon::today();
            DataUtama::where(function ($q) use ($today) {   
            $q->whereNull('last_sync_at')
              ->orWhereDate('last_sync_at', '<', $today);
        })
        ->select('nip_baru')
        ->orderBy('last_sync_at', 'asc')
        ->limit($limit)
        ->get()
        ->each(function ($row) {
            SyncDataUtamaBknJob::dispatch($row->nip_baru);
        });


        $this->info("Dispatch {$limit} job selesai.");
        return Command::SUCCESS;
    }
}
