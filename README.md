# Prihata Motor - Marketplace Motor Bekas

Sistem Informasi Marketplace Jual Beli Motor Bekas Berbasis Web dengan tema warna biru yang modern dan profesional.

## 🚀 Fitur Utama

### User Features
- ✅ Registrasi & Login
- 🔍 Pencarian & Filter Motor
- 📦 Detail Produk Lengkap
- 🛒 Keranjang Belanja
- 💳 Checkout & Pembayaran
- 👤 Profil User
- 📋 Manajemen Pesanan
- 📢 Jual Motor

### Admin Features
- 📊 Dashboard Admin
- 📦 Manajemen Produk
- 👥 Manajemen User
- 📋 Manajemen Pesanan
- 📁 Manajemen Kategori

## 🛠️ Teknologi

- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Server:** Apache (XAMPP)

## 📋 Persyaratan Sistem

- XAMPP (Apache + MySQL + PHP)
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web Browser modern (Chrome, Firefox, Edge)

## 🔧 Instalasi

### 1. Clone/Download Project
```bash
# Letakkan di folder htdocs XAMPP
C:\xampp\htdocs\Capstone2
```

### 2. Setup Database

1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Import file database:
   - Buka tab "Import"
   - Pilih file `database/schema.sql`
   - Klik "Go"

**Atau** jalankan script SQL langsung dari phpMyAdmin:
```sql
-- Copy semua isi dari file database/schema.sql
-- Paste dan Execute di phpMyAdmin
```

### 3. Konfigurasi Database

Edit file `config/database.php` jika perlu mengubah konfigurasi:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'motor_marketplace');
```

### 4. Jalankan Aplikasi

1. Start XAMPP (Apache & MySQL)
2. Buka browser
3. Akses: `http://localhost/Capstone2`

## 👤 Akun Demo

### Admin
- **Email:** admin@motorplace.com
- **Password:** admin123

### User
Daftar akun baru melalui halaman registrasi.

## 📂 Struktur Folder

```
Capstone2/
├── admin/              # Halaman admin
│   ├── dashboard.php
│   └── products.php
├── assets/             # Asset statis
│   ├── css/
│   │   └── style.css
│   └── images/
├── config/             # Konfigurasi
│   └── database.php
├── database/           # SQL Schema
│   └── schema.sql
├── includes/           # File include
│   ├── header.php
│   ├── footer.php
│   └── functions.php
├── uploads/            # Upload files
│   └── products/
├── index.php           # Homepage
├── login.php           # Login
├── register.php        # Registrasi
├── products.php        # List produk
├── product.php         # Detail produk
├── sell.php            # Jual motor
├── cart.php            # Keranjang
├── checkout.php        # Checkout
├── profile.php         # Profil user
└── README.md
```

## 🎨 Desain

Website ini menggunakan tema desain yang terinspirasi dari Tokopedia dengan warna hijau (#03AC0E) sebagai warna primer.

### Color Palette
- Primary: #03AC0E (Hijau Tokopedia)
- Primary Dark: #028A0C
- Secondary: #FF6B00 (Orange)
- Text: #31353B
- Background: #F0F3F7

## 📱 Fitur Responsif

Website ini responsif dan dapat diakses dari:
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (< 768px)

## 🔐 Keamanan

- Password di-hash menggunakan `password_hash()` PHP
- Input sanitization untuk mencegah XSS
- Prepared statements untuk mencegah SQL Injection
- Session management untuk autentikasi

## 📝 Cara Penggunaan

### Untuk Pembeli:
1. Daftar/Login ke sistem
2. Cari motor yang diinginkan
3. Lihat detail produk
4. Tambahkan ke keranjang
5. Checkout dan pilih metode pembayaran
6. Tunggu konfirmasi dari penjual

### Untuk Penjual:
1. Login ke sistem
2. Klik "Jual Motor"
3. Isi informasi motor lengkap
4. Upload foto motor (max 5 foto)
5. Submit iklan
6. Tunggu pembeli menghubungi

### Untuk Admin:
1. Login dengan akun admin
2. Akses dashboard admin
3. Kelola produk, user, dan pesanan
4. Set produk featured
5. Monitor transaksi

## 🐛 Troubleshooting

### Database Connection Error
- Pastikan MySQL sudah running
- Cek konfigurasi di `config/database.php`
- Pastikan database sudah di-import

### Upload Image Error
- Pastikan folder `uploads/products/` memiliki write permission
- Cek ukuran file (max 5MB)
- Cek format file (jpg, jpeg, png, gif, webp)

### Session Error
- Pastikan `session_start()` sudah berjalan
- Cek konfigurasi PHP session

## 📞 Support

Jika ada pertanyaan atau masalah:
- Email: info@motorplace.com
- Phone: 0812-3456-7890

## 📄 License

Project ini dibuat untuk keperluan akademik (Capstone Project).

## 👨‍💻 Developer

Dikembangkan menggunakan metode Waterfall untuk Sistem Informasi Marketplace Motor Bekas.

---

**Prihata Motor** - Jual Beli Motor Bekas Terpercaya 🏍️
