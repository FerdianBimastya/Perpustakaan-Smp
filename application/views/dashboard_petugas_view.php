<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

<?php if($this->session->userdata('level') == 'Anggota'){ redirect(base_url('transaksi'));}?>
<?php if($this->session->userdata('level') == 'Kepala Sekolah'){ redirect(base_url('dashboard'));}?>

<div class="content-wrapper" style="background: #f4f7f6; min-height: 100vh; padding-bottom: 50px;">
    <!-- Content Header -->
    <section class="content-header" style="padding: 25px 15px 10px;">
        <div class="row">
            <div class="col-md-6">
                <h1 style="margin: 0; font-weight: 800; color: #2d3436; font-size: 28px;">
                    Dashboard <small style="color: #636e72; font-weight: 400; font-size: 16px;">Control panel</small>
                </h1>
            </div>
            <div class="col-md-6 text-right">
                <ol class="breadcrumb" style="background: transparent; margin: 0; padding: 10px 0;">
                    <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">Dashboard</li>
                </ol>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content" style="padding: 15px;">
        <?php 
          $recent = isset($recent_pinjam) ? $recent_pinjam : array(); 
          $popular = isset($popular_books) ? $popular_books : array();
          $totalTerlambat = isset($total_terlambat) ? $total_terlambat : 0;
          $pinjamHariIni = isset($pinjam_hari_ini) ? $pinjam_hari_ini : 0;
          $overdueList = isset($overdue_list) ? $overdue_list : array();
        ?>

        <!-- Flash Messages -->
        <?php if($this->session->flashdata('pesan')): ?>
            <div class="alert alert-info alert-dismissible" style="border-radius: 12px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <i class="icon fa fa-info"></i> <?php echo $this->session->flashdata('pesan');?>
            </div>
        <?php endif; ?>

        <!-- Summary Cards Row 1 -->
        <div class="row summary-cards">
            <div class="col-md-3 col-sm-6">
                <div class="summary-card card-blue">
                    <div class="card-body-custom">
                        <div class="card-info">
                            <div class="card-label">TOTAL ANGGOTA</div>
                            <div class="card-value"><?= $count_pengguna;?></div>
                            <a href="<?= base_url('user');?>" class="card-link">Kelola anggota</a>
                        </div>
                        <div class="card-icon-wrap">
                            <i class="fa fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="summary-card card-cyan">
                    <div class="card-body-custom">
                        <div class="card-info">
                            <div class="card-label">KOLEKSI BUKU</div>
                            <div class="card-value"><?= $count_buku;?></div>
                            <a href="<?= base_url('data');?>" class="card-link">Lihat katalog</a>
                        </div>
                        <div class="card-icon-wrap">
                            <i class="fa fa-book"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="summary-card card-teal">
                    <div class="card-body-custom">
                        <div class="card-info">
                            <div class="card-label">SEDANG DIPINJAM</div>
                            <div class="card-value"><?= $count_pinjam;?></div>
                            <a href="<?= base_url('transaksi');?>" class="card-link">Detail transaksi</a>
                        </div>
                        <div class="card-icon-wrap">
                            <i class="fa fa-exchange"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="summary-card card-red">
                    <div class="card-body-custom">
                        <div class="card-info">
                            <div class="card-label">SUDAH KEMBALI</div>
                            <div class="card-value"><?= $count_kembali;?></div>
                            <a href="<?= base_url('transaksi/kembali');?>" class="card-link">Riwayat kembali</a>
                        </div>
                        <div class="card-icon-wrap">
                            <i class="fa fa-undo"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Insight Cards Row 2 -->
        <div class="row insight-row" style="margin-top: 10px;">
            <div class="col-md-4">
                <div class="insight-card card-yellow <?= ($totalTerlambat > 0) ? 'clickable' : '';?>" 
                     <?= ($totalTerlambat > 0) ? 'data-toggle="modal" data-target="#modalOverdue"' : '';?>>
                    <div class="insight-label">PINJAMAN TERLAMBAT</div>
                    <div class="insight-value"><?= $totalTerlambat;?></div>
                    <p class="insight-note">
                        <?php if($totalTerlambat > 0): ?>
                            <i class="fa fa-exclamation-circle"></i> Klik untuk melihat daftar anggota
                        <?php else: ?>
                            Belum ada pinjaman terlambat
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="insight-card card-purple-light">
                    <div class="insight-label">PINJAMAN HARI INI</div>
                    <div class="insight-value"><?= $pinjamHariIni;?></div>
                    <p class="insight-note"><?= date('d M Y');?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="insight-card card-purple-dark">
                    <div class="insight-label">TOTAL BUKU DI SISTEM</div>
                    <div class="insight-value"><?= $count_buku;?></div>
                    <p class="insight-note">Stok tercatat: <?= isset($total_buku_dipinjam) ? $total_buku_dipinjam : $count_buku;?> eksemplar</p>
                </div>
            </div>
        </div>

        <!-- Main Panels Row 3 -->
        <div class="row" style="margin-top: 20px;">
            <!-- Left Column: Recent Activity -->
            <div class="col-md-8">
                <div class="panel-box">
                    <div class="panel-header">
                        <h3 class="panel-title"><i class="fa fa-clock-o"></i> Aktivitas Peminjaman Terbaru</h3>
                        <a href="<?= base_url('transaksi');?>" class="btn btn-sm btn-panel-action"><i class="fa fa-list"></i> Lihat semua</a>
                    </div>
                    <div class="panel-body no-padding">
                        <div class="table-responsive">
                            <table class="table custom-table">
                                <thead>
                                    <tr>
                                        <th>NO PINJAM</th>
                                        <th>ANGGOTA</th>
                                        <th>TGL PINJAM</th>
                                        <th>JATUH TEMPO</th>
                                        <th class="text-center">STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($recent)): ?>
                                        <?php foreach($recent as $row): 
                                            $statusColor = ($row['status'] == 'Di Kembalikan') ? '#10b981' : '#f59e0b';
                                            $statusBg = ($row['status'] == 'Di Kembalikan') ? '#ecfdf5' : '#fffbeb';
                                        ?>
                                        <tr>
                                            <td class="font-bold"><?= $row['pinjam_id'];?></td>
                                            <td><?= !empty($row['nama']) ? $row['nama'] : '-';?></td>
                                            <td><?= date('Y-m-d', strtotime($row['tgl_pinjam']));?></td>
                                            <td><?= date('Y-m-d', strtotime($row['tgl_balik']));?></td>
                                            <td class="text-center">
                                                <span class="status-badge" style="background: <?= $statusBg;?>; color: <?= $statusColor;?>;">
                                                    <?= $row['status'];?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach;?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center" style="padding: 40px; color: #999;">
                                                <i class="fa fa-info-circle fa-2x" style="display: block; margin-bottom: 10px;"></i>
                                                Belum ada data peminjaman terbaru.
                                            </td>
                                        </tr>
                                    <?php endif;?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Popular & Actions -->
            <div class="col-md-4">
                <!-- Popular Books -->
                <div class="panel-box" style="margin-bottom: 25px;">
                    <div class="panel-header">
                        <h3 class="panel-title"><i class="fa fa-fire"></i> Buku Paling Laris</h3>
                    </div>
                    <div class="panel-body">
                        <?php if(!empty($popular)): ?>
                            <ul class="popular-list">
                                <?php $rank = 1; foreach($popular as $book): ?>
                                <li class="popular-item">
                                    <div class="rank-num"><?= $rank++;?></div>
                                    <div class="book-details">
                                        <div class="book-title"><?= $book['title'];?></div>
                                        <div class="book-meta">
                                            <i class="fa fa-user"></i> <?= $book['pengarang'];?>
                                            <span class="category-tag">pendidikan</span>
                                        </div>
                                    </div>
                                    <div class="borrow-count"><?= $book['total_pinjam'];?>x</div>
                                </li>
                                <?php endforeach;?>
                            </ul>
                        <?php else: ?>
                            <div class="text-center" style="padding: 20px; color: #999;">
                                <p>Belum ada statistik buku.</p>
                            </div>
                        <?php endif;?>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="panel-box">
                    <div class="panel-header">
                        <h3 class="panel-title"><i class="fa fa-bolt"></i> Aksi Cepat</h3>
                    </div>
                    <div class="panel-body">
                        <div class="action-buttons">
                            <a href="<?= base_url('transaksi/pinjam');?>" class="btn btn-action btn-green">
                                <i class="fa fa-plus"></i> Tambah Peminjaman
                            </a>
                            <a href="<?= base_url('data/bukutambah');?>" class="btn btn-action btn-cyan">
                                <i class="fa fa-plus-square"></i> Input Buku Baru
                            </a>
                            <a href="<?= base_url('laporan/peminjaman');?>" class="btn btn-action btn-orange">
                                <i class="fa fa-file-text-o"></i> Laporan Peminjaman
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Overdue -->
<div class="modal fade" id="modalOverdue" tabindex="-1" role="dialog" aria-labelledby="modalOverdueLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #f7971e, #ffd200); color: #fff; padding: 20px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #fff; opacity: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title" id="modalOverdueLabel"><i class="fa fa-clock-o"></i> Daftar Pinjaman Terlambat</h4>
            </div>
            <div class="modal-body" style="padding: 0;">
                <?php if(!empty($overdueList)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" style="margin-bottom: 0;">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th style="padding: 15px;">No Pinjam</th>
                                    <th>Nama Anggota</th>
                                    <th>Telepon</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Jatuh Tempo</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($overdueList as $item): ?>
                                <tr>
                                    <td style="padding: 12px 15px;"><strong><?= $item['pinjam_id'];?></strong></td>
                                    <td><?= !empty($item['nama']) ? $item['nama'] : '-';?></td>
                                    <td><?= !empty($item['telepon']) ? $item['telepon'] : '-';?></td>
                                    <td><?= $item['tgl_pinjam'];?></td>
                                    <td class="text-danger"><strong><?= $item['tgl_balik'];?></strong></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('transaksi/detailpinjam/'.$item['pinjam_id']);?>" class="btn btn-xs btn-primary" style="border-radius: 4px;">
                                            <i class="fa fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center" style="padding: 40px; color: #999;">
                        <i class="fa fa-smile-o fa-3x" style="margin-bottom: 15px; display: block;"></i>
                        <p>Tidak ada pinjaman yang terlambat saat ini.</p>
                    </div>
                <?php endif;?>
            </div>
            <div class="modal-footer" style="background: #f8f9fa;">
                <button type="button" class="btn btn-default" data-dismiss="modal" style="border-radius: 8px;">Tutup</button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Global Content Wrapper Override */
    .content-wrapper { font-family: 'Poppins', 'Source Sans Pro', sans-serif !important; }

    /* Summary Cards */
    .summary-cards .summary-card {
        border-radius: 16px;
        margin-bottom: 20px;
        color: #fff;
        border: none;
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        transition: transform 0.3s, box-shadow 0.3s;
        overflow: hidden;
    }
    .summary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.18);
    }
    .card-body-custom {
        padding: 20px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        min-height: 120px;
    }
    .card-info { flex: 1; }
    .card-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        opacity: 0.9;
        margin-bottom: 5px;
    }
    .card-value {
        font-size: 38px;
        font-weight: 800;
        margin-bottom: 8px;
        line-height: 1;
    }
    .card-link {
        font-size: 12px;
        color: rgba(255,255,255,0.9);
        text-decoration: none;
        display: inline-block;
        border-bottom: 1px dashed rgba(255,255,255,0.5);
    }
    .card-link:hover { color: #fff; border-bottom-style: solid; }
    .card-icon-wrap {
        font-size: 45px;
        opacity: 0.25;
        margin-left: 10px;
    }

    /* Card Gradients */
    .card-blue { background: linear-gradient(135deg, #4481eb 0%, #04befe 100%); }
    .card-cyan { background: linear-gradient(135deg, #00c6ff 0%, #0072ff 100%); }
    .card-teal { background: linear-gradient(135deg, #13f1fc 0%, #0470dc 100%); }
    .card-red { background: linear-gradient(135deg, #ff5f6d 0%, #ffc371 100%); }

    /* Insight Cards */
    .insight-card {
        padding: 22px;
        border-radius: 16px;
        color: #fff;
        margin-bottom: 20px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
    }
    .insight-card.clickable { cursor: pointer; transition: transform 0.2s; }
    .insight-card.clickable:hover { transform: scale(1.02); }
    .insight-label { font-size: 11px; font-weight: 700; letter-spacing: 1px; opacity: 0.9; }
    .insight-value { font-size: 42px; font-weight: 800; margin: 10px 0; }
    .insight-note { margin: 0; font-size: 12px; opacity: 0.8; }

    .card-yellow { background: linear-gradient(135deg, #f7971e, #ffd200); }
    .card-purple-light { background: linear-gradient(135deg, #5ee7df 0%, #b490ca 100%); }
    .card-purple-dark { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }

    /* Panels */
    .panel-box {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
        border: none;
    }
    .panel-header {
        padding: 18px 22px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .panel-title { margin: 0; font-size: 17px; font-weight: 700; color: #2d3436; }
    .panel-title i { color: #2563eb; margin-right: 8px; }
    .btn-panel-action {
        background: #eff6ff;
        color: #2563eb;
        font-weight: 600;
        border-radius: 8px;
        padding: 6px 14px;
        border: none;
        transition: all 0.2s;
    }
    .btn-panel-action:hover { background: #2563eb; color: #fff; }

    /* Custom Table */
    .custom-table { margin-bottom: 0; }
    .custom-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        padding: 15px 22px;
        border-bottom: 1px solid #f1f5f9;
    }
    .custom-table tbody td {
        padding: 16px 22px;
        vertical-align: middle;
        font-size: 14px;
        color: #475569;
        border-top: 1px solid #f8fafc;
    }
    .font-bold { font-weight: 700; color: #1e293b; }
    .status-badge {
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    /* Popular List */
    .popular-list { list-style: none; padding: 0; margin: 0; }
    .popular-item {
        display: flex;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .popular-item:last-child { border-bottom: none; }
    .rank-num {
        width: 30px;
        font-size: 18px;
        font-weight: 800;
        color: #f59e0b;
    }
    .book-details { flex: 1; margin-left: 5px; }
    .book-title { font-weight: 700; color: #1e293b; font-size: 14px; margin-bottom: 4px; }
    .book-meta { font-size: 11px; color: #64748b; display: flex; align-items: center; gap: 8px; }
    .category-tag {
        background: #eff6ff;
        color: #2563eb;
        padding: 1px 8px;
        border-radius: 4px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 9px;
    }
    .borrow-count { font-weight: 700; color: #2563eb; font-size: 14px; }

    /* Quick Actions */
    .action-buttons { display: flex; flex-direction: column; gap: 12px; }
    .btn-action {
        width: 100%;
        padding: 14px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        border: none;
        color: #fff;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.2s;
    }
    .btn-action:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.15); color: #fff; }
    .btn-green { background: #10b981; }
    .btn-cyan { background: #0ea5e9; }
    .btn-orange { background: #f59e0b; }

    @media (max-width: 991px) {
        .card-value { font-size: 30px; }
        .insight-value { font-size: 32px; }
    }
</style>
