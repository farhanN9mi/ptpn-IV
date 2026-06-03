# Setup Lokal — Inventory Kopi & Teh

## Persyaratan

- PHP >= 8.3
- Composer
- MySQL
- Node.js & NPM

## Langkah Instalasi

### 1. Ekstrak File

Ekstrak file zip, lalu masuk ke folder project:

```bash
cd inventory-kopi-teh
```

### 2. Install Dependency

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env`, sesuaikan bagian database:

```env
DB_DATABASE=inventory_kopi_teh
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Buat Database

Buat database baru di MySQL dengan nama sesuai `DB_DATABASE` di `.env`.

### 5. Migrasi & Seeder

```bash
php artisan migrate --seed
```

### 6. Storage Link

```bash
php artisan storage:link
```

### 7. Jalankan Server

```bash
php artisan serve
```

Akses di: [http://127.0.0.1:8000/admin](http://127.0.0.1:8000/admin)

---

## Akun Default

| Role  | Username | Password |
|-------|----------|----------|
| Admin | admin    | admin123 |
| User  | user1    | user123  |
