<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<div class="content-wrapper" style="background: #f4f7f6; min-height: 100vh; padding-bottom: 50px;">
    <!-- Content Header -->
    <section class="content-header" style="padding: 25px 15px 10px;">
        <div class="row">
            <div class="col-md-6">
                <h1 style="margin: 0; font-weight: 800; color: #2d3436; font-size: 28px;">
                    Profil Saya <small style="color: #636e72; font-weight: 400; font-size: 16px;">Pengaturan Akun Kepala Sekolah</small>
                </h1>
            </div>
            <div class="col-md-6 text-right">
                <ol class="breadcrumb" style="background: transparent; margin: 0; padding: 10px 0;">
                    <li><a href="<?php echo base_url('dashboard');?>"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">Profil Saya</li>
                </ol>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content" style="padding: 15px;">
        <div class="row">
            <div class="col-md-12">
                <?php if(!empty($this->session->flashdata('pesan'))): ?>
                    <?= $this->session->flashdata('pesan'); ?>
                <?php endif; ?>
            </div>
        </div>

        <form action="<?php echo base_url('user/upd');?>" method="POST" enctype="multipart/form-data">
            <div class="row">
                <!-- Left Column: Photo & Brief Info -->
                <div class="col-md-4">
                    <div class="profile-card text-center">
                        <div class="profile-avatar-wrap">
                            <img src="<?= base_url('assets_style/image/'.(!empty($user->foto) ? $user->foto : 'user_default.png'));?>" 
                                 class="profile-avatar-preview" 
                                 alt="Foto Profil"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'120\' height=\'120\'%3E%3Cpath fill=\'%23ccc\' d=\'M60 60c11.05 0 20-8.95 20-20s-8.95-20-20-20-20 8.95-20 20 8.95 20 20 20zm0 10c-13.33 0-40 6.67-40 20v10h80v-10c0-13.33-26.67-20-40-20z\'/%3E%3C/svg%3E'">
                        </div>
                        <h3 class="profile-fullname"><?= htmlspecialchars($user->nama);?></h3>
                        <span class="role-badge"><?= htmlspecialchars($user->level);?></span>
                        <div class="profile-meta">
                            <i class="fa fa-calendar-o"></i> Bergabung sejak: <?= date('d M Y', strtotime($user->tgl_bergabung));?>
                        </div>

                        <!-- Modern File Upload Button -->
                        <div class="avatar-upload-btn-wrap" style="margin-top: 25px;">
                            <label for="gambar" class="btn-upload-custom">
                                <i class="fa fa-camera"></i> Ubah Foto Profil
                            </label>
                            <input type="file" id="gambar" accept="image/*" name="gambar" style="display: none;" onchange="previewImage(this);">
                            <p class="upload-note">Format: JPG, PNG, GIF (Maks. 2MB)</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Account Details Form -->
                <div class="col-md-8">
                    <div class="form-card">
                        <div class="form-card-header">
                            <h3 class="form-card-title"><i class="fa fa-user-circle"></i> Informasi Detail Akun</h3>
                        </div>
                        <div class="form-card-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Nama Lengkap</label>
                                        <input type="text" class="form-control-custom" value="<?= $user->nama;?>" name="nama" required placeholder="Nama Lengkap">
                                    </div>
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Tempat Lahir</label>
                                        <input type="text" class="form-control-custom" name="lahir" value="<?= $user->tempat_lahir;?>" required placeholder="Contoh: Bekasi">
                                    </div>
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Tanggal Lahir</label>
                                        <input type="date" class="form-control-custom" name="tgl_lahir" value="<?= $user->tgl_lahir;?>" required>
                                    </div>
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Username</label>
                                        <input type="text" class="form-control-custom" readonly value="<?= $user->user;?>" name="user" style="background: #f1f5f9; cursor: not-allowed;" title="Username tidak dapat diubah">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Nomor Telepon</label>
                                        <input type="text" class="form-control-custom" value="<?= $user->telepon;?>" name="telepon" required placeholder="Contoh: 08123456789">
                                    </div>
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Alamat Email</label>
                                        <input type="email" class="form-control-custom" value="<?= $user->email;?>" readonly style="background: #f1f5f9; cursor: not-allowed;" name="email" title="Email tidak dapat diubah">
                                    </div>
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Jenis Kelamin</label>
                                        <div class="radio-group">
                                            <label class="radio-label">
                                                <input type="radio" name="jenkel" <?php if($user->jenkel == 'Laki-Laki'){ echo 'checked';}?> value="Laki-Laki" required> Laki-Laki
                                            </label>
                                            <label class="radio-label" style="margin-left: 20px;">
                                                <input type="radio" name="jenkel" <?php if($user->jenkel == 'Perempuan'){ echo 'checked';}?> value="Perempuan" required> Perempuan
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Ganti Password (Opsional)</label>
                                        <input type="password" class="form-control-custom" name="pass" placeholder="Isi password baru jika ingin diganti">
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="margin-top: 15px;">
                                <div class="col-sm-12">
                                    <div class="form-group-custom">
                                        <label class="form-label-custom">Alamat Lengkap</label>
                                        <textarea class="form-control-custom" name="alamat" required rows="3" placeholder="Alamat lengkap tempat tinggal"><?= $user->alamat;?></textarea>
                                        <input type="hidden" value="<?= $user->id_login;?>" name="id_login">
                                        <input type="hidden" value="<?= $user->foto;?>" name="foto">
                                        <input type="hidden" value="<?= $user->level;?>" name="level">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="form-actions-wrap">
                                <a href="<?= base_url('dashboard');?>" class="btn btn-back-custom"><i class="fa fa-arrow-left"></i> Kembali</a>
                                <button type="submit" class="btn btn-submit-custom"><i class="fa fa-check"></i> Simpan Perubahan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.querySelector('.profile-avatar-preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<style>
    /* Premium Profile Design Styling */
    .profile-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        padding: 35px 25px;
        margin-bottom: 25px;
        border: none;
        position: relative;
        overflow: hidden;
    }
    .profile-avatar-wrap {
        width: 140px;
        height: 140px;
        margin: 0 auto 20px;
        border-radius: 50%;
        overflow: hidden;
        border: 5px solid #f1f5f9;
        box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    .profile-avatar-wrap:hover {
        transform: scale(1.05);
    }
    .profile-avatar-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .profile-fullname {
        font-size: 22px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 6px;
    }
    .role-badge {
        display: inline-block;
        background: #eff6ff;
        color: #2563eb;
        font-weight: 700;
        font-size: 11px;
        text-transform: uppercase;
        padding: 4px 14px;
        border-radius: 20px;
        letter-spacing: 0.5px;
        margin-bottom: 20px;
    }
    .profile-meta {
        font-size: 13px;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    /* Upload Button styling */
    .btn-upload-custom {
        display: inline-block;
        background: #f1f5f9;
        color: #475569;
        font-weight: 700;
        font-size: 13px;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid #cbd5e1;
    }
    .btn-upload-custom:hover {
        background: #cbd5e1;
        color: #1e293b;
    }
    .upload-note {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 8px;
        margin-bottom: 0;
    }

    /* Form Card Container */
    .form-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
        border: none;
        margin-bottom: 25px;
    }
    .form-card-header {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        color: #fff;
        padding: 20px 30px;
    }
    .form-card-title {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
    }
    .form-card-title i {
        margin-right: 8px;
    }
    .form-card-body {
        padding: 30px;
    }

    /* Form Controls */
    .form-group-custom {
        margin-bottom: 20px;
    }
    .form-label-custom {
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 8px;
        display: block;
    }
    .form-control-custom {
        width: 100%;
        padding: 11px 16px;
        font-size: 14px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #1e293b;
        transition: all 0.2s;
        outline: none;
    }
    .form-control-custom:focus {
        border-color: #1e3c72;
        box-shadow: 0 0 0 3px rgba(30, 60, 114, 0.15);
    }
    .radio-group {
        padding: 10px 0;
        display: flex;
        align-items: center;
    }
    .radio-label {
        font-size: 14px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Action buttons styling */
    .form-actions-wrap {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        border-top: 1px solid #f1f5f9;
        padding-top: 25px;
        margin-top: 15px;
    }
    .btn-back-custom {
        background: #f1f5f9;
        color: #475569;
        font-weight: 700;
        padding: 12px 25px;
        border-radius: 10px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid #cbd5e1;
        transition: all 0.2s;
    }
    .btn-back-custom:hover {
        background: #cbd5e1;
        color: #1e293b;
    }
    .btn-submit-custom {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #fff;
        font-weight: 700;
        padding: 12px 25px;
        border-radius: 10px;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }
    .btn-submit-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
        color: #fff;
    }

    @media (max-width: 767px) {
        .form-card-body {
            padding: 20px;
        }
        .form-actions-wrap {
            flex-direction: column-reverse;
        }
        .btn-back-custom, .btn-submit-custom {
            width: 100%;
            justify-content: center;
        }
    }
</style>
