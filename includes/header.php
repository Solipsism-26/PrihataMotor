<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/settings.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Prihata Motor - Marketplace Motor Bekas</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="top-header">
            <div class="container">
                <div class="flex-between">
                    <div>📞 Hubungi: 0812-3456-7890 | 📧 info@otolaris.com</div>
                    <div>Jual Beli Motor Bekas Terpercaya</div>
                </div>
            </div>
        </div>
        
        <div class="header-main">
            <div class="container">
                <nav class="navbar">
                        <a href="<?php echo BASE_URL; ?>/index.php" class="logo">
                        🏍️ Prihata Motor
                    </a>
                    
                    <div class="search-bar">
                        <form action="<?php echo BASE_URL; ?>/products.php" method="GET">
                            <input type="text" name="search" placeholder="Cari motor impianmu..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                            <button type="submit" class="search-btn">🔍 Cari</button>
                        </form>
                    </div>
                    
                    <div class="nav-links">
                        <?php if (isLoggedIn()): ?>
                            <?php
                            // Get unread messages count
                            $conn_header = getDBConnection();
                            $user_id_header = $_SESSION['user_id'];
                            $unread_sql = "SELECT 
                                           SUM(CASE WHEN buyer_id = ? THEN buyer_unread ELSE 0 END) +
                                           SUM(CASE WHEN seller_id = ? THEN seller_unread ELSE 0 END) as total_unread
                                           FROM chats 
                                           WHERE buyer_id = ? OR seller_id = ?";
                            $stmt_unread_header = $conn_header->prepare($unread_sql);
                            $stmt_unread_header->bind_param("iiii", $user_id_header, $user_id_header, $user_id_header, $user_id_header);
                            $stmt_unread_header->execute();
                            $unread_header = $stmt_unread_header->get_result()->fetch_assoc();
                            $total_unread_header = $unread_header['total_unread'] ?? 0;
                            $stmt_unread_header->close();
                            $conn_header->close();
                            ?>
                            <?php if (isAdmin()): ?>
                                <a href="<?php echo BASE_URL; ?>/admin/dashboard.php">⚙️ Dashboard</a>
                            <?php endif; ?>
                            <a href="<?php echo BASE_URL; ?>/messages.php" style="position: relative;">
                                💬 Pesan
                                <?php if ($total_unread_header > 0): ?>
                                    <span style="position: absolute; top: -8px; right: -8px; background: #FF5252; color: white; border-radius: 10px; padding: 2px 6px; font-size: 11px; font-weight: bold;">
                                        <?php echo $total_unread_header; ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                            <a href="<?php echo BASE_URL; ?>/cart.php">🛒 Keranjang</a>
                            <a href="<?php echo BASE_URL; ?>/profile.php">👤 <?php echo htmlspecialchars($_SESSION['username']); ?></a>
                            <a href="<?php echo BASE_URL; ?>/logout.php">🚪 Keluar</a>
                        <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>/login.php" class="btn btn-outline">Masuk</a>
                            <a href="<?php echo BASE_URL; ?>/register.php" class="btn btn-primary">Daftar</a>
                        <?php endif; ?>
                    </div>
                </nav>
            </div>
        </div>
    </header>
