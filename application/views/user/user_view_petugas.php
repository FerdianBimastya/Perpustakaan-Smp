<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>
<?php 
$total_siswa = count($user);
$total_laki = 0;
$total_perempuan = 0;
foreach($user as $row){
	if(isset($row['jenkel'])){
		if(stripos($row['jenkel'], 'L') === 0){
			$total_laki++;
		}elseif(stripos($row['jenkel'], 'P') === 0){
			$total_perempuan++;
		}
	}
}
$lainnya = $total_siswa - ($total_laki + $total_perempuan);
?>

<!-- Hero Section -->
<div class="page-hero-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="page-hero-content">
          <h1 class="page-hero-title">
            <i class="fa fa-users"></i> Data Pengguna
          </h1>
          <p class="page-hero-subtitle">Kelola data anggota dan pengguna perpustakaan</p>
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

<!-- Stats Section -->
<div class="stats-mini-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-3 col-sm-6">
        <div class="mini-card primary">
          <div class="card-icon"><i class="fa fa-users"></i></div>
          <div class="card-label">Total Siswa</div>
          <div class="card-value"><?= $total_siswa;?></div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="mini-card success">
          <div class="card-icon"><i class="fa fa-male"></i></div>
          <div class="card-label">Laki-Laki</div>
          <div class="card-value"><?= $total_laki;?></div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="mini-card warning">
          <div class="card-icon"><i class="fa fa-female"></i></div>
          <div class="card-label">Perempuan</div>
          <div class="card-value"><?= $total_perempuan;?></div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="mini-card info">
          <div class="card-icon"><i class="fa fa-id-card"></i></div>
          <div class="card-label">Lainnya</div>
          <div class="card-value"><?= $lainnya;?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Content Section -->
