<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation Check - Prihata Motor</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f3f7; padding: 40px 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h1 { color: #1E88E5; margin-bottom: 10px; }
        .check-item { padding: 15px; margin: 10px 0; border-radius: 8px; display: flex; align-items: center; gap: 12px; }
        .success { background: #E8F9E9; color: #028A0C; }
        .error { background: #FFEBEE; color: #C62828; }
        .warning { background: #FFF3E0; color: #E65100; }
        .icon { font-size: 24px; }
        .btn { display: inline-block; padding: 12px 24px; background: #1E88E5; color: white; text-decoration: none; border-radius: 8px; margin-top: 20px; }
        .btn:hover { background: #1565C0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>🔍 Prihata Motor Installation Check</h1>
            <p style="color: #6D7588; margin-bottom: 30px;">Memeriksa kelengkapan instalasi...</p>
            
            <?php
            $checks = [];
            $all_passed = true;
            
            // Check PHP Version
            $php_version = phpversion();
            if (version_compare($php_version, '7.4.0', '>=')) {
                $checks[] = ['success', "PHP Version: $php_version ✓", "PHP 7.4+ tersedia"];
            } else {
                $checks[] = ['error', "PHP Version: $php_version ✗", "Butuh PHP 7.4 atau lebih tinggi"];
                $all_passed = false;
            }
            
            // Check Database Connection
            require_once 'config/database.php';
            try {
                $conn = getDBConnection();
                $checks[] = ['success', "Database Connection ✓", "Berhasil terhubung ke database"];
                
                // Check if tables exist
                $tables = ['users', 'products', 'categories', 'orders', 'cart'];
                $missing_tables = [];
                foreach ($tables as $table) {
                    $result = $conn->query("SHOW TABLES LIKE '$table'");
                    if ($result->num_rows === 0) {
                        $missing_tables[] = $table;
                    }
                }
                
                if (empty($missing_tables)) {
                    $checks[] = ['success', "Database Tables ✓", "Semua tabel tersedia"];
                } else {
                    $checks[] = ['error', "Database Tables ✗", "Tabel yang hilang: " . implode(', ', $missing_tables)];
                    $all_passed = false;
                }
                
                $conn->close();
            } catch (Exception $e) {
                $checks[] = ['error', "Database Connection ✗", "Tidak dapat terhubung: " . $e->getMessage()];
                $all_passed = false;
            }
            
            // Check Upload Directory
            $upload_dir = __DIR__ . '/uploads/products';
            if (is_dir($upload_dir)) {
                if (is_writable($upload_dir)) {
                    $checks[] = ['success', "Upload Directory ✓", "Folder uploads/products/ writable"];
                } else {
                    $checks[] = ['warning', "Upload Directory ⚠", "Folder tidak writable, upload mungkin gagal"];
                }
            } else {
                if (mkdir($upload_dir, 0777, true)) {
                    $checks[] = ['success', "Upload Directory ✓", "Folder uploads/products/ dibuat otomatis"];
                } else {
                    $checks[] = ['error', "Upload Directory ✗", "Tidak dapat membuat folder uploads/products/"];
                    $all_passed = false;
                }
            }
            
            // Check Required Extensions
            $extensions = ['mysqli', 'gd', 'session'];
            $missing_ext = [];
            foreach ($extensions as $ext) {
                if (!extension_loaded($ext)) {
                    $missing_ext[] = $ext;
                }
            }
            
            if (empty($missing_ext)) {
                $checks[] = ['success', "PHP Extensions ✓", "Semua ekstensi tersedia"];
            } else {
                $checks[] = ['error', "PHP Extensions ✗", "Ekstensi yang hilang: " . implode(', ', $missing_ext)];
                $all_passed = false;
            }
            
            // Check Config File
            if (file_exists('config/database.php')) {
                $checks[] = ['success', "Config File ✓", "File konfigurasi tersedia"];
            } else {
                $checks[] = ['error', "Config File ✗", "config/database.php tidak ditemukan"];
                $all_passed = false;
            }
            
            // Display Results
            foreach ($checks as $check) {
                list($type, $title, $message) = $check;
                $icon_map = [
                    'success' => '✅',
                    'error' => '❌',
                    'warning' => '⚠️'
                ];
                echo "<div class='check-item $type'>";
                echo "<span class='icon'>{$icon_map[$type]}</span>";
                echo "<div><strong>$title</strong><br><small>$message</small></div>";
                echo "</div>";
            }
            ?>
            
            <?php if ($all_passed): ?>
                <div style="margin-top: 30px; padding: 20px; background: #E8F9E9; border-radius: 8px; text-align: center;">
                    <h2 style="color: #028A0C; margin-bottom: 10px;">🎉 Instalasi Lengkap!</h2>
                    <p style="color: #028A0C;">Semua komponen telah terinstal dengan benar.</p>
                    <a href="index.php" class="btn">🏠 Buka Website</a>
                    <a href="login.php" class="btn" style="background: #FF6B00;">🔐 Login Admin</a>
                </div>
            <?php else: ?>
                <div style="margin-top: 30px; padding: 20px; background: #FFEBEE; border-radius: 8px;">
                    <h2 style="color: #C62828; margin-bottom: 10px;">⚠️ Ada Masalah</h2>
                    <p style="color: #C62828;">Perbaiki masalah di atas sebelum menggunakan website.</p>
                    <p style="margin-top: 10px; color: #C62828;">Lihat <strong>INSTALL.md</strong> untuk panduan lengkap.</p>
                </div>
            <?php endif; ?>
            
            <div style="margin-top: 30px; padding: 20px; background: #f9f9f9; border-radius: 8px;">
                <h3 style="margin-bottom: 15px;">📚 Quick Links</h3>
                <ul style="line-height: 2;">
                    <li><a href="README.md" style="color: #1E88E5;">README.md</a> - Dokumentasi utama</li>
                    <li><a href="INSTALL.md" style="color: #1E88E5;">INSTALL.md</a> - Panduan instalasi</li>
                    <li><a href="QUICKSTART.md" style="color: #1E88E5;">QUICKSTART.md</a> - Quick start guide</li>
                    <li><a href="http://localhost/phpmyadmin" target="_blank" style="color: #1E88E5;">phpMyAdmin</a> - Database management</li>
                </ul>
            </div>
        </div>
        
        <div style="text-align: center; color: #6D7588; margin-top: 20px;">
            <p>Prihata Motor v1.0 - Installation Checker</p>
        </div>
    </div>
</body>
</html>
