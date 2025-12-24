<?php
$pageTitle = 'Profil Saya';
require_once 'includes/header.php';
requireLogin();

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get user info
$user_sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($user_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$error = '';
$success = '';

// Handle order cancellation
if (isset($_GET['action']) && $_GET['action'] === 'cancel_order' && isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);
    
    // Verify order belongs to user and is pending
    $check_sql = "SELECT status FROM orders WHERE id = ? AND user_id = ?";
    $stmt_check = $conn->prepare($check_sql);
    $stmt_check->bind_param("ii", $order_id, $user_id);
    $stmt_check->execute();
    $order_check = $stmt_check->get_result()->fetch_assoc();
    
    if ($order_check && $order_check['status'] === 'pending') {
        // Cancel the order
        $conn->query("UPDATE orders SET status = 'cancelled' WHERE id = $order_id");
        
        // Return products to available
        $result = $conn->query("UPDATE products p 
                     INNER JOIN order_items oi ON p.id = oi.product_id 
                     SET p.status = 'available', p.sold_at = NULL 
                     WHERE oi.order_id = $order_id");
        
        $success = 'Pesanan berhasil dibatalkan dan produk dikembalikan ke available';
    } else {
        $error = 'Pesanan tidak dapat dibatalkan (hanya pesanan pending yang bisa dibatalkan)';
    }
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = sanitizeInput($_POST['full_name']);
    $phone = sanitizeInput($_POST['phone']);
    $address = sanitizeInput($_POST['address']);
    
    $update_sql = "UPDATE users SET full_name = ?, phone = ?, address = ? WHERE id = ?";
    $stmt_update = $conn->prepare($update_sql);
    $stmt_update->bind_param("sssi", $full_name, $phone, $address, $user_id);
    
    if ($stmt_update->execute()) {
        $success = 'Profil berhasil diperbarui';
        $_SESSION['full_name'] = $full_name;
        // Refresh user data
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
    } else {
        $error = 'Gagal memperbarui profil';
    }
}

// Get user's products
$products_sql = "SELECT p.*, 
                 (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image,
                 (SELECT COUNT(*) FROM favorites WHERE product_id = p.id) as favorite_count
                 FROM products p 
                 WHERE p.seller_id = ? 
                 ORDER BY p.created_at DESC";
$stmt_products = $conn->prepare($products_sql);
$stmt_products->bind_param("i", $user_id);
$stmt_products->execute();
$products_result = $stmt_products->get_result();

// Get user's orders
$orders_sql = "SELECT o.*, 
               (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
               FROM orders o 
               WHERE o.user_id = ? 
               ORDER BY o.created_at DESC";
$stmt_orders = $conn->prepare($orders_sql);
$stmt_orders->bind_param("i", $user_id);
$stmt_orders->execute();
$orders_result = $stmt_orders->get_result();

$active_tab = $_GET['tab'] ?? 'profile';
?>

<div class="container" style="padding: 40px 20px;">
    <h1 class="mb-3">👤 Profil Saya</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-danger">⚠️ <?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success">✓ <?php echo $success; ?></div>
    <?php endif; ?>
    
    <!-- Tabs -->
    <div style="display: flex; gap: 12px; margin-bottom: 24px; border-bottom: 2px solid var(--border-color); padding-bottom: 0;">
        <a href="?tab=profile" class="<?php echo $active_tab === 'profile' ? 'active' : ''; ?>" 
           style="padding: 12px 24px; text-decoration: none; color: <?php echo $active_tab === 'profile' ? 'var(--primary-color)' : 'var(--text-secondary)'; ?>; font-weight: 500; border-bottom: 3px solid <?php echo $active_tab === 'profile' ? 'var(--primary-color)' : 'transparent'; ?>;">
            👤 Profil
        </a>
        <a href="?tab=products" class="<?php echo $active_tab === 'products' ? 'active' : ''; ?>" 
           style="padding: 12px 24px; text-decoration: none; color: <?php echo $active_tab === 'products' ? 'var(--primary-color)' : 'var(--text-secondary)'; ?>; font-weight: 500; border-bottom: 3px solid <?php echo $active_tab === 'products' ? 'var(--primary-color)' : 'transparent'; ?>;">
            📦 Produk Saya
        </a>
        <a href="?tab=orders" class="<?php echo $active_tab === 'orders' ? 'active' : ''; ?>" 
           style="padding: 12px 24px; text-decoration: none; color: <?php echo $active_tab === 'orders' ? 'var(--primary-color)' : 'var(--text-secondary)'; ?>; font-weight: 500; border-bottom: 3px solid <?php echo $active_tab === 'orders' ? 'var(--primary-color)' : 'transparent'; ?>;">
            📋 Pesanan
        </a>
    </div>
    
    <?php if ($active_tab === 'profile'): ?>
        <!-- Profile Tab -->
        <div class="card" style="max-width: 700px;">
            <h3 class="mb-3">Informasi Profil</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                    <small style="color: var(--text-secondary);">Username tidak dapat diubah</small>
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                    <small style="color: var(--text-secondary);">Email tidak dapat diubah</small>
                </div>
                
                <div class="form-group">
                    <label for="full_name">Nama Lengkap *</label>
                    <input type="text" id="full_name" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">No. Telepon</label>
                    <input type="tel" id="phone" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="address">Alamat</label>
                    <textarea id="address" name="address" class="form-control" rows="4"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" name="update_profile" class="btn btn-primary">
                    💾 Simpan Perubahan
                </button>
            </form>
        </div>
        
    <?php elseif ($active_tab === 'products'): ?>
        <!-- Products Tab -->
        <div class="flex-between mb-3">
            <h2>Produk Saya (<?php echo $products_result->num_rows; ?>)</h2>
            <a href="sell.php" class="btn btn-primary">➕ Tambah Produk</a>
        </div>
        
        <?php if ($products_result->num_rows > 0): ?>
            <div class="product-grid">
                <?php while ($product = $products_result->fetch_assoc()): ?>
                    <div class="product-card">
                        <img src="<?php echo $product['image'] ? BASE_URL . '/' . $product['image'] : BASE_URL . '/assets/images/no-image.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($product['title']); ?>" class="product-image">
                        <div class="product-info">
                            <div class="product-title"><?php echo htmlspecialchars($product['title']); ?></div>
                            <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                            <div class="product-meta">
                                <span>👁️ <?php echo $product['views']; ?></span>
                                <span>•</span>
                                <span>❤️ <?php echo $product['favorite_count']; ?></span>
                            </div>
                            <div style="margin-top: 12px;">
                                <span class="badge" style="background: <?php 
                                    echo $product['status'] === 'available' ? 'var(--success)' : 
                                         ($product['status'] === 'pending' ? 'var(--warning)' : 'var(--text-secondary)'); 
                                ?>; color: white;">
                                    <?php echo strtoupper($product['status']); ?>
                                </span>
                            </div>
                            <div class="flex gap-1 mt-2">
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline" style="flex: 1; padding: 8px; font-size: 13px;">👁️ Lihat</a>
                                <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary" style="flex: 1; padding: 8px; font-size: 13px;">✏️ Edit</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="card text-center" style="padding: 60px 20px;">
                <div style="font-size: 64px; margin-bottom: 16px;">📦</div>
                <h3>Belum ada produk</h3>
                <p style="color: var(--text-secondary);">Mulai jual motor Anda sekarang!</p>
                <a href="sell.php" class="btn btn-primary mt-2">Jual Motor</a>
            </div>
        <?php endif; ?>
        
    <?php else: ?>
        <!-- Orders Tab -->
        <h2 class="mb-3">Pesanan Saya (<?php echo $orders_result->num_rows; ?>)</h2>
        
        <?php if ($orders_result->num_rows > 0): ?>
            <?php while ($order = $orders_result->fetch_assoc()): ?>
                <div class="card mb-3">
                    <div class="flex-between mb-3">
                        <div>
                            <strong style="font-size: 18px;">Pesanan #<?php echo $order['id']; ?></strong>
                            <div style="color: var(--text-secondary); font-size: 14px;">
                                <?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?>
                            </div>
                        </div>
                        <span class="badge" style="background: <?php 
                            echo $order['status'] === 'completed' ? 'var(--success)' : 
                                 ($order['status'] === 'pending' ? 'var(--warning)' : 
                                 ($order['status'] === 'processing' ? 'var(--primary-color)' : 'var(--text-secondary)')); 
                        ?>; color: white; padding: 8px 16px;">
                            <?php echo strtoupper($order['status']); ?>
                        </span>
                    </div>
                    
                    <div class="flex-between" style="padding-top: 16px; border-top: 1px solid var(--border-color);">
                        <div>
                            <div style="color: var(--text-secondary); font-size: 14px;">Total Pembayaran</div>
                            <div style="font-size: 24px; font-weight: bold; color: var(--primary-color);">
                                <?php echo formatPrice($order['total_amount']); ?>
                            </div>
                            <div style="color: var(--text-secondary); font-size: 14px; margin-top: 4px;">
                                <?php echo $order['item_count']; ?> item • <?php echo $order['payment_method']; ?>
                            </div>
                        </div>
                        <div style="display: flex; gap: 8px;">
                            <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-outline">
                                📋 Detail
                            </a>
                            <?php if ($order['status'] === 'pending'): ?>
                                <a href="?tab=orders&action=cancel_order&order_id=<?php echo $order['id']; ?>" 
                                   class="btn" 
                                   style="background: #FF5252; color: white;"
                                   onclick="return confirm('Yakin ingin membatalkan pesanan ini? Produk akan dikembalikan ke available.')">
                                    ❌ Batalkan
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="card text-center" style="padding: 60px 20px;">
                <div style="font-size: 64px; margin-bottom: 16px;">📋</div>
                <h3>Belum ada pesanan</h3>
                <p style="color: var(--text-secondary);">Mulai belanja motor impian Anda!</p>
                <a href="products.php" class="btn btn-primary mt-2">Cari Motor</a>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php
$stmt->close();
$stmt_products->close();
$stmt_orders->close();
$conn->close();
require_once 'includes/footer.php';
?>
