<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<!-- Hero Section -->
<div class="page-hero-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="page-hero-content">
          <h1 class="page-hero-title">
            <i class="fa fa-trophy"></i> Leaderboard Peminjam Terbanyak
          </h1>
          <p class="page-hero-subtitle">Top 10 Peminjam Teraktif Perpustakaan</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Info Section -->
<div class="info-section-leaderboard">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="info-card-leaderboard">
          <i class="fa fa-info-circle"></i>
          <span>Sistem Poin: 1 Buku = 10 Poin</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Content Section -->
<div class="page-content-section">
  <div class="container-fluid">
    <?php if(!empty($leaderboard)):?>
      <!-- Top 3 Podium -->
      <?php $top3 = array_slice($leaderboard, 0, 3);?>
      <?php if(!empty($top3)):?>
      <div class="row">
        <div class="col-md-12">
          <div class="podium-section">
            <h2 class="section-title-center">
              <i class="fa fa-star"></i> Top 3 Peminjam Terbanyak
            </h2>
            <div class="podium-container">
              <?php 
              $rankData = [
                ['rank' => 2, 'class' => 'silver', 'icon' => 'fa-medal', 'label' => 'Juara 2'],
                ['rank' => 1, 'class' => 'gold', 'icon' => 'fa-trophy', 'label' => 'Juara 1'],
                ['rank' => 3, 'class' => 'bronze', 'icon' => 'fa-award', 'label' => 'Juara 3']
              ];
              foreach($rankData as $rankInfo):
                $idx = $rankInfo['rank'] - 1;
                if(isset($top3[$idx])):
                  $row = $top3[$idx];
              ?>
              <div class="podium-item <?= $rankInfo['class'];?>">
                <div class="podium-rank-badge">
                  <i class="fa <?= $rankInfo['icon'];?>"></i>
                  <span><?= $rankInfo['label'];?></span>
                </div>
                <div class="podium-avatar">
                  <i class="fa fa-user-circle"></i>
                </div>
                <div class="podium-name"><?= htmlspecialchars($row['nama']);?></div>
                <div class="podium-id"><?= $row['anggota_id'];?></div>
                <div class="podium-stats">
                  <div class="stat-item">
                    <i class="fa fa-book"></i>
                    <span class="stat-value"><?= $row['total_pinjam'];?></span>
                    <span class="stat-label">Buku</span>
                  </div>
                  <div class="stat-item">
                    <i class="fa fa-star"></i>
                    <span class="stat-value"><?= $row['total_poin'];?></span>
                    <span class="stat-label">Poin</span>
                  </div>
                </div>
              </div>
              <?php endif; endforeach;?>
            </div>
          </div>
        </div>
      </div>
      <?php endif;?>
      
      <!-- Full Leaderboard Table -->
      <div class="row">
        <div class="col-md-12">
          <div class="modern-card">
            <div class="card-header-modern">
              <div class="card-title-modern">
                <i class="fa fa-list"></i> Daftar Lengkap Leaderboard
              </div>
            </div>
            <div class="card-body-modern">
              <div class="table-responsive-modern">
                <table id="example1" class="table table-modern data-table" width="100%">
                  <thead>
                    <tr>
                      <th>Rank</th>
                      <th>Medali</th>
                      <th>ID Anggota</th>
                      <th>Nama</th>
                      <th>Jenis Kelamin</th>
                      <th>Telepon</th>
                      <th>Total Pinjam</th>
                      <th>Total Poin</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $no=1;
                    foreach($leaderboard as $isi):
                      // Menentukan medali berdasarkan ranking
                      $medal = '';
                      $medal_class = '';
                      if($no == 1) {
                        $medal = '<i class="fa fa-trophy"></i>';
                        $medal_class = 'medal-gold';
                      } elseif($no == 2) {
                        $medal = '<i class="fa fa-medal"></i>';
                        $medal_class = 'medal-silver';
                      } elseif($no == 3) {
                        $medal = '<i class="fa fa-award"></i>';
                        $medal_class = 'medal-bronze';
                      } else {
                        $medal = '<i class="fa fa-star"></i>';
                        $medal_class = 'medal-default';
                      }
                    ?>
                    <tr>
                      <td>
                        <strong class="rank-number">#<?= $no;?></strong>
                      </td>
                      <td>
                        <div class="medal-icon <?= $medal_class;?>">
                          <?= $medal;?>
                        </div>
                      </td>
                      <td><strong><?= $isi['anggota_id'];?></strong></td>
                      <td><?= htmlspecialchars($isi['nama']);?></td>
                      <td><?= htmlspecialchars($isi['jenkel']);?></td>
                      <td><?= htmlspecialchars($isi['telepon']);?></td>
                      <td>
                        <span class="badge badge-info"><?= $isi['total_pinjam'];?> Buku</span>
                      </td>
                      <td>
                        <span class="badge badge-success"><?= $isi['total_poin'];?> Poin</span>
                      </td>
                    </tr>
                    <?php $no++; endforeach;?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php else:?>
      <div class="row">
        <div class="col-md-12">
          <div class="modern-card">
            <div class="card-body-modern">
              <div class="text-center" style="padding: 60px 20px;">
                <i class="fa fa-trophy fa-4x" style="color: #ccc; margin-bottom: 20px;"></i>
                <h3 style="color: #999;">Belum Ada Data Leaderboard</h3>
                <p style="color: #999;">Data leaderboard akan muncul setelah ada peminjaman buku.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endif;?>
  </div>
