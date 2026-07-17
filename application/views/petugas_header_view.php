<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo isset($title_web) ? $title_web : 'Dashboard';?> | SMPN 3 RAJA DESA</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="<?php echo base_url();?>assets_style/assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url();?>assets_style/assets/bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="<?php echo base_url();?>assets_style/assets/bower_components/Ionicons/css/ionicons.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo base_url();?>assets_style/assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="<?php echo base_url();?>assets_style/assets/bower_components/select2/dist/css/select2.min.css">
  <!-- Bootstrap Datepicker -->
  <link rel="stylesheet" href="<?php echo base_url();?>assets_style/assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <!-- Google Font: Poppins -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap">

  <!-- jQuery 3 -->
  <script src="<?php echo base_url();?>assets_style/assets/bower_components/jquery/dist/jquery.min.js"></script>

  <style>
    /* =====================================================
       PETUGAS LAYOUT - LEFT SIDEBAR DESIGN
    ===================================================== */
    * { box-sizing: border-box; }

    body.petugas-layout {
      font-family: 'Poppins', 'Source Sans Pro', sans-serif;
      background: #f0f2f5;
      margin: 0;
      padding: 0;
      overflow-x: hidden;
    }

    /* ---- SIDEBAR ---- */
    .petugas-sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 260px;
      height: 100vh;
      background: linear-gradient(180deg, #1a1f36 0%, #2d3561 50%, #1e3c72 100%);
      z-index: 1050;
      display: flex;
      flex-direction: column;
      transition: width 0.3s ease, transform 0.3s ease;
      box-shadow: 4px 0 20px rgba(0,0,0,0.3);
      overflow: hidden;
    }

    .petugas-sidebar.collapsed {
      width: 70px;
    }

    /* Sidebar Brand */
    .sidebar-brand {
      display: flex;
      align-items: center;
      padding: 20px 18px;
      border-bottom: 1px solid rgba(255,255,255,0.08);
      min-height: 70px;
      text-decoration: none;
      flex-shrink: 0;
    }

    .sidebar-brand-icon {
      width: 38px;
      height: 38px;
      background: linear-gradient(135deg, #667eea, #764ba2);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      color: #fff;
      flex-shrink: 0;
      box-shadow: 0 4px 12px rgba(102,126,234,0.4);
    }

    .sidebar-brand-text {
      margin-left: 12px;
      overflow: hidden;
      transition: opacity 0.3s, width 0.3s;
    }

    .sidebar-brand-text h4 {
      margin: 0;
      font-size: 14px;
      font-weight: 700;
      color: #fff;
      line-height: 1.2;
      white-space: nowrap;
    }

    .sidebar-brand-text p {
      margin: 0;
      font-size: 10px;
      color: rgba(255,255,255,0.5);
      white-space: nowrap;
    }

    .petugas-sidebar.collapsed .sidebar-brand-text {
      opacity: 0;
      width: 0;
    }

    /* Sidebar User Panel */
    .sidebar-user-panel {
      padding: 18px 16px;
      border-bottom: 1px solid rgba(255,255,255,0.08);
      display: flex;
      align-items: center;
      flex-shrink: 0;
    }

    .sidebar-user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid rgba(255,255,255,0.3);
      flex-shrink: 0;
    }

    .sidebar-user-avatar-placeholder {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: linear-gradient(135deg, #667eea, #764ba2);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 18px;
      flex-shrink: 0;
      border: 2px solid rgba(255,255,255,0.3);
    }

    .sidebar-user-info {
      margin-left: 12px;
      overflow: hidden;
      transition: opacity 0.3s, width 0.3s;
    }

    .sidebar-user-info .user-name {
      font-size: 13px;
      font-weight: 600;
      color: #fff;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 160px;
    }

    .sidebar-user-info .user-status {
      font-size: 11px;
      color: rgba(255,255,255,0.5);
      display: flex;
      align-items: center;
      gap: 4px;
      margin-top: 2px;
    }

    .status-dot {
      width: 7px;
      height: 7px;
      background: #10b981;
      border-radius: 50%;
      display: inline-block;
      animation: pulse-green 2s infinite;
    }

    @keyframes pulse-green {
      0%, 100% { box-shadow: 0 0 0 0 rgba(16,185,129,0.5); }
      50% { box-shadow: 0 0 0 5px rgba(16,185,129,0); }
    }

    .petugas-sidebar.collapsed .sidebar-user-info {
      opacity: 0;
      width: 0;
    }

    /* Sidebar Nav */
    .sidebar-nav {
      flex: 1;
      overflow-y: auto;
      overflow-x: hidden;
      padding: 12px 0;
    }

    .sidebar-nav::-webkit-scrollbar {
      width: 4px;
    }
    .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
    .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 2px; }

    .nav-section-label {
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: rgba(255,255,255,0.3);
      padding: 12px 20px 6px;
      white-space: nowrap;
      overflow: hidden;
      transition: opacity 0.3s;
    }

    .petugas-sidebar.collapsed .nav-section-label {
      opacity: 0;
    }

    .nav-item {
      list-style: none;
      margin: 2px 10px;
    }

    .nav-item > a {
      display: flex;
      align-items: center;
      padding: 11px 12px;
      color: rgba(255,255,255,0.65);
      text-decoration: none;
      border-radius: 10px;
      transition: all 0.2s;
      white-space: nowrap;
      position: relative;
    }

    .nav-item > a:hover,
    .nav-item.active > a {
      background: rgba(255,255,255,0.12);
      color: #fff;
    }

    .nav-item.active > a {
      background: linear-gradient(135deg, rgba(102,126,234,0.4), rgba(118,75,162,0.3));
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    .nav-item > a .nav-icon {
      width: 22px;
      font-size: 16px;
      text-align: center;
      flex-shrink: 0;
      transition: color 0.2s;
    }

    .nav-item.active > a .nav-icon,
    .nav-item > a:hover .nav-icon {
      color: #a78bfa;
    }

    .nav-item > a .nav-label {
      margin-left: 12px;
      font-size: 13px;
      font-weight: 500;
      overflow: hidden;
      transition: opacity 0.3s, width 0.3s;
    }

    .petugas-sidebar.collapsed .nav-item > a .nav-label {
      opacity: 0;
      width: 0;
    }

    .nav-arrow {
      margin-left: auto;
      font-size: 11px;
      transition: transform 0.25s, opacity 0.3s;
    }

    .petugas-sidebar.collapsed .nav-arrow {
      opacity: 0;
    }

    .nav-item.open > a .nav-arrow {
      transform: rotate(-90deg);
    }

    /* Submenu */
    .nav-submenu {
      list-style: none;
      padding: 0;
      margin: 0;
      overflow: hidden;
      max-height: 0;
      transition: max-height 0.3s ease;
    }

    .nav-item.open > .nav-submenu {
      max-height: 300px;
    }

    .nav-submenu .sub-item {
      list-style: none;
      margin: 2px 10px 2px 20px;
    }

    .nav-submenu .sub-item > a {
      display: flex;
      align-items: center;
      padding: 8px 10px;
      color: rgba(255,255,255,0.5);
      text-decoration: none;
      border-radius: 8px;
      font-size: 12px;
      font-weight: 400;
      transition: all 0.2s;
      white-space: nowrap;
    }

    .nav-submenu .sub-item > a:hover,
    .nav-submenu .sub-item.active > a {
      background: rgba(255,255,255,0.08);
      color: #fff;
    }

    .nav-submenu .sub-item > a .nav-icon {
      width: 16px;
      font-size: 12px;
      text-align: center;
      flex-shrink: 0;
    }

    .nav-submenu .sub-item > a .nav-label {
      margin-left: 8px;
      transition: opacity 0.3s, width 0.3s;
    }

    .petugas-sidebar.collapsed .nav-submenu .sub-item > a .nav-label {
      opacity: 0;
      width: 0;
    }

    /* Sidebar Collapse Button */
    .sidebar-collapse-btn {
      position: absolute;
      bottom: 20px;
      right: -14px;
      width: 28px;
      height: 28px;
      background: #fff;
      border-radius: 50%;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: #1e3c72;
      font-size: 12px;
      transition: all 0.3s;
      z-index: 10;
      border: none;
    }

    .sidebar-collapse-btn:hover {
      background: #1e3c72;
      color: #fff;
    }

    .petugas-sidebar.collapsed .sidebar-collapse-btn i {
      transform: rotate(180deg);
    }

    /* ---- MAIN CONTENT AREA ---- */
    .petugas-main {
      margin-left: 260px;
      transition: margin-left 0.3s ease;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .petugas-main.expanded {
      margin-left: 70px;
    }

    /* ---- TOP NAVBAR ---- */
    .petugas-topbar {
      background: #fff;
      height: 65px;
      display: flex;
      align-items: center;
      padding: 0 25px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.07);
      position: sticky;
      top: 0;
      z-index: 1000;
      gap: 15px;
    }

    .topbar-toggle-btn {
      background: none;
      border: none;
      padding: 8px;
      cursor: pointer;
      color: #64748b;
      font-size: 18px;
      border-radius: 8px;
      transition: all 0.2s;
      flex-shrink: 0;
    }

    .topbar-toggle-btn:hover {
      background: #f1f5f9;
      color: #1e3c72;
    }

    .topbar-title {
      flex: 1;
      font-size: 18px;
      font-weight: 700;
      color: #1e293b;
      margin: 0;
    }

    .topbar-right {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    /* Notification Bell */
    .topbar-notif {
      position: relative;
    }

    .topbar-notif-btn {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: #64748b;
      font-size: 16px;
      transition: all 0.2s;
      text-decoration: none;
    }

    .topbar-notif-btn:hover {
      background: #1e3c72;
      color: #fff;
      border-color: #1e3c72;
    }

    .notif-badge {
      position: absolute;
      top: -4px;
      right: -4px;
      background: #ef4444;
      color: #fff;
      border-radius: 50%;
      width: 18px;
      height: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
      font-weight: 700;
      animation: pulse-red 2s infinite;
    }

    @keyframes pulse-red {
      0%, 100% { box-shadow: 0 0 0 0 rgba(239,68,68,0.5); }
      50% { box-shadow: 0 0 0 6px rgba(239,68,68,0); }
    }

    /* Notification Dropdown */
    .notif-dropdown {
      position: absolute;
      top: calc(100% + 10px);
      right: 0;
      width: 340px;
      background: #fff;
      border-radius: 14px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.15);
      z-index: 2000;
      display: none;
      overflow: hidden;
    }

    .notif-dropdown.show { display: block; }

    .notif-dropdown-header {
      padding: 16px 20px;
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 600;
      font-size: 14px;
    }

    .notif-dropdown-header .badge {
      background: rgba(255,255,255,0.25);
      color: #fff;
      padding: 3px 8px;
      border-radius: 20px;
      font-size: 11px;
    }

    .notif-list { max-height: 300px; overflow-y: auto; }

    .notif-item a {
      display: flex;
      padding: 14px 16px;
      text-decoration: none;
      color: #333;
      border-bottom: 1px solid #f0f0f0;
      transition: background 0.2s;
    }

    .notif-item a:hover { background: #f8fafc; }

    .notif-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: linear-gradient(135deg, #667eea, #764ba2);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 16px;
      flex-shrink: 0;
      margin-right: 12px;
    }

    .notif-content { flex: 1; }
    .notif-title { font-size: 13px; color: #333; margin-bottom: 3px; }
    .notif-time { font-size: 11px; color: #999; }
    .notif-detail { font-size: 11px; color: #666; }

    .notif-footer { padding: 10px; background: #f8fafc; text-align: center; }
    .notif-empty { padding: 30px; text-align: center; }
    .notif-empty i { font-size: 40px; color: #ccc; margin-bottom: 10px; display: block; }
    .notif-empty p { color: #999; margin: 0; }

    /* User Dropdown */
    .topbar-user {
      position: relative;
    }

    .topbar-user-btn {
      display: flex;
      align-items: center;
      gap: 10px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      padding: 7px 14px;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.2s;
      color: #1e293b;
      text-decoration: none;
    }

    .topbar-user-btn:hover {
      background: #1e3c72;
      color: #fff;
      border-color: #1e3c72;
    }

    .topbar-user-avatar {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #e2e8f0;
    }

    .topbar-user-name {
      font-size: 13px;
      font-weight: 600;
    }

    .user-dropdown-menu {
      position: absolute;
      top: calc(100% + 10px);
      right: 0;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.12);
      min-width: 200px;
      z-index: 2000;
      display: none;
      overflow: hidden;
    }

    .user-dropdown-menu.show { display: block; }

    .user-dropdown-menu a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 18px;
      color: #334155;
      text-decoration: none;
      font-size: 13px;
      transition: all 0.2s;
    }

    .user-dropdown-menu a:hover {
      background: #f1f5f9;
      color: #1e3c72;
    }

    .user-dropdown-menu a.danger:hover {
      background: #fef2f2;
      color: #ef4444;
    }

    .user-dropdown-divider {
      height: 1px;
      background: #f1f5f9;
      margin: 4px 0;
    }

    /* ---- CONTENT AREA ---- */
    .petugas-content-area {
      flex: 1;
      padding: 0;
    }

    /* ---- MOBILE OVERLAY ---- */
    .sidebar-overlay {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      z-index: 1040;
    }

    @media (max-width: 991px) {
      .petugas-sidebar {
        transform: translateX(-100%);
        width: 260px !important;
      }

      .petugas-sidebar.mobile-open {
        transform: translateX(0);
      }

      .petugas-main {
        margin-left: 0 !important;
      }

      .sidebar-overlay.show { display: block; }

      .sidebar-collapse-btn { display: none; }
    }
  </style>
</head>
<body class="petugas-layout">

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ===================== SIDEBAR ===================== -->
<nav class="petugas-sidebar" id="petugas-sidebar">

  <!-- Brand -->
  <a href="<?php echo base_url('dashboard');?>" class="sidebar-brand" style="text-decoration:none;">
    <div class="sidebar-brand-icon">
      <i class="fa fa-book"></i>
    </div>
    <div class="sidebar-brand-text">
      <h4>PERPUSTAKAAN</h4>
      <p>SMPN 3 RAJA DESA</p>
    </div>
  </a>

  <!-- User Panel -->
  <?php
    $d = $this->db->query("SELECT * FROM tbl_login WHERE id_login = '$idbo'")->row();
  ?>
  <div class="sidebar-user-panel">
    <?php if(!empty($d->foto)): ?>
      <img src="<?php echo base_url('assets_style/image/'.$d->foto);?>" alt="<?php echo $d->nama;?>" class="sidebar-user-avatar"
           onerror="this.outerHTML='<div class=\'sidebar-user-avatar-placeholder\'><i class=\'fa fa-user\'></i></div>'">
    <?php else: ?>
      <div class="sidebar-user-avatar-placeholder">
        <i class="fa fa-user"></i>
      </div>
    <?php endif; ?>
    <div class="sidebar-user-info">
      <div class="user-name"><?php echo $d->nama;?></div>
      <div class="user-status">
        <span class="status-dot"></span>
        <?php echo $d->level;?> &bull; Online
      </div>
    </div>
  </div>

  <!-- Navigation -->
  <ul class="sidebar-nav" style="list-style:none;padding:0;margin:0;">
    <li class="nav-section-label">MAIN NAVIGATION</li>

    <!-- Dashboard -->
    <li class="nav-item <?php echo ($this->uri->uri_string() == 'dashboard') ? 'active' : '';?>">
      <a href="<?php echo base_url('dashboard');?>">
        <i class="fa fa-dashboard nav-icon"></i>
        <span class="nav-label">Dashboard</span>
      </a>
    </li>

    <!-- Data Pengguna -->
    <li class="nav-item <?php echo (strpos($this->uri->uri_string(), 'user') !== false && strpos($this->uri->uri_string(), 'user/edit/'.$this->session->userdata('ses_id')) === false) ? 'active' : '';?>">
      <a href="<?php echo base_url('user');?>">
        <i class="fa fa-users nav-icon"></i>
        <span class="nav-label">Data Pengguna</span>
      </a>
    </li>

    <!-- Data (submenu) -->
    <li class="nav-item <?php echo (strpos($this->uri->uri_string(), 'data') !== false) ? 'active open' : '';?>">
      <a href="#" class="submenu-toggle">
        <i class="fa fa-pencil-square nav-icon"></i>
        <span class="nav-label">Data</span>
        <i class="fa fa-angle-left nav-arrow"></i>
      </a>
      <ul class="nav-submenu">
        <li class="sub-item <?php echo ($this->uri->uri_string() == 'data' || strpos($this->uri->uri_string(), 'data/buku') !== false) ? 'active' : '';?>">
          <a href="<?php echo base_url('data');?>">
            <i class="fa fa-book nav-icon"></i>
            <span class="nav-label">Data Buku</span>
          </a>
        </li>
        <li class="sub-item <?php echo (strpos($this->uri->uri_string(), 'data/kategori') !== false) ? 'active' : '';?>">
          <a href="<?php echo base_url('data/kategori');?>">
            <i class="fa fa-tags nav-icon"></i>
            <span class="nav-label">Kategori</span>
          </a>
        </li>
        <li class="sub-item <?php echo (strpos($this->uri->uri_string(), 'data/rak') !== false) ? 'active' : '';?>">
          <a href="<?php echo base_url('data/rak');?>">
            <i class="fa fa-list nav-icon"></i>
            <span class="nav-label">Rak</span>
          </a>
        </li>
      </ul>
    </li>

    <!-- Transaksi (submenu) -->
    <li class="nav-item <?php echo (strpos($this->uri->uri_string(), 'transaksi') !== false) ? 'active open' : '';?>">
      <a href="#" class="submenu-toggle">
        <i class="fa fa-exchange nav-icon"></i>
        <span class="nav-label">Transaksi</span>
        <i class="fa fa-angle-left nav-arrow"></i>
      </a>
      <ul class="nav-submenu">
        <li class="sub-item <?php echo (strpos($this->uri->uri_string(), 'transaksi') !== false && strpos($this->uri->uri_string(), 'transaksi/kembali') === false && strpos($this->uri->uri_string(), 'transaksi/denda') === false) ? 'active' : '';?>">
          <a href="<?php echo base_url('transaksi');?>">
            <i class="fa fa-upload nav-icon"></i>
            <span class="nav-label">Peminjaman</span>
          </a>
        </li>
        <li class="sub-item <?php echo (strpos($this->uri->uri_string(), 'transaksi/kembali') !== false) ? 'active' : '';?>">
          <a href="<?php echo base_url('transaksi/kembali');?>">
            <i class="fa fa-download nav-icon"></i>
            <span class="nav-label">Pengembalian</span>
          </a>
        </li>
      </ul>
    </li>

    <!-- Denda -->
    <li class="nav-item <?php echo (strpos($this->uri->uri_string(), 'transaksi/denda') !== false) ? 'active' : '';?>">
      <a href="<?php echo base_url('transaksi/denda');?>">
        <i class="fa fa-money nav-icon"></i>
        <span class="nav-label">Denda</span>
      </a>
    </li>

    <!-- Leaderboard -->
    <li class="nav-item <?php echo (strpos($this->uri->uri_string(), 'leaderboard') !== false) ? 'active' : '';?>">
      <a href="<?php echo base_url('leaderboard');?>">
        <i class="fa fa-trophy nav-icon"></i>
        <span class="nav-label">Leaderboard</span>
      </a>
    </li>

    <!-- Laporan (submenu) -->
    <li class="nav-item <?php echo (strpos($this->uri->uri_string(), 'laporan') !== false) ? 'active open' : '';?>">
      <a href="#" class="submenu-toggle">
        <i class="fa fa-file-text nav-icon"></i>
        <span class="nav-label">Laporan</span>
        <i class="fa fa-angle-left nav-arrow"></i>
      </a>
      <ul class="nav-submenu">
        <li class="sub-item <?php echo (strpos($this->uri->uri_string(), 'laporan/peminjaman') !== false) ? 'active' : '';?>">
          <a href="<?php echo base_url('laporan/peminjaman');?>">
            <i class="fa fa-exchange nav-icon"></i>
            <span class="nav-label">Laporan Peminjaman</span>
          </a>
        </li>
        <li class="sub-item <?php echo (strpos($this->uri->uri_string(), 'laporan/buku') !== false) ? 'active' : '';?>">
          <a href="<?php echo base_url('laporan/buku');?>">
            <i class="fa fa-book nav-icon"></i>
            <span class="nav-label">Laporan Buku</span>
          </a>
        </li>
        <li class="sub-item <?php echo (strpos($this->uri->uri_string(), 'laporan/anggota') !== false) ? 'active' : '';?>">
          <a href="<?php echo base_url('laporan/anggota');?>">
            <i class="fa fa-users nav-icon"></i>
            <span class="nav-label">Laporan Anggota</span>
          </a>
        </li>
      </ul>
    </li>

    <li class="nav-section-label" style="margin-top:10px;">AKUN</li>

    <!-- Profil -->
    <li class="nav-item <?php echo (strpos($this->uri->uri_string(), 'user/edit/'.$this->session->userdata('ses_id')) !== false) ? 'active' : '';?>">
      <a href="<?php echo base_url('user/edit/'.$idbo);?>">
        <i class="fa fa-user-circle nav-icon"></i>
        <span class="nav-label">Profil Saya</span>
      </a>
    </li>

    <!-- Logout -->
    <li class="nav-item" style="margin-bottom: 20px;">
      <a href="<?php echo base_url('login/logout');?>" style="color: rgba(239,68,68,0.8);">
        <i class="fa fa-sign-out nav-icon" style="color: rgba(239,68,68,0.8);"></i>
        <span class="nav-label">Keluar</span>
      </a>
    </li>
  </ul>

  <!-- Collapse Button -->
  <button class="sidebar-collapse-btn" id="sidebarCollapseBtn" title="Toggle Sidebar">
    <i class="fa fa-chevron-left"></i>
  </button>
</nav>
<!-- ===================== END SIDEBAR ===================== -->

<!-- ===================== MAIN AREA ===================== -->
<div class="petugas-main" id="petugas-main">

  <!-- TOP NAVBAR -->
  <header class="petugas-topbar">
    <button class="topbar-toggle-btn" id="topbarToggle" title="Toggle Sidebar">
      <i class="fa fa-bars"></i>
    </button>

    <h1 class="topbar-title" style="font-size:18px;">
      <?php echo isset($title_web) ? $title_web : 'Dashboard';?>
    </h1>

    <div class="topbar-right">
      <!-- Notification Bell -->
      <?php
        $pending_pinjam = $this->db->query("
          SELECT DISTINCT p.pinjam_id, p.anggota_id, l.nama, p.tgl_pinjam, p.tgl_balik, p.status
          FROM tbl_pinjam p
          LEFT JOIN tbl_login l ON p.anggota_id = l.anggota_id
          WHERE p.status IN ('Menunggu Persetujuan', 'Menunggu Pengembalian')
          ORDER BY p.tgl_pinjam DESC
          LIMIT 10
        ")->result_array();
        $pending_count = count($pending_pinjam);
      ?>
      <div class="topbar-notif" id="notifDropdownWrap">
        <a href="#" class="topbar-notif-btn" id="notifToggle" title="Notifikasi">
          <i class="fa fa-bell"></i>
          <?php if($pending_count > 0):?>
            <span class="notif-badge"><?= $pending_count;?></span>
          <?php endif;?>
        </a>
        <div class="notif-dropdown" id="notifDropdown">
          <div class="notif-dropdown-header">
            <span><i class="fa fa-bell" style="margin-right:8px;"></i>Notifikasi</span>
            <?php if($pending_count > 0):?>
              <span class="badge"><?= $pending_count;?> Baru</span>
            <?php endif;?>
          </div>
          <div class="notif-list">
            <?php if($pending_count > 0):?>
              <?php foreach($pending_pinjam as $notif):?>
                <div class="notif-item">
                  <a href="<?= base_url('transaksi');?>">
                    <div class="notif-icon"><i class="fa fa-book"></i></div>
                    <div class="notif-content">
                      <div class="notif-title">
                        <?php if($notif['status'] == 'Menunggu Pengembalian'): ?>
                          <strong><?= htmlspecialchars($notif['nama']);?></strong> mengembalikan buku
                        <?php else: ?>
                          <strong><?= htmlspecialchars($notif['nama']);?></strong> meminjam buku
                        <?php endif; ?>
                      </div>
                      <div class="notif-time"><i class="fa fa-clock-o"></i> <?= date('d M Y', strtotime($notif['tgl_pinjam']));?></div>
                      <div class="notif-detail">No. Pinjam: <strong><?= $notif['pinjam_id'];?></strong></div>
                    </div>
                  </a>
                </div>
              <?php endforeach;?>
            <?php else:?>
              <div class="notif-empty">
                <i class="fa fa-bell-slash"></i>
                <p>Tidak ada notifikasi baru</p>
              </div>
            <?php endif;?>
          </div>
          <?php if($pending_count > 0):?>
            <div class="notif-footer">
              <a href="<?= base_url('transaksi');?>" class="btn btn-sm btn-primary btn-block" style="border-radius:8px;">
                <i class="fa fa-list"></i> Lihat Semua Peminjaman
              </a>
            </div>
          <?php endif;?>
        </div>
      </div>

      <!-- User Dropdown -->
      <div class="topbar-user" id="userDropdownWrap">
        <a href="#" class="topbar-user-btn" id="userDropdownToggle">
          <?php if(!empty($d->foto)): ?>
            <img src="<?php echo base_url('assets_style/image/'.$d->foto);?>" alt="<?php echo $d->nama;?>" class="topbar-user-avatar"
                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'30\' height=\'30\'%3E%3Ccircle cx=\'15\' cy=\'15\' r=\'15\' fill=\'%231e3c72\'/%3E%3Cpath fill=\'%23fff\' d=\'M15 8a4 4 0 1 1 0 8 4 4 0 0 1 0-8zm0 10c4 0 7 2 7 4v1H8v-1c0-2 3-4 7-4z\'/%3E%3C/svg%3E'">
          <?php else: ?>
            <i class="fa fa-user-circle" style="font-size:22px;"></i>
          <?php endif; ?>
          <span class="topbar-user-name"><?php echo $d->nama;?></span>
          <i class="fa fa-angle-down"></i>
        </a>
        <div class="user-dropdown-menu" id="userDropdownMenu">
          <a href="<?php echo base_url('user/edit/'.$idbo);?>">
            <i class="fa fa-user"></i> Profil Saya
          </a>
          <div class="user-dropdown-divider"></div>
          <a href="<?php echo base_url('login/logout');?>" class="danger">
            <i class="fa fa-sign-out"></i> Keluar
          </a>
        </div>
      </div>
    </div>
  </header>
  <!-- END TOP NAVBAR -->

  <!-- Content Area -->
  <div class="petugas-content-area">
