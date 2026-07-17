<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<!-- Hero Section -->
<div class="page-hero-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="page-hero-content">
          <h1 class="page-hero-title">
            <i class="fa fa-exchange"></i> Data Peminjaman
          </h1>
          <p class="page-hero-subtitle">Kelola transaksi peminjaman buku perpustakaan</p>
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
              <i class="fa fa-list"></i> Daftar Peminjaman
            </div>
            <?php if($this->session->userdata('level') == 'Petugas'):?>
            <div class="card-actions">
              <a href="<?= base_url('transaksi/pinjam');?>" class="btn btn-modern-primary">
                <i class="fa fa-plus"></i> Tambah Pinjam
              </a>
            </div>
            <?php endif;?>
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
                    <th>Pinjam</th>
                    <th>Balik</th>
                    <th>Status</th>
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
                  ?>
                  <tr>
                    <td><?= $no;?></td>
                    <td><strong><?= $isi['pinjam_id'];?></strong></td>
                    <td><?= $isi['anggota_id'];?></td>
                    <td><?= htmlspecialchars(!empty($ang) ? $ang->nama : '-');?></td>
                    <td><?= $isi['tgl_pinjam'];?></td>
                    <td><?= $isi['tgl_balik'];?></td>
                    <td>
                      <?php 
                      if($isi['status'] == 'Menunggu Persetujuan'){
                        echo '<span class="badge badge-warning">'.$isi['status'].'</span>';
                      }elseif($isi['status'] == 'Menunggu Pengembalian'){
                        echo '<span class="badge badge-warning">'.$isi['status'].'</span>';
                      }elseif($isi['status'] == 'Dipinjam'){
                        echo '<span class="badge badge-info">'.$isi['status'].'</span>';
                      }elseif($isi['status'] == 'Di Kembalikan'){
                        echo '<span class="badge badge-success">'.$isi['status'].'</span>';
                      }else{
                        echo '<span class="badge">'.$isi['status'].'</span>';
                      }
                      ?>
                    </td>
                    <td>
                      <?php 
                      if($isi['status'] == 'Di Kembalikan'){
                        echo $this->M_Admin->rp($total_denda->denda);
                      }else{
                        $jml = $this->db->query("SELECT * FROM tbl_pinjam WHERE pinjam_id = '$pinjam_id'")->num_rows();			
                        $date1 = date('Ymd');
                        $date2 = preg_replace('/[^0-9]/','',$isi['tgl_balik']);
                        $diff = $date1 - $date2;
                        if($diff > 0){
                          echo '<span class="text-danger">'.$diff.' hari</span>';
                          $dd = $this->M_Admin->get_tableid_edit('tbl_biaya_denda','stat','Aktif');
                          $harga_denda = (!empty($dd) && isset($dd->harga_denda)) ? $dd->harga_denda : 0;
                          echo '<br><strong class="text-danger">'.$this->M_Admin->rp($jml*($harga_denda*$diff)).'</strong>';
                          echo '<br><small>* Untuk '.$jml.' Buku</small>';
                        }else{
                          echo '<span class="text-success">Tidak Ada Denda</span>';
                        }
                      }
                      ?>
                    </td>
                    <td>
                      <div class="btn-group-modern">
                        <?php if($this->session->userdata('level') == 'Petugas'): ?>
                           <?php if($isi['status'] == 'Menunggu Persetujuan'): ?>
                             <a href="<?= base_url('transaksi/approvepinjam?pinjam_id='.$isi['pinjam_id']);?>" 
                                onclick="return confirm('Yakin ingin menyetujui peminjaman ini?');" 
                                class="btn btn-sm btn-success" title="Setujui">
                               <i class="fa fa-check"></i>
                             </a>
                             <a href="<?= base_url('transaksi/tolakpinjam?pinjam_id='.$isi['pinjam_id']);?>" 
                                onclick="return confirm('Yakin ingin menolak peminjaman ini?');" 
                                class="btn btn-sm btn-danger" title="Tolak">
                               <i class="fa fa-times"></i>
                             </a>
                             <a href="<?= base_url('transaksi/detailpinjam/'.$isi['pinjam_id'].'?pinjam=yes');?>" 
                                class="btn btn-sm btn-primary" title="Detail">
                               <i class="fa fa-eye"></i>
                             </a>
                           <?php elseif($isi['status'] == 'Menunggu Pengembalian'): ?>
                             <a href="<?= base_url('transaksi/kembalipinjam/'.$isi['pinjam_id']);?>" 
                                class="btn btn-sm btn-success" title="Setujui Pengembalian / Kembalikan">
                               <i class="fa fa-check"></i> Setujui Kembali
                             </a>
                             <a href="<?= base_url('transaksi/detailpinjam/'.$isi['pinjam_id'].'?pinjam=yes');?>" 
                                class="btn btn-sm btn-primary" title="Detail">
                               <i class="fa fa-eye"></i>
                             </a>
                             <a href="<?= base_url('transaksi/prosespinjam?pinjam_id='.$isi['pinjam_id']);?>" 
                                onclick="return confirm('Anda yakin Peminjaman Ini akan dihapus ?');" 
                                class="btn btn-sm btn-danger" title="Hapus">
                               <i class="fa fa-trash"></i>
                             </a>
                           <?php elseif($isi['tgl_kembali'] == '0'): ?>
                            <a href="<?= base_url('transaksi/kembalipinjam/'.$isi['pinjam_id']);?>" 
                               class="btn btn-sm btn-warning" title="Kembalikan">
                              <i class="fa fa-sign-out"></i>
                            </a>
                            <a href="<?= base_url('transaksi/detailpinjam/'.$isi['pinjam_id'].'?pinjam=yes');?>" 
                               class="btn btn-sm btn-primary" title="Detail">
                              <i class="fa fa-eye"></i>
                            </a>
                            <a href="<?= base_url('transaksi/prosespinjam?pinjam_id='.$isi['pinjam_id']);?>" 
                               onclick="return confirm('Anda yakin Peminjaman Ini akan dihapus ?');" 
                               class="btn btn-sm btn-danger" title="Hapus">
                              <i class="fa fa-trash"></i>
                            </a>
                          <?php else: ?>
                            <span class="btn btn-sm btn-success" disabled>
                              <i class="fa fa-check"></i> Dikembalikan
                            </span>
                            <a href="<?= base_url('transaksi/detailpinjam/'.$isi['pinjam_id'].'?pinjam=yes');?>" 
                               class="btn btn-sm btn-primary" title="Detail">
                              <i class="fa fa-eye"></i>
                            </a>
                            <a href="<?= base_url('transaksi/prosespinjam?pinjam_id='.$isi['pinjam_id']);?>" 
                               onclick="return confirm('Anda yakin Peminjaman Ini akan dihapus ?');" 
                               class="btn btn-sm btn-danger" title="Hapus">
                              <i class="fa fa-trash"></i>
                            </a>
                          <?php endif;?>
                        <?php else:?>
                          <a href="<?= base_url('transaksi/detailpinjam/'.$isi['pinjam_id']);?>" 
                             class="btn btn-sm btn-primary" title="Detail">
                            <i class="fa fa-eye"></i> Detail
                          </a>
                        <?php endif;?>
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

<style>
/* Include styles from buku_view_petugas */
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

.badge-warning {
  background: #ffc107;
  color: #333;
}

.badge-info {
  background: #17a2b8;
  color: #fff;
}

.badge-success {
  background: #28a745;
  color: #fff;
}

.btn-group-modern {
  display: flex;
  gap: 5px;
  flex-wrap: wrap;
}

.btn-group-modern .btn {
  border-radius: 6px;
  padding: 6px 12px;
  transition: all 0.3s;
}

.btn-group-modern .btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}

.text-danger {
  color: #dc3545;
}

.text-success {
  color: #28a745;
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

