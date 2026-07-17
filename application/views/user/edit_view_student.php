<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<!-- Hero Section -->
<div class="page-hero-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="page-hero-content">
          <h1 class="page-hero-title">
            <i class="fa fa-user"></i> Profil Saya
          </h1>
          <p class="page-hero-subtitle">Kelola informasi profil Anda</p>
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
        <div class="modern-card">
          <div class="card-header-modern">
            <div class="card-title-modern">
              <i class="fa fa-edit"></i> Edit Profil
            </div>
          </div>
          <div class="card-body-modern">
            <form action="<?= base_url('user/upd');?>" method="POST" enctype="multipart/form-data">
              <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                  <div class="form-group-modern">
                    <label>Nama Pengguna <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-modern" value="<?= htmlspecialchars($user->nama);?>" 
                           name="nama" required placeholder="Nama Pengguna">
                  </div>
                  
                  <div class="form-group-modern">
                    <label>Tempat Lahir <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-modern" name="lahir" 
                           value="<?= htmlspecialchars($user->tempat_lahir);?>" required placeholder="Contoh: Bekasi">
                  </div>
                  
                  <div class="form-group-modern">
                    <label>Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" class="form-control-modern" name="tgl_lahir" 
                           value="<?= $user->tgl_lahir;?>" required>
                  </div>
                  
                  <div class="form-group-modern">
                    <label>Username</label>
                    <input type="text" class="form-control-modern" readonly value="<?= htmlspecialchars($user->user);?>" 
                           name="user" required placeholder="Username">
                    <small class="form-text text-muted">Username tidak dapat diubah</small>
                  </div>
                  
                  <div class="form-group-modern">
                    <label>Password <small style="color: #999;">(opsional)</small></label>
                    <input type="password" class="form-control-modern" name="pass" 
                           placeholder="Isi jika ingin mengganti password">
                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password</small>
                  </div>
                  
                  <div class="form-group-modern">
                    <label>Jenis Kelamin <span class="text-danger">*</span></label>
                    <div class="radio-group-modern">
                      <label class="radio-option">
                        <input type="radio" name="jenkel" value="Laki-Laki" 
                               <?= ($user->jenkel == 'Laki-Laki') ? 'checked' : '';?> required>
                        <span class="radio-custom"></span>
                        <span class="radio-label">Laki-Laki</span>
                      </label>
                      <label class="radio-option">
                        <input type="radio" name="jenkel" value="Perempuan" 
                               <?= ($user->jenkel == 'Perempuan') ? 'checked' : '';?> required>
                        <span class="radio-custom"></span>
                        <span class="radio-label">Perempuan</span>
                      </label>
                    </div>
                  </div>
                </div>
                
                <!-- Right Column -->
                <div class="col-md-6">
                  <div class="form-group-modern">
                    <label>Telepon <span class="text-danger">*</span></label>
                    <input type="text" class="form-control-modern" value="<?= htmlspecialchars($user->telepon);?>" 
                           name="telepon" required placeholder="Contoh: 089618173609">
                  </div>
                  
                  <div class="form-group-modern">
                    <label>E-mail</label>
                    <input type="email" class="form-control-modern" readonly value="<?= htmlspecialchars($user->email);?>" 
                           name="email" required placeholder="Contoh: email@example.com">
                    <small class="form-text text-muted">Email tidak dapat diubah</small>
                  </div>
                  
                  <div class="form-group-modern">
                    <label>Pas Foto</label>
                    <div class="photo-upload-section">
                      <div class="current-photo">
                        <?php if(!empty($user->foto) && $user->foto !== "-"):?>
                          <img src="<?= base_url('assets_style/image/'.$user->foto);?>" 
                               alt="Foto Profil" class="profile-photo-preview">
                        <?php else:?>
                          <div class="profile-photo-placeholder">
                            <i class="fa fa-user"></i>
                          </div>
                        <?php endif;?>
                      </div>
                      <div class="photo-upload-control">
                        <input type="file" accept="image/*" name="gambar" id="photo-upload" class="file-input-modern">
                        <label for="photo-upload" class="btn btn-photo-upload">
                          <i class="fa fa-camera"></i> Ganti Foto
                        </label>
                        <small class="form-text text-muted">Format: JPG, PNG. Maks: 2MB</small>
                      </div>
                    </div>
                  </div>
                  
                  <div class="form-group-modern">
                    <label>Alamat <span class="text-danger">*</span></label>
                    <textarea class="form-control-modern" name="alamat" rows="4" required 
                              placeholder="Alamat lengkap"><?= htmlspecialchars($user->alamat);?></textarea>
                  </div>
                  
                  <input type="hidden" name="id_login" value="<?= $user->id_login;?>">
                  <input type="hidden" name="foto" value="<?= $user->foto;?>">
                  <input type="hidden" name="level" value="Anggota">
                </div>
              </div>
              
              <div class="form-actions">
                <button type="submit" class="btn btn-modern-success">
                  <i class="fa fa-save"></i> Simpan Perubahan
                </button>
                <a href="<?= base_url('dashboard');?>" class="btn btn-modern-secondary">
                  <i class="fa fa-times"></i> Batal
                </a>
              </div>
            </form>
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
}

