<div class="dashboard-view">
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
        onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 360 280%22><rect width=%22360%22 height=%22280%22 fill=%22rgba(255,255,255,0.08)%22 rx=%2220%22/><text x=%22180%22 y=%22130%22 text-anchor=%22middle%22 fill=%22rgba(255,255,255,0.5)%22 font-size=%2260%22>&#128218;</text><text x=%22180%22 y=%22180%22 text-anchor=%22middle%22 fill=%22rgba(255,255,255,0.4%22 font-size=%2218%22>Perpustakaan Digital</text></svg>'">
    </div>
  </div>
</section>

<!-- ===== ANGGOTA TERAKTIF ===== -->

<section id="leaderboard" class="section" style="background:var(--light-bg); padding:4rem 0;">
  <div class="landing-container">
    <div class="section-label reveal delay-1" style="text-align:center;">LEADERBOARD</div>
    <h2 class="section-title reveal delay-2" style="text-align:center; margin-bottom:3rem;">Anggota Teraktif Kami</h2>
    
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:2rem;">
      <?php 
      if(!empty($top_peminjam)):
        $medals = ['🥇', '🥈', '🥉'];
        $colors = ['#f59e0b', '#94a3b8', '#cd7f32'];
        foreach($top_peminjam as $i => $aktif): 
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
      <?php 
        endforeach;
      else:
      ?>
      <div style="grid-column: 1 / -1; text-align: center; color: var(--gray); font-size: 1.1rem; padding: 2rem; background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow);">
        Belum ada data anggota teraktif.
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>


<!-- ===== TENTANG ===== -->
<section id="tentang" class="section">
  <div class="landing-container">
    <div class="about-grid">
      <div class="about-image reveal delay-2">
        <img src="<?php echo base_url('assets_style/image/sekolah2.jpeg'); ?>" alt="Perpustakaan"
          onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 600 320%22><rect width=%22600%22 height=%22320%22 fill=%22%23e2e8f0%22/><text x=%22300%22 y=%22160%22 text-anchor=%22middle%22 fill=%22%2394a3b8%22 font-size=%2248%22>&#127979;</text></svg>'">
      </div>
      <div>
        <div class="section-label reveal delay-1">SMPN 3 RAJADESA</div>
        <h2 class="section-title reveal delay-2">Perpustakaan SMPN 3 Raja Desa</h2>
        <div class="about-text">
          <p class="reveal delay-2">Berada di lingkungan SMPN 3 Raja Desa yang berdiri sejak &plusmn;12 tahun dengan luas bangunan seluas 130m&sup2;, kami menyediakan lebih dari 500 judul buku mulai dari fiksi, non-fiksi, sains, dan teknologi modern. Perpustakaan kami juga telah memiliki berbagai penghargaan tingkat nasional.</p>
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
            <div class="stat-label">pengguna</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== VIDEO PROFIL ===== -->
<section class="section section-video">
  <div class="landing-container">
    <p class="video-label">VIDEO PROFIL PERPUSTAKAAN</p>
    <h2 class="video-title">SMPN 3 RAJADESA</h2>
    <div class="video-wrapper">
      <iframe width="100%" height="450" src="https://www.youtube.com/embed/x0Q1Z4eJXaw?si=tT3N_MK_zymeNodg" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen style="display:block;border-radius:var(--radius);"></iframe>
    </div>
  </div>
</section>

