<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo isset($title_web) ? $title_web : 'Perpustakaan SMPN 3 Raja Desa'; ?></title>
  <link rel="stylesheet" href="<?php echo base_url('assets_style/assets/bower_components/font-awesome/css/font-awesome.min.css'); ?>">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

    /* ===== HERO ===== */
    .hero {
      background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 60%, #3b82f6 100%);
      min-height: 92vh;
      display: flex; align-items: center;
      padding: 100px 0 60px;
      position: relative; overflow: hidden;
    }
    .hero::before {
      content: '';
      position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .hero-blob {
      position: absolute; right: -80px; top: 50%; transform: translateY(-50%);
      width: 480px; height: 480px;
      background: rgba(255,255,255,0.06);
      border-radius: 50%;
      pointer-events: none;
    }
    .hero-blob2 {
      position: absolute; right: 60px; top: 50%; transform: translateY(-60%);
      width: 320px; height: 320px;
      background: rgba(255,255,255,0.05);
      border-radius: 50%;
    }
    .hero-inner { display: flex; align-items: center; gap: 3rem; max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; position: relative; z-index: 1; }
    .hero-text { flex: 1; color: #fff; }
    .hero-badge { display: inline-block; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25); color: #fff; border-radius: 50px; padding: 0.3rem 1rem; font-size: 0.95rem; font-weight: 600; margin-bottom: 1.2rem; backdrop-filter: blur(8px); }
    .hero-title { font-family: 'Nunito', sans-serif; font-size: 3rem; font-weight: 900; line-height: 1.2; margin-bottom: 0.8rem; }
    .hero-subtitle { font-size: 1.9rem; font-weight: 700; color: rgba(255,255,255,0.85); margin-bottom: 0.5rem; }
    .hero-npp { font-size: 1rem; color: rgba(255,255,255,0.6); margin-bottom: 1.5rem; }
    .hero-btn { display: inline-block; background: var(--secondary); color: var(--dark); font-weight: 700; border-radius: 12px; padding: 0.8rem 2.2rem; text-decoration: none; font-size: 1.05rem; transition: all 0.2s; box-shadow: 0 4px 20px rgba(245,158,11,0.4); }
    .hero-btn:hover { background: #d97706; transform: translateY(-2px); box-shadow: 0 8px 28px rgba(245,158,11,0.5); color: #fff; }
    .hero-image { flex: 0 0 380px; display: flex; justify-content: center; }
    .hero-image img { max-width: 100%; height: 320px; object-fit: contain; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3)); animation: float 4s ease-in-out infinite; }
    .reveal { opacity: 0; transform: translateY(30px); transition: opacity 0.8s ease, transform 0.8s ease; }
    .reveal.visible { opacity: 1; transform: translateY(0); }
    .reveal.delay-1 { transition-delay: 0.15s; }
    .reveal.delay-2 { transition-delay: 0.3s; }
    .reveal.delay-3 { transition-delay: 0.45s; }
    @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-14px)} }

    /* ===== PARTNER ===== */
    .section-partner { padding: 2.5rem 0; background: var(--white); border-bottom: 1px solid #f1f5f9; }
    .partner-label { text-align: center; font-size: 0.9rem; color: var(--gray); font-weight: 600; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 1.2rem; }
    .partner-logos { display: flex; align-items: center; justify-content: center; gap: 2.5rem; flex-wrap: wrap; }
    .partner-logo { height: 48px; width: 80px; background: #f1f5f9; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--gray); font-weight: 700; font-size: 0.9rem; text-align: center; padding: 0.5rem; opacity: 0.7; transition: opacity 0.2s; }
    .partner-logo:hover { opacity: 1; }
    .partner-dots { display: flex; justify-content: center; gap: 6px; margin-top: 1rem; }
    .partner-dots span { width: 8px; height: 8px; border-radius: 50%; background: #cbd5e1; }
    .partner-dots span.active { background: var(--primary); }

    /* ===== ABOUT ===== */
    .section { padding: 5rem 0; }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
    .section-label { font-size: 0.88rem; font-weight: 700; letter-spacing: 2.5px; text-transform: uppercase; color: var(--primary); margin-bottom: 0.5rem; }
    .section-title { font-family: 'Nunito', sans-serif; font-size: 2.4rem; font-weight: 800; color: var(--dark); margin-bottom: 1rem; line-height: 1.3; }
    .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3.5rem; align-items: center; }
    .about-image { border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow); }
    .about-image img { width: 100%; height: 320px; object-fit: cover; display: block; }
    .about-text p { color: var(--gray); line-height: 1.8; font-size: 0.97rem; margin-bottom: 0.8rem; }
    .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-top: 2rem; }
    .stat-box { background: #f8fafc; border-radius: 14px; padding: 1rem; text-align: center; border: 1px solid #e2e8f0; }
    .stat-num { font-family: 'Nunito', sans-serif; font-size: 1.9rem; font-weight: 900; color: var(--primary); line-height: 1; }
    .stat-num.green { color: var(--accent-green); }
    .stat-num.orange { color: var(--secondary); }
    .stat-num.purple { color: var(--accent-purple); }
    .stat-label { font-size: 0.88rem; color: var(--gray); font-weight: 600; margin-top: 4px; }

    /* ===== VIDEO PROFIL ===== */
    .section-video { background: var(--light-bg); }
    .video-label { text-align: center; font-size: 0.88rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--primary); margin-bottom: 0.5rem; }
    .video-title { text-align: center; font-family: 'Nunito', sans-serif; font-size: 2.2rem; font-weight: 800; margin-bottom: 2rem; }
    .video-wrapper { position: relative; border-radius: var(--radius); overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.15); max-width: 800px; margin: 0 auto; background: #1e293b; }
    .video-thumb { width: 100%; height: 380px; object-fit: cover; display: block; opacity: 0.7; }
    .video-overlay { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; }
    .video-label-top { background: var(--primary); color: #fff; font-size: 0.88rem; font-weight: 700; padding: 0.25rem 0.8rem; border-radius: 20px; margin-bottom: 1rem; letter-spacing: 1px; }
    .play-btn { width: 72px; height: 72px; background: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 8px 30px rgba(0,0,0,0.25); transition: transform 0.2s; text-decoration: none; }
    .play-btn:hover { transform: scale(1.1); }
    .play-btn i { color: var(--primary); font-size: 1.8rem; margin-left: 4px; }
    .yt-tag { margin-top: 1rem; background: rgba(0,0,0,0.6); color: #fff; font-size: 0.75rem; padding: 0.3rem 0.8rem; border-radius: 20px; display: flex; align-items: center; gap: 6px; }
    .yt-tag i { color: #ff0000; }

    /* ===== LAYANAN ===== */
    .layanan-title { text-align: center; }
    .layanan-label { text-align: center; }
    .services-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 2.5rem; }
    .service-card {
      border-radius: var(--radius); padding: 1.8rem;
      border: 1px solid #e2e8f0;
      background: var(--white);
      transition: all 0.3s;
      cursor: pointer;
      position: relative; overflow: hidden;
    }
    .service-card::before { content: ''; position: absolute; inset: 0; opacity: 0; transition: opacity 0.3s; }
    .service-card:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(0,0,0,0.1); border-color: transparent; }
    .service-card:hover::before { opacity: 1; }
    .service-card.blue { border-top: 4px solid var(--primary); }
    .service-card.green { border-top: 4px solid var(--accent-green); }
    .service-card.purple { border-top: 4px solid var(--accent-purple); }
    .service-card.orange { border-top: 4px solid var(--secondary); }
    .service-card.pink { border-top: 4px solid var(--accent-pink); }
    .service-card.teal { border-top: 4px solid #14b8a6; }
    .service-icon-wrap { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; font-size: 1.4rem; }
    .service-icon-wrap.blue { background: #eff6ff; color: var(--primary); }
    .service-icon-wrap.green { background: #f0fdf4; color: var(--accent-green); }
    .service-icon-wrap.purple { background: #faf5ff; color: var(--accent-purple); }
    .service-icon-wrap.orange { background: #fffbeb; color: var(--secondary); }
    .service-icon-wrap.pink { background: #fdf2f8; color: var(--accent-pink); }
    .service-icon-wrap.teal { background: #f0fdfa; color: #14b8a6; }
    .service-card h4 { font-family: 'Nunito', sans-serif; font-size: 1.2rem; font-weight: 800; margin-bottom: 0.5rem; }
    .service-card p { font-size: 0.97rem; color: var(--gray); line-height: 1.6; margin: 0; }
    .service-link { display: inline-block; font-size: 0.93rem; font-weight: 700; color: var(--primary); margin-top: 0.8rem; text-decoration: none; }
    .service-link:hover { color: var(--primary-dark); }

    /* ===== STRUKTUR ===== */
    .section-struktur { background: var(--light-bg); }
    .struktur-title { text-align: center; }
    .org-chart { max-width: 700px; margin: 2.5rem auto 0; }
    .org-top { display: flex; justify-content: center; margin-bottom: 1rem; }
    .org-box { background: var(--white); border: 2px solid var(--primary); border-radius: 12px; padding: 0.7rem 1.5rem; text-align: center; font-weight: 700; font-size: 1rem; color: var(--primary); box-shadow: var(--shadow); min-width: 160px; position: relative; }
    .org-box.kepala { background: var(--primary); color: #fff; border-color: var(--primary-dark); }
    .org-line { width: 2px; height: 30px; background: var(--primary); margin: 0 auto; }
    .org-mid { display: flex; justify-content: center; gap: 2rem; }
    .org-branch { display: flex; flex-direction: column; align-items: center; }
    .org-branch-line { width: 2px; height: 28px; background: #94a3b8; }
    .org-box.secondary { border-color: var(--accent-green); color: var(--accent-green); font-size: 0.93rem; min-width: 130px; }
    .org-box.tertiary { border-color: #94a3b8; color: var(--gray); font-size: 0.88rem; min-width: 120px; background: #f8fafc; }
    .org-divider { display: flex; align-items: center; gap: 1rem; margin: 1rem 0; color: #94a3b8; }
    .org-divider::before,.org-divider::after { content: ''; flex: 1; height: 1px; background: #e2e8f0; }
    .org-bottom { display: flex; justify-content: center; gap: 2rem; margin-top: 0.5rem; }

    /* ===== PETUGAS ===== */
    .petugas-label { text-align: center; }
    .petugas-title { text-align: center; }
    .petugas-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); justify-content: center; gap: 1.5rem; margin-top: 2.5rem; }
    .petugas-card { border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow); transition: transform 0.3s; background: var(--white); }
    .petugas-card:hover { transform: translateY(-6px); }
    .petugas-img { width: 100%; height: 200px; object-fit: cover; display: block; background: #e2e8f0; }
    .petugas-info { padding: 1rem; text-align: center; }
    .petugas-name { font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 1.1rem; margin-bottom: 0.25rem; }
    .petugas-role { font-size: 0.88rem; color: var(--gray); }
    .petugas-badge { display: inline-block; background: #eff6ff; color: var(--primary); font-size: 0.82rem; font-weight: 600; padding: 0.15rem 0.6rem; border-radius: 20px; margin-top: 0.4rem; }

    /* ===== KONTAK ===== */
    .section-kontak { background: var(--light-bg); }
    .kontak-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start; }
    .kontak-info-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem; }
    .kontak-card { background: var(--white); border-radius: 14px; padding: 1.2rem; box-shadow: var(--shadow); }
    .kontak-card-icon { width: 40px; height: 40px; border-radius: 10px; background: #eff6ff; color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1rem; margin-bottom: 0.7rem; }
    .kontak-card-icon.green { background: #f0fdf4; color: var(--accent-green); }
    .kontak-card-icon.orange { background: #fffbeb; color: var(--secondary); }
    .kontak-card h6 { font-weight: 700; font-size: 0.97rem; margin-bottom: 0.2rem; }
    .kontak-card p { font-size: 0.9rem; color: var(--gray); margin: 0; line-height: 1.5; }
    .kontak-map { border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow); }
    .kontak-map iframe { display: block; width: 100%; height: 280px; border: 0; }
    .jam-ops { background: var(--white); border-radius: 14px; padding: 1rem 1.2rem; box-shadow: var(--shadow); margin-top: 1rem; }
    .jam-ops h6 { font-weight: 700; font-size: 0.97rem; margin-bottom: 0.6rem; }
    .jam-row { display: flex; justify-content: space-between; font-size: 0.9rem; color: var(--gray); padding: 0.25rem 0; border-bottom: 1px solid #f1f5f9; }
    .jam-row:last-child { border: none; }

    /* ===== SARAN FORM ===== */
    .saran-box { background: var(--white); border-radius: var(--radius); padding: 2rem; box-shadow: var(--shadow); }
    .saran-box h4 { font-family: 'Nunito', sans-serif; font-weight: 800; font-size: 1.35rem; margin-bottom: 0.3rem; }
    .saran-box p { font-size: 0.97rem; color: var(--gray); margin-bottom: 1.2rem; }
    .form-group { margin-bottom: 1rem; }
    .form-label { font-size: 0.92rem; font-weight: 600; color: var(--dark); margin-bottom: 0.3rem; display: block; }
    .form-control { width: 100%; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 0.6rem 0.9rem; font-size: 0.97rem; font-family: 'Poppins', sans-serif; outline: none; transition: border-color 0.2s; color: var(--dark); }
    .form-control:focus { border-color: var(--primary); }
    textarea.form-control { resize: vertical; min-height: 80px; }
    .radio-group { display: flex; flex-wrap: wrap; gap: 0.6rem; margin-top: 0.3rem; }
    .radio-item { display: flex; align-items: center; gap: 5px; font-size: 0.93rem; color: var(--dark); cursor: pointer; }
    .radio-item input { accent-color: var(--primary); }
    .checkbox-group { display: flex; flex-direction: column; gap: 0.4rem; }
    .checkbox-item { display: flex; align-items: center; gap: 6px; font-size: 0.93rem; color: var(--dark); cursor: pointer; }
    .checkbox-item input { accent-color: var(--primary); }
    .btn-submit { width: 100%; background: var(--primary); color: #fff; border: none; border-radius: 10px; padding: 0.75rem; font-weight: 700; font-size: 1rem; cursor: pointer; transition: all 0.2s; font-family: 'Poppins', sans-serif; margin-top: 0.5rem; }
    .btn-submit:hover { background: var(--primary-dark); transform: translateY(-1px); }

    /* ===== FOOTER ===== */
    footer { background: var(--dark); color: rgba(255,255,255,0.7); padding: 3rem 0 1.5rem; }
    .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 2rem; margin-bottom: 2rem; }
    .footer-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 1rem; }
    .footer-brand-logo { width: 40px; height: 40px; background: var(--primary); border-radius: 10px; display: flex; align-items: center; justify-content: center; }
    .footer-brand-logo i { color: #fff; font-size: 1.1rem; }
    .footer-brand-name { font-family: 'Nunito', sans-serif; font-weight: 800; color: #fff; font-size: 1.05rem; line-height: 1.3; }
    .footer-desc { font-size: 0.93rem; line-height: 1.7; margin-bottom: 1rem; }
    .footer-social { display: flex; gap: 0.6rem; }
    .social-btn { width: 34px; height: 34px; border-radius: 8px; background: rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.9rem; transition: all 0.2s; }
    .social-btn:hover { background: var(--primary); color: #fff; }
    .footer-col h6 { color: #fff; font-weight: 700; font-size: 0.97rem; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 1px; }
    .footer-links { list-style: none; }
    .footer-links li { margin-bottom: 0.5rem; }
    .footer-links a { color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.93rem; transition: color 0.2s; }
    .footer-links a:hover { color: #fff; }
    .footer-contact li { font-size: 0.93rem; display: flex; gap: 8px; margin-bottom: 0.7rem; align-items: flex-start; }
    .footer-contact i { color: var(--primary); margin-top: 2px; width: 14px; }
    .footer-bottom { border-top: 1px solid rgba(255,255,255,0.08); padding-top: 1.2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; }
    .footer-bottom p { font-size: 0.88rem; }
    .footer-bottom-links { display: flex; gap: 1rem; }
    .footer-bottom-links a { color: rgba(255,255,255,0.5); font-size: 0.88rem; text-decoration: none; }
    .footer-bottom-links a:hover { color: #fff; }

    /* ===== BG LIGHT ===== */
    .bg-light-section { background: var(--light-bg); }

    /* ===== RESPONSIVE ===== */
    @media(max-width:992px) {
      .about-grid,.kontak-grid,.footer-grid { grid-template-columns: 1fr; }
      .services-grid { grid-template-columns: repeat(2, 1fr); }
      .petugas-grid { grid-template-columns: repeat(2, 1fr); }
      .stats-row { grid-template-columns: repeat(2, 1fr); }
      .hero-image { display: none; }
      .footer-grid { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width:768px) {
      .nav-links { display: none; flex-direction: column; position: absolute; top: 100%; left: 0; right: 0; background: #fff; padding: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-top: 1px solid #e2e8f0; }
      .nav-links.open { display: flex; }
      .nav-links a { padding: 0.6rem 1rem; }
      .nav-toggle { display: block; }
      .hero-title { font-size: 2rem; }
      .services-grid { grid-template-columns: 1fr; }
      .petugas-grid { grid-template-columns: repeat(2, 1fr); }
      .kontak-info-cards { grid-template-columns: 1fr; }
      .footer-grid { grid-template-columns: 1fr; }
      .org-mid,.org-bottom { flex-direction: column; align-items: center; }
    }
    @media(max-width:480px) {
      .petugas-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar">
  <div class="container">
    <a class="navbar-brand" href="#beranda">
      <img src="<?php echo base_url('assets_style/image/logosmp.png'); ?>" alt="Logo" onerror="this.style.display='none'">
      <div class="navbar-brand-text">
        <div class="name">Perpustakaan SMP</div>
        <div class="sub">SMPN 3 Raja Desa</div>
      </div>
    </a>
    <button class="nav-toggle" onclick="toggleNav()" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
    <ul class="nav-links" id="navLinks">
      <li><a href="#beranda">Beranda</a></li>
      <li><a href="#tentang">Tentang</a></li>
      <li><a href="#layanan">Layanan</a></li>
      <li><a href="#struktur">Struktural</a></li>
      <li><a href="#petugas">Pustakawan</a></li>
      <li><a href="<?php echo (isset($_SERVER['HTTP_PORT']) && $_SERVER['HTTP_PORT'] == '8080') ? 'http://localhost:8080/perpus_/digital' : base_url('digital'); ?>" <?php echo ($this->uri->segment(1) == 'digital') ? 'class="active"' : ''; ?>>Digital</a></li>
      <li><a href="<?php echo base_url('login'); ?>">Area Anggota</a></li>
      <li><a href="<?php echo base_url('login'); ?>" class="btn-login">Masuk</a></li>
    </ul>
  </div>
</nav>

<!-- ===== HERO ===== -->
<section id="beranda" class="hero">
  <div class="hero-blob"></div>
  <div class="hero-blob2"></div>
  <div class="hero-inner">
    <div class="hero-text">
      <div class="hero-badge reveal delay-1"><i class="fa fa-star" style="color:#fbbf24;margin-right:6px"></i>Portal Perpustakaan Digital</div>
      <div class="hero-title reveal delay-2">Selamat Datang di Portal<br>Perpustakaan Digital</div>
      <div class="hero-subtitle reveal delay-3">SMPN 3 RAJADESA</div>
      <div class="hero-npp reveal delay-1">NPSN : 20211599</div>
      <a href="<?php echo base_url('login'); ?>" class="hero-btn reveal delay-2">Let's Go !</a>
    </div>
    <div class="hero-image reveal delay-3">
      <img src="<?php echo base_url('assets_style/image/hero-illustration.png'); ?>" alt="Ilustrasi Perpustakaan"
        onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 360 280%22><rect width=%22360%22 height=%22280%22 fill=%22rgba(255,255,255,0.08)%22 rx=%2220%22/><text x=%22180%22 y=%22130%22 text-anchor=%22middle%22 fill=%22rgba(255,255,255,0.5)%22 font-size=%2260%22>📚</text><text x=%22180%22 y=%22180%22 text-anchor=%22middle%22 fill=%22rgba(255,255,255,0.4%22 font-size=%2218%22>Perpustakaan Digital</text></svg>'">
    </div>
  </div>
</section>

<!-- ===== ANGGOTA TERAKTIF ===== -->
<?php if(!empty($anggota_teraktif)): ?>
<section class="section" style="background:var(--light-bg); padding:4rem 0;">
  <div class="container">
    <div class="section-label reveal delay-1" style="text-align:center;">LEADERBOARD</div>
    <h2 class="section-title reveal delay-2" style="text-align:center; margin-bottom:3rem;">Anggota Teraktif Kami</h2>
    
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:2rem;">
      <?php 
      $medals = ['🥇', '🥈', '🥉'];
      $colors = ['#f59e0b', '#94a3b8', '#cd7f32'];
      foreach($anggota_teraktif as $i => $aktif): 
        $medal = isset($medals[$i]) ? $medals[$i] : '';
        $color = isset($colors[$i]) ? $colors[$i] : '#3b82f6';
      ?>
      <div class="petugas-card reveal delay-<?php echo ($i % 3) + 1; ?>" style="background:var(--white); border-radius:var(--radius); padding:2.5rem 1.5rem; text-align:center; box-shadow:var(--shadow); position:relative; overflow:hidden;">
        <!-- Banner color top -->
        <div style="position:absolute; top:0; left:0; right:0; height:6px; background:<?php echo $color; ?>;"></div>
        
        <?php if($medal): ?>
        <div style="position:absolute; top:15px; right:15px; font-size:2.2rem; filter:drop-shadow(0 4px 6px rgba(0,0,0,0.15));">
          <?php echo $medal; ?>
        </div>
        <?php endif; ?>

        <div style="width:110px; height:110px; margin:0 auto 1.2rem; border-radius:50%; border:4px solid <?php echo $color; ?>22; padding:4px; transition:transform 0.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
          <?php 
            $foto_aktif = (!empty($aktif['foto']) && $aktif['foto'] !== '0') ? base_url('assets_style/image/'.$aktif['foto']) : 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="%23f1f5f9"/><text x="50" y="65" font-size="40" text-anchor="middle" fill="%2394a3b8">&#128100;</text></svg>'; 
          ?>
          <img src="<?php echo $foto_aktif; ?>" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
        </div>
        
        <h4 style="font-family:'Nunito',sans-serif; font-size:1.3rem; font-weight:800; color:var(--dark); margin-bottom:0.3rem;">
          <?php echo $aktif['nama']; ?>
        </h4>
        <p style="color:var(--gray); font-size:0.95rem; margin-bottom:1.5rem;">Siswa Teladan</p>
        
        <div style="display:inline-flex; align-items:center; gap:0.5rem; background:<?php echo $color; ?>15; color:<?php echo $color; ?>; padding:0.6rem 1.2rem; border-radius:20px; font-weight:700; font-size:0.95rem;">
          <i class="fa fa-book"></i> <?php echo $aktif['total_pinjam']; ?> Buku Dipinjam
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ===== TENTANG ===== -->
<section id="tentang" class="section">
  <div class="container">
    <div class="about-grid">
      <div class="about-image reveal delay-2">
        <img src="<?php echo base_url('assets_style/image/sekolah2.jpeg'); ?>" alt="Perpustakaan"
          onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 600 320%22><rect width=%22600%22 height=%22320%22 fill=%22%23e2e8f0%22/><text x=%22300%22 y=%22160%22 text-anchor=%22middle%22 fill=%22%2394a3b8%22 font-size=%2248%22>&#127979;</text></svg>'">
      </div>
      <div>
        <div class="section-label reveal delay-1">SMPN 3 RAJADESA</div>
        <h2 class="section-title reveal delay-2">Perpustakaan SMPN 3 Raja Desa</h2>
        <div class="about-text">
          <p class="reveal delay-2">Perpustakaan SMPN 3 Rajadesa hadir sebagai sarana pendukung pembelajaran dan peningkatan literasi siswa. Dengan koleksi ratusan buku yang terdiri dari berbagai kategori, seperti fiksi, nonfiksi, ilmu pengetahuan, dan teknologi, perpustakaan kami berkomitmen untuk menyediakan sumber belajar yang menarik dan bermanfaat bagi seluruh warga sekolah.</p>
          <p class="reveal delay-3">Dengan sistem manajemen berbasis digital, kami memudahkan proses peminjaman, pengembalian, dan pelacakan denda secara real-time dengan antarmuka yang user-friendly dan modern.</p>
        </div>
        <div class="stats-row">
          <div class="stat-box reveal delay-1">
            <div class="stat-num"><?php echo $count_buku; ?></div>
            <div class="stat-label">Total koleksi</div>
          </div>
          <div class="stat-box reveal delay-2">
            <div class="stat-num orange"><?php echo $count_pinjam; ?></div>
            <div class="stat-label">Total Peminjaman</div>
          </div>
          <div class="stat-box reveal delay-3">
            <div class="stat-num green"><?php echo $count_pengguna; ?></div>
            <div class="stat-label">Pengguna</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== VIDEO PROFIL ===== -->
<section class="section section-video">
  <div class="container">
    <p class="video-label">VIDEO PROFIL PERPUSTAKAAN</p>
    <h2 class="video-title">SMPN 3 RAJADESA</h2>
    <div class="video-wrapper">
      <iframe width="100%" height="450" src="https://www.youtube.com/embed/x0Q1Z4eJXaw?si=tT3N_MK_zymeNodg" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen style="display:block;border-radius:var(--radius);"></iframe>
    </div>
  </div>
</section>

<!-- ===== LAYANAN ===== -->
<section id="layanan" class="section">
  <div class="container">
    <div class="layanan-label section-label">LAYANAN UNGGULAN PERPUSTAKAAN</div>
    <h2 class="section-title layanan-title">Nikmati Layanan Perpustakaan SMPN 3 Raja Desa</h2>
    <div class="services-grid">
      <div class="service-card blue reveal delay-1">
        <div class="service-icon-wrap blue"><i class="fa fa-refresh"></i></div>
        <h4>Sirkulasi</h4>
        <p>Layanan peminjaman, Pengembalian, dan Perpanjangan buku yang mudah dan cepat.</p>
        <a href="<?php echo base_url('login'); ?>" class="service-link">Selengkapnya &rarr;</a>
      </div>
      <div class="service-card green reveal delay-2">
        <div class="service-icon-wrap green"><i class="fa fa-book"></i></div>
        <h4>Referensi</h4>
        <p>Layanan referensi – koleksi buku referensi terlengkap di Perpustakaan Sekolah.</p>
        <a href="<?php echo base_url('login'); ?>" class="service-link" style="color:var(--accent-green)">Selengkapnya →</a>
      </div>
      <div class="service-card purple reveal delay-3">
        <div class="service-icon-wrap purple"><i class="fa fa-desktop"></i></div>
        <h4>Digital Library</h4>
        <p>Akses koleksi digital – e-book, jurnal, dan artikel ilmiah secara online kapan saja.</p>
        <a href="<?php echo base_url('digital'); ?>" class="service-link" style="color:var(--accent-purple)">Selengkapnya →</a>
      </div>
      <div class="service-card orange reveal delay-1">
        <div class="service-icon-wrap orange"><i class="fa fa-archive"></i></div>
        <h4>Repository</h4>
        <p>Koleksi karya tulis ilmiah, skripsi, dan hasil penelitian siswa tersimpan dengan aman.</p>
        <a href="<?php echo base_url('login'); ?>" class="service-link" style="color:var(--secondary)">Selengkapnya →</a>
      </div>
      <div class="service-card pink reveal delay-2">
        <div class="service-icon-wrap pink"><i class="fa fa-file-text"></i></div>
        <h4>e-Resources</h4>
        <p>Akses berbagai sumber daya elektronik premium untuk mendukung proses pembelajaran.</p>
        <a href="<?php echo base_url('login'); ?>" class="service-link" style="color:var(--accent-pink)">Selengkapnya →</a>
      </div>
      <div class="service-card teal reveal delay-3">
        <div class="service-icon-wrap teal"><i class="fa fa-comment"></i></div>
        <h4>Kotak Saran</h4>
        <p>Sampaikan saran dan masukan Anda untuk membantu kami memberikan layanan terbaik.</p>
        <a href="#kontak" class="service-link" style="color:#14b8a6">Selengkapnya →</a>
      </div>
    </div>
  </div>
</section>

<!-- ===== STRUKTUR ===== -->
<section id="struktur" class="section section-struktur">
  <div class="container">
    <div class="section-label" style="text-align:center">ORGANISASI PERPUSTAKAAN</div>
    <h2 class="section-title struktur-title">Struktur Organisasi Perpustakaan SMPN 3 Raja Desa</h2>
    <div class="org-chart">
      <div class="org-top">
        <div class="org-box kepala"><i class="fa fa-user" style="margin-right:6px"></i> KEPALA SEKOLAH<br><span style="font-weight:normal;font-size:0.8rem;display:block;margin-top:2px;">Iing Solihin, S.Pd., M.Pd.</span></div>
      </div>
      <div class="org-line"></div>
      <div style="display:flex;justify-content:center;">
        <div class="org-box" style="border-color:var(--secondary);color:var(--secondary)"><i class="fa fa-user" style="margin-right:6px"></i> WAKIL KEPALA SEKOLAH<br><span style="font-weight:normal;font-size:0.8rem;display:block;margin-top:2px;">Drs. Zenal Mutaqin</span></div>
      </div>
      <div class="org-line"></div>
      <div class="org-mid">
        <div class="org-branch">
          <div class="org-box secondary">KOORDINATOR<br>PERPUSTAKAAN<br><span style="font-weight:normal;font-size:0.75rem;display:block;margin-top:2px;">Asep Johari, S.Pd.</span></div>
        </div>
      </div>
      <div class="org-line"></div>
      <div class="org-divider">
        <span style="font-size:0.72rem;color:#94a3b8">Divisi</span>
      </div>
      <div class="org-bottom">
        <div class="org-branch">
          <div class="org-box tertiary">PETUGAS<br>SIRKULASI</div>
        </div>
        <div class="org-branch">
          <div class="org-box tertiary">PETUGAS<br>REFERENSI</div>
        </div>
        <div class="org-branch" style="grid-template-columns: repeat(2, 1fr);">
          <div style="display:flex;flex-direction:column;align-items:center;gap:0.5rem">
            <div class="org-box tertiary" style="font-size:0.72rem">GURU & STAFF</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== PETUGAS ===== -->
<section id="petugas" class="section">
  <div class="container">
    <div class="section-label petugas-label reveal delay-1">PARA PETUGAS KAMI</div>
    <h2 class="section-title petugas-title reveal delay-2">Para Petugas Kami</h2>
    <div class="petugas-grid">
      <div class="petugas-card reveal delay-1">
        <div class="petugas-img" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe);display:flex;align-items:center;justify-content:center;font-size:4rem;"><i class="fa fa-user-circle" style="color:#2563eb"></i></div>
        <div class="petugas-info">
          <div class="petugas-name">Asep Johari, S.Pd.</div>
          <div class="petugas-role">Koordinator Perpustakaan SMPN 3 Raja Desa</div>
          <div class="petugas-badge">Koordinator</div>
        </div>
      </div>
      <div class="petugas-card reveal delay-2">
        <div class="petugas-img" style="background:linear-gradient(135deg,#d1fae5,#a7f3d0);display:flex;align-items:center;justify-content:center;font-size:4rem;"><i class="fa fa-user-circle" style="color:#059669"></i></div>
        <div class="petugas-info">
          <div class="petugas-name">Sri Majalah</div>
          <div class="petugas-role">Layanan Sirkulasi Perpustakaan SMPN 3 Raja Desa</div>
          <div class="petugas-badge" style="background:#f0fdf4;color:var(--accent-green)">Sirkulasi</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== KONTAK ===== -->
<section id="kontak" class="section section-kontak">
  <div class="container">
    <div class="section-label" style="text-align:center">KONTAK</div>
    <h2 class="section-title" style="text-align:center">Hubungi Kami</h2>
    <div class="kontak-grid" style="margin-top:2.5rem">
      <div>
        <div class="kontak-info-cards">
          <div class="kontak-card reveal delay-1">
            <div class="kontak-card-icon"><i class="fa fa-map-marker"></i></div>
            <h6>Alamat</h6>
            <p>Jl. Rajasa No 132 Kel.<br>Raja Desa, Ciamis, Jawa Barat <br>Kode POS 65163</p>
          </div>
          <div class="kontak-card reveal delay-2">
            <div class="kontak-card-icon green"><i class="fa fa-phone"></i></div>
            <h6>Telepon</h6>
            <p>0341-396117</p>
          </div>
          <div class="kontak-card reveal delay-3" style="grid-column:span 2">
            <div class="kontak-card-icon orange"><i class="fa fa-envelope"></i></div>
            <h6>Email</h6>
            <p>hendikollui@gmail.com</p>
          </div>
        </div>
        <div class="kontak-card" style="margin-bottom:1rem">
          <h6 style="font-weight:700;font-size:0.82rem;margin-bottom:0.7rem"><i class="fa fa-clock-o" style="color:var(--primary);margin-right:6px"></i> Jam Buka Perpustakaan</h6>
          <div class="jam-row"><span>Senin - Jumat</span><span style="color:var(--dark);font-weight:600">07.30 - 16.00</span></div>
          <div class="jam-row"><span>Sabtu</span><span style="color:var(--dark);font-weight:600">Pkl 07.30 WIB</span></div>
        </div>
        <div class="kontak-map">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.692427668151!2d108.36839961476623!3d-7.333057994587088!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMTknNTcuMiJTIDEwOMKwMjInMDYuMiJF!5e0!3m2!1sid!2sid!4v1690000000000!5m2!1sid!2sid" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>
      <div class="saran-box">
        <h4>Pengumuman Terbaru</h4>
        <p>Berikut informasi terbaru dari Perpustakaan SMPN 3 Raja Desa.</p>
        <div class="announcement-item reveal delay-1" style="margin-bottom:1rem; padding:1rem; border-radius:14px; background:#f8fafc; border:1px solid #e2e8f0;">
          <h5 style="margin-bottom:0.5rem; font-size:1rem; font-weight:700; color:var(--dark);">Perpanjangan Jam Operasional</h5>
          <p style="margin:0; color:var(--gray);">Mulai 15 Juni 2026, perpustakaan buka hingga pukul 16.00 setiap hari kerja.</p>
        </div>
        <div class="announcement-item reveal delay-2" style="margin-bottom:1rem; padding:1rem; border-radius:14px; background:#f8fafc; border:1px solid #e2e8f0;">
          <h5 style="margin-bottom:0.5rem; font-size:1rem; font-weight:700; color:var(--dark);">Koleksi Buku Baru</h5>
          <p style="margin:0; color:var(--gray);">Tersedia tambahan koleksi buku pelajaran dan referensi untuk siswa kelas 8 dan 9.</p>
        </div>
        <div class="announcement-item reveal delay-3" style="padding:1rem; border-radius:14px; background:#f8fafc; border:1px solid #e2e8f0;">
          <h5 style="margin-bottom:0.5rem; font-size:1rem; font-weight:700; color:var(--dark);">Layanan Digital</h5>
          <p style="margin:0; color:var(--gray);">Akses e-book dan sumber belajar online tersedia melalui menu Digital Library.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand">
          <div class="footer-brand-logo"><i class="fa fa-book"></i></div>
          <div class="footer-brand-name"><span style="font-weight:400;font-size:0.75rem;color:rgba(255,255,255,0.5)">Perpustakaan Digital</span></div>
        </div>
        <p class="footer-desc">Perpustakaan digital terbaik untuk mendukung proses belajar mengajar di SMPN 3 Raja Desa dengan koleksi lengkap dan teknologi modern.</p>
        <div class="footer-social">
          <a href="#" class="social-btn"><i class="fa fa-facebook"></i></a>
          <a href="#" class="social-btn"><i class="fa fa-twitter"></i></a>
          <a href="#" class="social-btn"><i class="fa fa-instagram"></i></a>
          <a href="#" class="social-btn"><i class="fa fa-youtube-play"></i></a>
        </div>
      </div>
      <div class="footer-col">
        <h6>Tautan Beranda</h6>
        <ul class="footer-links">
          <li><a href="#beranda">Beranda</a></li>
          <li><a href="#tentang">Tentang Kami</a></li>
          <li><a href="#layanan">Layanan</a></li>
          <li><a href="#struktur">Struktur Organisasi</a></li>
          <li><a href="#kontak">Kontak</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h6>Tautan Layanan</h6>
        <ul class="footer-links">
          <li><a href="<?php echo base_url('login'); ?>">Sirkulasi</a></li>
          <li><a href="<?php echo base_url('login'); ?>">Referensi</a></li>
          <li><a href="<?php echo base_url('login'); ?>">Digital Library</a></li>
          <li><a href="<?php echo base_url('login'); ?>">Repository</a></li>
          <li><a href="<?php echo base_url('login'); ?>">e-Resources</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h6>Hubungi Kami</h6>
        <ul class="footer-links footer-contact">
          <li><i class="fa fa-map-marker"></i><span>Jl. Rajasa No 132, Raja Desa, Ciamis, Jawa Barat</span></li>
          <li><i class="fa fa-phone"></i><span>Telp: 0341-396117</span></li>
          <li><i class="fa fa-envelope"></i><span>smpn3rajaadesa@gmail.com</span></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> Perpustakaan SMPN 3 Raja Desa. Semua hak dilindungi.</p>
      <div class="footer-bottom-links">
        <a href="#">Kebijakan Privasi</a>
        <a href="#">Syarat & Ketentuan</a>
      </div>
    </div>
  </div>
</footer>

<script src="<?php echo base_url('assets_style/assets/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
<script>
function toggleNav() {
  document.getElementById('navLinks').classList.toggle('open');
}

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(function(a) {
  a.addEventListener('click', function(e) {
    var target = document.querySelector(this.getAttribute('href'));
    if(target) {
      e.preventDefault();
      window.scrollTo({ top: target.offsetTop - 70, behavior: 'smooth' });
      document.getElementById('navLinks').classList.remove('open');
    }
  });
});

// Navbar shadow on scroll
window.addEventListener('scroll', function() {
  var nav = document.querySelector('.navbar');
  if(window.scrollY > 40) {
    nav.style.boxShadow = '0 4px 24px rgba(0,0,0,0.12)';
  } else {
    nav.style.boxShadow = '0 2px 16px rgba(0,0,0,0.07)';
  }
});

// Scroll reveal
function revealOnScroll() {
  document.querySelectorAll('.reveal').forEach(function(el) {
    var rect = el.getBoundingClientRect();
    if(rect.top < window.innerHeight - 60) {
      el.classList.add('visible');
    }
  });
}
window.addEventListener('scroll', revealOnScroll);
revealOnScroll();
</script>
</body>
</html>