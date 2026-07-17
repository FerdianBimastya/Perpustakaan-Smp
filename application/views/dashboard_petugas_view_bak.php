<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<!-- Flash Message -->
<?php if(!empty($this->session->flashdata())): ?>
  <div class="container-fluid" style="margin-top: 20px;">
    <div class="row">
      <div class="col-md-12">
        <?php echo $this->session->flashdata('pesan');?>
      </div>
    </div>
  </div>
<?php endif;?>

<!-- Notification Badge for Pending Peminjaman -->
<div class="notification-pinjam-wrapper" id="notificationPinjam" style="display: none;">
  <div class="container-fluid" style="margin-top: 20px;">
    <div class="row">
      <div class="col-md-12">
        <div class="notification-pinjam-box">
          <a href="<?= base_url('transaksi');?>" class="notification-icon-clickable">
            <div class="notification-icon">
              <i class="fa fa-bell"></i>
              <span class="notification-badge" id="pinjamCount">0</span>
            </div>
          </a>
          <div class="notification-content">
            <strong>Peminjaman Baru!</strong>
            <p id="pinjamMessage">Ada peminjaman yang menunggu persetujuan</p>
          </div>
          <div class="notification-action">
            <a href="<?= base_url('transaksi');?>" class="btn-notification">
              <i class="fa fa-eye"></i> Lihat
            </a>
            <button type="button" class="btn-close-notification" onclick="closeNotification()">
              <i class="fa fa-times"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Hero Section -->
<div class="hero-section-home">
  <div class="hero-bg-carousel" id="heroBgCarousel" aria-hidden="true">
    <div class="hero-bg-slide active" style="background-image: url('<?= base_url('assets_style/image/sekolah.jpeg');?>');"></div>
    <div class="hero-bg-slide" style="background-image: url('<?= base_url('assets_style/image/sekolah2.jpeg');?>');"></div>
    <div class="hero-bg-slide" style="background-image: url('<?= base_url('assets_style/image/sekolah3.jpeg');?>');"></div>
    <div class="hero-bg-slide" style="background-image: url('<?= base_url('assets_style/image/sekolah4.jpeg');?>');"></div>
  </div>
  <div class="hero-bg-overlay"></div>
  <div class="container-fluid hero-content-inner">
    <div class="row">
      <div class="col-md-12">
        <div class="hero-content-home text-center">
          <h1 class="hero-title-home">Selamat Datang di Dashboard Petugas</h1>
          <p class="hero-subtitle-home">Kelola perpustakaan dengan mudah dan efisien.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Services Section -->
<div class="services-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <h2 class="section-title-center">Fitur Pengelolaan Perpustakaan</h2>
        <p class="section-subtitle-center">Kelola semua aspek perpustakaan dengan mudah dan efisien</p>
      </div>
    </div>
  </div>
</div>

<!-- Statistics Cards Section -->
<div class="stats-cards-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-3 col-sm-6">
        <div class="stat-card-modern stat-card-blue">
          <div class="stat-icon-modern">
            <i class="fa fa-users"></i>
          </div>
          <div class="stat-content-modern">
            <div class="stat-number-modern"><?= isset($count_pengguna) ? $count_pengguna : 0;?></div>
            <div class="stat-label-modern">TOTAL ANGGOTA</div>
            <a href="<?= base_url('user');?>" class="stat-link-modern">Kelola anggota</a>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stat-card-modern stat-card-teal">
          <div class="stat-icon-modern">
            <i class="fa fa-book"></i>
          </div>
          <div class="stat-content-modern">
            <div class="stat-number-modern"><?= isset($count_buku) ? $count_buku : 0;?></div>
            <div class="stat-label-modern">KOLEKSI BUKU</div>
            <a href="<?= base_url('data');?>" class="stat-link-modern">Lihat katalog</a>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stat-card-modern stat-card-green">
          <div class="stat-icon-modern">
            <i class="fa fa-clipboard"></i>
          </div>
          <div class="stat-content-modern">
            <div class="stat-number-modern"><?= isset($count_pinjam) ? $count_pinjam : 0;?></div>
            <div class="stat-label-modern">SEDANG DIPINJAM</div>
            <a href="<?= base_url('transaksi');?>" class="stat-link-modern">Detail transaksi</a>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="stat-card-modern stat-card-red">
          <div class="stat-icon-modern">
            <i class="fa fa-check-circle"></i>
          </div>
          <div class="stat-content-modern">
            <div class="stat-number-modern"><?= isset($count_kembali) ? $count_kembali : 0;?></div>
            <div class="stat-label-modern">SUDAH KEMBALI</div>
            <a href="<?= base_url('transaksi/kembali');?>" class="stat-link-modern">Cek keterlambatan</a>
          </div>
        </div>
      </div>
    </div>
    <div class="row" style="margin-top: 20px;">
      <div class="col-md-6 col-sm-12">
        <div class="stat-card-modern stat-card-orange">
          <div class="stat-icon-modern">
            <i class="fa fa-exclamation-triangle"></i>
          </div>
          <div class="stat-content-modern">
            <div class="stat-number-modern"><?= isset($total_terlambat) ? $total_terlambat : 0;?></div>
            <div class="stat-label-modern">PINJAMAN TERLAMBAT</div>
            <a href="<?= base_url('transaksi');?>" class="stat-link-modern">Cek keterlambatan</a>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-sm-12">
        <div class="stat-card-modern stat-card-lightblue">
          <div class="stat-icon-modern">
            <i class="fa fa-calendar"></i>
          </div>
          <div class="stat-content-modern">
            <div class="stat-number-modern"><?= isset($pinjam_hari_ini) ? $pinjam_hari_ini : 0;?></div>
            <div class="stat-label-modern">PINJAMAN HARI INI</div>
            <a href="<?= base_url('transaksi');?>" class="stat-link-modern">Lihat detail</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Recent Activity Section -->
