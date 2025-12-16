-- Sample Data for MotorPlace
-- Run this after schema.sql to populate database with sample data

USE motor_marketplace;

-- Sample Users (password for all: password123)
INSERT INTO users (username, email, password, full_name, phone, address, role) VALUES
('johndoe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', '081234567890', 'Jl. Sudirman No. 123, Jakarta Selatan', 'user'),
('janedoe', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Doe', '081234567891', 'Jl. Gatot Subroto No. 45, Bandung', 'user'),
('seller1', 'seller@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ahmad Seller', '081234567892', 'Jl. Ahmad Yani No. 78, Surabaya', 'user');

-- Sample Products
INSERT INTO products (seller_id, category_id, title, brand, model, year, mileage, price, description, condition_status, transmission, fuel_type, color, location, status, featured, views) VALUES
(2, 1, 'Honda CBR150R 2020 Full Modif', 'Honda', 'CBR150R', 2020, 5000, 28000000, 'Motor sport Honda CBR150R tahun 2020 kondisi istimewa. Full modifikasi racing look dengan part ori Honda. Surat lengkap STNK+BPKB atas nama sendiri. Service record lengkap di AHASS. Tidak bekas nabrak atau banjir. Siap pakai untuk touring atau daily use.', 'Excellent', 'Manual', 'Gasoline', 'Merah', 'Jakarta Selatan, DKI Jakarta', 'available', 1, 156),

(2, 2, 'Yamaha NMAX 2021 ABS Connected', 'Yamaha', 'NMAX', 2021, 8000, 26000000, 'Yamaha NMAX ABS Connected tahun 2021 warna hitam doff. Fitur lengkap dengan Y-Connect, ABS, Smart Key System. Km masih rendah 8.000, jarang pakai. Service rutin di Yamaha resmi. Pajak panjang hingga 2025. Ban masih tebal, tidak ada PR.', 'Excellent', 'Automatic', 'Gasoline', 'Hitam Doff', 'Bandung, Jawa Barat', 'available', 1, 234),

(3, 2, 'Honda Vario 125 2019 Mulus Terawat', 'Honda', 'Vario 125', 2019, 15000, 18000000, 'Honda Vario 125 tahun 2019 warna putih kondisi mulus terawat. Mesin halus, matic responsif. Surat lengkap pajak hidup. Velg racing, spion lipat, knalpot racing. Body mulus no lecet. Harga nego tipis.', 'Good', 'Automatic', 'Gasoline', 'Putih', 'Surabaya, Jawa Timur', 'available', 0, 89),

(2, 3, 'Suzuki Satria FU 2018 Siap Balap', 'Suzuki', 'Satria FU', 2018, 20000, 16000000, 'Suzuki Satria FU tahun 2018 full modif racing. Mesin sudah upgrade bore up 155cc, kopling manual. Cocok untuk balap atau harian. Surat lengkap, pajak hidup. Part racing semua. Minat serius only.', 'Good', 'Manual', 'Gasoline', 'Biru', 'Semarang, Jawa Tengah', 'available', 0, 67),

(3, 2, 'Honda Beat 2020 Low KM', 'Honda', 'Beat', 2020, 3000, 14000000, 'Honda Beat tahun 2020 kilometer masih sangat rendah 3.000 km. Kondisi seperti baru, jarang dipakai. Body mulus tanpa cacat. Mesin halus, aki baru ganti. Cocok untuk ibu-ibu atau anak sekolah. Harga pas tidak nego.', 'Excellent', 'Automatic', 'Gasoline', 'Merah Marun', 'Yogyakarta, DIY', 'available', 1, 178),

(2, 1, 'Kawasaki Ninja 250 SL 2016', 'Kawasaki', 'Ninja 250 SL', 2016, 25000, 25000000, 'Kawasaki Ninja 250 SL tahun 2016 single cylinder. Motor sport entry level yang irit dan bertenaga. Kondisi standar terawat. Surat lengkap pajak hidup. Mesin sehat tidak ada rembesan. Velg masih ori, ban baru ganti.', 'Good', 'Manual', 'Gasoline', 'Hijau', 'Malang, Jawa Timur', 'available', 0, 145),

(3, 2, 'Yamaha Mio M3 2018 Istimewa', 'Yamaha', 'Mio M3', 2018, 18000, 12000000, 'Yamaha Mio M3 tahun 2018 kondisi istimewa. Surat lengkap pajak panjang. Body mulus tidak ada lecet. Mesin kering tidak rembes oli. Ban depan belakang masih bagus. Velg racing, spion custom. Ready pakai tanpa PR.', 'Good', 'Automatic', 'Gasoline', 'Hitam', 'Denpasar, Bali', 'available', 0, 92),

(2, 4, 'Kawasaki Versys 250 2019 Touring', 'Kawasaki', 'Versys 250', 2019, 12000, 48000000, 'Kawasaki Versys 250 tahun 2019 motor touring adventure. Kondisi istimewa seperti baru. Km rendah 12.000. Aksesoris lengkap crash bar, engine guard, sidebox Givi. Surat lengkap pajak panjang. Cocok untuk touring jarak jauh.', 'Excellent', 'Manual', 'Gasoline', 'Hijau', 'Jakarta Pusat, DKI Jakarta', 'available', 1, 201),

(3, 1, 'Honda CBR250RR 2018 Full Upgrade', 'Honda', 'CBR250RR', 2018, 15000, 55000000, 'Honda CBR250RR tahun 2018 warna merah full upgrade. Mesin sudah bore up 300cc, quick shifter, knalpot Akrapovic full system. Surat lengkap pajak hidup. Kondisi siap track day atau harian. Harga masih nego untuk pembeli serius.', 'Good', 'Manual', 'Gasoline', 'Merah', 'Tangerang, Banten', 'available', 1, 267),

(2, 3, 'Yamaha Jupiter Z 2015 Harian', 'Yamaha', 'Jupiter Z', 2015, 35000, 8500000, 'Yamaha Jupiter Z tahun 2015 motor harian irit dan bandel. Surat lengkap pajak hidup. Body ada lecet pemakaian wajar. Mesin sehat tidak ngebul. Cocok untuk kerja atau kurir. Harga murah nego.', 'Fair', 'Manual', 'Gasoline', 'Hitam', 'Bekasi, Jawa Barat', 'available', 0, 45);

-- Sample Orders
INSERT INTO orders (user_id, total_amount, status, payment_method, shipping_address, notes) VALUES
(2, 28000000, 'completed', 'Transfer Bank', 'Jl. Sudirman No. 123, Jakarta Selatan, DKI Jakarta 12190', 'Mohon dikirim dengan hati-hati'),
(3, 26000000, 'processing', 'E-Wallet', 'Jl. Gatot Subroto No. 45, Bandung, Jawa Barat 40123', 'Bisa COD?'),
(2, 18000000, 'pending', 'Cash', 'Jl. Ahmad Yani No. 78, Surabaya, Jawa Timur 60234', '');

-- Sample Order Items (linking to products)
INSERT INTO order_items (order_id, product_id, price, quantity) VALUES
(1, 1, 28000000, 1),
(2, 2, 26000000, 1),
(3, 3, 18000000, 1);

-- Note: For product images, you'll need to manually upload images through the "Jual Motor" form
-- or place image files in uploads/products/ folder and insert records into product_images table

-- Sample product images (optional - only if you have actual image files)
-- INSERT INTO product_images (product_id, image_path, is_primary) VALUES
-- (1, 'uploads/products/cbr150r_1.jpg', 1),
-- (2, 'uploads/products/nmax_1.jpg', 1),
-- (3, 'uploads/products/vario_1.jpg', 1);

-- Update product view counts to make it more realistic
UPDATE products SET views = FLOOR(RAND() * 300) + 50 WHERE views < 50;
