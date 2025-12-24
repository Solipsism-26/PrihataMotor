<?php
require_once 'includes/header.php';

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit();
}

$product_id = intval($_GET['id']);
$conn = getDBConnection();

// Update views
$conn->query("UPDATE products SET views = views + 1 WHERE id = $product_id");

// Get product details
$sql = "SELECT p.*, u.username, u.full_name, u.phone, u.email, c.name as category_name
        FROM products p 
        LEFT JOIN users u ON p.seller_id = u.id 
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: products.php');
    exit();
}

$product = $result->fetch_assoc();
$pageTitle = $product['title'];

// Get product images
$images_sql = "SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC";
$stmt_images = $conn->prepare($images_sql);
$stmt_images->bind_param("i", $product_id);
$stmt_images->execute();
$images_result = $stmt_images->get_result();

// Get similar products
$similar_sql = "SELECT p.*, 
                (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
                FROM products p 
                WHERE p.category_id = ? AND p.id != ? AND p.status = 'available' 
                ORDER BY RAND() LIMIT 4";
$stmt_similar = $conn->prepare($similar_sql);
$stmt_similar->bind_param("ii", $product['category_id'], $product_id);
$stmt_similar->execute();
$similar_result = $stmt_similar->get_result();
?>

<div class="container" style="padding: 40px 20px;">
    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 32px;">
        <!-- Product Details -->
        <div>
            <!-- Image Gallery -->
            <div class="card">
                <?php if ($images_result->num_rows > 0): ?>
                    <?php $first_image = $images_result->fetch_assoc(); ?>
                    <img src="<?php echo BASE_URL . '/' . $first_image['image_path']; ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" style="width: 100%; border-radius: 8px; margin-bottom: 16px;">
                    
                    <?php if ($images_result->num_rows > 0): ?>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 8px;">
                            <?php 
                            $images_result->data_seek(0);
                            while ($img = $images_result->fetch_assoc()): 
                            ?>
                                <img src="<?php echo BASE_URL . '/' . $img['image_path']; ?>" alt="Product" style="width: 100%; height: 80px; object-fit: cover; border-radius: 4px; cursor: pointer;">
                            <?php endwhile; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <img src="<?php echo BASE_URL; ?>/assets/images/no-image.jpg" alt="No image" style="width: 100%; border-radius: 8px;">
                <?php endif; ?>
            </div>
            
            <!-- Product Info -->
            <div class="card">
                <h1 style="font-size: 28px; margin-bottom: 16px;"><?php echo htmlspecialchars($product['title']); ?></h1>
                <div style="font-size: 32px; font-weight: bold; color: var(--primary-color); margin-bottom: 24px;">
                    <?php echo formatPrice($product['price']); ?>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 24px; padding: 20px; background: var(--background); border-radius: 8px;">
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px;">Merek</div>
                        <div style="font-weight: 600;"><?php echo htmlspecialchars($product['brand']); ?></div>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px;">Model</div>
                        <div style="font-weight: 600;"><?php echo htmlspecialchars($product['model']); ?></div>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px;">Tahun</div>
                        <div style="font-weight: 600;"><?php echo $product['year']; ?></div>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px;">Kilometer</div>
                        <div style="font-weight: 600;"><?php echo number_format($product['mileage']); ?> km</div>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px;">Transmisi</div>
                        <div style="font-weight: 600;"><?php echo $product['transmission']; ?></div>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px;">Bahan Bakar</div>
                        <div style="font-weight: 600;"><?php echo $product['fuel_type']; ?></div>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px;">Warna</div>
                        <div style="font-weight: 600;"><?php echo htmlspecialchars($product['color']); ?></div>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px;">Kondisi</div>
                        <div style="font-weight: 600;"><?php echo $product['condition_status']; ?></div>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px;">Lokasi</div>
                        <div style="font-weight: 600;">📍 <?php echo htmlspecialchars($product['location']); ?></div>
                    </div>
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px;">Dilihat</div>
                        <div style="font-weight: 600;">👁️ <?php echo $product['views']; ?>x</div>
                    </div>
                </div>
                
                <h3 style="margin-bottom: 12px;">Deskripsi</h3>
                <p style="line-height: 1.8; color: var(--text-secondary);">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </p>
            </div>
        </div>
        
        <!-- Seller Info & Actions -->
        <div>
            <div class="card">
                <h3 style="margin-bottom: 16px;">Informasi Penjual</h3>
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
                    <div style="width: 60px; height: 60px; background: var(--primary-light); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                        👤
                    </div>
                    <div>
                        <div style="font-weight: 600; font-size: 18px;"><?php echo htmlspecialchars($product['full_name']); ?></div>
                        <div style="color: var(--text-secondary);">@<?php echo htmlspecialchars($product['username']); ?></div>
                    </div>
                </div>
                
                <?php if ($product['status'] === 'available'): ?>
                    <?php if (isLoggedIn() && $_SESSION['user_id'] != $product['seller_id']): ?>
                        <a href="chat.php?product_id=<?php echo $product['id']; ?>" class="btn btn-primary" style="width: 100%; margin-bottom: 12px;">
                            💬 Chat Penjual
                        </a>
                        <a href="tel:<?php echo $product['phone']; ?>" class="btn btn-outline" style="width: 100%; margin-bottom: 12px;">
                            📞 Hubungi Penjual
                        </a>
                        <form method="POST" action="cart-action.php">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <button type="submit" name="add_to_cart" class="btn btn-primary" style="width: 100%; background: var(--secondary-color);">
                                🛒 Tambah ke Keranjang
                            </button>
                        </form>
                    <?php elseif (isLoggedIn()): ?>
                        <div class="alert alert-success">
                            ✓ Ini adalah produk Anda
                        </div>
                        <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline" style="width: 100%;">
                            ✏️ Edit Produk
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary" style="width: 100%;">
                            🔒 Login untuk Membeli
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-danger">
                        ⚠️ Produk ini sudah terjual
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="card">
                <h3 style="margin-bottom: 12px;">Keamanan Transaksi</h3>
                <div style="color: var(--text-secondary); font-size: 14px; line-height: 1.8;">
                    ✅ Verifikasi penjual<br>
                    ✅ Garansi uang kembali<br>
                    ✅ Cek fisik sebelum beli<br>
                    ✅ Support 24/7
                </div>
            </div>
        </div>
    </div>
    
    <!-- Similar Products -->
    <?php if ($similar_result->num_rows > 0): ?>
        <div style="margin-top: 60px;">
            <h2 class="section-title">Produk Serupa</h2>
            <div class="product-grid">
                <?php while ($similar = $similar_result->fetch_assoc()): ?>
                    <a href="product.php?id=<?php echo $similar['id']; ?>" class="product-card">
                        <img src="<?php echo $similar['image'] ? BASE_URL . '/' . $similar['image'] : BASE_URL . '/assets/images/no-image.jpg'; ?>" alt="<?php echo htmlspecialchars($similar['title']); ?>" class="product-image">
                        <div class="product-info">
                            <div class="product-title"><?php echo htmlspecialchars($similar['title']); ?></div>
                            <div class="product-price"><?php echo formatPrice($similar['price']); ?></div>
                            <div class="product-meta">
                                <span><?php echo $similar['year']; ?></span>
                                <span>•</span>
                                <span><?php echo formatNumber($similar['mileage']); ?> km</span>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
$stmt->close();
$stmt_images->close();
$stmt_similar->close();
$conn->close();
require_once 'includes/footer.php';
?>