<!-- ===== LAYANAN ===== -->
<section id="layanan" class="section">
  <div class="landing-container">
    <div class="layanan-label section-label">LAYANAN UNGGULAN PERPUSTAKAAN</div>
    <h2 class="section-title layanan-title">Nikmati Layanan Perpustakaan SMPN 3 Raja Desa</h2>
    <div class="services-grid">
      <div class="service-card blue reveal delay-1">
        <div class="service-icon-wrap blue"><i class="fa fa-refresh"></i></div>
        <h4>Sirkulasi</h4>
        <p>Layanan peminjaman, Pengembalian, dan Perpanjangan buku yang mudah dan cepat.</p>
        <a href="#" onclick="event.preventDefault(); openModalPinjam();" class="service-link">Pinjam Buku &rarr;</a>
      </div>
      <div class="service-card green reveal delay-2">
        <div class="service-icon-wrap green"><i class="fa fa-book"></i></div>
        <h4>Referensi</h4>
        <p>Layanan referensi – koleksi buku referensi terlengkap di Perpustakaan Sekolah.</p>
        <a href="<?php echo base_url('login'); ?>" class="service-link" style="color:var(--accent-green)">Selengkapnya &rarr;</a>
      </div>
      <div class="service-card purple reveal delay-3">
        <div class="service-icon-wrap purple"><i class="fa fa-desktop"></i></div>
        <h4>Digital Library</h4>
        <p>Akses koleksi digital – e-book, jurnal, dan artikel ilmiah secara online kapan saja.</p>
        <a href="<?php echo base_url('digital'); ?>" class="service-link" style="color:var(--accent-purple)">Selengkapnya &rarr;</a>
      </div>
      <div class="service-card orange reveal delay-1">
        <div class="service-icon-wrap orange"><i class="fa fa-archive"></i></div>
        <h4>Repository</h4>
        <p>Koleksi karya tulis ilmiah, skripsi, dan hasil penelitian siswa tersimpan dengan aman.</p>
        <a href="<?php echo base_url('login'); ?>" class="service-link" style="color:var(--secondary)">Selengkapnya &rarr;</a>
      </div>
      <div class="service-card pink reveal delay-2">
        <div class="service-icon-wrap pink"><i class="fa fa-file-text"></i></div>
        <h4>e-Resources</h4>
        <p>Akses berbagai sumber daya elektronik premium untuk mendukung proses pembelajaran.</p>
        <a href="<?php echo base_url('login'); ?>" class="service-link" style="color:var(--accent-pink)">Selengkapnya &rarr;</a>
      </div>
      <div class="service-card teal reveal delay-3">
        <div class="service-icon-wrap teal"><i class="fa fa-comment"></i></div>
        <h4>Kotak Saran</h4>
        <p>Sampaikan saran dan masukan Anda untuk membantu kami memberikan layanan terbaik.</p>
        <a href="#kontak" class="service-link" style="color:#14b8a6">Selengkapnya &rarr;</a>
      </div>
    </div>
  </div>
</section>

<!-- ===== STRUKTUR ===== -->
<section id="struktur" class="section section-struktur">
  <div class="landing-container">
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
  <div class="landing-container">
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
  <div class="landing-container">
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
        <h4>Saran dan Masukan</h4>
        <p>Berikan saran terbaik Anda untuk kami agar bisa memberikan pelayanan yang lebih baik lagi.</p>
        <div class="form-group">
          <label class="form-label">EMAIL ANDA *</label>
          <input type="email" class="form-control" placeholder="email@example.com" id="saranEmail">
        </div>
        <div class="form-group">
          <label class="form-label">NAMA LENGKAP *</label>
          <input type="text" class="form-control" placeholder="Nama lengkap Anda" id="saranNama">
        </div>
        <div class="form-group">
          <label class="form-label">PERAN ANDA *</label>
          <div class="radio-group">
            <label class="radio-item"><input type="radio" name="peran" value="siswa"> Siswa</label>
            <label class="radio-item"><input type="radio" name="peran" value="guru"> Guru</label>
            <label class="radio-item"><input type="radio" name="peran" value="orang_tua"> Orang Tua</label>
            <label class="radio-item"><input type="radio" name="peran" value="umum"> Umum</label>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">KATEGORI SARAN *</label>
          <div class="checkbox-group">
            <label class="checkbox-item"><input type="checkbox" value="sirkulasi"> Layanan/Fasilitas/Prosedur Perpustakaan</label>
            <label class="checkbox-item"><input type="checkbox" value="koleksi"> Saran Koleksi/Penambahan Buku</label>
            <label class="checkbox-item"><input type="checkbox" value="lain"> Lain-lain</label>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">ISI SARAN *</label>
          <textarea class="form-control" placeholder="Tuliskan saran Anda di sini..." id="saranIsi" rows="4"></textarea>
        </div>
        <button class="btn-submit" onclick="kirimSaran()">Kirim</button>
      </div>
    </div>
  </div>
