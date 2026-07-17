<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $title_web;?></title>
  <link rel="stylesheet" href="<?php echo base_url('assets_style/assets/bower_components/font-awesome/css/font-awesome.min.css');?>">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Poppins', sans-serif; color: var(--dark); background: var(--light-bg); font-size: 1rem; display: flex; flex-direction: column; min-height: 100vh; }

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

    @media(max-width:768px) {
      .nav-links { display: none; flex-direction: column; position: absolute; top: 100%; left: 0; right: 0; background: #fff; padding: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-top: 1px solid #e2e8f0; }
      .nav-links.open { display: flex; }
      .nav-toggle { display: block; }
    }

    /* ===== BANNER HEADER ===== */
    .login-banner {
      background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
      padding: 140px 0 60px; /* space for navbar */
      text-align: center;
      color: #fff;
      position: relative;
    }
    .login-banner::after {
      content: ''; position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
      pointer-events: none;
    }
    .login-banner-title {
      font-family: 'Nunito', sans-serif;
      font-size: 2.2rem;
      font-weight: 800;
      position: relative; z-index: 2;
    }

    /* ===== LOGIN CONTENT ===== */
    .login-wrapper {
      flex: 1;
      max-width: 800px;
      margin: -30px auto 40px;
      position: relative;
      z-index: 10;
      width: 100%;
      padding: 0 1.5rem;
    }
    .login-card {
      position: relative;
      z-index: 20;
      background: var(--white);
      border-radius: var(--radius);
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      padding: 3rem;
    }
    
    .login-header h2 {
      font-family: 'Nunito', sans-serif;
      font-size: 1.8rem;
      color: var(--dark);
      margin-bottom: 0.5rem;
      border-bottom: 1px solid #e2e8f0;
      padding-bottom: 1.5rem;
    }
    .login-desc {
      color: var(--dark);
      font-size: 0.95rem;
      margin-top: 1.5rem;
      margin-bottom: 2rem;
      line-height: 1.6;
    }

    .form-group {
      margin-bottom: 1.5rem;
    }
    .form-group label {
      display: block;
      font-weight: 700;
      font-size: 0.95rem;
      color: var(--dark);
      margin-bottom: 0.5rem;
    }
    .form-control {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1.5px solid #cbd5e1;
      border-radius: 8px;
      font-family: 'Poppins', sans-serif;
      font-size: 0.95rem;
      color: var(--dark);
      transition: all 0.2s;
    }
    .form-control:focus {
      border-color: var(--primary);
      outline: none;
      box-shadow: 0 0 0 4px rgba(37,99,235,0.1);
    }
    
    .btn-submit {
      background: #3b82f6;
      color: var(--white);
      font-weight: 600;
      font-size: 1rem;
      font-family: 'Poppins', sans-serif;
      border: none;
      border-radius: 8px;
      padding: 0.75rem 2rem;
      cursor: pointer;
      transition: all 0.2s;
      margin-top: 1rem;
    }
    .btn-submit:hover {
      background: var(--primary-dark);
      transform: translateY(-1px);
    }

    #notifikasi .alert {
      background: #fee2e2;
      border: 1px solid #f87171;
      color: #b91c1c;
      padding: 1rem;
      border-radius: 10px;
      margin-bottom: 1.5rem;
      font-size: 0.9rem;
    }
    
    /* ===== FOOTER ===== */
    .footer {
      background: var(--primary-dark);
      color: #fff;
      text-align: center;
      padding: 1.5rem;
      font-size: 0.9rem;
      margin-top: auto;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="container">
    <a class="navbar-brand" href="<?php echo base_url(); ?>">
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
      <li><a href="<?php echo (isset($_SERVER['HTTP_PORT']) && $_SERVER['HTTP_PORT'] == '8080') ? 'http://localhost:8080/perpus_/digital' : base_url('digital'); ?>">Digital</a></li>
      <li><a href="<?php echo base_url('login'); ?>" class="active">Area Anggota</a></li>
      <li><a href="<?php echo base_url('login'); ?>" class="btn-login">Masuk</a></li>
    </ul>
  </div>
</nav>

<!-- BANNER -->
<div class="login-banner">
  <div class="login-banner-title">Login Perpustakaan</div>
</div>

<!-- CONTENT -->
<div class="login-wrapper">
  <div class="login-card">
    <div class="login-header">
      <h2>Masuk Anggota Perpustakaan</h2>
    </div>
    <div class="login-desc">
      Masukan ID anggota serta kata sandi yang diberikan oleh administrator sistem perpustakaan. Jika Anda anggota perpustakaan namun belum memiliki kata sandi, hubungi staf perpustakaan.
    </div>
    
    <div id="tampilalert">
      <?php if($this->session->flashdata('pesan')): ?>
        <div id="notifikasi"><?php echo $this->session->flashdata('pesan'); ?></div>
      <?php endif; ?>
    </div>
    
    <form action="<?= base_url('login/auth');?>" method="POST">
      <div class="form-group">
        <label>ID Anggota</label>
        <input type="text" class="form-control" placeholder="Enter member ID" id="user" name="user" required="required" autocomplete="off">
      </div>
      <div class="form-group">
        <label>Kata Sandi</label>
        <input type="password" class="form-control" placeholder="Enter password" id="pass" name="pass" required="required" autocomplete="off">
        <a href="#" onclick="openForgotModal(event)" style="display:inline-block; margin-top:8px; color:var(--primary); font-weight:600; font-size:0.88rem; text-decoration:none;">Lupa Kata Sandi?</a>
      </div>
      <button type="submit" id="loding" class="btn-submit">
        Masuk
      </button>
      <div id="loadingcuy" style="display:inline-block; margin-left:10px;"></div>
    </form>
  </div>
</div>

<!-- FOOTER -->
<footer class="footer">
  &copy; <?php echo date("Y");?> Perpustakaan SMPN 3 Rajadesa, Ciamis.
</footer>

<!-- ===== MODAL LUPA PASSWORD ===== -->
<div id="forgotPasswordOverlay" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.72); z-index:9999; align-items:center; justify-content:center; padding:1rem; backdrop-filter:blur(4px);" onclick="if(event.target===this)closeForgotModal()">
  <div style="background:#fff; border-radius:20px; padding:2rem; max-width:480px; width:100%; position:relative; box-shadow:0 24px 64px rgba(0,0,0,0.2); animation:slideUpForgotModal 0.35s ease;">
    <style>@keyframes slideUpForgotModal{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}</style>
    <button onclick="closeForgotModal()" style="position:absolute;top:1rem;right:1rem;background:#f1f5f9;border:none;width:36px;height:36px;border-radius:50%;cursor:pointer;font-size:1.1rem;color:#64748b;display:flex;align-items:center;justify-content:center;">✕</button>
    
    <div style="text-align:center;margin-bottom:1.5rem;">
      <div style="width:60px;height:60px;background:linear-gradient(135deg,#e11d48,#be123c);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.8rem;color:#fff;">🔑</div>
      <h3 style="font-family:'Nunito',sans-serif;font-size:1.4rem;font-weight:900;color:#1e293b;margin-bottom:0.3rem;">Lupa Kata Sandi?</h3>
      <p style="color:#64748b;font-size:0.92rem;">Atur ulang kata sandi dengan mencocokkan email terdaftar</p>
    </div>

    <div id="forgotAlert" style="display:none;margin-bottom:1rem;"></div>

    <form id="formResetPassword" onsubmit="submitResetPassword(event)">
      <!-- ID Anggota -->
      <div style="margin-bottom:1rem;">
        <label style="display:block;font-size:0.82rem;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:0.4rem;">ID Anggota / Username *</label>
        <input type="text" id="resetUser" required style="width:100%;border:1.5px solid #e2e8f0;border-radius:8px;padding:0.65rem 0.9rem;font-family:'Poppins',sans-serif;font-size:0.92rem;color:#1e293b;outline:none;" placeholder="Masukkan ID Anggota Anda">
      </div>

      <!-- Email -->
      <div style="margin-bottom:1rem;">
        <label style="display:block;font-size:0.82rem;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:0.4rem;">Alamat Email Terdaftar *</label>
        <input type="email" id="resetEmail" required style="width:100%;border:1.5px solid #e2e8f0;border-radius:8px;padding:0.65rem 0.9rem;font-family:'Poppins',sans-serif;font-size:0.92rem;color:#1e293b;outline:none;" placeholder="email@contoh.com">
      </div>

      <!-- Kata Sandi Baru -->
      <div style="margin-bottom:1rem;">
        <label style="display:block;font-size:0.82rem;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:0.4rem;">Kata Sandi Baru *</label>
        <input type="password" id="resetNewPass" required style="width:100%;border:1.5px solid #e2e8f0;border-radius:8px;padding:0.65rem 0.9rem;font-family:'Poppins',sans-serif;font-size:0.92rem;color:#1e293b;outline:none;" placeholder="Masukkan kata sandi baru">
      </div>

      <!-- Konfirmasi Kata Sandi Baru -->
      <div style="margin-bottom:1.2rem;">
        <label style="display:block;font-size:0.82rem;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:0.4rem;">Konfirmasi Kata Sandi Baru *</label>
        <input type="password" id="resetConfPass" required style="width:100%;border:1.5px solid #e2e8f0;border-radius:8px;padding:0.65rem 0.9rem;font-family:'Poppins',sans-serif;font-size:0.92rem;color:#1e293b;outline:none;" placeholder="Ulangi kata sandi baru">
      </div>

      <button type="submit" id="btnSubmitReset" style="width:100%;background:linear-gradient(135deg,#e11d48,#be123c);color:#fff;border:none;border-radius:10px;padding:0.75rem;font-size:0.97rem;font-weight:700;cursor:pointer;font-family:'Poppins',sans-serif;transition:all 0.2s;">
        <i class="fa fa-key" style="margin-right:6px;"></i> Atur Ulang Kata Sandi
      </button>
    </form>
    
    <div style="margin-top:1.2rem; text-align:center; border-top:1px solid #f1f5f9; padding-top:1rem;">
      <p style="color:#64748b;font-size:0.82rem;">Mengalami kendala lain? <br>
      <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Perpustakaan,%20saya%20lupa%20password%20akun%20saya" target="_blank" style="color:#10b981; font-weight:700; text-decoration:none;"><i class="fa fa-whatsapp"></i> Hubungi Staf Pustakawan</a></p>
    </div>
  </div>
