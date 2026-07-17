<?php if(! defined('BASEPATH')) exit('No direct script acess allowed');?>

<!-- Hero -->
<div class="page-hero-section page-hero-tambah-pinjam">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="page-hero-content">
          <h1 class="page-hero-title">
            <i class="fa fa-plus-circle"></i> Tambah Peminjaman
          </h1>
          <p class="page-hero-subtitle">Catat transaksi peminjaman buku — pilih anggota dan buku seperti form tambah buku</p>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="page-content-section">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="modern-card">
          <div class="card-header-modern">
            <div class="card-title-modern">
              <i class="fa fa-edit"></i> Form Peminjaman
            </div>
            <div class="card-actions">
              <a href="<?= base_url('transaksi');?>" class="btn btn-modern-header-light">
                <i class="fa fa-arrow-left"></i> Kembali ke daftar
              </a>
            </div>
          </div>
          <div class="card-body-modern">
            <form action="<?= base_url('transaksi/prosespinjam');?>" method="POST" enctype="multipart/form-data">
              <div class="row">
                <div class="col-md-6">
                  <h3 class="form-section-title"><i class="fa fa-id-card"></i> Data transaksi</h3>
                  <div class="form-group-modern">
                    <label>No. Peminjaman</label>
                    <input type="text" name="nopinjam" value="<?= htmlspecialchars($nop);?>" readonly class="form-control-modern form-control-readonly">
                  </div>
                  <div class="form-group-modern">
                    <label>Tanggal peminjaman <span class="text-danger">*</span></label>
                    <input type="date" value="<?= date('Y-m-d');?>" name="tgl" class="form-control-modern" required>
                  </div>
                  <div class="form-group-modern">
                    <label>Anggota <span class="text-danger">*</span></label>
                    <div class="input-group-modern">
                      <input type="text" class="form-control-modern" required autocomplete="off" name="anggota_id" id="search-box" placeholder="Nama atau ID anggota (contoh: AG001)">
                      <a href="#" data-toggle="modal" data-target="#TableAnggota" class="btn-search-modal" title="Cari dari daftar">
                        <i class="fa fa-search"></i>
                      </a>
                    </div>
                  </div>
                  <div class="form-group-modern">
                    <label>Biodata anggota</label>
                    <div class="result-box-modern">
                      <div id="result_tunggu"><span class="hint-muted">Belum ada data — ketik ID/nama atau pilih dari daftar</span></div>
                      <div id="result"></div>
                    </div>
                  </div>
                  <div class="form-group-modern">
                    <label>Lama peminjaman (hari) <span class="text-danger">*</span></label>
                    <input type="number" required placeholder="Contoh: 7" name="lama" class="form-control-modern" min="1">
                  </div>
                </div>
                <div class="col-md-6">
                  <h3 class="form-section-title"><i class="fa fa-book"></i> Pinjam buku</h3>
                  <div class="form-group-modern">
                    <label>Kode / judul buku</label>
                    <div class="input-group-modern">
                      <input type="text" class="form-control-modern" autocomplete="off" name="buku_id" id="buku-search" placeholder="ID atau judul buku (contoh: BK001)">
                      <a href="#" data-toggle="modal" data-target="#TableBuku" class="btn-search-modal" title="Cari dari katalog">
                        <i class="fa fa-search"></i>
                      </a>
                    </div>
                    <small class="hint-muted" style="display:block;margin-top:8px;">Tips: ketik minimal 2 huruf judul untuk pencarian cepat.</small>
                  </div>
                  <div class="form-group-modern">
                    <label>Detail buku dipinjam</label>
                    <div class="result-box-modern result-box-buku">
                      <div id="result_tunggu_buku"><span class="hint-muted">Belum ada buku dipilih</span></div>
                      <div id="result_buku"></div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-actions form-actions-tambah-pinjam">
                <input type="hidden" name="tambah" value="tambah">
                <a href="<?= base_url('transaksi');?>" class="btn btn-modern-secondary">Batal</a>
                <button type="submit" class="btn btn-modern-success">
                  <i class="fa fa-check"></i> Simpan peminjaman
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Buku -->
<div class="modal fade" id="TableBuku">
  <div class="modal-dialog modal-wide-pinjam">
    <div class="modal-content modal-content-modern">
      <div class="modal-header modal-header-modern">
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><i class="fa fa-book"></i> Pilih buku dari katalog</h4>
      </div>
      <div class="modal-body fileSelection1 table-responsive-modern">
        <table id="example1" class="table table-modern table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>ISBN</th>
              <th>Judul</th>
              <th>Penerbit</th>
              <th>Tahun</th>
              <th>Stok</th>
              <th>Tgl masuk</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no=1;foreach($buku->result_array() as $isi){?>
            <tr>
              <td><?= $no;?></td>
              <td><?= htmlspecialchars($isi['isbn']);?></td>
              <td><?= htmlspecialchars($isi['title']);?></td>
              <td><?= htmlspecialchars($isi['penerbit']);?></td>
              <td><?= htmlspecialchars($isi['thn_buku']);?></td>
              <td><?= htmlspecialchars($isi['jml']);?></td>
              <td><?= htmlspecialchars($isi['tgl_masuk']);?></td>
              <td>
                <button type="button" class="btn btn-sm btn-primary" id="Select_File2" data_id="<?= htmlspecialchars($isi['buku_id']);?>">
                  <i class="fa fa-check"></i> Pilih
                </button>
                <a href="<?= base_url('data/bukudetail/'.$isi['id_buku']);?>" target="_blank" class="btn btn-sm btn-success">
                  <i class="fa fa-sign-in"></i> Detail
                </a>
              </td>
            </tr>
            <?php $no++;}?>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-modern-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
