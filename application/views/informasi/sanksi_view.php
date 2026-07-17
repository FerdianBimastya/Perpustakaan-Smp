<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<div class="rules-modern-container">
    <!-- Premium Hero -->
    <div class="rules-hero sanksi-hero">
        <div class="hero-content">
            <div class="hero-tag tag-red">Security & Compliance</div>
            <h1>Sanksi & <span>Ketentuan</span></h1>
            <p>Konsekuensi demi menjaga kualitas layanan bersama</p>
        </div>
        <div class="hero-bg-accent bg-red"></div>
    </div>

    <div class="container-narrow">
        <!-- Main Grid -->
        <div class="rules-visual-grid">
            
            <!-- Card 1: Denda -->
            <div class="visual-card animate-pop" style="--card-color: #ef4444;">
                <div class="card-icon"><i class="fa fa-money"></i></div>
                <h3>Denda Terlambat</h3>
                <p>Rp 1.000,- per hari per buku. Harap tepat waktu!</p>
            </div>

            <!-- Card 2: Hilang -->
            <div class="visual-card animate-pop" style="--card-color: #dc2626; animation-delay: 0.1s;">
                <div class="card-icon"><i class="fa fa-search-minus"></i></div>
                <h3>Buku Hilang</h3>
                <p>Wajib ganti dengan buku yang sama / harga terbaru</p>
            </div>

            <!-- Card 3: Rusak -->
            <div class="visual-card animate-pop" style="--card-color: #b91c1c; animation-delay: 0.2s;">
                <div class="card-icon"><i class="fa fa-scissors"></i></div>
                <h3>Buku Rusak</h3>
                <p>Denda biaya perbaikan atau penggantian jika rusak parah</p>
            </div>

            <!-- Card 4: Kartu -->
            <div class="visual-card animate-pop" style="--card-color: #991b1b; animation-delay: 0.3s;">
                <div class="card-icon"><i class="fa fa-times-circle"></i></div>
                <h3>Kartu Hilang</h3>
                <p>Biaya administrasi untuk pembuatan kartu baru</p>
            </div>

            <!-- Card 5: Prosedur -->
            <div class="visual-card animate-pop" style="--card-color: #7f1d1d; animation-delay: 0.4s;">
                <div class="card-icon"><i class="fa fa-gavel"></i></div>
                <h3>Pelanggaran Berat</h3>
                <p>Pencabutan hak peminjaman jika melanggar berulang</p>
            </div>

            <!-- Card 6: Aman -->
            <div class="visual-card animate-pop" style="--card-color: #1e293b; animation-delay: 0.5s;">
                <div class="card-icon"><i class="fa fa-shield"></i></div>
                <h3>Keamanan</h3>
                <p>Seluruh denda digunakan untuk perawatan koleksi</p>
            </div>

        </div>

        <!-- Call to Action / Info -->
        <div class="rules-footer-action action-red animate-pop" style="animation-delay: 0.6s;">
            <div class="footer-inner">
                <div class="footer-text">
                    <h4>Butuh bantuan soal denda?</h4>
                    <p>Silakan konfirmasi ke petugas layanan di meja sirkulasi.</p>
                </div>
                <a href="<?= base_url('digital') ?>" class="btn-visual btn-red">Kembali ke Koleksi</a>
            </div>
        </div>
    </div>
</div>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');

    .rules-modern-container {
        background: #ffffff;
        min-height: 100vh;
        font-family: 'Outfit', sans-serif;
        padding-bottom: 5rem;
    }

    /* Hero */
    .rules-hero {
        background: #0f172a;
        padding: 6rem 2rem 10rem;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .sanksi-hero { background: #1a0606; }
    .hero-content { position: relative; z-index: 5; }
    .hero-tag {
        display: inline-block; background: rgba(59, 130, 246, 0.2);
        color: #60a5fa; padding: 0.5rem 1.5rem; border-radius: 50px;
        font-weight: 700; font-size: 0.9rem; margin-bottom: 1rem;
        letter-spacing: 1px; text-transform: uppercase;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    .tag-red { color: #f87171; background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.2); }
    
    .rules-hero h1 { font-size: 4rem; font-weight: 800; line-height: 1.1; margin-bottom: 1rem; }
    .rules-hero h1 span { color: #ef4444; }
    .rules-hero p { font-size: 1.3rem; color: #94a3b8; font-weight: 400; }
    
    .hero-bg-accent {
        position: absolute; width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(59,130,246,0.15) 0%, rgba(0,0,0,0) 70%);
        top: -200px; left: 50%; transform: translateX(-50%); z-index: 1;
    }
    .bg-red { background: radial-gradient(circle, rgba(239,68,68,0.15) 0%, rgba(0,0,0,0) 70%); }

    /* Container */
    .container-narrow { max-width: 1000px; margin: 0 auto; padding: 0 1.5rem; }

    /* Visual Grid */
    .rules-visual-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-top: -5rem;
        position: relative;
        z-index: 20;
    }

    .visual-card {
        background: #ffffff;
        border-radius: 30px;
        padding: 3rem 2rem;
        text-align: center;
        box-shadow: 0 20px 50px rgba(0,0,0,0.05);
        border: 1px solid #f1f5f9;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: default;
    }
    .visual-card:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: 0 30px 60px rgba(0,0,0,0.1);
        border-color: var(--card-color);
    }

    .card-icon {
        width: 80px; height: 80px;
        background: #f8fafc; color: var(--card-color);
        margin: 0 auto 2rem; border-radius: 24px;
        display: flex; align-items: center; justify-content: center;
        font-size: 2.2rem; transition: all 0.3s;
    }
    .visual-card:hover .card-icon {
        background: var(--card-color); color: #fff;
        transform: rotate(-10deg);
    }

    .visual-card h3 { font-size: 1.5rem; font-weight: 800; color: #1e293b; margin-bottom: 1rem; }
    .visual-card p { font-size: 1rem; color: #64748b; line-height: 1.6; }

    /* Footer Action */
    .rules-footer-action {
        margin-top: 4rem;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        padding: 3rem; border-radius: 40px;
        color: #fff;
    }
    .action-red { background: linear-gradient(135deg, #450a0a 0%, #1a0606 100%); }
    
    .footer-inner { display: flex; align-items: center; justify-content: space-between; gap: 2rem; }
    .footer-text h4 { font-size: 1.6rem; font-weight: 800; margin-bottom: 0.5rem; }
    .footer-text p { color: #94a3b8; font-size: 1.1rem; }
    .btn-visual {
        background: #3b82f6; color: #fff; padding: 1.2rem 2.5rem;
        border-radius: 20px; font-weight: 700; text-decoration: none;
        white-space: nowrap; transition: all 0.3s;
    }
    .btn-red { background: #ef4444; }
    .btn-visual:hover { background: #2563eb; transform: translateX(5px); }
    .btn-red:hover { background: #dc2626; }

    /* Animations */
    .animate-pop { animation: popIn 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) both; }
    @keyframes popIn {
        from { opacity: 0; transform: scale(0.8) translateY(30px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }

    @media (max-width: 768px) {
        .rules-hero h1 { font-size: 2.5rem; }
        .footer-inner { flex-direction: column; text-align: center; }
        .btn-visual { width: 100%; text-align: center; }
    }
</style>
