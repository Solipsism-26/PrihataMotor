<?php
$pageTitle = 'Kelola User';
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$conn = getDBConnection();

// Handle actions
$message = '';
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    if ($_GET['action'] === 'delete' && $id != $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id = $id AND role != 'admin'");
        $message = 'User berhasil dihapus';
    } elseif ($_GET['action'] === 'toggle_role' && $id != $_SESSION['user_id']) {
        $conn->query("UPDATE users SET role = IF(role = 'user', 'admin', 'user') WHERE id = $id");
        $message = 'Role user berhasil diubah';
    }
}

// Get all users
$sql = "SELECT u.*, 
        (SELECT COUNT(*) FROM products WHERE seller_id = u.id) as product_count,
        (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as order_count
        FROM users u 
        ORDER BY u.created_at DESC";
$result = $conn->query($sql);
?>

<div class="container" style="padding: 40px 20px;">
    <h1 class="mb-3">Kelola User</h1>
    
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
                        <th style="padding: 12px;">ID</th>
                        <th style="padding: 12px;">Username</th>
                        <th style="padding: 12px;">Nama Lengkap</th>
                        <th style="padding: 12px;">Email</th>
                        <th style="padding: 12px;">Telepon</th>
                        <th style="padding: 12px;">Role</th>
                        <th style="padding: 12px;">Produk</th>
                        <th style="padding: 12px;">Pesanan</th>
                        <th style="padding: 12px;">Terdaftar</th>
                        <th style="padding: 12px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $result->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: 12px; font-weight: 600;"><?php echo $user['id']; ?></td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($user['username']); ?></td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($user['email']); ?></td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($user['phone'] ?? '-'); ?></td>
                            <td style="padding: 12px;">
                                <span class="badge" style="background: <?php echo $user['role'] === 'admin' ? 'var(--secondary-color)' : 'var(--primary-color)'; ?>; color: white;">
                                    <?php echo strtoupper($user['role']); ?>
                                </span>
                            </td>
                            <td style="padding: 12px;"><?php echo $user['product_count']; ?></td>
                            <td style="padding: 12px;"><?php echo $user['order_count']; ?></td>
                            <td style="padding: 12px; font-size: 13px;">
                                <?php echo date('d M Y', strtotime($user['created_at'])); ?>
                            </td>
                            <td style="padding: 12px; text-align: center;">
                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                    <div class="flex gap-1" style="justify-content: center;">
                                        <a href="?action=toggle_role&id=<?php echo $user['id']; ?>" 
                                           class="btn btn-outline" style="padding: 6px 12px; font-size: 12px;"
                                           onclick="return confirm('Ubah role user ini?')"
                                           title="Toggle Role">
                                            🔄
                                        </a>
                                        <?php if ($user['role'] !== 'admin'): ?>
                                            <a href="?action=delete&id=<?php echo $user['id']; ?>" 
                                               class="btn btn-outline" style="padding: 6px 12px; font-size: 12px; color: var(--danger); border-color: var(--danger);"
                                               onclick="return confirm('Yakin ingin menghapus user ini? Semua data terkait akan dihapus.')"
                                               title="Delete">
                                                🗑️
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span style="color: var(--text-secondary); font-size: 12px;">Akun Anda</span>
                                <?php endif; ?>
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
