<?php
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$conn = getDBConnection();

// Get statistics
$stats = [
    'total_products' => 0,
    'total_users' => 0,
    'total_orders' => 0,
    'total_revenue' => 0
];

$result = $conn->query("SELECT COUNT(*) as count FROM products");
$stats['total_products'] = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
$stats['total_users'] = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM orders");
$stats['total_orders'] = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'completed'");
$stats['total_revenue'] = $result->fetch_assoc()['total'] ?? 0;

// Recent products
$recent_products = $conn->query("SELECT p.*, u.username FROM products p LEFT JOIN users u ON p.seller_id = u.id ORDER BY p.created_at DESC LIMIT 10");

// Recent orders
$recent_orders = $conn->query("SELECT o.*, u.username FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 10");
?>

<div class="container" style="padding: 40px 20px;">
    <h1 class="mb-3">Admin Dashboard</h1>
    
    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Total Produk</div>
            <div style="font-size: 36px; font-weight: bold; margin: 8px 0;"><?php echo $stats['total_products']; ?></div>
            <div style="font-size: 13px; opacity: 0.8;">Motor yang terdaftar</div>
        </div>
        
        <div class="card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Total User</div>
            <div style="font-size: 36px; font-weight: bold; margin: 8px 0;"><?php echo $stats['total_users']; ?></div>
            <div style="font-size: 13px; opacity: 0.8;">User terdaftar</div>
        </div>
        
        <div class="card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Total Pesanan</div>
            <div style="font-size: 36px; font-weight: bold; margin: 8px 0;"><?php echo $stats['total_orders']; ?></div>
            <div style="font-size: 13px; opacity: 0.8;">Transaksi</div>
        </div>
        
        <div class="card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
            <div style="font-size: 14px; opacity: 0.9;">Total Pendapatan</div>
            <div style="font-size: 36px; font-weight: bold; margin: 8px 0;"><?php echo formatPrice($stats['total_revenue']); ?></div>
            <div style="font-size: 13px; opacity: 0.8;">Dari transaksi selesai</div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="card mb-3">
        <h3 class="mb-2">Quick Actions</h3>
        <div class="flex gap-2">
            <a href="products.php" class="btn btn-primary">📦 Kelola Produk</a>
            <a href="users.php" class="btn btn-outline">👥 Kelola User</a>
            <a href="orders.php" class="btn btn-outline">📋 Kelola Pesanan</a>
            <a href="categories.php" class="btn btn-outline">📁 Kelola Kategori</a>
        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
        <!-- Recent Products -->
        <div class="card">
            <h3 class="mb-3">Produk Terbaru</h3>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border-color); text-align: left;">
                            <th style="padding: 12px;">Produk</th>
                            <th style="padding: 12px;">Penjual</th>
                            <th style="padding: 12px;">Harga</th>
                            <th style="padding: 12px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($product = $recent_products->fetch_assoc()): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 12px;">
                                    <a href="<?php echo BASE_URL . '/product.php?id=' . $product['id']; ?>" style="color: var(--text-primary); text-decoration: none; font-weight: 500;">
                                        <?php echo htmlspecialchars(substr($product['title'], 0, 30)) . (strlen($product['title']) > 30 ? '...' : ''); ?>
                                    </a>
                                </td>
                                <td style="padding: 12px;"><?php echo htmlspecialchars($product['username']); ?></td>
                                <td style="padding: 12px; font-weight: 600;"><?php echo formatPrice($product['price']); ?></td>
                                <td style="padding: 12px;">
                                    <span class="badge" style="background: <?php echo $product['status'] === 'available' ? 'var(--success)' : 'var(--text-secondary)'; ?>; color: white;">
                                        <?php echo $product['status']; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Recent Orders -->
        <div class="card">
            <h3 class="mb-3">Pesanan Terbaru</h3>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border-color); text-align: left;">
                            <th style="padding: 12px;">Order ID</th>
                            <th style="padding: 12px;">User</th>
                            <th style="padding: 12px;">Total</th>
                            <th style="padding: 12px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($order = $recent_orders->fetch_assoc()): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 12px; font-weight: 600;">#<?php echo $order['id']; ?></td>
                                <td style="padding: 12px;"><?php echo htmlspecialchars($order['username']); ?></td>
                                <td style="padding: 12px; font-weight: 600;"><?php echo formatPrice($order['total_amount']); ?></td>
                                <td style="padding: 12px;">
                                    <span class="badge" style="background: <?php 
                                        echo $order['status'] === 'completed' ? 'var(--success)' : 
                                             ($order['status'] === 'pending' ? 'var(--warning)' : 'var(--text-secondary)'); 
                                    ?>; color: white;">
                                        <?php echo $order['status']; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once __DIR__ . '/../includes/footer.php';
?>
