<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<!-- Hero Section -->
<div class="hero-section">
  <div class="container-fluid">
    <div class="hero-content">
      <h1 class="hero-title"><i class="fa fa-history"></i> Riwayat Peminjaman</h1>
      <p class="hero-subtitle">Lihat semua riwayat peminjaman buku Anda</p>
    </div>
  </div>
</div>

<!-- Main Content -->
<div class="container-fluid" style="padding: 0 30px;">
  <?php if(!empty($this->session->flashdata())){ echo $this->session->flashdata('pesan');}?>
  
  <!-- Stats Cards -->
  <div class="row student-stats">
    <div class="col-md-6 col-sm-6">
      <div class="stat-card aqua">
        <div class="stat-icon"><i class="fa fa-clock-o"></i></div>
        <div class="stat-label">Sedang Dipinjam</div>
        <div class="stat-value"><?= $pinjam_aktif->num_rows();?></div>
        <small>Belum dikembalikan</small>
      </div>
    </div>
    <div class="col-md-6 col-sm-6">
      <div class="stat-card green">
        <div class="stat-icon"><i class="fa fa-check"></i></div>
        <div class="stat-label">Sudah Dikembalikan</div>
        <div class="stat-value"><?= $pinjam_selesai->num_rows();?></div>
        <small>Riwayat selesai</small>
      </div>
    </div>
  </div>

  <!-- Content Section -->
  <div class="content-section">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <!-- Nav tabs -->
          <ul class="nav nav-tabs modern-tabs" role="tablist">
            <li role="presentation" class="active">
              <a href="#aktif" aria-controls="aktif" role="tab" data-toggle="tab">
                <i class="fa fa-clock-o"></i> Sedang Dipinjam 
                <span class="badge badge-warning"><?= $pinjam_aktif->num_rows();?></span>
              </a>
            </li>
            <li role="presentation">
              <a href="#selesai" aria-controls="selesai" role="tab" data-toggle="tab">
                <i class="fa fa-check-circle"></i> Sudah Dikembalikan 
                <span class="badge badge-success"><?= $pinjam_selesai->num_rows();?></span>
              </a>
            </li>
          </ul>

          <!-- Tab panes -->
          <div class="tab-content modern-tab-content">
            <!-- Tab Sedang Dipinjam -->
            <div role="tabpanel" class="tab-pane active" id="aktif">
              <div class="timeline-container">
                <?php 
                  if($pinjam_aktif->num_rows() > 0):
                    foreach($pinjam_aktif->result_array() as $isi):
                      $pinjam_id = $isi['pinjam_id'];
                      $jml = $this->db->query("SELECT * FROM tbl_pinjam WHERE pinjam_id = '$pinjam_id'")->num_rows();
                      
                      // Hitung sisa waktu
                      $date1 = strtotime(date('Y-m-d'));
                      $date2 = strtotime($isi['tgl_balik']);
                      $diff = $date2 - $date1;
                      $sisa_hari = floor($diff / (60*60*24));
                      
                      // Get buku yang dipinjam
                      $buku_list = $this->db->query("
                        SELECT b.title, b.sampul, k.nama_kategori 
                        FROM tbl_pinjam p 
                        LEFT JOIN tbl_buku b ON p.buku_id = b.buku_id 
                        LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori 
                        WHERE p.pinjam_id = ? 
                        LIMIT 3
                      ", array($pinjam_id))->result_array();
                ?>
                <div class="timeline-item">
                  <div class="timeline-icon active">
                    <i class="fa fa-bookmark"></i>
                  </div>
                  <div class="timeline-content">
                    <div class="timeline-header">
                      <strong><?= $isi['pinjam_id'];?></strong>
                      <span class="label label-warning"><?= $isi['status'];?></span>
                    </div>
                    <div class="timeline-books">
                      <?php foreach($buku_list as $buku): ?>
                        <div class="book-item-mini">
                          <?php if(!empty($buku['sampul']) && $buku['sampul'] !== "0"): ?>
                            <img src="<?= base_url('assets_style/image/buku/'.$buku['sampul']);?>" alt="<?= htmlspecialchars($buku['title']);?>">
                          <?php else: ?>
                            <div class="book-placeholder-mini"><i class="fa fa-book"></i></div>
                          <?php endif;?>
                          <span class="book-title-mini" title="<?= htmlspecialchars($buku['title']);?>">
                            <?= htmlspecialchars($buku['title']);?>
                          </span>
                        </div>
                      <?php endforeach;?>
                      <?php if($jml > 3): ?>
                        <div class="book-item-mini more">
                          <div class="book-placeholder-mini"><i class="fa fa-ellipsis-h"></i></div>
                          <span class="book-title-mini">+<?= $jml - 3;?> buku lainnya</span>
                        </div>
                      <?php endif;?>
                    </div>
                    <div class="timeline-details">
                      <div class="detail-item">
                        <i class="fa fa-calendar"></i>
                        <span>Pinjam: <?= $isi['tgl_pinjam'];?></span>
                      </div>
                      <div class="detail-item">
                        <i class="fa fa-calendar-check-o"></i>
                        <span>Tempo: <?= $isi['tgl_balik'];?></span>
                      </div>
                      <div class="detail-item">
                        <i class="fa fa-clock-o"></i>
                        <span>
                          <?php if($sisa_hari >= 0): ?>
                            <span class="text-success">Sisa <?= $sisa_hari;?> hari</span>
                          <?php else: ?>
                            <span class="text-danger">Terlambat <?= abs($sisa_hari);?> hari</span>
                          <?php endif;?>
                        </span>
                      </div>
                      <?php if($sisa_hari < 0): ?>
                        <div class="detail-item">
                          <i class="fa fa-money"></i>
                          <span class="text-danger">
                            <?php 
                              $dd = $this->M_Admin->get_tableid_edit('tbl_biaya_denda','stat','Aktif'); 
                              $harga_denda = (!empty($dd) && isset($dd->harga_denda)) ? $dd->harga_denda : 0;
                              $total_denda = $jml * ($harga_denda * abs($sisa_hari));
                              echo 'Denda: '.$this->M_Admin->rp($total_denda);
                            ?>
                          </span>
                        </div>
                      <?php endif;?>
                    </div>
                    <div class="timeline-actions" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                      <a href="<?= base_url('transaksi/detailpinjam/'.$isi['pinjam_id']);?>" class="btn btn-primary btn-sm">
                        <i class="fa fa-eye"></i> Lihat Detail
                      </a>
                      <?php if($isi['status'] == 'Dipinjam'): ?>
                        <a href="<?= base_url('transaksi/minta_kembali/'.$isi['pinjam_id']);?>" 
                           onclick="return confirm('Apakah Anda yakin ingin mengembalikan buku ini? Permintaan Anda akan dikirim ke petugas untuk disetujui.');" 
                           class="btn btn-warning btn-sm">
                          <i class="fa fa-reply"></i> Kembalikan Buku
                        </a>
                      <?php elseif($isi['status'] == 'Menunggu Pengembalian'): ?>
                        <span class="label label-warning" style="padding: 5px 10px; font-weight: 600; font-size: 11px;">
                          <i class="fa fa-clock-o"></i> Menunggu Persetujuan Pengembalian
                        </span>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
                <?php 
                  endforeach;
                else:
                ?>
                <div class="empty-state">
                  <i class="fa fa-book fa-4x"></i>
                  <p>Tidak ada buku yang sedang dipinjam.</p>
                </div>
                <?php endif;?>
              </div>
            </div>

            <!-- Tab Sudah Dikembalikan -->
            <div role="tabpanel" class="tab-pane" id="selesai">
              <div class="timeline-container">
                <?php 
                  if($pinjam_selesai->num_rows() > 0):
                    foreach($pinjam_selesai->result_array() as $isi):
                      $pinjam_id = $isi['pinjam_id'];
                      $denda = $this->db->query("SELECT * FROM tbl_denda WHERE pinjam_id = '$pinjam_id'");
                      $total_denda = $denda->row();
                      
                      // Get buku yang dipinjam
                      $buku_list = $this->db->query("
                        SELECT b.title, b.sampul, k.nama_kategori 
                        FROM tbl_pinjam p 
                        LEFT JOIN tbl_buku b ON p.buku_id = b.buku_id 
                        LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori 
                        WHERE p.pinjam_id = ? 
                        LIMIT 3
                      ", array($pinjam_id))->result_array();
                ?>
                <div class="timeline-item">
                  <div class="timeline-icon success">
                    <i class="fa fa-check"></i>
                  </div>
                  <div class="timeline-content">
                    <div class="timeline-header">
                      <strong><?= $isi['pinjam_id'];?></strong>
                      <span class="label label-success"><?= $isi['status'];?></span>
                    </div>
                    <div class="timeline-books">
                      <?php foreach($buku_list as $buku): ?>
                        <div class="book-item-mini">
                          <?php if(!empty($buku['sampul']) && $buku['sampul'] !== "0"): ?>
                            <img src="<?= base_url('assets_style/image/buku/'.$buku['sampul']);?>" alt="<?= htmlspecialchars($buku['title']);?>">
                          <?php else: ?>
                            <div class="book-placeholder-mini"><i class="fa fa-book"></i></div>
                          <?php endif;?>
                          <span class="book-title-mini" title="<?= htmlspecialchars($buku['title']);?>">
                            <?= htmlspecialchars($buku['title']);?>
                          </span>
                        </div>
                      <?php endforeach;?>
                    </div>
                    <div class="timeline-details">
                      <div class="detail-item">
                        <i class="fa fa-calendar"></i>
                        <span>Pinjam: <?= $isi['tgl_pinjam'];?></span>
                      </div>
                      <div class="detail-item">
                        <i class="fa fa-calendar-check-o"></i>
                        <span>Tempo: <?= $isi['tgl_balik'];?></span>
                      </div>
                      <div class="detail-item">
                        <i class="fa fa-undo"></i>
                        <span>Kembali: <?= ($isi['tgl_kembali'] != '0' && !empty($isi['tgl_kembali'])) ? $isi['tgl_kembali'] : '-';?></span>
                      </div>
                      <?php if($denda->num_rows() > 0 && !empty($total_denda->denda)): ?>
                        <div class="detail-item">
                          <i class="fa fa-money"></i>
                          <span class="text-warning">Denda: <?= $this->M_Admin->rp($total_denda->denda);?></span>
                        </div>
                      <?php endif;?>
                    </div>
                    <div class="timeline-actions">
                      <a href="<?= base_url('transaksi/detailpinjam/'.$isi['pinjam_id']);?>" class="btn btn-primary btn-sm">
                        <i class="fa fa-eye"></i> Lihat Detail
                      </a>
                    </div>
                  </div>
                </div>
                <?php 
                  endforeach;
                else:
                ?>
                <div class="empty-state">
                  <i class="fa fa-check-circle fa-4x"></i>
                  <p>Belum ada riwayat pengembalian buku.</p>
                </div>
                <?php endif;?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.modern-tabs {
  border-bottom: 2px solid #e0e0e0;
  margin-bottom: 20px;
}

.modern-tabs > li > a {
  border: none;
  border-radius: 0;
  padding: 15px 25px;
  color: #666;
  font-weight: 500;
  transition: all 0.3s;
}

.modern-tabs > li > a:hover {
  background: #f5f5f5;
  color: #1e3c72;
}

.modern-tabs > li.active > a {
  color: #1e3c72;
  border-bottom: 3px solid #1e3c72;
  background: transparent;
}

.modern-tab-content {
  padding: 20px 0;
}

.timeline-container {
  position: relative;
}

.timeline-item {
  display: flex;
  margin-bottom: 25px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  overflow: hidden;
  transition: transform 0.3s, box-shadow 0.3s;
}

.timeline-item:hover {
  transform: translateY(-3px);
  box-shadow: 0 5px 20px rgba(0,0,0,0.12);
}

.timeline-icon {
  width: 60px;
  min-width: 60px;
  height: auto;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  color: #fff;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.timeline-icon.success {
  background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
}

.timeline-icon.active {
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.timeline-content {
  flex: 1;
  padding: 20px;
}

.timeline-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
  padding-bottom: 10px;
  border-bottom: 1px solid #f0f0f0;
}

.timeline-books {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 15px;
}

.book-item-mini {
  display: flex;
  align-items: center;
  background: #f8f9fa;
  border-radius: 8px;
  padding: 8px;
  max-width: 200px;
}

.book-item-mini img {
  width: 40px;
  height: 50px;
  object-fit: cover;
  border-radius: 4px;
  margin-right: 8px;
}

.book-placeholder-mini {
  width: 40px;
  height: 50px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  margin-right: 8px;
  font-size: 18px;
}

.book-title-mini {
  font-size: 12px;
  color: #333;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  max-width: 140px;
}

.timeline-details {
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
  margin-bottom: 15px;
}

.detail-item {
  display: flex;
  align-items: center;
  font-size: 13px;
  color: #666;
}

.detail-item i {
  margin-right: 8px;
  color: #999;
  width: 16px;
}

.timeline-actions {
  margin-top: 10px;
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: #999;
}

.empty-state i {
  margin-bottom: 15px;
  opacity: 0.5;
}

.empty-state p {
  font-size: 16px;
  margin: 0;
}

@media (max-width: 767px) {
  .timeline-item {
    flex-direction: column;
  }
  
  .timeline-icon {
    width: 100%;
    height: 50px;
  }
  
  .timeline-details {
    flex-direction: column;
    gap: 10px;
  }
  
  .book-item-mini {
    max-width: 100%;
  }
}
</style>