$(".fileSelection1 #Select_File2").click(function (e) {
  document.getElementsByName('buku_id')[0].value = $(this).attr("data_id");
  $('#TableBuku').modal('hide');
  $.ajax({
    type: "POST",
    url: "<?php echo base_url('transaksi/buku');?>",
    data:'kode_buku='+$(this).attr("data_id"),
    beforeSend: function(){
      $("#result_buku").html("");
      $("#result_tunggu_buku").html('<span class="text-loading">Memuat…</span>');
    },
    success: function(html){
      $("#result_buku").load("<?= base_url('transaksi/buku_list');?>");
      $("#result_tunggu_buku").html('');
    }
  });
});
$(document).on('click', '#Select_File2', function(e){
  document.getElementsByName('buku_id')[0].value = $(this).attr("data_id");
  $.ajax({
    type: "POST",
    url: "<?php echo base_url('transaksi/buku');?>",
    data:'kode_buku='+$(this).attr("data_id"),
    beforeSend: function(){
      $("#result_buku").html("");
      $("#result_tunggu_buku").html('<span class="text-loading">Memuat…</span>');
    },
    success: function(html){
      $("#result_buku").load("<?= base_url('transaksi/buku_list');?>");
      $("#result_tunggu_buku").html('');
    }
  });
});
$(document).ready(function(){
  $("#buku-search").keyup(function(){
    var val = $(this).val();
    $.ajax({
      type: "POST",
      url: "<?php echo base_url('transaksi/buku');?>",
      data:'kode_buku='+val,
      beforeSend: function(){
        $("#result_tunggu_buku").html('<span class="text-loading">Memuat…</span>');
      },
      success: function(html){
        $("#result_buku").load("<?= base_url('transaksi/buku_list');?>");
        $("#result_tunggu_buku").html('');
      }
    });
    if(val.length >= 2){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('transaksi/search_buku');?>",
        data:{q: val},
        success: function(html){
          $("#result_buku").html(html);
          $("#result_tunggu_buku").html('');
        }
      });
    }
  });
});
</script>

