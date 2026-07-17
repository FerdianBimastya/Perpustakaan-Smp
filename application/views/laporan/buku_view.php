<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>
<div class="content-wrapper">
  <section class="content-header">
    <h1>
      <i class="fa fa-book" style="color:green"> </i>  <?= $title_web;?>
    </h1>
    <ol class="breadcrumb">
			<li><a href="<?php echo base_url('dashboard');?>"><i class="fa fa-dashboard"></i>&nbsp; Dashboard</a></li>
			<li class="active"><i class="fa fa-book"></i>&nbsp; <?= $title_web;?></li>
    </ol>
  </section>
  <section class="content">
	<div class="row">
	    <div class="col-md-12">
	        <div class="box box-primary">
                <div class="box-header with-border">
					<h4><i class="fa fa-list"></i> Data Buku Perpustakaan</h4>
					<div class="box-tools pull-right">
						<a href="<?= base_url('laporan/cetak_buku');?>" target="_blank" class="btn btn-success btn-sm">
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
                                <th>ID Buku</th>
                                <th>ISBN</th>
                                <th>Judul</th>
                                <th>Pengarang</th>
                                <th>Penerbit</th>
                                <th>Tahun</th>
                                <th>Kategori</th>
                                <th>Rak</th>
                                <th>Stok</th>
                                <th>Dipinjam</th>
                                <th>Tersedia</th>
                                <th>Tgl Masuk</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no=1;foreach($buku as $isi){?>
                            <tr>
                                <td><?= $no;?></td>
                                <td><?= $isi['buku_id'];?></td>
                                <td><?= $isi['isbn'];?></td>
                                <td><?= $isi['title'];?></td>
                                <td><?= $isi['pengarang'];?></td>
                                <td><?= $isi['penerbit'];?></td>
                                <td><?= $isi['thn_buku'];?></td>
                                <td><?= $isi['nama_kategori'];?></td>
                                <td><?= $isi['nama_rak'];?></td>
                                <td>
                                    <center>
                                        <span class="badge bg-blue"><?= $isi['jml'];?></span>
                                    </center>
                                </td>
                                <td>
                                    <center>
                                        <span class="badge bg-yellow"><?= $isi['sedang_dipinjam'];?></span>
                                    </center>
                                </td>
                                <td>
                                    <center>
                                        <?php $tersedia = $isi['jml'] - $isi['sedang_dipinjam'];?>
                                        <span class="badge bg-green"><?= $tersedia;?></span>
                                    </center>
                                </td>
                                <td><?= $isi['tgl_masuk'];?></td>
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