<?php
$pageTitle = 'Pesan';
require_once 'includes/header.php';
requireLogin();

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];

// Get all chats for current user (as buyer or seller)
$sql = "SELECT c.*, 
        p.title as product_title,
        p.price as product_price,
        (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as product_image,
        buyer.username as buyer_username,
        buyer.full_name as buyer_name,
        seller.username as seller_username,
        seller.full_name as seller_name,
        CASE 
            WHEN c.buyer_id = ? THEN c.buyer_unread
            ELSE c.seller_unread
        END as my_unread
        FROM chats c
        INNER JOIN products p ON c.product_id = p.id
        INNER JOIN users buyer ON c.buyer_id = buyer.id
        INNER JOIN users seller ON c.seller_id = seller.id
        WHERE c.buyer_id = ? OR c.seller_id = ?
        ORDER BY c.last_message_at DESC, c.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $user_id, $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Count total unread
$unread_sql = "SELECT 
               SUM(CASE WHEN buyer_id = ? THEN buyer_unread ELSE 0 END) +
               SUM(CASE WHEN seller_id = ? THEN seller_unread ELSE 0 END) as total_unread
               FROM chats 
               WHERE buyer_id = ? OR seller_id = ?";
$stmt_unread = $conn->prepare($unread_sql);
$stmt_unread->bind_param("iiii", $user_id, $user_id, $user_id, $user_id);
$stmt_unread->execute();
$unread_result = $stmt_unread->get_result()->fetch_assoc();
$total_unread = $unread_result['total_unread'] ?? 0;
?>

<div class="container" style="padding: 40px 20px;">
    <div class="flex-between mb-3">
        <h1>💬 Pesan (<?php echo $result->num_rows; ?>)</h1>
        <?php if ($total_unread > 0): ?>
            <span class="badge" style="background: #FF5252; color: white; font-size: 16px; padding: 8px 16px;">
                <?php echo $total_unread; ?> Belum Dibaca
            </span>
        <?php endif; ?>
    </div>
    
    <?php if ($result->num_rows > 0): ?>
        <div class="card" style="padding: 0;">
            <?php while ($chat = $result->fetch_assoc()): ?>
                <?php
                // Determine if user is buyer or seller
                $is_buyer = $chat['buyer_id'] == $user_id;
                $other_user = $is_buyer ? $chat['seller_name'] : $chat['buyer_name'];
                $role_label = $is_buyer ? 'Penjual' : 'Pembeli';
                ?>
                <a href="chat.php?id=<?php echo $chat['id']; ?>" 
                   class="chat-item" 
                   style="display: flex; gap: 16px; padding: 20px; border-bottom: 1px solid var(--border-color); text-decoration: none; color: var(--text-primary); transition: background 0.2s;"
                   onmouseover="this.style.background='var(--background)'" 
                   onmouseout="this.style.background='white'">
                    
                    <!-- Product Image -->
                    <img src="<?php echo $chat['product_image'] ? BASE_URL . '/' . $chat['product_image'] : BASE_URL . '/assets/images/no-image.jpg'; ?>" 
                         alt="Product" 
                         style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                    
                    <!-- Chat Info -->
                    <div style="flex: 1; min-width: 0;">
                        <div class="flex-between mb-1">
                            <strong style="font-size: 16px;"><?php echo htmlspecialchars($chat['product_title']); ?></strong>
                            <?php if ($chat['my_unread'] > 0): ?>
                                <span class="badge" style="background: #FF5252; color: white; font-size: 12px;">
                                    <?php echo $chat['my_unread']; ?> baru
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px;">
                            <?php echo $role_label; ?>: <?php echo htmlspecialchars($other_user); ?>
                        </div>
                        
                        <?php if ($chat['last_message']): ?>
                            <div style="color: var(--text-secondary); font-size: 14px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?php echo htmlspecialchars(substr($chat['last_message'], 0, 100)); ?>
                                <?php if (strlen($chat['last_message']) > 100) echo '...'; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div style="color: var(--text-secondary); font-size: 12px; margin-top: 4px;">
                            <?php 
                            if ($chat['last_message_at']) {
                                echo timeAgo($chat['last_message_at']);
                            } else {
                                echo 'Belum ada pesan';
                            }
                            ?>
                        </div>
                    </div>
                    
                    <!-- Price -->
                    <div style="text-align: right;">
                        <div style="font-weight: bold; color: var(--primary-color); font-size: 16px;">
                            <?php echo formatPrice($chat['product_price']); ?>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="card text-center" style="padding: 60px 20px;">
            <div style="font-size: 64px; margin-bottom: 16px;">💬</div>
            <h3>Belum Ada Pesan</h3>
            <p style="color: var(--text-secondary); margin-bottom: 24px;">
                Mulai chat dengan penjual dari halaman detail produk
            </p>
            <a href="products.php" class="btn btn-primary">Cari Motor</a>
        </div>
    <?php endif; ?>
</div>

<style>
.chat-item:hover {
    background: var(--background) !important;
}
</style>

<?php
$stmt->close();
$conn->close();
require_once 'includes/footer.php';
?>
