<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = $_POST['product_id'] ?? '';
    $qty = max(1, (int)($_POST['qty'] ?? 1));

    if ($action === 'add' && $productId) {
        cart_add($productId, $qty);
        header('Location: cart.php?added=1');
        exit;
    }
    if ($action === 'buy' && $productId) {
        cart_add($productId, $qty);
        if (!is_logged_in()) {
            header('Location: login.php?next=checkout.php&msg=login_required');
            exit;
        }
        header('Location: checkout.php');
        exit;
    }
    if ($action === 'update') {
        foreach ($_POST['qty_map'] ?? [] as $pid => $q) {
            cart_update($pid, max(0, (int)$q));
        }
        header('Location: cart.php');
        exit;
    }
    if ($action === 'remove' && $productId) {
        cart_remove($productId);
        header('Location: cart.php');
        exit;
    }
}

$page_title = 'Keranjang Belanja';
$active = 'cart';
$base = '';
$detail = cart_detail();
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section">
    <div class="container">
      <div class="section-title-wrap" style="margin-bottom:36px;">
        <span class="eyebrow">Keranjang Anda</span>
        <h2 style="font-size:32px;">Periksa Pesanan Sebelum Checkout</h2>
      </div>

      <?php if (empty($detail['items'])): ?>
        <div class="empty-state">
          <div class="em-icon"><svg xmlns="http://www.w3.org/2000/svg" width="52" height="52" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-10H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg></div>
          <h3>Keranjang Anda masih kosong</h3>
          <p>Yuk, mulai pilih buket favoritmu di EverBloom.</p>
          <a href="category.php?type=ulang-tahun" class="btn btn-primary" style="margin-top:18px;">Mulai Belanja</a>
        </div>
      <?php else: ?>
        <form method="post" action="cart.php">
          <input type="hidden" name="action" value="update">
          <div class="cart-layout">
            <div>
              <?php foreach ($detail['items'] as $row): $p = $row['product']; ?>
                <div class="cart-item">
                  <img src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                  <div>
                    <h4><?= htmlspecialchars($p['name']) ?></h4>
                    <div class="unit-price"><?= format_rupiah($p['price']) ?> / buket</div>
                  </div>
                  <div class="qty-control">
                    <input type="number" name="qty_map[<?= $p['id'] ?>]" value="<?= $row['qty'] ?>" min="0" max="<?= $p['stock'] ?>" style="width:60px;">
                  </div>
                  <div style="text-align:right;">
                    <div class="line-price"><?= format_rupiah($row['line_total']) ?></div>
                    <button form="remove-<?= $p['id'] ?>" type="submit" class="cart-remove">Hapus</button>
                  </div>
                </div>
                <form id="remove-<?= $p['id'] ?>" method="post" action="cart.php" style="display:none;">
                  <input type="hidden" name="action" value="remove">
                  <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                </form>
              <?php endforeach; ?>
              <button type="submit" class="btn btn-secondary">Perbarui Jumlah</button>
            </div>

            <div class="cart-summary">
              <h3>Ringkasan Belanja</h3>
              <div class="summary-row"><span>Subtotal</span><span><?= format_rupiah($detail['subtotal']) ?></span></div>
              <div class="summary-row"><span>Ongkos Kirim</span><span>Gratis</span></div>
              <div class="summary-row total"><span>Total</span><span><?= format_rupiah($detail['subtotal']) ?></span></div>
              <?php if (is_logged_in()): ?>
              <a href="checkout.php" class="btn btn-primary btn-block" style="margin-top:14px;">Lanjut ke Pembayaran</a>
              <?php else: ?>
              <a href="login.php?next=checkout.php&msg=login_required" class="btn btn-primary btn-block" style="margin-top:14px;">Masuk untuk Checkout</a>
              <?php endif; ?>
            </div>
          </div>
        </form>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php if (isset($_GET['added'])): ?>
<script>document.addEventListener('DOMContentLoaded', function(){ showToast('Produk ditambahkan ke keranjang'); });</script>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>