</section>
<!-- ===== FOOTER ===== -->
</div>

<!-- ===== MODAL PINJAM ===== -->
<div id="modalPinjamOverlay" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.72); z-index:9999; align-items:center; justify-content:center; padding:1rem; backdrop-filter:blur(4px);" onclick="if(event.target===this)closeModalPinjam()">
  <div style="background:#fff; border-radius:20px; padding:2rem; max-width:520px; width:100%; position:relative; box-shadow:0 24px 64px rgba(0,0,0,0.2); animation:slideUpModal 0.35s ease;">
    <style>@keyframes slideUpModal{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}</style>
    <button onclick="closeModalPinjam()" style="position:absolute;top:1rem;right:1rem;background:#f1f5f9;border:none;width:36px;height:36px;border-radius:50%;cursor:pointer;font-size:1.1rem;color:#64748b;display:flex;align-items:center;justify-content:center;">âœ•</button>
    
    <div style="text-align:center;margin-bottom:1.5rem;">
      <div style="width:60px;height:60px;background:linear-gradient(135deg,#2563eb,#1d4ed8);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.8rem;">ðŸ“–</div>
      <h3 style="font-family:'Nunito',sans-serif;font-size:1.4rem;font-weight:900;color:#1e293b;margin-bottom:0.3rem;">Ajukan Peminjaman Buku</h3>
      <p style="color:#64748b;font-size:0.92rem;">Pilih buku dan masukkan berapa hari ingin meminjam</p>
    </div>

    <div id="pinjamAlert" style="display:none;margin-bottom:1rem;"></div>

    <form id="formPinjam" onsubmit="submitPinjam(event)">
      <input type="hidden" id="pinjamBukuId" name="buku_id" value="">
      <input type="hidden" id="pinjamIdBuku" name="id_buku" value="">

      <!-- Pilih Buku -->
      <div style="margin-bottom:1.2rem;">
        <label style="display:block;font-size:0.82rem;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:0.5rem;">Pilih Buku *</label>
        <select id="pinjamSelectBuku" onchange="setBukuFromSelect(this)" required style="width:100%;border:1.5px solid #e2e8f0;border-radius:12px;padding:0.7rem 1rem;font-family:'Poppins',sans-serif;font-size:0.92rem;color:#1e293b;outline:none;background:#fff;cursor:pointer;transition:border 0.2s;" onfocus="this.style.borderColor='#2563eb'" onblur="this.style.borderColor='#e2e8f0'">
          <option value="">-- Pilih Buku --</option>
          <?php if(!empty($rekomendasi_buku)): foreach($rekomendasi_buku as $rb): ?>
          <option value="<?php echo $rb['buku_id'].'|'.$rb['id_buku']; ?>" data-title="<?php echo htmlspecialchars($rb['title']); ?>" data-stok="<?php echo $rb['jml']; ?>" data-dipinjam="<?php echo $rb['sedang_dipinjam']; ?>">
            <?php echo htmlspecialchars($rb['title']); ?> (<?php echo $rb['nama_kategori']; ?>)
          </option>
          <?php endforeach; endif; ?>
        </select>
        <div id="bukuStokInfo" style="display:none;margin-top:0.5rem;font-size:0.83rem;color:#64748b;"></div>
      </div>

      <!-- Tanggal Pinjam -->
      <div style="margin-bottom:1.2rem;">
        <label style="display:block;font-size:0.82rem;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:0.5rem;">Tanggal Pinjam *</label>
        <input type="date" id="pinjamTgl" name="tgl_pinjam" required value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>" style="width:100%;border:1.5px solid #e2e8f0;border-radius:12px;padding:0.7rem 1rem;font-family:'Poppins',sans-serif;font-size:0.92rem;color:#1e293b;outline:none;box-sizing:border-box;transition:border 0.2s;" onfocus="this.style.borderColor='#2563eb'" onblur="this.style.borderColor='#e2e8f0'" onchange="hitungTglKembali()">
      </div>

      <!-- Lama Pinjam -->
      <div style="margin-bottom:1.2rem;">
        <label style="display:block;font-size:0.82rem;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:0.5rem;">Lama Peminjaman *</label>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-bottom:0.6rem;">
          <button type="button" onclick="setLama(3)" class="btn-hari">3 Hari</button>
          <button type="button" onclick="setLama(7)" class="btn-hari">7 Hari</button>
          <button type="button" onclick="setLama(14)" class="btn-hari">14 Hari</button>
          <button type="button" onclick="setLama(21)" class="btn-hari">21 Hari</button>
        </div>
        <div style="display:flex;align-items:center;gap:0.7rem;">
          <input type="number" id="pinjamLama" name="lama_pinjam" required min="1" max="30" value="7" placeholder="Jumlah hari" style="flex:1;border:1.5px solid #e2e8f0;border-radius:12px;padding:0.7rem 1rem;font-family:'Poppins',sans-serif;font-size:0.92rem;color:#1e293b;outline:none;transition:border 0.2s;" onfocus="this.style.borderColor='#2563eb'" onblur="this.style.borderColor='#e2e8f0'" oninput="hitungTglKembali()">
          <span style="color:#64748b;font-size:0.9rem;white-space:nowrap;">hari</span>
        </div>
        <div id="infoTglKembali" style="margin-top:0.5rem;font-size:0.85rem;color:#2563eb;font-weight:600;"></div>
      </div>

      <style>
        .btn-hari{padding:0.38rem 0.9rem;border:1.5px solid #e2e8f0;border-radius:8px;background:#f8fafc;color:#475569;font-size:0.82rem;font-weight:600;cursor:pointer;transition:all 0.2s;font-family:'Poppins',sans-serif;}
        .btn-hari:hover,.btn-hari.active{border-color:#2563eb;background:#eff6ff;color:#2563eb;}
      </style>

      <button type="submit" id="btnSubmitPinjam" style="width:100%;background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;border:none;border-radius:14px;padding:0.9rem;font-size:1rem;font-weight:700;cursor:pointer;font-family:'Poppins',sans-serif;transition:all 0.2s;margin-top:0.5rem;">
        <i class="fa fa-paper-plane" style="margin-right:6px;"></i> Ajukan Peminjaman
      </button>
    </form>
    <p style="text-align:center;color:#94a3b8;font-size:0.8rem;margin-top:1rem;">Peminjaman akan diproses setelah mendapat persetujuan petugas perpustakaan.</p>
  </div>
</div>

<script>
function openModalPinjam() {
  document.getElementById('modalPinjamOverlay').style.display = 'flex';
  document.body.style.overflow = 'hidden';
  hitungTglKembali();
}
function closeModalPinjam() {
  document.getElementById('modalPinjamOverlay').style.display = 'none';
  document.body.style.overflow = '';
  document.getElementById('pinjamAlert').style.display = 'none';
}
document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeModalPinjam(); });

