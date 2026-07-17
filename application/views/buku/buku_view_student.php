<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<!-- Main Content -->
<div class="container-fluid" style="padding: 0 30px;">
  <?php if(!empty($this->session->flashdata())){ echo $this->session->flashdata('pesan');}?>
  
  <!-- Search Section with Background Carousel -->
  <div class="search-section-with-bg">
    <!-- Background Carousel -->
    <div class="search-bg-carousel" id="searchBgCarousel">
      <div class="bg-slide active" style="background-image: url('<?= base_url('assets_style/image/buku-1.jpg');?>'); background-color: #1e3c72;"></div>
      <div class="bg-slide" style="background-image: url('<?= base_url('assets_style/image/Buku-1.jpg');?>'); background-color: #2a5298;"></div>
      <div class="bg-slide" style="background-image: url('<?= base_url('assets_style/image/Buku3.jpg');?>'); background-color: #667eea;"></div>
      <div class="bg-slide" style="background-image: url('<?= base_url('assets_style/image/pencarianbuku1.jpg');?>'); background-color: #764ba2;"></div>
    </div>
    
    <!-- Overlay -->
    <div class="search-bg-overlay"></div>
    
    <!-- Search Content -->
    <div class="search-content-wrapper">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="search-box-wrapper-main">
              <div class="input-group input-group-lg">
                <input type="text" id="search-buku" class="form-control search-input-main" placeholder="Masukkan kata kunci untuk mencari koleksi...">
                <span class="input-group-btn">
                  <button class="btn btn-primary search-btn-main" type="button">
                    <i class="fa fa-search"></i>
                  </button>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Subject Categories Section -->
  <div class="content-section categories-section">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <h2 class="categories-title">Pilih subjek yang menarik bagi Anda</h2>
          <div class="categories-grid">
            <?php 
            // Mapping kategori ke icon dan label yang lebih deskriptif
            $kategori_icons = array(
              'Kesusastraan' => array('icon' => 'fa-book', 'label' => 'Kesusastraan'),
              'Ilmu-ilmu Sosial' => array('icon' => 'fa-users', 'label' => 'Ilmu-ilmu Sosial'),
              'Ilmu-ilmu Terapan' => array('icon' => 'fa-cogs', 'label' => 'Ilmu-ilmu Terapan'),
              'Kesenian, Hiburan, dan Olahraga' => array('icon' => 'fa-paint-brush', 'label' => 'Kesenian, Hiburan, dan Olahraga'),
              'Pemrograman' => array('icon' => 'fa-code', 'label' => 'Pemrograman'),
              'Manajemen' => array('icon' => 'fa-briefcase', 'label' => 'Manajemen'),
            );
            
            $kategori_displayed = 0;
            if(isset($kategori_list) && !empty($kategori_list)): 
              foreach($kategori_list as $kat): 
                $kategori_displayed++;
                if($kategori_displayed > 6) break; // Maksimal 6 kategori
                
                $icon = isset($kategori_icons[$kat['nama_kategori']]) ? $kategori_icons[$kat['nama_kategori']]['icon'] : 'fa-book';
                $label = isset($kategori_icons[$kat['nama_kategori']]) ? $kategori_icons[$kat['nama_kategori']]['label'] : $kat['nama_kategori'];
            ?>
            <div class="category-card" data-kategori="<?= htmlspecialchars($kat['nama_kategori']); ?>">
              <div class="category-icon">
                <i class="fa <?= $icon; ?>"></i>
              </div>
              <div class="category-label"><?= htmlspecialchars($label); ?></div>
            </div>
            <?php 
              endforeach;
            endif;
            
            // Tambahkan "lihat lainnya" jika ada lebih dari 4 kategori
            if($kategori_displayed >= 4):
            ?>
            <div class="category-card category-more">
              <div class="category-icon">
                <i class="fa fa-th"></i>
              </div>
              <div class="category-label">lihat lainnya..</div>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Popular Collections Section -->
  <div class="content-section popular-section">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <h2 class="popular-title">Yang populer di antara koleksi kami</h2>
          <p class="popular-subtitle">
            Koleksi-koleksi kami yang dibaca oleh banyak pengunjung perpustakaan. Cari. Pinjam. Kami harap Anda menyukainya
          </p>
          <div class="popular-books-scroll">
            <?php if(isset($buku_populer) && !empty($buku_populer)): ?>
              <div class="popular-books-container">
                <?php foreach($buku_populer as $bp): 
                  // Hitung stok tersedia
                  $id = $bp['buku_id'];
                  $dd = $this->db->query("SELECT * FROM tbl_pinjam WHERE buku_id= '$id' AND status IN ('Dipinjam', 'Menunggu Persetujuan')");
                  $sedang_dipinjam = $dd->num_rows();
                  $total_stok = isset($bp['jml']) ? (int)$bp['jml'] : 0;
                  $tersedia = max(0, $total_stok - $sedang_dipinjam);
                  $status_tersedia = $tersedia > 0;
                ?>
                <a href="<?= base_url('data/bukudetail/'.$bp['id_buku']);?>" class="popular-book-item">
                  <div class="popular-book-cover">
                    <?php if(!empty($bp['sampul']) && $bp['sampul'] !== "0"): ?>
                      <img src="<?= base_url('assets_style/image/buku/'.$bp['sampul']);?>" 
                           alt="<?= htmlspecialchars($bp['title']);?>" 
                           class="popular-cover-img">
                    <?php else: ?>
                      <div class="popular-cover-placeholder">
                        <i class="fa fa-book"></i>
                      </div>
                    <?php endif;?>
                  </div>
                  <div class="popular-book-title"><?= htmlspecialchars($bp['title']);?></div>
                  <?php if(!empty($bp['pengarang'])): ?>
                  <div class="popular-book-author"><?= htmlspecialchars($bp['pengarang']);?></div>
                  <?php endif; ?>
                </a>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div class="text-center text-muted" style="padding:40px;">
                <i class="fa fa-book fa-4x"></i>
                <p style="margin-top:15px;font-size:16px;">Belum ada data buku populer.</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Books Grid Section -->
  <div class="content-section">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <h2 class="section-title-modern">
            <i class="fa fa-book"></i> Koleksi Buku Perpustakaan
            <span class="book-count-badge">
              <?= $buku->num_rows();?> Buku
            </span>
          </h2>
          
          <div class="book-grid-container">
            <?php if($buku->num_rows() > 0): ?>
              <div class="row book-grid">
                <?php 
                $no = 1;
                foreach($buku->result_array() as $isi): 
                  // Hitung stok tersedia
                  $id = $isi['buku_id'];
                  $dd = $this->db->query("SELECT * FROM tbl_pinjam WHERE buku_id= '$id' AND status IN ('Dipinjam', 'Menunggu Persetujuan')");
                  $sedang_dipinjam = $dd->num_rows();
                  $total_stok = isset($isi['jml']) ? (int)$isi['jml'] : 0;
                  $tersedia = max(0, $total_stok - $sedang_dipinjam);
                  $status_tersedia = $tersedia > 0;
                  
                  // Get kategori
                  $kategori = $this->db->query("SELECT k.nama_kategori FROM tbl_buku b LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori WHERE b.id_buku = ?", array($isi['id_buku']))->row();
                  $nama_kategori = !empty($kategori->nama_kategori) ? $kategori->nama_kategori : 'Umum';
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 book-card-wrapper">
                  <div class="book-card-modern">
                    <div class="book-cover-modern">
                      <?php if(!empty($isi['sampul']) && $isi['sampul'] !== "0"): ?>
                        <img src="<?= base_url('assets_style/image/buku/'.$isi['sampul']);?>" 
                             alt="<?= htmlspecialchars($isi['title']);?>" 
                             class="book-cover-img">
                      <?php else: ?>
                        <div class="book-cover-placeholder-modern">
                          <i class="fa fa-book"></i>
                        </div>
                      <?php endif;?>
                      <?php if($sedang_dipinjam > 0): ?>
                        <div class="book-badge-modern">
                          <i class="fa fa-fire"></i> Popular
                        </div>
                      <?php endif;?>
                      <div class="book-overlay">
                        <a href="<?= base_url('data/bukudetail/'.$isi['id_buku']);?>" class="btn-overlay">
                          <i class="fa fa-eye"></i> Lihat Detail
                        </a>
                      </div>
                    </div>
                    <div class="book-content-modern">
                      <div class="book-category-modern">
                        <span class="category-tag"><?= htmlspecialchars($nama_kategori);?></span>
                      </div>
                      <h4 class="book-title-modern" title="<?= htmlspecialchars($isi['title']);?>">
                        <?= htmlspecialchars($isi['title']);?>
                      </h4>
                      <p class="book-author-modern">
                        <i class="fa fa-user"></i> <?= htmlspecialchars($isi['pengarang']);?>
                      </p>
                      <div class="book-footer-modern">
                        <div class="book-status-modern">
                          <?php if($status_tersedia): ?>
                            <span class="status-badge available">
                              <i class="fa fa-check-circle"></i> Tersedia
                            </span>
                            <span class="stock-info"><?= $tersedia;?>/<?= $total_stok;?></span>
                          <?php else: ?>
                            <span class="status-badge unavailable">
                              <i class="fa fa-times-circle"></i> Dipinjam
                            </span>
                          <?php endif;?>
                        </div>
                        <div class="book-actions-modern">
                          <?php if($status_tersedia): ?>
                            <button type="button" class="btn-pinjam-modern btn-pinjam" 
                                    data-buku-id="<?= $isi['buku_id'];?>" 
                                    data-buku-title="<?= htmlspecialchars($isi['title']);?>"
                                    data-id-buku="<?= $isi['id_buku'];?>">
                              <i class="fa fa-bookmark"></i>
                            </button>
                          <?php else: ?>
                            <button type="button" class="btn-pinjam-modern" disabled>
                              <i class="fa fa-ban"></i>
                            </button>
                          <?php endif;?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <?php 
                $no++;
                endforeach;?>
              </div>
            <?php else: ?>
              <div class="text-center text-muted" style="padding:40px;">
                <i class="fa fa-book fa-4x"></i>
                <p style="margin-top:15px;font-size:16px;">Belum ada data buku.</p>
              </div>
            <?php endif;?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Pinjam Buku -->
