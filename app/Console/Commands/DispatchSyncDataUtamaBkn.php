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
        $limit = 100;
        $this->info("Mencari {$limit} NIP untuk disinkronisasi...");

        // Prioritaskan yang belum pernah sync (NULL), lalu yang paling lama sync-nya
        $data = DataUtama::select('nip_baru')
            ->orderByRaw('CASE WHEN last_synced_at IS NULL THEN 1 ELSE 0 END DESC')
            ->orderBy('last_synced_at', 'asc')
            ->limit($limit)
            ->get();

        if ($data->isEmpty()) {
            $this->info('Tidak ada data yang perlu disinkronisasi.');
            return Command::SUCCESS;
        }

        $jobs = [];
        foreach ($data as $row) {
            $jobs[] = new SyncDataUtamaBknJob($row->nip_baru);
        }

        $count = count($jobs);
        $this->info("Ditemukan {$count} data. Membuat batch...");

        \Illuminate\Support\Facades\Bus::batch($jobs)
            ->name('Sync Data Utama BKN')
            ->then(function (\Illuminate\Bus\Batch $batch) {
                // Notif Sukses Batch
                (new \App\Services\TelegramService())->sendMessage(
                    "✅ *BATCH SYNC SELESAI* \nTotal Jobs: {$batch->totalJobs} \nFailed: {$batch->failedJobs}"
                );
            })
            ->catch(function (\Illuminate\Bus\Batch $batch, \Throwable $e) {
                // Notif Error Batch (Jarang terjadi kecuali error script)
                (new \App\Services\TelegramService())->sendMessage(
                    "⚠️ *BATCH SYNC ERROR* \nError: {$e->getMessage()}"
                );
            })
            ->finally(function (\Illuminate\Bus\Batch $batch) {
                // Bisa log algo disini
            })
            ->dispatch();

        $this->info("Batch telah didispatch. ID: " . ($jobs[0]->batchId ?? 'Unknown')); // Batch ID might not be immediately available on job instances here but Bus::batch returns the batch object

        return Command::SUCCESS;
    }
}
