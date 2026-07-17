<?php if(! defined('BASEPATH')) exit('No direct script access allowed');?>

<!-- Hero Section -->
<div class="page-hero-section">
  <div class="container-fluid">
    <div class="row align-items-center">
      <div class="col-md-8">
        <h1 class="page-hero-title">
          <i class="fa fa-plus-circle"></i> Tambah Peminjaman Baru
        </h1>
        <p class="page-hero-subtitle">Buat transaksi peminjaman buku dengan cepat dan mudah</p>
      </div>
      <div class="col-md-4 text-md-right">
        <span class="no-pinjam-badge">
          No: <strong><?= $nop;?></strong>
        </span>
      </div>
    </div>
  </div>
</div>

<!-- Main Form -->
<div class="page-content-section">
  <div class="container-fluid">
    <form action="<?= base_url('transaksi/prosespinjam'); ?>" method="POST" enctype="multipart/form-data">
      <!-- Transaksi Info Section -->
      <div class="modern-card mb-4">
        <div class="card-header-modern">
          <h5><i class="fa fa-info-circle"></i> Informasi Transaksi</h5>
        </div>
        <div class="card-body-modern">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group-modern">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tgl" value="<?= date('Y-m-d'); ?>" class="form-control-modern" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group-modern">
                <label>Lama Pinjam (hari) <span class="text-danger">*</span></label>
                <input type="number" name="lama" min="1" max="30" value="7" class="form-control-modern" required>
                <small class="text-muted">Maksimal 30 hari</small>
              </div>
            </div>
          </div>
          <div class="form-group-modern">
            <label>Anggota <span class="text-danger">*</span></label>
            <div class="input-group-modern">
              <input type="text" class="form-control-modern" name="anggota_id" id="anggota-search" 
                     placeholder="Ketik ID/Nama Anggota (AG001/Budi)" required>
              <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#anggotaModal">
                <i class="fa fa-search"></i>
              </button>
            </div>
            <small class="text-muted">Cari dengan ID atau nama anggota</small>
          </div>
          <div id="anggota-result">
            <div class="loading-state">
              <small class="text-muted">Mulai ketik untuk hasil pencarian...</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Buku Cart Section -->
      <div class="modern-card">
        <div class="card-header-modern">
          <h5><i class="fa fa-book"></i> Daftar Buku Dipinjam (<?= count(array_values(unserialize($this->session->userdata('cart') ?: serialize([])))); ?>)</h5>
        </div>
        <div class="card-body-modern">
          <div class="form-group-modern">
            <label>Cari Buku <span class="text-danger">*</span></label>
            <div class="input-group-modern">
              <input type="text" class="form-control-modern" id="buku-search" 
                     placeholder="ID Buku/Judul (BK001/Matematika)" autocomplete="off">
              <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#bukuModal">
                <i class="fa fa-list"></i>
              </button>
            </div>
            <small class="text-muted">Ketik ID buku atau judul untuk pencarian cepat</small>
          </div>
          
          <!-- Cart List -->
          <div id="cart-container">
            <?php 
              $cart = array_values(unserialize($this->session->userdata('cart') ?: serialize([])));
              if(empty($cart)): 
            ?>
            <div class="empty-cart-state text-center py-5">
              <i class="fa fa-shopping-cart fa-4x text-muted mb-3"></i>
              <h5>Belum ada buku dipilih</h5>
              <p class="text-muted">Cari dan tambahkan buku yang akan dipinjam</p>
            </div>
            <?php else: ?>
            <div class="cart-list">
              <?php $no=1; foreach($cart as $item): ?>
              <div class="cart-item d-flex align-items-center p-3 mb-2 bg-light rounded">
                <div class="flex-shrink-0 mr-3">
                  <i class="fa fa-book fa-2x text-primary"></i>
                </div>
                <div class="flex-grow-1">
                  <h6 class="mb-1"><?= $item['name']; ?></h6>
                  <small class="text-muted">ISBN: <?= $item['options']['isbn']; ?> | Tahun: <?= $item['options']['thn']; ?> | Penerbit: <?= $item['options']['penerbit']; ?></small>
                </div>
                <div class="flex-shrink-0">
                  <button class="btn btn-sm btn-outline-danger remove-cart" data-id="<?= $item['id']; ?>">
                    <i class="fa fa-trash"></i>
                  </button>
                </div>
              </div>
              <?php $no++; endforeach; ?>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="row">
        <div class="col-12 text-center mt-4">
          <button type="submit" class="btn btn-modern-success btn-lg mr-3" name="tambah" value="tambah" id="submitBtn" <?= empty($cart) ? 'disabled' : '' ?>>
            <i class="fa fa-save"></i> Simpan Peminjaman
          </button>
          <a href="<?= base_url('transaksi'); ?>" class="btn btn-modern-secondary btn-lg">
            <i class="fa fa-arrow-left"></i> Kembali
          </a>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Modals (simplified) -->