<div class="modal fade" id="modalPinjam" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title"><i class="fa fa-bookmark"></i> Ajukan Peminjaman Buku</h4>
      </div>
      <form id="formPinjam" method="post" action="<?= base_url('dashboard/ajukanpinjam');?>">
        <div class="modal-body">
          <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" class="form-control" id="modal-buku-title" readonly>
            <input type="hidden" name="buku_id" id="modal-buku-id">
            <input type="hidden" name="id_buku" id="modal-id-buku">
          </div>
          <div class="form-group">
            <label>Tanggal Pinjam <span class="text-red">*</span></label>
            <input type="date" name="tgl_pinjam" class="form-control" required 
                   value="<?= date('Y-m-d');?>" min="<?= date('Y-m-d');?>">
          </div>
          <div class="form-group">
            <label>Lama Pinjam (Hari) <span class="text-red">*</span></label>
            <select name="lama_pinjam" class="form-control" required>
              <option value="3">3 Hari</option>
              <option value="7" selected>7 Hari</option>
              <option value="14">14 Hari</option>
              <option value="30">30 Hari</option>
            </select>
            <small class="text-muted">Tanggal kembali akan dihitung otomatis</small>
          </div>
          <div class="alert alert-info">
            <i class="fa fa-info-circle"></i> <strong>Perhatian:</strong> Peminjaman ini memerlukan persetujuan dari petugas perpustakaan. Anda akan mendapat notifikasi setelah disetujui.
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">
            <i class="fa fa-check"></i> Ajukan Peminjaman
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
/* Search Section with Background */
.search-section-with-bg {
  position: relative;
  width: 100vw;
  height: 400px;
  overflow: hidden;
  margin-left: calc(50% - 50vw);
  margin-right: calc(50% - 50vw);
  left: 0;
  right: 0;
}