</div>

<!-- jQuery 3 -->
<script src="<?php echo base_url('assets_style/assets/bower_components/jquery/dist/jquery.min.js');?>"></script>

<script>
function openForgotModal(e) {
  e.preventDefault();
  document.getElementById('forgotPasswordOverlay').style.display = 'flex';
  document.body.style.overflow = 'hidden';
}

function closeForgotModal() {
  document.getElementById('forgotPasswordOverlay').style.display = 'none';
  document.body.style.overflow = '';
  document.getElementById('forgotAlert').style.display = 'none';
  document.getElementById('formResetPassword').reset();
}

function submitResetPassword(e) {
  e.preventDefault();
  var user = document.getElementById('resetUser').value;
  var email = document.getElementById('resetEmail').value;
  var newPass = document.getElementById('resetNewPass').value;
  var confPass = document.getElementById('resetConfPass').value;
  var alertDiv = document.getElementById('forgotAlert');

  if(newPass !== confPass) {
    alertDiv.style.display = 'block';
    alertDiv.innerHTML = '<div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:0.6rem 0.8rem;border-radius:8px;font-size:0.85rem;"><i class="fa fa-exclamation-circle"></i> Konfirmasi kata sandi tidak cocok.</div>';
    return;
  }

  var btn = document.getElementById('btnSubmitReset');
  btn.disabled = true;
  btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses...';
  alertDiv.style.display = 'none';

  $.ajax({
    type: 'POST',
    url: '<?php echo base_url("login/reset_password"); ?>',
    data: { user: user, email: email, new_pass: newPass, conf_pass: confPass },
    dataType: 'json',
    success: function(res) {
      if(res.status === 'success') {
        alertDiv.style.display = 'block';
        alertDiv.innerHTML = '<div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#16a34a;padding:0.6rem 0.8rem;border-radius:8px;font-size:0.85rem;"><i class="fa fa-check-circle"></i> ' + res.message + '</div>';
        setTimeout(function(){ closeForgotModal(); }, 3000);
      } else {
        alertDiv.style.display = 'block';
        alertDiv.innerHTML = '<div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:0.6rem 0.8rem;border-radius:8px;font-size:0.85rem;"><i class="fa fa-exclamation-circle"></i> ' + res.message + '</div>';
      }
    },
    error: function() {
      alertDiv.style.display = 'block';
      alertDiv.innerHTML = '<div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:0.6rem 0.8rem;border-radius:8px;font-size:0.85rem;"><i class="fa fa-exclamation-circle"></i> Terjadi kesalahan koneksi. Silakan coba lagi.</div>';
    },
    complete: function() {
      btn.disabled = false;
      btn.innerHTML = '<i class="fa fa-key" style="margin-right:6px;"></i> Atur Ulang Kata Sandi';
    }
  });
}
</script>
</body>
</html>
