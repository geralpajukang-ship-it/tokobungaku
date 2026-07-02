<?php
require_once __DIR__ . '/includes/functions.php';

$id = $_GET['id'] ?? '';
$product = get_product_by_id($id);
if (!$product) {
    header('Location: index.php');
    exit;
}

$page_title = $product['name'];
$active = 'category';
$base = '';
$related = array_values(array_filter(get_products_by_category($product['category']), fn($p) => $p['id'] !== $product['id']));
$related = array_slice($related, 0, 4);

include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section" style="padding-top:46px;">
    <div class="container">
      <div class="product-detail">
        <div class="pd-gallery">
          <span class="stock-tag <?= $product['stock'] > 0 ? 'in' : 'out' ?>">
            <?= $product['stock'] > 0 ? 'Stok Tersedia (' . $product['stock'] . ')' : 'Stok Habis' ?>
          </span>
          <img src="<?= $product['img'] ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        </div>

        <div class="pd-info">
          <div class="breadcrumb">
            <a href="index.php">Beranda</a> /
            <a href="category.php?type=<?= $product['category'] ?>"><?= category_label($product['category']) ?></a> /
            <?= htmlspecialchars($product['name']) ?>
          </div>
          <h1><?= htmlspecialchars($product['name']) ?></h1>
          <div class="pd-rating">&#9733;&#9733;&#9733;&#9733;&#9733; <span style="color:var(--ink-soft); font-size:13px; font-weight:600;">(128 ulasan pelanggan)</span></div>
          <div class="pd-price"><?= format_rupiah($product['price']) ?></div>
          <p class="pd-desc"><?= htmlspecialchars($product['desc']) ?></p>

          <div class="pd-meta">
            <div><strong><?= category_label($product['category']) ?></strong>Kategori</div>
            <div><strong><?= $product['stock'] > 0 ? $product['stock'] . ' buket' : 'Habis' ?></strong>Stok Tersedia</div>
            <div><strong>1–2 Jam</strong>Estimasi Pengiriman</div>
          </div>

          <?php if ($product['stock'] > 0): ?>
            <form method="post" action="cart.php" class="pd-actions">
              <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
              <div class="qty-control">
                <button type="button" class="qty-minus">−</button>
                <input type="number" name="qty" value="1" min="1" max="<?= $product['stock'] ?>">
                <button type="button" class="qty-plus">+</button>
              </div>
              <button type="submit" name="action" value="add" class="btn btn-secondary">+ Tambah Keranjang</button>
              <button type="submit" name="action" value="buy" class="btn btn-primary">Beli Sekarang</button>
            </form>
          <?php else: ?>
            <button class="btn btn-disabled" disabled>Stok Sedang Habis</button>
          <?php endif; ?>

          <div class="pd-trust">
            <div>&#10003; Bunga segar dijamin</div>
            <div>&#10003; Same-day delivery</div>
            <div>&#10003; Pembayaran aman</div>
          </div>
        </div>
      </div>

      <?php if (!empty($related)): ?>
      <div style="margin-top:80px;">
        <div class="section-title-wrap" style="margin-bottom:34px;">
          <span class="eyebrow">Mungkin Anda Suka</span>
          <h2 style="font-size:28px;">Produk Serupa Lainnya</h2>
        </div>
        <div class="product-grid">
          <?php foreach ($related as $p): ?>
            <div class="product-card">
              <div class="product-thumb">
                <a href="product.php?id=<?= $p['id'] ?>"><img src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['name']) ?>"></a>
                <span class="stock-tag <?= $p['stock'] > 0 ? 'in' : 'out' ?>"><?= $p['stock'] > 0 ? 'Stok Ada' : 'Stok Habis' ?></span>
              </div>
              <div class="product-info">
                <h3><a href="product.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a></h3>
                <div class="price-row"><span class="price"><?= format_rupiah($p['price']) ?></span></div>
                <div class="card-actions"><a href="product.php?id=<?= $p['id'] ?>" class="btn btn-secondary btn-sm btn-block">Lihat Detail</a></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>