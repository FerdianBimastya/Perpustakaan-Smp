<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>
<div class="content-wrapper">
  <section class="content-header">
    <h1>
      <i class="fa fa-users" style="color:green"> </i>  <?= $title_web;?>
    </h1>
    <ol class="breadcrumb">
			<li><a href="<?php echo base_url('dashboard');?>"><i class="fa fa-dashboard"></i>&nbsp; Dashboard</a></li>
			<li class="active"><i class="fa fa-users"></i>&nbsp; <?= $title_web;?></li>
    </ol>
  </section>
  <section class="content">
	<div class="row">
	    <div class="col-md-12">
	        <div class="box box-primary">
                <div class="box-header with-border">
					<h4><i class="fa fa-list"></i> Data Anggota Perpustakaan</h4>
					<div class="box-tools pull-right">
						<a href="<?= base_url('laporan/cetak_anggota');?>" target="_blank" class="btn btn-success btn-sm">
							<i class="fa fa-print"></i> Cetak Laporan
						</a>
						<a href="<?= base_url('laporan/cetak_anggota?download=doc');?>" target="_blank" class="btn btn-default btn-sm" style="margin-left:8px;">
							<i class="fa fa-file-word-o"></i> Export Word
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
                        <?php $no=1;foreach($anggota as $isi){?>
                            <tr>
                                <td><?= $no;?></td>
                                <td><?= $isi['anggota_id'];?></td>
                                <td><?= $isi['nama'];?></td>
                                <td><?= $isi['tempat_lahir'];?>, <?= $isi['tgl_lahir'];?></td>
                                <td><?= $isi['jenkel'];?></td>
                                <td><?= $isi['alamat'];?></td>
                                <td><?= $isi['telepon'];?></td>
                                <td><?= $isi['email'];?></td>
                                <td><?= $isi['tgl_bergabung'];?></td>
                                <td>
                                    <center>
                                        <span class="badge bg-blue"><?= $isi['total_pinjam'];?></span>
                                    </center>
                                </td>
                                <td>
                                    <center>
                                        <?php if($isi['sedang_pinjam'] > 0){?>
                                            <span class="badge bg-yellow"><?= $isi['sedang_pinjam'];?></span>
                                        <?php }else{?>
                                            <span class="badge bg-green">0</span>
                                        <?php }?>
                                    </center>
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