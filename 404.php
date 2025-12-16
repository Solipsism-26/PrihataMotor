<?php
http_response_code(404);
$pageTitle = '404 - Halaman Tidak Ditemukan';
require_once 'includes/header.php';
?>

<div class="container" style="padding: 100px 20px; text-align: center;">
    <div style="font-size: 120px; font-weight: bold; color: var(--primary-color); margin-bottom: 20px;">
        404
    </div>
    <h1 style="font-size: 36px; margin-bottom: 16px;">Halaman Tidak Ditemukan</h1>
    <p style="font-size: 18px; color: var(--text-secondary); margin-bottom: 40px;">
        Maaf, halaman yang Anda cari tidak dapat ditemukan atau telah dipindahkan.
    </p>
    
    <div style="max-width: 600px; margin: 0 auto 40px;">
        <form action="products.php" method="GET" style="display: flex; gap: 12px;">
            <input type="text" name="search" class="form-control" placeholder="Cari motor..." style="flex: 1;">
            <button type="submit" class="btn btn-primary">
                🔍 Cari
            </button>
        </form>
    </div>
    
    <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
        <a href="index.php" class="btn btn-primary" style="font-size: 16px; padding: 12px 32px;">
            🏠 Kembali ke Beranda
        </a>
        <a href="products.php" class="btn btn-outline" style="font-size: 16px; padding: 12px 32px;">
            🔍 Lihat Semua Motor
        </a>
    </div>
    
    <div style="margin-top: 60px;">
        <h3 style="margin-bottom: 20px;">Halaman Populer</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; max-width: 800px; margin: 0 auto;">
            <a href="index.php" class="card" style="padding: 20px; text-align: center; text-decoration: none; color: var(--text-primary);">
                <div style="font-size: 32px; margin-bottom: 8px;">🏠</div>
                <strong>Beranda</strong>
            </a>
            <a href="products.php" class="card" style="padding: 20px; text-align: center; text-decoration: none; color: var(--text-primary);">
                <div style="font-size: 32px; margin-bottom: 8px;">🏍️</div>
                <strong>Cari Motor</strong>
            </a>
            <a href="sell.php" class="card" style="padding: 20px; text-align: center; text-decoration: none; color: var(--text-primary);">
                <div style="font-size: 32px; margin-bottom: 8px;">📢</div>
                <strong>Jual Motor</strong>
            </a>
            <a href="login.php" class="card" style="padding: 20px; text-align: center; text-decoration: none; color: var(--text-primary);">
                <div style="font-size: 32px; margin-bottom: 8px;">🔐</div>
                <strong>Login</strong>
            </a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
