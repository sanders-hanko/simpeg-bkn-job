command

use App\Jobs\SyncDataUtamaBknJob;

SyncDataUtamaBknJob::dispatch('198101062009011005');

Cara Instalasi

-   Composer Install

Cara Run Job

-   php artisan bkn:dispatch-data-utama
-   php artisan queue:work

Untuk Notif Telegram

-   Siapkan token bot Telegram di env TELEGRAM_BOT_TOKEN
-   Siapkan chat id Telegram di env TELEGRAM_CHAT_ID
