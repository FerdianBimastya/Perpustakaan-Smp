<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<div class="rules-modern-container">
    <!-- Premium Hero -->
    <div class="rules-hero">
        <div class="hero-content">
            <div class="hero-tag">Library Guidelines</div>
            <h1>Tata Tertib <span>Perpustakaan</span></h1>
            <p>Aturan sederhana untuk kenyamanan luar biasa</p>
        </div>
        <div class="hero-bg-accent"></div>
    </div>

    <div class="container-narrow">
        <!-- Main Grid -->
        <div class="rules-visual-grid">
            
            <!-- Card 1: Waktu -->
            <div class="visual-card animate-pop" style="--card-color: #3b82f6;">
                <div class="card-icon"><i class="fa fa-clock-o"></i></div>
                <h3>Waktu Layanan</h3>
                <p>Senin - Jumat: 07.00 - 14.30<br>Sabtu: 07.00 - 12.00</p>
            </div>

            <!-- Card 2: Kartu -->
            <div class="visual-card animate-pop" style="--card-color: #8b5cf6; animation-delay: 0.1s;">
                <div class="card-icon"><i class="fa fa-id-card"></i></div>
                <h3>Kartu Anggota</h3>
                <p>Wajib dibawa saat berkunjung & meminjam buku</p>
            </div>

            <!-- Card 3: Tenang -->
            <div class="visual-card animate-pop" style="--card-color: #ec4899; animation-delay: 0.2s;">
                <div class="card-icon"><i class="fa fa-volume-off"></i></div>
                <h3>Jaga Ketenangan</h3>
                <p>Harap tenang & sopan di area perpustakaan</p>
            </div>

            <!-- Card 4: Makan -->
            <div class="visual-card animate-pop" style="--card-color: #f97316; animation-delay: 0.3s;">
                <div class="card-icon"><i class="fa fa-cutlery"></i></div>
                <h3>No Food & Drink</h3>
                <p>Dilarang membawa makanan & minuman</p>
            </div>

            <!-- Card 5: Loker -->
            <div class="visual-card animate-pop" style="--card-color: #10b981; animation-delay: 0.4s;">
                <div class="card-icon"><i class="fa fa-archive"></i></div>
                <h3>Titipkan Barang</h3>
                <p>Tas & jaket harap diletakkan di loker</p>
            </div>

            <!-- Card 6: Pinjam -->
            <div class="visual-card animate-pop" style="--card-color: #06b6d4; animation-delay: 0.5s;">
                <div class="card-icon"><i class="fa fa-book"></i></div>
                <h3>Batas Pinjam</h3>
                <p>Maksimal 2 buku selama 1 minggu</p>
            </div>

        </div>

        <!-- Call to Action / Info -->
        <div class="rules-footer-action animate-pop" style="animation-delay: 0.6s;">
            <div class="footer-inner">
                <div class="footer-text">
                    <h4>Punya pertanyaan lebih lanjut?</h4>
                    <p>Hubungi petugas kami untuk bantuan layanan perpustakaan.</p>
                </div>
                <a href="<?= base_url('digital') ?>" class="btn-visual">Lihat Koleksi Buku</a>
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
    .hero-content { position: relative; z-index: 5; }
    .hero-tag {
        display: inline-block; background: rgba(59, 130, 246, 0.2);
        color: #60a5fa; padding: 0.5rem 1.5rem; border-radius: 50px;
        font-weight: 700; font-size: 0.9rem; margin-bottom: 1rem;
        letter-spacing: 1px; text-transform: uppercase;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }
    .rules-hero h1 { font-size: 4rem; font-weight: 800; line-height: 1.1; margin-bottom: 1rem; }
    .rules-hero h1 span { color: #3b82f6; }
    .rules-hero p { font-size: 1.3rem; color: #94a3b8; font-weight: 400; }
    .hero-bg-accent {
        position: absolute; width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(59,130,246,0.15) 0%, rgba(0,0,0,0) 70%);
        top: -200px; left: 50%; transform: translateX(-50%); z-index: 1;
    }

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
    .footer-inner { display: flex; align-items: center; justify-content: space-between; gap: 2rem; }
    .footer-text h4 { font-size: 1.6rem; font-weight: 800; margin-bottom: 0.5rem; }
    .footer-text p { color: #94a3b8; font-size: 1.1rem; }
    .btn-visual {
        background: #3b82f6; color: #fff; padding: 1.2rem 2.5rem;
        border-radius: 20px; font-weight: 700; text-decoration: none;
        white-space: nowrap; transition: all 0.3s;
    }
    .btn-visual:hover { background: #2563eb; transform: translateX(5px); }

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
