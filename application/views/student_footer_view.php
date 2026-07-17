  </div> <!-- End student-content-wrapper -->

  <style>
    /* ===== FOOTER ===== */
    .modern-footer { background: #1e293b; color: rgba(255,255,255,0.7); padding: 3rem 0 1.5rem; margin-top: 50px; font-family: 'Poppins', sans-serif;}
    .modern-footer .container-fluid { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
    .footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 2rem; margin-bottom: 2rem; }
    .footer-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 1rem; }
    .footer-brand-logo { width: 40px; height: 40px; background: #2563eb; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
    .footer-brand-logo i { color: #fff; font-size: 1.1rem; }
    .footer-brand-name { font-family: 'Nunito', sans-serif; font-weight: 800; color: #fff; font-size: 1.05rem; line-height: 1.3; }
    .footer-desc { font-size: 0.93rem; line-height: 1.7; margin-bottom: 1rem; color: rgba(255,255,255,0.7);}
    .footer-social { display: flex; gap: 0.6rem; }
    .social-btn { width: 34px; height: 34px; border-radius: 8px; background: rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: center; color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.9rem; transition: all 0.2s; }
    .social-btn:hover { background: #2563eb; color: #fff; }
    .footer-col h6 { color: #fff; font-weight: 700; font-size: 0.97rem; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 1px; }
    .footer-links { list-style: none; padding: 0; margin: 0; }
    .footer-links li { margin-bottom: 0.5rem; }
    .footer-links a { color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.93rem; transition: color 0.2s; }
    .footer-links a:hover { color: #fff; }
    .footer-contact li { font-size: 0.93rem; display: flex; gap: 8px; margin-bottom: 0.7rem; align-items: flex-start; color: rgba(255,255,255,0.7); }
    .footer-contact i { color: #2563eb; margin-top: 2px; width: 14px; }
    .footer-bottom { border-top: 1px solid rgba(255,255,255,0.08); padding-top: 1.2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem; }
    .footer-bottom p { font-size: 0.88rem; margin: 0; }
    .footer-bottom-links { display: flex; gap: 1rem; }
    .footer-bottom-links a { color: rgba(255,255,255,0.5); font-size: 0.88rem; text-decoration: none; }
    .footer-bottom-links a:hover { color: #fff; }
    @media(max-width:992px) { .footer-grid { grid-template-columns: 1fr 1fr; } }
    @media(max-width:768px) { .footer-grid { grid-template-columns: 1fr; } }
  </style>

  <!-- Footer -->
  <footer class="modern-footer">
    <div class="container-fluid">
      <div class="footer-grid">
        <div class="footer-col">
          <div class="footer-brand">
            <div class="footer-brand-logo"><i class="fa fa-book"></i></div>
            <div class="footer-brand-name">PERPUSTAKAAN<br><span style="font-weight:400;font-size:0.75rem;color:rgba(255,255,255,0.5)">SMPN 3 Raja Desa</span></div>
          </div>
          <p class="footer-desc">Perpustakaan digital terbaik untuk mendukung proses belajar mengajar dengan koleksi lengkap dan teknologi modern.</p>
          <div class="footer-social">
            <a href="#" class="social-btn"><i class="fa fa-facebook"></i></a>
            <a href="#" class="social-btn"><i class="fa fa-instagram"></i></a>
            <a href="#" class="social-btn"><i class="fa fa-youtube-play"></i></a>
          </div>
        </div>
        <div class="footer-col">
          <h6>Tautan Layanan</h6>
          <ul class="footer-links">
            <li><a href="<?php echo base_url('data'); ?>">Pencarian Buku</a></li>
            <li><a href="<?php echo base_url('transaksi/pinjam'); ?>">Peminjaman</a></li>
            <li><a href="<?php echo base_url('transaksi/riwayat'); ?>">Riwayat Peminjaman</a></li>
            <li><a href="<?php echo base_url('digital'); ?>">E-Library</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h6>Informasi</h6>
          <ul class="footer-links">
            <li><a href="<?php echo base_url('informasi/tata_tertib'); ?>">Tata Tertib</a></li>
            <li><a href="<?php echo base_url('informasi/sanksi'); ?>">Sanksi</a></li>
            <li><a href="<?php echo base_url('dashboard'); ?>">Beranda</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h6>Hubungi Kami</h6>
          <ul class="footer-links footer-contact">
            <li><i class="fa fa-map-marker"></i><span>Dusun Cileueur, Desa Tanjungsukur, Kec. Rajadesa, Ciamis, Jawa Barat</span></li>
            <li><i class="fa fa-phone"></i><span>Telp: 0271 632947</span></li>
            <li><i class="fa fa-envelope"></i><span>smp3rajadesa@gmail.com</span></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Perpustakaan SMPN 3 Raja Desa. Semua hak dilindungi.</p>
        <div class="footer-bottom-links">
          <a href="#">Kebijakan Privasi</a>
          <a href="#">Syarat & Ketentuan</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="<?php echo base_url();?>assets_style/assets/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  
  <!-- DataTables -->
  <script src="<?php echo base_url();?>assets_style/assets/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
  <script src="<?php echo base_url();?>assets_style/assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>

  <!-- Custom Student JS -->
  <script>
    $(document).ready(function() {
      // Initialize DataTables if table exists
      if ($('.data-table').length) {
        $('.data-table').DataTable({
          "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
          }
        });
      }
      
      // Active dropdown on hover
      $('.dropdown').hover(function() {
        $(this).addClass('open');
      }, function() {
        $(this).removeClass('open');
      });
    });
  </script>
</body>
</html>

