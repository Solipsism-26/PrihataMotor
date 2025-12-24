<?php
$pageTitle = 'Edit Produk';
require_once 'includes/header.php';
requireLogin();

if (!isset($_GET['id'])) {
    header('Location: profile.php?tab=products');
    exit();
}

$product_id = intval($_GET['id']);
$conn = getDBConnection();

// Get product details
$sql = "SELECT * FROM products WHERE id = ? AND seller_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $product_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: profile.php?tab=products');
    exit();
}

$product = $result->fetch_assoc();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $brand = sanitizeInput($_POST['brand']);
    $model = sanitizeInput($_POST['model']);
    $year = intval($_POST['year']);
    $mileage = intval($_POST['mileage']);
    $price = floatval($_POST['price']);
    $description = sanitizeInput($_POST['description']);
    $category_id = intval($_POST['category_id']);
    $condition_status = sanitizeInput($_POST['condition_status']);
    $transmission = sanitizeInput($_POST['transmission']);
    $fuel_type = sanitizeInput($_POST['fuel_type']);
    $color = sanitizeInput($_POST['color']);
    $location = sanitizeInput($_POST['location']);
    $status = sanitizeInput($_POST['status']);
    
    if (empty($title) || empty($brand) || empty($model) || $year < 1900 || $price <= 0) {
        $error = 'Mohon lengkapi semua field yang wajib diisi';
    } else {
        // Update product
        $update_sql = "UPDATE products SET 
                       category_id = ?, title = ?, brand = ?, model = ?, year = ?, 
                       mileage = ?, price = ?, description = ?, condition_status = ?, 
                       transmission = ?, fuel_type = ?, color = ?, location = ?, status = ?
                       WHERE id = ? AND seller_id = ?";
        $stmt_update = $conn->prepare($update_sql);
        $stmt_update->bind_param("isssiiisssssssii", 
            $category_id, $title, $brand, $model, $year, 
            $mileage, $price, $description, $condition_status, 
            $transmission, $fuel_type, $color, $location, $status,
            $product_id, $_SESSION['user_id']
        );
        
        if ($stmt_update->execute()) {
            // Handle new image uploads
            if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                $total_files = count($_FILES['images']['name']);
                
                for ($i = 0; $i < $total_files; $i++) {
                    if ($_FILES['images']['error'][$i] === 0) {
                        $file = [
                            'name' => $_FILES['images']['name'][$i],
                            'type' => $_FILES['images']['type'][$i],
                            'tmp_name' => $_FILES['images']['tmp_name'][$i],
                            'size' => $_FILES['images']['size'][$i]
                        ];
                        
                        $upload_result = uploadImage($file);
                        if ($upload_result['success']) {
                            $is_primary = 0;
                            $stmt_img = $conn->prepare("INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, ?)");
                            $stmt_img->bind_param("isi", $product_id, $upload_result['path'], $is_primary);
                            $stmt_img->execute();
                        }
                    }
                }
            }
            
            $success = 'Produk berhasil diperbarui!';
            // Close the previous result set before re-executing
            if (isset($result) && $result) {
                $result->free();
            }
            // Refresh product data
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
        } else {
            $error = 'Terjadi kesalahan saat memperbarui produk';
        }
    }
}

// Get categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name");

// Get product images
$images_sql = "SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC";
$stmt_images = $conn->prepare($images_sql);
$stmt_images->bind_param("i", $product_id);
$stmt_images->execute();
$images_result = $stmt_images->get_result();
?>

