<?php
$pageTitle = 'Chat';
require_once 'includes/header.php';
requireLogin();

$conn = getDBConnection();
$user_id = $_SESSION['user_id'];
$chat_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle new chat creation from product page
if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);
    
    // Get product and seller info
    $product_sql = "SELECT id, seller_id FROM products WHERE id = ?";
    $stmt_product = $conn->prepare($product_sql);
    $stmt_product->bind_param("i", $product_id);
    $stmt_product->execute();
    $product = $stmt_product->get_result()->fetch_assoc();
    
    if ($product && $product['seller_id'] != $user_id) {
        // Check if chat already exists
        $check_sql = "SELECT id FROM chats WHERE product_id = ? AND buyer_id = ? AND seller_id = ?";
        $stmt_check = $conn->prepare($check_sql);
        $stmt_check->bind_param("iii", $product_id, $user_id, $product['seller_id']);
        $stmt_check->execute();
        $existing = $stmt_check->get_result()->fetch_assoc();
        
        if ($existing) {
            $chat_id = $existing['id'];
        } else {
            // Create new chat
            $insert_sql = "INSERT INTO chats (product_id, buyer_id, seller_id) VALUES (?, ?, ?)";
            $stmt_insert = $conn->prepare($insert_sql);
            $stmt_insert->bind_param("iii", $product_id, $user_id, $product['seller_id']);
            if ($stmt_insert->execute()) {
                $chat_id = $conn->insert_id;
            }
        }
        
        // Redirect to chat
        header("Location: chat.php?id=$chat_id");
        exit;
    }
}

if (!$chat_id) {
    header("Location: messages.php");
    exit;
}

// Handle message sending
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $message = trim($_POST['message']);
    
    if (!empty($message)) {
        // Insert message
        $insert_msg = "INSERT INTO chat_messages (chat_id, sender_id, message) VALUES (?, ?, ?)";
        $stmt_msg = $conn->prepare($insert_msg);
        $stmt_msg->bind_param("iis", $chat_id, $user_id, $message);
        
        if ($stmt_msg->execute()) {
            // Update chat last message
            $update_chat = "UPDATE chats SET 
                           last_message = ?,
                           last_message_at = NOW(),
                           buyer_unread = CASE WHEN buyer_id != ? THEN buyer_unread + 1 ELSE buyer_unread END,
                           seller_unread = CASE WHEN seller_id != ? THEN seller_unread + 1 ELSE seller_unread END
                           WHERE id = ?";
            $stmt_update = $conn->prepare($update_chat);
            $stmt_update->bind_param("siii", $message, $user_id, $user_id, $chat_id);
            $stmt_update->execute();
        }
        
        // Redirect to refresh
        header("Location: chat.php?id=$chat_id");
        exit;
    }
}

