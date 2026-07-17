<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {
	function __construct(){
	 parent::__construct();
	 	//validasi jika user belum login
		$this->data['CI'] =& get_instance();
		$this->load->helper(array('form', 'url'));
		$this->load->model('M_Admin');
		$this->load->library(array('cart'));
		if($this->session->userdata('masuk_sistem_rekam') != TRUE){
			$url=base_url('login');
			redirect($url);
		}
	 }
	 


	public function index()
	{	
		$this->data['title_web'] = 'Data Pinjam Buku ';
		$this->data['idbo'] = $this->session->userdata('ses_id');
		
		if($this->session->userdata('level') == 'Anggota'){
			$this->data['pinjam'] = $this->db->query("SELECT DISTINCT `pinjam_id`, `anggota_id`, 
				`status`, `tgl_pinjam`, `lama_pinjam`, `tgl_balik`, `tgl_kembali` 
				FROM tbl_pinjam WHERE status IN ('Dipinjam', 'Menunggu Persetujuan', 'Menunggu Pengembalian')
				AND anggota_id = ? ORDER BY pinjam_id DESC", 
				array($this->session->userdata('anggota_id')));
		}else{
			$this->data['pinjam'] = $this->db->query("SELECT DISTINCT `pinjam_id`, `anggota_id`, 
				`status`, `tgl_pinjam`, `lama_pinjam`, `tgl_balik`, `tgl_kembali` 
				FROM tbl_pinjam WHERE status IN ('Dipinjam', 'Menunggu Persetujuan', 'Menunggu Pengembalian') ORDER BY pinjam_id DESC");
		}
		
		// Gunakan layout berbeda berdasarkan level user
		if($this->session->userdata('level') == 'Petugas') {
			$this->load->view('petugas_header_view',$this->data);
			$this->load->view('pinjam/pinjam_view_petugas',$this->data);
			$this->load->view('petugas_footer_view',$this->data);
		} else {
			$this->load->view('header_view',$this->data);
			$this->load->view('sidebar_view',$this->data);
			$this->load->view('pinjam/pinjam_view',$this->data);
			$this->load->view('footer_view',$this->data);
		}
	}

	public function riwayat()
	{	
		$this->data['title_web'] = 'Riwayat Peminjaman';
		$this->data['idbo'] = $this->session->userdata('ses_id');

		if($this->session->userdata('level') == 'Anggota'){
			$anggota_id = $this->session->userdata('anggota_id');
			// Data buku yang sedang dipinjam
			$this->data['pinjam_aktif'] = $this->db->query("SELECT DISTINCT `pinjam_id`, `anggota_id`, 
				`status`, `tgl_pinjam`, `lama_pinjam`, `tgl_balik`, `tgl_kembali` 
				FROM tbl_pinjam WHERE status IN ('Dipinjam', 'Menunggu Pengembalian') 
				AND anggota_id = ? ORDER BY pinjam_id DESC", 
				array($anggota_id));
			// Data buku yang sudah dikembalikan
			$this->data['pinjam_selesai'] = $this->db->query("SELECT DISTINCT `pinjam_id`, `anggota_id`, 
				`status`, `tgl_pinjam`, `lama_pinjam`, `tgl_balik`, `tgl_kembali` 
				FROM tbl_pinjam WHERE anggota_id = ? AND status = 'Di Kembalikan' 
				ORDER BY id_pinjam DESC",array($anggota_id));
		}else{
			// Untuk petugas, tampilkan semua
			$this->data['pinjam_aktif'] = $this->db->query("SELECT DISTINCT `pinjam_id`, `anggota_id`, 
				`status`, `tgl_pinjam`, `lama_pinjam`, `tgl_balik`, `tgl_kembali` 
				FROM tbl_pinjam WHERE status IN ('Dipinjam', 'Menunggu Pengembalian') ORDER BY pinjam_id DESC");
			$this->data['pinjam_selesai'] = $this->db->query("SELECT DISTINCT `pinjam_id`, `anggota_id`, 
				`status`, `tgl_pinjam`, `lama_pinjam`, `tgl_balik`, `tgl_kembali` 
				FROM tbl_pinjam WHERE status = 'Di Kembalikan' ORDER BY id_pinjam DESC");
		}
		
		// Gunakan layout berbeda berdasarkan level user
		if($this->session->userdata('level') == 'Anggota') {
			$this->load->view('student_header_view',$this->data);
			$this->load->view('pinjam/riwayat_view_student',$this->data);
			$this->load->view('student_footer_view',$this->data);
		} else {
			$this->load->view('header_view',$this->data);
			$this->load->view('sidebar_view',$this->data);
			$this->load->view('pinjam/riwayat_view',$this->data);
			$this->load->view('footer_view',$this->data);
		}
	}

	public function kembali()
	{	
		$this->data['title_web'] = 'Data Pengembalian Petugas';
		$this->data['idbo'] = $this->session->userdata('ses_id');

		if($this->session->userdata('level') == 'Anggota'){
			$this->data['pinjam'] = $this->db->query("SELECT DISTINCT `pinjam_id`, `anggota_id`, 
				`status`, `tgl_pinjam`, `lama_pinjam`, `tgl_balik`, `tgl_kembali` 
				FROM tbl_pinjam WHERE anggota_id = ? AND status = 'Di Kembalikan' 
				ORDER BY id_pinjam DESC",array($this->session->userdata('anggota_id')));
		}else{
			$this->data['pinjam'] = $this->db->query("SELECT DISTINCT `pinjam_id`, `anggota_id`, 
				`status`, `tgl_pinjam`, `lama_pinjam`, `tgl_balik`, `tgl_kembali` 
				FROM tbl_pinjam WHERE status = 'Di Kembalikan' ORDER BY id_pinjam DESC");
		}
		
		if($this->session->userdata('level') == 'Petugas') {
			$this->load->view('petugas_header_view',$this->data);
			$this->load->view('pinjam/kembali_view_petugas',$this->data);
			$this->load->view('petugas_footer_view',$this->data);
		} else {
			$this->load->view('header_view',$this->data);
			$this->load->view('sidebar_view',$this->data);
			$this->load->view('kembali/home',$this->data);
			$this->load->view('footer_view',$this->data);
		}
	}


	public function pinjam()
	{	

		$this->data['nop'] = $this->M_Admin->buat_kode('tbl_pinjam','PJ','id_pinjam','ORDER BY id_pinjam DESC LIMIT 1'); 
		$this->data['idbo'] = $this->session->userdata('ses_id');
        $this->data['user'] = $this->M_Admin->get_table('tbl_login');
		$this->data['buku'] =  $this->db->query("SELECT * FROM tbl_buku ORDER BY id_buku DESC");

		$this->data['title_web'] = 'Tambah Pinjam Buku ';

		$this->load->view('header_view',$this->data);
		$this->load->view('pinjam/tambah_view_petugas',$this->data);
		$this->load->view('footer_view',$this->data);
	}

	public function detailpinjam()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');		
		$id = $this->uri->segment('3');
		if($this->session->userdata('level') == 'Anggota'){
			$count = $this->db->get_where('tbl_pinjam',[
				'pinjam_id' => $id, 
				'anggota_id' => $this->session->userdata('anggota_id')
			])->num_rows();
			if($count > 0)
			{
				$this->data['pinjam'] = $this->db->query("SELECT DISTINCT `pinjam_id`, 
				`anggota_id`, `status`, 
				`tgl_pinjam`, `lama_pinjam`, 
				`tgl_balik`, `tgl_kembali` 
				FROM tbl_pinjam WHERE pinjam_id = ? 
				AND anggota_id =?", 
				array($id,$this->session->userdata('anggota_id')))->row();
			}else{
				echo '<script>alert("DETAIL TIDAK DITEMUKAN");window.location="'.base_url('transaksi/riwayat').'"</script>';
			}
		}else{
			$count = $this->M_Admin->CountTableId('tbl_pinjam','pinjam_id',$id);
			if($count > 0)
			{
				$this->data['pinjam'] = $this->db->query("SELECT DISTINCT `pinjam_id`, 
				`anggota_id`, `status`, 
				`tgl_pinjam`, `lama_pinjam`, 
				`tgl_balik`, `tgl_kembali` 
				FROM tbl_pinjam WHERE pinjam_id = '$id'")->row();
			}else{
				echo '<script>alert("DETAIL TIDAK DITEMUKAN");window.location="'.base_url('transaksi').'"</script>';
			}
		}
		$this->data['sidebar'] = 'kembali';
		$this->data['title_web'] = 'Detail Pinjam Buku ';
		
		// Gunakan layout berbeda berdasarkan level user
		if($this->session->userdata('level') == 'Anggota') {
			$this->load->view('student_header_view',$this->data);
			$this->load->view('pinjam/detail',$this->data);
			$this->load->view('student_footer_view',$this->data);
		} else {
			$this->load->view('header_view',$this->data);
			$this->load->view('sidebar_view',$this->data);
			$this->load->view('pinjam/detail',$this->data);
			$this->load->view('footer_view',$this->data);
		}
	}

	public function kembalipinjam()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');		
		$id = $this->uri->segment('3');
		$count = $this->M_Admin->CountTableId('tbl_pinjam','pinjam_id',$id);
		if($count > 0)
		{
			$this->data['pinjam'] = $this->db->query("SELECT DISTINCT `pinjam_id`, 
			`anggota_id`, `status`, 
			`tgl_pinjam`, `lama_pinjam`, 
			`tgl_balik`, `tgl_kembali` 
			FROM tbl_pinjam WHERE pinjam_id = '$id'")->row();
		}else{
			echo '<script>alert("DETAIL TIDAK DITEMUKAN");window.location="'.base_url('transaksi').'"</script>';
		}


		$this->data['title_web'] = 'Kembali Pinjam Buku ';
		$this->load->view('header_view',$this->data);
		$this->load->view('sidebar_view',$this->data);
		$this->load->view('pinjam/kembali',$this->data);
		$this->load->view('footer_view',$this->data);
	}

	public function prosespinjam()
	{
		$post = $this->input->post();

		if(!empty($post['tambah']))
		{

			$tgl = $post['tgl'];
			$tgl2 = date('Y-m-d', strtotime('+'.$post['lama'].' days', strtotime($tgl)));

			$hasil_cart = array_values(unserialize($this->session->userdata('cart')));
			foreach($hasil_cart as $isi)
			{
				$data[] = array(
					'pinjam_id'=>htmlentities($post['nopinjam']), 
					'anggota_id'=>htmlentities($post['anggota_id']), 
					'buku_id' => $isi['id'], 
					'status' => 'Dipinjam', 
					'tgl_pinjam' => htmlentities($post['tgl']), 
					'lama_pinjam' => htmlentities($post['lama']), 
					'tgl_balik'  => $tgl2, 
					'tgl_kembali'  => '0',
				);
			}
			$total_array = count($data);
			if($total_array != 0)
			{
				$this->db->insert_batch('tbl_pinjam',$data);

				$cart = array_values(unserialize($this->session->userdata('cart')));
				for ($i = 0; $i < count($cart); $i ++){
				  unset($cart[$i]);
				  // $this->session->unset_userdata($cart[$i]);
				  // $this->session->unset_userdata('cart');
				}
			}

			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-success">
			<p> Tambah Pinjam Buku Sukses !</p>
			</div></div>');
			redirect(base_url('transaksi')); 
		}

		if($this->input->get('pinjam_id'))
		{
			$this->M_Admin->delete_table('tbl_pinjam','pinjam_id',$this->input->get('pinjam_id'));
			$this->M_Admin->delete_table('tbl_denda','pinjam_id',$this->input->get('pinjam_id'));

			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-warning">
			<p>  Hapus Transaksi Pinjam Buku Sukses !</p>
			</div></div>');
			redirect(base_url('transaksi')); 
		}

		if($this->input->get('kembali'))
		{
			$id = $this->input->get('kembali');
			$pinjam = $this->db->query("SELECT  * FROM tbl_pinjam WHERE pinjam_id = '$id'");

			foreach($pinjam->result_array() as $isi){
				$pinjam_id = $isi['pinjam_id'];
				$denda = $this->db->query("SELECT * FROM tbl_denda WHERE pinjam_id = '$pinjam_id'");
				$jml = $this->db->query("SELECT * FROM tbl_pinjam WHERE pinjam_id = '$pinjam_id'")->num_rows();			
				if($denda->num_rows() > 0){
					$s = $denda->row();
					echo $s->denda;
				}else{
					$date1 = date('Ymd');
					$date2 = preg_replace('/[^0-9]/','',$isi['tgl_balik']);
					$diff = $date2 - $date1;
					if($diff >= 0 )
					{
						$harga_denda = 0;
						$lama_waktu = 0;
					}else{
						$dd = $this->M_Admin->get_tableid_edit('tbl_biaya_denda','stat','Aktif'); 
						$harga_denda_per_buku = (!empty($dd) && isset($dd->harga_denda)) ? $dd->harga_denda : 0;
						$harga_denda = $jml*($harga_denda_per_buku*abs($diff));
						$lama_waktu = abs($diff);
					}
				}
				
			}

			$data = array(
				'status' => 'Di Kembalikan', 
				'tgl_kembali'  => date('Y-m-d'),
			);

			$total_array = count($data);
			if($total_array != 0)
			{	
				$this->db->where('pinjam_id',$this->input->get('kembali'));
				$this->db->update('tbl_pinjam',$data);
			}

			$data_denda = array(
				'pinjam_id' => $this->input->get('kembali'), 
				'denda' => $harga_denda, 
				'lama_waktu'=>$lama_waktu, 
				'tgl_denda'=> date('Y-m-d'),
			);
			$this->db->insert('tbl_denda',$data_denda);

			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-success">
			<p> Pengembalian Pinjam Buku Sukses !</p>
			</div></div>');
			redirect(base_url('transaksi')); 

		}
	}

	public function denda()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');	

		$this->data['denda'] =  $this->db->query("SELECT * FROM tbl_biaya_denda ORDER BY id_biaya_denda DESC");

		if(!empty($this->input->get('id'))){
			$id = $this->input->get('id');
			$count = $this->M_Admin->CountTableId('tbl_biaya_denda','id_biaya_denda',$id);
			if($count > 0)
			{			
				$this->data['den'] = $this->db->query("SELECT *FROM tbl_biaya_denda WHERE id_biaya_denda='$id'")->row();
			}else{
				echo '<script>alert("KATEGORI TIDAK DITEMUKAN");window.location="'.base_url('transaksi/denda').'"</script>';
			}
		}

		$this->data['title_web'] = 'Data Denda Petugas';
		if($this->session->userdata('level') == 'Petugas') {
			$this->load->view('petugas_header_view',$this->data);
			$this->load->view('denda/denda_view_petugas',$this->data);
			$this->load->view('petugas_footer_view',$this->data);
		} else {
			$this->load->view('header_view',$this->data);
			$this->load->view('sidebar_view',$this->data);
			$this->load->view('denda/denda_view',$this->data);
			$this->load->view('footer_view',$this->data);
		}
	}

	public function dendaproses()
	{
		if(!empty($this->input->post('tambah')))
		{
			$post= htmlentities($this->input->post());
			$data = array(
				'harga_denda'=>htmlentities($post['harga']),
				'stat'=>'Tidak Aktif',
				'tgl_tetap' => date('Y-m-d')
			);

			$this->db->insert('tbl_biaya_denda', $data);
			
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-success">
			<p> Tambah  Harga Denda  Sukses !</p>
			</div></div>');
			redirect(base_url('transaksi/denda')); 
		}

		if(!empty($this->input->post('edit')))
		{
			$dd = $this->M_Admin->get_tableid('tbl_biaya_denda','stat','Aktif');
			foreach($dd as $isi)
			{
				$data1 = array(
					'stat'=>'Tidak Aktif',
				);
				$this->db->where('id_biaya_denda',$isi['id_biaya_denda']);
				$this->db->update('tbl_biaya_denda', $data1);
			}

			$post= $this->input->post();
			$data = array(
				'harga_denda'=>htmlentities($post['harga']),
				'stat'=>$post['status'],
				'tgl_tetap' => date('Y-m-d')
			);

			$this->db->where('id_biaya_denda',$post['edit']);
			$this->db->update('tbl_biaya_denda', $data);


			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-success">
			<p> Edit Harga Denda  Sukses !</p>
			</div></div>');
			redirect(base_url('transaksi/denda')); 	
		}

		if(!empty($this->input->get('denda_id')))
		{
			$this->db->where('id_biaya_denda',$this->input->get('denda_id'));
			$this->db->delete('tbl_biaya_denda');

			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-warning">
			<p> Hapus Harga Denda Sukses !</p>
			</div></div>');
			redirect(base_url('transaksi/denda')); 
		}
	}


	public function result()
    {	
		
		$user = $this->M_Admin->get_tableid_edit('tbl_login','anggota_id',$this->input->post('kode_anggota'));
		error_reporting(0);
		if($user->nama != null)
		{
			echo '<table class="table table-striped">
						<tr>
							<td>Nama Anggota</td>
							<td>:</td>
							<td>'.$user->nama.'</td>
						</tr>
						<tr>
							<td>Telepon</td>
							<td>:</td>
							<td>'.$user->telepon.'</td>
						</tr>
						<tr>
							<td>E-mail</td>
							<td>:</td>
							<td>'.$user->email.'</td>
						</tr>
						<tr>
							<td>Alamat</td>
							<td>:</td>
							<td>'.$user->alamat.'</td>
						</tr>
						<tr>
							<td>Level</td>
							<td>:</td>
							<td>'.$user->level.'</td>
						</tr>
					</table>';
		}else{
			echo 'Anggota Tidak Ditemukan !';
		}
        
	}

    // Pencarian anggota berdasarkan nama (tanpa perlu ID)
    public function result_nama()
    {
        $nama = $this->input->post('nama');
        if($nama === null) { echo 'Anggota Tidak Ditemukan !'; return; }

        $row = $this->db
            ->like('nama', $nama)
            ->where('level', 'Anggota')
            ->limit(1)
            ->get('tbl_login')
            ->row();

        if(!empty($row)){
            echo '<table class="table table-striped">
                        <tr>
                            <td>Nama Anggota</td>
                            <td>:</td>
                            <td>'.$row->nama.'</td>
                        </tr>
                        <tr>
                            <td>Telepon</td>
                            <td>:</td>
                            <td>'.$row->telepon.'</td>
                        </tr>
                        <tr>
                            <td>E-mail</td>
                            <td>:</td>
                            <td>'.$row->email.'</td>
                        </tr>
                        <tr>
                            <td>Alamat</td>
                            <td>:</td>
                            <td>'.$row->alamat.'</td>
                        </tr>
                        <tr>
                            <td>Level</td>
                            <td>:</td>
                            <td>'.$row->level.'</td>
                        </tr>
                    </table>';
            // set otomatis input anggota_id agar proses tetap konsisten
            echo '<script>document.getElementsByName("anggota_id")[0].value = '.json_encode($row->anggota_id).';</script>';
        }else{
            echo 'Anggota Tidak Ditemukan !';
        }
    }

	public function buku()
    {	
		$id = $this->input->post('kode_buku');
		$row = $this->db->query("SELECT * FROM tbl_buku WHERE buku_id ='$id'");
		
		if($row->num_rows() > 0)
		{
			$tes = $row->row();
			$item = array(
				'id'      => $id,
				'qty'     => 1,
                'price'   => '1000',
				'name'    => $tes->title,
				'options' => array('isbn' => $tes->isbn,'thn' => $tes->thn_buku,'penerbit' => $tes->penerbit)
			);
			if(!$this->session->has_userdata('cart')) {
				$cart = array($item);
				$this->session->set_userdata('cart', serialize($cart));
			} else {
				$index = $this->exists($id);
				$cart = array_values(unserialize($this->session->userdata('cart')));
				if($index == -1) {
					array_push($cart, $item);
					$this->session->set_userdata('cart', serialize($cart));
				} else {
					$cart[$index]['quantity']++;
					$this->session->set_userdata('cart', serialize($cart));
				}
			}
		}else{

		}
        
	}

    public function buku_list()
    {
        // Jika cart belum ada atau gagal dibaca, tampilkan kosong agar tidak warning
        $cartSerialized = $this->session->userdata('cart');
        if(empty($cartSerialized)){
            echo '<p style="color:red">* Belum Ada Hasil</p>';
            return;
        }
        $cart = @unserialize($cartSerialized);
        if(!is_array($cart)){
            echo '<p style="color:red">* Belum Ada Hasil</p>';
            return;
        }
    ?>
		<table class="table table-striped">
			<thead>
				<tr>
					<th>No</th>
					<th>Title</th>
					<th>Penerbit</th>
					<th>Tahun</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody>
            <?php $no=1;
                foreach(array_values($cart) as $items){?>
				<tr>
					<td><?= $no;?></td>
					<td><?= $items['name'];?></td>
					<td><?= $items['options']['penerbit'];?></td>
					<td><?= $items['options']['thn'];?></td>
					<td style="width:17%">
					<a href="javascript:void(0)" class="btn btn-danger btn-sm delete-cart-item" data-id="<?= $items['id'];?>">
						<i class="fa fa-trash"></i></a>
					</td>
				</tr>
			<?php $no++;}?>
			</tbody>
		</table>
        <?php foreach(array_values($cart) as $items){?>
			<input type="hidden" value="<?= $items['id'];?>" name="idbuku[]">
		<?php }?>
		<div id="tampil"></div>
		<script>
			$(document).ready(function(){
				$(document).off('click', '.delete-cart-item').on('click', '.delete-cart-item', function(e){
					e.preventDefault();
					var bukuId = $(this).data('id');
					var btn = $(this);
					
					if(confirm('Yakin ingin menghapus buku ini dari daftar pinjam?')){
						$.ajax({
							type: "POST",
							url: "<?php echo base_url('transaksi/del_cart');?>",
							data: {'buku_id': bukuId},
							beforeSend: function(){
								btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');
							},
							success: function(response){
								$("#result_buku").load("<?= base_url('transaksi/buku_list');?>");
							},
							error: function(){
								alert('Terjadi kesalahan saat menghapus buku');
								btn.prop('disabled', false).html('<i class="fa fa-trash"></i>');
							}
						});
					}
				});
			});
		</script>
	<?php
	}

    public function del_cart()
    {
        error_reporting(0);
        $id = $this->input->post('buku_id');
        
        if(empty($id)){
            // Jika cart kosong, reload view
            echo '<script>$("#result_buku").load("'.base_url('transaksi/buku_list').'");</script>';
            return;
        }
        
        $cartSerialized = $this->session->userdata('cart');
        if(empty($cartSerialized)){
            // Jika cart kosong, reload view
            echo '<script>$("#result_buku").load("'.base_url('transaksi/buku_list').'");</script>';
            return;
        }
        
        $cart = @unserialize($cartSerialized);
        if(!is_array($cart)){
            $this->session->unset_userdata('cart');
            echo '<script>$("#result_buku").load("'.base_url('transaksi/buku_list').'");</script>';
            return;
        }
        
        $index = $this->exists($id);
        if($index > -1){
            $cart = array_values($cart);
            unset($cart[$index]);
            $cart = array_values($cart); // Re-index array
            if(empty($cart)){
                $this->session->unset_userdata('cart');
            } else {
                $this->session->set_userdata('cart', serialize($cart));
            }
        }
        
        // Reload view setelah hapus
        echo '<script>$("#result_buku").load("'.base_url('transaksi/buku_list').'");</script>';
    }

    // Pencarian buku berdasarkan judul (menampilkan daftar pilih)
    public function search_buku()
    {
        $q = $this->input->post('q');
        if($q === null){ echo '<p style="color:red">* Belum Ada Hasil</p>'; return; }

        $result = $this->db->like('title', $q)->limit(10)->get('tbl_buku')->result_array();
        if(empty($result)){
            echo '<p style="color:red">* Belum Ada Hasil</p>';
            return;
        }

        echo '<table class="table table-bordered table-striped">'
            .'\n<thead><tr><th>No</th><th>ISBN</th><th>Title</th><th>Penerbit</th><th>Tahun</th><th>Stok</th><th>Aksi</th></tr></thead><tbody>';
        $no = 1;
        foreach($result as $isi){
            echo '<tr>'
                .'<td>'.$no.'</td>'
                .'<td>'.$isi['isbn'].'</td>'
                .'<td>'.$isi['title'].'</td>'
                .'<td>'.$isi['penerbit'].'</td>'
                .'<td>'.$isi['thn_buku'].'</td>'
                .'<td>'.$isi['jml'].'</td>'
                .'<td style="width:17%">'
                .'<button class="btn btn-primary" id="Select_File2" data_id="'.$isi['buku_id'].'"><i class="fa fa-check"></i> Pilih</button>'
                .'</td>'
                .'</tr>';
            $no++;
        }
        echo '</tbody></table>';
    }

    private function exists($id)
    {
        $cartSerialized = $this->session->userdata('cart');
        $cart = @unserialize($cartSerialized);
        if(!is_array($cart)) return -1;
        $cart = array_values($cart);
        for ($i = 0; $i < count($cart); $i ++) {
            // item disimpan dengan key 'id'
            if (isset($cart[$i]['id']) && $cart[$i]['id'] == $id) {
                return $i;
            }
        }
        return -1;
    }

	public function approvepinjam()
	{
		// Hanya untuk petugas
		if($this->session->userdata('level') != 'Petugas'){
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-danger">
			<p> Anda tidak memiliki akses untuk fungsi ini !</p>
			</div></div>');
			redirect(base_url('transaksi'));
			return;
		}

		$pinjam_id = $this->input->get('pinjam_id');
		if(empty($pinjam_id)){
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-danger">
			<p> ID Peminjaman tidak valid !</p>
			</div></div>');
			redirect(base_url('transaksi'));
			return;
		}

		// Cek apakah pinjaman ada dan statusnya "Menunggu Persetujuan"
		$cek_pinjam = $this->db->query("SELECT * FROM tbl_pinjam WHERE pinjam_id = ? AND status = 'Menunggu Persetujuan'", 
			array($pinjam_id))->num_rows();
		
		if($cek_pinjam == 0){
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-danger">
			<p> Peminjaman tidak ditemukan atau sudah diproses !</p>
			</div></div>');
			redirect(base_url('transaksi'));
			return;
		}

		// Cek stok buku sebelum approve
		$buku_pinjam = $this->db->query("
			SELECT buku_id, COUNT(*) as jumlah 
			FROM tbl_pinjam 
			WHERE pinjam_id = ? 
			GROUP BY buku_id
		", array($pinjam_id))->result_array();

		foreach($buku_pinjam as $bp){
			$buku = $this->db->query("SELECT jml FROM tbl_buku WHERE buku_id = ?", array($bp['buku_id']))->row();
			$total_stok = isset($buku->jml) ? (int)$buku->jml : 0;
			
			$sedang_dipinjam = $this->db->query("
				SELECT COUNT(*) as total 
				FROM tbl_pinjam 
				WHERE buku_id = ? AND status IN ('Dipinjam', 'Menunggu Persetujuan') AND pinjam_id != ?
			", array($bp['buku_id'], $pinjam_id))->row()->total;
			
			$tersedia = $total_stok - $sedang_dipinjam;
			
			if($tersedia < $bp['jumlah']){
				$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-danger">
				<p> Stok buku tidak mencukupi untuk peminjaman ini !</p>
				</div></div>');
				redirect(base_url('transaksi'));
				return;
			}
		}

		// Update status menjadi "Dipinjam"
		$data = array(
			'status' => 'Dipinjam'
		);

		$this->db->where('pinjam_id', $pinjam_id);
		$this->db->where('status', 'Menunggu Persetujuan');
		$this->db->update('tbl_pinjam', $data);

		if($this->db->affected_rows() > 0){
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-success">
			<p> Peminjaman berhasil disetujui !</p>
			</div></div>');
		} else {
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-danger">
			<p> Gagal menyetujui peminjaman !</p>
			</div></div>');
		}

		redirect(base_url('transaksi'));
	}

	public function tolakpinjam()
	{
		// Hanya untuk petugas
		if($this->session->userdata('level') != 'Petugas'){
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-danger">
			<p> Anda tidak memiliki akses untuk fungsi ini !</p>
			</div></div>');
			redirect(base_url('transaksi'));
			return;
		}

		$pinjam_id = $this->input->get('pinjam_id');
		if(empty($pinjam_id)){
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-danger">
			<p> ID Peminjaman tidak valid !</p>
			</div></div>');
			redirect(base_url('transaksi'));
			return;
		}

		// Cek apakah pinjaman ada dan statusnya "Menunggu Persetujuan"
		$cek_pinjam = $this->db->query("SELECT * FROM tbl_pinjam WHERE pinjam_id = ? AND status = 'Menunggu Persetujuan'", 
			array($pinjam_id))->num_rows();
		
		if($cek_pinjam == 0){
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-danger">
			<p> Peminjaman tidak ditemukan atau sudah diproses !</p>
			</div></div>');
			redirect(base_url('transaksi'));
			return;
		}

		// Hapus peminjaman yang ditolak
		$this->M_Admin->delete_table('tbl_pinjam','pinjam_id',$pinjam_id);

		if($this->db->affected_rows() > 0){
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-warning">
			<p> Peminjaman berhasil ditolak dan dihapus !</p>
			</div></div>');
		} else {
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-danger">
			<p> Gagal menolak peminjaman !</p>
			</div></div>');
		}

		redirect(base_url('transaksi'));
	}

	public function minta_kembali()
	{
		// Hanya untuk anggota
		if($this->session->userdata('level') != 'Anggota'){
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-danger">
			<p> Anda tidak memiliki akses untuk fungsi ini !</p>
			</div></div>');
			redirect(base_url('transaksi/riwayat'));
			return;
		}

		$pinjam_id = $this->uri->segment('3');
		if(empty($pinjam_id)){
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-danger">
			<p> ID Peminjaman tidak valid !</p>
			</div></div>');
			redirect(base_url('transaksi/riwayat'));
			return;
		}

		$anggota_id = $this->session->userdata('anggota_id');

		// Cek apakah pinjaman ada dan statusnya "Dipinjam"
		$cek_pinjam = $this->db->query("SELECT * FROM tbl_pinjam WHERE pinjam_id = ? AND anggota_id = ? AND status = 'Dipinjam'", 
			array($pinjam_id, $anggota_id))->num_rows();
		
		if($cek_pinjam == 0){
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-danger">
			<p> Peminjaman tidak ditemukan atau status tidak sesuai !</p>
			</div></div>');
			redirect(base_url('transaksi/riwayat'));
			return;
		}

		// Update status menjadi "Menunggu Pengembalian"
		$data = array(
			'status' => 'Menunggu Pengembalian'
		);

		$this->db->where('pinjam_id', $pinjam_id);
		$this->db->where('anggota_id', $anggota_id);
		$this->db->where('status', 'Dipinjam');
		$this->db->update('tbl_pinjam', $data);

		if($this->db->affected_rows() > 0){
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-success">
			<p> Permintaan pengembalian buku berhasil diajukan. Silakan tunggu persetujuan petugas.</p>
			</div></div>');
		} else {
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-danger">
			<p> Gagal mengajukan pengembalian buku !</p>
			</div></div>');
		}

		redirect(base_url('transaksi/riwayat'));
	}

}