/* Background Carousel */
.search-bg-carousel {
  position: absolute;
  top: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 100vw;
  height: 100%;
  z-index: 1;
}

.bg-slide {
  position: absolute;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100%;
  background-size: cover;
  background-position: center center;
  background-repeat: no-repeat;
  opacity: 0;
  transition: opacity 1.5s ease-in-out;
}

.bg-slide.active {
  opacity: 1;
}

/* Overlay */
.search-bg-overlay {
  position: absolute;
  top: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 100vw;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  z-index: 2;
}

/* Search Content */
.search-content-wrapper {
  position: relative;
  z-index: 3;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 30px;
}

.search-box-wrapper-main {
  max-width: 800px;
  width: 100%;
  margin: 0 auto;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  padding: 15px;
  border-radius: 50px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.2);
  border: 2px solid rgba(255, 255, 255, 0.3);
  transition: all 0.3s;
}

.search-box-wrapper-main:focus-within {
  border-color: #667eea;
  box-shadow: 0 8px 40px rgba(102, 126, 234, 0.3);
  background: rgba(255, 255, 255, 1);
}

.search-input-main {
  border: none;
  border-radius: 50px 0 0 50px;
  padding: 15px 25px;
  font-size: 16px;
  height: auto;
  background: transparent;
}

.search-input-main:focus {
  box-shadow: none;
  border: none;
  outline: none;
}

