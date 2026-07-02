<?php
require_once __DIR__ . '/includes/functions.php';

$error = '';
$info = '';
if (isset($_GET['msg']) && $_GET['msg'] === 'login_required') {
    $info = 'Anda harus masuk terlebih dahulu untuk melanjutkan ke pembayaran.';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email && $password) {
        if (login_user($email, $password)) {
            $next = $_GET['next'] ?? 'index.php';
            header('Location: ' . ($next ?: 'index.php'));
            exit;
        } else {
            $error = 'Email atau kata sandi salah. Silakan coba lagi.';
        }
    } else {
        $error = 'Mohon lengkapi email dan kata sandi.';
    }
}

$page_title = 'Masuk';
$active = '';
$base = '';
include __DIR__ . '/includes/header.php';
?>
<main>
  <div class="auth-wrap">
    <div class="auth-card">
      <div class="auth-visual">
        <span class="eyebrow" style="color:var(--yellow);">EverBloom</span>
        <h2>Selamat Datang Kembali</h2>
        <p>Masuk untuk melanjutkan belanja, melacak pesanan, dan menikmati promo khusus member EverBloom.</p>
      </div>
      <div class="auth-form-wrap">
        <h1>Masuk ke Akun</h1>
        <p class="sub">Belum punya akun? <a href="register.php" style="color:var(--red); font-weight:700;">Daftar di sini</a></p>

        <?php if ($error): ?><div class="form-msg error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <form method="post" action="login.php<?= isset($_GET['next']) ? '?next=' . urlencode($_GET['next']) : '' ?>">
          <div class="field">
            <label>Email</label>
            <input type="email" name="email" placeholder="nama@email.com" required>
          </div>
          <div class="field">
            <label>Kata Sandi</label>
            <input type="password" name="password" placeholder="••••••••" required>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>

        <div class="auth-switch">Belum punya akun? <a href="register.php">Daftar sekarang</a></div>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>