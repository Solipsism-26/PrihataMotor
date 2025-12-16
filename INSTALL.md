# 🚀 Panduan Instalasi MotorPlace

Panduan lengkap untuk menginstall dan menjalankan website MotorPlace - Marketplace Motor Bekas.

## 📋 Persyaratan

Sebelum memulai, pastikan Anda sudah menginstall:
- **XAMPP** (versi terbaru dengan PHP 7.4+ dan MySQL 5.7+)
- **Web Browser** (Chrome, Firefox, atau Edge)
- **Text Editor** (optional, untuk melihat code)

## 🔧 Langkah Instalasi

### 1️⃣ Setup XAMPP

1. Download dan install XAMPP dari https://www.apachefriends.org/
2. Jalankan XAMPP Control Panel
3. Start **Apache** dan **MySQL**

### 2️⃣ Setup Database

#### Opsi A: Menggunakan phpMyAdmin (Recommended)

1. Buka browser dan akses: `http://localhost/phpmyadmin`
2. Klik tab **"SQL"** di menu atas
3. Copy semua isi dari file `database/schema.sql`
4. Paste ke SQL editor
5. Klik **"Go"** atau **"Kirim"**
6. Database `motor_marketplace` akan dibuat otomatis beserta semua tabelnya

#### Opsi B: Import File SQL

1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Klik **"New"** / **"Baru"** di sidebar kiri
3. Buat database baru dengan nama: `motor_marketplace`
4. Pilih database yang baru dibuat
5. Klik tab **"Import"**
6. Klik **"Choose File"** dan pilih `database/schema.sql`
7. Klik **"Go"** di bagian bawah

### 3️⃣ Konfigurasi Database (Optional)

File `config/database.php` sudah dikonfigurasi dengan setting default XAMPP:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'motor_marketplace');
```

**Hanya ubah jika:**
- Username MySQL Anda bukan `root`
- Anda menggunakan password untuk MySQL
- Nama database berbeda

### 4️⃣ Setup Folder Upload

Buat folder untuk upload gambar (jika belum ada):

```
Capstone2/
└── uploads/
    └── products/
```

Pastikan folder memiliki write permission.

### 5️⃣ Akses Website

1. Buka browser
2. Akses: `http://localhost/Capstone2`
3. Website akan terbuka di homepage

## 👤 Akun Default

### Admin Account
```
Email: admin@motorplace.com
Password: admin123
```

**⚠️ PENTING:** Segera ubah password admin setelah login pertama kali!

### User Account
Buat akun baru melalui halaman registrasi atau gunakan SQL:

```sql
INSERT INTO users (username, email, password, full_name, role) VALUES
('user1', 'user1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'User Demo', 'user');
-- Password: password123
```

## 📂 Struktur Project

```
Capstone2/
├── admin/              # Admin panel pages
│   ├── dashboard.php   # Dashboard admin
│   ├── products.php    # Kelola produk
│   ├── users.php       # Kelola user
│   ├── orders.php      # Kelola pesanan
│   └── categories.php  # Kelola kategori
├── assets/
│   ├── css/
│   │   └── style.css   # Styling Tokopedia-inspired
│   └── images/
│       └── no-image.jpg
├── config/
│   └── database.php    # Konfigurasi database
├── database/
│   └── schema.sql      # Database schema
├── includes/
│   ├── header.php      # Header template
│   ├── footer.php      # Footer template
│   └── functions.php   # Helper functions
├── uploads/
│   └── products/       # Upload produk images
├── index.php           # Homepage
├── login.php           # Login page
├── register.php        # Registration page
├── products.php        # Product listing
├── product.php         # Product detail
├── sell.php            # Sell motor form
├── cart.php            # Shopping cart
├── checkout.php        # Checkout page
├── profile.php         # User profile
├── edit-product.php    # Edit product
├── order-success.php   # Order confirmation
├── order-details.php   # Order detail
├── cart-action.php     # Cart actions
├── logout.php          # Logout
├── .htaccess           # Apache config
├── README.md           # Dokumentasi
└── INSTALL.md          # Panduan instalasi (file ini)
```

## 🎯 Fitur Utama

### User Features
- ✅ **Authentication:** Register, Login, Logout
- 🔍 **Search & Filter:** Cari motor dengan berbagai filter
- 📦 **Product Detail:** Lihat detail lengkap motor
- 🛒 **Shopping Cart:** Keranjang belanja
- 💳 **Checkout:** Proses pembelian
- 👤 **User Profile:** Kelola profil & lihat pesanan
- 📢 **Sell Motor:** Jual motor dengan upload foto

### Admin Features
- 📊 **Dashboard:** Statistik lengkap
- 📦 **Manage Products:** Kelola semua produk, set featured
- 👥 **Manage Users:** Kelola user & role
- 📋 **Manage Orders:** Kelola pesanan & update status
- 📁 **Manage Categories:** Kelola kategori produk

