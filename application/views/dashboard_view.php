<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

<?php if($this->session->userdata('level') == 'Anggota'){ redirect(base_url('transaksi'));}?>
<?php if($this->session->userdata('level') == 'Kepala Sekolah'){ redirect(base_url('dashboard'));}?>
<!-- Content Wrapper. Contains page content -->
    <!-- Content Header (Page header) -->
  <div class="content-wrapper">
    <section class="content-header">
      <h1>
        Dashboard  <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>
    <!-- Main content -->
      <section class="content">
        <?php 
          $recent = isset($recent_pinjam) ? $recent_pinjam : array(); 
          $popular = isset($popular_books) ? $popular_books : array();
          $totalTerlambat = isset($total_terlambat) ? $total_terlambat : 0;
          $pinjamHariIni = isset($pinjam_hari_ini) ? $pinjam_hari_ini : 0;
          $overdueList = isset($overdue_list) ? $overdue_list : array();
        ?>
        <div class="row summary-cards">
          <div class="col-md-3 col-sm-6">
            <div class="summary-card cyan">
              <div class="card-label">Total Anggota</div>
              <div class="card-value"><?= $count_pengguna;?></div>
              <div class="card-icon"><i class="fa fa-users"></i></div>
              <a href="<?= base_url('user');?>" class="card-link">Kelola anggota</a>
            </div>
          </div>
          <div class="col-md-3 col-sm-6">
            <div class="summary-card blue">
              <div class="card-label">Koleksi Buku</div>
              <div class="card-value"><?= $count_buku;?></div>
              <div class="card-icon"><i class="fa fa-book"></i></div>
              <a href="<?= base_url('data');?>" class="card-link">Lihat katalog</a>
            </div>
          </div>
          <div class="col-md-3 col-sm-6">
            <div class="summary-card green">
              <div class="card-label">Sedang Dipinjam</div>
              <div class="card-value"><?= $count_pinjam;?></div>
              <div class="card-icon"><i class="fa fa-exchange"></i></div>
              <a href="<?= base_url('transaksi');?>" class="card-link">Detail transaksi</a>
            </div>
          </div>
          <div class="col-md-3 col-sm-6">
            <div class="summary-card red">
              <div class="card-label">Sudah Kembali</div>
              <div class="card-value"><?= $count_kembali;?></div>
              <div class="card-icon"><i class="fa fa-undo"></i></div>
              <a href="<?= base_url('transaksi/kembali');?>" class="card-link">Riwayat kembali</a>
            </div>
          </div>
        </div>
        
        <div class="row insight-row">
          <div class="col-md-4">
            <div class="insight-card gradient-orange clickable" data-toggle="modal" data-target="#modalOverdue">
              <div class="insight-title">Pinjaman Terlambat</div>
              <div class="insight-value"><?= $totalTerlambat;?></div>
              <p class="insight-note">
                <?php if($totalTerlambat > 0){?>
                  Klik untuk melihat daftar anggota
                <?php }else{?>
                  Belum ada pinjaman terlambat
                <?php }?>
              </p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="insight-card gradient-blue">
              <div class="insight-title">Pinjaman Hari Ini</div>
              <div class="insight-value"><?= $pinjamHariIni;?></div>
              <p class="insight-note"><?= date('d M Y');?></p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="insight-card gradient-purple">
              <div class="insight-title">Total Buku di Sistem</div>
              <div class="insight-value"><?= $count_buku;?></div>
              <p class="insight-note">Stok tercatat: <?= isset($total_buku_dipinjam) ? $total_buku_dipinjam : $count_buku;?> eksemplar</p>
            </div>
          </div>
        </div>
        
        <div class="row panel-row">
          <div class="col-md-8">
            <div class="box box-primary panel-card">
              <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-clock-o"></i> Aktivitas Peminjaman Terbaru</h3>
                <div class="box-tools">
                  <a href="<?= base_url('transaksi');?>" class="btn btn-sm btn-primary"><i class="fa fa-list"></i> Lihat semua</a>
                </div>
              </div>
              <div class="box-body table-responsive">
                <table class="table table-hover recent-table">
                  <thead>
                    <tr>
                      <th>No Pinjam</th>
                      <th>Anggota</th>
                      <th>Tgl Pinjam</th>
                      <th>Jatuh Tempo</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if(!empty($recent)): ?>
                      <?php foreach($recent as $row): 
                        $statusClass = ($row['status'] == 'Di Kembalikan') ? 'label-success' : 'label-warning';
                      ?>
                      <tr>
                        <td><strong><?= $row['pinjam_id'];?></strong></td>
                        <td><?= !empty($row['nama']) ? $row['nama'] : '-';?></td>
                        <td><?= $row['tgl_pinjam'];?></td>
                        <td><?= $row['tgl_balik'];?></td>
                        <td><span class="label <?= $statusClass;?>"><?= $row['status'];?></span></td>
                      </tr>
                      <?php endforeach;?>
                    <?php else: ?>
                      <tr>
                        <td colspan="5" class="text-center text-muted">
                          <i class="fa fa-info-circle"></i> Belum ada data peminjaman terbaru.
                        </td>
                      </tr>
                    <?php endif;?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="box box-warning panel-card">
              <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-fire"></i> Buku Paling Laris</h3>
              </div>
              <div class="box-body popular-list">
                <?php if(!empty($popular)): ?>
                  <?php $rank = 1; foreach($popular as $book): ?>
                  <div class="popular-item">
                    <div class="rank"><?= $rank++;?></div>
                    <div class="detail">
                      <strong><?= $book['title'];?></strong>
                      <p><i class="fa fa-user"></i> <?= $book['pengarang'];?> &nbsp; <span class="badge bg-blue"><?= $book['nama_kategori'];?></span></p>
                    </div>
                    <div class="value"><?= $book['total_pinjam'];?>x</div>
                  </div>
                  <?php endforeach;?>
                <?php else: ?>
                  <p class="text-muted text-center"><i class="fa fa-info-circle"></i> Belum ada statistik.</p>
                <?php endif;?>
              </div>
            </div>
            
            <div class="box box-success panel-card">
              <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-bolt"></i> Aksi Cepat</h3>
              </div>
              <div class="box-body quick-actions">
                <a href="<?= base_url('transaksi/pinjam');?>" class="btn btn-block btn-success"><i class="fa fa-plus"></i> Tambah Peminjaman</a>
                <a href="<?= base_url('data/bukutambah');?>" class="btn btn-block btn-info"><i class="fa fa-plus-square"></i> Input Buku Baru</a>
                <a href="<?= base_url('laporan/peminjaman');?>" class="btn btn-block btn-warning"><i class="fa fa-file-text-o"></i> Laporan Peminjaman</a>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
    <!-- /.content -->
    
    <div class="modal fade" id="modalOverdue" tabindex="-1" role="dialog" aria-labelledby="modalOverdueLabel">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title" id="modalOverdueLabel"><i class="fa fa-clock-o"></i> Daftar Pinjaman Terlambat</h4>
          </div>
          <div class="modal-body">
            <?php if(!empty($overdueList)): ?>
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>No Pinjam</th>
                      <th>Nama Anggota</th>
                      <th>Telepon</th>
                      <th>Tgl Pinjam</th>
                      <th>Jatuh Tempo</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($overdueList as $item): ?>
                    <tr>
                      <td><?= $item['pinjam_id'];?></td>
                      <td><?= !empty($item['nama']) ? $item['nama'] : '-';?></td>
                      <td><?= !empty($item['telepon']) ? $item['telepon'] : '-';?></td>
                      <td><?= $item['tgl_pinjam'];?></td>
                      <td><?= $item['tgl_balik'];?></td>
                      <td>
                        <a href="<?= base_url('transaksi/detailpinjam/'.$item['pinjam_id']);?>" class="btn btn-xs btn-primary">
                          <i class="fa fa-eye"></i> Detail
                        </a>
                      </td>
                    </tr>
                    <?php endforeach;?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <p class="text-center text-muted" style="margin:20px 0;">
                <i class="fa fa-smile-o"></i> Tidak ada pinjaman yang terlambat saat ini.
              </p>
            <?php endif;?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
          </div>
        </div>
      </div>
    </div>
    
    <style>
    .summary-cards .summary-card{
      background:#fff;
      padding:18px;
      margin-bottom:20px;
      border-radius:14px;
      position:relative;
      overflow:hidden;
      color:#fff;
      box-shadow:0 8px 18px rgba(0,0,0,0.08);
    }
    .summary-card .card-label{
      font-size:13px;
      letter-spacing:.5px;
      text-transform:uppercase;
      opacity:0.85;
    }
    .summary-card .card-value{
      font-size:36px;
      font-weight:700;
      margin:8px 0 4px;
    }
    .summary-card .card-icon{
      position:absolute;
      right:20px;
      bottom:18px;
      font-size:34px;
      opacity:0.3;
    }
    .summary-card .card-link{
      color:#fff;
      font-size:12px;
      text-decoration:underline;
    }
    .summary-card.cyan{background:linear-gradient(135deg,#36d1dc,#5b86e5);}
    .summary-card.blue{background:linear-gradient(135deg,#4facfe,#00f2fe);}
    .summary-card.green{background:linear-gradient(135deg,#11998e,#38ef7d);}
    .summary-card.red{background:linear-gradient(135deg,#f45c43,#eb3349);}
    
    .insight-row .insight-card{
      background:#fff;
      border-radius:12px;
      padding:18px;
      margin-bottom:20px;
      color:#fff;
      box-shadow:0 8px 18px rgba(0,0,0,0.07);
    }
    .insight-card .insight-title{
      font-size:14px;
      letter-spacing:.5px;
      text-transform:uppercase;
    }
    .insight-card .insight-value{
      font-size:40px;
      font-weight:700;
      margin:10px 0 6px;
    }
    .insight-card .insight-note{
      margin:0;
      font-size:12px;
      opacity:0.8;
    }
    .insight-card.clickable{
      cursor:pointer;
    }
.insight-card.gradient-orange{background:linear-gradient(135deg,#f7971e,#ffd200);}
.insight-card.gradient-blue{background:linear-gradient(135deg,#5ee7df,#b490ca);}
.insight-card.gradient-purple{background:linear-gradient(135deg,#8e2de2,#4a00e0);}
    
    .panel-row .panel-card{
      border-radius:12px;
      box-shadow:0 12px 25px rgba(0,0,0,0.08);
    }
    .recent-table th{
      background:#f8f9fb;
      text-transform:uppercase;
      font-size:12px;
      color:#777;
    }
    .recent-table td{
      vertical-align:middle;
    }
    .popular-list .popular-item{
      display:flex;
      align-items:center;
      padding:10px 0;
      border-bottom:1px solid #f0f0f0;
    }
    .popular-item:last-child{border-bottom:none;}
    .popular-item .rank{
      font-size:18px;
      width:30px;
      font-weight:bold;
      color:#f39c12;
    }
    .popular-item .detail{
      flex:1;
      font-size:12px;
    }
    .popular-item .detail p{
      margin:3px 0 0;
      color:#777;
    }
    .popular-item .value{
      font-weight:bold;
      color:#3c8dbc;
    }
    .quick-actions .btn{
      margin-bottom:10px;
      border-radius:8px;
      font-weight:600;
    }
    .quick-actions .btn:last-child{margin-bottom:0;}
    
    @media (max-width: 991px){
      .summary-card .card-icon{
        font-size:26px;
      }
      .summary-card .card-value{
        font-size:30px;
      }
    }
    </style>
