<?php
$pageTitle = 'Cari Motor';
require_once 'includes/header.php';
require_once 'config/settings.php';

$conn = getDBConnection();

// Build query based on filters
// Show available products AND sold products within last X days
$sold_days = SHOW_SOLD_ITEMS_DAYS;
$where = ["(p.status = 'available' OR (p.status = 'sold' AND p.sold_at >= DATE_SUB(NOW(), INTERVAL $sold_days DAY)))"];
$params = [];
$types = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = '%' . $_GET['search'] . '%';
    $where[] = "(p.title LIKE ? OR p.brand LIKE ? OR p.model LIKE ? OR p.description LIKE ?)";
    $params = array_merge($params, [$search, $search, $search, $search]);
    $types .= "ssss";
}

if (isset($_GET['category']) && !empty($_GET['category'])) {
    $where[] = "p.category_id = ?";
    $params[] = $_GET['category'];
    $types .= "i";
}

if (isset($_GET['min_price']) && !empty($_GET['min_price'])) {
    $where[] = "p.price >= ?";
    $params[] = $_GET['min_price'];
    $types .= "d";
}

if (isset($_GET['max_price']) && !empty($_GET['max_price'])) {
    $where[] = "p.price <= ?";
    $params[] = $_GET['max_price'];
    $types .= "d";
}

if (isset($_GET['brand']) && !empty($_GET['brand'])) {
    $where[] = "p.brand = ?";
    $params[] = $_GET['brand'];
    $types .= "s";
}

if (isset($_GET['featured'])) {
    $where[] = "p.featured = 1";
}

$where_clause = implode(" AND ", $where);

$sql = "SELECT p.*, u.username, u.full_name,
        (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
        FROM products p 
        LEFT JOIN users u ON p.seller_id = u.id 
        WHERE $where_clause
        ORDER BY p.created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Get categories for filter
$categories_sql = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_sql);

// Get unique brands
$brands_sql = "SELECT DISTINCT brand FROM products WHERE status = 'available' ORDER BY brand";
$brands_result = $conn->query($brands_sql);
?>

<div class="container" style="padding: 40px 20px;">
    <h1 class="mb-3">Cari Motor Bekas</h1>
    
    <div style="display: grid; grid-template-columns: 280px 1fr; gap: 24px;">
        <!-- Filters Sidebar -->
        <div>
            <div class="card">
                <h3 style="margin-bottom: 20px;">Filter Pencarian</h3>
                
                <form method="GET" action="">
                    <div class="form-group">
                        <label>Kata Kunci</label>
                        <input type="text" name="search" class="form-control" placeholder="Cari motor..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category" class="form-control">
                            <option value="">Semua Kategori</option>
                            <?php while ($cat = $categories_result->fetch_assoc()): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_GET['category']) && $_GET['category'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Merek</label>
                        <select name="brand" class="form-control">
                            <option value="">Semua Merek</option>
                            <?php while ($brand = $brands_result->fetch_assoc()): ?>
                                <option value="<?php echo $brand['brand']; ?>" <?php echo (isset($_GET['brand']) && $_GET['brand'] == $brand['brand']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($brand['brand']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Harga Minimum</label>
                        <input type="number" name="min_price" class="form-control" placeholder="0" value="<?php echo isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Harga Maksimum</label>
                        <input type="number" name="max_price" class="form-control" placeholder="100000000" value="<?php echo isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : ''; ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Terapkan Filter</button>
                    <a href="products.php" class="btn btn-outline" style="width: 100%; margin-top: 8px;">Reset Filter</a>
                </form>
            </div>
        </div>
        
        <!-- Products Grid -->
        <div>
            <div class="mb-3" style="background: white; padding: 16px; border-radius: 8px;">
                <strong><?php echo $result->num_rows; ?> motor</strong> ditemukan
            </div>
            
            <?php if ($result->num_rows > 0): ?>
                <div class="product-grid">
                    <?php while ($product = $result->fetch_assoc()): ?>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="product-card">
                            <img src="<?php echo $product['image'] ? BASE_URL . '/' . $product['image'] : BASE_URL . '/assets/images/no-image.jpg'; ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="product-image">
                            <div class="product-info">
                                <div class="product-title"><?php echo htmlspecialchars($product['title']); ?></div>
                                <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                                <div class="product-meta">
                                    <span><?php echo $product['year']; ?></span>
                                    <span>•</span>
                                    <span><?php echo formatNumber($product['mileage']); ?> km</span>
                                </div>
                                <div class="product-location">
                                    📍 <?php echo htmlspecialchars($product['location']); ?>
                                </div>
                                <?php if ($product['featured']): ?>
                                    <span class="badge badge-featured">⭐ Pilihan</span>
                                <?php endif; ?>
                                <?php if ($product['status'] === 'sold'): ?>
                                    <span class="badge" style="background: #FF5252; color: white; margin-top: 4px;">✓ TERJUAL</span>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="card text-center" style="padding: 60px 20px;">
                    <div style="font-size: 64px; margin-bottom: 16px;">🔍</div>
                    <h3>Tidak ada motor ditemukan</h3>
                    <p style="color: var(--text-secondary);">Coba ubah filter pencarian Anda atau cari dengan kata kunci lain.</p>
                    <a href="products.php" class="btn btn-primary mt-2">Reset Pencarian</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$stmt->close();
$conn->close();
require_once 'includes/footer.php';
?>
