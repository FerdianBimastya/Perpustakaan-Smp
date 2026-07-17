<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>
<div class="content-wrapper">
  <section class="content-header">
    <h1>
      <i class="fa fa-book" style="color:green"> </i>  Buku di <?= $rak->nama_rak;?>
    </h1>
    <ol class="breadcrumb">
		<li><a href="<?php echo base_url('dashboard');?>"><i class="fa fa-dashboard"></i>&nbsp; Dashboard</a></li>
		<li><a href="<?php echo base_url('data/rak');?>"><i class="fa fa-file-text"></i>&nbsp; Data Rak Buku</a></li>
		<li class="active"><i class="fa fa-book"></i>&nbsp; <?= $rak->nama_rak;?></li>
    </ol>
  </section>
  <section class="content">
	<?php if(!empty($this->session->flashdata())){ echo $this->session->flashdata('pesan');}?>
	<div class="row">
	    <div class="col-md-12">
	        <div class="box box-primary">
                <div class="box-header with-border">
					<h3 class="box-title"><i class="fa fa-book"></i> Daftar Buku di Rak: <strong><?= $rak->nama_rak;?></strong></h3>
					<div class="box-tools pull-right">
						<a href="<?= base_url('data/rak');?>"><button class="btn btn-info btn-sm">
							<i class="fa fa-arrow-left"> </i> Kembali ke Data Rak</button></a>
					</div>
                </div>
				<!-- /.box-header -->
				<div class="box-body">
					<?php if(!empty($buku) && count($buku) > 0){?>
					<p class="text-muted">Total Buku: <strong><?= count($buku);?></strong> buku</p>
                    <br/>
					<div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped table" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Sampul</th>
                                <th>ID Buku</th>
                                <th>ISBN</th>
                                <th>Judul Buku</th>
                                <th>Kategori</th>
                                <th>Pengarang</th>
                                <th>Penerbit</th>
                                <th>Tahun Buku</th>
                                <th>Stok Buku</th>
                                <th>Dipinjam</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no=1;foreach($buku as $isi){?>
                            <tr>
                                <td><?= $no;?></td>
                                <td>
                                    <center>
                                        <?php if(!empty($isi['sampul']) && $isi['sampul'] !== "0"){?>
                                        <img src="<?php echo base_url();?>assets_style/image/buku/<?php echo $isi['sampul'];?>" alt="#" 
                                        class="img-responsive" style="height:auto;width:100px;"/>
                                        <?php }else{?>
											<i class="fa fa-book fa-3x" style="color:#333;"></i> <br/><br/>
											<small>Tidak Ada Sampul</small>
                                        <?php }?>
                                    </center>
                                </td>
                                <td><?= $isi['buku_id'];?></td>
                                <td><?= $isi['isbn'];?></td>
                                <td><?= $isi['title'];?></td>
                                <td><?= $isi['nama_kategori'];?></td>
                                <td><?= $isi['pengarang'];?></td>
                                <td><?= $isi['penerbit'];?></td>
                                <td><?= $isi['thn_buku'];?></td>
                                <td><?= $isi['jml'];?></td>
								<td>
									<?php
										$id = $isi['buku_id'];
										$dd = $this->db->query("SELECT * FROM tbl_pinjam WHERE buku_id= '$id' AND status = 'Dipinjam'");
										if($dd->num_rows() > 0 )
										{
											echo $dd->num_rows();
										}else{
											echo '0';
										}
									?>
								</td>
								<td style="width:15%;">
									<a href="<?= base_url('data/bukudetail/'.$isi['id_buku']);?>">
									<button class="btn btn-primary btn-sm"><i class="fa fa-sign-in"></i> Detail</button></a>
									<?php if($this->session->userdata('level') == 'Petugas'){?>
									<a href="<?= base_url('data/bukuedit/'.$isi['id_buku']);?>"><button class="btn btn-success btn-sm"><i class="fa fa-edit"></i></button></a>
									<?php }?>
                                </td>
                            </tr>
                        <?php $no++;}?>
                        </tbody>
                    </table>
			    </div>
				<?php }else{?>
					<div class="alert alert-info">
						<i class="fa fa-info-circle"></i> Belum ada buku di rak <strong><?= $rak->nama_rak;?></strong>
					</div>
				<?php }?>
			    </div>
	        </div>
    	</div>
    </div>
</section>
</div>

