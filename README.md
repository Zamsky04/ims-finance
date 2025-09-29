# IMS Finance

Sistem simulasi kredit kendaraan (tugas rekrutmen developer).

## Fitur
- Finance Calculator (hitung DP, tenor, rate, cicilan/bulan).
- Schedule (jadwal angsuran bulanan).
- Reports:
  - Total angsuran jatuh tempo (s/d tanggal tertentu).
  - Denda 0.1%/hari untuk angsuran yang telat.

## Tech Stack
- Laravel 12, Livewire 3
- TailwindCSS 4.1 + Vite
- MySQL
- PHP 8.3

## Cara Install
```bash
git clone https://github.com/<username>/ims-finance.git
cd ims-finance
composer install
npm install
cp .env.example .env
php artisan key:generate

Set DB_DATABASE di .env, lalu:
php artisan migrate --seed
npm run dev
php artisan serve