.search-btn-main {
  border-radius: 0 50px 50px 0;
  padding: 15px 30px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border: none;
  height: auto;
}

.search-btn-main:hover {
  background: linear-gradient(135deg, #5568d3 0%, #653a8f 100%);
}

/* Categories Section */
.categories-section {
  padding: 60px 0;
  background: #fff;
}

.categories-title {
  font-size: 28px;
  font-weight: 600;
  color: #333;
  margin-bottom: 30px;
  text-align: left;
}

.categories-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: flex-start;
}

.category-card {
  width: 150px;
  height: 150px;
  background: #fff;
  border: 2px solid #e0e0e0;
  border-radius: 12px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s;
  text-align: center;
  padding: 15px;
}

.category-card:hover {
  border-color: #667eea;
  transform: translateY(-5px);
  box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
}

.category-card.category-more {
  border-style: dashed;
  border-color: #ccc;
}

.category-card.category-more:hover {
  border-color: #667eea;
  background: #f8f9ff;
}

.category-icon {
  font-size: 48px;
  color: #667eea;
  margin-bottom: 10px;
}

.category-label {
  font-size: 13px;
  color: #333;
  font-weight: 500;
  line-height: 1.3;
  word-wrap: break-word;
}

/* Popular Section */
.popular-section {
  padding: 60px 0;
  background: #f8f9fa;
}

.popular-title {
  font-size: 28px;
  font-weight: 600;
  color: #333;
  margin-bottom: 15px;
  text-align: left;
}

.popular-subtitle {
  font-size: 16px;
  color: #666;
  margin-bottom: 30px;
  line-height: 1.6;
  text-align: left;
}

.popular-books-scroll {
  overflow-x: auto;
  overflow-y: hidden;
  padding-bottom: 20px;
  -webkit-overflow-scrolling: touch;
}

.popular-books-scroll::-webkit-scrollbar {
  height: 8px;
}

.popular-books-scroll::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

.popular-books-scroll::-webkit-scrollbar-thumb {
  background: #667eea;
  border-radius: 10px;
}

.popular-books-scroll::-webkit-scrollbar-thumb:hover {
  background: #5568d3;
}

.popular-books-container {
  display: flex;
  gap: 20px;
  min-width: min-content;
  padding-bottom: 10px;
}

.popular-book-item {
  flex: 0 0 180px;
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 3px 15px rgba(0,0,0,0.1);
  transition: transform 0.3s, box-shadow 0.3s;
  cursor: pointer;
  text-decoration: none;
  display: block;
  color: inherit;
}

.popular-book-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 25px rgba(0,0,0,0.15);
}

.popular-book-cover {
  width: 100%;
  height: 240px;
  overflow: hidden;
  background: #f5f5f5;
  position: relative;
}

.popular-cover-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s;
}

.popular-book-item:hover .popular-cover-img {
  transform: scale(1.05);
}

.popular-cover-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  font-size: 48px;
}

.popular-book-title {
  padding: 12px 15px;
  font-size: 14px;
  font-weight: 600;
  color: #333;
  line-height: 1.4;
  min-height: 40px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.popular-book-author {
  padding: 0 15px 12px 15px;
  font-size: 12px;
  color: #666;
  line-height: 1.3;
}

/* Content Section */
.content-section {
  margin-bottom: 0;
}

.search-box-wrapper {
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.1);
  margin-bottom: 30px;
}

