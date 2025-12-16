<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$conn = getDBConnection();

if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $user_id = $_SESSION['user_id'];
    
    // Check if product exists and is available
    $check = $conn->query("SELECT status FROM products WHERE id = $product_id AND status = 'available'");
    
    if ($check->num_rows > 0) {
        // Check if already in cart
        $existing = $conn->query("SELECT id FROM cart WHERE user_id = $user_id AND product_id = $product_id");
        
        if ($existing->num_rows === 0) {
            $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $user_id, $product_id);
            $stmt->execute();
            $_SESSION['cart_message'] = 'Produk berhasil ditambahkan ke keranjang';
        } else {
            $_SESSION['cart_message'] = 'Produk sudah ada di keranjang';
        }
    }
    
    header('Location: cart.php');
    exit();
}

if (isset($_GET['remove'])) {
    $cart_id = intval($_GET['remove']);
    $user_id = $_SESSION['user_id'];
    
    $conn->query("DELETE FROM cart WHERE id = $cart_id AND user_id = $user_id");
    $_SESSION['cart_message'] = 'Produk dihapus dari keranjang';
    
    header('Location: cart.php');
    exit();
}

header('Location: cart.php');
?>
