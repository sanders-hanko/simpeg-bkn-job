command 

use App\Jobs\SyncDataUtamaBknJob;

SyncDataUtamaBknJob::dispatch('198101062009011005');


Cara Instalasi 
- Composer Install

Tambahkan pada .env dan isi sesuai tokennya

BKN_BASE_URL=https://apimws.bkn.go.id:8243/apisiasn/1.0
BKN_TOKEN_SSO=
BKN_TOKEN_APIM=


Cara Run Job
- php artisan bkn:dispatch-data-utama
- php artisan bkn:dispatch-data-utama --limit=100 (membatasi 100 data)

- php artisan queue:work