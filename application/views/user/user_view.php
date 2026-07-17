<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>
<?php 
$total_siswa = count($user);
$total_laki = 0;
$total_perempuan = 0;
foreach($user as $row){
	if(isset($row['jenkel'])){
		if(stripos($row['jenkel'], 'L') === 0){
			$total_laki++;
		}elseif(stripos($row['jenkel'], 'P') === 0){
			$total_perempuan++;
		}
	}
}
$lainnya = $total_siswa - ($total_laki + $total_perempuan);
?>
<div class="content-wrapper">
  <section class="content-header">
    <h1>
      <i class="fa fa-edit" style="color:green"> </i>  Daftar Data User
    </h1>
    <ol class="breadcrumb">
			<li><a href="<?php echo base_url('dashboard');?>"><i class="fa fa-dashboard"></i>&nbsp; Dashboard</a></li>
			<li class="active"><i class="fa fa-file-text"></i>&nbsp; Daftar Data User</li>
    </ol>
  </section>
  <section class="content">
	<?php if(!empty($this->session->flashdata())){ echo $this->session->flashdata('pesan');}?>
	<div class="row">
	    <div class="col-md-12">
	        <div class="box box-primary">
                <div class="box-header with-border">
                    <a href="user/tambah"><button class="btn btn-primary"><i class="fa fa-plus"> </i> Tambah User</button></a>
                </div>
				<!-- /.box-header -->
				<div class="box-body">
				<div class="row dashboard-stats">
					<div class="col-md-3 col-sm-6">
						<div class="mini-card primary">
							<div class="card-icon"><i class="fa fa-users"></i></div>
							<div class="card-label">Total Siswa</div>
							<div class="card-value"><?= $total_siswa;?></div>
						</div>
					</div>
					<div class="col-md-3 col-sm-6">
						<div class="mini-card success">
							<div class="card-icon"><i class="fa fa-male"></i></div>
							<div class="card-label">Laki-Laki</div>
							<div class="card-value"><?= $total_laki;?></div>
						</div>
					</div>
					<div class="col-md-3 col-sm-6">
						<div class="mini-card warning">
							<div class="card-icon"><i class="fa fa-female"></i></div>
							<div class="card-label">Perempuan</div>
							<div class="card-value"><?= $total_perempuan;?></div>
						</div>
					</div>
					<div class="col-md-3 col-sm-6">
						<div class="mini-card info">
							<div class="card-icon"><i class="fa fa-id-card"></i></div>
							<div class="card-label">Lainnya</div>
							<div class="card-value"><?= $lainnya;?></div>
						</div>
					</div>
				</div>
				<div class="table-responsive">
                    <br/>
                    <table id="example1" class="table table-bordered table-striped table" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>User</th>
                                <th>Jenkel</th>
                                <th>Telepon</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no=1;foreach($user as $isi){?>
                            <tr>
                                <td><?= $no;?></td>
                                <td><?= $isi['anggota_id'];?></td>
                                <td>
                                    <center>
                                        <?php if(!empty($isi['foto'] !== "-")){?>
                                        <img src="<?php echo base_url();?>assets_style/image/<?php echo $isi['foto'];?>" alt="#" 
                                        class="img-responsive" style="height:auto;width:100px;"/>
                                        <?php }else{?>
                                            <!--<img src="" alt="#" class="user-image" style="border:2px solid #fff;"/>-->
                                            <i class="fa fa-user fa-3x" style="color:#333;"></i>
                                        <?php }?>
                                    </center>
                                </td>
                                <td><?= $isi['nama'];?></td>
                                <td><?= $isi['user'];?></td>
                                <td><?= $isi['jenkel'];?></td>
                                <td><?= $isi['telepon'];?></td>
                                <td><?= $isi['alamat'];?></td>
                                <td style="width:20%;">
                                    <a href="<?= base_url('user/edit/'.$isi['id_login']);?>"><button class="btn btn-success"><i class="fa fa-edit"></i></button></a>
                                    <a href="<?= base_url('user/del/'.$isi['id_login']);?>" onclick="return confirm('Anda yakin user akan dihapus ?');">
									<button class="btn btn-danger"><i class="fa fa-trash"></i></button></a>
									<a href="<?= base_url('user/detail/'.$isi['id_login']);?>" target="_blank"><button class="btn btn-primary">
										<i class="fa fa-print"></i> Cetak Kartu</button></a>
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
.dashboard-stats {
	margin-bottom: 25px;
}
.mini-card {
	background: #fff;
	border-radius: 12px;
	padding: 18px;
	margin-bottom: 15px;
	box-shadow: 0 4px 12px rgba(0,0,0,0.08);
	position: relative;
	overflow: hidden;
}
.mini-card .card-icon {
	font-size: 32px;
	margin-bottom: 10px;
	color: rgba(255,255,255,0.9);
}
.mini-card .card-label {
	font-size: 13px;
	text-transform: uppercase;
	letter-spacing: 1px;
	color: rgba(255,255,255,0.8);
}
.mini-card .card-value {
	font-size: 30px;
	font-weight: bold;
	color: #fff;
}
.mini-card.primary {background: linear-gradient(135deg,#3c8dbc,#00c0ef);}
.mini-card.success {background: linear-gradient(135deg,#00a65a,#27ae60);}
.mini-card.warning {background: linear-gradient(135deg,#f39c12,#f1c40f);}
.mini-card.info {background: linear-gradient(135deg,#8e44ad,#9b59b6);}
.mini-card:after {
	content:"";
	position:absolute;
	right:-30px;
	top:-30px;
	width:100px;
	height:100px;
	border-radius:50%;
	background:rgba(255,255,255,0.15);
}
.mini-card:before {
	content:"";
	position:absolute;
	left:-20px;
	bottom:-20px;
	width:70px;
	height:70px;
	border-radius:50%;
	background:rgba(255,255,255,0.1);
}
</style>