/* Section Title Modern */
.section-title-modern {
  font-size: 24px;
  font-weight: 700;
  color: #2d3748;
  margin-bottom: 24px;
  display: flex;
  align-items: center;
  gap: 12px;
}

.section-title-modern i {
  color: #667eea;
  font-size: 22px;
}

.book-count-badge {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 6px 14px;
  border-radius: 20px;
  font-size: 14px;
  font-weight: 600;
  margin-left: auto;
  box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
}

/* Modern Book Grid */
.book-grid-container {
  width: 100%;
}

.book-grid {
  display: flex;
  flex-wrap: wrap;
  margin: 0 -8px;
}

.book-card-wrapper {
  padding: 8px;
  margin-bottom: 16px;
}

/* Modern Book Card */
.book-card-modern {
  background: #fff;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 2px 12px rgba(0,0,0,0.08);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  height: 100%;
  display: flex;
  flex-direction: column;
  position: relative;
}

.book-card-modern:hover {
  transform: translateY(-8px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.12);
}

/* Modern Book Cover */
.book-cover-modern {
  position: relative;
  width: 100%;
  height: 200px;
  overflow: hidden;
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
}

.book-cover-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.book-card-modern:hover .book-cover-img {
  transform: scale(1.08);
}

.book-cover-placeholder-modern {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  font-size: 48px;
}

/* Book Badge Modern */
.book-badge-modern {
  position: absolute;
  top: 10px;
  right: 10px;
  background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
  color: #fff;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 4px;
  box-shadow: 0 2px 8px rgba(255, 107, 107, 0.3);
  z-index: 2;
}

.book-badge-modern i {
  font-size: 10px;
}

/* Book Overlay */
.book-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0,0,0,0.7);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.3s;
  z-index: 1;
}

.book-card-modern:hover .book-overlay {
  opacity: 1;
}

.btn-overlay {
  background: #fff;
  color: #667eea;
  padding: 10px 20px;
  border-radius: 25px;
  text-decoration: none;
  font-weight: 600;
  font-size: 14px;
  display: flex;
  align-items: center;
  gap: 8px;
  transition: transform 0.2s;
}

.btn-overlay:hover {
  transform: scale(1.05);
  color: #667eea;
}

.btn-overlay i {
  font-size: 14px;
}

/* Book Content Modern */
.book-content-modern {
  padding: 14px;
  flex: 1;
  display: flex;
  flex-direction: column;
}

.book-category-modern {
  margin-bottom: 8px;
}