.card-title-modern {
  font-size: 24px;
  font-weight: 600;
}

.card-title-modern i {
  margin-right: 10px;
}

.card-body-modern {
  padding: 30px;
}

/* Form Modern */
.form-group-modern {
  margin-bottom: 25px;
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
  padding: 12px 15px;
  border: 2px solid #e0e0e0;
  border-radius: 6px;
  font-size: 14px;
  transition: all 0.3s;
  font-family: inherit;
}

.form-control-modern:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-control-modern[readonly] {
  background: #f8f9fa;
  cursor: not-allowed;
}

.form-text {
  display: block;
  margin-top: 5px;
  font-size: 12px;
}

.text-muted {
  color: #999;
}

.text-danger {
  color: #dc3545;
}

/* Radio Group Modern */
.radio-group-modern {
  display: flex;
  gap: 20px;
  margin-top: 10px;
}

.radio-option {
  display: flex;
  align-items: center;
  cursor: pointer;
  padding: 10px 15px;
  border: 2px solid #e0e0e0;
  border-radius: 6px;
  transition: all 0.3s;
  flex: 1;
}

.radio-option:hover {
  border-color: #667eea;
  background: #f8f9fa;
}

.radio-option input[type="radio"] {
  display: none;
}

.radio-option input[type="radio"]:checked + .radio-custom {
  background: #667eea;
  border-color: #667eea;
}

.radio-option input[type="radio"]:checked + .radio-custom::after {
  opacity: 1;
}

.radio-option input[type="radio"]:checked ~ .radio-label {
  color: #667eea;
  font-weight: 600;
}

.radio-option input[type="radio"]:checked {
  border-color: #667eea;
  background: rgba(102, 126, 234, 0.05);
}

.radio-custom {
  width: 20px;
  height: 20px;
  border: 2px solid #e0e0e0;
  border-radius: 50%;
  margin-right: 10px;
  position: relative;
  transition: all 0.3s;
}

.radio-custom::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 10px;
  height: 10px;
  background: #fff;
  border-radius: 50%;
  opacity: 0;
  transition: opacity 0.3s;
}

.radio-label {
  font-size: 14px;
  color: #333;
  transition: all 0.3s;
}

/* Photo Upload Section */
.photo-upload-section {
  display: flex;
  gap: 20px;
  align-items: flex-start;
}

.current-photo {
  flex-shrink: 0;
}

.profile-photo-preview {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  object-fit: cover;
  border: 4px solid #667eea;
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
}

.profile-photo-placeholder {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 48px;
  border: 4px solid #667eea;
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
}

.photo-upload-control {
  flex: 1;
}

.file-input-modern {
  display: none;
}

.btn-photo-upload {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 10px 20px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s;
  display: inline-block;
}

.btn-photo-upload:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.btn-photo-upload i {
  margin-right: 8px;
}

/* Form Actions */
.form-actions {
  margin-top: 30px;
  padding-top: 20px;
  border-top: 2px solid #f0f0f0;
  display: flex;
  gap: 10px;
  justify-content: flex-end;
}

.btn-modern-success {
  background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
  color: #fff;
  padding: 12px 25px;
  border-radius: 6px;
  border: none;
  font-weight: 600;
  transition: all 0.3s;
  cursor: pointer;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.btn-modern-success:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(17, 153, 142, 0.3);
}

.btn-modern-secondary {
  background: #6c757d;
  color: #fff;
  padding: 12px 25px;
  border-radius: 6px;
  border: none;
  font-weight: 600;
  transition: all 0.3s;
  cursor: pointer;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.btn-modern-secondary:hover {
  background: #5a6268;
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Responsive */
@media (max-width: 767px) {
  .page-hero-title {
    font-size: 28px;
  }
  
  .page-hero-subtitle {
    font-size: 16px;
  }
  
  .card-body-modern {
    padding: 20px;
  }
  
  .photo-upload-section {
    flex-direction: column;
    align-items: center;
  }
  
  .radio-group-modern {
    flex-direction: column;
    gap: 10px;
  }
  
  .form-actions {
    flex-direction: column;
  }
  
  .form-actions .btn {
    width: 100%;
    justify-content: center;
  }
}
</style>

<script>
// Preview photo when file is selected
document.getElementById('photo-upload').addEventListener('change', function(e) {
  if (e.target.files && e.target.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      var preview = document.querySelector('.profile-photo-preview');
      if (preview) {
        preview.src = e.target.result;
      } else {
        var placeholder = document.querySelector('.profile-photo-placeholder');
        if (placeholder) {
          placeholder.innerHTML = '<img src="' + e.target.result + '" class="profile-photo-preview" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #667eea; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);">';
        }
      }
    };
    reader.readAsDataURL(e.target.files[0]);
  }
});
</script>

