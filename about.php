<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Tentang Kami';
$active = 'about';
$base = '';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="section">
    <div class="container">
      <div class="about-hero">
        <div>
          <span class="eyebrow">Tentang EverBloom</span>
          <h1 style="font-size:40px;">Merangkai Kebahagiaan, Setangkai demi Setangkai</h1>
          <p style="color:var(--ink-soft); line-height:1.8; font-size:15.5px; margin-bottom:22px;">
            EverBloom lahir dari kecintaan pada bunga dan keinginan untuk membuat setiap momen penting terasa lebih
            berarti. Sejak awal berdiri, kami bekerja sama langsung dengan petani bunga lokal untuk memastikan setiap
            tangkai yang kami kirim selalu dalam kondisi segar dan terbaik.
          </p>
          <p style="color:var(--ink-soft); line-height:1.8; font-size:15.5px; margin-bottom:30px;">
            Tim florist kami merangkai setiap buket dengan penuh perhatian terhadap detail — mulai dari pemilihan
            warna, tekstur, hingga pembungkus — agar buket yang Anda kirim atau terima benar-benar mewakili perasaan
            Anda.
          </p>
          <a href="category.php?type=ulang-tahun" class="btn btn-primary">Jelajahi Koleksi Kami</a>
        </div>
        <img src="https://images.pexels.com/photos/8116731/pexels-photo-8116731.jpeg?auto=compress&cs=tinysrgb&w=900" alt="Florist EverBloom merangkai bunga">
      </div>
      <div class="values-grid">
        <div class="value-card">
          <div class="icon">&#10024;</div>
          <h4>Kualitas Terjaga</h4>
          <p style="color:var(--ink-soft); font-size:14px;">Setiap bunga dipilih langsung dari petani mitra dan dirangkai pada hari yang sama dengan pengiriman.</p>
        </div>
        
        <div class="value-card">
          <div class="icon">&#9825;</div>
          <h4>Dibuat dengan Hati</h4>
          <p style="color:var(--ink-soft); font-size:14px;">Florist kami merangkai setiap pesanan secara personal, bukan produksi massal.</p>
        </div>
        <div class="value-card">
          <div class="icon">&#128075;</div>
          <h4>Dipercaya Ribuan Pelanggan</h4>
          <p style="color:var(--ink-soft); font-size:14px;">Telah melayani lebih dari 10.000 pengiriman untuk momen ulang tahun, wisuda, hingga pernikahan.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section bg-soft">
    <div class="container">
      <div class="section-title-wrap">
        <span class="eyebrow">Perjalanan Kami</span>
        <h2>Cerita EverBloom dari Tahun ke Tahun</h2>
      </div>
      <div class="timeline" style="max-width:720px; margin:0 auto;">
        <div class="timeline-item">
          <div class="t-year">2018</div>
          <div class="t-dot-col"><div class="t-dot"></div><div class="t-line"></div></div>
          <div><h4>Toko Pertama di Jakarta</h4><p>EverBloom dimulai dari sebuah toko kecil di Kebon Melati dengan tiga orang florist.</p></div>
        </div>
        <div class="timeline-item">
          <div class="t-year">2020</div>
          <div class="t-dot-col"><div class="t-dot"></div><div class="t-line"></div></div>
          <div><h4>Layanan Online Diluncurkan</h4><p>Kami mulai melayani pemesanan online dengan pengiriman same-day ke seluruh Jabodetabek.</p></div>
        </div>
        <div class="timeline-item">
          <div class="t-year">2023</div>
          <div class="t-dot-col"><div class="t-dot"></div><div class="t-line"></div></div>
          <div><h4>Ekspansi Kategori Bunga Papan</h4><p>Menambah lini bunga papan untuk acara pernikahan, grand opening, dan ucapan duka.</p></div>
        </div>
        <div class="timeline-item">
          <div class="t-year">2026</div>
          <div class="t-dot-col"><div class="t-dot"></div></div>
          <div><h4>10.000+ Pengiriman Bahagia</h4><p>EverBloom kini dipercaya pelanggan di seluruh Jabodetabek sebagai mitra perayaan momen spesial.</p></div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