function setBukuFromSelect(sel) {
  var val = sel.value;
  var opt = sel.options[sel.selectedIndex];
  document.getElementById('pinjamBukuId').value = val ? val.split('|')[0] : '';
  document.getElementById('pinjamIdBuku').value = val ? val.split('|')[1] : '';
  var stokInfo = document.getElementById('bukuStokInfo');
  if(val && opt) {
    var jml = parseInt(opt.getAttribute('data-stok')) || 0;
    var dipinjam = parseInt(opt.getAttribute('data-dipinjam')) || 0;
    var tersedia = jml - dipinjam;
    stokInfo.style.display = 'block';
    stokInfo.innerHTML = '<i class="fa fa-info-circle" style="color:#2563eb"></i> Stok: <b>' + jml + '</b> | Dipinjam: <b>' + dipinjam + '</b> | <span style="color:' + (tersedia > 0 ? '#10b981' : '#dc2626') + ';font-weight:700;">Tersedia: ' + tersedia + '</span>';
  } else {
    stokInfo.style.display = 'none';
  }
}

function setLama(hari) {
  document.getElementById('pinjamLama').value = hari;
  document.querySelectorAll('.btn-hari').forEach(function(b){ b.classList.remove('active'); });
  event.target.classList.add('active');
  hitungTglKembali();
}

