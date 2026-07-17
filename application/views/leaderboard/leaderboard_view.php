<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>
<div class="content-wrapper">
  <section class="content-header">
    <h1>
      <i class="fa fa-trophy" style="color:gold"> </i>  <?= $title_web;?>
    </h1>
    <ol class="breadcrumb">
			<li><a href="<?php echo base_url('dashboard');?>"><i class="fa fa-dashboard"></i>&nbsp; Dashboard</a></li>
			<li class="active"><i class="fa fa-trophy"></i>&nbsp; <?= $title_web;?></li>
    </ol>
  </section>
  <section class="content">
	<div class="row">
	    <div class="col-md-12">
	        <div class="box box-primary">
                <div class="box-header with-border">
					<h4><i class="fa fa-star"></i> Top 10 Peminjam Terbanyak</h4>
                    <div class="pull-right">
                        <span class="label label-info">
                            <i class="fa fa-info-circle"></i> Sistem Poin: 1 Buku = 10 Poin
                        </span>
                    </div>
                </div>
			    <!-- /.box-header -->
			    <div class="box-body">
					<?php $highlight = array_slice($leaderboard,0,3);?>
					<?php if(!empty($highlight)):?>
					<div class="row highlight-row">
						<?php $rankColor = ['gold','silver','bronze']; $rankLabel = ['Juara 1','Juara 2','Juara 3'];?>
						<?php foreach($highlight as $idx => $row):?>
						<div class="col-md-4 col-sm-6">
							<div class="champ-card <?= $rankColor[$idx];?>">
								<div class="champ-rank"><?= $rankLabel[$idx];?></div>
								<h3><?= $row['nama'];?></h3>
								<p class="meta"><i class="fa fa-id-card"></i> <?= $row['anggota_id'];?> • <?= $row['jenkel'];?></p>
								<div class="champ-stats">
									<span><i class="fa fa-book"></i> <?= $row['total_pinjam'];?> Buku</span>
									<span><i class="fa fa-star"></i> <?= $row['total_poin'];?> Poin</span>
								</div>
							</div>
						</div>
						<?php endforeach;?>
					</div>
					<?php endif;?>
					<div class="table-responsive leaderboard-table-wrapper">
                    <table id="example1" class="table table-striped leaderboard-table" width="100%">
                        <thead>
                            <tr>
                                <th width="5%">Rank</th>
                                <th width="10%">Medali</th>
                                <th width="15%">ID Anggota</th>
                                <th width="25%">Nama</th>
                                <th width="10%">Jenis Kelamin</th>
                                <th width="15%">Telepon</th>
                                <th width="15%">Total Pinjam</th>
                                <th width="15%">Total Poin</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php 
                        $no=1;
                        foreach($leaderboard as $isi){
                            // Menentukan medali berdasarkan ranking
                            $medal = '';
                            $medal_color = '';
                            if($no == 1) {
                                $medal = '<i class="fa fa-trophy" style="color:gold;font-size:24px;"></i>';
                                $medal_color = 'background: linear-gradient(45deg, #FFD700, #FFA500);';
                            } elseif($no == 2) {
                                $medal = '<i class="fa fa-trophy" style="color:silver;font-size:20px;"></i>';
                                $medal_color = 'background: linear-gradient(45deg, #C0C0C0, #A9A9A9);';
                            } elseif($no == 3) {
                                $medal = '<i class="fa fa-trophy" style="color:#CD7F32;font-size:18px;"></i>';
                                $medal_color = 'background: linear-gradient(45deg, #CD7F32, #B8860B);';
                            } else {
                                $medal = '<i class="fa fa-star" style="color:#4CAF50;font-size:16px;"></i>';
                                $medal_color = 'background: #f9f9f9;';
                            }
                        ?>
                            <tr class="body-row" style="<?= $medal_color ?>">
                                <td>
                                    <center>
                                        <strong><?= $no;?></strong>
                                    </center>
                                </td>
                                <td>
                                    <center>
                                        <?= $medal;?>
                                    </center>
                                </td>
                                <td><?= $isi['anggota_id'];?></td>
                                <td><strong><?= $isi['nama'];?></strong></td>
                                <td><?= $isi['jenkel'];?></td>
                                <td><?= $isi['telepon'];?></td>
                                <td>
                                    <center>
                                        <span class="badge bg-blue" style="font-size:16px;padding:8px 12px;">
                                            <?= $isi['total_pinjam'];?> Buku
                                        </span>
                                    </center>
                                </td>
                                <td>
                                    <center>
                                        <span class="badge bg-green" style="font-size:16px;padding:8px 12px;">
                                            <?= $isi['total_poin'];?> Poin
                                        </span>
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
.badge.bg-blue {
    background-color: #3c8dbc !important;
    color: white;
}
.badge.bg-green {
    background-color: #00a65a !important;
    color: white;
}
.label.label-info {
    background-color: #00c0ef !important;
    color: white;
    font-size: 12px;
    padding: 5px 10px;
}
.table > thead > tr > th {
    color: white;
    font-weight: bold;
}
.table > tbody > tr > td {
    vertical-align: middle;
}
.highlight-row{
	margin-bottom:20px;
}
.champ-card{
	background:#fff;
	border-radius:16px;
	padding:18px;
	box-shadow:0 12px 25px rgba(0,0,0,0.08);
	color:#fff;
	margin-bottom:15px;
	position:relative;
	overflow:hidden;
}
.champ-card:after{
	content:"";
	position:absolute;
	width:120px;
	height:120px;
	border-radius:50%;
	background:rgba(255,255,255,0.15);
	right:-30px;
	top:-30px;
}
.champ-card h3{
	margin:10px 0 5px;
	font-weight:700;
	letter-spacing:.5px;
}
.champ-card .meta{
	font-size:12px;
	opacity:.85;
	margin-bottom:12px;
}
.champ-card .champ-stats span{
	display:inline-block;
	font-weight:600;
	margin-right:12px;
	font-size:13px;
}
.champ-card.gold{background:linear-gradient(135deg,#ffd700,#ffa500);}
.champ-card.silver{background:linear-gradient(135deg,#cfd9df,#a6a6a6);}
.champ-card.bronze{background:linear-gradient(135deg,#cd7f32,#b86b2d);}
.leaderboard-table-wrapper{
	border-radius:16px;
	background:#fff;
	padding:15px;
	box-shadow:0 8px 20px rgba(0,0,0,0.05);
}
.leaderboard-table thead tr{
	background:linear-gradient(45deg,#f6d365,#fda085);
	color:#fff;
	text-transform:uppercase;
	letter-spacing:.5px;
}
.leaderboard-table tbody tr.body-row{
	background:#fff;
}
.champ-rank{
	text-transform:uppercase;
	font-size:12px;
	letter-spacing:1px;
	opacity:.9;
}
</style> 