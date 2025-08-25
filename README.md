# Sarstedt Gutschein – Starterpaket (neu erstellt am 2025-08-16)
Dieses Paket enthält Starterdateien (Migrations, Models, Controller, Views, Routes) für das Stadtgutschein-Projekt.

## Nutzung
1) Inhalte aus `starter-code/` in dein Laravel-Projekt kopieren.
2) `php artisan migrate` ausführen.
3) Testen:
   - Landing: `/`
   - Guthabencheck: `/voucher/{code}`
   - PDF-Download: `/voucher/pdf/{publicCode}`
