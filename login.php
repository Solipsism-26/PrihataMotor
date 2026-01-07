<?php
$pageTitle = 'Masuk';
require_once 'includes/header.php';

$error = '';
$success = '';

if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Email dan password harus diisi';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT id, username, email, password, role, full_name FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];
                
                if ($user['role'] === 'admin') {
                    header('Location: admin/dashboard.php');
                } else {
                    header('Location: index.php');
                }
                exit();
            } else {
                $error = 'Email atau password salah';
            }
        } else {
            $error = 'Email atau password salah';
        }
        
        $stmt->close();
        $conn->close();
    }
}
?>

<div class="container" style="padding: 60px 20px;">
    <div class="card" style="max-width: 500px; margin: 0 auto;">
        <h2 class="text-center mb-3">Masuk ke Prihata Motor</h2>
        <p class="text-center mb-3" style="color: var(--text-secondary);">Selamat datang kembali! Silakan masuk ke akun Anda.</p>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                ⚠️ <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success">
                ✓ Pendaftaran berhasil! Silakan masuk dengan akun Anda.
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="email@example.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
        </form>
        
        <div class="text-center mt-3">
            <p>Belum punya akun? <a href="register.php" style="color: var(--primary-color); font-weight: 500;">Daftar sekarang</a></p>
        </div>
        
        
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