<div class="content-section-modern">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="section-header-modern">
          <h2 class="section-title-modern">
            <i class="fa fa-clock-o"></i> Aktivitas Peminjaman Terbaru
          </h2>
          <a href="<?= base_url('transaksi');?>" class="btn-view-all">Lihat semua</a>
        </div>
        <div class="table-card-modern">
          <table class="table table-modern-dashboard">
            <thead>
              <tr>
                <th>NO PINJAM</th>
                <th>ANGGOTA</th>
                <th>TGL PINJAM</th>
                <th>JATUH TEMPO</th>
                <th>STATUS</th>
              </tr>
            </thead>
            <tbody>
              <?php if(!empty($recent_pinjam)): ?>
                <?php foreach($recent_pinjam as $rp): ?>
                <tr>
                  <td><strong><?= htmlspecialchars($rp['pinjam_id']);?></strong></td>
                  <td><?= htmlspecialchars($rp['nama']);?></td>
                  <td><?= date('d M Y', strtotime($rp['tgl_pinjam']));?></td>
                  <td><?= date('d M Y', strtotime($rp['tgl_balik']));?></td>
                  <td>
                    <?php if($rp['status'] == 'Dipinjam'): ?>
                      <span class="badge badge-status badge-dipinjam">Dipinjam</span>
                    <?php elseif($rp['status'] == 'Menunggu Persetujuan'): ?>
                      <span class="badge badge-status badge-menunggu">Menunggu Persetujuan</span>
                    <?php else: ?>
                      <span class="badge badge-status badge-kembali"><?= htmlspecialchars($rp['status']);?></span>
                    <?php endif;?>
                  </td>
                </tr>
                <?php endforeach;?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center text-muted">Tidak ada data peminjaman</td>
                </tr>
              <?php endif;?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Popular Books Section -->