</div>

<style>
/* Page Hero Section */
.page-hero-section {
  background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
  color: #fff;
  padding: 60px 0;
  position: relative;
  overflow: hidden;
}

.page-hero-section::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="1.5" fill="rgba(255,255,255,0.1)"/><rect x="50" y="30" width="3" height="3" fill="rgba(255,255,255,0.1)"/></svg>');
  opacity: 0.3;
}

.page-hero-content {
  position: relative;
  z-index: 1;
  text-align: center;
}

.page-hero-title {
  font-size: 42px;
  font-weight: 700;
  margin-bottom: 15px;
}

.page-hero-title i {
  margin-right: 15px;
}

.page-hero-subtitle {
  font-size: 18px;
  font-weight: 300;
  opacity: 0.95;
}

/* Info Section */
.info-section-leaderboard {
  padding: 20px 0;
  background: #fff;
}

.info-card-leaderboard {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 15px 25px;
  border-radius: 8px;
  text-align: center;
  box-shadow: 0 3px 10px rgba(102, 126, 234, 0.3);
}

.info-card-leaderboard i {
  margin-right: 10px;
  font-size: 18px;
}

/* Page Content Section */
.page-content-section {
  padding: 40px 0;
  background: #f8f9fa;
  min-height: 60vh;
}

/* Podium Section */
.podium-section {
  margin-bottom: 40px;
}

.section-title-center {
  text-align: center;
  font-size: 32px;
  font-weight: 700;
  color: #1e3c72;
  margin-bottom: 30px;
}

.section-title-center i {
  margin-right: 10px;
  color: #ffd700;
}

.podium-container {
  display: flex;
  justify-content: center;
  align-items: flex-end;
  gap: 20px;
  margin-bottom: 30px;
  flex-wrap: wrap;
}

.podium-item {
  background: #fff;
  border-radius: 15px;
  padding: 25px 20px;
  text-align: center;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  transition: transform 0.3s;
  min-width: 200px;
  position: relative;
  overflow: hidden;
}

.podium-item:hover {
  transform: translateY(-5px);
}