<div class="container" style="padding: 60px 20px;">
    <div class="card" style="max-width: 900px; margin: 0 auto;">
        <a href="profile.php?tab=products" style="color: var(--primary-color); text-decoration: none; margin-bottom: 20px; display: inline-block;">
            ← Kembali ke Produk Saya
        </a>
        
        <h2 class="mb-3">Edit Produk</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">⚠️ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">✓ <?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <h3 style="margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid var(--border-color);">📋 Informasi Dasar</h3>
            
            <div class="form-group">
                <label for="title">Judul Iklan *</label>
                <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($product['title']); ?>" required>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="brand">Merek *</label>
                    <input type="text" id="brand" name="brand" class="form-control" value="<?php echo htmlspecialchars($product['brand']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="model">Model *</label>
                    <input type="text" id="model" name="model" class="form-control" value="<?php echo htmlspecialchars($product['model']); ?>" required>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="year">Tahun *</label>
                    <input type="number" id="year" name="year" class="form-control" value="<?php echo $product['year']; ?>" min="1900" max="2025" required>
                </div>
                
                <div class="form-group">
                    <label for="mileage">Kilometer *</label>
                    <input type="number" id="mileage" name="mileage" class="form-control" value="<?php echo $product['mileage']; ?>" min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="price">Harga (Rp) *</label>
                    <input type="number" id="price" name="price" class="form-control" value="<?php echo $product['price']; ?>" min="0" required>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="category_id">Kategori *</label>
                    <select id="category_id" name="category_id" class="form-control" required>
                        <option value="">Pilih Kategori</option>
                        <?php while ($cat = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo $product['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="status">Status *</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="available" <?php echo $product['status'] === 'available' ? 'selected' : ''; ?>>Available</option>
                        <option value="pending" <?php echo $product['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="sold" <?php echo $product['status'] === 'sold' ? 'selected' : ''; ?>>Sold</option>
                    </select>
                </div>
            </div>
            
            <h3 style="margin: 32px 0 20px; padding-bottom: 12px; border-bottom: 2px solid var(--border-color);">🔧 Detail Teknis</h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="condition_status">Kondisi</label>
                    <select id="condition_status" name="condition_status" class="form-control">
                        <option value="Excellent" <?php echo $product['condition_status'] === 'Excellent' ? 'selected' : ''; ?>>Excellent</option>
                        <option value="Good" <?php echo $product['condition_status'] === 'Good' ? 'selected' : ''; ?>>Good</option>
                        <option value="Fair" <?php echo $product['condition_status'] === 'Fair' ? 'selected' : ''; ?>>Fair</option>
                        <option value="Poor" <?php echo $product['condition_status'] === 'Poor' ? 'selected' : ''; ?>>Poor</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="transmission">Transmisi</label>
                    <select id="transmission" name="transmission" class="form-control">
                        <option value="Manual" <?php echo $product['transmission'] === 'Manual' ? 'selected' : ''; ?>>Manual</option>
                        <option value="Automatic" <?php echo $product['transmission'] === 'Automatic' ? 'selected' : ''; ?>>Automatic</option>
                        <option value="Semi-Automatic" <?php echo $product['transmission'] === 'Semi-Automatic' ? 'selected' : ''; ?>>Semi-Automatic</option>
                    </select>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="fuel_type">Bahan Bakar</label>
                    <select id="fuel_type" name="fuel_type" class="form-control">
                        <option value="Gasoline" <?php echo $product['fuel_type'] === 'Gasoline' ? 'selected' : ''; ?>>Gasoline</option>
                        <option value="Electric" <?php echo $product['fuel_type'] === 'Electric' ? 'selected' : ''; ?>>Electric</option>
                        <option value="Hybrid" <?php echo $product['fuel_type'] === 'Hybrid' ? 'selected' : ''; ?>>Hybrid</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="color">Warna</label>
                    <input type="text" id="color" name="color" class="form-control" value="<?php echo htmlspecialchars($product['color']); ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="location">Lokasi *</label>
                <input type="text" id="location" name="location" class="form-control" value="<?php echo htmlspecialchars($product['location']); ?>" required>
            </div>
            
            <h3 style="margin: 32px 0 20px; padding-bottom: 12px; border-bottom: 2px solid var(--border-color);">📝 Deskripsi & Foto</h3>
            
            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control" rows="6"><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>
            
            <?php if ($images_result->num_rows > 0): ?>
                <div class="form-group">
                    <label>Foto Saat Ini</label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; margin-bottom: 16px;">
                        <?php while ($img = $images_result->fetch_assoc()): ?>
                            <div style="position: relative;">
                                <img src="<?php echo BASE_URL . '/' . $img['image_path']; ?>" style="width: 100%; height: 120px; object-fit: cover; border-radius: 8px;">
                                <?php if ($img['is_primary']): ?>
                                    <span class="badge badge-featured" style="position: absolute; top: 8px; left: 8px;">Utama</span>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="images">Upload Foto Tambahan</label>
                <input type="file" id="images" name="images[]" class="form-control" accept="image/*" multiple>
                <small style="color: var(--text-secondary);">Format: JPG, PNG, max 5MB per foto</small>
            </div>
            
            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    💾 Simpan Perubahan
                </button>
                <a href="profile.php?tab=products" class="btn btn-outline" style="padding: 10px 24px;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php
$stmt->close();
$stmt_images->close();
$conn->close();
require_once 'includes/footer.php';
?>
