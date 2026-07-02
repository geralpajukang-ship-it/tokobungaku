<?php
require_once __DIR__ . '/includes/functions.php';

$detail = cart_detail();
if (empty($detail['items'])) {
    header('Location: cart.php');
    exit;
}


if (!is_logged_in()) {
    header('Location: login.php?next=checkout.php&msg=login_required');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method = $_POST['method'] ?? '';
    if (get_payment_method($method)) {
        header('Location: payment.php?method=' . urlencode($method));
        exit;
    }
}

$page_title = 'Checkout';
$active = 'cart';
$base = '';
$methods = payment_methods();
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section">
    <div class="container">
      <div class="section-title-wrap" style="margin-bottom:20px;">
        <span class="eyebrow">Checkout</span>
        <h2 style="font-size:32px;">Pilih Metode Pembayaran</h2>
        <p>Setiap pembayaran akan diarahkan ke halaman dengan tampilan resmi sesuai penyedia yang Anda pilih.</p>
      </div>

      <div class="cart-layout">
        <div>
          <form method="post" action="checkout.php" id="payment-form">
            <div class="pay-group-title">E-Money</div>
            <div class="pay-grid">
              <?php foreach ($methods as $key => $m): if ($m['group'] !== 'E-Money') continue; ?>
                <label class="pay-option" data-key="<?= $key ?>">
                  <input type="radio" name="method" value="<?= $key ?>" style="display:none;" required>
                  <div class="pay-logo" style="background:<?= $m['primary'] ?>;"><?= $m['logo_text'] ?><?= $m['logo_text2'] ? '<br>' . $m['logo_text2'] : '' ?></div>
                  <span class="pay-name"><?= $m['label'] ?></span>
                </label>
              <?php endforeach; ?>
            </div>

            <div class="pay-group-title">Transfer Bank</div>
            <div class="pay-grid">
              <?php foreach ($methods as $key => $m): if ($m['group'] !== 'Bank') continue; ?>
                <label class="pay-option" data-key="<?= $key ?>">
                  <input type="radio" name="method" value="<?= $key ?>" style="display:none;" required>
                  <div class="pay-logo" style="background:<?= $m['primary'] ?>;"><?= $m['logo_text'] ?></div>
                  <span class="pay-name"><?= $m['label'] ?></span>
                </label>
              <?php endforeach; ?>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top:30px;">Lanjutkan Pembayaran</button>
          </form>
        </div>

        <div class="cart-summary">
          <h3>Ringkasan Pesanan</h3>
          <?php foreach ($detail['items'] as $row): ?>
            <div class="summary-row"><span><?= htmlspecialchars($row['product']['name']) ?> ×<?= $row['qty'] ?></span><span><?= format_rupiah($row['line_total']) ?></span></div>
          <?php endforeach; ?>
          <div class="summary-row total"><span>Total Bayar</span><span><?= format_rupiah($detail['subtotal']) ?></span></div>
        </div>
      </div>
    </div>
  </section>
</main>

<script>
document.querySelectorAll('.pay-option').forEach(function (opt) {
  opt.addEventListener('click', function () {
    document.querySelectorAll('.pay-option').forEach(function (o) { o.classList.remove('selected'); });
    opt.classList.add('selected');
    opt.querySelector('input').checked = true;
  });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>