# 🚀 Quick Start Guide - MotorPlace

Panduan cepat untuk menjalankan website dalam 5 menit!

## ⚡ Quick Setup (5 Menit)

### Step 1: Install XAMPP (2 menit)
```
1. Download XAMPP dari apachefriends.org
2. Install dengan setting default
3. Start Apache & MySQL dari XAMPP Control Panel
```

### Step 2: Setup Database (2 menit)
```
1. Buka http://localhost/phpmyadmin
2. Klik tab "SQL"
3. Copy semua isi file: database/schema.sql
4. Paste & klik "Go"
✓ Database siap!
```

### Step 3: Akses Website (1 menit)
```
Buka browser: http://localhost/Capstone2
✓ Website jalan!
```

## 🎯 Login Pertama

### Admin Login
```
URL: http://localhost/Capstone2/login.php
Email: admin@motorplace.com
Password: admin123
```

### Create User Account
```
URL: http://localhost/Capstone2/register.php
Isi form dan daftar akun baru
```

## 📝 Test Checklist

### ✅ Basic Test (5 menit)
- [ ] Homepage terbuka
- [ ] Register akun baru
- [ ] Login dengan akun baru
- [ ] Browse products
- [ ] View product detail

### ✅ User Flow Test (10 menit)
- [ ] Login sebagai user
- [ ] Jual motor baru (isi form + upload foto)
- [ ] Tambah produk ke cart
- [ ] Checkout
- [ ] Lihat pesanan di profile

### ✅ Admin Flow Test (5 menit)
- [ ] Login sebagai admin
- [ ] Akses dashboard admin
- [ ] Set produk featured
- [ ] Update order status
- [ ] Add kategori baru

## 🎨 Fitur Utama

### User Features
```
✓ Register & Login
✓ Search & Filter Motor
✓ Product Detail View
✓ Shopping Cart
✓ Checkout System
✓ User Profile
✓ Sell Motor (with image upload)
✓ Order History
```

### Admin Features
```
✓ Admin Dashboard dengan statistik
✓ Manage Products (CRUD + Featured)
✓ Manage Users (CRUD + Role)
✓ Manage Orders (Update Status)
✓ Manage Categories (CRUD)
```

## 📁 Struktur Folder Penting

```
Capstone2/
├── config/database.php       ← Konfigurasi DB
├── database/schema.sql       ← Database schema
├── index.php                 ← Homepage
├── login.php                 ← Login page
├── admin/dashboard.php       ← Admin panel
└── uploads/products/         ← Upload folder
```

## 🐛 Quick Troubleshooting

### Database Error?
```
✓ Cek MySQL running di XAMPP
✓ Database 'motor_marketplace' sudah dibuat?
✓ Cek config/database.php
```

### Cannot Upload Image?
```
✓ Folder uploads/products/ ada?
✓ File max 5MB?
✓ Format: jpg, png, gif, webp?
```

### Page Not Found?
```
✓ Akses http://localhost/Capstone2 (bukan http://localhost)
✓ Folder ada di C:\xampp\htdocs\Capstone2?
```

## 📦 Sample Data (Optional)

Ingin sample data produk?
```sql
-- Jalankan di phpMyAdmin:
source database/sample_data.sql;

-- Atau copy-paste isi file sample_data.sql
```

## 🎓 Video Tutorial (Conceptual)

### 1. Setup (2 min)
```
- Install XAMPP
- Import database
- Akses website
```

### 2. User Flow (3 min)
```
- Register & login
- Browse products
- Add to cart
- Checkout
```

### 3. Seller Flow (3 min)
```
- Login
- Sell motor
- Upload images
- View listings
```

### 4. Admin Flow (2 min)
```
- Login admin
- Dashboard overview
- Manage products
- Update orders
```

## 🔥 Pro Tips

### Untuk Development
```
✓ Enable error reporting di php.ini
✓ Check Apache error logs
✓ Use browser DevTools
✓ Test di different browsers
```

### Untuk Production
```
✓ Ubah password admin
✓ Disable error display
✓ Enable HTTPS
✓ Regular database backup
✓ Optimize images
```

## 📞 Need Help?

### Documentation
- README.md - Overview & features
- INSTALL.md - Detailed installation
- FEATURES.md - Complete feature list

### Common Issues
1. Database connection → Check XAMPP & config
2. Image upload → Check folder permissions
3. Login issues → Clear browser cache
4. Session errors → Restart Apache

## 🎉 You're Ready!

Website sudah siap digunakan. Selamat exploring!

### Next Steps:
1. ✅ Setup database
2. ✅ Login admin
3. ✅ Explore dashboard
4. ✅ Create test user
5. ✅ Test selling motor
6. ✅ Test buying flow

---

**Total Setup Time:** ~5 menit
**Ready to Use:** ✓ Yes
**Sample Data:** Optional

Happy coding! 🏍️✨