.podium-item.gold {
  background: linear-gradient(135deg, #ffd700 0%, #ffa500 100%);
  color: #fff;
  order: 2;
  min-height: 280px;
}

.podium-item.silver {
  background: linear-gradient(135deg, #c0c0c0 0%, #a6a6a6 100%);
  color: #fff;
  order: 1;
  min-height: 250px;
}

.podium-item.bronze {
  background: linear-gradient(135deg, #cd7f32 0%, #b86b2d 100%);
  color: #fff;
  order: 3;
  min-height: 230px;
}

.podium-rank-badge {
  position: absolute;
  top: 15px;
  right: 15px;
  background: rgba(255,255,255,0.2);
  padding: 5px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.podium-rank-badge i {
  margin-right: 5px;
}

.podium-avatar {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background: rgba(255,255,255,0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 20px auto 15px;
  font-size: 50px;
  border: 3px solid rgba(255,255,255,0.3);
}

.podium-name {
  font-size: 20px;
  font-weight: 700;
  margin-bottom: 8px;
  word-break: break-word;
}

.podium-id {
  font-size: 14px;
  opacity: 0.9;
  margin-bottom: 20px;
}

.podium-stats {
  display: flex;
  justify-content: center;
  gap: 20px;
  margin-top: 15px;
}

.stat-item {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.stat-item i {
  font-size: 20px;
  margin-bottom: 5px;
}

.stat-value {
  font-size: 24px;
  font-weight: 700;
  margin-bottom: 3px;
}

.stat-label {
  font-size: 12px;
  opacity: 0.9;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

/* Modern Card */
.modern-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.08);
  overflow: hidden;
  margin-bottom: 30px;
}

.card-header-modern {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 20px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-title-modern {
  font-size: 24px;
  font-weight: 600;
}

.card-title-modern i {
  margin-right: 10px;
}

.card-body-modern {
  padding: 30px;
}

/* Table Modern */
.table-responsive-modern {
  overflow-x: auto;
}

.table-modern {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
}

.table-modern thead {
  background: #f8f9fa;
}

.table-modern thead th {
  padding: 15px;
  text-align: left;
  font-weight: 600;
  color: #333;
  border-bottom: 2px solid #e0e0e0;
  text-transform: uppercase;
  font-size: 12px;
  letter-spacing: 0.5px;
}

.table-modern tbody tr {
  transition: background 0.3s;
}

.table-modern tbody tr:hover {
  background: #f8f9fa;
}

.table-modern tbody td {
  padding: 15px;
  border-bottom: 1px solid #f0f0f0;
  vertical-align: middle;
}

.rank-number {
  font-size: 18px;
  color: #667eea;
}

.medal-icon {
  font-size: 24px;
  display: inline-block;
}

.medal-gold {
  color: #ffd700;
}

.medal-silver {
  color: #c0c0c0;
}

.medal-bronze {
  color: #cd7f32;
}

.medal-default {
  color: #667eea;
}

.badge {
  padding: 6px 12px;
  border-radius: 4px;
  font-weight: 600;
  font-size: 12px;
}

.badge-info {
  background: #17a2b8;
  color: #fff;
}

.badge-success {
  background: #28a745;
  color: #fff;
}

/* Responsive */
@media (max-width: 991px) {
  .podium-container {
    flex-direction: column;
    align-items: center;
  }
  
  .podium-item {
    order: initial !important;
    min-height: auto !important;
    width: 100%;
    max-width: 300px;
  }
}

@media (max-width: 767px) {
  .page-hero-title {
    font-size: 28px;
  }
  
  .page-hero-subtitle {
    font-size: 16px;
  }
  
  .section-title-center {
    font-size: 24px;
  }
  
  .card-header-modern {
    flex-direction: column;
    gap: 15px;
    align-items: flex-start;
  }
  
  .card-body-modern {
    padding: 15px;
  }
  
  .table-modern {
    font-size: 14px;
  }
  
  .table-modern thead th,
  .table-modern tbody td {
    padding: 10px;
  }
  
  .podium-stats {
    flex-direction: column;
    gap: 10px;
  }
}
</style>

