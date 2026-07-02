<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}
$method = $_POST['method'] ?? '';
$m = get_payment_method($method);
$detail = cart_detail();

if (!$m || empty($detail['items'])) {
    header('Location: cart.php');
    exit;
}

$itemsSummary = array_map(function ($row) {
    return ['name' => $row['product']['name'], 'qty' => $row['qty'], 'total' => $row['line_total']];
}, $detail['items']);

$orderId = create_order($m['label'], $itemsSummary, $detail['subtotal']);
$total = $detail['subtotal'];
cart_clear();

$page_title = 'Pembayaran Berhasil';
$active = '';
$base = '';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section">
    <div class="container" style="display:flex; justify-content:center;">
      <div class="merchant-card" style="max-width:520px;">
        <div class="merchant-banner" style="background:var(--green-deep); justify-content:center; text-align:center; flex-direction:column;">
          <div style="font-size:50px; color:var(--green);">&#10003;</div>
          <h2>Pembayaran Berhasil!</h2>
          <p>Terima kasih, pesanan Anda sedang kami siapkan.</p>
        </div>
        <div class="merchant-body">
          <div class="total-box" style="background:var(--green-soft); color:var(--green-deep);">
            <div class="lbl">Nomor Pesanan</div>
            <div class="amt" style="font-size:24px;"><?= htmlspecialchars($orderId) ?></div>
          </div>
          <div class="merchant-detail-row"><span>Metode Pembayaran</span><span><strong><?= htmlspecialchars($m['label']) ?></strong></span></div>
          <div class="merchant-detail-row"><span>Total Dibayar</span><span><strong><?= format_rupiah($total) ?></strong></span></div>
          <div class="merchant-detail-row"><span>Status</span><span style="color:var(--green); font-weight:800;">Lunas &check;</span></div>
          <a href="index.php" class="btn btn-primary btn-block" style="margin-top:24px;">Kembali ke Beranda</a>
          <a href="category.php?type=ulang-tahun" class="btn btn-secondary btn-block" style="margin-top:10px;">Belanja Lagi</a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>