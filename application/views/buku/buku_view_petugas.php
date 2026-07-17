<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<!-- Hero Section -->
<div class="page-hero-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="page-hero-content">
          <h1 class="page-hero-title">
            <i class="fa fa-book"></i> Data Buku
          </h1>
          <p class="page-hero-subtitle">Kelola koleksi buku perpustakaan dengan mudah</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Flash Message -->
<?php if(!empty($this->session->flashdata())): ?>
  <div class="container-fluid" style="margin-top: 20px;">
    <div class="row">
      <div class="col-md-12">
        <?php echo $this->session->flashdata('pesan');?>
      </div>
    </div>
  </div>
<?php endif;?>

<!-- Content Section -->
<div class="page-content-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <?php if($this->session->userdata('level') == 'Petugas'):?>
        <!-- Form Tambah Buku (Hidden by default) -->
        <div class="modern-card" id="form-tambah-buku" style="display: none; margin-bottom: 30px;">
          <div class="card-header-modern">
            <div class="card-title-modern">
              <i class="fa fa-plus"></i> Tambah Buku Baru
            </div>
            <div class="card-actions">
              <button type="button" class="btn btn-modern-secondary" onclick="toggleFormTambah()">
                <i class="fa fa-times"></i> Tutup
              </button>
            </div>
          </div>
          <div class="card-body-modern">
            <form action="<?= base_url('data/prosesbuku');?>" method="POST" enctype="multipart/form-data">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group-modern">
                    <label>Kategori <span class="text-danger">*</span></label>
                    <select class="form-control-modern" required name="kategori">
                      <option disabled selected value>-- Pilih Kategori --</option>
                      <?php foreach($kats as $kat):?>
                        <option value="<?= $kat['id_kategori'];?>"><?= htmlspecialchars($kat['nama_kategori']);?></option>
                      <?php endforeach;?>
                    </select>
                  </div>
                  <div class="form-group-modern">
                    <label>Rak / Lokasi <span class="text-danger">*</span></label>
                    <select class="form-control-modern" required name="rak">
                      <option disabled selected value>-- Pilih Rak / Lokasi --</option>
                      <?php foreach($rakbuku as $rak):?>
                        <option value="<?= $rak['id_rak'];?>"><?= htmlspecialchars($rak['nama_rak']);?></option>
                      <?php endforeach;?>
                    </select>
                  </div>
                  <div class="form-group-modern">
                    <label>ISBN</label>
                    <input type="text" class="form-control-modern" name="isbn" placeholder="Contoh: 978-602-8123-35-8">
                  </div>
                  <div class="form-group-modern">
                    <label>Judul Buku <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-modern" name="title" required placeholder="Contoh: Cara Cepat Belajar Pemrograman Web">
                  </div>
                  <div class="form-group-modern">
                    <label>Nama Pengarang</label>
                    <input type="text" class="form-control-modern" name="pengarang" placeholder="Nama Pengarang">
                  </div>
                  <div class="form-group-modern">
                    <label>Penerbit</label>
                    <input type="text" class="form-control-modern" name="penerbit" placeholder="Nama Penerbit">
                  </div>
                  <div class="form-group-modern">
                    <label>Tahun Buku</label>
                    <input type="number" class="form-control-modern" name="thn" placeholder="Tahun Buku: 2019">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group-modern">
                    <label>Jumlah Buku <span class="text-danger">*</span></label>
                    <input type="number" class="form-control-modern" name="jml" required placeholder="Jumlah buku: 12" min="1">
                  </div>
                  <div class="form-group-modern">
                    <label>Sampul <small style="color: #999;">(gambar) * opsional</small></label>
                    <input type="file" accept="image/*" name="gambar" class="form-control-modern">
                  </div>
                  <div class="form-group-modern">
                    <label>Lampiran Buku <small style="color: #999;">(pdf) * opsional</small></label>
                    <input type="file" accept=".pdf,.doc,.docx" name="lampiran" class="form-control-modern">
                  </div>
                  <div class="form-group-modern">
                    <label>Keterangan Lainnya</label>
                    <textarea class="form-control-modern" name="ket" rows="5" placeholder="Keterangan tentang buku..."></textarea>
                  </div>
                </div>
              </div>
              <div class="form-actions">
                <input type="hidden" name="tambah" value="tambah">
                <button type="submit" class="btn btn-modern-success">
                  <i class="fa fa-save"></i> Simpan Buku
                </button>
                <button type="button" class="btn btn-modern-secondary" onclick="toggleFormTambah()">
                  <i class="fa fa-times"></i> Batal
                </button>
              </div>
            </form>
          </div>
        </div>
        
        <!-- Form Edit Buku (Hidden by default) -->
        <div class="modern-card" id="form-edit-buku" style="display: none; margin-bottom: 30px;">
          <div class="card-header-modern">
            <div class="card-title-modern">
              <i class="fa fa-edit"></i> Edit Buku
            </div>
            <div class="card-actions">
              <button type="button" class="btn btn-modern-secondary" onclick="toggleFormEdit()">
                <i class="fa fa-times"></i> Tutup
              </button>
            </div>
          </div>
          <div class="card-body-modern">
            <form action="<?= base_url('data/prosesbuku');?>" method="POST" enctype="multipart/form-data" id="form-edit">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group-modern">
                    <label>Kategori <span class="text-danger">*</span></label>
                    <select class="form-control-modern" required name="kategori" id="edit-kategori">
                      <option disabled selected value>-- Pilih Kategori --</option>
                      <?php foreach($kats as $kat):?>
                        <option value="<?= $kat['id_kategori'];?>"><?= htmlspecialchars($kat['nama_kategori']);?></option>
                      <?php endforeach;?>
                    </select>
                  </div>
                  <div class="form-group-modern">
                    <label>Rak / Lokasi <span class="text-danger">*</span></label>
                    <select class="form-control-modern" required name="rak" id="edit-rak">
                      <option disabled selected value>-- Pilih Rak / Lokasi --</option>
                      <?php foreach($rakbuku as $rak):?>
                        <option value="<?= $rak['id_rak'];?>"><?= htmlspecialchars($rak['nama_rak']);?></option>
                      <?php endforeach;?>
                    </select>
                  </div>
                  <div class="form-group-modern">
                    <label>ISBN</label>
                    <input type="text" class="form-control-modern" name="isbn" id="edit-isbn" placeholder="Contoh: 978-602-8123-35-8">
                  </div>
                  <div class="form-group-modern">
                    <label>Judul Buku <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-modern" name="title" id="edit-title" required placeholder="Contoh: Cara Cepat Belajar Pemrograman Web">
                  </div>
                  <div class="form-group-modern">
                    <label>Nama Pengarang</label>
                    <input type="text" class="form-control-modern" name="pengarang" id="edit-pengarang" placeholder="Nama Pengarang">
                  </div>
                  <div class="form-group-modern">
                    <label>Penerbit</label>
                    <input type="text" class="form-control-modern" name="penerbit" id="edit-penerbit" placeholder="Nama Penerbit">
                  </div>
                  <div class="form-group-modern">
                    <label>Tahun Buku</label>
                    <input type="number" class="form-control-modern" name="thn" id="edit-thn" placeholder="Tahun Buku: 2019">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group-modern">
                    <label>Jumlah Buku <span class="text-danger">*</span></label>
                    <input type="number" class="form-control-modern" name="jml" id="edit-jml" required placeholder="Jumlah buku: 12" min="1">
                  </div>
                  <div class="form-group-modern">
                    <label>Sampul <small style="color: #999;">(gambar) * opsional</small></label>
                    <input type="file" accept="image/*" name="gambar" class="form-control-modern">
                    <div id="edit-sampul-preview" style="margin-top: 10px;"></div>
                    <input type="hidden" name="gmbr" id="edit-gmbr">
                  </div>
                  <div class="form-group-modern">
                    <label>Lampiran Buku <small style="color: #999;">(pdf) * opsional</small></label>
                    <input type="file" accept=".pdf,.doc,.docx" name="lampiran" class="form-control-modern">
                    <div id="edit-lampiran-preview" style="margin-top: 10px;"></div>
                    <input type="hidden" name="lamp" id="edit-lamp">
                  </div>
                  <div class="form-group-modern">
                    <label>Keterangan Lainnya</label>
                    <textarea class="form-control-modern" name="ket" id="edit-ket" rows="5" placeholder="Keterangan tentang buku..."></textarea>
                  </div>
                </div>
              </div>
              <div class="form-actions">
                <input type="hidden" name="edit" id="edit-id-buku">
                <button type="submit" class="btn btn-modern-success">
                  <i class="fa fa-save"></i> Update Buku
                </button>
                <button type="button" class="btn btn-modern-secondary" onclick="toggleFormEdit()">
                  <i class="fa fa-times"></i> Batal
                </button>
              </div>
            </form>
          </div>
        </div>
        
        <!-- Form Detail Buku (Hidden by default, Read-only) -->
        <div class="modern-card" id="form-detail-buku" style="display: none; margin-bottom: 30px;">
          <div class="card-header-modern">
            <div class="card-title-modern">
              <i class="fa fa-eye"></i> Detail Buku
            </div>
            <div class="card-actions">
              <button type="button" class="btn btn-modern-secondary" onclick="toggleFormDetail()">
                <i class="fa fa-times"></i> Tutup
              </button>
            </div>
          </div>
          <div class="card-body-modern">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group-modern">
                  <label>Kategori</label>
                  <div class="form-control-modern" style="background: #f8f9fa;" id="detail-kategori">-</div>
                </div>
                <div class="form-group-modern">
                  <label>Rak / Lokasi</label>
                  <div class="form-control-modern" style="background: #f8f9fa;" id="detail-rak">-</div>
                </div>
                <div class="form-group-modern">
                  <label>ISBN</label>
                  <div class="form-control-modern" style="background: #f8f9fa;" id="detail-isbn">-</div>
                </div>
                <div class="form-group-modern">
                  <label>Judul Buku</label>
                  <div class="form-control-modern" style="background: #f8f9fa; font-weight: 600;" id="detail-title">-</div>
                </div>
                <div class="form-group-modern">
                  <label>Nama Pengarang</label>
                  <div class="form-control-modern" style="background: #f8f9fa;" id="detail-pengarang">-</div>
                </div>
                <div class="form-group-modern">
                  <label>Penerbit</label>
                  <div class="form-control-modern" style="background: #f8f9fa;" id="detail-penerbit">-</div>
                </div>
                <div class="form-group-modern">
                  <label>Tahun Buku</label>
                  <div class="form-control-modern" style="background: #f8f9fa;" id="detail-thn">-</div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group-modern">
                  <label>Jumlah Buku</label>
                  <div class="form-control-modern" style="background: #f8f9fa;" id="detail-jml">-</div>
                </div>
                <div class="form-group-modern">
                  <label>Sampul</label>
                  <div id="detail-sampul-preview" style="margin-top: 10px;"></div>
                </div>
                <div class="form-group-modern">
                  <label>Lampiran Buku</label>
                  <div id="detail-lampiran-preview" style="margin-top: 10px;"></div>
                </div>
                <div class="form-group-modern">
                  <label>Keterangan Lainnya</label>
                  <div class="form-control-modern" style="background: #f8f9fa; min-height: 100px;" id="detail-ket">-</div>
                </div>
              </div>
            </div>
            <div class="form-actions">
              <button type="button" class="btn btn-modern-secondary" onclick="toggleFormDetail()">
                <i class="fa fa-times"></i> Tutup
              </button>
            </div>
          </div>
        </div>
        <?php endif;?>
        
        <div class="modern-card">
          <div class="card-header-modern">
            <div class="card-title-modern">
              <i class="fa fa-list"></i> Daftar Buku
            </div>
            <?php if($this->session->userdata('level') == 'Petugas'):?>
            <div class="card-actions">
              <button type="button" class="btn btn-modern-primary" onclick="toggleFormTambah()" id="btn-tambah-buku">
                <i class="fa fa-plus"></i> Tambah Buku
              </button>
            </div>
            <?php endif;?>
          </div>
          <div class="card-body-modern">
            <div class="table-responsive-modern">
              <table id="example1" class="table table-modern data-table" width="100%">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Sampul</th>
                    <th>ISBN</th>
                    <th>Title</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Dipinjam</th>
                    <th>Tgl Masuk</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no=1; foreach($buku->result_array() as $isi):?>
                  <tr>
                    <td><?= $no;?></td>
                    <td>
                      <div class="book-cover-small">
                        <?php if(!empty($isi['sampul']) && $isi['sampul'] !== "0"):?>
                          <img src="<?= base_url('assets_style/image/buku/'.$isi['sampul']);?>" 
                               alt="<?= htmlspecialchars($isi['title']);?>" 
                               class="img-responsive">
                        <?php else:?>
                          <div class="book-cover-placeholder-small">
                            <i class="fa fa-book"></i>
                          </div>
                        <?php endif;?>
                      </div>
                    </td>
                    <td><?= htmlspecialchars($isi['isbn']);?></td>
                    <td><strong><?= htmlspecialchars($isi['title']);?></strong></td>
                    <td><?= htmlspecialchars($isi['penerbit']);?></td>
                    <td><?= $isi['thn_buku'];?></td>
                    <td>
                      <span class="badge badge-info"><?= $isi['jml'];?></span>
                    </td>
                    <td>
                      <?php
                        $id = $isi['buku_id'];
                        $dd = $this->db->query("SELECT * FROM tbl_pinjam WHERE buku_id= '$id' AND status = 'Dipinjam'");
                        $dipinjam = $dd->num_rows();
                      ?>
                      <span class="badge badge-warning"><?= $dipinjam;?></span>
                    </td>
                    <td><?= $isi['tgl_masuk'];?></td>
                    <td>
                      <div class="btn-group-modern">
                        <?php if($this->session->userdata('level') == 'Petugas'):?>
                        <button type="button" onclick="loadEditBuku(<?= $isi['id_buku'];?>)" 
                           class="btn btn-sm btn-success" title="Edit">
                          <i class="fa fa-edit"></i>
                        </button>
                        <button type="button" onclick="loadDetailBuku(<?= $isi['id_buku'];?>)" 
                           class="btn btn-sm btn-primary" title="Detail">
                          <i class="fa fa-eye"></i>
                        </button>
                        <a href="<?= base_url('data/prosesbuku?buku_id='.$isi['id_buku']);?>" 
                           onclick="return confirm('Anda yakin Buku ini akan dihapus ?');" 
                           class="btn btn-sm btn-danger" title="Hapus">
                          <i class="fa fa-trash"></i>
                        </a>
                        <?php else:?>
                        <a href="<?= base_url('data/bukudetail/'.$isi['id_buku']);?>" 
                           class="btn btn-sm btn-primary" title="Detail">
                          <i class="fa fa-eye"></i> Detail
                        </a>
                        <?php endif;?>
                      </div>
                    </td>
                  </tr>
                  <?php $no++; endforeach;?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
