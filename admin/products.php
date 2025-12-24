<?php
$pageTitle = 'Kelola Produk';
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$conn = getDBConnection();

// Handle actions
$message = '';
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    if ($_GET['action'] === 'delete') {
        $conn->query("DELETE FROM products WHERE id = $id");
        $message = 'Produk berhasil dihapus';
    } elseif ($_GET['action'] === 'toggle_featured') {
        $conn->query("UPDATE products SET featured = NOT featured WHERE id = $id");
        $message = 'Status featured berhasil diubah';
    } elseif ($_GET['action'] === 'mark_sold') {
        $conn->query("UPDATE products SET status = 'sold', sold_at = NOW() WHERE id = $id");
        $message = 'Produk ditandai sebagai terjual';
    }
}

// Get all products
$sql = "SELECT p.*, u.username, c.name as category_name,
        (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
        FROM products p 
        LEFT JOIN users u ON p.seller_id = u.id 
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.created_at DESC";
$result = $conn->query($sql);
?>

<div class="container" style="padding: 40px 20px;">
    <div class="flex-between mb-3">
        <h1>Kelola Produk</h1>
        <a href="<?php echo BASE_URL; ?>/sell.php" class="btn btn-primary">➕ Tambah Produk</a>
    </div>
    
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
                        <th style="padding: 12px; width: 80px;">Gambar</th>
                        <th style="padding: 12px;">Produk</th>
                        <th style="padding: 12px;">Kategori</th>
                        <th style="padding: 12px;">Penjual</th>
                        <th style="padding: 12px;">Harga</th>
                        <th style="padding: 12px;">Status</th>
                        <th style="padding: 12px;">Views</th>
                        <th style="padding: 12px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($product = $result->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 12px;">
                                <img src="<?php echo $product['image'] ? BASE_URL . '/' . $product['image'] : BASE_URL . '/assets/images/no-image.jpg'; ?>" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                            </td>
                            <td style="padding: 12px;">
                                <a href="<?php echo BASE_URL . '/product.php?id=' . $product['id']; ?>" style="color: var(--text-primary); text-decoration: none; font-weight: 600;">
                                    <?php echo htmlspecialchars($product['title']); ?>
                                </a>
                                <?php if ($product['featured']): ?>
                                    <span class="badge badge-featured" style="margin-left: 8px;">⭐</span>
                                <?php endif; ?>
                            </td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($product['category_name']); ?></td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($product['username']); ?></td>
                            <td style="padding: 12px; font-weight: 600;"><?php echo formatPrice($product['price']); ?></td>
                            <td style="padding: 12px;">
                                <span class="badge" style="background: <?php 
                                    echo $product['status'] === 'available' ? 'var(--success)' : 
                                         ($product['status'] === 'pending' ? 'var(--warning)' : 'var(--text-secondary)'); 
                                ?>; color: white;">
                                    <?php echo $product['status']; ?>
                                </span>
                            </td>
                            <td style="padding: 12px;">👁️ <?php echo $product['views']; ?></td>
                            <td style="padding: 12px; text-align: center;">
                                <div class="flex gap-1" style="justify-content: center;">
                                    <a href="?action=toggle_featured&id=<?php echo $product['id']; ?>" 
                                       class="btn btn-outline" style="padding: 6px 12px; font-size: 12px;"
                                       title="Toggle Featured">
                                        ⭐
                                    </a>
                                    <?php if ($product['status'] === 'available'): ?>
                                        <a href="?action=mark_sold&id=<?php echo $product['id']; ?>" 
                                           class="btn btn-outline" style="padding: 6px 12px; font-size: 12px;"
                                           onclick="return confirm('Tandai sebagai terjual?')"
                                           title="Mark as Sold">
                                            ✓
                                        </a>
                                    <?php endif; ?>
                                    <a href="?action=delete&id=<?php echo $product['id']; ?>" 
                                       class="btn btn-outline" style="padding: 6px 12px; font-size: 12px; color: var(--danger); border-color: var(--danger);"
                                       onclick="return confirm('Yakin ingin menghapus produk ini?')"
                                       title="Delete">
                                        🗑️
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once __DIR__ . '/../includes/footer.php';
?>
