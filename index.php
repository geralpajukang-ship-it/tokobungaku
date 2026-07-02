<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Beranda';
$active = 'home';
$base = '';
$allProducts = get_all_products();
$featured = array_slice($allProducts, 0, 8);
include __DIR__ . '/includes/header.php';
?>
<main>

  <section class="hero-slideshow">
    <div class="slide active" style="background-image:url('https://images.pexels.com/photos/5996678/pexels-photo-5996678.jpeg?auto=compress&cs=tinysrgb&w=1600');"></div>
    <div class="slide" style="background-image:url('https://images.pexels.com/photos/306066/pexels-photo-306066.jpeg?auto=compress&cs=tinysrgb&w=1600');"></div>
    <div class="slide" style="background-image:url('https://images.pexels.com/photos/1562262/pexels-photo-1562262.jpeg?auto=compress&cs=tinysrgb&w=1600');"></div>
    <div class="slide" style="background-image:url('https://images.pexels.com/photos/7813205/pexels-photo-7813205.jpeg?auto=compress&cs=tinysrgb&w=1600');"></div>

    <div class="hero-content">
      <span class="eyebrow">Toko Bunga Online Terpercaya</span>
      <h1>Rangkaian Bunga Segar untuk Setiap Momen Bahagia</h1>
      <p>EverBloom menghadirkan buket tangan dan bunga papan yang dirangkai langsung oleh florist berpengalaman, dikirim segar ke seluruh Jabodetabek hari ini.</p>
      <div class="hero-cta">
        <a href="category.php?type=ulang-tahun" class="btn btn-primary">Belanja Sekarang</a>
        
      </div>
    </div>

    <div class="slide-dots">
      <button class="active"></button>
      <button></button>
      <button></button>
      <button></button>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-title-wrap">
        <span class="eyebrow">Jenis Bunga</span>
        <h2>Pilih Buket Sesuai Momen Anda</h2>
        <p>Setiap kategori dirangkai dengan karakter dan suasana yang berbeda — sesuaikan dengan momen spesial yang ingin Anda rayakan.</p>
      </div>
      <div class="category-grid">
        <a href="category.php?type=ulang-tahun" class="category-card">
          <img src="https://images.pexels.com/photos/5996678/pexels-photo-5996678.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Buket Ulang Tahun">
          <div class="cat-overlay"><span>Ceria & Berwarna</span><h3>Ulang Tahun</h3></div>
        </a>
        <a href="category.php?type=wisuda" class="category-card">
          <img src="https://images.pexels.com/photos/1562262/pexels-photo-1562262.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Buket Wisuda">
          <div class="cat-overlay"><span>Elegan & Membanggakan</span><h3>Wisuda</h3></div>
        </a>
        <a href="category.php?type=pernikahan" class="category-card">
          <img src="https://images.pexels.com/photos/306066/pexels-photo-306066.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Buket Pernikahan">
          <div class="cat-overlay"><span>Romantis & Mewah</span><h3>Pernikahan</h3></div>
        </a>
        <a href="category.php?type=papan" class="category-card">
          <img src="https://images.pexels.com/photos/7813205/pexels-photo-7813205.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Bunga Papan">
          <div class="cat-overlay"><span>Megah & Formal</span><h3>Bunga Papan</h3></div>
        </a>
      </div>
    </div>
  </section>

  <section class="section bg-soft">
    <div class="container">
      <div class="section-title-wrap">
        <span class="eyebrow">Produk Pilihan</span>
        <h2>Favorit Pelanggan EverBloom</h2>
        <p>Dirangkai dari bunga potong segar pilihan, dikirim dengan standar kesegaran terbaik.</p>
      </div>
      <div class="product-grid">
        <?php foreach ($featured as $p): ?>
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
              </div>
              <div class="card-actions">
                <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-secondary btn-sm">Lihat Detail</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="values-grid">
        <div class="value-card">
          <div class="icon">&#9752;</div>
          <h4>Bunga Selalu Segar</h4>
          <p style="color:var(--ink-soft); font-size:14px;">Dipotong dan dirangkai pada hari pengiriman, langsung dari kebun mitra kami.</p>
        </div>
        <div class="value-card">
          <div class="icon">&#128667;</div>
          <h4>Pengiriman Cepat</h4>
          <p style="color:var(--ink-soft); font-size:14px;">Same-day delivery untuk area Jabodetabek, dikemas anti layu selama pengiriman.</p>
        </div>
        <div class="value-card">
          <div class="icon">&#128179;</div>
          <h4>Pembayaran Fleksibel</h4>
          <p style="color:var(--ink-soft); font-size:14px;">Mendukung e-money dan transfer bank populer, aman dan cepat diproses.</p>
        </div>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>