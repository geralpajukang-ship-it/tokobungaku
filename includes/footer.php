<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h4 class="brand" style="font-size:22px;">EverBloom</h4>
        <p>EverBloom adalah toko bunga online yang menghadirkan rangkaian segar untuk setiap momen berharga Anda — dari ulang tahun, wisuda, pernikahan, hingga acara korporat.</p>
      </div>
      <div>
        <h4>Jenis Bunga</h4>
        <ul>
          <li><a href="<?= $base ?? '' ?>category.php?type=ulang-tahun">Buket Ulang Tahun</a></li>
          <li><a href="<?= $base ?? '' ?>category.php?type=wisuda">Buket Wisuda</a></li>
          <li><a href="<?= $base ?? '' ?>category.php?type=pernikahan">Buket Pernikahan</a></li>
          <li><a href="<?= $base ?? '' ?>category.php?type=papan">Bunga Papan</a></li>
        </ul>
      </div>
      <div>
        <h4>Perusahaan</h4>
        <ul>
          <li><a href="<?= $base ?? '' ?>about.php">Tentang Kami</a></li>
          <li><a href="<?= $base ?? '' ?>cart.php">Keranjang Saya</a></li>
          <li><a href="<?= $base ?? '' ?>login.php">Masuk</a></li>
          <li><a href="<?= $base ?? '' ?>register.php">Daftar Akun</a></li>
        </ul>
      </div>
      <div>
        <h4>Hubungi Kami</h4>
        <p>Jl. Kebon Melati No. 17, Jakarta<br>
        WhatsApp: 0812-3456-7890<br>
        hello@everbloom.id<br>
        Setiap hari, 08.00 – 21.00 WIB</p>
      </div>
    </div>
    <div class="footer-bottom">
      &copy; <?= date('Y') ?> EverBloom Florist. Dibuat dengan penuh cinta untuk pecinta bunga di seluruh Indonesia.
    </div>
  </div>
</footer>
<script src="<?= $base ?? '' ?>assets/js/main.js"></script>
</body>
</html>