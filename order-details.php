<?php
$pageTitle = 'Detail Pesanan';
require_once 'includes/header.php';
requireLogin();

if (!isset($_GET['id'])) {
    header('Location: profile.php?tab=orders');
    exit();
}

$order_id = intval($_GET['id']);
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
    header('Location: profile.php?tab=orders');
    exit();
}

$order = $result->fetch_assoc();

// Get order items with product details
$items_sql = "SELECT oi.*, p.title, p.brand, p.model, p.year,
              (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image,
              u.full_name as seller_name, u.phone as seller_phone
              FROM order_items oi
              LEFT JOIN products p ON oi.product_id = p.id
              LEFT JOIN users u ON p.seller_id = u.id
              WHERE oi.order_id = ?";
$stmt_items = $conn->prepare($items_sql);
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$items_result = $stmt_items->get_result();
?>

<div class="container" style="padding: 40px 20px;">
    <div class="action-buttons" style="margin-bottom: 20px;">
        <a href="<?php echo BASE_URL; ?>/profile.php?tab=orders" class="btn btn-outline">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Pesanan
        </a>
        <a href="<?php echo BASE_URL . '/invoice.php?id=' . $order_id; ?>" target="_blank" class="btn btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            Lihat Invoice
        </a>
        <a href="<?php echo BASE_URL . '/download-invoice.php?id=' . $order_id; ?>" class="btn btn-success">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            Download PDF
        </a>
        <button onclick="window.print()" class="btn btn-print">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            Cetak
        </button>
    </div>
    
    <style>
        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 16px;
            border-radius: 4px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid transparent;
            gap: 8px;
        }
        
        .btn svg {
            width: 16px;
            height: 16px;
        }
        
        .btn-outline {
            background: white;
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-outline:hover {
            background: #f0f7ff;
        }
        
        .btn-primary {
            background: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background: #1d4ed8;
        }
        
        .btn-success {
            background: #10b981;
            color: white;
        }
        
        .btn-success:hover {
            background: #0d9f6e;
        }
        
        .btn-print {
            background: #1e293b;
            color: white;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }
        
        .btn-print:hover {
            background: #0f172a;
        }
        
        @media print {
            .action-buttons {
                display: none !important;
            }
        }
    </style>
    
    <div class="card mb-3">
        <div class="flex-between mb-3">
            <div>
                <h1 style="margin-bottom: 8px;">Pesanan #<?php echo $order['id']; ?></h1>
                <div style="color: var(--text-secondary);">
                    Dibuat pada <?php echo date('d M Y, H:i', strtotime($order['created_at'])); ?>
                </div>
            </div>
            <div style="display: flex; gap: 10px; align-items: flex-start;">
                <a href="invoice.php?id=<?php echo $order_id; ?>" target="_blank" class="btn" style="background: var(--primary-color); color: white; padding: 10px 15px; border-radius: 4px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px;">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    Download Invoice
                </a>
            <span class="badge" style="background: <?php 
                echo $order['status'] === 'completed' ? 'var(--success)' : 
                     ($order['status'] === 'pending' ? 'var(--warning)' : 
                     ($order['status'] === 'processing' ? 'var(--primary-color)' : 'var(--text-secondary)')); 
            ?>; color: white; padding: 12px 24px; font-size: 16px;">
                <?php echo strtoupper($order['status']); ?>
            </span>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; padding: 20px; background: var(--background); border-radius: 8px;">
            <div>
                <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px;">Metode Pembayaran</div>
                <div style="font-weight: 600;"><?php echo $order['payment_method']; ?></div>
            </div>
            <div>
                <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px;">Total Pembayaran</div>
                <div style="font-weight: 600; color: var(--primary-color); font-size: 18px;"><?php echo formatPrice($order['total_amount']); ?></div>
            </div>
            <div>
                <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px;">Status</div>
                <div style="font-weight: 600;"><?php echo ucfirst($order['status']); ?></div>
            </div>
        </div>
    </div>
    
    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 24px;">
        <!-- Order Items -->
        <div>
            <div class="card">
                <h3 class="mb-3">Item Pesanan</h3>
                
                <?php while ($item = $items_result->fetch_assoc()): ?>
                    <div style="display: grid; grid-template-columns: 120px 1fr; gap: 20px; padding: 20px 0; border-bottom: 1px solid var(--border-color);">
                        <img src="<?php echo $item['image'] ? BASE_URL . '/' . $item['image'] : BASE_URL . '/assets/images/no-image.jpg'; ?>" 
                             alt="<?php echo htmlspecialchars($item['title']); ?>" 
                             style="width: 120px; height: 90px; object-fit: cover; border-radius: 8px;">
                        
                        <div>
                            <a href="product.php?id=<?php echo $item['product_id']; ?>" style="color: var(--text-primary); text-decoration: none;">
                                <h4 style="margin-bottom: 8px;"><?php echo htmlspecialchars($item['title']); ?></h4>
                            </a>
                            <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 8px;">
                                <?php echo $item['brand']; ?> <?php echo $item['model']; ?> • Tahun <?php echo $item['year']; ?>
                            </div>
                            <div style="font-weight: 600; color: var(--primary-color); font-size: 18px; margin-bottom: 8px;">
                                <?php echo formatPrice($item['price']); ?>
                            </div>
                            <div style="color: var(--text-secondary); font-size: 14px;">
                                Penjual: <strong><?php echo htmlspecialchars($item['seller_name']); ?></strong>
                                <?php if ($item['seller_phone']): ?>
                                    • 📞 <a href="tel:<?php echo $item['seller_phone']; ?>" style="color: var(--primary-color);"><?php echo $item['seller_phone']; ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div>
            <div class="card mb-3">
                <h3 class="mb-3">Alamat Pengiriman</h3>
                <div style="padding: 16px; background: var(--background); border-radius: 8px; line-height: 1.8;">
                    <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
                </div>
            </div>
            
            <?php if ($order['notes']): ?>
                <div class="card mb-3">
                    <h3 class="mb-3">Catatan</h3>
                    <div style="padding: 16px; background: var(--background); border-radius: 8px; line-height: 1.8;">
                        <?php echo nl2br(htmlspecialchars($order['notes'])); ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="card">
                <h3 class="mb-3">Ringkasan Pembayaran</h3>
                
                <div style="padding: 16px 0;">
                    <div class="flex-between mb-2">
                        <span>Subtotal</span>
                        <strong><?php echo formatPrice($order['total_amount']); ?></strong>
                    </div>
                    <div class="flex-between mb-2">
                        <span>Biaya Admin</span>
                        <strong style="color: var(--success);">GRATIS</strong>
                    </div>
                    <div class="flex-between" style="padding-top: 16px; border-top: 2px solid var(--border-color); margin-top: 16px;">
                        <span style="font-size: 18px; font-weight: 600;">Total</span>
                        <strong style="font-size: 24px; color: var(--primary-color);"><?php echo formatPrice($order['total_amount']); ?></strong>
                    </div>
                </div>
            </div>
            
            <?php if ($order['status'] === 'pending'): ?>
                <div class="card mt-3" style="background: var(--primary-light);">
                    <strong style="color: var(--primary-color);">📞 Langkah Selanjutnya</strong>
                    <p style="margin: 12px 0 0 0; color: var(--text-primary); line-height: 1.6;">
                        Silakan hubungi penjual untuk mengatur jadwal pengambilan motor dan konfirmasi pembayaran.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$stmt->close();
$stmt_items->close();
$conn->close();
require_once 'includes/footer.php';
?>
