<?php
require_once __DIR__ . '/includes/functions.php';

$validCategories = ['ulang-tahun', 'wisuda', 'pernikahan', 'papan'];
$type = $_GET['type'] ?? 'ulang-tahun';
if (!in_array($type, $validCategories, true)) $type = 'ulang-tahun';

$products = get_products_by_category($type);
$page_title = category_label($type);
$active = 'category';
$base = '';

$heroImages = [
    'ulang-tahun' => 'https://images.pexels.com/photos/5996678/pexels-photo-5996678.jpeg?auto=compress&cs=tinysrgb&w=1600',
    'wisuda'      => 'https://images.pexels.com/photos/1562262/pexels-photo-1562262.jpeg?auto=compress&cs=tinysrgb&w=1600',
    'pernikahan'  => 'https://images.pexels.com/photos/306066/pexels-photo-306066.jpeg?auto=compress&cs=tinysrgb&w=1600',
    'papan'       => 'https://images.pexels.com/photos/7813205/pexels-photo-7813205.jpeg?auto=compress&cs=tinysrgb&w=1600',
];
$heroDesc = [
    'ulang-tahun' => 'Buket ceria penuh warna untuk merayakan hari kelahiran orang tersayang.',
    'wisuda'      => 'Rangkaian elegan untuk merayakan pencapaian dan kebanggaan wisuda.',
    'pernikahan'  => 'Bunga romantis dan mewah untuk hari pernikahan yang sempurna.',
    'papan'       => 'Standing flower megah untuk acara resmi, pembukaan toko, hingga ucapan duka.',
];

include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="hero-slideshow" style="height:300px; min-height:280px;">
    <div class="slide active" style="background-image:url('<?= $heroImages[$type] ?>');"></div>
    <div class="hero-content" style="max-width:720px;">
      <span class="eyebrow"><?= $heroDesc[$type] ?></span>
      <h1 style="font-size:38px;"><?= category_label($type) ?></h1>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="pay-grid" style="grid-template-columns:repeat(4,1fr); margin-bottom:46px;">
        <?php foreach ($validCategories as $c): ?>
          <a href="category.php?type=<?= $c ?>" class="btn <?= $c === $type ? 'btn-primary' : 'btn-secondary' ?> btn-block">
            <?= category_label($c) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if (empty($products)): ?>
        <div class="empty-state">
          <div class="em-icon"><svg xmlns="http://www.w3.org/2000/svg" width="52" height="52" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M8.5 7C8.5 7 6 6 5 3c3 0 5.5 2 5.5 4s-2.5 4-5.5 4c1-3 3.5-4 3.5-4zm7 0C15.5 7 18 6 19 3c-3 0-5.5 2-5.5 4s2.5 4 5.5 4c-1-3-3.5-4-3.5-4z"/></svg></div>
          <h3>Belum ada produk di kategori ini</h3>
        </div>
      <?php else: ?>
        <div class="product-grid">
          <?php foreach ($products as $p): ?>
            <div class="product-card">
              <div class="product-thumb">
                <a href="product.php?id=<?= $p['id'] ?>"><img src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['name']) ?>"></a>
                <span class="stock-tag <?= $p['stock'] > 0 ? 'in' : 'out' ?>"><?= $p['stock'] > 0 ? 'Stok Ada' : 'Stok Habis' ?></span>
              </div>
              <div class="product-info">
                <h3><a href="product.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a></h3>
                <p class="desc-mini"><?= htmlspecialchars($p['desc']) ?></p>
                <div class="price-row">
                  <span class="price"><?= format_rupiah($p['price']) ?></span>
                  <span style="font-size:12px; color:var(--ink-soft);">Stok: <?= $p['stock'] ?></span>
                </div>
                <div class="card-actions">
                  <?php if ($p['stock'] > 0): ?>
                    <form method="post" action="cart.php" style="flex:1; display:flex;">
                      <input type="hidden" name="action" value="add">
                      <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                      <input type="hidden" name="qty" value="1">
                      <button type="submit" class="btn btn-yellow btn-sm btn-block">+ Keranjang</button>
                    </form>
                  <?php else: ?>
                    <button class="btn btn-disabled btn-sm btn-block" disabled>Stok Habis</button>
                  <?php endif; ?>
                  <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-secondary btn-sm">Detail</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>