// Get chat details
$chat_sql = "SELECT c.*, 
             p.title as product_title,
             p.price as product_price,
             p.brand, p.model, p.year,
             (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as product_image,
             buyer.username as buyer_username,
             buyer.full_name as buyer_name,
             seller.username as seller_username,
             seller.full_name as seller_name
             FROM chats c
             INNER JOIN products p ON c.product_id = p.id
             INNER JOIN users buyer ON c.buyer_id = buyer.id
             INNER JOIN users seller ON c.seller_id = seller.id
             WHERE c.id = ? AND (c.buyer_id = ? OR c.seller_id = ?)";
$stmt_chat = $conn->prepare($chat_sql);
$stmt_chat->bind_param("iii", $chat_id, $user_id, $user_id);
$stmt_chat->execute();
$chat = $stmt_chat->get_result()->fetch_assoc();

if (!$chat) {
    header("Location: messages.php");
    exit;
}

// Mark messages as read
$mark_read = "UPDATE chat_messages SET is_read = TRUE 
              WHERE chat_id = ? AND sender_id != ? AND is_read = FALSE";
$stmt_read = $conn->prepare($mark_read);
$stmt_read->bind_param("ii", $chat_id, $user_id);
$stmt_read->execute();

// Reset unread count
if ($chat['buyer_id'] == $user_id) {
    $conn->query("UPDATE chats SET buyer_unread = 0 WHERE id = $chat_id");
} else {
    $conn->query("UPDATE chats SET seller_unread = 0 WHERE id = $chat_id");
}

// Get all messages
$messages_sql = "SELECT m.*, u.full_name, u.username
                 FROM chat_messages m
                 INNER JOIN users u ON m.sender_id = u.id
                 WHERE m.chat_id = ?
                 ORDER BY m.created_at ASC";
$stmt_messages = $conn->prepare($messages_sql);
$stmt_messages->bind_param("i", $chat_id);
$stmt_messages->execute();
$messages_result = $stmt_messages->get_result();

$is_buyer = $chat['buyer_id'] == $user_id;
$other_user = $is_buyer ? $chat['seller_name'] : $chat['buyer_name'];
?>

<div class="container" style="padding: 20px; max-width: 1000px;">
    <!-- Chat Header -->
    <div class="card mb-3" style="padding: 16px;">
        <div style="display: flex; gap: 16px; align-items: center;">
            <a href="messages.php" class="btn btn-outline" style="padding: 8px 12px;">← Kembali</a>
            
            <img src="<?php echo $chat['product_image'] ? BASE_URL . '/' . $chat['product_image'] : BASE_URL . '/assets/images/no-image.jpg'; ?>" 
                 alt="Product" 
                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
            
            <div style="flex: 1;">
                <a href="product.php?id=<?php echo $chat['product_id']; ?>" style="color: var(--text-primary); text-decoration: none;">
                    <strong style="font-size: 16px;"><?php echo htmlspecialchars($chat['product_title']); ?></strong>
                </a>
                <div style="color: var(--text-secondary); font-size: 14px;">
                    Chat dengan: <?php echo htmlspecialchars($other_user); ?>
                </div>
            </div>
            
            <div style="text-align: right;">
                <div style="font-weight: bold; color: var(--primary-color); font-size: 18px;">
                    <?php echo formatPrice($chat['product_price']); ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Messages Area -->
    <div class="card" style="padding: 20px; min-height: 500px; max-height: 600px; overflow-y: auto; margin-bottom: 16px;" id="messagesArea">
        <?php if ($messages_result->num_rows > 0): ?>
            <?php while ($msg = $messages_result->fetch_assoc()): ?>
                <?php $is_mine = $msg['sender_id'] == $user_id; ?>
                <div style="display: flex; justify-content: <?php echo $is_mine ? 'flex-end' : 'flex-start'; ?>; margin-bottom: 16px;">
                    <div style="max-width: 70%;">
                        <?php if (!$is_mine): ?>
                            <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 4px;">
                                <?php echo htmlspecialchars($msg['full_name']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div style="background: <?php echo $is_mine ? 'var(--primary-color)' : '#E5E7E9'; ?>; 
                                    color: <?php echo $is_mine ? 'white' : 'var(--text-primary)'; ?>; 
                                    padding: 12px 16px; 
                                    border-radius: 16px; 
                                    word-wrap: break-word;">
                            <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                        </div>
                        
                        <div style="font-size: 11px; color: var(--text-secondary); margin-top: 4px; text-align: <?php echo $is_mine ? 'right' : 'left'; ?>;">
                            <?php echo date('d M Y, H:i', strtotime($msg['created_at'])); ?>
                            <?php if ($is_mine && $msg['is_read']): ?>
                                <span style="color: var(--primary-color);">✓✓</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="text-center" style="padding: 60px 20px; color: var(--text-secondary);">
                <div style="font-size: 48px; margin-bottom: 16px;">💬</div>
                <p>Belum ada pesan. Mulai percakapan!</p>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Message Input -->
    <div class="card" style="padding: 16px;">
        <form method="POST" action="" style="display: flex; gap: 12px;">
            <textarea name="message" 
                      class="form-control" 
                      placeholder="Ketik pesan Anda..." 
                      rows="2" 
                      required 
                      style="flex: 1; resize: none;"
                      onkeydown="if(event.key==='Enter' && !event.shiftKey){event.preventDefault();this.form.submit();}"></textarea>
            <button type="submit" class="btn btn-primary" style="padding: 12px 24px; white-space: nowrap;">
                📤 Kirim
            </button>
        </form>
        <div style="font-size: 12px; color: var(--text-secondary); margin-top: 8px;">
            Tekan Enter untuk kirim, Shift+Enter untuk baris baru
        </div>
    </div>
</div>

<script>
// Auto scroll to bottom
const messagesArea = document.getElementById('messagesArea');
if (messagesArea) {
    messagesArea.scrollTop = messagesArea.scrollHeight;
}

// Auto refresh every 5 seconds
setInterval(function() {
    location.reload();
}, 5000);
</script>

<?php
$stmt_chat->close();
$stmt_messages->close();
$conn->close();
require_once 'includes/footer.php';
?>
