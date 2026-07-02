<?php
require_once __DIR__ . '/includes/functions.php';

$key = $_GET['method'] ?? '';
$m = get_payment_method($key);
if (!$m) {
    header('Location: checkout.php');
    exit;
}

$detail = cart_detail();
if (empty($detail['items'])) {
    header('Location: cart.php');
    exit;
}

$page_title = 'Bayar dengan ' . $m['label'];
$active = 'cart';
$base = '';
$isEmoney = $m['group'] === 'E-Money';
$vaNumber = '8807 ' . substr(str_pad((string)abs(crc32($key)), 12, '0'), 0, 4) . ' ' . substr(str_pad((string)abs(crc32($key . 'x')), 12, '0'), 0, 4);
include __DIR__ . '/includes/header.php';
?>
<main class="merchant-page" style="background: linear-gradient(160deg, <?= $m['dark'] ?>, <?= $m['primary'] ?> 70%);">
  <div class="container">
    <div class="merchant-card">
      <div class="merchant-banner" style="background:<?= $m['primary'] ?>;">
        <div class="pay-logo" style="background:<?= $m['dark'] ?>;"><?= $m['logo_text'] ?><?= $m['logo_text2'] ? '<br>' . $m['logo_text2'] : '' ?></div>
        <div>
          <h2>Bayar dengan <?= $m['label'] ?></h2>
          <p>Transaksi aman & terenkripsi melalui EverBloom</p>
        </div>
      </div>

      <div class="merchant-body">
        <div class="total-box" style="background:<?= $m['light'] ?>; color:<?= $m['dark'] ?>;">
          <div class="lbl">Total yang harus dibayar</div>
          <div class="amt"><?= format_rupiah($detail['subtotal']) ?></div>
        </div>

        <?php foreach ($detail['items'] as $row): ?>
          <div class="merchant-detail-row">
            <span><?= htmlspecialchars($row['product']['name']) ?> ×<?= $row['qty'] ?></span>
            <span><?= format_rupiah($row['line_total']) ?></span>
          </div>
        <?php endforeach; ?>

        <?php if ($isEmoney): ?>
          <div class="qr-box">
            <div class="qr-frame qr-pattern" style="border:6px solid <?= $m['primary'] ?>;"></div>
            <p>Pindai kode QR di atas menggunakan aplikasi <strong><?= $m['label'] ?></strong> Anda untuk menyelesaikan pembayaran.</p>
          </div>
        <?php else: ?>
          <div class="merchant-detail-row" style="margin-top:18px; border-top:2px dashed <?= $m['primary'] ?>33; padding-top:18px;">
            <span>Bank Tujuan</span><span><strong><?= $m['label'] ?></strong></span>
          </div>
          <div class="merchant-detail-row">
            <span>Nomor Virtual Account</span><span style="font-weight:800; letter-spacing:1px;"><?= $vaNumber ?></span>
          </div>
          <div class="merchant-detail-row">
            <span>Atas Nama</span><span>EverBloom Florist</span>
          </div>
          <p style="font-size:12.5px; color:var(--ink-soft); margin-top:14px;">
            Transfer sesuai nominal yang tercantum melalui ATM, Mobile Banking, atau Internet Banking <?= $m['label'] ?>.
          </p>
        <?php endif; ?>

        <form method="post" action="process_payment.php" style="margin-top:24px;">
          <input type="hidden" name="method" value="<?= htmlspecialchars($key) ?>">
          <button type="submit" class="btn btn-block" style="background:<?= $m['primary'] ?>; color:#fff;">
            Saya Sudah Bayar — Konfirmasi
          </button>
          <a href="checkout.php" class="btn btn-secondary btn-block" style="margin-top:10px;">Ganti Metode Pembayaran</a>
        </form>
      </div>
    </div>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>