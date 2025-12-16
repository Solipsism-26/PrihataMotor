<?php
$pageTitle = 'Checkout';
require_once 'includes/header.php';
requireLogin();

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get cart items
$sql = "SELECT c.*, p.*
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ? AND p.status = 'available'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$items = [];
$total = 0;
while ($item = $result->fetch_assoc()) {
    $items[] = $item;
    $total += $item['price'];
}

if (count($items) === 0) {
    header('Location: cart.php');
    exit();
}

// Get user info
$user_sql = "SELECT * FROM users WHERE id = ?";
$stmt_user = $conn->prepare($user_sql);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = sanitizeInput($_POST['shipping_address'] ?? '');
    $payment_method = sanitizeInput($_POST['payment_method'] ?? '');
    $notes = sanitizeInput($_POST['notes'] ?? '');
    
    if (empty($shipping_address) || empty($payment_method)) {
        $error = 'Alamat pengiriman dan metode pembayaran harus diisi';
    } else {
        // Create order
        $stmt_order = $conn->prepare("INSERT INTO orders (user_id, total_amount, payment_method, shipping_address, notes) VALUES (?, ?, ?, ?, ?)");
        $stmt_order->bind_param("idsss", $user_id, $total, $payment_method, $shipping_address, $notes);
        
        if ($stmt_order->execute()) {
            $order_id = $conn->insert_id;
            
            // Add order items
            foreach ($items as $item) {
                $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, price, quantity) VALUES (?, ?, ?, 1)");
                $stmt_item->bind_param("iid", $order_id, $item['product_id'], $item['price']);
                $stmt_item->execute();
                
                // Mark product as pending
                $conn->query("UPDATE products SET status = 'pending' WHERE id = " . $item['product_id']);
            }
            
            // Clear cart
            $conn->query("DELETE FROM cart WHERE user_id = $user_id");
            
            header("Location: order-success.php?order_id=$order_id");
            exit();
        } else {
            $error = 'Terjadi kesalahan saat memproses pesanan';
        }
    }
}
?>

<div class="container" style="padding: 60px 20px;">
    <h1 class="mb-3">💳 Checkout</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-danger">⚠️ <?php echo $error; ?></div>
    <?php endif; ?>
    
    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 24px;">
        <!-- Checkout Form -->
        <div>
            <form method="POST" action="">
                <div class="card mb-3">
                    <h3 class="mb-3">📍 Alamat Pengiriman</h3>
                    <div class="form-group">
                        <label for="shipping_address">Alamat Lengkap *</label>
                        <textarea id="shipping_address" name="shipping_address" class="form-control" rows="4" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>
                </div>
                
                <div class="card mb-3">
                    <h3 class="mb-3">💰 Metode Pembayaran</h3>
                    <div class="form-group">
                        <label>
                            <input type="radio" name="payment_method" value="Transfer Bank" required checked>
                            <strong style="margin-left: 8px;">Transfer Bank</strong>
                            <div style="color: var(--text-secondary); font-size: 14px; margin-left: 28px;">
                                BCA, Mandiri, BNI, BRI
                            </div>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="radio" name="payment_method" value="Cash" required>
                            <strong style="margin-left: 8px;">Cash (COD)</strong>
                            <div style="color: var(--text-secondary); font-size: 14px; margin-left: 28px;">
                                Bayar saat motor diterima
                            </div>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="radio" name="payment_method" value="E-Wallet" required>
                            <strong style="margin-left: 8px;">E-Wallet</strong>
                            <div style="color: var(--text-secondary); font-size: 14px; margin-left: 28px;">
                                GoPay, OVO, Dana, ShopeePay
                            </div>
                        </label>
                    </div>
                </div>
                
                <div class="card mb-3">
                    <h3 class="mb-3">📝 Catatan (Opsional)</h3>
                    <div class="form-group">
                        <textarea id="notes" name="notes" class="form-control" rows="3" placeholder="Tambahkan catatan untuk penjual..."></textarea>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 18px;">
                    ✓ Konfirmasi Pesanan
                </button>
            </form>
        </div>
        
        <!-- Order Summary -->
        <div>
            <div class="card" style="position: sticky; top: 100px;">
                <h3 class="mb-3">Ringkasan Pesanan</h3>
                
                <div style="max-height: 300px; overflow-y: auto; margin-bottom: 20px;">
                    <?php foreach ($items as $item): ?>
                        <div style="padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                            <div style="font-weight: 600; margin-bottom: 4px;">
                                <?php echo htmlspecialchars(substr($item['title'], 0, 40)) . (strlen($item['title']) > 40 ? '...' : ''); ?>
                            </div>
                            <div style="color: var(--text-secondary); font-size: 14px;">
                                <?php echo formatPrice($item['price']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="padding: 20px 0; border-top: 2px solid var(--border-color);">
                    <div class="flex-between mb-2">
                        <span>Subtotal (<?php echo count($items); ?> item)</span>
                        <strong><?php echo formatPrice($total); ?></strong>
                    </div>
                    <div class="flex-between mb-2">
                        <span>Biaya Admin</span>
                        <strong style="color: var(--success);">GRATIS</strong>
                    </div>
                    <div class="flex-between mb-3" style="padding-top: 12px; border-top: 1px solid var(--border-color);">
                        <span style="font-size: 18px;">Total Pembayaran</span>
                        <strong style="font-size: 24px; color: var(--primary-color);"><?php echo formatPrice($total); ?></strong>
                    </div>
                </div>
                
                <div style="background: var(--primary-light); padding: 16px; border-radius: 8px; font-size: 13px;">
                    <strong>🔒 Transaksi Aman</strong><br>
                    Data Anda dilindungi dengan enkripsi SSL
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$stmt->close();
$stmt_user->close();
$conn->close();
require_once 'includes/footer.php';
?>
