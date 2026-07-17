<?php if(! defined('BASEPATH')) exit('No direct script access allowed');?>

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

<div class="container-fluid" style="margin-top: 25px; margin-bottom: 40px;">
  <div class="row">
    <div class="col-md-12">
      <div class="box shadow-lg" style="border: none; border-radius: 18px; overflow: hidden;">
        
        <!-- Header -->
        <div style="
          background: linear-gradient(90deg, #5f7cfb, #7b4cc2);
          padding: 22px 30px;
          display: flex;
          justify-content: space-between;
          align-items: center;
          flex-wrap: wrap;
        ">
          <h3 style="margin: 0; color: white; font-weight: 700; font-size: 22px;">
            <i class="fa fa-download" style="margin-right: 10px;"></i> Daftar Pengembalian
          </h3>
        </div>

        <!-- Body -->
        <div class="box-body" style="padding: 30px; background: #fff;">
          <div class="table-responsive">
            <table id="example1" class="table table-hover table-striped" style="width:100%;">
              <thead style="background: #f8f9fc;">
                <tr style="font-weight: 600; color: #555;">
                  <th>No</th>
                  <th>No Pinjam</th>
                  <th>ID Anggota</th>
                  <th>Nama</th>
                  <th>Pinjam</th>
                  <th>Balik</th>
                  <th>Status</th>
                  <th>Kembali</th>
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
                    <?php if($isi['status'] == 'Dipinjam'): ?>
                      <span class="badge" style="background:#17a2b8; color:white; padding:8px 12px; border-radius:20px;">
                        <?= $isi['status'];?>
                      </span>
                    <?php elseif($isi['status'] == 'Kembali'): ?>
                      <span class="badge" style="background:#28a745; color:white; padding:8px 12px; border-radius:20px;">
                        <?= $isi['status'];?>
                      </span>
                    <?php else: ?>
                      <span class="badge" style="background:#6c757d; color:white; padding:8px 12px; border-radius:20px;">
                        <?= $isi['status'];?>
                      </span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if($isi['tgl_kembali'] == '0'):?>
                      <span style="color:#dc3545; font-weight:600;">Belum dikembalikan</span>
                    <?php else:?>
                      <span style="color:#28a745; font-weight:600;"><?= $isi['tgl_kembali'];?></span>
                    <?php endif;?>
                  </td>
                  <td>
                    <?php 
                    $jml = $this->db->query("SELECT * FROM tbl_pinjam WHERE pinjam_id = '$pinjam_id'")->num_rows();
                    if($denda->num_rows() > 0){
                      echo '<strong style="color:#dc3545;">'.$this->M_Admin->rp($total_denda->denda).'</strong>';
                    }else{
                      $date1 = date('Ymd');
                      $date2 = preg_replace('/[^0-9]/','',$isi['tgl_balik']);
                      $diff = $date2 - $date1;
                      if($diff >= 0){
                        echo '<span style="color:#28a745; font-weight:600;">Tidak Ada Denda</span>';
                      }else{
                        $dd = $this->M_Admin->get_tableid_edit('tbl_biaya_denda','stat','Aktif');
                        $harga_denda = (!empty($dd) && isset($dd->harga_denda)) ? $dd->harga_denda : 0;
                        echo '<strong style="color:#dc3545;">'.$this->M_Admin->rp($jml*($harga_denda*abs($diff))).'</strong>';
                        echo '<br><small style="color:#888;">* Untuk '.$jml.' Buku</small>';
                      }
                    }
                    ?>
                  </td>
                  <td>
                    <div style="display:flex; gap:8px; align-items:center;">
                      <a href="<?= base_url('transaksi/detailpinjam/'.$isi['pinjam_id']);?>" 
                         class="btn btn-sm"
                         title="Detail"
                         style="background:#4e89c7; color:white; border-radius:8px; padding:8px 12px;">
                        <i class="fa fa-eye"></i>
                      </a>

                      <?php if($isi['tgl_kembali'] == '0'): ?>
                      <a href="<?= base_url('transaksi/kembali/'.$isi['pinjam_id']);?>" 
                         class="btn btn-sm"
                         title="Proses Pengembalian"
                         style="background:#e0a64b; color:white; border-radius:8px; padding:8px 12px;">
                        <i class="fa fa-reply"></i>
                      </a>
                      <?php endif; ?>

                      <?php if($this->session->userdata('level') == 'Petugas'):?>
                      <a href="<?= base_url('transaksi/prosespinjam?pinjam_id='.$isi['pinjam_id']);?>" 
                         onclick="return confirm('Anda yakin data ini akan dihapus ?');" 
                         class="btn btn-sm"
                         title="Hapus"
                         style="background:#d9534f; color:white; border-radius:8px; padding:8px 12px;">
                        <i class="fa fa-trash"></i>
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
<style>
.badge {
  padding: 5px 10px;
  border-radius: 4px;
  font-weight: 600;
  font-size: 12px;
}

.badge-success {
  background: #28a745;
  color: #fff;
}

.text-danger {
  color: #dc3545;
}

.text-success {
  color: #28a745;
}
</style>