## 🧪 Testing

### Test User Flow:
1. Register akun baru
2. Login dengan akun yang dibuat
3. Browse produk
4. Lihat detail produk
5. Tambah ke keranjang
6. Checkout
7. Lihat pesanan di profile

### Test Seller Flow:
1. Login
2. Klik "Jual Motor"
3. Isi form lengkap
4. Upload foto (minimal 1)
5. Submit
6. Lihat produk di "Produk Saya"

### Test Admin Flow:
1. Login dengan akun admin
2. Akses dashboard admin
3. Kelola produk (set featured, mark sold, delete)
4. Kelola user (toggle role, delete)
5. Kelola pesanan (update status)
6. Kelola kategori (add, delete)

## 🐛 Troubleshooting

### Database Connection Error
```
Error: Connection failed: Access denied for user...
```
**Solusi:**
- Pastikan MySQL sudah running di XAMPP
- Cek username/password di `config/database.php`
- Pastikan database `motor_marketplace` sudah dibuat

### Cannot Upload Image
```
Error: Failed to upload image
```
**Solusi:**
- Pastikan folder `uploads/products/` ada dan writable
- Cek ukuran file (max 5MB)
- Cek format file (jpg, jpeg, png, gif, webp)
- Cek setting PHP: `upload_max_filesize` dan `post_max_size`

### Session Not Working
```
Error: Headers already sent
```
**Solusi:**
- Pastikan tidak ada output sebelum `session_start()`
- Cek BOM di file PHP
- Pastikan `session.auto_start = 0` di php.ini

### Page Not Found (404)
```
Error: 404 Not Found
```
**Solusi:**
- Pastikan mengakses `http://localhost/Capstone2` (bukan `http://localhost`)
- Cek nama folder di htdocs (harus `Capstone2`)
- Restart Apache di XAMPP

### Images Not Displaying
```
Images show broken icon
```
**Solusi:**
- Upload foto produk melalui form "Jual Motor"
- Cek path gambar di database
- Pastikan file gambar ada di folder `uploads/products/`

## 📱 Browser Support

Website ini kompatibel dengan:
- ✅ Google Chrome (Recommended)
- ✅ Mozilla Firefox
- ✅ Microsoft Edge
- ✅ Safari
- ⚠️ Internet Explorer (Not fully supported)

## 🔐 Keamanan

### Best Practices yang Sudah Diterapkan:
- ✅ Password hashing dengan `password_hash()`
- ✅ Prepared statements untuk query database
- ✅ Input sanitization
- ✅ Session management
- ✅ File upload validation

### Rekomendasi untuk Production:
1. Ubah password database
2. Gunakan HTTPS
3. Setup regular backup
4. Batasi file upload size
5. Enable error logging (bukan display)

## 📝 Sample Data

Untuk menambah sample data produk, jalankan SQL ini di phpMyAdmin:

```sql
-- Sample Products
INSERT INTO products (seller_id, category_id, title, brand, model, year, mileage, price, description, location, featured) VALUES
(1, 1, 'Honda CBR150R 2020 Like New', 'Honda', 'CBR150R', 2020, 5000, 28000000, 'Motor sport Honda CBR150R tahun 2020 kondisi mulus seperti baru. Jarang pakai, km rendah, surat lengkap.', 'Jakarta Selatan, DKI Jakarta', 1),
(1, 2, 'Yamaha NMAX 2021 ABS', 'Yamaha', 'NMAX', 2021, 8000, 26000000, 'Yamaha NMAX ABS tahun 2021 kondisi istimewa. Service record lengkap, tidak pernah jatuh.', 'Bandung, Jawa Barat', 1),
(1, 2, 'Honda Vario 125 2019', 'Honda', 'Vario 125', 2019, 15000, 18000000, 'Honda Vario 125 tahun 2019 kondisi terawat. Surat lengkap, pajak panjang.', 'Surabaya, Jawa Timur', 0);
```

## 🆘 Support

Jika mengalami masalah:
1. Cek section **Troubleshooting** di atas
2. Review error message di browser console
3. Cek error log Apache/PHP
4. Pastikan semua requirement terpenuhi

## 📞 Contact

- **Email:** info@motorplace.com
- **Phone:** 0812-3456-7890

## 🎓 Credits

Project ini dikembangkan menggunakan metode Waterfall untuk keperluan akademik (Capstone Project).

**Tech Stack:**
- Backend: PHP Native
- Database: MySQL
- Frontend: HTML5, CSS3, JavaScript
- Server: Apache (XAMPP)
- Design: Tokopedia-inspired

---

**Selamat menggunakan MotorPlace!** 🏍️✨

Jika instalasi berhasil, Anda akan melihat homepage dengan desain hijau (Tokopedia-style) dan dapat langsung mulai menggunakan semua fitur.
