<?php if(! defined('BASEPATH')) exit('No direct script access allowed');?>

<!-- Hero Section -->
<div class="page-hero-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="page-hero-content">
          <h1 class="page-hero-title">
            <i class="fa fa-archive"></i> Buku di Rak: <?= $rak->nama_rak;?>
          </h1>
          <p class="page-hero-subtitle">
            <?= count($buku);?> Buku tersedia | <strong><?= $rak->nama_rak;?></strong>
          </p>
          <a href="<?= base_url('data/rak');?>" class="btn btn-modern-secondary">
            <i class="fa fa-arrow-left"></i> Kembali ke Rak
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Stats Cards -->
<div class="stats-section py-4 bg-light">
  <div class="container-fluid">
    <div class="row text-center">
      <div class="col-md-3 col-sm-6 mb-3">
        <div class="stat-card">
          <h2><?= count($buku);?></h2>
          <p>Total Buku</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-3">
        <div class="stat-card">
          <h2>
            <?php 
            $total_stok = 0;
            foreach($buku as $b) $total_stok += $b['jml'];
            echo $total_stok;
            ?>
          </h2>
          <p>Total Stok</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-3">
        <div class="stat-card">
          <h2>
            <?php 
            $dipinjam = 0;
            foreach($buku as $b) {
              $id = $b['buku_id'];
              $dd = $this->db->query("SELECT COUNT(*) as cnt FROM tbl_pinjam WHERE buku_id='$id' AND status='Dipinjam'")->row();
              $dipinjam += $dd->cnt;
            }
            echo $dipinjam;
            ?>
          </h2>
          <p>Sedang Dipinjam</p>
        </div>
      </div>
      <div class="col-md-3 col-sm-6 mb-3">
        <div class="stat-card">
          <h2><?= $total_stok - $dipinjam;?></h2>
          <p>Tersedia</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Books Grid -->
<div class="page-content-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="modern-card">
          <div class="card-header-modern">
            <h4><i class="fa fa-list"></i> Daftar Buku di <?= $rak->nama_rak;?></h4>
          </div>
          <div class="card-body-modern">
            <?php if(!empty($buku) && count($buku) > 0):?>
              <div class="table-responsive-modern">
                <table class="table table-modern data-table" id="rakBooksTable">
                  <thead>
                    <tr>
                      <th width="80">Sampul</th>
                      <th>ID Buku</th>
                      <th>ISBN</th>
                      <th>Judul</th>
                      <th>Kategori</th>
                      <th>Pengarang</th>
                      <th>Penerbit</th>
                      <th>Tahun</th>
                      <th>Stok</th>
                      <th>Dipinjam</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no=1; foreach($buku as $isi): 
                      $dipinjam_count = $this->db->query("SELECT COUNT(*) as cnt FROM tbl_pinjam WHERE buku_id='{$isi['buku_id']}' AND status='Dipinjam'")->row()->cnt;
                    ?>
                    <tr>
                      <td>
                        <?php if(!empty($isi['sampul']) && $isi['sampul'] != "0"):?>
                          <img src="<?= base_url('assets_style/image/buku/'.$isi['sampul']); ?>" 
                               class="book-cover" alt="<?= $isi['title'];?>">
                        <?php else:?>
                          <div class="no-cover"><i class="fa fa-book"></i></div>
                        <?php endif;?>
                      </td>
                      <td><strong><?= $isi['buku_id']; ?></strong></td>
                      <td><?= $isi['isbn']; ?></td>
                      <td>
                        <strong><?= $isi['title']; ?></strong>
                        <?php if($this->session->userdata('level') == 'Petugas'): ?>
                          <br><small class="text-muted">ID: <?= $isi['id_buku']; ?></small>
                        <?php endif; ?>
                      </td>
                      <td>
                        <span class="badge badge-info"><?= $isi['nama_kategori']; ?></span>
                      </td>
                      <td><?= $isi['pengarang']; ?></td>
                      <td><?= $isi['penerbit']; ?></td>
                      <td><?= $isi['thn_buku']; ?></td>
                      <td>
                        <span class="badge badge-success"><?= $isi['jml']; ?></span>
                      </td>
                      <td>
                        <span class="badge badge-warning"><?= $dipinjam_count; ?></span>
                      </td>
                      <td>
                        <div class="btn-group-modern">
                          <a href="<?= base_url('data/bukudetail/'.$isi['id_buku']); ?>" 
                             class="btn btn-primary btn-sm" title="Detail">
                            <i class="fa fa-eye"></i>
                          </a>
                          <?php if($this->session->userdata('level') == 'Petugas'): ?>
                            <a href="<?= base_url('data/bukuedit/'.$isi['id_buku']); ?>" 
                               class="btn btn-success btn-sm" title="Edit">
                              <i class="fa fa-edit"></i>
                            </a>
                          <?php endif; ?>
                        </div>
                      </td>
                    </tr>
                    <?php $no++; endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <div class="empty-state">
                <div class="empty-icon">
                  <i class="fa fa-archive fa-4x"></i>
                </div>
                <h4>Rak <?= $rak->nama_rak;?> Kosong</h4>
                <p>Tambahkan buku ke rak ini melalui menu Data Buku.</p>
                <a href="<?= base_url('data'); ?>" class="btn btn-modern-primary">
                  <i class="fa fa-plus"></i> Tambah Buku
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.page-hero-section {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 60px 0;
}
.page-hero-title {
  font-size: 36px;
  font-weight: 700;
  margin-bottom: 10px;
}
.page-hero-subtitle {
  font-size: 18px;
  opacity: 0.9;
  margin-bottom: 20px;
}
.btn-modern-secondary {
  background: #6c757d;
  color: white;
  padding: 10px 20px;
  border-radius: 25px;
  text-decoration: none;
  font-weight: 500;
}
.stats-section {
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}
.stat-card {
  background: white;
  padding: 25px 15px;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.stat-card h2 {
  color: #667eea;
  font-size: 32px;
  font-weight: 700;
  margin: 0;
}
.stat-card p {
  color: #666;
  margin: 0;
  font-size: 14px;
}
.book-cover {
  width: 60px;
  height: 80px;
  object-fit: cover;
  border-radius: 6px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
.no-cover {
  width: 60px;
  height: 80px;
  background: #f8f9fa;
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #999;
  font-size: 24px;
}
.empty-state {
  text-align: center;
  padding: 60px 20px;
}
.empty-icon i {
  color: #dee2e6;
  margin-bottom: 20px;
}
.table-modern thead th {
  background: #f8f9fa;
  font-weight: 600;
  border: none;
  padding: 15px;
}
.btn-group-modern .btn {
  margin: 0 2px;
  border-radius: 6px !important;
}
@media (max-width: 768px) {
  .page-hero-title { font-size: 28px; }
  .stats-section .col-md-3 { margin-bottom: 20px; }
}
</style>