<!-- Modal Anggota -->
<div class="modal fade" id="TableAnggota">
  <div class="modal-dialog modal-lg">
    <div class="modal-content modal-content-modern">
      <div class="modal-header modal-header-modern">
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title"><i class="fa fa-users"></i> Pilih anggota</h4>
      </div>
      <div class="modal-body fileSelection1 table-responsive-modern">
        <table id="example3" class="table table-modern table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>ID</th>
              <th>Nama</th>
              <th>Jenkel</th>
              <th>Telepon</th>
              <th>Level</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no=1;foreach($user as $isi){
              if($isi['level'] == 'Anggota'){
            ?>
            <tr>
              <td><?= $no;?></td>
              <td><?= htmlspecialchars($isi['anggota_id']);?></td>
              <td><?= htmlspecialchars($isi['nama']);?></td>
              <td><?= htmlspecialchars($isi['jenkel']);?></td>
              <td><?= htmlspecialchars($isi['telepon']);?></td>
              <td><?= htmlspecialchars($isi['level']);?></td>
              <td>
                <button type="button" class="btn btn-sm btn-primary" id="Select_File1" data_id="<?= htmlspecialchars($isi['anggota_id']);?>">
                  <i class="fa fa-check"></i> Pilih
                </button>
              </td>
            </tr>
            <?php $no++;}}?>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-modern-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
$(".fileSelection1 #Select_File1").click(function (e) {
  document.getElementsByName('anggota_id')[0].value = $(this).attr("data_id");
  $('#TableAnggota').modal('hide');
  $.ajax({
    type: "POST",
    url: "<?php echo base_url('transaksi/result');?>",
    data:'kode_anggota='+$(this).attr("data_id"),
    beforeSend: function(){
      $("#result").html("");
      $("#result_tunggu").html('<span class="text-loading">Memuat…</span>');
    },
    success: function(html){
      $("#result").html(html);
      $("#result_tunggu").html('');
    }
  });
});
$(document).ready(function(){
  $("#search-box").keyup(function(){
    var val = $(this).val();
    $.ajax({
      type: "POST",
      url: "<?php echo base_url('transaksi/result');?>",
      data:'kode_anggota='+val,
      beforeSend: function(){
        $("#result").html("");
        $("#result_tunggu").html('<span class="text-loading">Memuat…</span>');
      },
      success: function(html){
        $("#result").html(html);
        $("#result_tunggu").html('');
      }
    });
    if(val.length >= 2){
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('transaksi/result_nama');?>",
        data:{nama: val},
        success: function(html){
          $("#result").html(html);
          $("#result_tunggu").html('');
        }
      });
    }
  });
});
</script>

<style>
/* Samakan nuansa dengan buku_view_petugas */
.page-hero-tambah-pinjam.page-hero-section {
  background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
  color: #fff;
  padding: 48px 0 56px;
  position: relative;
  overflow: hidden;
}
.page-hero-tambah-pinjam .page-hero-title { font-size: 36px; font-weight: 700; margin-bottom: 12px; }
.page-hero-tambah-pinjam .page-hero-title i { margin-right: 12px; opacity: 0.95; }
.page-hero-tambah-pinjam .page-hero-subtitle { font-size: 17px; opacity: 0.92; font-weight: 300; max-width: 720px; margin: 0 auto; }
.page-hero-tambah-pinjam .page-hero-content { text-align: center; position: relative; z-index: 1; }

.page-content-section {
  padding: 40px 0 60px;
  background: #f8f9fa;
  min-height: 50vh;
}
.modern-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.08);
  overflow: hidden;
}
.card-header-modern {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 18px 28px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 12px;
}
.card-title-modern { font-size: 22px; font-weight: 600; margin: 0; }
.card-title-modern i { margin-right: 10px; }
.card-body-modern { padding: 28px 30px 32px; }

.btn-modern-header-light {
  background: rgba(255,255,255,0.95);
  color: #5a67d8;
  padding: 10px 18px;
  border-radius: 8px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.25s;
  border: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}