/* Page Hero Section */
.page-hero-section {
  background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
  color: #fff;
  padding: 60px 0;
  position: relative;
  overflow: hidden;
}

.page-hero-section::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="1.5" fill="rgba(255,255,255,0.1)"/><rect x="50" y="30" width="3" height="3" fill="rgba(255,255,255,0.1)"/></svg>');
  opacity: 0.3;
}

.page-hero-content {
  position: relative;
  z-index: 1;
  text-align: center;
}

.page-hero-title {
  font-size: 42px;
  font-weight: 700;
  margin-bottom: 15px;
}

.page-hero-title i {
  margin-right: 15px;
}

.page-hero-subtitle {
  font-size: 18px;
  font-weight: 300;
  opacity: 0.95;
}

/* Page Content Section */
.page-content-section {
  padding: 40px 0;
  background: #f8f9fa;
  min-height: 60vh;
}

/* Modern Card */
.modern-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.08);
  overflow: hidden;
  margin-bottom: 30px;
}

.card-header-modern {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 20px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-title-modern {
  font-size: 24px;
  font-weight: 600;
}

.card-title-modern i {
  margin-right: 10px;
}

.card-actions {
  display: flex;
  gap: 10px;
}

.btn-modern-primary {
  background: #fff;
  color: #667eea;
  padding: 10px 20px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s;
  border: none;
}

.btn-modern-primary:hover {
  background: rgba(255,255,255,0.9);
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.card-body-modern {
  padding: 30px;
}

/* Table Modern */
.table-responsive-modern {
  overflow-x: auto;
}

.table-modern {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
}

.table-modern thead {
  background: #f8f9fa;
}

.table-modern thead th {
  padding: 15px;
  text-align: left;
  font-weight: 600;
  color: #333;
  border-bottom: 2px solid #e0e0e0;
  text-transform: uppercase;
  font-size: 12px;
  letter-spacing: 0.5px;
}

.table-modern tbody tr {
  transition: background 0.3s;
}

.table-modern tbody tr:hover {
  background: #f8f9fa;
}

.table-modern tbody td {
  padding: 15px;
  border-bottom: 1px solid #f0f0f0;
  vertical-align: middle;
}

/* Book Cover Small */
.book-cover-small {
  width: 60px;
  height: 80px;
  border-radius: 6px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.book-cover-small img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.book-cover-placeholder-small {
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 24px;
}

/* Button Group Modern */
.btn-group-modern {
  display: flex;
  gap: 5px;
}

.btn-group-modern .btn {
  border-radius: 6px;
  padding: 6px 12px;
  transition: all 0.3s;
}

.btn-group-modern .btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}

/* Badge */
.badge {
  padding: 5px 10px;
  border-radius: 4px;
  font-weight: 600;
  font-size: 12px;
}

.badge-info {
  background: #17a2b8;
  color: #fff;
}

.badge-warning {
  background: #ffc107;
  color: #333;
}

/* Responsive */
@media (max-width: 767px) {
  .page-hero-title {
    font-size: 28px;
  }
  
  .page-hero-subtitle {
    font-size: 16px;
  }
  
  .card-header-modern {
    flex-direction: column;
    gap: 15px;
    align-items: flex-start;
  }
  
  .card-body-modern {
    padding: 15px;
  }
  
  .table-modern {
    font-size: 14px;
  }
  
  .table-modern thead th,
  .table-modern tbody td {
    padding: 10px;
  }
}

/* Form Tambah Buku Styles */
.btn-modern-secondary {
  background: #6c757d;
  color: #fff;
  padding: 10px 20px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s;
  border: none;
  cursor: pointer;
}

.btn-modern-secondary:hover {
  background: #5a6268;
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.btn-modern-success {
  background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
  color: #fff;
  padding: 10px 20px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s;
  border: none;
  cursor: pointer;
}

.btn-modern-success:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(17, 153, 142, 0.3);
}

.form-group-modern {
  margin-bottom: 20px;
}

.form-group-modern label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #333;
}

.form-group-modern .form-control-modern {
  width: 100%;
  padding: 12px 15px;
  border: 2px solid #e0e0e0;
  border-radius: 6px;
  font-size: 14px;
  transition: all 0.3s;
}

.form-group-modern .form-control-modern:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-group-modern select.form-control-modern {
  cursor: pointer;
}

.form-group-modern input[type="file"].form-control-modern {
  padding: 8px;
}

.form-actions {
  margin-top: 20px;
  display: flex;
  gap: 10px;
  justify-content: flex-end;
}

.text-danger {
  color: #dc3545;
}
</style>

<script>
function toggleFormTambah() {
  var form = document.getElementById('form-tambah-buku');
  var btn = document.getElementById('btn-tambah-buku');
  
  // Hide other forms
  document.getElementById('form-edit-buku').style.display = 'none';
  document.getElementById('form-detail-buku').style.display = 'none';
  
  if (form.style.display === 'none') {
    form.style.display = 'block';
    btn.innerHTML = '<i class="fa fa-eye-slash"></i> Sembunyikan Form';
    form.scrollIntoView({ behavior: 'smooth', block: 'start' });
  } else {
    form.style.display = 'none';
    btn.innerHTML = '<i class="fa fa-plus"></i> Tambah Buku';
  }
}

function toggleFormEdit() {
  var form = document.getElementById('form-edit-buku');
  
  // Hide other forms
  document.getElementById('form-tambah-buku').style.display = 'none';
  document.getElementById('form-detail-buku').style.display = 'none';
  document.getElementById('btn-tambah-buku').innerHTML = '<i class="fa fa-plus"></i> Tambah Buku';
  
  form.style.display = 'none';
}

function toggleFormDetail() {
  var form = document.getElementById('form-detail-buku');
  
  // Hide other forms
  document.getElementById('form-tambah-buku').style.display = 'none';
  document.getElementById('form-edit-buku').style.display = 'none';
  document.getElementById('btn-tambah-buku').innerHTML = '<i class="fa fa-plus"></i> Tambah Buku';
  
  form.style.display = 'none';
}

function loadEditBuku(id_buku) {
  // Hide other forms
  document.getElementById('form-tambah-buku').style.display = 'none';
  document.getElementById('form-detail-buku').style.display = 'none';
  document.getElementById('btn-tambah-buku').innerHTML = '<i class="fa fa-plus"></i> Tambah Buku';
  
  // Show form
  var form = document.getElementById('form-edit-buku');
  form.style.display = 'block';
  
  // Clear previous previews
  $('#edit-sampul-preview').html('');
  $('#edit-lampiran-preview').html('');
  
  // Load data via AJAX
  $.ajax({
    url: '<?= base_url("data/get_buku_data");?>',
    type: 'GET',
    data: { id_buku: id_buku },
    dataType: 'json',
    success: function(response) {
      if(response.success) {
        var data = response.data;
        
        // Fill form fields
        $('#edit-id-buku').val(data.id_buku);
        $('#edit-kategori').val(data.id_kategori);
        $('#edit-rak').val(data.id_rak);
        $('#edit-isbn').val(data.isbn || '');
        $('#edit-title').val(data.title || '');
        $('#edit-pengarang').val(data.pengarang || '');
        $('#edit-penerbit').val(data.penerbit || '');
        $('#edit-thn').val(data.thn_buku || '');
        $('#edit-jml').val(data.jml || '');
        $('#edit-ket').val(data.isi || '');
        $('#edit-gmbr').val(data.sampul || '');
        $('#edit-lamp').val(data.lampiran || '');
        
        // Show sampul preview
        if(data.sampul && data.sampul !== '0') {
          $('#edit-sampul-preview').html('<img src="<?= base_url("assets_style/image/buku/");?>' + data.sampul + '" style="max-width: 100px; max-height: 100px; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);"><br><small style="color: #999;">Sampul saat ini</small>');
        } else {
          $('#edit-sampul-preview').html('<small style="color: #999;">Tidak ada sampul</small>');
        }
        
        // Show lampiran preview
        if(data.lampiran && data.lampiran !== '0') {
          $('#edit-lampiran-preview').html('<a href="<?= base_url("assets_style/image/buku/");?>' + data.lampiran + '" target="_blank" class="btn btn-sm btn-primary"><i class="fa fa-download"></i> Lihat Lampiran</a><br><small style="color: #999;">Lampiran saat ini</small>');
        } else {
          $('#edit-lampiran-preview').html('<small style="color: #999;">Tidak ada lampiran</small>');
        }
        
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
      } else {
        alert('Gagal memuat data buku');
        form.style.display = 'none';
      }
    },
    error: function() {
      alert('Terjadi kesalahan saat memuat data');
      form.style.display = 'none';
    }
  });
}

function loadDetailBuku(id_buku) {
  // Hide other forms
  document.getElementById('form-tambah-buku').style.display = 'none';
  document.getElementById('form-edit-buku').style.display = 'none';
  document.getElementById('btn-tambah-buku').innerHTML = '<i class="fa fa-plus"></i> Tambah Buku';
  
  // Show loading
  var form = document.getElementById('form-detail-buku');
  form.style.display = 'block';
  
  // Load data via AJAX
  $.ajax({
    url: '<?= base_url("data/get_buku_data");?>',
    type: 'GET',
    data: { id_buku: id_buku },
    dataType: 'json',
    success: function(response) {
      if(response.success) {
        var data = response.data;
        
        // Fill detail fields
        $('#detail-kategori').text(data.nama_kategori || '-');
        $('#detail-rak').text(data.nama_rak || '-');
        $('#detail-isbn').text(data.isbn || '-');
        $('#detail-title').text(data.title || '-');
        $('#detail-pengarang').text(data.pengarang || '-');
        $('#detail-penerbit').text(data.penerbit || '-');
        $('#detail-thn').text(data.thn_buku || '-');
        $('#detail-jml').text(data.jml || '-');
        $('#detail-ket').text(data.isi || '-');
        
        // Show sampul preview
        var sampulPreview = $('#detail-sampul-preview');
        if(data.sampul && data.sampul !== '0') {
          sampulPreview.html('<a href="<?= base_url("assets_style/image/buku/");?>' + data.sampul + '" target="_blank"><img src="<?= base_url("assets_style/image/buku/");?>' + data.sampul + '" style="max-width: 150px; max-height: 200px; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);"></a>');
        } else {
          sampulPreview.html('<div style="width: 150px; height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 48px;"><i class="fa fa-book"></i></div>');
        }
        
        // Show lampiran preview
        var lampiranPreview = $('#detail-lampiran-preview');
        if(data.lampiran && data.lampiran !== '0') {
          lampiranPreview.html('<a href="<?= base_url("assets_style/image/buku/");?>' + data.lampiran + '" target="_blank" class="btn btn-primary"><i class="fa fa-download"></i> Download Lampiran</a>');
        } else {
          lampiranPreview.html('<span style="color: #999;">Tidak ada lampiran</span>');
        }
        
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
      } else {
        alert('Gagal memuat data buku');
        form.style.display = 'none';
      }
    },
    error: function() {
      alert('Terjadi kesalahan saat memuat data');
      form.style.display = 'none';
    }
  });
}
</script>

</script>

