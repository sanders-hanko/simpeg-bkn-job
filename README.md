
## Run Locally

Cara Instalasi 

```bash
  Composer Install
```

Tambahkan pada .env dan isi sesuai tokennya

- BKN_BASE_URL=https://apimws.bkn.go.id:8243/apisiasn/1.0
- BKN_TOKEN_SSO=
- BKN_TOKEN_APIM=

Cara Run Job

```bash
  php artisan bkn:dispatch-data-utama
  php artisan queue:work
```

Cara limit job 

```bash
  php artisan bkn:dispatch-data-utama --limit=100 (membatasi 100 data)
```