function hitungTglKembali() {
  var tgl = document.getElementById('pinjamTgl').value;
  var lama = parseInt(document.getElementById('pinjamLama').value) || 0;
  var info = document.getElementById('infoTglKembali');
  if(tgl && lama > 0) {
    var d = new Date(tgl);
    d.setDate(d.getDate() + lama);
    var hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    var bln = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    info.innerHTML = 'ðŸ“… Batas kembali: <b>' + hari[d.getDay()] + ', ' + d.getDate() + ' ' + bln[d.getMonth()] + ' ' + d.getFullYear() + '</b>';
  } else {
    info.innerHTML = '';
  }
}

function submitPinjam(e) {
  e.preventDefault();
  var bukuId = document.getElementById('pinjamBukuId').value;
  var idBuku = document.getElementById('pinjamIdBuku').value;
  var tgl = document.getElementById('pinjamTgl').value;
  var lama = document.getElementById('pinjamLama').value;
  var alert = document.getElementById('pinjamAlert');

  if(!bukuId || !idBuku) {
    alert.style.display='block';
    alert.innerHTML='<div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:0.7rem 1rem;border-radius:10px;font-size:0.9rem;"><i class="fa fa-exclamation-circle"></i> Mohon pilih buku terlebih dahulu.</div>';
    return;
  }
  if(!lama || parseInt(lama) < 1 || parseInt(lama) > 30) {
    alert.style.display='block';
    alert.innerHTML='<div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:0.7rem 1rem;border-radius:10px;font-size:0.9rem;"><i class="fa fa-exclamation-circle"></i> Lama pinjam harus antara 1 sampai 30 hari.</div>';
    return;
  }

  var btn = document.getElementById('btnSubmitPinjam');
  btn.disabled = true;
  btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses...';
  alert.style.display = 'none';

  $.ajax({
    type: 'POST',
    url: '<?php echo base_url("dashboard/ajukanpinjam"); ?>',
    data: { buku_id: bukuId, id_buku: idBuku, tgl_pinjam: tgl, lama_pinjam: lama },
    dataType: 'json',
    success: function(res) {
      if(res.status === 'success') {
        alert.style.display='block';
        alert.innerHTML='<div style="background:#f0fdf4;border:1px solid #bbf7d0;color:#16a34a;padding:0.7rem 1rem;border-radius:10px;font-size:0.9rem;"><i class="fa fa-check-circle"></i> ' + res.message + '</div>';
        document.getElementById('formPinjam').reset();
        document.getElementById('pinjamBukuId').value='';
        document.getElementById('pinjamIdBuku').value='';
        document.getElementById('bukuStokInfo').style.display='none';
        document.getElementById('infoTglKembali').innerHTML='';
        document.getElementById('pinjamTgl').value='<?php echo date("Y-m-d"); ?>';
        document.getElementById('pinjamLama').value=7;
        setTimeout(function(){ closeModalPinjam(); }, 2500);
      } else {
        alert.style.display='block';
        alert.innerHTML='<div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:0.7rem 1rem;border-radius:10px;font-size:0.9rem;"><i class="fa fa-exclamation-circle"></i> ' + res.message + '</div>';
      }
    },
    error: function() {
      alert.style.display='block';
      alert.innerHTML='<div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:0.7rem 1rem;border-radius:10px;font-size:0.9rem;"><i class="fa fa-exclamation-circle"></i> Terjadi kesalahan koneksi. Silakan coba lagi.</div>';
    },
    complete: function() {
      btn.disabled=false;
      btn.innerHTML='<i class="fa fa-paper-plane" style="margin-right:6px;"></i> Ajukan Peminjaman';
    }
  });
}
</script>
<script>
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

function kirimSaran() {
  var email = document.getElementById('saranEmail').value;
  var nama = document.getElementById('saranNama').value;
  var isi = document.getElementById('saranIsi').value;
  if(!email || !nama || !isi) {
    alert('Mohon lengkapi semua field yang wajib diisi (*)');
    return;
  }
  alert('Terima kasih! Saran Anda telah berhasil dikirim.');
}
</script>


