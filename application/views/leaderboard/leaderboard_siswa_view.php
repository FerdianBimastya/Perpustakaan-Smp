<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<div class="leaderboard-container">
    <!-- Hero Header -->
    <div class="leaderboard-hero">
        <div class="hero-inner">
            <div class="hero-badge"><i class="fa fa-trophy"></i> Hall of Fame</div>
            <h1>Leaderboard Peminjam</h1>
            <p>Apresiasi bagi para pembaca teraktif di Perpustakaan SMPN 3 Raja Desa</p>
        </div>
        <div class="hero-blob"></div>
    </div>

    <!-- User Status Card -->
    <?php 
    $current_user_id = $this->session->userdata('anggota_id');
    $user_position = 0;
    $user_total = 0;
    foreach($leaderboard as $index => $row) {
        if($row['anggota_id'] == $current_user_id) {
            $user_position = $index + 1;
            $user_total = $row['total_pinjam'];
            break;
        }
    }
    ?>

    <?php if($user_position > 0): ?>
    <div class="user-status-card animate-up">
        <div class="status-icon">
            <i class="fa fa-star"></i>
        </div>
        <div class="status-info">
            <h3>Posisi Anda: #<?= $user_position ?></h3>
            <p>Anda telah meminjam <strong><?= $user_total ?> buku</strong> dan mengumpulkan <strong><?= $user_total * 10 ?> poin</strong>.</p>
        </div>
        <?php if($user_position <= 3): ?>
        <div class="status-rank top-rank">Top 3 Member! 🏆</div>
        <?php else: ?>
        <div class="status-rank">Terus Membaca! 📚</div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Leaderboard List -->
    <div class="leaderboard-main">
        <div class="section-header">
            <h2><i class="fa fa-list-ol"></i> Top 10 Pembaca Teraktif</h2>
            <div class="system-info"><i class="fa fa-info-circle"></i> 1 Buku = 10 Poin</div>
        </div>

        <div class="leaderboard-grid">
            <?php 
            $no = 1;
            foreach($leaderboard as $row): 
                $is_me = ($row['anggota_id'] == $current_user_id);
                $rank_class = '';
                $rank_icon = '';
                if($no == 1) { $rank_class = 'rank-1'; $rank_icon = '🥇'; }
                elseif($no == 2) { $rank_class = 'rank-2'; $rank_icon = '🥈'; }
                elseif($no == 3) { $rank_class = 'rank-3'; $rank_icon = '🥉'; }
            ?>
            <div class="leader-card <?= $rank_class ?> <?= $is_me ? 'is-me' : '' ?> animate-up" style="animation-delay: <?= $no * 0.1 ?>s">
                <div class="card-rank">
                    <span class="rank-num"><?= $no ?></span>
                    <span class="rank-emoji"><?= $rank_icon ?></span>
                </div>
                <div class="card-user">
                    <div class="user-avatar">
                        <i class="fa fa-user"></i>
                    </div>
                    <div class="user-details">
                        <h4><?= $row['nama'] ?> <?= $is_me ? '<span class="me-badge">ANDA</span>' : '' ?></h4>
                        <p><?= $row['jenkel'] ?> • <?= $row['telepon'] ?></p>
                    </div>
                </div>
                <div class="card-stats">
                    <div class="stat-item">
                        <span class="val"><?= $row['total_pinjam'] ?></span>
                        <span class="lbl">Buku</span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <span class="val"><?= $row['total_poin'] ?></span>
                        <span class="lbl">Poin</span>
                    </div>
                </div>
                <div class="card-progress">
                    <?php 
                    $max_pinjam = !empty($leaderboard) ? $leaderboard[0]['total_pinjam'] : 1;
                    $percent = ($row['total_pinjam'] / $max_pinjam) * 100;
                    ?>
                    <div class="progress-bar" style="width: <?= $percent ?>%"></div>
                </div>
            </div>
            <?php $no++; endforeach; ?>
        </div>

        <?php if(empty($leaderboard)): ?>
        <div class="empty-leaderboard">
            <i class="fa fa-trophy fa-4x"></i>
            <h3>Belum Ada Data</h3>
            <p>Ayo mulai meminjam buku dan jadilah yang pertama di leaderboard!</p>
            <a href="<?= base_url('digital') ?>" class="btn-primary">Cari Buku Sekarang</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .leaderboard-container {
        padding: 0 1rem 3rem;
        font-family: 'Poppins', sans-serif;
        background: #f8fafc;
        min-height: 100vh;
    }

    /* Hero */
    .leaderboard-hero {
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        margin: 0 -1.5rem 2.5rem;
        padding: 4rem 2rem;
        position: relative;
        overflow: hidden;
        color: #fff;
        text-align: center;
        border-radius: 0 0 40px 40px;
        box-shadow: 0 10px 30px rgba(37,99,235,0.2);
    }
    .hero-inner { position: relative; z-index: 2; }
    .hero-badge {
        display: inline-flex; align-items: center; gap: 8px;
        background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.2);
        padding: 0.4rem 1.2rem; border-radius: 50px; font-size: 0.85rem; font-weight: 700;
        margin-bottom: 1.2rem; backdrop-filter: blur(8px);
    }
    .leaderboard-hero h1 { font-family: 'Nunito', sans-serif; font-size: 2.8rem; font-weight: 900; margin-bottom: 0.5rem; }
    .leaderboard-hero p { font-size: 1.1rem; color: rgba(255,255,255,0.8); max-width: 600px; margin: 0 auto; }
    .hero-blob {
        position: absolute; width: 400px; height: 400px; background: rgba(255,255,255,0.05);
        border-radius: 50%; top: -100px; right: -100px; z-index: 1;
    }

    /* User Status */
    .user-status-card {
        max-width: 1100px; margin: -2.5rem auto 3rem;
        background: #fff; border-radius: 20px; padding: 1.5rem 2rem;
        display: flex; align-items: center; gap: 1.5rem;
        box-shadow: 0 15px 35px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0; position: relative; z-index: 10;
    }
    .status-icon {
        width: 60px; height: 60px; background: #fff7ed; color: #f59e0b;
        border-radius: 16px; display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem; border: 2px solid #fef3c7;
    }
    .status-info h3 { margin: 0 0 4px; font-size: 1.25rem; font-weight: 800; color: #1e293b; }
    .status-info p { margin: 0; color: #64748b; font-size: 0.95rem; }
    .status-rank {
        margin-left: auto; background: #eff6ff; color: #2563eb;
        padding: 0.5rem 1.2rem; border-radius: 12px; font-weight: 700; font-size: 0.85rem;
    }
    .top-rank { background: #f0fdf4; color: #16a34a; }

    /* Main Section */
    .leaderboard-main { max-width: 1100px; margin: 0 auto; }
    .section-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 2rem; padding: 0 0.5rem;
    }
    .section-header h2 { font-size: 1.4rem; font-weight: 800; color: #1e293b; display: flex; align-items: center; gap: 12px; }
    .system-info { font-size: 0.85rem; color: #64748b; background: #f1f5f9; padding: 0.4rem 1rem; border-radius: 10px; font-weight: 600; }

    /* Cards */
    .leaderboard-grid { display: flex; flex-direction: column; gap: 1rem; }
    .leader-card {
        background: #fff; border-radius: 18px; padding: 1.2rem 1.5rem;
        display: flex; align-items: center; gap: 1.5rem;
        border: 1px solid #e2e8f0; transition: all 0.3s ease;
        position: relative; overflow: hidden;
    }
    .leader-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.05); border-color: #cbd5e1; }
    .leader-card.is-me { border: 2px solid #2563eb; background: #f8faff; }
    
    .card-rank { width: 60px; display: flex; align-items: center; gap: 8px; }
    .rank-num { font-size: 1.4rem; font-weight: 900; color: #94a3b8; width: 30px; }
    .rank-emoji { font-size: 1.6rem; }
    
    .card-user { display: flex; align-items: center; gap: 1.2rem; flex: 1; }
    .user-avatar {
        width: 50px; height: 50px; background: #f1f5f9; border-radius: 50%;
        display: flex; align-items: center; justify-content: center; color: #94a3b8; font-size: 1.2rem;
    }
    .user-details h4 { margin: 0 0 2px; font-weight: 700; color: #1e293b; font-size: 1.1rem; display: flex; align-items: center; gap: 10px; }
    .me-badge { background: #2563eb; color: #fff; font-size: 0.65rem; padding: 2px 8px; border-radius: 6px; font-weight: 800; }
    .user-details p { margin: 0; color: #64748b; font-size: 0.85rem; }

    .card-stats { display: flex; align-items: center; gap: 1.5rem; margin: 0 2rem; }
    .stat-item { text-align: center; }
    .stat-item .val { display: block; font-size: 1.25rem; font-weight: 800; color: #1e293b; line-height: 1; }
    .stat-item .lbl { font-size: 0.75rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; }
    .stat-divider { width: 1px; height: 30px; background: #e2e8f0; }

    .card-progress { position: absolute; bottom: 0; left: 0; right: 0; height: 4px; background: #f1f5f9; }
    .progress-bar { height: 100%; background: #2563eb; border-radius: 0 2px 2px 0; }

    /* Rank Styles */
    .rank-1 .rank-num { color: #f59e0b; }
    .rank-1 .progress-bar { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
    .rank-2 .rank-num { color: #94a3b8; }
    .rank-2 .progress-bar { background: linear-gradient(90deg, #94a3b8, #cbd5e1); }
    .rank-3 .rank-num { color: #b45309; }
    .rank-3 .progress-bar { background: linear-gradient(90deg, #b45309, #d97706); }

    /* Empty State */
    .empty-leaderboard {
        text-align: center; padding: 4rem 2rem; background: #fff; border-radius: 20px;
        border: 2px dashed #e2e8f0; margin-top: 2rem;
    }
    .empty-leaderboard i { color: #cbd5e1; margin-bottom: 1.5rem; }
    .empty-leaderboard h3 { margin-bottom: 0.5rem; font-weight: 800; }
    .empty-leaderboard p { color: #64748b; margin-bottom: 2rem; }
    .btn-primary {
        display: inline-block; background: #2563eb; color: #fff; padding: 0.8rem 2rem;
        border-radius: 12px; font-weight: 700; text-decoration: none; transition: all 0.2s;
    }
    .btn-primary:hover { background: #1d4ed8; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(37,99,235,0.2); }

    /* Animation */
    .animate-up { animation: slideInUp 0.6s ease both; }
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .leaderboard-hero { padding: 3rem 1.5rem; }
        .leaderboard-hero h1 { font-size: 2rem; }
        .user-status-card { flex-direction: column; text-align: center; gap: 1rem; margin: -2rem 1rem 2rem; padding: 1.5rem; }
        .status-rank { margin: 0; }
        .leader-card { flex-wrap: wrap; gap: 1rem; padding: 1.2rem; }
        .card-stats { margin: 0; width: 100%; justify-content: space-around; background: #f8fafc; padding: 0.8rem; border-radius: 12px; }
        .card-rank { width: 100%; order: -1; margin-bottom: 0.5rem; }
    }
</style> 