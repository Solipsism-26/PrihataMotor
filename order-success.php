<?php
$pageTitle = 'Pesanan Berhasil';
require_once 'includes/header.php';
requireLogin();

if (!isset($_GET['order_id'])) {
    header('Location: index.php');
    exit();
}

$order_id = intval($_GET['order_id']);
$conn = getDBConnection();

// Get order details
$sql = "SELECT o.*, u.full_name, u.email, u.phone
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        WHERE o.id = ? AND o.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit();
}

$order = $result->fetch_assoc();

// Get order items
$items_sql = "SELECT oi.*, p.title, p.brand, p.model
              FROM order_items oi
              LEFT JOIN products p ON oi.product_id = p.id
              WHERE oi.order_id = ?";
$stmt_items = $conn->prepare($items_sql);
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items_result = $stmt_items->get_result();
?>

<div class="container" style="padding: 60px 20px;">
    <div class="card" style="max-width: 700px; margin: 0 auto; text-align: center;">
        <div style="font-size: 80px; color: var(--success); margin-bottom: 20px;">✓</div>
        <h1 style="color: var(--success); margin-bottom: 12px;">Pesanan Berhasil!</h1>
            <p style="font-size: 18px; color: var(--text-secondary); margin-bottom: 32px;">
            <p>Terima kasih telah berbelanja di Prihata Motor</p>
        </p>
        
        <div style="background: var(--background); padding: 24px; border-radius: 12px; margin-bottom: 32px; text-align: left;">
            <div class="flex-between mb-2">
                <span style="color: var(--text-secondary);">No. Pesanan</span>
                <strong style="font-size: 18px;">#<?php echo $order['id']; ?></strong>
            </div>
            <div class="flex-between mb-2">
                <span style="color: var(--text-secondary);">Tanggal</span>
                <strong><?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?></strong>
            </div>
            <div class="flex-between mb-2">
                <span style="color: var(--text-secondary);">Total Pembayaran</span>
                <strong style="font-size: 20px; color: var(--primary-color);"><?php echo formatPrice($order['total_amount']); ?></strong>
            </div>
            <div class="flex-between">
                <span style="color: var(--text-secondary);">Metode Pembayaran</span>
                <strong><?php echo $order['payment_method']; ?></strong>
            </div>
        </div>
        
        <div style="text-align: left; margin-bottom: 32px;">
            <h3 style="margin-bottom: 16px;">Item Pesanan</h3>
            <?php while ($item = $items_result->fetch_assoc()): ?>
                <div style="padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <div style="font-weight: 600;"><?php echo htmlspecialchars($item['title']); ?></div>
                    <div style="color: var(--text-secondary); font-size: 14px;">
                        Harga: <?php echo formatPrice($item['price']); ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        
        <div style="background: var(--primary-light); padding: 20px; border-radius: 8px; margin-bottom: 24px; text-align: left;">
            <strong style="color: var(--primary-color);">📩 Langkah Selanjutnya:</strong>
            <ol style="margin: 12px 0 0 20px; color: var(--text-primary);">
                <li>Kami akan menghubungi Anda melalui email/telepon</li>
                <li>Penjual akan mengkonfirmasi ketersediaan motor</li>
                <li>Atur jadwal untuk melihat dan mengambil motor</li>
                <li>Lakukan pembayaran sesuai metode yang dipilih</li>
            </ol>
        </div>
        
        <div class="flex gap-2" style="justify-content: center;">
            <a href="profile.php?tab=orders" class="btn btn-primary">
                📋 Lihat Pesanan Saya
            </a>
            <a href="products.php" class="btn btn-outline">
                🔍 Cari Motor Lain
            </a>
        </div>
    </div>
</div>

<?php
$stmt->close();
$stmt_items->close();
$conn->close();
require_once 'includes/footer.php';
?>
