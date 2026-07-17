<?php if(! defined('BASEPATH')) exit('No direct script access allowed');?>

<!-- Hero Section -->
<div class="page-hero-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="page-hero-content text-center">
          <h1 class="page-hero-title">
            <i class="fa fa-sign-out" style="color: #28a745;"></i> Proses Pengembalian Buku
          </h1>
          <p class="page-hero-subtitle">Konfirmasi pengembalian untuk <strong><?= $pinjam->pinjam_id ?></strong></p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Content -->
<div class="page-content-section">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="modern-card">
          <div class="card-body-modern text-center py-5">
            
            <!-- Summary Card -->
            <div class="summary-return-card mb-4 p-4">
              <div class="row">
                <div class="col-md-6">
                  <div class="info-item">
                    <i class="fa fa-calendar"></i>
                    <div>
                      <strong>Tgl Pinjam</strong><br>
                      <?= date('d M Y', strtotime($pinjam->tgl_pinjam)) ?>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="info-item">
                    <i class="fa fa-calendar-times"></i>
                    <div>
                      <strong>Jatuh Tempo</strong><br>
                      <?= date('d M Y', strtotime($pinjam->tgl_balik)) ?>
                    </div>
                  </div>
                </div>
              </div>
              <hr>
              <div class="row">
                <div class="col-md-6">
                  <div class="member-info">
                    <i class="fa fa-user"></i>
                    <div>
                      <strong><?= $pinjam->anggota_id ?></strong><br>
                      <?php $user = $this->M_Admin->get_tableid_edit('tbl_login','anggota_id',$pinjam->anggota_id); ?>
                      <?= $user->nama ?>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 text-md-right">
                  <?php 
                    $pinjam_id = $pinjam->pinjam_id;
                    $denda = $this->db->query("SELECT * FROM tbl_denda WHERE pinjam_id = '$pinjam_id'");
                    $jml = $this->db->query("SELECT * FROM tbl_pinjam WHERE pinjam_id = '$pinjam_id'")->num_rows();
                    $total_denda = $denda->row();
                  ?>
                  <div class="denda-preview">
                    <h3><?= $this->M_Admin->rp($total_denda ? $total_denda->denda : 0); ?></h3>
                    <span class="denda-label">Total Denda</span>
                    <?php if($total_denda && $total_denda->denda > 0): ?>
                      <small class="text-warning">* Sudah dihitung otomatis</small>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons mt-5">
              <a href="<?= base_url('transaksi/prosespinjam?kembali='.$pinjam->pinjam_id); ?>" 
                 class="btn btn-modern-success btn-lg mr-3 mb-3" style="min-width: 160px;">
                <i class="fa fa-check"></i> Konfirmasi Kembali
              </a>
              <a href="<?= base_url('transaksi'); ?>" class="btn btn-modern-secondary btn-lg mb-3" style="min-width: 160px;">
                <i class="fa fa-arrow-left"></i> Kembali
              </a>
            </div>

            <div class="mt-4 pt-4 border-top">
              <small class="text-muted">
                <i class="fa fa-info-circle"></i> Sistem akan otomatis hitung denda berdasarkan hari terlambat × tarif denda aktif.
              </small>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.summary-return-card {
  background: linear-gradient(135deg, #f8f9ff 0%, #e8f0fe 100%);
  border-radius: 12px;
  border: 1px solid #e3f2fd;
}
.info-item {
  display: flex;
  align-items: center;
  margin-bottom: 20px;
}
.info-item i {
  font-size: 24px;
  color: #2196f3;
  margin-right: 15px;
  width: 40px;
}
.member-info {
  display: flex;
  align-items: center;
}
.member-info i {
  font-size: 20px;
  color: #666;
  margin-right: 12px;
  width: 30px;
}
.denda-preview h3 {
  color: #dc3545;
  font-size: 28px;
  font-weight: 700;
  margin: 0;
}
.denda-preview .denda-label {
  color: #666;
  font-size: 14px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}
.btn-modern-success {
  background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
  color: white !important;
  border: none;
  padding: 12px 30px;
  border-radius: 25px;
  font-weight: 600;
  transition: all 0.3s;
  box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}
.btn-modern-success:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
}
.btn-modern-secondary {
  background: #6c757d !important;
  color: white !important;
  border: none;
  padding: 12px 30px;
  border-radius: 25px;
  font-weight: 600;
  transition: all 0.3s;
}
.btn-modern-secondary:hover {
  background: #5a6268 !important;
  transform: translateY(-2px);
}
@media (max-width: 768px) {
  .action-buttons .btn {
    width: 100%;
    margin-bottom: 10px !important;
  }
}
</style>
