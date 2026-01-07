<?php
$pageTitle = 'Beranda';
require_once 'includes/header.php';
require_once 'config/settings.php';

$conn = getDBConnection();
$sold_days = SHOW_SOLD_ITEMS_DAYS;

// Get featured products (include recently sold items)
$featured_sql = "SELECT p.*, u.username, u.full_name, 
                 (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
                 FROM products p 
                 LEFT JOIN users u ON p.seller_id = u.id 
                 WHERE p.featured = 1 AND (p.status = 'available' OR (p.status = 'sold' AND p.sold_at >= DATE_SUB(NOW(), INTERVAL $sold_days DAY)))
                 ORDER BY p.created_at DESC LIMIT 8";
$featured_result = $conn->query($featured_sql);

// Get latest products (include recently sold items)
$latest_sql = "SELECT p.*, u.username, u.full_name,
               (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
               FROM products p 
               LEFT JOIN users u ON p.seller_id = u.id 
               WHERE p.status = 'available' OR (p.status = 'sold' AND p.sold_at >= DATE_SUB(NOW(), INTERVAL $sold_days DAY))
               ORDER BY p.created_at DESC LIMIT 12";
$latest_result = $conn->query($latest_sql);

// Get categories
$categories_sql = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_sql);
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>Temukan Motor Impianmu di Prihata Motor</h1>
        <p>Platform jual beli motor bekas terpercaya dengan ribuan pilihan motor berkualitas</p>
        <div class="mt-3">
            <a href="products.php" class="btn btn-primary" style="font-size: 18px; padding: 14px 32px;">🔍 Jelajahi Motor</a>
            <a href="<?php echo isLoggedIn() ? 'sell.php' : 'login.php'; ?>" class="btn btn-outline" style="font-size: 18px; padding: 14px 32px; background: white; color: var(--primary-color);">📢 Jual Motor</a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories">
    <div class="container">
        <h2 class="section-title">Kategori Populer</h2>
        <div class="category-grid">
            <?php while ($cat = $categories_result->fetch_assoc()): ?>
                <a href="products.php?category=<?php echo $cat['id']; ?>" class="category-card">
                    <div class="category-icon">
                        <?php 
                        $icons = ['Sport' => '🏍️', 'Matic' => '🛵', 'Bebek' => '🛵', 'Touring' => '🏍️', 'Offroad' => '🏍️'];
                        echo $icons[$cat['name']] ?? '🏍️';
                        ?>
                    </div>
                    <h3><?php echo htmlspecialchars($cat['name']); ?></h3>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<?php if ($featured_result->num_rows > 0): ?>
<section class="products-section">
    <div class="container">
        <div class="flex-between mb-3">
            <h2 class="section-title" style="margin: 0;">Motor Pilihan</h2>
            <a href="products.php?featured=1" style="color: var(--primary-color); font-weight: 500;">Lihat Semua →</a>
        </div>
        
        <div class="product-grid">
            <?php while ($product = $featured_result->fetch_assoc()): ?>
                <a href="product.php?id=<?php echo $product['id']; ?>" class="product-card">
                    <img src="<?php echo $product['image'] ? BASE_URL . '/' . $product['image'] : BASE_URL . '/assets/images/no-image.jpg'; ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="product-image">
                    <div class="product-info">
                        <div class="product-title"><?php echo htmlspecialchars($product['title']); ?></div>
                        <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                        <div class="product-meta">
                            <span><?php echo $product['year']; ?></span>
                            <span>•</span>
                            <span><?php echo formatNumber($product['mileage']); ?> km</span>
                        </div>
                        <div class="product-location">
                            📍 <?php echo htmlspecialchars($product['location']); ?>
                        </div>
                        <span class="badge badge-featured">⭐ Pilihan</span>
                        <?php if ($product['status'] === 'sold'): ?>
                            <span class="badge" style="background: #FF5252; color: white; margin-top: 4px;">✓ TERJUAL</span>
                        <?php endif; ?>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Latest Products -->
<section class="products-section">
    <div class="container">
        <div class="flex-between mb-3">
            <h2 class="section-title" style="margin: 0;">Motor Terbaru</h2>
            <a href="products.php" style="color: var(--primary-color); font-weight: 500;">Lihat Semua →</a>
        </div>
        
        <?php if ($latest_result->num_rows > 0): ?>
            <div class="product-grid">
                <?php while ($product = $latest_result->fetch_assoc()): ?>
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="product-card">
                        <img src="<?php echo $product['image'] ? BASE_URL . '/' . $product['image'] : BASE_URL . '/assets/images/no-image.jpg'; ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="product-image">
                        <div class="product-info">
                            <div class="product-title"><?php echo htmlspecialchars($product['title']); ?></div>
                            <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                            <div class="product-meta">
                                <span><?php echo $product['year']; ?></span>
                                <span>•</span>
                                <span><?php echo formatNumber($product['mileage']); ?> km</span>
                            </div>
                            <div class="product-location">
                                📍 <?php echo htmlspecialchars($product['location']); ?>
                            </div>
                            <?php if ($product['status'] === 'sold'): ?>
                                <span class="badge" style="background: #FF5252; color: white; margin-top: 4px;">✓ TERJUAL</span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="card text-center">
                <p style="font-size: 18px; color: var(--text-secondary);">Belum ada produk tersedia. Jadilah yang pertama untuk menjual motor!</p>
                <a href="<?php echo isLoggedIn() ? 'sell.php' : 'login.php'; ?>" class="btn btn-primary mt-2">Jual Motor Sekarang</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Why Choose Us -->
<section class="products-section" style="background: white; padding: 60px 0;">
    <div class="container">
        <h2 class="section-title text-center">Mengapa Memilih MotorPlace?</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 32px; margin-top: 32px;">
            <div class="text-center">
                <div style="font-size: 48px; margin-bottom: 16px;">✅</div>
                <h3 style="margin-bottom: 8px;">Terpercaya</h3>
                <p style="color: var(--text-secondary);">Semua penjual telah diverifikasi untuk keamanan transaksi Anda</p>
            </div>
            <div class="text-center">
                <div style="font-size: 48px; margin-bottom: 16px;">💰</div>
                <h3 style="margin-bottom: 8px;">Harga Terbaik</h3>
                <p style="color: var(--text-secondary);">Dapatkan motor berkualitas dengan harga yang kompetitif</p>
            </div>
            <div class="text-center">
                <div style="font-size: 48px; margin-bottom: 16px;">🔒</div>
                <h3 style="margin-bottom: 8px;">Aman</h3>
                <p style="color: var(--text-secondary);">Transaksi dilindungi dengan sistem keamanan terbaik</p>
            </div>
            <div class="text-center">
                <div style="font-size: 48px; margin-bottom: 16px;">📞</div>
                <h3 style="margin-bottom: 8px;">Support 24/7</h3>
                <p style="color: var(--text-secondary);">Tim kami siap membantu Anda kapan saja</p>
            </div>
        </div>
    </div>
</section>

<?php
$conn->close();
require_once 'includes/footer.php';
?>
