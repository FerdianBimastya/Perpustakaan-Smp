<?php
// digital.php - Halaman Digital Library SMPN 3 Raja Desa
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?php if(empty($this->session->userdata('level'))): ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Digital Library – Perpustakaan SMPN 3 Raja Desa</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url('assets_style/assets/bower_components/font-awesome/css/font-awesome.min.css'); ?>">
<?php endif; ?>
  <style>
    :root {
      --primary: #2563eb;
      --primary-dark: #1d4ed8;
      --secondary: #f59e0b;
      --accent-green: #10b981;
      --accent-purple: #8b5cf6;
      --accent-pink: #ec4899;
      --accent-orange: #f97316;
      --dark: #1e293b;
      --gray: #64748b;
      --light-bg: #f8fafc;
      --white: #ffffff;
      --shadow: 0 4px 24px rgba(37,99,235,0.10);
      --radius: 18px;
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body { font-family: 'Poppins', sans-serif; color: var(--dark); background: var(--white); font-size: 1rem; }

    /* ===== NAVBAR ===== */
    .navbar {
      background: var(--white);
      box-shadow: 0 2px 16px rgba(0,0,0,0.07);
      position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
      padding: 0.65rem 0;
    }
    .navbar .container {
      display: flex; align-items: center;
      max-width: 1200px; margin: 0 auto; padding: 0 1.5rem;
      gap: 0;
    }
    .navbar-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; flex-shrink: 0; margin-right: auto; }
    .navbar-brand img { height: 46px; border-radius: 8px; }
    .navbar-brand-text { line-height: 1.25; }
    .navbar-brand-text .name { font-weight: 800; color: var(--primary); font-size: 1.05rem; font-family: 'Nunito', sans-serif; }
    .navbar-brand-text .sub { font-size: 0.78rem; color: var(--gray); }
    .nav-links { display: flex; align-items: center; gap: 0.1rem; list-style: none; margin-left: auto; }
    .nav-links a { padding: 0.4rem 0.9rem; color: var(--dark); font-size: 0.92rem; font-weight: 600; text-decoration: none; border-radius: 8px; transition: all 0.2s; white-space: nowrap; }
    .nav-links a:hover, .nav-links a.active { color: var(--primary); background: #eff6ff; }
    .nav-links .btn-login { background: var(--primary); color: #fff !important; border-radius: 10px; padding: 0.48rem 1.3rem; margin-left: 0.6rem; font-size: 0.92rem; }
    .nav-links .btn-login:hover { background: var(--primary-dark); }
    .nav-toggle { display: none; background: none; border: none; cursor: pointer; padding: 0.3rem; margin-left: 1rem; }
    .nav-toggle span { display: block; width: 24px; height: 2.5px; background: var(--dark); margin: 5px 0; border-radius: 2px; transition: 0.3s; }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }

    /* ===== HERO DIGITAL ===== */
    .hero-digital {
      background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #2563eb 100%);
      padding: 120px 0 60px;
      position: relative; overflow: hidden;
    }
    .hero-digital::before {
      content: '';
      position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .hero-digital-inner { position: relative; z-index: 1; text-align: center; color: #fff; }
    .hero-digital-badge {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);
      border-radius: 50px; padding: 0.4rem 1.2rem; font-size: 0.9rem; font-weight: 600;
      margin-bottom: 1.5rem; backdrop-filter: blur(10px);
      animation: fadeDown 0.6s ease;
    }
    .hero-digital-badge .dot { width: 8px; height: 8px; background: #4ade80; border-radius: 50%; animation: pulse 2s infinite; }
    @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.6;transform:scale(1.3)} }
    .hero-digital h1 { font-family: 'Nunito', sans-serif; font-size: 3rem; font-weight: 900; line-height: 1.2; margin-bottom: 0.8rem; }
    .hero-digital p { font-size: 1.9rem; font-weight: 700; color: rgba(255,255,255,0.85); margin-bottom: 0.5rem; }
    @keyframes fadeDown { from{opacity:0;transform:translateY(-20px)} to{opacity:1;transform:translateY(0)} }

    /* ===== SEARCH BAR ===== */
    .search-wrapper { max-width: 640px; margin: 0 auto 1.5rem; animation: fadeDown 0.7s ease 0.3s both; }
    .search-bar {
      display: flex; background: var(--white); border-radius: 14px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.2); overflow: hidden;
    }
    .search-bar input {
      flex: 1; border: none; outline: none; padding: 1rem 1.2rem;
      font-size: 1rem; font-family: 'Poppins', sans-serif; color: var(--dark);
    }
    .search-bar button {
      background: var(--primary); color: #fff; border: none; padding: 0 1.5rem;
      font-size: 1rem; cursor: pointer; transition: background 0.2s;
      font-family: 'Poppins', sans-serif; font-weight: 600;
    }
    .search-bar button:hover { background: var(--primary-dark); }
    .filter-tags { display: flex; flex-wrap: wrap; justify-content: center; gap: 0.5rem; animation: fadeDown 0.7s ease 0.4s both; }
    .filter-tag {
      background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);
      color: #fff; border-radius: 50px; padding: 0.3rem 1rem; font-size: 0.85rem;
      font-weight: 600; cursor: pointer; transition: all 0.2s; text-decoration: none;
    }
    .filter-tag:hover, .filter-tag.active { background: var(--white); color: var(--primary); }

    /* ===== STATS BAR ===== */
    .stats-bar { background: var(--white); border-bottom: 1px solid #e2e8f0; padding: 1.5rem 0; }
    .stats-inner { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; }
    .stat-item { text-align: center; padding: 0.5rem 1rem; border-right: 1px solid #e2e8f0; }
    .stat-item:last-child { border: none; }
    .stat-icon { font-size: 1.8rem; display: block; margin-bottom: 0.2rem; }
    .stat-num { font-family: 'Nunito', sans-serif; font-size: 1.9rem; font-weight: 900; color: var(--primary); line-height: 1; }
    .stat-label { font-size: 0.88rem; color: var(--gray); font-weight: 600; }

    /* ===== MAIN LAYOUT ===== */
    .main-layout { display: grid; grid-template-columns: 260px 1fr; gap: 2rem; padding: 2.5rem 0 3rem; align-items: start; }

    /* ===== SIDEBAR ===== */
    .sidebar { position: sticky; top: 90px; }
    .sidebar-box { background: var(--white); border-radius: var(--radius); padding: 1.4rem; box-shadow: var(--shadow); margin-bottom: 1.2rem; }
    .sidebar-title { font-family: 'Nunito', sans-serif; font-size: 1.2rem; font-weight: 800; margin-bottom: 1rem; display: flex; align-items: center; gap: 8px; }
    .sidebar-title i { color: var(--primary); }
    .filter-list { list-style: none; }
    .filter-list li { margin-bottom: 0.4rem; }
    .filter-list a {
      display: flex; align-items: center; justify-content: space-between;
      text-decoration: none; color: var(--gray); font-size: 0.92rem; font-weight: 500;
      padding: 0.5rem 0.7rem; border-radius: 10px; transition: all 0.2s;
    }
    .filter-list a:hover, .filter-list a.active { background: #eff6ff; color: var(--primary); font-weight: 600; }
    .filter-list .count { background: #e2e8f0; color: var(--gray); font-size: 0.75rem; font-weight: 700; padding: 0.15rem 0.5rem; border-radius: 20px; }
    .filter-list a.active .count { background: var(--primary); color: #fff; }
    .type-chips { display: flex; flex-direction: column; gap: 0.5rem; }
    .type-chip {
      display: flex; align-items: center; gap: 8px;
      padding: 0.5rem 0.7rem; border-radius: 10px; cursor: pointer;
      font-size: 0.9rem; font-weight: 500; color: var(--gray); transition: all 0.2s;
      border: 1.5px solid #e2e8f0; background: var(--white);
    }
    .type-chip:hover, .type-chip.active { border-color: var(--primary); color: var(--primary); background: #eff6ff; }
    .type-chip .chip-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

    /* ===== CONTENT AREA ===== */
    .content-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem; }
    .content-title { font-family: 'Nunito', sans-serif; font-size: 2.4rem; font-weight: 800; color: var(--dark); margin-bottom: 1rem; line-height: 1.3; }
    .content-title span { color: var(--gray); font-size: 0.95rem; font-weight: 600; margin-left: 0.5rem; }
    .view-toggle { display: flex; gap: 0.4rem; }
    .view-btn { width: 38px; height: 38px; border-radius: 10px; border: 1.5px solid #e2e8f0; background: var(--white); cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--gray); transition: all 0.2s; font-size: 0.95rem; }
    .view-btn.active, .view-btn:hover { border-color: var(--primary); color: var(--primary); background: #eff6ff; }

    /* ===== BOOK GRID ===== */
    .books-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1.2rem; }
    .book-card {
      background: var(--white); border-radius: var(--radius); overflow: hidden;
      box-shadow: 0 2px 12px rgba(0,0,0,0.07); transition: all 0.3s; cursor: pointer;
      border: 1.5px solid #f1f5f9; position: relative;
    }
    .book-card:hover { transform: translateY(-6px); box-shadow: 0 12px 32px rgba(0,0,0,0.12); border-color: transparent; }
    .book-cover {
      height: 160px; display: flex; align-items: center; justify-content: center;
      font-size: 3.5rem; position: relative; overflow: hidden;
    }
    .book-type-badge {
      position: absolute; top: 10px; right: 10px;
      background: rgba(0,0,0,0.5); color: #fff; font-size: 0.7rem; font-weight: 700;
      padding: 0.2rem 0.5rem; border-radius: 6px; letter-spacing: 0.5px; backdrop-filter: blur(8px);
    }
    .book-body { padding: 1rem; }
    .book-category { font-size: 0.75rem; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; margin-bottom: 0.4rem; }
    .book-title { font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 1.2rem; color: var(--dark); margin-bottom: 0.5rem; line-height: 1.3; }
    .book-meta { display: flex; align-items: center; gap: 0.8rem; font-size: 0.78rem; color: var(--gray); margin-bottom: 0.8rem; }
    .book-meta i { font-size: 0.75rem; }
    .book-actions { display: flex; gap: 0.5rem; }
    .btn-read {
      flex: 1; background: var(--primary); color: #fff; border: none; border-radius: 10px;
      padding: 0.5rem; font-size: 0.85rem; font-weight: 600; cursor: pointer;
      transition: all 0.2s; font-family: 'Poppins', sans-serif; text-align: center; text-decoration: none;
      display: flex; align-items: center; justify-content: center; gap: 5px;
    }
    .btn-read:hover { background: var(--primary-dark); color: #fff; }
    .btn-save {
      width: 36px; height: 36px; border-radius: 10px; border: 1.5px solid #e2e8f0;
      background: var(--white); cursor: pointer; display: flex; align-items: center;
      justify-content: center; color: var(--gray); transition: all 0.2s; font-size: 0.95rem;
    }
    .btn-save:hover { border-color: #ec4899; color: #ec4899; background: #fdf2f8; }

    /* ===== LIST VIEW ===== */
    .books-list { display: flex; flex-direction: column; gap: 1rem; }
    .book-list-item {
      background: var(--white); border-radius: 14px; padding: 1rem 1.2rem;
      display: flex; align-items: center; gap: 1rem; box-shadow: 0 2px 12px rgba(0,0,0,0.06);
      border: 1.5px solid #f1f5f9; transition: all 0.25s; cursor: pointer;
    }
    .book-list-item:hover { transform: translateX(4px); box-shadow: 0 6px 20px rgba(0,0,0,0.1); border-color: #dbeafe; }
    .book-list-cover { width: 54px; height: 54px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 2rem; flex-shrink: 0; overflow: hidden; }
    .book-list-info { flex: 1; min-width: 0; }
    .book-list-title { font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 1.05rem; margin-bottom: 0.2rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .book-list-sub { font-size: 0.83rem; color: var(--gray); display: flex; align-items: center; gap: 0.8rem; flex-wrap: wrap; }
    .book-list-type { font-size: 0.75rem; font-weight: 700; padding: 0.15rem 0.55rem; border-radius: 6px; color: #fff; }
    .book-list-actions { display: flex; gap: 0.5rem; flex-shrink: 0; }

    /* ===== PAGINATION ===== */
    .pagination { display: flex; justify-content: center; align-items: center; gap: 0.4rem; margin-top: 2rem; }
    .page-btn {
      width: 38px; height: 38px; border-radius: 10px; border: 1.5px solid #e2e8f0;
      background: var(--white); cursor: pointer; display: flex; align-items: center;
      justify-content: center; font-size: 0.9rem; font-weight: 600; color: var(--gray);
      transition: all 0.2s; font-family: 'Poppins', sans-serif;
    }
    .page-btn:hover { border-color: var(--primary); color: var(--primary); }
    .page-btn.active { background: var(--primary); border-color: var(--primary); color: #fff; }

    /* ===== FEATURED SECTION ===== */
    .featured-section { margin-bottom: 2rem; }
    .featured-banner {
      background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
      border-radius: var(--radius); padding: 2rem; color: #fff;
      display: flex; align-items: center; gap: 2rem; position: relative; overflow: hidden;
    }
    .featured-banner::after {
      content: '📚'; position: absolute; right: 2rem; top: 50%; transform: translateY(-50%);
      font-size: 5rem; opacity: 0.15;
    }
    .featured-banner h3 { font-family: 'Nunito', sans-serif; font-size: 1.35rem; font-weight: 800; margin-bottom: 0.3rem; }
    .featured-banner p { font-size: 0.95rem; color: rgba(255,255,255,0.8); margin-bottom: 1rem; }
    .featured-banner .btn-white { background: #fff; color: var(--primary); border: none; border-radius: 10px; padding: 0.6rem 1.4rem; font-weight: 700; cursor: pointer; font-family: 'Poppins', sans-serif; font-size: 0.9rem; text-decoration: none; display: inline-block; }

    /* ===== EMPTY STATE ===== */
    .empty-state { text-align: center; padding: 4rem 2rem; color: var(--gray); }
    .empty-state .empty-icon { font-size: 4rem; margin-bottom: 1rem; display: block; }
    .empty-state h3 { font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 1.3rem; color: var(--dark); margin-bottom: 0.5rem; }

    /* ===== FOOTER ===== */
    .footer-simple {
      background: var(--dark); color: rgba(255,255,255,0.6); padding: 2rem 0;
      text-align: center; font-size: 0.88rem; margin-top: 3rem;
    }
    .footer-simple a { color: rgba(255,255,255,0.4); text-decoration: none; margin: 0 0.8rem; }
    .footer-simple a:hover { color: #fff; }

    /* ===== MODAL ===== */
    .modal-overlay {
      display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.7);
      z-index: 2000; align-items: center; justify-content: center;
      padding: 1rem; backdrop-filter: blur(4px);
    }
    .modal-overlay.open { display: flex; }
    .modal-box {
      background: var(--white); border-radius: 20px; padding: 2rem;
      max-width: 480px; width: 100%; position: relative;
      animation: slideUp 0.3s ease;
    }
    @keyframes slideUp { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }
    .modal-close { position: absolute; top: 1rem; right: 1rem; background: #f1f5f9; border: none; width: 36px; height: 36px; border-radius: 50%; cursor: pointer; font-size: 1rem; color: var(--gray); display: flex; align-items: center; justify-content: center; }
    .modal-cover { width: 80px; height: 80px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 3rem; margin: 0 auto 1.2rem; }
    .modal-title { font-family: 'Nunito', sans-serif; font-weight: 900; font-size: 1.3rem; text-align: center; margin-bottom: 0.4rem; }
    .modal-meta { display: flex; justify-content: center; gap: 1rem; font-size: 0.85rem; color: var(--gray); margin-bottom: 1.2rem; flex-wrap: wrap; }
    .modal-desc { font-size: 0.95rem; color: var(--gray); line-height: 1.7; margin-bottom: 1.5rem; }
    .modal-actions { display: flex; gap: 0.8rem; }
    .btn-modal-primary { flex: 1; background: var(--primary); color: #fff; border: none; border-radius: 12px; padding: 0.8rem; font-weight: 700; cursor: pointer; font-family: 'Poppins', sans-serif; font-size: 1rem; transition: background 0.2s; }
    .btn-modal-primary:hover { background: var(--primary-dark); }
    .btn-modal-sec { flex: 1; background: #f1f5f9; color: var(--dark); border: none; border-radius: 12px; padding: 0.8rem; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif; font-size: 0.95rem; }

    /* ===== RESPONSIVE ===== */
@media(max-width:992px) {
      .hero-digital h1 { font-size: 2.2rem; }
      .about-grid,.kontak-grid,.footer-grid { grid-template-columns: 1fr; }
      .services-grid { grid-template-columns: repeat(2, 1fr); }
      .petugas-grid { grid-template-columns: repeat(2, 1fr); }
      .stats-row { grid-template-columns: repeat(2, 1fr); }
      .main-layout { grid-template-columns: 1fr; }
      .sidebar { position: static; }
      .stats-inner { grid-template-columns: repeat(2,1fr); }
      .stat-item:nth-child(2) { border-right: none; }
      .books-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); }
    }
    @media(max-width:768px) {
      .hero-digital h1 { font-size: 2rem; }
      .nav-links { display: none; flex-direction: column; position: absolute; top: 100%; left: 0; right: 0; background: #fff; padding: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-top: 1px solid #e2e8f0; }
      .nav-links.open { display: flex; }
      .nav-toggle { display: block; }
      .featured-banner { flex-direction: column; }
    }
  </style>
<?php if(empty($this->session->userdata('level'))): ?>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar">
  <div class="container">
    <a class="navbar-brand" href="<?php echo (isset($_SERVER['HTTP_PORT']) && $_SERVER['HTTP_PORT'] == '8080') ? 'http://localhost:8080/perpus_' : base_url(); ?>">
      <img src="<?php echo base_url('assets_style/image/logosmp.png'); ?>" alt="Logo" onerror="this.style.display='none'">
      <div class="navbar-brand-text">
        <div class="name">Perpustakaan SMP</div>
        <div class="sub">SMPN 3 Raja Desa</div>
      </div>
    </a>
    <button class="nav-toggle" onclick="document.getElementById('navLinks').classList.toggle('open')" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
    <ul class="nav-links" id="navLinks">
      <li><a href="<?php echo base_url('#beranda'); ?>">Beranda</a></li>
      <li><a href="<?php echo base_url('#tentang'); ?>">Tentang</a></li>
      <li><a href="<?php echo base_url('#layanan'); ?>">Layanan</a></li>
      <li><a href="<?php echo base_url('#struktur'); ?>">Struktural</a></li>
      <li><a href="<?php echo base_url('#petugas'); ?>">Pustakawan</a></li>
      <li><a href="<?php echo base_url('digital'); ?>" class="active">Digital</a></li>
      <li><a href="<?php echo base_url('login'); ?>">Area Anggota</a></li>
      <li><a href="<?php echo base_url('login'); ?>" class="btn-login">Masuk</a></li>
    </ul>
  </div>
</nav>
<?php else: ?>
<div class="digital-view-container">
<style>
  .digital-view-container { margin-top: -20px; }
  html { font-size: 16px !important; }
</style>
<?php endif; ?>

<!-- ===== HERO ===== -->
<section class="hero-digital">
  <div class="container">
    <div class="hero-digital-inner">
      <div class="hero-digital-badge">
        <span class="dot"></span>
        Digital Library Aktif
      </div>
      <h1>Koleksi Digital<br>Perpustakaan SMPN 3 Raja Desa</h1>
      <p>Akses ribuan e-book, jurnal ilmiah, dan referensi digital kapan saja dan di mana saja secara gratis.</p>
      <div class="search-wrapper">
        <div class="search-bar">
          <input type="text" id="searchInput" placeholder="Cari judul buku, pengarang, atau kategori..." oninput="filterBooks()">
          <button onclick="filterBooks()"><i class="fa fa-search"></i> Cari</button>
        </div>
      </div>
      <div class="filter-tags">
        <a href="#" class="filter-tag active" onclick="setCategory('Semua',this)"><i class="fa fa-book"></i> Semua</a>
        <?php foreach($kategori_list as $k): ?>
        <a href="#" class="filter-tag" onclick="setCategory('<?php echo $k['nama_kategori']; ?>',this)"><i class="fa fa-folder-open-o"></i> <?php echo $k['nama_kategori']; ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ===== STATS ===== -->
<div class="stats-bar">
  <div class="container">
    <div class="stats-inner">
      <?php 
      $icons = [
        'Koleksi Digital' => 'fa-book',
        'Anggota Aktif' => 'fa-users',
        'Peminjaman' => 'fa-handshake-o',
        'Pengunjung' => 'fa-eye'
      ];
      foreach($stats as $s): 
        $iconClass = isset($icons[$s['label']]) ? $icons[$s['label']] : 'fa-bar-chart';
      ?>
      <div class="stat-item">
        <span class="stat-icon"><i class="fa <?php echo $iconClass; ?>"></i></span>
        <span class="stat-num"><?php echo $s['count']; ?></span>
        <span class="stat-label"><?php echo $s['label']; ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- ===== MAIN ===== -->
<div class="container">
  <div class="main-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
      <div class="sidebar-box">
        <div class="sidebar-title"><i class="fa fa-th-large"></i> Kategori</div>
        <ul class="filter-list" id="categoryList">
          <li><a href="#" class="active" onclick="setCategory('Semua',this)">📚 Semua Koleksi <span class="count"><?php echo $total_buku; ?></span></a></li>
          <?php foreach($kategori_list as $k): ?>
          <li><a href="#" onclick="setCategory('<?php echo $k['nama_kategori']; ?>',this)">📂 <?php echo $k['nama_kategori']; ?> <span class="count"><?php echo $k['total']; ?></span></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="sidebar-box">
        <div class="sidebar-title"><i class="fa fa-filter"></i> Tipe Koleksi</div>
        <div class="type-chips">
          <div class="type-chip active" onclick="setType('Semua',this)"><span class="chip-dot" style="background:#64748b"></span> Semua Tipe</div>
          <div class="type-chip" onclick="setType('E-Book',this)"><span class="chip-dot" style="background:#2563eb"></span> E-Book</div>
          <div class="type-chip" onclick="setType('Jurnal',this)"><span class="chip-dot" style="background:#10b981"></span> Jurnal</div>
          <div class="type-chip" onclick="setType('Referensi',this)"><span class="chip-dot" style="background:#f59e0b"></span> Referensi</div>
          <div class="type-chip" onclick="setType('Repository',this)"><span class="chip-dot" style="background:#8b5cf6"></span> Repository</div>
        </div>
      </div>
      <div class="sidebar-box">
        <div class="sidebar-title"><i class="fa fa-fire" style="color:#f97316"></i> Terpopuler</div>
        <?php foreach(array_slice($collections, 0, 3) as $b): ?>
        <div style="display:flex;align-items:center;gap:0.8rem;margin-bottom:0.8rem;cursor:pointer;" onclick="openModal(<?php echo $b['id']; ?>)">
          <div style="width:44px;height:44px;border-radius:10px;background:<?php echo $b['color']; ?>22;display:flex;align-items:center;justify-content:center;font-size:1.5rem;flex-shrink:0;overflow:hidden;"><?php echo $b['cover']; ?></div>
          <div>
            <div style="font-size:0.88rem;font-weight:700;color:var(--dark);line-height:1.3"><?php echo $b['title']; ?></div>
            <div style="font-size:0.75rem;color:var(--gray)"><?php echo $b['type']; ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </aside>

    <!-- CONTENT -->
    <div>
      <!-- Featured Banner -->
      <div class="featured-section">
        <div class="featured-banner">
          <div>
            <h3>🎉 Koleksi Baru Tersedia!</h3>
            <p>Kami baru saja menambahkan 24 koleksi digital terbaru. Temukan buku, jurnal, dan referensi terbaru untuk mendukung belajarmu.</p>
            <a href="#" class="btn-white">Lihat Koleksi Baru →</a>
          </div>
        </div>
      </div>

      <!-- Anggota Teraktif -->
      <?php if(!empty($anggota_teraktif)): ?>
      <div class="active-members-section" style="margin-bottom: 2.5rem;">
        <h3 style="font-family:'Nunito',sans-serif; color:#3e7e8b; font-weight:700; margin-bottom:1.2rem; font-size:1.4rem;">
          <i class="fa fa-users" style="margin-right:8px;"></i> Anggota Teraktif
        </h3>
        <div style="display:flex; flex-direction:column; gap:0.8rem;">
          <?php foreach($anggota_teraktif as $aktif): ?>
          <div style="display:flex; align-items:center; justify-content:space-between; background:#fff; border:1px solid #e2e8f0; border-radius:8px; padding:1.2rem; box-shadow:0 1px 3px rgba(0,0,0,0.02);">
            <div style="display:flex; align-items:center; gap:1.2rem;">
              <div style="width:65px; height:65px; border-radius:50%; border:3px solid #14b8a6; padding:3px; overflow:hidden;">
                <?php 
                  $foto_aktif = (!empty($aktif['foto']) && $aktif['foto'] !== '0') ? base_url('assets_style/image/'.$aktif['foto']) : 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="%23f1f5f9"/><text x="50" y="65" font-size="40" text-anchor="middle" fill="%2394a3b8">👤</text></svg>'; 
                ?>
                <img src="<?php echo $foto_aktif; ?>" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
              </div>
              <div>
                <div style="font-family:'Nunito',sans-serif; font-weight:800; font-size:1.15rem; color:#1e293b; text-transform:uppercase; letter-spacing:0.5px;">
                  <?php echo $aktif['nama']; ?>
                </div>
                <div style="color:#64748b; font-size:0.95rem; margin-top:2px;">Siswa</div>
              </div>
            </div>
            <div style="display:flex; gap:0.6rem;">
              <div style="background:#38bdf8; color:#fff; padding:0.35rem 0.7rem; border-radius:6px; font-weight:700; font-size:0.95rem; display:flex; align-items:center; gap:6px;">
                <i class="fa fa-book"></i> <?php echo $aktif['total_pinjam']; ?>
              </div>
              <div style="background:#64748b; color:#fff; padding:0.35rem 0.7rem; border-radius:6px; font-weight:700; font-size:0.95rem; display:flex; align-items:center; gap:6px;">
                <i class="fa fa-bookmark"></i> <?php echo rand(2, 9); // Mock bookmark count ?>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>


      <!-- Header -->
      <div class="content-header">
        <div class="content-title">
          Semua Koleksi <span id="resultCount">(<?php echo $total_buku; ?> item)</span>
        </div>
        <div style="display:flex;align-items:center;gap:0.8rem">
          <select onchange="sortBooks(this.value)" style="border:1.5px solid #e2e8f0;border-radius:10px;padding:0.45rem 0.8rem;font-family:'Poppins',sans-serif;font-size:0.88rem;color:var(--dark);outline:none;background:var(--white);cursor:pointer">
            <option value="default">Urutkan: Default</option>
            <option value="title">Judul A-Z</option>
            <option value="year">Tahun Terbaru</option>
          </select>
          <div class="view-toggle">
            <button class="view-btn active" id="gridBtn" onclick="setView('grid')" title="Grid"><i class="fa fa-th"></i></button>
            <button class="view-btn" id="listBtn" onclick="setView('list')" title="List"><i class="fa fa-list"></i></button>
          </div>
        </div>
      </div>

      <!-- Books Grid -->
      <div id="booksContainer" class="books-grid">
        <?php foreach($collections as $i => $book): ?>
        <div class="book-card" data-category="<?php echo $book['category']; ?>" data-type="<?php echo $book['type']; ?>" data-title="<?php echo strtolower($book['title']); ?>" data-index="<?php echo $i; ?>" onclick="openModal(<?php echo $book['id']; ?>)">
          <div class="book-cover" style="background:<?php echo $book['color']; ?>22">
            <?php echo $book['cover']; ?>
            <span class="book-type-badge"><?php echo $book['type']; ?></span>
          </div>
          <div class="book-body">
            <div class="book-category" style="color:<?php echo $book['color']; ?>"><?php echo $book['category']; ?></div>
            <div class="book-title"><?php echo $book['title']; ?></div>
            <div class="book-meta">
              <span><i class="fa fa-calendar"></i> <?php echo $book['year']; ?></span>
              <span><i class="fa fa-file"></i> <?php echo $book['pages']; ?> hal</span>
            </div>
            <div class="book-actions" onclick="event.stopPropagation()">
              <?php if(empty($this->session->userdata('level'))): ?>
                <a href="<?php echo base_url('login'); ?>" class="btn-read"><i class="fa fa-book"></i> Baca</a>
              <?php else: ?>
                <?php if($book['type'] == 'E-Book'): ?>
                  <a href="<?php echo base_url('assets_style/image/buku/'.$book['lampiran']); ?>" target="_blank" class="btn-read"><i class="fa fa-book"></i> Baca</a>
                <?php else: ?>
                  <a href="#" onclick="event.preventDefault(); openPinjamDigital(<?php echo $book['id']; ?>);" class="btn-read" style="background:var(--secondary);"><i class="fa fa-handshake-o"></i> Pinjam</a>
                <?php endif; ?>
              <?php endif; ?>
              <button class="btn-save" title="Simpan" onclick="toggleSave(this)"><i class="fa fa-bookmark-o"></i></button>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Empty State -->
      <div id="emptyState" class="empty-state" style="display:none">
        <span class="empty-icon">🔍</span>
        <h3>Koleksi tidak ditemukan</h3>
        <p>Coba gunakan kata kunci atau filter yang berbeda.</p>
      </div>

      <!-- Pagination -->
      <div class="pagination" id="pagination">
        <button class="page-btn"><i class="fa fa-chevron-left"></i></button>
        <button class="page-btn active">1</button>
        <button class="page-btn">2</button>
        <button class="page-btn">3</button>
        <button class="page-btn"><i class="fa fa-chevron-right"></i></button>
      </div>
    </div>

  </div>
</div>

<!-- ===== MODAL ===== -->
<div class="modal-overlay" id="modalOverlay" onclick="if(event.target===this)closeModal()">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal()"><i class="fa fa-times"></i></button>
    <div class="modal-cover" id="modalCover" style="background:#eff6ff"></div>
    <div class="modal-title" id="modalTitle"></div>
    <div class="modal-meta" id="modalMeta"></div>
    <div class="modal-desc" id="modalDesc"></div>
    <div class="modal-actions">
      <a href="<?php echo base_url('login'); ?>" id="modalActionBtn" class="btn-modal-primary" style="text-align:center;text-decoration:none;display:inline-block;box-sizing:border-box;"><i class="fa fa-book"></i> Baca Sekarang</a>
      <button class="btn-modal-sec" onclick="closeModal()">Tutup</button>
    </div>
  </div>
</div>

<!-- ===== MODAL FORM PINJAM ===== -->
<style>
  #modalPinjamDigital { display:none; }
  #modalPinjamDigital.show {
    display:flex !important;
    position:fixed; inset:0; z-index:9999;
    align-items:center; justify-content:center;
    padding:1rem;
    background:rgba(0,0,0,0.55);
    backdrop-filter:blur(3px);
  }
</style>
<div id="modalPinjamDigital" onclick="if(event.target===this)closePinjamDigital()">
  <div style="background:#fff;border-radius:12px;box-shadow:0 8px 40px rgba(0,0,0,0.2);width:100%;max-width:560px;margin:1rem;font-family:'Poppins',sans-serif;">
    <!-- Header -->
    <div style="display:flex;align-items:center;justify-content:space-between;padding:1.2rem 1.5rem;border-bottom:1px solid #e2e8f0;">
      <h5 style="margin:0;font-size:1.1rem;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px;">
        <i class="fa fa-bookmark" style="color:#2563eb;"></i> Ajukan Peminjaman Buku
      </h5>
      <button onclick="closePinjamDigital()" style="background:none;border:none;font-size:1.4rem;color:#94a3b8;cursor:pointer;line-height:1;">&times;</button>
    </div>

    <!-- Body -->
    <div style="padding:1.5rem;">
      <div id="pinjamDigitalAlert" style="display:none;margin-bottom:1rem;"></div>

      <form id="formPinjamDigital" onsubmit="submitPinjamDigital(event)">
        <input type="hidden" id="pdBukuId" name="buku_id">
        <input type="hidden" id="pdIdBuku" name="id_buku">

        <!-- Judul Buku -->
        <div style="margin-bottom:1.2rem;">
          <label style="display:block;font-size:0.9rem;font-weight:700;color:#1e293b;margin-bottom:0.4rem;">Judul Buku</label>
          <input type="text" id="pdJudulBuku" readonly style="width:100%;border:1.5px solid #e2e8f0;border-radius:8px;padding:0.65rem 1rem;font-family:'Poppins',sans-serif;font-size:0.92rem;color:#475569;background:#f8fafc;box-sizing:border-box;">
        </div>

        <!-- Tanggal Pinjam -->
        <div style="margin-bottom:1.2rem;">
          <label style="display:block;font-size:0.9rem;font-weight:700;color:#1e293b;margin-bottom:0.4rem;">Tanggal Pinjam <span style="color:#dc2626;">*</span></label>
          <input type="date" id="pdTglPinjam" name="tgl_pinjam" required value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>" onchange="updateTglKembaliDigital()" style="width:100%;border:1.5px solid #e2e8f0;border-radius:8px;padding:0.65rem 1rem;font-family:'Poppins',sans-serif;font-size:0.92rem;color:#1e293b;box-sizing:border-box;outline:none;" onfocus="this.style.borderColor='#2563eb'" onblur="this.style.borderColor='#e2e8f0'">
        </div>

        <!-- Lama Pinjam -->
        <div style="margin-bottom:1.2rem;">
          <label style="display:block;font-size:0.9rem;font-weight:700;color:#1e293b;margin-bottom:0.4rem;">Lama Pinjam (Hari) <span style="color:#dc2626;">*</span></label>
          <select id="pdLamaPinjam" name="lama_pinjam" required onchange="updateTglKembaliDigital()" style="width:100%;border:1.5px solid #e2e8f0;border-radius:8px;padding:0.65rem 1rem;font-family:'Poppins',sans-serif;font-size:0.92rem;color:#1e293b;background:#fff;box-sizing:border-box;outline:none;cursor:pointer;" onfocus="this.style.borderColor='#2563eb'" onblur="this.style.borderColor='#e2e8f0'">
            <option value="3">3 Hari</option>
            <option value="7" selected>7 Hari</option>
            <option value="14">14 Hari</option>
            <option value="21">21 Hari</option>
          </select>
          <p id="pdInfoKembali" style="margin:0.4rem 0 0;font-size:0.82rem;color:#64748b;">Tanggal kembali akan dihitung otomatis</p>
        </div>

        <!-- Info -->
        <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:0.8rem 1rem;margin-bottom:1rem;display:flex;gap:0.6rem;align-items:flex-start;">
          <i class="fa fa-info-circle" style="color:#2563eb;margin-top:2px;flex-shrink:0;"></i>
          <span style="font-size:0.85rem;color:#1d4ed8;line-height:1.5;"><strong>Perhatian:</strong> Peminjaman ini memerlukan persetujuan dari petugas perpustakaan. Anda akan mendapat notifikasi setelah disetujui.</span>
        </div>
      </form>
    </div>

    <!-- Footer -->
    <div style="display:flex;justify-content:flex-end;gap:0.7rem;padding:1rem 1.5rem;border-top:1px solid #e2e8f0;">
      <button onclick="closePinjamDigital()" style="background:#fff;border:1.5px solid #e2e8f0;border-radius:8px;padding:0.6rem 1.4rem;font-size:0.92rem;font-weight:600;cursor:pointer;font-family:'Poppins',sans-serif;color:#475569;">Batal</button>
      <button onclick="submitPinjamDigital(event)" id="btnSubmitPinjamDigital" style="background:#16a34a;border:none;border-radius:8px;padding:0.6rem 1.5rem;font-size:0.92rem;font-weight:700;cursor:pointer;font-family:'Poppins',sans-serif;color:#fff;display:flex;align-items:center;gap:6px;">
        <i class="fa fa-check"></i> Ajukan Peminjaman
      </button>
    </div>
  </div>
</div>

<?php if(empty($this->session->userdata('level'))): ?>
<!-- ===== FOOTER ===== -->
<footer class="footer-simple">
  <div class="container">
    <p>© <?php echo date('Y'); ?> Perpustakaan SMPN 3 Raja Desa &nbsp;|&nbsp;
      <a href="<?php echo base_url(); ?>">Beranda</a>
      <a href="<?php echo base_url('login'); ?>">Masuk</a>
      <a href="<?php echo base_url('#kontak'); ?>">Kontak</a>
    </p>
  </div>
</footer>
<?php endif; ?>

<script>
// Data koleksi dari PHP
var books = <?php echo json_encode($collections); ?>;
var currentCategory = 'Semua';
var currentType = 'Semua';
var currentView = 'grid';
var currentSearch = '';
var isLoggedIn = <?php echo empty($this->session->userdata('level')) ? 'false' : 'true'; ?>;
var baseUrl = '<?php echo base_url(); ?>';

// Filter utama
function filterBooks() {
  currentSearch = document.getElementById('searchInput').value.toLowerCase();
  renderBooks();
}

function setCategory(cat, el) {
  if(event) event.preventDefault();
  currentCategory = cat;
  // Update active di hero filter tags
  document.querySelectorAll('.filter-tag').forEach(function(t){ t.classList.remove('active'); });
  // Update active di sidebar
  document.querySelectorAll('#categoryList a').forEach(function(a){ a.classList.remove('active'); });
  if(el) el.classList.add('active');
  renderBooks();
}

function setType(type, el) {
  currentType = type;
  document.querySelectorAll('.type-chip').forEach(function(c){ c.classList.remove('active'); });
  if(el) el.classList.add('active');
  renderBooks();
}

function setView(view) {
  currentView = view;
  document.getElementById('gridBtn').classList.toggle('active', view === 'grid');
  document.getElementById('listBtn').classList.toggle('active', view === 'list');
  renderBooks();
}

function sortBooks(val) {
  if(val === 'title') books.sort(function(a,b){ return a.title.localeCompare(b.title); });
  else if(val === 'year') books.sort(function(a,b){ return b.year - a.year; });
  else books.sort(function(a,b){ return a.id - b.id; });
  renderBooks();
}

function renderBooks() {
  var filtered = books.filter(function(b) {
    var matchCat = currentCategory === 'Semua' || b.category === currentCategory;
    var matchType = currentType === 'Semua' || b.type === currentType;
    var matchSearch = !currentSearch || b.title.toLowerCase().includes(currentSearch);
    return matchCat && matchType && matchSearch;
  });

  var container = document.getElementById('booksContainer');
  var empty = document.getElementById('emptyState');
  document.getElementById('resultCount').textContent = '(' + filtered.length + ' item)';

  if(filtered.length === 0) {
    container.innerHTML = '';
    empty.style.display = 'block';
    document.getElementById('pagination').style.display = 'none';
    return;
  }

  empty.style.display = 'none';
  document.getElementById('pagination').style.display = 'flex';

  var getBtn = function(b, extra) {
    extra = extra || '';
    if(!isLoggedIn) {
      return '<a href="'+baseUrl+'login" class="btn-read" style="'+extra+'"><i class="fa fa-book"></i> Baca</a>';
    }
    if(b.type === 'E-Book') {
      return '<a href="'+baseUrl+'assets_style/image/buku/'+(b.lampiran||'')+'" target="_blank" class="btn-read" style="'+extra+'"><i class="fa fa-book"></i> Baca</a>';
    }
    return '<a href="#" onclick="event.preventDefault(); openPinjamDigital('+b.id+')" class="btn-read" style="background:var(--secondary);'+extra+'"><i class="fa fa-handshake-o"></i> Pinjam</a>';
  };

  if(currentView === 'grid') {
    container.className = 'books-grid';
    container.innerHTML = filtered.map(function(b) {
      return '<div class="book-card" onclick="openModal(' + b.id + ')">' +
        '<div class="book-cover" style="background:' + b.color + '22">' + b.cover +
        '<span class="book-type-badge">' + b.type + '</span></div>' +
        '<div class="book-body">' +
        '<div class="book-category" style="color:' + b.color + '">' + b.category + '</div>' +
        '<div class="book-title">' + b.title + '</div>' +
        '<div class="book-meta"><span><i class="fa fa-calendar"></i> ' + b.year + '</span><span><i class="fa fa-file"></i> ' + b.pages + ' hal</span></div>' +
        '<div class="book-actions" onclick="event.stopPropagation()">' +
        getBtn(b) +
        '<button class="btn-save" onclick="toggleSave(this)"><i class="fa fa-bookmark-o"></i></button>' +
        '</div></div></div>';
    }).join('');
  } else {
    container.className = 'books-list';
    container.innerHTML = filtered.map(function(b) {
      return '<div class="book-list-item" onclick="openModal(' + b.id + ')">' +
        '<div class="book-list-cover" style="background:' + b.color + '22">' + b.cover + '</div>' +
        '<div class="book-list-info">' +
        '<div class="book-list-title">' + b.title + '</div>' +
        '<div class="book-list-sub">' +
        '<span class="book-list-type" style="background:' + b.color + '">' + b.type + '</span>' +
        '<span><i class="fa fa-folder-o"></i> ' + b.category + '</span>' +
        '<span><i class="fa fa-calendar"></i> ' + b.year + '</span>' +
        '<span><i class="fa fa-file-text-o"></i> ' + b.pages + ' halaman</span>' +
        '</div></div>' +
        '<div class="book-list-actions" onclick="event.stopPropagation()">' +
        getBtn(b, 'padding:0.5rem 1rem;') +
        '<button class="btn-save" onclick="toggleSave(this)"><i class="fa fa-bookmark-o"></i></button>' +
        '</div></div>';
    }).join('');
  }
}

// Helper untuk mencari buku berdasarkan ID
function findBookById(id) {
  for (var i = 0; i < books.length; i++) {
    if (books[i].id == id) return books[i];
  }
  return null;
}

// Modal
function openModal(id) {
  var b = findBookById(id);
  if(!b) return;
  document.getElementById('modalCover').style.background = b.color + '22';
  document.getElementById('modalCover').innerHTML = b.cover;
  document.getElementById('modalTitle').textContent = b.title;
  document.getElementById('modalMeta').innerHTML =
    '<span style="background:' + b.color + ';color:#fff;padding:0.15rem 0.6rem;border-radius:6px;font-size:0.78rem;font-weight:700">' + b.type + '</span>' +
    '<span>📁 ' + b.category + '</span>' +
    '<span>📅 ' + b.year + '</span>' +
    '<span>📄 ' + b.pages + ' halaman</span>';
  
  var aBtn = document.getElementById('modalActionBtn');
  if(!isLoggedIn) {
    aBtn.href = baseUrl + 'login';
    aBtn.removeAttribute('onclick');
    aBtn.innerHTML = '<i class="fa fa-sign-in"></i> Masuk untuk Lanjutkan';
    aBtn.style.background = 'var(--primary)';
    document.getElementById('modalDesc').textContent = 'Silakan masuk untuk mengakses atau meminjam koleksi ini.';
  } else if(b.type === 'E-Book') {
    aBtn.href = baseUrl + 'assets_style/image/buku/' + (b.lampiran || '');
    aBtn.target = '_blank';
    aBtn.removeAttribute('onclick');
    aBtn.innerHTML = '<i class="fa fa-book"></i> Baca Sekarang';
    aBtn.style.background = 'var(--primary)';
    document.getElementById('modalDesc').textContent = 'E-Book ini dapat langsung Anda baca. Klik tombol di bawah.';
  } else {
    aBtn.href = '#';
    aBtn.removeAttribute('target');
    var bid = b.id;
    aBtn.onclick = function(e) {
      e.preventDefault();
      closeModal();
      openPinjamDigital(bid);
    };
    aBtn.innerHTML = '<i class="fa fa-handshake-o"></i> Pinjam Buku';
    aBtn.style.background = 'var(--secondary)';
    document.getElementById('modalDesc').textContent = '"' + b.title + '" adalah buku fisik. Klik "Pinjam Buku" untuk mengajukan peminjaman.';
  }

  document.getElementById('modalOverlay').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  document.getElementById('modalOverlay').classList.remove('open');
  document.body.style.overflow = '';
}

function openPinjamDigital(id) {
  var b = findBookById(id);
  if(!b) {
    console.error("Book not found for ID:", id);
    return;
  }
  document.getElementById('pdBukuId').value = b.buku_id || '';
  document.getElementById('pdIdBuku').value = b.id;
  document.getElementById('pdJudulBuku').value = b.title;
  document.getElementById('pdLamaPinjam').value = '7';
  document.getElementById('pinjamDigitalAlert').style.display = 'none';
  updateTglKembaliDigital();
  
  document.getElementById('modalOverlay').classList.remove('open');
  document.getElementById('modalPinjamDigital').classList.add('show');
  document.body.style.overflow = 'hidden';
}

function closePinjamDigital() {
  document.getElementById('modalPinjamDigital').classList.remove('show');
  document.body.style.overflow = '';
  document.getElementById('pinjamDigitalAlert').style.display = 'none';
}

function updateTglKembaliDigital() {
  var tgl = document.getElementById('pdTglPinjam').value;
  var lama = parseInt(document.getElementById('pdLamaPinjam').value) || 7;
  var info = document.getElementById('pdInfoKembali');
  
  if(tgl) {
    var d = new Date(tgl);
    d.setDate(d.getDate() + lama);
    var nH = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    var nB = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    info.innerHTML = 'Tanggal kembali: <strong>' + nH[d.getDay()] + ', ' + d.getDate() + ' ' + nB[d.getMonth()] + ' ' + d.getFullYear() + '</strong>';
    info.style.color = '#2563eb';
  } else {
    info.innerHTML = 'Tanggal kembali akan dihitung otomatis';
    info.style.color = '#64748b';
  }
}

function submitPinjamDigital(e) {
  if(e && e.preventDefault) e.preventDefault();
  var bukuId = document.getElementById('pdBukuId').value;
  var idBuku = document.getElementById('pdIdBuku').value;
  var tgl = document.getElementById('pdTglPinjam').value;
  var lama = document.getElementById('pdLamaPinjam').value;
  
  var alertEl = document.getElementById('pinjamDigitalAlert');
  var btn = document.getElementById('btnSubmitPinjamDigital');
  
  if(!bukuId) {
    alertEl.style.display = 'block';
    alertEl.innerHTML = '<div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:0.6rem 1rem;border-radius:8px;font-size:0.85rem;"><i class="fa fa-exclamation-circle"></i> Data buku tidak valid.</div>';
    return;
  }
  
  btn.disabled = true;
  btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses...';
  alertEl.style.display = 'none';
  
  if(isLoggedIn) {
    $.ajax({
      type: 'POST',
      url: baseUrl + 'dashboard/ajukanpinjam',
      data: {
        buku_id: bukuId,
        id_buku: idBuku,
        tgl_pinjam: tgl,
        lama_pinjam: lama
      },
      dataType: 'json',
      success: function(res) {
        alertEl.style.display = 'block';
        if(res.status === 'success') {
          alertEl.innerHTML = '<div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#16a34a;padding:0.6rem 1rem;border-radius:8px;font-size:0.85rem;"><i class="fa fa-check-circle"></i> ' + res.message + '</div>';
          setTimeout(function() {
            closePinjamDigital();
          }, 2500);
        } else {
          alertEl.innerHTML = '<div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:0.6rem 1rem;border-radius:8px;font-size:0.85rem;"><i class="fa fa-exclamation-circle"></i> ' + res.message + '</div>';
        }
      },
      error: function() {
        alertEl.style.display = 'block';
        alertEl.innerHTML = '<div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:0.6rem 1rem;border-radius:8px;font-size:0.85rem;">Terjadi kesalahan koneksi.</div>';
      },
      complete: function() {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-check"></i> Ajukan Peminjaman';
      }
    });
  } else {
    window.location.href = baseUrl + 'login';
  }
}

document.addEventListener('keydown', function(e){
  if(e.key === 'Escape') {
    closeModal();
    closePinjamDigital();
  }
});

function toggleSave(btn) {
  var icon = btn.querySelector('i');
  if(icon.classList.contains('fa-bookmark-o')) {
    icon.classList.replace('fa-bookmark-o','fa-bookmark');
    btn.style.borderColor = '#ec4899';
    btn.style.color = '#ec4899';
    btn.style.background = '#fdf2f8';
  } else {
    icon.classList.replace('fa-bookmark','fa-bookmark-o');
    btn.style.borderColor = '#e2e8f0';
    btn.style.color = '#64748b';
    btn.style.background = '#fff';
  }
}
</script>
<?php if(empty($this->session->userdata('level'))): ?>
</body>
</html>
<?php else: ?>
</div> <!-- end of .digital-view-container -->
<?php endif; ?>
