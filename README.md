# API System - Technical Test Kopnus

Sistem (Inquiry Balance, Deposit, Withdraw, dan History) yang dibangun menggunakan **Laravel 13** dan **PHP 8.3**.

## Fitur Utama
- **Inquiry Balance**: Cek saldo 
- **Deposit**: Penambahan saldo
- **Withdraw**: Penarikan saldo 
- **Transaction History Optional Improve**: Riwayat mutasi saldo.

## Tech Stack
- **Framework**: Laravel 13
- **Language**: PHP 8.3
- **Database**: Default SQLite(menyesuaikan env) 
- **Documentation**: Swagger UI 

## Instalasi

1. **Clone Repository**
   ```bash
   git clone [https://github.com/andihoerudin24/kopnus.git](https://github.com/andihoerudin24/kopnus.git)
   cd kopnus

2. **Instal Dependensi**
   ```bash
   composer install
   composer update

3. **Konfigurasi Environment**
   ```bash
   Copy file .env.example menjadi .env

4. **Persiapan Database**
   ```bash
   Jalankan perintah berikut untuk membuat file database, menjalankan migrasi,dan seeder data untuk data dummy
  
   php artisan migrate --seed

5. **Jalankan Aplikasi**
   ```bash
   php artisan serve 

5. **Dokumentasi API (Swagger)**
   ```bash
   Aplikasi ini dilengkapi dengan interface Swagger UI untuk mempermudah pengujian.
   
   URL Dokumentasi: http://localhost:8000