<div class="modal fade" id="anggotaModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fa fa-users"></i> Pilih Anggota</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>ID</th>
              <th>Nama</th>
              <th>Jenkel</th>
              <th>Telepon</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no=1; foreach($user as $isi){
              if($isi['level'] == 'Anggota'){
            ?>
            <tr>
              <td><?= $no;?></td>
              <td><?= $isi['anggota_id'];?></td>
              <td><?= $isi['nama'];?></td>
              <td><?= $isi['jenkel'];?></td>
              <td><?= $isi['telepon'];?></td>
              <td>
                <button class="btn btn-primary btn-sm" onclick="pilihAnggota('<?= $isi['anggota_id'];?>', '<?= $isi['nama'];?>')">
                  <i class="fa fa-check"></i> Pilih
                </button>
              </td>
            </tr>
            <?php $no++; }} ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="bukuModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fa fa-book"></i> Pilih Buku</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>No</th>
              <th>ID Buku</th>
              <th>Judul</th>
              <th>Pengarang</th>
              <th>Penerbit</th>
              <th>Tahun</th>
              <th>Stok</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no=1; foreach($buku->result() as $isi){ ?>
            <tr>
              <td><?= $no;?></td>
              <td><?= $isi->buku_id;?></td>
              <td><?= $isi->title;?></td>
              <td><?= $isi->pengarang;?></td>
              <td><?= $isi->penerbit;?></td>
              <td><?= $isi->thn_buku;?></td>
              <td><?= $isi->jml;?></td>
              <td>
                <button class="btn btn-success btn-sm" onclick="pilihBuku('<?= $isi->buku_id;?>', '<?= $isi->title;?>')">
                  <i class="fa fa-plus"></i> Tambah
                </button>
              </td>
            </tr>
            <?php $no++; } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<style>
/* Modern Form Styles */
.form-group-modern {
  margin-bottom: 1.5rem;
}
.form-group-modern label {
  font-weight: 600;
  margin-bottom: 0.5rem;
  display: block;
  color: #333;
}
.form-control-modern {
  border: 2px solid #e9ecef;
  border-radius: 8px;
  padding: 12px 16px;
  transition: all 0.3s;
  font-size: 14px;
}
.form-control-modern:focus {
  border-color: #667eea;
  box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
}
.input-group-modern {
  display: flex;
}
.input-group-modern .form-control-modern {
  border-radius: 8px 0 0 8px;
  border-right: none;
}
.input-group-modern .btn {
  border-radius: 0 8px 8px 0;
  border-left: none;
}
.empty-cart-state {
  border: 2px dashed #dee2e6;
  border-radius: 12px;
}
.cart-item {
  border-radius: 8px;
  transition: all 0.3s;
}
.cart-item:hover {
  background: #e3f2fd;
  transform: translateX(5px);
}
.btn-modern-success {
  background: linear-gradient(135deg, #28a745, #20c997);
  border: none;
  padding: 12px 30px;
  border-radius: 25px;
  color: white;
  font-weight: 600;
  box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}
.btn-modern-success:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
}
.btn-modern-success:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
.btn-modern-secondary {
  background: #6c757d;
  color: white;
  padding: 12px 30px;
  border-radius: 25px;
  text-decoration: none;
  font-weight: 500;
}
.btn-modern-secondary:hover {
  background: #5a6268;
  color: white;
}
.loading-state {
  min-height: 60px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #999;
}
@media (max-width: 768px) {
  .no-pinjam-badge {
    font-size: 14px;
  }
  .input-group-modern {
    flex-direction: column;
  }
  .input-group-modern .btn {
    border-radius: 8px;
    margin-top: 8px;
    border-left: 2px solid #e9ecef;
  }
}
</style>

<script>
// Live search & cart management
$(document).ready(function() {
  let cartCount = <?= count(array_values(unserialize($this->session->userdata('cart') ?: serialize([])))); ?>;

  // Anggota search
  $('#anggota-search').on('input', function() {
    let query = $(this).val();
    if(query.length >= 2) {
      $.post('<?= base_url("transaksi/result_nama"); ?>', {nama: query}, function(data) {
        $('#anggota-result').html(data);
      });
    }
  });

  // Buku search
  $('#buku-search').on('input', function() {
    let query = $(this).val();
    if(query.length >= 2) {
      $.post('<?= base_url("transaksi/search_buku"); ?>', {q: query}, function(data) {
        $('#cart-container').html(data);
      });
    }
  });

  // Remove from cart
  $(document).on('click', '.remove-cart', function() {
    let bukuId = $(this).data('id');
    $.post('<?= base_url("transaksi/del_cart"); ?>', {buku_id: bukuId}, function() {
      location.reload(); // Simple reload for demo
    });
  });

  // Enable/disable submit based on cart
  $('#bukuModal').on('hidden.bs.modal', function() {
    updateCartCount();
  });

  function updateCartCount() {
    cartCount = <?= count(array_values(unserialize($this->session->userdata('cart') ?: serialize([])))); ?>;
    $('#submitBtn').prop('disabled', cartCount === 0);
    $('.cart-title').text(`Daftar Buku Dipinjam (${cartCount})`);
  }

  // Function to select anggota from modal
  function pilihAnggota(id, nama) {
    $('#anggota-search').val(id + ' - ' + nama);
    $('#anggotaModal').modal('hide');
  }

  // Function to select buku from modal
  function pilihBuku(id, title) {
    $.ajax({
      type: "POST",
      url: "<?= base_url('transaksi/buku');?>",
      data: {kode_buku: id},
      success: function() {
        location.reload(); // Reload to update cart
      }
    });
  }
});
</script>
