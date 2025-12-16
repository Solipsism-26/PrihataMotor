<?php
$pageTitle = 'Jual Motor';
require_once 'includes/header.php';
requireLogin();

$conn = getDBConnection();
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
    $seller_id = $_SESSION['user_id'];
    
    if (empty($title) || empty($brand) || empty($model) || $year < 1900 || $price <= 0) {
        $error = 'Mohon lengkapi semua field yang wajib diisi';
    } else {
        // Insert product
        $stmt = $conn->prepare("INSERT INTO products (seller_id, category_id, title, brand, model, year, mileage, price, description, condition_status, transmission, fuel_type, color, location) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisssiidssssss", $seller_id, $category_id, $title, $brand, $model, $year, $mileage, $price, $description, $condition_status, $transmission, $fuel_type, $color, $location);
        
        if ($stmt->execute()) {
            $product_id = $conn->insert_id;
            
            // Handle image uploads
            if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                $upload_count = 0;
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
                            $is_primary = ($upload_count === 0) ? 1 : 0;
                            $stmt_img = $conn->prepare("INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, ?)");
                            $stmt_img->bind_param("isi", $product_id, $upload_result['path'], $is_primary);
                            $stmt_img->execute();
                            $upload_count++;
                        }
                    }
                }
            }
            
            $success = 'Produk berhasil ditambahkan! Mengarahkan...';
            header("refresh:2;url=product.php?id=$product_id");
        } else {
            $error = 'Terjadi kesalahan saat menambahkan produk';
        }
        
        $stmt->close();
    }
}

// Get categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name");
?>

<div class="container" style="padding: 60px 20px;">
    <div class="card" style="max-width: 900px; margin: 0 auto;">
        <h2 class="mb-3">Jual Motor Anda</h2>
        <p style="color: var(--text-secondary); margin-bottom: 32px;">Lengkapi informasi motor Anda untuk menarik pembeli</p>
        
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
                <input type="text" id="title" name="title" class="form-control" placeholder="Contoh: Honda Beat 2020 Mulus Terawat" required>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="brand">Merek *</label>
                    <input type="text" id="brand" name="brand" class="form-control" placeholder="Honda, Yamaha, dll" required>
                </div>
                
                <div class="form-group">
                    <label for="model">Model *</label>
                    <input type="text" id="model" name="model" class="form-control" placeholder="Beat, Vario, dll" required>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="year">Tahun *</label>
                    <input type="number" id="year" name="year" class="form-control" placeholder="2020" min="1900" max="2025" required>
                </div>
                
                <div class="form-group">
                    <label for="mileage">Kilometer *</label>
                    <input type="number" id="mileage" name="mileage" class="form-control" placeholder="10000" min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="price">Harga (Rp) *</label>
                    <input type="number" id="price" name="price" class="form-control" placeholder="15000000" min="0" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="category_id">Kategori *</label>
                <select id="category_id" name="category_id" class="form-control" required>
                    <option value="">Pilih Kategori</option>
                    <?php while ($cat = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <h3 style="margin: 32px 0 20px; padding-bottom: 12px; border-bottom: 2px solid var(--border-color);">🔧 Detail Teknis</h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="condition_status">Kondisi</label>
                    <select id="condition_status" name="condition_status" class="form-control">
                        <option value="Excellent">Excellent</option>
                        <option value="Good" selected>Good</option>
                        <option value="Fair">Fair</option>
                        <option value="Poor">Poor</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="transmission">Transmisi</label>
                    <select id="transmission" name="transmission" class="form-control">
                        <option value="Manual">Manual</option>
                        <option value="Automatic" selected>Automatic</option>
                        <option value="Semi-Automatic">Semi-Automatic</option>
                    </select>
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="fuel_type">Bahan Bakar</label>
                    <select id="fuel_type" name="fuel_type" class="form-control">
                        <option value="Gasoline" selected>Gasoline</option>
                        <option value="Electric">Electric</option>
                        <option value="Hybrid">Hybrid</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="color">Warna</label>
                    <input type="text" id="color" name="color" class="form-control" placeholder="Hitam, Merah, dll">
                </div>
            </div>
            
            <div class="form-group">
                <label for="location">Lokasi *</label>
                <input type="text" id="location" name="location" class="form-control" placeholder="Jakarta Selatan, DKI Jakarta" required>
            </div>
            
            <h3 style="margin: 32px 0 20px; padding-bottom: 12px; border-bottom: 2px solid var(--border-color);">📝 Deskripsi & Foto</h3>
            
            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" class="form-control" rows="6" placeholder="Jelaskan kondisi motor, kelengkapan surat, dan informasi penting lainnya..."></textarea>
            </div>
            
            <div class="form-group">
                <label for="images">Upload Foto (Maksimal 5 foto)</label>
                <input type="file" id="images" name="images[]" class="form-control" accept="image/*" multiple>
                <small style="color: var(--text-secondary);">Foto pertama akan menjadi foto utama. Format: JPG, PNG, max 5MB per foto</small>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px; font-size: 16px;">
                📢 Pasang Iklan
            </button>
        </form>
    </div>
</div>

<?php
$conn->close();
require_once 'includes/footer.php';
?>