<div class="page-content-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <!-- Form Tambah User (Hidden by default) -->
        <div class="modern-card" id="form-tambah-user" style="display: none; margin-bottom: 30px;">
          <div class="card-header-modern">
            <div class="card-title-modern">
              <i class="fa fa-plus"></i> Tambah User Baru
            </div>
            <div class="card-actions">
              <button type="button" class="btn btn-modern-secondary" onclick="toggleFormTambah()">
                <i class="fa fa-times"></i> Tutup
              </button>
            </div>
          </div>
          <div class="card-body-modern">
            <form action="<?= base_url('user/add');?>" method="POST" enctype="multipart/form-data">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group-modern">
                    <label>Nama Pengguna <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-modern" name="nama" required placeholder="Nama Pengguna">
                  </div>
                  <div class="form-group-modern">
                    <label>Tempat Lahir <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-modern" name="lahir" required placeholder="Contoh : Bekasi">
                  </div>
                  <div class="form-group-modern">
                    <label>Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" class="form-control-modern" name="tgl_lahir" required>
                  </div>
                  <div class="form-group-modern">
                    <label>Username</label>
                    <input type="text" class="form-control-modern" name="user" readonly placeholder="Username akan dibuat otomatis">
                    <small class="text-muted">Username akan dibuat otomatis berdasarkan nama</small>
                  </div>
                  <div class="form-group-modern">
                    <label>Password</label>
                    <input type="text" class="form-control-modern" name="pass" value="123" readonly>
                    <small class="text-muted">Password default: 123</small>
                  </div>
                  <div class="form-group-modern">
                    <label>Level <span class="text-danger">*</span></label>
                    <select class="form-control-modern" name="level" required>
                      <option value="Petugas">Petugas</option>
                      <option value="Anggota">Anggota</option>
                      <option value="Kepala Sekolah">Kepala Sekolah</option>
                    </select>
                  </div>
                  <div class="form-group-modern">
                    <label>Jenis Kelamin <span class="text-danger">*</span></label>
                    <div style="margin-top: 10px;">
                      <label style="margin-right: 20px; font-weight: normal;">
                        <input type="radio" name="jenkel" value="Laki-Laki" required> Laki-Laki
                      </label>
                      <label style="font-weight: normal;">
                        <input type="radio" name="jenkel" value="Perempuan" required> Perempuan
                      </label>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group-modern">
                    <label>Telepon <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-modern" name="telepon" required placeholder="Contoh : 089618173609">
                  </div>
                  <div class="form-group-modern">
                    <label>E-mail <span class="text-danger">*</span></label>
                    <input type="email" class="form-control-modern" name="email" required placeholder="Contoh : user@example.com">
                  </div>
                  <div class="form-group-modern">
                    <label>Pas Foto <span class="text-danger">*</span></label>
                    <input type="file" accept="image/*" name="gambar" required class="form-control-modern">
                  </div>
                  <div class="form-group-modern">
                    <label>Alamat <span class="text-danger">*</span></label>
                    <textarea class="form-control-modern" name="alamat" required rows="4" placeholder="Alamat lengkap"></textarea>
                  </div>
                </div>
              </div>
              <div class="form-actions" style="margin-top: 20px; text-align: right;">
                <button type="submit" class="btn btn-modern-primary">
                  <i class="fa fa-save"></i> Simpan
                </button>
                <button type="button" class="btn btn-modern-secondary" onclick="toggleFormTambah()">
                  <i class="fa fa-times"></i> Batal
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- Form Edit User (Hidden by default) -->
        <div class="modern-card" id="form-edit-user" style="display: none; margin-bottom: 30px;">
          <div class="card-header-modern">
            <div class="card-title-modern">
              <i class="fa fa-edit"></i> Edit User
            </div>
            <div class="card-actions">
              <button type="button" class="btn btn-modern-secondary" onclick="toggleFormEdit()">
                <i class="fa fa-times"></i> Tutup
              </button>
            </div>
          </div>
          <div class="card-body-modern" id="form-edit-body">
            <div style="text-align: center; padding: 40px;">
              <i class="fa fa-spinner fa-spin fa-3x"></i>
              <p style="margin-top: 20px;">Memuat data...</p>
            </div>
          </div>
        </div>

        <div class="modern-card">
          <div class="card-header-modern">
            <div class="card-title-modern">
              <i class="fa fa-list"></i> Daftar Pengguna
            </div>
            <div class="card-actions">
              <button type="button" onclick="toggleFormTambah()" class="btn btn-modern-primary">
                <i class="fa fa-plus"></i> Tambah User
              </button>
            </div>
          </div>
          <div class="card-body-modern">
            <div class="table-responsive-modern">
              <table id="example1" class="table table-modern data-table" width="100%">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>User</th>
                    <th>Jenkel</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no=1; foreach($user as $isi):?>
                  <tr>
                    <td><?= $no;?></td>
                    <td><?= htmlspecialchars($isi['anggota_id']);?></td>
                    <td>
                      <div class="user-avatar-small">
                        <?php if(!empty($isi['foto']) && $isi['foto'] !== "-"):?>
                          <img src="<?= base_url('assets_style/image/'.$isi['foto']);?>" 
                               alt="<?= htmlspecialchars($isi['nama']);?>" 
                               class="img-responsive">
                        <?php else:?>
                          <div class="avatar-placeholder-small">
                            <i class="fa fa-user"></i>
                          </div>
                        <?php endif;?>
                      </div>
                    </td>
                    <td><strong><?= htmlspecialchars($isi['nama']);?></strong></td>
                    <td><?= htmlspecialchars($isi['user']);?></td>
                    <td><?= htmlspecialchars($isi['jenkel']);?></td>
                    <td><?= htmlspecialchars($isi['telepon']);?></td>
                    <td><?= htmlspecialchars($isi['alamat']);?></td>
                    <td>
                      <div class="btn-group-modern">
                        <a href="javascript:void(0);" 
                           onclick="loadEditUser('<?= $isi['id_login'];?>')"
                           class="btn btn-sm btn-success" title="Edit">
                          <i class="fa fa-edit"></i>
                        </a>
                        <a href="<?= base_url('user/del/'.$isi['id_login']);?>" 
                           onclick="return confirm('Anda yakin user akan dihapus ?');" 
                           class="btn btn-sm btn-danger" title="Hapus">
                          <i class="fa fa-trash"></i>
                        </a>
                        <a href="<?= base_url('user/detail/'.$isi['id_login']);?>" 
                           target="_blank" 
                           class="btn btn-sm btn-primary" title="Cetak Kartu">
                          <i class="fa fa-print"></i>
                        </a>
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
/* Include styles from buku_view_petugas */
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