.category-tag {
  display: inline-block;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 4px 10px;
  border-radius: 12px;
  font-size: 10px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.book-title-modern {
  font-size: 15px;
  font-weight: 600;
  color: #2d3748;
  margin: 0 0 8px 0;
  line-height: 1.4;
  overflow: hidden;
  text-overflow: ellipsis;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  min-height: 42px;
  max-height: 42px;
}

.book-author-modern {
  font-size: 12px;
  color: #718096;
  margin: 0 0 12px 0;
  display: flex;
  align-items: center;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.book-author-modern i {
  margin-right: 6px;
  color: #a0aec0;
  flex-shrink: 0;
  font-size: 11px;
}

/* Book Footer Modern */
.book-footer-modern {
  margin-top: auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding-top: 12px;
  border-top: 1px solid #e2e8f0;
}

.book-status-modern {
  display: flex;
  align-items: center;
  gap: 6px;
  flex: 1;
}

.status-badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 4px 10px;
  border-radius: 12px;
  font-size: 11px;
  font-weight: 600;
}

.status-badge.available {
  background: #c6f6d5;
  color: #22543d;
}

.status-badge.unavailable {
  background: #fed7d7;
  color: #742a2a;
}

.status-badge i {
  font-size: 10px;
}

.stock-info {
  font-size: 11px;
  color: #718096;
  font-weight: 500;
}

.book-actions-modern {
  display: flex;
  align-items: center;
}

.btn-pinjam-modern {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: none;
  background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s;
  box-shadow: 0 2px 8px rgba(72, 187, 120, 0.3);
}

.btn-pinjam-modern:hover:not(:disabled) {
  transform: scale(1.1);
  box-shadow: 0 4px 12px rgba(72, 187, 120, 0.4);
  background: linear-gradient(135deg, #38a169 0%, #2f855a 100%);
}

.btn-pinjam-modern:disabled {
  background: #cbd5e0;
  color: #a0aec0;
  cursor: not-allowed;
  box-shadow: none;
}

.btn-pinjam-modern i {
  font-size: 14px;
}

/* Highlight book animation */
.highlight-book .book-card-modern {
  animation: highlightPulse 2s ease;
}

@keyframes highlightPulse {
  0%, 100% { box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
  50% { box-shadow: 0 8px 30px rgba(102, 126, 234, 0.5); }
}

.category-card.active {
  border-color: #667eea;
  background: #f8f9ff;
}

/* Responsive */
@media (max-width: 991px) {
  .categories-grid {
    gap: 15px;
  }
  
  .category-card {
    width: 130px;
    height: 130px;
  }
  
  .category-icon {
    font-size: 40px;
  }
  
  .popular-book-item {
    flex: 0 0 160px;
  }
  
  .popular-book-cover {
    height: 220px;
  }
  
  .book-grid {
    margin: 0 -6px;
  }
  
  .book-card-wrapper {
    padding: 6px;
    margin-bottom: 12px;
  }
  
  .search-section-with-bg {
    height: 350px;
    margin-left: calc(50% - 50vw);
    margin-right: calc(50% - 50vw);
  }
  
  .search-bg-carousel,
  .search-bg-overlay {
    left: 50%;
    transform: translateX(-50%);
    width: 100vw;
  }
  
  .bg-slide {
    width: 100vw;
  }
  
  .section-title-modern {
    font-size: 20px;
    flex-wrap: wrap;
  }
  
  .book-count-badge {
    font-size: 12px;
    padding: 5px 12px;
  }
  
  .book-cover-modern {
    height: 180px;
  }
  
  .book-content-modern {
    padding: 12px;
  }
  
  .book-title-modern {
    font-size: 14px;
    min-height: 40px;
    max-height: 40px;
  }
}

@media (max-width: 767px) {
  .search-section-main {
    padding: 20px 0 15px 0;
  }
  
  .search-box-wrapper-main {
    padding: 12px;
    border-radius: 30px;
  }
  
  .search-input-main {
    padding: 12px 20px;
    font-size: 14px;
  }
  
  .search-btn-main {
    padding: 12px 20px;
  }
  
  .categories-section,
  .popular-section {
    padding: 40px 0;
  }
  
  .categories-title,
  .popular-title {
    font-size: 22px;
    margin-bottom: 20px;
  }
  
  .popular-subtitle {
    font-size: 14px;
    margin-bottom: 20px;
  }
  
  .categories-grid {
    gap: 12px;
    justify-content: center;
  }
  
  .category-card {
    width: 120px;
    height: 120px;
  }
  
  .category-icon {
    font-size: 36px;
    margin-bottom: 8px;
  }
  
  .category-label {
    font-size: 12px;
  }
  
  .popular-book-item {
    flex: 0 0 140px;
  }
  
  .popular-book-cover {
    height: 200px;
  }
  
  .popular-book-title {
    font-size: 13px;
    padding: 10px 12px;
    min-height: 36px;
  }
  
  .popular-book-author {
    font-size: 11px;
    padding: 0 12px 10px 12px;
  }
  
  .section-title-modern {
    font-size: 18px;
    margin-bottom: 16px;
  }
  
  .section-title-modern i {
    font-size: 18px;
  }
  
  .book-count-badge {
    font-size: 11px;
    padding: 4px 10px;
    margin-left: 0;
    margin-top: 8px;
  }
  
  .search-section-with-bg {
    height: 300px;
    margin-left: calc(50% - 50vw);
    margin-right: calc(50% - 50vw);
  }
  
  .search-bg-carousel,
  .search-bg-overlay {
    left: 50%;
    transform: translateX(-50%);
    width: 100vw;
  }
  
  .bg-slide {
    width: 100vw;
  }
  
  .search-content-wrapper {
    padding: 30px 15px;
  }
  
  .search-box-wrapper-main {
    padding: 12px;
  }
  
  .search-input-main {
    padding: 12px 20px;
    font-size: 14px;
  }
  
  .search-btn-main {
    padding: 12px 20px;
  }
  
  .book-grid {
    margin: 0 -4px;
  }
  
  .book-card-wrapper {
    padding: 4px;
    margin-bottom: 12px;
  }
  
  .book-cover-modern {
    height: 160px;
  }
  
  .book-content-modern {
    padding: 10px;
  }
  
  .book-title-modern {
    font-size: 13px;
    min-height: 36px;
    max-height: 36px;
  }
  
  .book-author-modern {
    font-size: 11px;
  }
  
  .book-footer-modern {
    padding-top: 10px;
  }
  
  .btn-pinjam-modern {
    width: 32px;
    height: 32px;
  }
  
  .btn-pinjam-modern i {
    font-size: 12px;
  }
}
</style>

<script>
$(document).ready(function() {
  // Handle tombol pinjam
  $('.btn-pinjam').on('click', function() {
    var bukuId = $(this).data('buku-id');
    var idBuku = $(this).data('id-buku');
    var bukuTitle = $(this).data('buku-title');
    
    $('#modal-buku-id').val(bukuId);
    $('#modal-id-buku').val(idBuku);
    $('#modal-buku-title').val(bukuTitle);
    $('#modalPinjam').modal('show');
  });
  
  // Handle submit form
  $('#formPinjam').on('submit', function(e) {
    e.preventDefault();
    
    var formData = $(this).serialize();
    var submitBtn = $(this).find('button[type="submit"]');
    var originalText = submitBtn.html();
    
    submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memproses...');
    
    $.ajax({
      url: $(this).attr('action'),
      type: 'POST',
      data: formData,
      dataType: 'json',
      success: function(response) {
        if(response.status == 'success') {
          $('#modalPinjam').modal('hide');
          alert('Peminjaman berhasil diajukan! Silakan tunggu persetujuan dari petugas.');
          location.reload();
        } else {
          alert(response.message || 'Terjadi kesalahan saat mengajukan peminjaman.');
          submitBtn.prop('disabled', false).html(originalText);
        }
      },
      error: function() {
        alert('Terjadi kesalahan saat mengajukan peminjaman. Silakan coba lagi.');
        submitBtn.prop('disabled', false).html(originalText);
      }
    });
  });
  
  // Search functionality
  $('#search-buku').on('keyup', function() {
    var searchTerm = $(this).val().toLowerCase();
    $('.book-card-modern').each(function() {
      var title = $(this).find('.book-title-modern').text().toLowerCase();
      var author = $(this).find('.book-author-modern').text().toLowerCase();
      
      if(title.indexOf(searchTerm) > -1 || author.indexOf(searchTerm) > -1) {
        $(this).closest('.book-card-wrapper').show();
      } else {
        $(this).closest('.book-card-wrapper').hide();
      }
    });
  });
  
  // Category filter functionality
  $('.category-card').on('click', function() {
    if($(this).hasClass('category-more')) {
      // Scroll to book grid section
      $('html, body').animate({
        scrollTop: $('.book-grid-container').offset().top - 100
      }, 500);
      return;
    }
    
    var kategori = $(this).data('kategori');
    if(!kategori) return;
    
    // Remove active class from all
    $('.category-card').removeClass('active');
    $(this).addClass('active');
    
    // Filter books by category
    $('.book-card-modern').each(function() {
      var bookCategory = $(this).find('.category-tag').text().trim();
      if(bookCategory === kategori) {
        $(this).closest('.book-card-wrapper').show();
      } else {
        $(this).closest('.book-card-wrapper').hide();
      }
    });
    
    // Scroll to book grid
    $('html, body').animate({
      scrollTop: $('.book-grid-container').offset().top - 100
    }, 500);
  });
  
  // Popular book item click - link already handles navigation, just add visual feedback
  $('.popular-book-item').on('click', function(e) {
    // Link will handle navigation to detail page
    // No need to prevent default or scroll
  });
  
  // Search button click
  $('.search-btn-main').on('click', function() {
    $('#search-buku').focus();
    $('#search-buku').trigger('keyup');
  });
  
  // Background Carousel Auto Slide
  var currentSlide = 0;
  var slides = $('.bg-slide');
  var totalSlides = slides.length;
  
  function nextSlide() {
    slides.eq(currentSlide).removeClass('active');
    currentSlide = (currentSlide + 1) % totalSlides;
    slides.eq(currentSlide).addClass('active');
  }
  
  // Auto change slide every 4 seconds
  setInterval(nextSlide, 4000);
});
</script>

