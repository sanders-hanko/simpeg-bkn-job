<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DataUtama;
use App\Jobs\SyncDataUtamaBknJob;

class DispatchSyncDataUtamaBkn extends Command
{
    protected $signature = 'bkn:dispatch-data-utama';
    protected $description = 'Dispatch job sinkronisasi Data Utama BKN dari database';

    public function handle(): int
    {
        $this->info('Mulai dispatch job BKN...');

        DataUtama::select('nip_baru')
            ->whereNotNull('nip_baru')
            ->chunk(50, function ($rows) {
                foreach ($rows as $row) {
                    SyncDataUtamaBknJob::dispatch($row->nip_baru);
                    sleep(1);
                }
            });

        $this->info('Dispatch job selesai.');
        return Command::SUCCESS;
    }
}