.btn-modern-header-light:hover {
  color: #4c51bf;
  transform: translateY(-1px);
  box-shadow: 0 4px 14px rgba(0,0,0,0.15);
  text-decoration: none;
}

.form-section-title {
  font-size: 17px;
  font-weight: 700;
  color: #2d3748;
  margin: 0 0 20px;
  padding-bottom: 10px;
  border-bottom: 2px solid #e9ecef;
}
.form-section-title i {
  margin-right: 8px;
  color: #667eea;
}

.form-group-modern { margin-bottom: 18px; }
.form-group-modern label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #333;
  font-size: 14px;
}
.form-control-modern {
  width: 100%;
  padding: 12px 14px;
  border: 2px solid #e2e8f0;
  border-radius: 8px;
  font-size: 14px;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.form-control-modern:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
}
.form-control-readonly {
  background: #f7fafc;
  color: #4a5568;
}

.input-group-modern {
  display: flex;
  align-items: stretch;
  width: 100%;
}
.input-group-modern .form-control-modern {
  flex: 1;
  border-radius: 8px 0 0 8px;
  border-right: 0;
}
.btn-search-modal {
  display: flex;
  align-items: center;
  justify-content: center;
  min-width: 48px;
  padding: 0 16px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff !important;
  border-radius: 0 8px 8px 0;
  text-decoration: none !important;
  transition: opacity 0.2s, transform 0.2s;
}
.btn-search-modal:hover { opacity: 0.92; color: #fff; }

.result-box-modern {
  min-height: 72px;
  padding: 14px 16px;
  background: #f8f9fb;
  border: 2px dashed #e2e8f0;
  border-radius: 8px;
  font-size: 14px;
}
.result-box-buku { min-height: 120px; }
.hint-muted { color: #718096; font-size: 13px; }
.text-loading { color: #38a169; font-size: 13px; }

.form-actions-tambah-pinjam {
  margin-top: 28px;
  padding-top: 22px;
  border-top: 1px solid #edf2f7;
  display: flex;
  flex-wrap: wrap;
  justify-content: flex-end;
  gap: 12px;
}

.btn-modern-secondary {
  background: #718096;
  color: #fff !important;
  padding: 11px 22px;
  border-radius: 8px;
  font-weight: 600;
  border: none;
  text-decoration: none !important;
  display: inline-block;
}
.btn-modern-secondary:hover { background: #5a6778; color: #fff; }

.btn-modern-success {
  background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
  color: #fff;
  padding: 11px 24px;
  border-radius: 8px;
  font-weight: 600;
  border: none;
  cursor: pointer;
  transition: transform 0.2s, box-shadow 0.2s;
}
.btn-modern-success:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 18px rgba(17, 153, 142, 0.35);
  color: #fff;
}

.modal-wide-pinjam { width: 90%; max-width: 1100px; }
.modal-content-modern { border: none; border-radius: 12px; overflow: hidden; box-shadow: 0 12px 40px rgba(0,0,0,0.18); }
.modal-header-modern {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  border: none;
  padding: 16px 22px;
}
.modal-header-modern .close { color: #fff; opacity: 0.9; text-shadow: none; }
.modal-header-modern .modal-title { font-weight: 600; font-size: 18px; }

.table-modern {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}
.table-modern thead th {
  background: #f7fafc;
  padding: 12px 10px;
  font-weight: 600;
  color: #2d3748;
  border-bottom: 2px solid #e2e8f0;
}
.table-modern tbody td {
  padding: 10px;
  border-bottom: 1px solid #edf2f7;
  vertical-align: middle;
}

.text-danger { color: #e53e3e; }

@media (max-width: 767px) {
  .page-hero-tambah-pinjam .page-hero-title { font-size: 26px; }
  .card-body-modern { padding: 18px; }
  .form-actions-tambah-pinjam { justify-content: stretch; }
  .form-actions-tambah-pinjam .btn-modern-secondary,
  .form-actions-tambah-pinjam .btn-modern-success { width: 100%; text-align: center; }
}
</style>
