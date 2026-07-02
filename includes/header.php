<?php
require_once __DIR__ . '/functions.php';
$active = $active ?? '';
$user = current_user();
$cartCount = cart_count();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? htmlspecialchars($page_title) . ' — EverBloom' : 'EverBloom — Toko Bunga' ?></title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 32 32%22><circle cx=%2216%22 cy=%2216%22 r=%2214%22 fill=%22%232D6A4F%22/><circle cx=%2216%22 cy=%2216%22 r=%226%22 fill=%22%23FFC93C%22/></svg>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Quicksand:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?? '' ?>assets/css/style.css">
</head>
<body>
<div id="page-transition">
  <div class="petal" style="left:30%; top:30%;"></div>
  <div class="petal" style="left:60%; top:25%; background:var(--yellow);"></div>
  <div class="petal" style="left:45%; top:60%; background:var(--green);"></div>
  <div class="petal" style="left:65%; top:65%;"></div>
  <div class="petal" style="left:35%; top:70%; background:var(--yellow);"></div>
  <div class="bloom-mark">EverBloom</div>
</div>
<nav class="navbar">
  <div class="container">
    <a href="<?= $base ?? '' ?>index.php" class="brand"><span class="brand-dot"></span> EverBloom</a>

    <button class="nav-toggle" aria-label="Menu"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg></button>

    <ul class="nav-links">
      <li><a href="<?= $base ?? '' ?>index.php" class="<?= $active === 'home' ? 'active' : '' ?>">Beranda</a></li>
      <li><a href="<?= $base ?? '' ?>about.php" class="<?= $active === 'about' ? 'active' : '' ?>">Tentang Kami</a></li>
      <li class="nav-dropdown">
        <a href="<?= $base ?? '' ?>category.php?type=ulang-tahun" class="<?= $active === 'category' ? 'active' : '' ?>">Jenis Bunga</a>
        <div class="nav-dropdown-panel">
          <a href="<?= $base ?? '' ?>category.php?type=ulang-tahun">Buket Ulang Tahun</a>
          <a href="<?= $base ?? '' ?>category.php?type=wisuda">Buket Wisuda</a>
          <a href="<?= $base ?? '' ?>category.php?type=pernikahan">Buket Pernikahan</a>
          <a href="<?= $base ?? '' ?>category.php?type=papan">Bunga Papan</a>
        </div>
      </li>
      <li><a href="<?= $base ?? '' ?>cart.php" class="<?= $active === 'cart' ? 'active' : '' ?>">Keranjang</a></li>
    </ul>

    <div class="nav-actions">
      <a href="<?= $base ?? '' ?>cart.php" class="nav-icon-btn" title="Keranjang">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-10H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        <?php if ($cartCount > 0): ?><span class="cart-badge"><?= $cartCount ?></span><?php endif; ?>
      </a>
      <?php if ($user): ?>
        <span class="nav-user">Hai, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?></span>
        <a href="<?= $base ?? '' ?>logout.php" class="btn btn-secondary btn-sm">Keluar</a>
      <?php else: ?>
        <a href="<?= $base ?? '' ?>login.php" class="btn btn-secondary btn-sm">Masuk</a>
        <a href="<?= $base ?? '' ?>register.php" class="btn btn-primary btn-sm">Daftar</a>
      <?php endif; ?>
    </div>
  </div>
</nav>