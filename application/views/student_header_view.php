<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<!DOCTYPE html>
<html>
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
  
  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Custom Student CSS -->
  <link rel="stylesheet" href="<?php echo base_url();?>assets_style/student_style.css">
  <link rel="stylesheet" href="<?php echo base_url();?>assets_style/dashboard_landing.css">
  <!-- jQuery 3 -->
  <script src="<?php echo base_url();?>assets_style/assets/bower_components/jquery/dist/jquery.min.js"></script>
</head>
<body class="student-layout">
  <!-- Style untuk Navbar Modern (Landing Page Style) -->
  <style>
    :root {
      --primary: #2563eb;
      --primary-dark: #1d4ed8;
      --secondary: #f59e0b;
      --accent-green: #10b981;
      --dark: #1e293b;
      --gray: #64748b;
      --light-bg: #f8fafc;
      --white: #ffffff;
      --shadow: 0 4px 24px rgba(37,99,235,0.10);
      --radius: 18px;
    }
    body.student-layout { padding-top: 75px; background: var(--light-bg); font-family: 'Poppins', sans-serif; }
    .navbar-modern {
      background: var(--white);
      box-shadow: 0 2px 16px rgba(0,0,0,0.07);
      position: fixed; top: 0; left: 0; right: 0; z-index: 1030;
      padding: 0.5rem 0;
    }
    .navbar-modern .container-fluid {
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 2rem; max-width: 1300px; margin: 0 auto;
    }
    .nav-brand-modern { display: flex; align-items: center; gap: 10px; text-decoration: none !important; }
    .nav-brand-modern img { height: 44px; border-radius: 8px; }
    .nav-brand-modern .name { font-weight: 800; color: var(--primary); font-size: 1.1rem; font-family: 'Nunito', sans-serif; line-height: 1.2; margin:0;}
    .nav-brand-modern .sub { font-size: 0.75rem; color: var(--gray); margin:0;}
    
    .nav-links-modern { display: flex; align-items: center; gap: 0.3rem; list-style: none; margin: 0; padding: 0; }
    .nav-links-modern > li > a { 
      padding: 0.5rem 0.9rem; color: var(--dark); font-size: 0.93rem; font-weight: 600; 
      text-decoration: none !important; border-radius: 8px; transition: all 0.2s; 
      display:flex; align-items:center; gap:6px;
    }
    .nav-links-modern > li > a:hover, .nav-links-modern > li.active > a { color: var(--primary); background: #eff6ff; }
    
    .nav-links-modern .dropdown-menu { 
      border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
      border-radius: 12px; padding: 0.5rem; margin-top: 8px;
      min-width: 220px;
    }
    .nav-links-modern .dropdown-menu::before {
      content: '';
      position: absolute;
      top: -12px;
      left: 0;
      right: 0;
      height: 12px;
      background: transparent;
    }
    .nav-links-modern .dropdown-menu > li > a { 
      padding: 0.6rem 1rem; border-radius: 8px; font-size: 0.9rem; 
      color: var(--dark); font-weight:500; display:flex; align-items:center; gap:8px;
    }
    .nav-links-modern .dropdown-menu > li > a:hover { background: #eff6ff; color: var(--primary); }
    .nav-links-modern .user-avatar { width:34px; height:34px; border-radius:50%; object-fit:cover; border:2px solid var(--primary); }
    
    @media (max-width: 768px) {
      .nav-links-modern { display: none; } /* Mobile toggle implementation can be added if needed */
      .navbar-modern .container-fluid { padding: 0 1rem; }
    }
  </style>

  <!-- Navbar Modern -->
  <nav class="navbar-modern">
    <div class="container-fluid">
      <!-- Brand -->
      <a href="<?php echo base_url('dashboard');?>" class="nav-brand-modern">
        <img src="<?php echo base_url('assets_style/image/logosmp.png');?>" alt="Logo">
        <div>
          <h3 class="name">PERPUSTAKAAN</h3>
          <p class="sub">SMPN 3 Raja Desa</p>
        </div>
      </a>

      <!-- Links -->
      <ul class="nav-links-modern">
        <li class="<?php echo ($this->uri->uri_string() == 'dashboard' || $this->uri->uri_string() == '') ? 'active' : '';?>">
          <a href="<?php echo base_url('dashboard');?>"><i class="fa fa-home"></i> Beranda</a>
        </li>
        
        <li class="dropdown <?php echo (strpos($this->uri->uri_string(), 'informasi') !== false) ? 'active' : '';?>">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-info-circle"></i> Informasi <i class="fa fa-angle-down"></i></a>
          <ul class="dropdown-menu">
            <li><a href="<?php echo base_url('informasi/tata_tertib');?>"><i class="fa fa-file-text-o"></i> Tata Tertib</a></li>
            <li><a href="<?php echo base_url('informasi/sanksi');?>"><i class="fa fa-exclamation-triangle"></i> Sanksi</a></li>
          </ul>
        </li>

        <li class="dropdown <?php echo (strpos($this->uri->uri_string(), 'transaksi') !== false || strpos($this->uri->uri_string(), 'digital') !== false || strpos($this->uri->uri_string(), 'leaderboard') !== false) ? 'active' : '';?>">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-th-list"></i> Layanan <i class="fa fa-angle-down"></i></a>
          <ul class="dropdown-menu">
            <li><a href="<?php echo base_url('digital');?>"><i class="fa fa-search"></i> Pencarian Buku</a></li>
            <li><a href="<?php echo base_url('leaderboard');?>"><i class="fa fa-trophy"></i> Leaderboard</a></li>
            <li><a href="<?php echo base_url('transaksi/riwayat');?>"><i class="fa fa-history"></i> Riwayat Peminjaman</a></li>
            <li class="divider"></li>
            <li><a href="<?php echo base_url('user/detail/'.$this->session->userdata('ses_id'));?>" target="_blank"><i class="fa fa-print"></i> Cetak Kartu Anggota</a></li>
          </ul>
        </li>

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="padding-right:0;">
            <?php $d = $this->db->query("SELECT * FROM tbl_login WHERE id_login = '$idbo'")->row(); ?>
            <img src="<?php echo base_url('assets_style/image/'.(!empty($d->foto) ? $d->foto : 'user_default.png'));?>" alt="User" class="user-avatar" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'24\' height=\'24\'%3E%3Ccircle cx=\'12\' cy=\'12\' r=\'12\' fill=\'%23ccc\'/%3E%3C/svg%3E'">
            <span><?php echo $d->nama;?></span>
            <i class="fa fa-angle-down"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-right">
            <li><a href="<?php echo base_url('user/edit/'.$idbo);?>"><i class="fa fa-user-circle-o"></i> Profil Saya</a></li>
            <li class="divider"></li>
            <li><a href="<?php echo base_url('login/logout');?>"><i class="fa fa-sign-out"></i> Keluar</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Main Content Wrapper -->
  <div class="student-content-wrapper">