<div class="content-section-modern">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-6">
        <div class="section-header-modern">
          <h2 class="section-title-modern">
            <i class="fa fa-trophy"></i> Buku Paling Laris
          </h2>
        </div>
        <div class="popular-books-card">
          <?php if(!empty($popular_books)): ?>
            <?php $no = 1; foreach($popular_books as $pb): ?>
            <div class="popular-book-item">
              <div class="book-rank"><?= $no;?></div>
              <div class="book-info-popular">
                <h4 class="book-title-popular"><?= htmlspecialchars($pb['title']);?></h4>
                <p class="book-meta-popular">
                  <?= htmlspecialchars($pb['pengarang']);?> - <?= htmlspecialchars($pb['nama_kategori']);?>
                </p>
              </div>
              <div class="book-stats-popular">
                <span class="borrow-count"><?= $pb['total_pinjam'];?>x</span>
                <small>peminjaman</small>
              </div>
            </div>
            <?php $no++; endforeach;?>
          <?php else: ?>
            <div class="text-center text-muted" style="padding: 40px;">
              <i class="fa fa-book fa-3x"></i>
              <p style="margin-top: 15px;">Belum ada data buku populer</p>
            </div>
          <?php endif;?>
        </div>
      </div>
      <div class="col-md-6">
        <!-- Quick Navigation Buttons -->
        <div class="section-header-modern">
          <h2 class="section-title-modern">
            <i class="fa fa-bolt"></i> Akses Cepat
          </h2>
        </div>
        <div class="quick-nav-grid">
          <a href="<?= base_url('user');?>" class="quick-nav-btn">
            <i class="fa fa-users"></i>
            <span>Kelola Pengguna</span>
          </a>
          <a href="<?= base_url('data');?>" class="quick-nav-btn">
            <i class="fa fa-book"></i>
            <span>Kelola Buku</span>
          </a>
          <a href="<?= base_url('transaksi');?>" class="quick-nav-btn">
            <i class="fa fa-exchange"></i>
            <span>Transaksi</span>
          </a>
          <a href="<?= base_url('transaksi/denda');?>" class="quick-nav-btn">
            <i class="fa fa-money"></i>
            <span>Denda</span>
          </a>
          <a href="<?= base_url('leaderboard');?>" class="quick-nav-btn">
            <i class="fa fa-trophy"></i>
            <span>Leaderboard</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Top Peminjam Section -->
<div class="top-peminjam-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <h2 class="section-title-center">
          <i class="fa fa-trophy"></i> Peminjaman Terbanyak
        </h2>
        <p class="section-subtitle-center">3 Peminjam Teraktif</p>
      </div>
    </div>
    <div class="row">
      <?php if(!empty($top_peminjam)): ?>
        <?php 
        $rank = 1;
        foreach($top_peminjam as $peminjam): 
          $medalClass = '';
          if($rank == 1) {
            $medalClass = 'gold';
          } elseif($rank == 2) {
            $medalClass = 'silver';
          } else {
            $medalClass = 'bronze';
          }
        ?>
        <div class="col-md-4 col-sm-6">
          <div class="top-peminjam-card-home <?= $medalClass;?>">
            <div class="rank-badge-home">
              <span class="rank-number-home"><?= $rank;?></span>
            </div>
            <div class="peminjam-avatar-home">
              <?php if(!empty($peminjam['foto']) && $peminjam['foto'] !== "0"): ?>
                <img src="<?= base_url('assets_style/image/'.$peminjam['foto']);?>" 
                     alt="<?= htmlspecialchars($peminjam['nama']);?>">
              <?php else: ?>
                <div class="avatar-placeholder-home">
                  <i class="fa fa-user"></i>
                </div>
              <?php endif;?>
            </div>
            <div class="peminjam-info-home">
              <h4 class="peminjam-name-home"><?= htmlspecialchars($peminjam['nama']);?></h4>
              <div class="peminjam-stats-home">
                <i class="fa fa-book"></i>
                <span class="stat-value-home"><?= $peminjam['total_pinjam'];?></span>
                <span class="stat-label-home">Buku</span>
              </div>
              <div class="peminjam-reward-section">
                <button class="btn-reward" onclick="beriReward('<?= htmlspecialchars($peminjam['anggota_id']);?>', '<?= htmlspecialchars($peminjam['nama']);?>', <?= $peminjam['total_pinjam'];?>)">
                  <i class="fa fa-gift"></i> Beri Reward
                </button>
              </div>
            </div>
          </div>
        </div>
        <?php 
        $rank++;
        endforeach;?>
      <?php else: ?>
        <div class="col-md-12">
          <div class="text-center text-muted" style="padding:40px;">
            <i class="fa fa-trophy fa-4x"></i>
            <p style="margin-top:15px;font-size:16px;">Belum ada data peminjam.</p>
          </div>
        </div>
      <?php endif;?>
    </div>
  </div>
</div>

<style>
/* Hero Section Home — full lebar viewport (kotak banner menyentuh pinggir layar) */
.hero-section-home {
  position: relative;
  color: #fff;
  padding: 88px 0;
  min-height: 400px;
  overflow: hidden;
  background: #1e3c72;
  width: 100vw;
  max-width: 100%;
  margin-left: calc(50% - 50vw);
  margin-right: calc(50% - 50vw);
  left: 0;
  right: 0;
  box-sizing: border-box;
}

.hero-bg-carousel {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  min-width: 100%;
  height: 100%;
  z-index: 0;
}

