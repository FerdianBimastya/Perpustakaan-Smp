<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<!-- Hero Section -->
<div class="page-hero-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="page-hero-content">
          <h1 class="page-hero-title">
            <i class="fa fa-users"></i> Laporan Anggota
          </h1>
          <p class="page-hero-subtitle">Laporan lengkap data anggota perpustakaan</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Content Section -->
<div class="page-content-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="modern-card">
          <div class="card-header-modern">
            <div class="card-title-modern">
              <i class="fa fa-list"></i> Data Anggota Perpustakaan
            </div>
            <div class="card-actions">
              <a href="<?= base_url('laporan/cetak_anggota' . (!empty($tanggal_mulai) && !empty($tanggal_selesai) ? '?tanggal_mulai='.$tanggal_mulai.'&tanggal_selesai='.$tanggal_selesai : ''));?>" target="_blank" class="btn btn-modern-primary">
                <i class="fa fa-print"></i> Cetak Laporan
              </a>
              <a href="<?= base_url('laporan/cetak_anggota' . (!empty($tanggal_mulai) && !empty($tanggal_selesai) ? '?tanggal_mulai='.$tanggal_mulai.'&tanggal_selesai='.$tanggal_selesai.'&download=doc' : '?download=doc'));?>" target="_blank" class="btn btn-modern-secondary" style="margin-left: 8px;">
                <i class="fa fa-file-word-o"></i> Export Word
              </a>
            </div>
          </div>
          <div class="card-body-modern">
            <!-- Filter Tanggal -->
            <div class="filter-box" style="background: #f8fafc; padding: 20px; border-radius: 8px; margin-bottom: 25px; border: 1px solid #e2e8f0;">
              <form method="GET" action="" class="form-inline" style="margin: 0;">
                <div class="form-group" style="margin-right: 15px; margin-bottom: 0; display: inline-block;">
                  <label for="tanggal_mulai" style="margin-right: 8px; font-weight: 600; color: #475569;">Dari Tanggal:</label>
                  <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" value="<?= isset($tanggal_mulai) ? $tanggal_mulai : ''; ?>" required style="border-radius: 6px; border: 1px solid #cbd5e1; display: inline-block; width: auto;">
                </div>
                <div class="form-group" style="margin-right: 15px; margin-bottom: 0; display: inline-block;">
                  <label for="tanggal_selesai" style="margin-right: 8px; font-weight: 600; color: #475569;">Sampai Tanggal:</label>
                  <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" value="<?= isset($tanggal_selesai) ? $tanggal_selesai : ''; ?>" required style="border-radius: 6px; border: 1px solid #cbd5e1; display: inline-block; width: auto;">
                </div>
                <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; font-weight: 600; padding: 6px 18px; border-radius: 6px; color: #fff;">
                  <i class="fa fa-filter"></i> Filter
                </button>
                <?php if(!empty($tanggal_mulai) && !empty($tanggal_selesai)): ?>
                  <a href="<?= base_url($this->uri->uri_string()); ?>" class="btn btn-default" style="margin-left: 8px; border-radius: 6px; font-weight: 600; border: 1px solid #cbd5e1; background: #fff; color: #475569; padding: 6px 18px;">
                    <i class="fa fa-refresh"></i> Reset
                  </a>
                <?php endif; ?>
              </form>
            </div>
            <div class="table-responsive-modern">
              <table id="example1" class="table table-modern data-table" width="100%">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>ID Anggota</th>
                    <th>Nama</th>
                    <th>TTL</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Tgl Bergabung</th>
                    <th>Total Pinjam</th>
                    <th>Sedang Pinjam</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no=1; foreach($anggota as $isi):?>
                  <tr>
                    <td><?= $no;?></td>
                    <td><strong><?= htmlspecialchars($isi['anggota_id']);?></strong></td>
                    <td><?= htmlspecialchars($isi['nama']);?></td>
                    <td><?= htmlspecialchars($isi['tempat_lahir']);?>, <?= $isi['tgl_lahir'];?></td>
                    <td><?= htmlspecialchars($isi['jenkel']);?></td>
                    <td><?= htmlspecialchars($isi['alamat']);?></td>
                    <td><?= htmlspecialchars($isi['telepon']);?></td>
                    <td><?= htmlspecialchars($isi['email']);?></td>
                    <td><?= $isi['tgl_bergabung'];?></td>
                    <td>
                      <span class="badge badge-info"><?= $isi['total_pinjam'];?></span>
                    </td>
                    <td>
                      <?php if($isi['sedang_pinjam'] > 0):?>
                        <span class="badge badge-warning"><?= $isi['sedang_pinjam'];?></span>
                      <?php else:?>
                        <span class="badge badge-success">0</span>
                      <?php endif;?>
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
  </div>
</div>

<style>
/* Include styles from peminjaman_view_petugas */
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

.page-content-section {
  padding: 40px 0;
  background: #f8f9fa;
  min-height: 60vh;
}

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

.card-actions {
  display: flex;
  gap: 10px;
}

.btn-modern-primary {
  background: #fff;
  color: #667eea;
  padding: 10px 20px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s;
  border: none;
}

.btn-modern-primary:hover {
  background: rgba(255,255,255,0.9);
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.card-body-modern {
  padding: 30px;
}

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

.badge {
  padding: 5px 10px;
  border-radius: 4px;
  font-weight: 600;
  font-size: 12px;
}

.badge-info {
  background: #17a2b8;
  color: #fff;
}

.badge-warning {
  background: #ffc107;
  color: #333;
}

.badge-success {
  background: #28a745;
  color: #fff;
}

@media (max-width: 767px) {
  .page-hero-title {
    font-size: 28px;
  }
  
  .page-hero-subtitle {
    font-size: 16px;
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
}
</style>

