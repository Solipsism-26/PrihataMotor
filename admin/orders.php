<?php
$pageTitle = 'Kelola Pesanan';
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$conn = getDBConnection();

// Handle status update
$message = '';
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = sanitizeInput($_POST['status']);
    
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    
    if ($stmt->execute()) {
        $message = 'Status pesanan berhasil diperbarui';
        
        // If completed, mark products as sold
        if ($new_status === 'completed') {
            $conn->query("UPDATE products p 
                         INNER JOIN order_items oi ON p.id = oi.product_id 
                         SET p.status = 'sold', p.sold_at = NOW() 
                         WHERE oi.order_id = $order_id");
        }
        
        // If cancelled, return products to available
        if ($new_status === 'cancelled') {
            $result = $conn->query("UPDATE products p 
                         INNER JOIN order_items oi ON p.id = oi.product_id 
                         SET p.status = 'available', p.sold_at = NULL 
                         WHERE oi.order_id = $order_id");
            
            if ($result && $conn->affected_rows > 0) {
                $message .= ' dan ' . $conn->affected_rows . ' produk dikembalikan ke available';
            }
        }
    }
}

// Get all orders
$sql = "SELECT o.*, u.username, u.full_name, u.email,
        (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id
        ORDER BY o.created_at DESC";
$result = $conn->query($sql);
?>

<div class="container" style="padding: 40px 20px;">
    <h1 class="mb-3">Kelola Pesanan</h1>
    
    <?php if ($message): ?>
        <div class="alert alert-success">
            ✓ <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <div class="card">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--border-color); text-align: left;">
                        <th style="padding: 12px;">Order ID</th>
                        <th style="padding: 12px;">Customer</th>
                        <th style="padding: 12px;">Email</th>
                        <th style="padding: 12px;">Items</th>
                        <th style="padding: 12px;">Total</th>
                        <th style="padding: 12px;">Payment</th>
                        <th style="padding: 12px;">Status</th>
                        <th style="padding: 12px;">Tanggal</th>
                        <th style="padding: 12px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = $result->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 12px; font-weight: 600;">#<?php echo $order['id']; ?></td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($order['full_name']); ?></td>
                            <td style="padding: 12px; font-size: 13px;"><?php echo htmlspecialchars($order['email']); ?></td>
                            <td style="padding: 12px;"><?php echo $order['item_count']; ?> item</td>
                            <td style="padding: 12px; font-weight: 600;"><?php echo formatPrice($order['total_amount']); ?></td>
                            <td style="padding: 12px; font-size: 13px;"><?php echo $order['payment_method']; ?></td>
                            <td style="padding: 12px;">
                                <form method="POST" action="" style="margin: 0;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <input type="hidden" name="update_status" value="1">
                                    <select name="status" class="form-control" style="padding: 6px 8px; font-size: 13px; width: auto; min-width: 120px;" onchange="this.form.submit()">
                                        <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                        <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                            <td style="padding: 12px; font-size: 13px;">
                                <?php echo date('d M Y', strtotime($order['created_at'])); ?>
                            </td>
                            <td style="padding: 12px; text-align: center;">
                                <button onclick="toggleDetails(<?php echo $order['id']; ?>)" class="btn btn-outline" style="padding: 6px 12px; font-size: 12px;">
                                    👁️ Detail
                                </button>
                            </td>
                        </tr>
                        <tr id="details-<?php echo $order['id']; ?>" style="display: none;">
                            <td colspan="9" style="padding: 20px; background: var(--background);">
                                <div style="max-width: 800px;">
                                    <h4 style="margin-bottom: 12px;">Detail Pesanan #<?php echo $order['id']; ?></h4>
                                    
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 16px;">
                                        <div>
                                            <strong>Alamat Pengiriman:</strong>
                                            <div style="margin-top: 8px; line-height: 1.6;">
                                                <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
                                            </div>
                                        </div>
                                        <?php if ($order['notes']): ?>
                                            <div>
                                                <strong>Catatan:</strong>
                                                <div style="margin-top: 8px; line-height: 1.6;">
                                                    <?php echo nl2br(htmlspecialchars($order['notes'])); ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <strong>Items:</strong>
                                    <?php
                                    $items_sql = "SELECT oi.*, p.title FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?";
                                    $stmt_items = $conn->prepare($items_sql);
                                    $stmt_items->bind_param("i", $order['id']);
                                    $stmt_items->execute();
                                    $items_result = $stmt_items->get_result();
                                    ?>
                                    <ul style="margin: 8px 0 0 20px;">
                                        <?php while ($item = $items_result->fetch_assoc()): ?>
                                            <li><?php echo htmlspecialchars($item['title']); ?> - <?php echo formatPrice($item['price']); ?></li>
                                        <?php endwhile; ?>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function toggleDetails(orderId) {
    const row = document.getElementById('details-' + orderId);
    if (row.style.display === 'none') {
        row.style.display = 'table-row';
    } else {
        row.style.display = 'none';
    }
}
</script>

<?php
$conn->close();
require_once __DIR__ . '/../includes/footer.php';
?>