.stats-mini-section {
  padding: 30px 0;
  background: #fff;
}

.mini-card {
  background: #fff;
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 20px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  position: relative;
  overflow: hidden;
  text-align: center;
}

.mini-card .card-icon {
  font-size: 36px;
  margin-bottom: 10px;
  color: rgba(255,255,255,0.9);
}

.mini-card .card-label {
  font-size: 13px;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: rgba(255,255,255,0.8);
  margin-bottom: 8px;
}

.mini-card .card-value {
  font-size: 32px;
  font-weight: bold;
  color: #fff;
}

.mini-card.primary {background: linear-gradient(135deg,#3c8dbc,#00c0ef);}
.mini-card.success {background: linear-gradient(135deg,#00a65a,#27ae60);}
.mini-card.warning {background: linear-gradient(135deg,#f39c12,#f1c40f);}
.mini-card.info {background: linear-gradient(135deg,#8e44ad,#9b59b6);}

.page-content-section {
  padding: 40px 0;
  background: #f8f9fa;
  min-height: 60vh;
}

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

.user-avatar-small {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.user-avatar-small img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.avatar-placeholder-small {
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 20px;
}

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

.btn-group-modern {
  display: flex;
  gap: 5px;
  flex-wrap: wrap;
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

.form-group-modern {
  margin-bottom: 20px;
}

.form-group-modern label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #333;
  font-size: 14px;
}

.form-control-modern {
  width: 100%;
  padding: 10px 15px;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 14px;
  transition: all 0.3s;
  background: #fff;
}

.form-control-modern:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-control-modern[readonly] {
  background: #f5f5f5;
  cursor: not-allowed;
}

.text-muted {
  color: #999;
  font-size: 12px;
  display: block;
  margin-top: 5px;
}

.btn-modern-secondary {
  background: rgba(255,255,255,0.2);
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
  background: rgba(255,255,255,0.3);
  transform: translateY(-2px);
}

.form-actions {
  padding-top: 20px;
  border-top: 1px solid #f0f0f0;
}

/* Notification Pinjam Styles */
.notification-pinjam-wrapper {
  animation: slideDown 0.5s ease-out;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.notification-pinjam-box {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 12px;
  padding: 15px 20px;
  display: flex;
  align-items: center;
  gap: 15px;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
  color: #fff;
  position: relative;
  overflow: hidden;
}

.notification-pinjam-box::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="1.5" fill="rgba(255,255,255,0.1)"/></svg>');
  opacity: 0.3;
}

.notification-icon-clickable {
  text-decoration: none;
  color: inherit;
  display: block;
  flex-shrink: 0;
  z-index: 1;
  transition: transform 0.3s;
}

.notification-icon-clickable:hover {
  transform: scale(1.1);
}

.notification-icon-clickable:active {
  transform: scale(0.95);
}

.notification-icon {
  position: relative;
  width: 50px;
  height: 50px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 24px;
  cursor: pointer;
  transition: all 0.3s;
}

.notification-icon-clickable:hover .notification-icon {
  background: rgba(255, 255, 255, 0.3);
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.notification-badge {
  position: absolute;
  top: -5px;
  right: -5px;
  background: #ff6b6b;
  color: #fff;
  border-radius: 50%;
  width: 24px;
  height: 24px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  font-weight: bold;
  border: 2px solid #fff;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.1);
  }
}

.notification-content {
  flex: 1;
  z-index: 1;
}

.notification-content strong {
  display: block;
  font-size: 16px;
  margin-bottom: 5px;
  font-weight: 600;
}

.notification-content p {
  margin: 0;
  font-size: 14px;
  opacity: 0.95;
}

.notification-action {
  display: flex;
  gap: 10px;
  align-items: center;
  z-index: 1;
}

.btn-notification {
  background: rgba(255, 255, 255, 0.2);
  color: #fff;
  padding: 8px 16px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 600;
  font-size: 14px;
  transition: all 0.3s;
  border: 1px solid rgba(255, 255, 255, 0.3);
  display: flex;
  align-items: center;
  gap: 6px;
}

.btn-notification:hover {
  background: rgba(255, 255, 255, 0.3);
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.btn-close-notification {
  background: rgba(255, 255, 255, 0.2);
  color: #fff;
  border: 1px solid rgba(255, 255, 255, 0.3);
  padding: 8px 12px;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.3s;
  font-size: 14px;
}

.btn-close-notification:hover {
  background: rgba(255, 255, 255, 0.3);
  transform: translateY(-2px);
}

@media (max-width: 767px) {
  .notification-pinjam-box {
    flex-direction: column;
    text-align: center;
    padding: 15px;
  }
  
  .notification-action {
    width: 100%;
    justify-content: center;
  }
  
  .btn-notification {
    flex: 1;
    justify-content: center;
  }
}
</style>

<script>
function toggleFormTambah() {
  var form = document.getElementById('form-tambah-user');
  var formEdit = document.getElementById('form-edit-user');
  
  // Hide edit form
  formEdit.style.display = 'none';
  
  if (form.style.display === 'none' || form.style.display === '') {
    form.style.display = 'block';
    form.scrollIntoView({ behavior: 'smooth', block: 'start' });
  } else {
    form.style.display = 'none';
  }
}

function toggleFormEdit() {
  var form = document.getElementById('form-edit-user');
  var formTambah = document.getElementById('form-tambah-user');
  
  // Hide tambah form
  formTambah.style.display = 'none';
  
  form.style.display = 'none';
}

function loadEditUser(id_login) {
  // Hide tambah form
  document.getElementById('form-tambah-user').style.display = 'none';
  
  // Show edit form
  var form = document.getElementById('form-edit-user');
  var formBody = document.getElementById('form-edit-body');
  
  form.style.display = 'block';
  
  // Show loading
  formBody.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="fa fa-spinner fa-spin fa-3x"></i><p style="margin-top: 20px;">Memuat data...</p></div>';
  
  // Load data via AJAX
  $.ajax({
    url: '<?= base_url("user/get_user_data");?>',
    type: 'GET',
    data: { id_login: id_login },
    dataType: 'json',
    success: function(response) {
      if(response.success) {
        var data = response.data;
        
        // Build form HTML
        var formHtml = '<form action="<?= base_url("user/upd");?>" method="POST" enctype="multipart/form-data">';
        formHtml += '<div class="row">';
        formHtml += '<div class="col-md-6">';
        formHtml += '<div class="form-group-modern"><label>Nama Pengguna <span class="text-danger">*</span></label>';
        formHtml += '<input type="text" class="form-control-modern" name="nama" value="' + (data.nama || '') + '" required></div>';
        formHtml += '<div class="form-group-modern"><label>Tempat Lahir <span class="text-danger">*</span></label>';
        formHtml += '<input type="text" class="form-control-modern" name="lahir" value="' + (data.tempat_lahir || '') + '" required></div>';
        formHtml += '<div class="form-group-modern"><label>Tanggal Lahir <span class="text-danger">*</span></label>';
        formHtml += '<input type="date" class="form-control-modern" name="tgl_lahir" value="' + (data.tgl_lahir || '') + '" required></div>';
        formHtml += '<div class="form-group-modern"><label>Username</label>';
        formHtml += '<input type="text" class="form-control-modern" name="user" value="' + (data.user || '') + '" readonly></div>';
        formHtml += '<div class="form-group-modern"><label>Password (opsional)</label>';
        formHtml += '<input type="password" class="form-control-modern" name="pass" placeholder="Isi jika ingin mengganti password"></div>';
        formHtml += '<div class="form-group-modern"><label>Level <span class="text-danger">*</span></label>';
        formHtml += '<select class="form-control-modern" name="level" required>';
        formHtml += '<option value="Petugas"' + (data.level == 'Petugas' ? ' selected' : '') + '>Petugas</option>';
        formHtml += '<option value="Anggota"' + (data.level == 'Anggota' ? ' selected' : '') + '>Anggota</option>';
        formHtml += '<option value="Kepala Sekolah"' + (data.level == 'Kepala Sekolah' ? ' selected' : '') + '>Kepala Sekolah</option>';
        formHtml += '</select></div>';
        formHtml += '<div class="form-group-modern"><label>Jenis Kelamin <span class="text-danger">*</span></label>';
        formHtml += '<div style="margin-top: 10px;">';
        formHtml += '<label style="margin-right: 20px; font-weight: normal;"><input type="radio" name="jenkel" value="Laki-Laki"' + (data.jenkel == 'Laki-Laki' ? ' checked' : '') + ' required> Laki-Laki</label>';
        formHtml += '<label style="font-weight: normal;"><input type="radio" name="jenkel" value="Perempuan"' + (data.jenkel == 'Perempuan' ? ' checked' : '') + ' required> Perempuan</label>';
        formHtml += '</div></div>';
        formHtml += '</div>';
        formHtml += '<div class="col-md-6">';
        formHtml += '<div class="form-group-modern"><label>Telepon <span class="text-danger">*</span></label>';
        formHtml += '<input type="text" class="form-control-modern" name="telepon" value="' + (data.telepon || '') + '" required></div>';
        formHtml += '<div class="form-group-modern"><label>E-mail</label>';
        formHtml += '<input type="email" class="form-control-modern" name="email" value="' + (data.email || '') + '" readonly></div>';
        formHtml += '<div class="form-group-modern"><label>Pas Foto</label>';
        formHtml += '<input type="file" accept="image/*" name="gambar" class="form-control-modern">';
        if(data.foto && data.foto !== '0' && data.foto !== '-') {
          formHtml += '<br><img src="<?= base_url("assets_style/image/");?>' + data.foto + '" style="max-width: 100px; max-height: 100px; border-radius: 6px; margin-top: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);"><br><small style="color: #999;">Foto saat ini</small>';
        }
        formHtml += '</div>';
        formHtml += '<div class="form-group-modern"><label>Alamat <span class="text-danger">*</span></label>';
        formHtml += '<textarea class="form-control-modern" name="alamat" required rows="4">' + (data.alamat || '') + '</textarea></div>';
        formHtml += '<input type="hidden" name="id_login" value="' + data.id_login + '">';
        formHtml += '<input type="hidden" name="foto" value="' + (data.foto || '') + '">';
        formHtml += '</div>';
        formHtml += '</div>';
        formHtml += '<div class="form-actions" style="margin-top: 20px; text-align: right;">';
        formHtml += '<button type="submit" class="btn btn-modern-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>';
        formHtml += '<button type="button" class="btn btn-modern-secondary" onclick="toggleFormEdit()"><i class="fa fa-times"></i> Batal</button>';
        formHtml += '</div>';
        formHtml += '</form>';
        
        formBody.innerHTML = formHtml;
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
      } else {
        alert('Gagal memuat data user');
        form.style.display = 'none';
      }
    },
    error: function() {
      alert('Terjadi kesalahan saat memuat data');
      form.style.display = 'none';
    }
  });
}

// Update username placeholder ketika nama diinput (untuk form tambah)
$(document).on('input', 'input[name="nama"]', function() {
  var nama = $(this).val();
  var username = nama.toLowerCase().replace(/\s+/g, '');
  $('input[name="user"]').attr('placeholder', 'Username: ' + username);
});

// Function to check pending peminjaman
function checkPendingPinjam() {
  $.ajax({
    url: '<?= base_url("user/check_pending_pinjam");?>',
    type: 'GET',
    dataType: 'json',
    success: function(response) {
      if(response.success && response.count > 0) {
        $('#pinjamCount').text(response.count);
        $('#pinjamMessage').text(response.message);
        $('#notificationPinjam').slideDown(300);
      } else {
        $('#notificationPinjam').slideUp(300);
      }
    },
    error: function() {
      // Silent fail, don't show error
    }
  });
}

// Function to close notification
function closeNotification() {
  $('#notificationPinjam').slideUp(300);
}

// Check for pending peminjaman on page load
$(document).ready(function() {
  // Check immediately
  checkPendingPinjam();
  
  // Check every 30 seconds
  setInterval(checkPendingPinjam, 30000);
});
</script>

