<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<!-- Hero Section -->
<div class="page-hero-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="page-hero-content">
          <h1 class="page-hero-title">
            <i class="fa fa-list"></i> Data Rak Buku
          </h1>
          <p class="page-hero-subtitle">Kelola lokasi penyimpanan buku perpustakaan</p>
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
      <!-- Form Section -->
      <div class="col-md-4">
        <div class="modern-card">
          <div class="card-header-modern">
            <div class="card-title-modern">
              <i class="fa fa-plus"></i> 
              <?php if(!empty($this->input->get('id'))):?>
                Edit Rak
              <?php else:?>
                Tambah Rak
              <?php endif;?>
            </div>
          </div>
          <div class="card-body-modern">
            <?php if(!empty($this->input->get('id'))):?>
              <form method="post" action="<?= base_url('data/rakproses');?>">
                <div class="form-group-modern">
                  <label>Nama Rak / Lokasi</label>
                  <input type="text" name="rak" value="<?= htmlspecialchars($rak->nama_rak);?>" 
                         class="form-control-modern" placeholder="Contoh: Rak Buku 1" required>
                </div>
                <input type="hidden" name="edit" value="<?= $rak->id_rak;?>">
                <button type="submit" class="btn btn-modern-success btn-block">
                  <i class="fa fa-edit"></i> Edit Rak
                </button>
              </form>
            <?php else:?>
              <form method="post" action="<?= base_url('data/rakproses');?>">
                <div class="form-group-modern">
                  <label>Nama Rak / Lokasi</label>
                  <input type="text" name="rak" class="form-control-modern" 
                         placeholder="Contoh: Rak Buku 1" required>
                </div>
                <input type="hidden" name="tambah" value="tambah">
                <button type="submit" class="btn btn-modern-primary btn-block">
                  <i class="fa fa-plus"></i> Tambah Rak
                </button>
              </form>
            <?php endif;?>
          </div>
        </div>
      </div>
      
      <!-- Table Section -->
      <div class="col-md-8">
        <div class="modern-card">
          <div class="card-header-modern">
            <div class="card-title-modern">
              <i class="fa fa-list"></i> Daftar Rak
            </div>
          </div>
          <div class="card-body-modern">
            <div class="table-responsive-modern">
              <table id="example1" class="table table-modern data-table" width="100%">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Rak Buku</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no=1; foreach($rakbuku->result_array() as $isi):?>
                  <tr>
                    <td><?= $no;?></td>
                    <td>
                      <a href="<?= base_url('data/rakdetail?rak_id='.$isi['id_rak']);?>" 
                         class="rak-link" title="Klik untuk melihat buku di rak ini">
                        <i class="fa fa-book"></i> <?= htmlspecialchars($isi['nama_rak']);?>
                      </a>
                    </td>
                    <td>
                      <div class="btn-group-modern">
                        <a href="<?= base_url('data/rak?id='.$isi['id_rak']);?>" 
                           class="btn btn-sm btn-success" title="Edit">
                          <i class="fa fa-edit"></i>
                        </a>
                        <a href="<?= base_url('data/rakproses?rak_id='.$isi['id_rak']);?>" 
                           onclick="return confirm('Anda yakin Rak Buku ini akan dihapus ?');" 
                           class="btn btn-sm btn-danger" title="Hapus">
                          <i class="fa fa-trash"></i>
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
/* Include styles from kat_view_petugas */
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
}

.card-title-modern {
  font-size: 20px;
  font-weight: 600;
}

.card-title-modern i {
  margin-right: 10px;
}

.card-body-modern {
  padding: 30px;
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

.form-control-modern {
  width: 100%;
  padding: 12px 15px;
  border: 2px solid #e0e0e0;
  border-radius: 6px;
  font-size: 14px;
  transition: all 0.3s;
}

.form-control-modern:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.btn-modern-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 12px 20px;
  border-radius: 6px;
  border: none;
  font-weight: 600;
  transition: all 0.3s;
  width: 100%;
}

.btn-modern-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.btn-modern-success {
  background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
  color: #fff;
  padding: 12px 20px;
  border-radius: 6px;
  border: none;
  font-weight: 600;
  transition: all 0.3s;
  width: 100%;
}

.btn-modern-success:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(17, 153, 142, 0.3);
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

.rak-link {
  color: #667eea;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s;
}

.rak-link:hover {
  color: #764ba2;
  text-decoration: underline;
}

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

@media (max-width: 767px) {
  .page-hero-title {
    font-size: 28px;
  }
  
  .page-hero-subtitle {
    font-size: 16px;
  }
  
  .card-body-modern {
    padding: 15px;
  }
}
</style>