.hero-bg-slide {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  min-width: 100%;
  height: 100%;
  background-size: cover;
  background-position: center center;
  background-repeat: no-repeat;
  opacity: 0;
  z-index: 0;
  transition: opacity 1.4s ease-in-out;
}

.hero-bg-slide.active {
  opacity: 1;
  z-index: 1;
}

.hero-bg-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 1;
  background: linear-gradient(135deg, rgba(30, 60, 114, 0.72) 0%, rgba(42, 82, 152, 0.65) 100%);
}

.hero-content-inner {
  position: relative;
  z-index: 2;
}

.hero-content-home {
  position: relative;
  z-index: 1;
}

.hero-title-home {
  font-size: 42px;
  font-weight: 700;
  margin-bottom: 15px;
  text-shadow: 0 2px 14px rgba(0, 0, 0, 0.35);
}

.hero-subtitle-home {
  font-size: 20px;
  font-weight: 300;
  opacity: 0.95;
  text-shadow: 0 1px 8px rgba(0, 0, 0, 0.3);
}

/* Statistics Cards Section */
.stats-cards-section {
  padding: 0 0 40px 0;
  background: #f8f9fa;
}

.stat-card-modern {
  background: #fff;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 3px 15px rgba(0,0,0,0.1);
  display: flex;
  align-items: center;
  margin-bottom: 20px;
  transition: transform 0.3s, box-shadow 0.3s;
}

