<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<!-- Hero Section -->
<div class="page-hero-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="page-hero-content">
          <h1 class="page-hero-title">
            <i class="fa fa-download"></i> Data Pengembalian
          </h1>
          <p class="page-hero-subtitle">Kelola transaksi pengembalian buku dan hitung denda otomatis</p>
        </div>
      </div>
    </div>
  </div>
</div>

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

<!-- Content Section -->
<div class="page-content-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="modern-card">
          <div class="card-header-modern">
            <div class="card-title-modern">
              <i class="fa fa-list"></i> Daftar Pengembalian Buku
            </div>
          </div>
          <div class="card-body-modern">
            <div class="table-responsive-modern">
              <table id="example1" class="table table-modern data-table" width="100%">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>No Pinjam</th>
                    <th>ID Anggota</th>
                    <th>Nama</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Tgl Kembali</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php 
                  $no=1;
                  foreach($pinjam->result_array() as $isi):
                    $anggota_id = $isi['anggota_id'];
                    $ang = $this->db->query("SELECT * FROM tbl_login WHERE anggota_id = '$anggota_id'")->row();
                    $pinjam_id = $isi['pinjam_id'];
                    $denda = $this->db->query("SELECT * FROM tbl_denda WHERE pinjam_id = '$pinjam_id'");
                    $total_denda = $denda->row();
                    $jml = $this->db->query("SELECT * FROM tbl_pinjam WHERE pinjam_id = '$pinjam_id'")->num_rows();
                  ?>
                  <tr>
                    <td><?= $no;?></td>
                    <td><strong><?= $isi['pinjam_id'];?></strong></td>
                    <td><?= $isi['anggota_id'];?></td>
                    <td><?= htmlspecialchars($ang->nama);?></td>
                    <td><?= date('d M Y', strtotime($isi['tgl_pinjam']));?></td>
                    <td><?= date('d M Y', strtotime($isi['tgl_balik']));?></td>
                    <td>
                      <?php 
                      if($isi['status'] == 'Dipinjam'):
                        echo '<span class="badge badge-info">'.$isi['status'].'</span>';
                      elseif($isi['status'] == 'Kembali' || $isi['status'] == 'Di Kembalikan'):
                        echo '<span class="badge badge-success">'.$isi['status'].'</span>';
                      else:
                        echo '<span class="badge badge-secondary">'.$isi['status'].'</span>';
                      endif;
                      ?>
                    </td>
                    <td>
                      <?php if($isi['tgl_kembali'] == '0' || empty($isi['tgl_kembali'])):?>
                        <span class="text-danger font-weight-bold">Belum Dikembalikan</span>
                      <?php else:?>
                        <span class="text-success font-weight-bold"><?= date('d M Y', strtotime($isi['tgl_kembali']));?></span>
                      <?php endif;?>
                    </td>
                    <td>
                      <?php if($denda->num_rows() > 0): ?>
                        <strong class="text-danger"><?= $this->M_Admin->rp($total_denda->denda);?></strong>
                      <?php else: ?>
                        <?php 
                          $date1 = date('Ymd');
                          $date2 = preg_replace('/[^0-9]/','',$isi['tgl_balik']);
                          $diff = $date2 - $date1;
                          if($diff >= 0):
                        ?>
                          <span class="text-success font-weight-bold">Rp 0 (Tepat Waktu)</span>
                        <?php else: ?>
                          <?php 
                            $dd = $this->M_Admin->get_tableid_edit('tbl_biaya_denda','stat','Aktif'); 
                            $harga_denda = (!empty($dd) && isset($dd->harga_denda)) ? $dd->harga_denda : 0;
                          ?>
                          <strong class="text-danger"><?= $this->M_Admin->rp($jml*($harga_denda*abs($diff))); ?></strong>
                          <br><small>* <?= $jml;?> buku × <?= abs($diff);?> hari</small>
                        <?php endif; ?>
                      <?php endif; ?>
                    </td>
                    <td>
                      <div class="btn-group-modern">
                        <a href="<?= base_url('transaksi/detailpinjam/'.$isi['pinjam_id']);?>" 
                           class="btn btn-sm btn-primary" title="Detail">
                          <i class="fa fa-eye"></i>
                        </a>
                        <?php if($isi['tgl_kembali'] == '0' && $this->session->userdata('level') == 'Petugas'): ?>
                          <a href="<?= base_url('transaksi/kembalipinjam/'.$isi['pinjam_id']);?>" 
                             class="btn btn-sm btn-warning" title="Proses Pengembalian">
                            <i class="fa fa-reply"></i>
                          </a>
                        <?php endif; ?>
                        <?php if($this->session->userdata('level') == 'Petugas'): ?>
                          <a href="<?= base_url('transaksi/prosespinjam?pinjam_id='.$isi['pinjam_id']);?>" 
                             onclick="return confirm('Hapus transaksi?');" 
                             class="btn btn-sm btn-danger" title="Hapus">
                            <i class="fa fa-trash"></i>
                          </a>
                        <?php endif; ?>
                      </div>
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

<!-- Modern Styles (from denda/pinjam) -->
<style>
.page-hero-section { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: #fff; padding: 60px 0; position: relative; overflow: hidden; }
.page-hero-section::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="1.5" fill="rgba(255,255,255,0.1)"/><rect x="50" y="30" width="3" height="3" fill="rgba(255,255,255,0.1)"/></svg>'); opacity: .3; }
.page-hero-content { position: relative; z-index: 1; text-align: center; }
.page-hero-title { font-size: 42px; font-weight: 700; margin-bottom: 15px; }
.page-hero-title i { margin-right: 15px; }
.page-hero-subtitle { font-size: 18px; font-weight: 300; opacity: .95; }
.page-content-section { padding: 40px 0; background: #f8f9fa; min-height: 60vh; }
.modern-card { background: #fff; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,.08); overflow: hidden; margin-bottom: 30px; }
.card-header-modern { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #fff; padding: 20px 30px; }
.card-title-modern { font-size: 24px; font-weight: 600; }
.card-title-modern i { margin-right: 10px; }
.card-body-modern { padding: 30px; }
.table-responsive-modern { overflow-x: auto; }
.table-modern { width: 100%; border-collapse: separate; border-spacing: 0; }
.table-modern thead { background: #f8f9fa; }
.table-modern thead th { padding: 15px; text-align: left; font-weight: 600; color: #333; border-bottom: 2px solid #e0e0e0; text-transform: uppercase; font-size: 12px; letter-spacing: .5px; }
.table-modern tbody tr { transition: background .3s; }
.table-modern tbody tr:hover { background: #f8f9fa; }
.table-modern tbody td { padding: 15px; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
.badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; }
.badge-info { background: #17a2b8; color: #fff; }
.badge-success { background: #28a745; color: #fff; }
.badge-secondary { background: #6c757d; color: #fff; }
.btn-group-modern { display: flex; gap: 5px; flex-wrap: wrap; }
.btn-group-modern .btn { border-radius: 6px; padding: 6px 12px; transition: all .3s; font-size: 12px; }
.btn-group-modern .btn:hover { transform: translateY(-2px); box-shadow: 0 3px 10px rgba(0,0,0,.2); }
.text-danger { color: #dc3545 !important; }
.text-success { color: #28a745 !important; }
.font-weight-bold { font-weight: 600; }
@media (max-width: 767px) { .page-hero-title { font-size: 28px; } .card-body-modern { padding: 15px; } }
</style>
