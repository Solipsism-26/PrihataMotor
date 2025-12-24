<?php
$pageTitle = 'Keranjang Belanja';
require_once 'includes/header.php';
requireLogin();

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get cart items
$sql = "SELECT c.*, p.*, u.username, u.full_name,
        (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
        FROM cart c
        JOIN products p ON c.product_id = p.id
        LEFT JOIN users u ON p.seller_id = u.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
$items = [];
while ($item = $result->fetch_assoc()) {
    $items[] = $item;
    $total += $item['price'];
}
?>

<div class="container" style="padding: 60px 20px;">
    <h1 class="mb-3">🛒 Keranjang Belanja</h1>
    
    <?php if (isset($_SESSION['cart_message'])): ?>
        <div class="alert alert-success">
            ✓ <?php echo $_SESSION['cart_message']; ?>
        </div>
        <?php unset($_SESSION['cart_message']); ?>
    <?php endif; ?>
    
    <?php if (count($items) > 0): ?>
        <div style="display: grid; grid-template-columns: 1fr 400px; gap: 24px;">
            <!-- Cart Items -->
            <div>
                <?php foreach ($items as $item): ?>
                    <div class="card mb-2">
                        <div style="display: grid; grid-template-columns: 120px 1fr auto; gap: 20px; align-items: center;">
                            <img src="<?php echo $item['image'] ? BASE_URL . '/' . $item['image'] : BASE_URL . '/assets/images/no-image.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                 style="width: 120px; height: 90px; object-fit: cover; border-radius: 8px;">
                            
                            <div>
                                <a href="product.php?id=<?php echo $item['product_id']; ?>" style="color: var(--text-primary); text-decoration: none;">
                                    <h3 style="font-size: 18px; margin-bottom: 8px;"><?php echo htmlspecialchars($item['title']); ?></h3>
                                </a>
                                <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 8px;">
                                    <?php echo $item['year']; ?> • <?php echo formatNumber($item['mileage']); ?> km • <?php echo $item['transmission']; ?>
                                </div>
                                <div style="color: var(--text-secondary); font-size: 14px;">
                                    Penjual: <strong><?php echo htmlspecialchars($item['full_name']); ?></strong>
                                </div>
                            </div>
                            
                            <div style="text-align: right;">
                                <div style="font-size: 24px; font-weight: bold; color: var(--primary-color); margin-bottom: 12px;">
                                    <?php echo formatPrice($item['price']); ?>
                                </div>
                                <a href="cart-action.php?remove=<?php echo $item['id']; ?>" 
                                   class="btn btn-outline" 
                                   style="color: var(--danger); border-color: var(--danger); font-size: 14px; padding: 8px 16px;"
                                   onclick="return confirm('Hapus dari keranjang?')">
                                    🗑️ Hapus
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Summary -->
            <div>
                <div class="card" style="position: sticky; top: 100px;">
                    <h3 style="margin-bottom: 20px;">Ringkasan Belanja</h3>
                    
                    <div style="padding: 16px 0; border-bottom: 1px solid var(--border-color);">
                        <div class="flex-between mb-2">
                            <span>Total Produk</span>
                            <strong><?php echo count($items); ?> item</strong>
                        </div>
                        <div class="flex-between">
                            <span>Total Harga</span>
                            <strong><?php echo formatPrice($total); ?></strong>
                        </div>
                    </div>
                    
                    <div style="padding: 20px 0;">
                        <div style="font-size: 18px; margin-bottom: 4px; color: var(--text-secondary);">Total Pembayaran</div>
                        <div style="font-size: 32px; font-weight: bold; color: var(--primary-color);">
                            <?php echo formatPrice($total); ?>
                        </div>
                    </div>
                    
                    <form method="POST" action="checkout.php">
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 16px;">
                            💳 Proses Checkout
                        </button>
                    </form>
                    
                    <a href="products.php" class="btn btn-outline" style="width: 100%; margin-top: 12px; text-align: center;">
                        ← Lanjut Belanja
                    </a>
                    
                    <div style="margin-top: 20px; padding: 16px; background: var(--primary-light); border-radius: 8px; font-size: 13px;">
                        <strong>💡 Tips Aman Berbelanja:</strong><br>
                        • Cek kondisi motor sebelum membeli<br>
                        • Verifikasi surat-surat kendaraan<br>
                        • Gunakan metode pembayaran yang aman<br>
                        • Bertransaksi di tempat yang aman
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card text-center" style="padding: 80px 20px;">
            <div style="font-size: 80px; margin-bottom: 20px;">🛒</div>
            <h2 style="margin-bottom: 12px;">Keranjang Kosong</h2>
            <p style="color: var(--text-secondary); font-size: 18px; margin-bottom: 24px;">
                Belum ada produk di keranjang Anda. Yuk, mulai belanja!
            </p>
            <a href="products.php" class="btn btn-primary" style="font-size: 18px; padding: 14px 32px;">
                🔍 Cari Motor
            </a>
        </div>
    <?php endif; ?>
</div>

<?php
$stmt->close();
$conn->close();
require_once 'includes/footer.php';
?>