.stat-card-modern:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.stat-card-blue { border-left: 5px solid #3498db; }
.stat-card-teal { border-left: 5px solid #1abc9c; }
.stat-card-green { border-left: 5px solid #2ecc71; }
.stat-card-red { border-left: 5px solid #e74c3c; }
.stat-card-orange { border-left: 5px solid #f39c12; }
.stat-card-lightblue { border-left: 5px solid #3498db; }

.stat-icon-modern {
  font-size: 48px;
  margin-right: 20px;
  width: 80px;
  text-align: center;
}

.stat-card-blue .stat-icon-modern { color: #3498db; }
.stat-card-teal .stat-icon-modern { color: #1abc9c; }
.stat-card-green .stat-icon-modern { color: #2ecc71; }
.stat-card-red .stat-icon-modern { color: #e74c3c; }
.stat-card-orange .stat-icon-modern { color: #f39c12; }
.stat-card-lightblue .stat-icon-modern { color: #3498db; }

.stat-content-modern {
  flex: 1;
}

.stat-number-modern {
  font-size: 36px;
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 5px;
}

.stat-label-modern {
  font-size: 14px;
  color: #7f8c8d;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 10px;
}

.stat-link-modern {
  color: #3498db;
  text-decoration: none;
  font-size: 14px;
  font-weight: 500;
}

.stat-link-modern:hover {
  text-decoration: underline;
}

/* Content Section Modern */
.content-section-modern {
  padding: 40px 0;
  background: #fff;
}

.section-header-modern {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}

.section-title-modern {
  font-size: 24px;
  font-weight: 700;
  color: #2c3e50;
  margin: 0;
}

.section-title-modern i {
  margin-right: 10px;
  color: #3498db;
}

.btn-view-all {
  background: #3498db;
  color: #fff;
  padding: 10px 20px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s;
}

.btn-view-all:hover {
  background: #2980b9;
  color: #fff;
  text-decoration: none;
}

.table-card-modern {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 3px 15px rgba(0,0,0,0.1);
  overflow: hidden;
}

.table-modern-dashboard {
  width: 100%;
  margin: 0;
}

.table-modern-dashboard thead {
  background: #f8f9fa;
}

.table-modern-dashboard thead th {
  padding: 15px;
  text-align: left;
  font-weight: 600;
  color: #2c3e50;
  border-bottom: 2px solid #e0e0e0;
  text-transform: uppercase;
  font-size: 12px;
  letter-spacing: 0.5px;
}

.table-modern-dashboard tbody td {
  padding: 15px;
  border-bottom: 1px solid #f0f0f0;
  vertical-align: middle;
}

.table-modern-dashboard tbody tr:hover {
  background: #f8f9fa;
}

.badge-status {
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
}

.badge-dipinjam {
  background: #fff3cd;
  color: #856404;
}

.badge-menunggu {
  background: #d1ecf1;
  color: #0c5460;
}

.badge-kembali {
  background: #d4edda;
  color: #155724;
}

/* Popular Books Card */
.popular-books-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 3px 15px rgba(0,0,0,0.1);
  padding: 20px;
}

.popular-book-item {
  display: flex;
  align-items: center;
  padding: 15px;
  border-bottom: 1px solid #f0f0f0;
  transition: background 0.3s;
}

.popular-book-item:last-child {
  border-bottom: none;
}

.popular-book-item:hover {
  background: #f8f9fa;
}

.book-rank {
  width: 40px;
  height: 40px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 18px;
  margin-right: 15px;
  flex-shrink: 0;
}

.book-info-popular {
  flex: 1;
}

.book-title-popular {
  font-size: 16px;
  font-weight: 600;
  color: #2c3e50;
  margin: 0 0 5px 0;
}

.book-meta-popular {
  font-size: 13px;
  color: #7f8c8d;
  margin: 0;
}

.book-stats-popular {
  text-align: right;
  margin-left: 15px;
}

.borrow-count {
  display: block;
  font-size: 24px;
  font-weight: 700;
  color: #3498db;
}

.book-stats-popular small {
  color: #7f8c8d;
  font-size: 12px;
}

/* Quick Navigation Grid */
.quick-nav-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 15px;
}

.quick-nav-btn {
  background: #fff;
  border: 2px solid #e0e0e0;
  border-radius: 12px;
  padding: 25px;
  text-align: center;
  text-decoration: none;
  color: #2c3e50;
  transition: all 0.3s;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 10px;
}

.quick-nav-btn:hover {
  border-color: #3498db;
  background: #f8f9fa;
  color: #3498db;
  text-decoration: none;
  transform: translateY(-3px);
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.quick-nav-btn i {
  font-size: 32px;
  color: #3498db;
}

.quick-nav-btn span {
  font-weight: 600;
  font-size: 14px;
}

/* Services Section */
.services-section {
  padding: 30px 0 20px 0;
  background: #f8f9fa;
}

.section-title-center {
  text-align: center;
  font-size: 36px;
  font-weight: 700;
  color: #1e3c72;
  margin-bottom: 15px;
}

.section-subtitle-center {
  text-align: center;
  font-size: 18px;
  color: #666;
  margin-bottom: 50px;
}

.services-grid {
  margin-top: 40px;
}

.service-card {
  background: #fff;
  border-radius: 15px;
  padding: 40px 30px;
  text-align: center;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  transition: transform 0.3s, box-shadow 0.3s;
  height: 100%;
  margin-bottom: 30px;
}

.service-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.service-icon {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 25px;
  color: #fff;
  font-size: 40px;
}

.service-title {
  font-size: 24px;
  font-weight: 600;
  color: #1e3c72;
  margin-bottom: 15px;
}

.service-description {
  font-size: 15px;
  color: #666;
  line-height: 1.7;
}

/* Top Peminjam Section Home */
.top-peminjam-section {
  padding: 60px 0;
  background: #fff;
}

.top-peminjam-card-home {
  background: #fff;
  border-radius: 15px;
  padding: 30px;
  text-align: center;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  transition: transform 0.3s, box-shadow 0.3s;
  position: relative;
  margin-bottom: 30px;
  border: 3px solid transparent;
}

.top-peminjam-card-home:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.top-peminjam-card-home.gold {
  border-color: #ffd700;
}

.top-peminjam-card-home.silver {
  border-color: #c0c0c0;
}

.top-peminjam-card-home.bronze {
  border-color: #cd7f32;
}

.rank-badge-home {
  position: absolute;
  top: -20px;
  right: 20px;
  width: 50px;
  height: 50px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  font-weight: 700;
  color: #fff;
  box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}

.top-peminjam-card-home.gold .rank-badge-home {
  background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
}

.top-peminjam-card-home.silver .rank-badge-home {
  background: linear-gradient(135deg, #c0c0c0 0%, #e8e8e8 100%);
}

.top-peminjam-card-home.bronze .rank-badge-home {
  background: linear-gradient(135deg, #cd7f32 0%, #e6a55d 100%);
}

.peminjam-avatar-home {
  margin: 20px auto 20px;
  width: 120px;
  height: 120px;
  border-radius: 50%;
  overflow: hidden;
  border: 4px solid #e0e0e0;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.top-peminjam-card-home.gold .peminjam-avatar-home {
  border-color: #ffd700;
}

.top-peminjam-card-home.silver .peminjam-avatar-home {
  border-color: #c0c0c0;
}

.top-peminjam-card-home.bronze .peminjam-avatar-home {
  border-color: #cd7f32;
}

.peminjam-avatar-home img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.avatar-placeholder-home {
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 50px;
}

.peminjam-name-home {
  font-size: 20px;
  font-weight: 600;
  color: #333;
  margin-bottom: 15px;
}

.peminjam-stats-home {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
}

.peminjam-stats-home i {
  font-size: 24px;
  color: #667eea;
}

.stat-value-home {
  font-size: 32px;
  font-weight: 700;
  color: #1e3c72;
}

.stat-label-home {
  font-size: 14px;
  color: #666;
}

/* Responsive */
@media (max-width: 991px) {
  .hero-title-home {
    font-size: 32px;
  }
  
  .section-title-center {
    font-size: 28px;
  }
  
  .quick-nav-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 767px) {
  .hero-section-home {
    padding: 56px 0;
    min-height: 300px;
  }
  
  .hero-title-home {
    font-size: 24px;
  }
  
  .hero-subtitle-home {
    font-size: 16px;
  }
  
  .stat-card-modern {
    flex-direction: column;
    text-align: center;
  }
  
  .stat-icon-modern {
    margin-right: 0;
    margin-bottom: 15px;
  }
  
  .section-header-modern {
    flex-direction: column;
    align-items: flex-start;
    gap: 15px;
  }
  
  .services-section,
  .top-peminjam-section {
    padding: 40px 0;
  }
  
  .btn-reward {
    font-size: 12px;
    padding: 8px 15px;
  }
}

/* Reward Button Styling */
.peminjam-reward-section {
  margin-top: 20px;
  padding-top: 20px;
  border-top: 1px solid #f0f0f0;
}

.btn-reward {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  border: none;
  padding: 10px 20px;
  border-radius: 25px;
  font-weight: 600;
  font-size: 14px;
  cursor: pointer;
  transition: all 0.3s;
  width: 100%;
  box-shadow: 0 3px 10px rgba(102, 126, 234, 0.3);
}

.btn-reward:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
  background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}

.btn-reward:active {
  transform: translateY(0);
}

.btn-reward i {
  margin-right: 8px;
}

.top-peminjam-card-home.gold .btn-reward {
  background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
  color: #333;
  box-shadow: 0 3px 10px rgba(255, 215, 0, 0.3);
}

.top-peminjam-card-home.gold .btn-reward:hover {
  background: linear-gradient(135deg, #ffed4e 0%, #ffd700 100%);
  box-shadow: 0 5px 15px rgba(255, 215, 0, 0.4);
}

.top-peminjam-card-home.silver .btn-reward {
  background: linear-gradient(135deg, #c0c0c0 0%, #e8e8e8 100%);
  color: #333;
  box-shadow: 0 3px 10px rgba(192, 192, 192, 0.3);
}

.top-peminjam-card-home.silver .btn-reward:hover {
  background: linear-gradient(135deg, #e8e8e8 0%, #c0c0c0 100%);
  box-shadow: 0 5px 15px rgba(192, 192, 192, 0.4);
}

.top-peminjam-card-home.bronze .btn-reward {
  background: linear-gradient(135deg, #cd7f32 0%, #e6a55d 100%);
  color: #fff;
  box-shadow: 0 3px 10px rgba(205, 127, 50, 0.3);
}

.top-peminjam-card-home.bronze .btn-reward:hover {
  background: linear-gradient(135deg, #e6a55d 0%, #cd7f32 100%);
  box-shadow: 0 5px 15px rgba(205, 127, 50, 0.4);
}

/* Reward Modal */
.reward-modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgba(0,0,0,0.5);
}

.reward-modal-content {
  background-color: #fff;
  margin: 10% auto;
  padding: 30px;
  border-radius: 15px;
  width: 90%;
  max-width: 500px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.3);
  animation: modalSlideIn 0.3s;
}

@keyframes modalSlideIn {
  from {
    transform: translateY(-50px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

.reward-modal-header {
  text-align: center;
  margin-bottom: 25px;
}

.reward-modal-header h3 {
  color: #2c3e50;
  font-size: 24px;
  margin-bottom: 10px;
}

.reward-modal-header i {
  font-size: 48px;
  color: #ffd700;
  margin-bottom: 15px;
}

.reward-modal-body {
  margin-bottom: 25px;
}

.reward-info-item {
  display: flex;
  justify-content: space-between;
  padding: 12px 0;
  border-bottom: 1px solid #f0f0f0;
}

.reward-info-item:last-child {
  border-bottom: none;
}

.reward-info-label {
  font-weight: 600;
  color: #666;
}

.reward-info-value {
  color: #2c3e50;
  font-weight: 600;
}

.reward-modal-footer {
  display: flex;
  gap: 10px;
  justify-content: flex-end;
}

.btn-reward-confirm {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  border: none;
  padding: 12px 30px;
  border-radius: 25px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s;
}

.btn-reward-confirm:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.btn-reward-cancel {
  background: #e0e0e0;
  color: #666;
  border: none;
  padding: 12px 30px;
  border-radius: 25px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s;
}

.btn-reward-cancel:hover {
  background: #d0d0d0;
}
</style>

<!-- Reward Modal -->
<div id="rewardModal" class="reward-modal">
  <div class="reward-modal-content">
    <div class="reward-modal-header">
      <i class="fa fa-gift"></i>
      <h3>Beri Reward</h3>
    </div>
    <div class="reward-modal-body">
      <div class="reward-info-item">
        <span class="reward-info-label">Nama Siswa:</span>
        <span class="reward-info-value" id="rewardNama"></span>
      </div>
      <div class="reward-info-item">
        <span class="reward-info-label">ID Anggota:</span>
        <span class="reward-info-value" id="rewardId"></span>
      </div>
      <div class="reward-info-item">
        <span class="reward-info-label">Total Peminjaman:</span>
        <span class="reward-info-value" id="rewardTotal"></span>
      </div>
      <div class="reward-info-item">
        <span class="reward-info-label">Reward:</span>
        <span class="reward-info-value" style="color: #ffd700; font-size: 18px;">
          <i class="fa fa-star"></i> Poin Prestasi
        </span>
      </div>
    </div>
    <div class="reward-modal-footer">
      <button class="btn-reward-cancel" onclick="closeRewardModal()">Batal</button>
      <button class="btn-reward-confirm" onclick="confirmReward()">
        <i class="fa fa-check"></i> Berikan Reward
      </button>
    </div>
  </div>
</div>

<script>
var currentRewardData = {};

function beriReward(anggotaId, nama, totalPinjam) {
  currentRewardData = {
    anggotaId: anggotaId,
    nama: nama,
    totalPinjam: totalPinjam
  };
  
  document.getElementById('rewardNama').textContent = nama;
  document.getElementById('rewardId').textContent = anggotaId;
  document.getElementById('rewardTotal').textContent = totalPinjam + ' buku';
  
  document.getElementById('rewardModal').style.display = 'block';
}

function closeRewardModal() {
  document.getElementById('rewardModal').style.display = 'none';
  currentRewardData = {};
}

function confirmReward() {
  if (!currentRewardData.anggotaId) {
    alert('Data tidak valid');
    return;
  }
  
  // Tampilkan pesan sukses (untuk sementara, bisa dikembangkan dengan backend)
  alert('Reward berhasil diberikan kepada ' + currentRewardData.nama + '!\n\nTotal Peminjaman: ' + currentRewardData.totalPinjam + ' buku\nReward: Poin Prestasi');
  closeRewardModal();
  
  // Jika ada endpoint backend, bisa menggunakan AJAX:
  /*
  $.ajax({
    url: '<?= base_url("dashboard/beri_reward");?>',
    type: 'POST',
    data: {
      anggota_id: currentRewardData.anggotaId,
      nama: currentRewardData.nama,
      total_pinjam: currentRewardData.totalPinjam
    },
    dataType: 'json',
    success: function(response) {
      if(response.success) {
        alert('Reward berhasil diberikan kepada ' + currentRewardData.nama + '!');
        closeRewardModal();
        location.reload();
      } else {
        alert('Gagal memberikan reward: ' + (response.message || 'Terjadi kesalahan'));
      }
    },
    error: function() {
      alert('Terjadi kesalahan saat memberikan reward. Silakan coba lagi.');
    }
  });
  */
}

// Tutup modal saat klik di luar modal
window.onclick = function(event) {
  var modal = document.getElementById('rewardModal');
  if (event.target == modal) {
    closeRewardModal();
  }
};
/* Inisialisasi carousel hero (#heroBgCarousel) ada di petugas_footer_view agar jalan setelah DOM & jQuery siap */
</script>
