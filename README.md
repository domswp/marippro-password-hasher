# MARIPPRO Password Hasher

Kumpulan alat bantu untuk membuat hash password pengguna sistem **MARIPPRO** secara aman di lingkungan lokal/offline. Tersedia dalam dua bahasa pemrograman: **PHP** dan **Rust**.

---

## Latar Belakang

Sistem MARIPPRO menyimpan password pengguna dalam bentuk hash di tabel `mr_user`. Alat ini memudahkan proses pembuatan SQL `INSERT`/`UPDATE` yang siap dijalankan di DBeaver atau klien database lain — tanpa perlu mengunggah skrip ke server.

---

## Struktur Proyek

```
Hash Password/
├── generate_hash_cli_App_domas.php     # PHP: Versi interaktif CLI
├── generate_hash_(manual)_domas.php    # PHP: Versi manual (edit file dulu)
└── generate-hash-rust-domas/           # Implementasi Rust
    ├── Cargo.toml
    ├── src/
    │   └── main.rs
    └── ...
```

---

## Fitur

| Fitur                              | PHP Manual | PHP CLI | Rust CLI |
|------------------------------------|:----------:|:-------:|:--------:|
| Input interaktif                   |            |    ✓    |    ✓     |
| Edit file secara manual            |     ✓      |         |          |
| Output SQL INSERT/UPDATE           |     ✓      |    ✓    |    ✓     |
| Algoritma hash                     | PASSWORD_DEFAULT | PASSWORD_DEFAULT | bcrypt (cost 12) |
| Loop hingga ketik `selesai`        |            |    ✓    |    ✓     |
| Validasi role                      |     ✓      |    ✓    |    ✓     |

### Role yang didukung
- `owner`
- `fasilitator` *(default)*
- `reviewer`
- `admin`

---

## Prasyarat

### PHP
- PHP 8.x atau lebih baru
- Ekstensi `password_hash` (sudah bawaan PHP)

```bash
php --version
```

### Rust
- Rust 1.85+ (`rustup` direkomendasikan)
- Cargo (termasuk dalam instalasi Rust)

```bash
rustup --version
cargo --version
```

---

## Cara Penggunaan

### 1. PHP — Versi Manual (`generate_hash_(manual)_domas.php`)

Edit bagian array di dalam file:

```php
$users = [
    ['username' => 'admin', 'password' => 'RahasiaKuat123!', 'role' => 'admin'],
    // tambahkan entri lain di sini
];
```

Lalu jalankan:

```bash
php "generate_hash_(manual)_domas.php"
```

### 2. PHP — Versi Interaktif CLI (`generate_hash_cli_App_domas.php`)

```bash
php generate_hash_cli_App_domas.php
```

Ikuti prompt di terminal:

```
=== MARIPPRO Password Hash Generator ===
Username: john_doe
Password: PasswordRahasia!
Role (owner/fasilitator/reviewer/admin) [default: fasilitator]: admin

--- OUTPUT SQL ---
INSERT INTO mr_user (username, password, role) VALUES ('john_doe', '$2y$...', 'admin');
-- atau --
UPDATE mr_user SET password = '$2y$...' WHERE username = 'john_doe';

Lanjut? (ketik 'selesai' untuk berhenti):
```

### 3. Rust — Interaktif CLI

Build terlebih dahulu:

```bash
cd generate-hash-rust-domas
cargo build --release
```

Jalankan:

```bash
./target/release/generate-hash-rust-domas
```

Atau langsung tanpa build manual:

```bash
cargo run
```

Alur input sama seperti versi PHP CLI, namun menggunakan **bcrypt** (cost 12) dari crate `bcrypt`.

---

## Contoh Output SQL

```sql
-- INSERT baru
INSERT INTO mr_user (username, password, role)
VALUES ('budi', '$2y$10$eImiTXuWVxfM37uY4JANjQ==...', 'fasilitator');

-- UPDATE password yang sudah ada
UPDATE mr_user
SET password = '$2y$10$eImiTXuWVxfM37uY4JANjQ==...'
WHERE username = 'budi';
```

Salin output ke DBeaver atau klien SQL lain, lalu eksekusi.

---

## Peringatan Keamanan

> **JANGAN unggah file ini ke server produksi atau repository publik yang berisi data nyata.**

- Alat ini dirancang untuk digunakan **secara lokal/offline** saja.
- Jangan masukkan password asli ke dalam kode sumber yang akan di-commit.
- File `.env`, konfigurasi database, atau output log yang mengandung hash **tidak boleh** di-push ke Git.

---

## Lisensi

Penggunaan internal proyek MARIPPRO — PPRO.
