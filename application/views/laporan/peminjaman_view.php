<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>
<div class="content-wrapper">
  <section class="content-header">
    <h1>
      <i class="fa fa-exchange" style="color:green"> </i>  <?= $title_web;?>
    </h1>
    <ol class="breadcrumb">
			<li><a href="<?php echo base_url('dashboard');?>"><i class="fa fa-dashboard"></i>&nbsp; Dashboard</a></li>
			<li class="active"><i class="fa fa-exchange"></i>&nbsp; <?= $title_web;?></li>
    </ol>
  </section>
  <section class="content">
	<div class="row">
	    <div class="col-md-12">
	        <div class="box box-primary">
                <div class="box-header with-border">
					<h4><i class="fa fa-list"></i> Data Peminjaman Buku</h4>
					<div class="box-tools pull-right">
						<a href="<?= base_url('laporan/cetak_peminjaman');?>" target="_blank" class="btn btn-success btn-sm">
							<i class="fa fa-print"></i> Cetak Laporan
						</a>
					</div>
                </div>
			    <!-- /.box-header -->
			    <div class="box-body">
					<div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped table" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID Pinjam</th>
                                <th>ID Anggota</th>
                                <th>Nama Anggota</th>
                                <th>Tgl Pinjam</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                                <th>Jumlah Buku</th>
                                <th>Tgl Dikembalikan</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no=1;foreach($peminjaman as $isi){?>
                            <tr>
                                <td><?= $no;?></td>
                                <td><?= $isi['pinjam_id'];?></td>
                                <td><?= $isi['anggota_id'];?></td>
                                <td><?= $isi['nama_anggota'];?></td>
                                <td><?= $isi['tgl_pinjam'];?></td>
                                <td><?= $isi['tgl_balik'];?></td>
                                <td>
                                    <?php if($isi['status'] == 'Dipinjam'){?>
                                        <span class="badge bg-yellow">Dipinjam</span>
                                    <?php }else{?>
                                        <span class="badge bg-green">Dikembalikan</span>
                                    <?php }?>
                                </td>
                                <td>
                                    <center>
                                        <span class="badge bg-blue"><?= $isi['jumlah_buku'];?> Buku</span>
                                    </center>
                                </td>
                                <td>
                                    <?php if($isi['tgl_kembali'] != '0'){?>
                                        <?= $isi['tgl_kembali'];?>
                                    <?php }else{?>
                                        <span class="text-muted">-</span>
                                    <?php }?>
                                </td>
                            </tr>
                        <?php $no++;}?>
                        </tbody>
                    </table>
			    </div>
			    </div>
	        </div>
    	</div>
    </div>
</section>
</div>

<style>
.badge.bg-yellow {
    background-color: #f39c12 !important;
    color: white;
}
.badge.bg-green {
    background-color: #00a65a !important;
    color: white;
}
.badge.bg-blue {
    background-color: #3c8dbc !important;
    color: white;
}
</style> 