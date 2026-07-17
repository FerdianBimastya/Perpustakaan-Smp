<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>
<div class="content-wrapper">
  <section class="content-header">
    <h1>
      <i class="fa fa-history" style="color:#00c0ef;"> </i>  <?= $title_web;?>
    </h1>
    <ol class="breadcrumb">
			<li><a href="<?php echo base_url('dashboard');?>"><i class="fa fa-dashboard"></i>&nbsp; Dashboard</a></li>
			<li class="active"><i class="fa fa-history"></i>&nbsp; <?= $title_web;?></li>
    </ol>
  </section>
  <section class="content">
	<?php if(!empty($this->session->flashdata())){ echo $this->session->flashdata('pesan');}?>
	<div class="row">
	    <div class="col-md-12">
            <!-- Nav tabs -->
            <ul class="nav nav-tabs" role="tablist">
                <li role="presentation" class="active">
                    <a href="#aktif" aria-controls="aktif" role="tab" data-toggle="tab">
                        <i class="fa fa-clock-o"></i> Sedang Dipinjam 
                        <span class="badge bg-yellow"><?= $pinjam_aktif->num_rows();?></span>
                    </a>
                </li>
                <li role="presentation">
                    <a href="#selesai" aria-controls="selesai" role="tab" data-toggle="tab">
                        <i class="fa fa-check-circle"></i> Sudah Dikembalikan 
                        <span class="badge bg-green"><?= $pinjam_selesai->num_rows();?></span>
                    </a>
                </li>
            </ul>

            <!-- Tab panes -->
            <div class="tab-content" style="padding-top:20px;">
                <!-- Tab Sedang Dipinjam -->
                <div role="tabpanel" class="tab-pane active" id="aktif">
                    <div class="box box-warning">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-clock-o"></i> Buku yang Sedang Dipinjam</h3>
                        </div>
                        <div class="box-body">
                            <div class="table-responsive">
                                <table id="table-aktif" class="table table-bordered table-striped table-hover" width="100%">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>No Pinjam</th>
                                            <?php if($this->session->userdata('level') == 'Petugas'): ?>
                                            <th>ID Anggota</th>
                                            <th>Nama Anggota</th>
                                            <?php endif; ?>
                                            <th>Tgl Pinjam</th>
                                            <th>Jatuh Tempo</th>
                                            <th>Sisa Waktu</th>
                                            <th>Denda (Jika Terlambat)</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                        $no=1;
                                        if($pinjam_aktif->num_rows() > 0):
                                        foreach($pinjam_aktif->result_array() as $isi):
                                            $anggota_id = $isi['anggota_id'];
                                            $ang = $this->db->query("SELECT * FROM tbl_login WHERE anggota_id = '$anggota_id'")->row();

                                            $pinjam_id = $isi['pinjam_id'];
                                            $jml = $this->db->query("SELECT * FROM tbl_pinjam WHERE pinjam_id = '$pinjam_id'")->num_rows();
                                            
                                            // Hitung sisa waktu
                                            $date1 = strtotime(date('Y-m-d'));
                                            $date2 = strtotime($isi['tgl_balik']);
                                            $diff = $date2 - $date1;
                                            $sisa_hari = floor($diff / (60*60*24));
                                    ?>
                                        <tr>
                                            <td><?= $no;?></td>
                                            <td><strong><?= $isi['pinjam_id'];?></strong></td>
                                            <?php if($this->session->userdata('level') == 'Petugas'): ?>
                                            <td><?= $isi['anggota_id'];?></td>
                                            <td><?= !empty($ang->nama) ? $ang->nama : '-';?></td>
                                            <?php endif; ?>
                                            <td><?= $isi['tgl_pinjam'];?></td>
                                            <td><?= $isi['tgl_balik'];?></td>
                                            <td>
                                                <?php if($sisa_hari >= 0): ?>
                                                    <span class="label label-success"><?= $sisa_hari;?> hari lagi</span>
                                                <?php else: ?>
                                                    <span class="label label-danger">Terlambat <?= abs($sisa_hari);?> hari</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php 
                                                    if($sisa_hari < 0):
                                                        $dd = $this->M_Admin->get_tableid_edit('tbl_biaya_denda','stat','Aktif'); 
                                                        $harga_denda = (!empty($dd) && isset($dd->harga_denda)) ? $dd->harga_denda : 0;
                                                        $total_denda = $jml * ($harga_denda * abs($sisa_hari));
                                                        echo '<span style="color:red;font-weight:bold;">'.$this->M_Admin->rp($total_denda).'</span>';
                                                        echo '<br><small style="color:#666;">* '.$jml.' buku x '.abs($sisa_hari).' hari</small>';
                                                    else:
                                                        echo '<span style="color:green;">Tidak ada denda</span>';
                                                    endif;
                                                ?>
                                            </td>
                                            <td style="text-align:center;">
                                                <a href="<?= base_url('transaksi/detailpinjam/'.$isi['pinjam_id']);?>" 
                                                    class="btn btn-primary btn-sm" title="Detail Peminjaman">
                                                    <i class="fa fa-eye"></i> Detail
                                                </a>
                                                <?php if($this->session->userdata('level') == 'Petugas'): ?>
                                                    <a href="<?= base_url('transaksi/kembalipinjam/'.$isi['pinjam_id']);?>" 
                                                        class="btn btn-warning btn-sm" title="Kembalikan Buku">
                                                        <i class="fa fa-sign-out"></i> Kembalikan
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php 
                                        $no++;
                                        endforeach;
                                        else:
                                    ?>
                                        <tr>
                                            <td colspan="<?= $this->session->userdata('level') == 'Petugas' ? '9' : '7';?>" class="text-center text-muted">
                                                <i class="fa fa-info-circle"></i> Tidak ada buku yang sedang dipinjam.
                                            </td>
                                        </tr>
                                    <?php endif;?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Sudah Dikembalikan -->
                <div role="tabpanel" class="tab-pane" id="selesai">
                    <div class="box box-success">
                        <div class="box-header with-border">
                            <h3 class="box-title"><i class="fa fa-check-circle"></i> Buku yang Sudah Dikembalikan</h3>
                        </div>
                        <div class="box-body">
                            <div class="table-responsive">
                                <table id="table-selesai" class="table table-bordered table-striped table-hover" width="100%">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>No Pinjam</th>
                                            <?php if($this->session->userdata('level') == 'Petugas'): ?>
                                            <th>ID Anggota</th>
                                            <th>Nama Anggota</th>
                                            <?php endif; ?>
                                            <th>Tgl Pinjam</th>
                                            <th>Jatuh Tempo</th>
                                            <th>Tgl Kembali</th>
                                            <th>Denda</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                        $no=1;
                                        if($pinjam_selesai->num_rows() > 0):
                                        foreach($pinjam_selesai->result_array() as $isi):
                                            $anggota_id = $isi['anggota_id'];
                                            $ang = $this->db->query("SELECT * FROM tbl_login WHERE anggota_id = '$anggota_id'")->row();

                                            $pinjam_id = $isi['pinjam_id'];
                                            $denda = $this->db->query("SELECT * FROM tbl_denda WHERE pinjam_id = '$pinjam_id'");
                                            $total_denda = $denda->row();
                                    ?>
                                        <tr>
                                            <td><?= $no;?></td>
                                            <td><strong><?= $isi['pinjam_id'];?></strong></td>
                                            <?php if($this->session->userdata('level') == 'Petugas'): ?>
                                            <td><?= $isi['anggota_id'];?></td>
                                            <td><?= !empty($ang->nama) ? $ang->nama : '-';?></td>
                                            <?php endif; ?>
                                            <td><?= $isi['tgl_pinjam'];?></td>
                                            <td><?= $isi['tgl_balik'];?></td>
                                            <td>
                                                <?php if($isi['tgl_kembali'] != '0' && !empty($isi['tgl_kembali'])): ?>
                                                    <span class="label label-success"><?= $isi['tgl_kembali'];?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php 
                                                    if($denda->num_rows() > 0 && !empty($total_denda->denda)):
                                                        echo '<span style="color:#f39c12;font-weight:bold;">'.$this->M_Admin->rp($total_denda->denda).'</span>';
                                                    else:
                                                        echo '<span style="color:green;">Tidak ada denda</span>';
                                                    endif;
                                                ?>
                                            </td>
                                            <td style="text-align:center;">
                                                <a href="<?= base_url('transaksi/detailpinjam/'.$isi['pinjam_id']);?>" 
                                                    class="btn btn-primary btn-sm" title="Detail Peminjaman">
                                                    <i class="fa fa-eye"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                    <?php 
                                        $no++;
                                        endforeach;
                                        else:
                                    ?>
                                        <tr>
                                            <td colspan="<?= $this->session->userdata('level') == 'Petugas' ? '9' : '7';?>" class="text-center text-muted">
                                                <i class="fa fa-info-circle"></i> Belum ada riwayat pengembalian buku.
                                            </td>
                                        </tr>
                                    <?php endif;?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    	</div>
    </div>
</section>
</div>

<script>
$(document).ready(function() {
    // Initialize DataTables for both tables
    $('#table-aktif').DataTable({
        "pageLength": 10,
        "order": [[ 0, "asc" ]],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });
    
    $('#table-selesai').DataTable({
        "pageLength": 10,
        "order": [[ 0, "desc" ]],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });
});
</script>

