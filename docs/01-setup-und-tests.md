# Setup & Funktions-Tests (Stand: Basis-Prototype)

## Umgebung
- iMac mit Laravel Herd
- PHP 8.3 (Herd), Laravel 12.x
- MariaDB lokal
- APP_URL: http://sarstedt-gutschein.test
- DB: gutschein

## Installierte Pakete
- barryvdh/laravel-dompdf (PDF)
- simplesoftwareio/simple-qrcode (QR)

## Wichtige ENV
```env
APP_URL=http://sarstedt-gutschein.test
DB_DATABASE=gutschein
DB_USERNAME=root
DB_PASSWORD=
CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
MERCHANT_PASSWORD=geheim123
