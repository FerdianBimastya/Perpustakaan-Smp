<?php defined('BASEPATH') OR exit('No direct script access allowed');?>

<div class="content-wrapper" style="background: #f4f7f6; min-height: 100vh; padding-bottom: 50px;">
    <!-- Content Header -->
    <section class="content-header" style="padding: 25px 15px 10px;">
        <div class="row">
            <div class="col-md-6">
                <h1 style="margin: 0; font-weight: 800; color: #2d3436; font-size: 28px;">
                    Dashboard Kepala Sekolah <small style="color: #636e72; font-weight: 400; font-size: 16px;">Control panel</small>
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
        <!-- Summary Cards Row 1 -->
        <div class="row summary-cards">
            <div class="col-md-3 col-sm-6">
                <div class="summary-card card-blue">
                    <div class="card-body-custom">
                        <div class="card-info">
                            <div class="card-label">TOTAL ANGGOTA</div>
                            <div class="card-value"><?= $total_anggota;?></div>
                            <a href="<?= base_url('laporan/anggota');?>" class="card-link">Laporan anggota</a>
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
                            <a href="<?= base_url('laporan/buku');?>" class="card-link">Laporan buku</a>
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
                            <a href="<?= base_url('laporan/peminjaman');?>" class="card-link">Laporan peminjaman</a>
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
                            <a href="<?= base_url('laporan/peminjaman');?>" class="card-link">Laporan peminjaman</a>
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
                <div class="insight-card card-yellow">
                    <div class="insight-label">PINJAMAN BULAN INI</div>
                    <div class="insight-value"><?= $pinjam_bulan_ini;?></div>
                    <p class="insight-note">Periode: <?= date('M Y');?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="insight-card card-purple-light">
                    <div class="insight-label">BUKU BARU BULAN INI</div>
                    <div class="insight-value"><?= $buku_baru;?></div>
                    <p class="insight-note">Ditambahkan bulan ini</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="insight-card card-purple-dark">
                    <div class="insight-label">TOTAL PETUGAS AKTIF</div>
                    <div class="insight-value"><?= $total_petugas;?></div>
                    <p class="insight-note">Staf Perpustakaan</p>
                </div>
            </div>
        </div>

        <!-- Main Panels Row 3 -->
        <div class="row" style="margin-top: 20px;">
            <!-- Left Column: Leaderboard Siswa -->
            <div class="col-md-8">
                <div class="panel-box">
                    <div class="panel-header">
                        <h3 class="panel-title"><i class="fa fa-trophy"></i> Leaderboard Siswa (Top 5 Peminjam Terbanyak)</h3>
                        <a href="<?= base_url('leaderboard');?>" class="btn btn-sm btn-panel-action"><i class="fa fa-list"></i> Lihat semua</a>
                    </div>
                    <div class="panel-body no-padding">
                        <div class="table-responsive">
                            <table class="table custom-table">
                                <thead>
                                    <tr>
                                        <th style="width: 80px;">RANK</th>
                                        <th>ID ANGGOTA</th>
                                        <th>NAMA SISWA</th>
                                        <th class="text-center">TOTAL PINJAM</th>
                                        <th class="text-center">TOTAL POIN</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($leaderboard_top)): ?>
                                        <?php 
                                        $rank = 1;
                                        foreach($leaderboard_top as $row): 
                                            $medal = '';
                                            $badgeBg = '#f1f5f9';
                                            $badgeColor = '#475569';
                                            if($rank == 1) {
                                                $medal = ' 🥇';
                                                $badgeBg = '#fffbeb';
                                                $badgeColor = '#d97706';
                                            } elseif($rank == 2) {
                                                $medal = ' 🥈';
                                                $badgeBg = '#f8fafc';
                                                $badgeColor = '#475569';
                                            } elseif($rank == 3) {
                                                $medal = ' 🥉';
                                                $badgeBg = '#fdf4ff';
                                                $badgeColor = '#a21caf';
                                            }
                                        ?>
                                        <tr>
                                            <td class="font-bold">#<?= $rank . $medal;?></td>
                                            <td class="font-bold"><?= $row['anggota_id'];?></td>
                                            <td><?= htmlspecialchars($row['nama']);?></td>
                                            <td class="text-center">
                                                <span class="status-badge" style="background: <?= $badgeBg;?>; color: <?= $badgeColor;?>;">
                                                    <?= $row['total_pinjam'];?> Buku
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <span class="status-badge" style="background: #ecfdf5; color: #10b981; font-weight: bold;">
                                                    <?= $row['total_pinjam'] * 10;?> Poin
                                                </span>
                                            </td>
                                        </tr>
                                        <?php 
                                        $rank++;
                                        endforeach;?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center" style="padding: 40px; color: #999;">
                                                <i class="fa fa-info-circle fa-2x" style="display: block; margin-bottom: 10px;"></i>
                                                Belum ada data leaderboard siswa.
                                            </td>
                                        </tr>
                                    <?php endif;?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Quick Laporan Actions -->
            <div class="col-md-4">
                <div class="panel-box">
                    <div class="panel-header">
                        <h3 class="panel-title"><i class="fa fa-file-text-o"></i> Akses Laporan Cepat</h3>
                    </div>
                    <div class="panel-body">
                        <div class="action-buttons">
                            <a href="<?= base_url('laporan/peminjaman');?>" class="btn btn-action btn-green">
                                <i class="fa fa-exchange"></i> Laporan Peminjaman
                            </a>
                            <a href="<?= base_url('laporan/buku');?>" class="btn btn-action btn-cyan">
                                <i class="fa fa-book"></i> Laporan Buku
                            </a>
                            <a href="<?= base_url('laporan/anggota');?>" class="btn btn-action btn-orange">
                                <i class="fa fa-users"></i> Laporan Anggota
                            </a>
                            <a href="<?= base_url('leaderboard');?>" class="btn btn-action" style="background: #764ba2;">
                                <i class="fa fa-trophy"></i> Leaderboard Siswa
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
