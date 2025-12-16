<?php
$pageTitle = 'Kelola Kategori';
require_once __DIR__ . '/../includes/header.php';
requireAdmin();

$conn = getDBConnection();

$error = '';
$success = '';

// Handle add category
if (isset($_POST['add_category'])) {
    $name = sanitizeInput($_POST['name']);
    $description = sanitizeInput($_POST['description']);
    
    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $description);
        
        if ($stmt->execute()) {
            $success = 'Kategori berhasil ditambahkan';
        } else {
            $error = 'Gagal menambahkan kategori';
        }
    }
}

// Handle delete category
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM categories WHERE id = $id");
    $success = 'Kategori berhasil dihapus';
}

// Get all categories
$sql = "SELECT c.*, 
        (SELECT COUNT(*) FROM products WHERE category_id = c.id) as product_count
        FROM categories c 
        ORDER BY c.name";
$result = $conn->query($sql);
?>

<div class="container" style="padding: 40px 20px;">
    <h1 class="mb-3">Kelola Kategori</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-danger">⚠️ <?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success">✓ <?php echo $success; ?></div>
    <?php endif; ?>
    
    <div style="display: grid; grid-template-columns: 1fr 400px; gap: 24px;">
        <!-- Categories List -->
        <div class="card">
            <h3 class="mb-3">Daftar Kategori</h3>
            
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border-color); text-align: left;">
                            <th style="padding: 12px;">ID</th>
                            <th style="padding: 12px;">Nama</th>
                            <th style="padding: 12px;">Deskripsi</th>
                            <th style="padding: 12px;">Produk</th>
                            <th style="padding: 12px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($cat = $result->fetch_assoc()): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 12px; font-weight: 600;"><?php echo $cat['id']; ?></td>
                                <td style="padding: 12px; font-weight: 600;"><?php echo htmlspecialchars($cat['name']); ?></td>
                                <td style="padding: 12px; color: var(--text-secondary);">
                                    <?php echo htmlspecialchars($cat['description'] ?? '-'); ?>
                                </td>
                                <td style="padding: 12px;">
                                    <span class="badge" style="background: var(--primary-color); color: white;">
                                        <?php echo $cat['product_count']; ?> produk
                                    </span>
                                </td>
                                <td style="padding: 12px; text-align: center;">
                                    <a href="?delete=<?php echo $cat['id']; ?>" 
                                       class="btn btn-outline" 
                                       style="padding: 6px 12px; font-size: 12px; color: var(--danger); border-color: var(--danger);"
                                       onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                        🗑️ Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Add Category Form -->
        <div class="card">
            <h3 class="mb-3">Tambah Kategori Baru</h3>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Nama Kategori *</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Sport, Matic, dll" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="description" class="form-control" rows="4" placeholder="Deskripsi kategori..."></textarea>
                </div>
                
                <button type="submit" name="add_category" class="btn btn-primary" style="width: 100%;">
                    ➕ Tambah Kategori
                </button>
            </form>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once __DIR__ . '/../includes/footer.php';
?>
