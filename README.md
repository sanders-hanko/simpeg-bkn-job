command 

use App\Jobs\SyncDataUtamaBknJob;

SyncDataUtamaBknJob::dispatch('198101062009011005');


Cara Instalasi 
- Composer Install

Cara Run Job
- php artisan bkn:dispatch-data-utama
- php artisan queue:work