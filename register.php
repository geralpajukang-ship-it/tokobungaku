<?php
require_once __DIR__ . '/includes/functions.php';

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (!$name || !$email || !$password) {
        $error = 'Mohon lengkapi semua kolom.';
    } elseif (strlen($password) < 6) {
        $error = 'Kata sandi minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi kata sandi tidak cocok.';
    } else {
        $result = register_user($name, $email, $password);
        if ($result['ok']) {
            login_user($email, $password);
            header('Location: index.php');
            exit;
        } else {
            $error = $result['msg'];
        }
    }
}

$page_title = 'Daftar Akun';
$active = '';
$base = '';
include __DIR__ . '/includes/header.php';
?>
<main>
  <div class="auth-wrap">
    <div class="auth-card">
      <div class="auth-visual">
        <span class="eyebrow" style="color:var(--yellow);">EverBloom</span>
        <h2>Gabung Bersama EverBloom</h2>
        <p>Buat akun untuk mempercepat checkout, menyimpan riwayat pesanan, dan mendapatkan info promo lebih dulu.</p>
      </div>
      <div class="auth-form-wrap">
        <h1>Daftar Akun Baru</h1>
        <p class="sub">Sudah punya akun? <a href="login.php" style="color:var(--red); font-weight:700;">Masuk di sini</a></p>

        <?php if ($error): ?><div class="form-msg error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="form-msg success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

        <form method="post" action="register.php">
          <div class="field">
            <label>Nama Lengkap</label>
            <input type="text" name="name" placeholder="Nama Anda" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
          </div>
          <div class="field">
            <label>Email</label>
            <input type="email" name="email" placeholder="nama@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
          </div>
          <div class="field">
            <label>Kata Sandi</label>
            <input type="password" name="password" placeholder="Minimal 6 karakter" required>
          </div>
          <div class="field">
            <label>Konfirmasi Kata Sandi</label>
            <input type="password" name="confirm" placeholder="Ulangi kata sandi" required>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Daftar Sekarang</button>
        </form>

        <div class="auth-switch">Sudah punya akun? <a href="login.php">Masuk di sini</a></div>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>