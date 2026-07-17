<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data extends CI_Controller {
	function __construct(){
	 parent::__construct();
	 	//validasi jika user belum login
     $this->data['CI'] =& get_instance();
     $this->load->helper(array('form', 'url'));
     $this->load->model('M_Admin');
		if($this->session->userdata('masuk_sistem_rekam') != TRUE){
				$url=base_url('login');
				redirect($url);
		}
	}

	public function index()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$this->data['buku'] =  $this->db->query("SELECT * FROM tbl_buku ORDER BY id_buku DESC");
        $this->data['title_web'] = 'Data Buku';
        
        // Ambil data kategori dan rak untuk form tambah buku (jika petugas)
        if($this->session->userdata('level') == 'Petugas') {
            $this->data['kats'] = $this->db->query("SELECT * FROM tbl_kategori ORDER BY id_kategori DESC")->result_array();
            $this->data['rakbuku'] = $this->db->query("SELECT * FROM tbl_rak ORDER BY id_rak DESC")->result_array();
        }
        
        // Untuk anggota, ambil data kategori dan buku populer
        if($this->session->userdata('level') == 'Anggota') {
            // Ambil semua kategori
            $this->data['kategori_list'] = $this->db->query("SELECT * FROM tbl_kategori ORDER BY nama_kategori ASC")->result_array();
            
            // Ambil buku populer (buku yang sering dipinjam)
            $this->data['buku_populer'] = $this->db->query("
                SELECT 
                    b.id_buku,
                    b.buku_id,
                    b.title,
                    b.pengarang,
                    b.sampul,
                    b.penerbit,
                    b.isbn,
                    b.thn_buku,
                    IFNULL(k.nama_kategori, 'Umum') as nama_kategori,
                    COUNT(p.id_pinjam) as total_pinjam
                FROM tbl_buku b
                LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori
                LEFT JOIN tbl_pinjam p ON p.buku_id = b.buku_id
                WHERE b.title IS NOT NULL AND TRIM(b.title) != ''
                GROUP BY b.id_buku, b.buku_id, b.title, b.pengarang, b.sampul, b.penerbit, b.isbn, b.thn_buku, k.nama_kategori
                ORDER BY total_pinjam DESC, b.tgl_masuk DESC
                LIMIT 6
            ")->result_array();
        }
        
        // Gunakan layout berbeda berdasarkan level user
        if($this->session->userdata('level') == 'Anggota') {
            $this->load->view('student_header_view',$this->data);
            $this->load->view('buku/buku_view_student',$this->data);
            $this->load->view('student_footer_view',$this->data);
        } elseif($this->session->userdata('level') == 'Petugas') {
            $this->load->view('petugas_header_view',$this->data);
            $this->load->view('buku/buku_view_petugas',$this->data);
            $this->load->view('petugas_footer_view',$this->data);
        } else {
            $this->load->view('header_view',$this->data);
            $this->load->view('sidebar_view',$this->data);
            $this->load->view('buku/buku_view',$this->data);
            $this->load->view('footer_view',$this->data);
        }
	}

	public function bukudetail()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$count = $this->M_Admin->CountTableId('tbl_buku','id_buku',$this->uri->segment('3'));
		if($count > 0)
		{
			$this->data['buku'] = $this->M_Admin->get_tableid_edit('tbl_buku','id_buku',$this->uri->segment('3'));
			$this->data['kats'] =  $this->db->query("SELECT * FROM tbl_kategori ORDER BY id_kategori DESC")->result_array();
			$this->data['rakbuku'] =  $this->db->query("SELECT * FROM tbl_rak ORDER BY id_rak DESC")->result_array();

		}else{
			echo '<script>alert("BUKU TIDAK DITEMUKAN");window.location="'.base_url('data').'"</script>';
		}

		$this->data['title_web'] = 'Data Buku Detail';
        
        // Gunakan layout berbeda berdasarkan level user
        if($this->session->userdata('level') == 'Anggota') {
            $this->load->view('student_header_view',$this->data);
            $this->load->view('buku/detail',$this->data);
            $this->load->view('student_footer_view',$this->data);
        } else {
            $this->load->view('header_view',$this->data);
            $this->load->view('sidebar_view',$this->data);
            $this->load->view('buku/detail',$this->data);
            $this->load->view('footer_view',$this->data);
        }
	}

	public function bukuedit()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$count = $this->M_Admin->CountTableId('tbl_buku','id_buku',$this->uri->segment('3'));
		if($count > 0)
		{
			
			$this->data['buku'] = $this->M_Admin->get_tableid_edit('tbl_buku','id_buku',$this->uri->segment('3'));
	   
			$this->data['kats'] =  $this->db->query("SELECT * FROM tbl_kategori ORDER BY id_kategori DESC")->result_array();
			$this->data['rakbuku'] =  $this->db->query("SELECT * FROM tbl_rak ORDER BY id_rak DESC")->result_array();

		}else{
			echo '<script>alert("BUKU TIDAK DITEMUKAN");window.location="'.base_url('data').'"</script>';
		}

		$this->data['title_web'] = 'Data Buku Edit';
		
		// Gunakan layout berbeda berdasarkan level user
		if($this->session->userdata('level') == 'Petugas') {
			$this->load->view('petugas_header_view',$this->data);
			$this->load->view('buku/buku_view_petugas',$this->data);
			$this->load->view('petugas_footer_view',$this->data);
		} else {
			$this->load->view('header_view',$this->data);
			$this->load->view('sidebar_view',$this->data);
			$this->load->view('buku/edit_view',$this->data);
			$this->load->view('footer_view',$this->data);
		}
	}
	
	// Method untuk mendapatkan data buku via AJAX
	public function get_buku_data()
	{
		$id_buku = $this->input->get('id_buku');
		if(!empty($id_buku)) {
			$buku = $this->M_Admin->get_tableid_edit('tbl_buku','id_buku',$id_buku);
			if($buku) {
				// Get kategori name
				$kategori = $this->db->query("SELECT nama_kategori FROM tbl_kategori WHERE id_kategori = ?", array($buku->id_kategori))->row();
				$rak = $this->db->query("SELECT nama_rak FROM tbl_rak WHERE id_rak = ?", array($buku->id_rak))->row();
				
				header('Content-Type: application/json');
				echo json_encode(array(
					'success' => true,
					'data' => array(
						'id_buku' => $buku->id_buku,
						'buku_id' => $buku->buku_id,
						'id_kategori' => $buku->id_kategori,
						'nama_kategori' => !empty($kategori) ? $kategori->nama_kategori : '',
						'id_rak' => $buku->id_rak,
						'nama_rak' => !empty($rak) ? $rak->nama_rak : '',
						'isbn' => $buku->isbn,
						'title' => $buku->title,
						'pengarang' => $buku->pengarang,
						'penerbit' => $buku->penerbit,
						'thn_buku' => $buku->thn_buku,
						'jml' => $buku->jml,
						'sampul' => $buku->sampul,
						'lampiran' => $buku->lampiran,
						'isi' => $buku->isi
					)
				));
			} else {
				header('Content-Type: application/json');
				echo json_encode(array('success' => false, 'message' => 'Buku tidak ditemukan'));
			}
		} else {
			header('Content-Type: application/json');
			echo json_encode(array('success' => false, 'message' => 'ID buku tidak valid'));
		}
	}

	public function bukutambah()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');

		$this->data['kats'] =  $this->db->query("SELECT * FROM tbl_kategori ORDER BY id_kategori DESC")->result_array();
		$this->data['rakbuku'] =  $this->db->query("SELECT * FROM tbl_rak ORDER BY id_rak DESC")->result_array();


        $this->data['title_web'] = 'Tambah Buku';
        $this->load->view('header_view',$this->data);
        $this->load->view('sidebar_view',$this->data);
        $this->load->view('buku/tambah_view',$this->data);
        $this->load->view('footer_view',$this->data);
	}


	public function prosesbuku()
	{
		if(!empty($this->input->get('buku_id')))
		{
        
			$buku = $this->M_Admin->get_tableid_edit('tbl_buku','id_buku',htmlentities($this->input->get('buku_id')));
			
			$sampul = './assets_style/image/buku/'.$buku->sampul;
			if(file_exists($sampul))
			{
				unlink($sampul);
			}
			
			$lampiran = './assets_style/image/buku/'.$buku->lampiran;
			if(file_exists($lampiran))
			{
				unlink($lampiran);
			}
			
			$this->M_Admin->delete_table('tbl_buku','id_buku',$this->input->get('buku_id'));
			
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-warning">
			<p> Berhasil Hapus Buku !</p>
			</div></div>');
			redirect(base_url('data'));  
		}
		if(!empty($this->input->post('tambah')))
		{

			$post= $this->input->post();
			// setting konfigurasi upload
			$config['upload_path'] = './assets_style/image/buku/';
			$config['allowed_types'] = 'gif|jpg|jpeg|png|pdf|doc'; 
			$config['encrypt_name'] = TRUE; //nama yang terupload nantinya
			// load library upload
			$this->load->library('upload',$config);
			$buku_id = $this->M_Admin->buat_kode('tbl_buku','BK','id_buku','ORDER BY id_buku DESC LIMIT 1'); 

			// upload gambar 1
			if(!empty($_FILES['gambar']['name'] && $_FILES['lampiran']['name']))
			{

				$this->upload->initialize($config);

				if ($this->upload->do_upload('gambar')) {
					$this->upload->data();
					$file1 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}

				// script uplaod file kedua
				if ($this->upload->do_upload('lampiran')) {
					$this->upload->data();
					$file2 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}
				$data = array(
					'buku_id'=>$buku_id,
					'id_kategori'=>htmlentities($post['kategori']), 
					'id_rak' => htmlentities($post['rak']), 
					'isbn' => htmlentities($post['isbn']), 
                    'sampul' => $file1['upload_data']['file_name'],
                    'lampiran' => $file2['upload_data']['file_name'],
					'title'  => htmlentities($post['title']), 
					'pengarang'=> htmlentities($post['pengarang']), 
					'penerbit'=> htmlentities($post['penerbit']),  
					'thn_buku' => htmlentities($post['thn']), 
					'isi' => $this->input->post('ket'), 
					'jml'=> htmlentities($post['jml']),  
					'tgl_masuk' => date('Y-m-d H:i:s')
				);

				

			}elseif(!empty($_FILES['gambar']['name'])){
				$this->upload->initialize($config);

				if ($this->upload->do_upload('gambar')) {
					$this->upload->data();
					$file1 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}
				$data = array(
					'buku_id'=>$buku_id,
					'id_kategori'=>htmlentities($post['kategori']), 
					'id_rak' => htmlentities($post['rak']), 
					'isbn' => htmlentities($post['isbn']), 
                    'sampul' => $file1['upload_data']['file_name'],
                    'lampiran' => '0',
					'title'  => htmlentities($post['title']), 
					'pengarang'=> htmlentities($post['pengarang']), 
					'penerbit'=> htmlentities($post['penerbit']),  
					'thn_buku' => htmlentities($post['thn']), 
					'isi' => $this->input->post('ket'), 
					'jml'=> htmlentities($post['jml']),  
					'tgl_masuk' => date('Y-m-d H:i:s')
				);

			}elseif(!empty($_FILES['lampiran']['name'])){

				$this->upload->initialize($config);

				// script uplaod file kedua
				if ($this->upload->do_upload('lampiran')) {
					$this->upload->data();
					$file2 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}

				// script uplaod file kedua
				$this->upload->do_upload('lampiran');
				$file2 = array('upload_data' => $this->upload->data());
				$data = array(
					'buku_id'=>$buku_id,
					'id_kategori'=>htmlentities($post['kategori']), 
					'id_rak' => htmlentities($post['rak']), 
					'isbn' => htmlentities($post['isbn']), 
                    'sampul' => '0',
                    'lampiran' => $file2['upload_data']['file_name'],
					'title'  => htmlentities($post['title']), 
					'pengarang'=> htmlentities($post['pengarang']), 
					'penerbit'=> htmlentities($post['penerbit']),  
					'thn_buku' => htmlentities($post['thn']), 
					'isi' => $this->input->post('ket'), 
					'jml'=> htmlentities($post['jml']),  
					'tgl_masuk' => date('Y-m-d H:i:s')
				);

				
			}else{
				$data = array(
					'buku_id'=>$buku_id,
					'id_kategori'=>htmlentities($post['kategori']), 
					'id_rak' => htmlentities($post['rak']), 
					'isbn' => htmlentities($post['isbn']), 
                    'sampul' => '0',
                    'lampiran' => '0',
					'title'  => htmlentities($post['title']), 
					'pengarang'=> htmlentities($post['pengarang']), 
					'penerbit'=> htmlentities($post['penerbit']),    
					'thn_buku' => htmlentities($post['thn']), 
					'isi' => $this->input->post('ket'), 
					'jml'=> htmlentities($post['jml']),  
					'tgl_masuk' => date('Y-m-d H:i:s')
				);
			}

			$this->db->insert('tbl_buku', $data);

			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-success">
			<p> Tambah Buku Sukses !</p>
			</div></div>');
			redirect(base_url('data')); 
		}

		if(!empty($this->input->post('edit')))
		{
			$post= $this->input->post();
			// setting konfigurasi upload
			$config['upload_path'] = './assets_style/image/buku/';
			$config['allowed_types'] = 'gif|jpg|jpeg|png'; 
			$config['encrypt_name'] = TRUE; //nama yang terupload nantinya
			// load library upload
        	$this->load->library('upload',$config);
			// upload gambar 1
			if(!empty($_FILES['gambar']['name'] && $_FILES['lampiran']['name']))
			{

				$this->upload->initialize($config);

				if ($this->upload->do_upload('gambar')) {
					$this->upload->data();
					$file1 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}

				// script uplaod file kedua
				if ($this->upload->do_upload('lampiran')) {
					$this->upload->data();
					$file2 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}

				$gambar = './assets_style/image/buku/'.htmlentities($post['gmbr']);
				if(file_exists($gambar))
				{
					unlink($gambar);
				}

				$lampiran = './assets_style/image/buku/'.htmlentities($post['lamp']);
				if(file_exists($lampiran))
				{
					unlink($lampiran);
				}

				$data = array(
					'id_kategori'=>htmlentities($post['kategori']), 
					'id_rak' => htmlentities($post['rak']), 
					'isbn' => htmlentities($post['isbn']), 
                    'sampul' => $file1['upload_data']['file_name'],
                    'lampiran' => $file2['upload_data']['file_name'],
					'title'  => htmlentities($post['title']),
					'pengarang'=> htmlentities($post['pengarang']), 
					'penerbit'=> htmlentities($post['penerbit']),  
					'thn_buku' => htmlentities($post['thn']), 
					'isi' => $this->input->post('ket'), 
					'jml'=> htmlentities($post['jml']),  
					'tgl_masuk' => date('Y-m-d H:i:s')
				);

				

			}elseif(!empty($_FILES['gambar']['name'])){
				$this->upload->initialize($config);

				if ($this->upload->do_upload('gambar')) {
					$this->upload->data();
					$file1 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}


				$gambar = './assets_style/image/buku/'.htmlentities($post['gmbr']);
				if(file_exists($gambar))
				{
					unlink($gambar);
				}

				$data = array(
					'id_kategori'=>htmlentities($post['kategori']), 
					'id_rak' => htmlentities($post['rak']), 
					'isbn' => htmlentities($post['isbn']), 
                    'sampul' => $file1['upload_data']['file_name'],
					'title'  => htmlentities($post['title']),
					'pengarang'=> htmlentities($post['pengarang']), 
					'penerbit'=> htmlentities($post['penerbit']),  
					'thn_buku' => htmlentities($post['thn']), 
					'isi' => $this->input->post('ket'), 
					'jml'=> htmlentities($post['jml']),  
					'tgl_masuk' => date('Y-m-d H:i:s')
				);

			}elseif(!empty($_FILES['lampiran']['name'])){

				$this->upload->initialize($config);

				// script uplaod file kedua
				if ($this->upload->do_upload('lampiran')) {
					$this->upload->data();
					$file2 = array('upload_data' => $this->upload->data());
				} else {
					return false;
				}

				$lampiran = './assets_style/image/buku/'.htmlentities($post['lamp']);
				if(file_exists($lampiran))
				{
					unlink($lampiran);
				}

				// script uplaod file kedua
				$this->upload->do_upload('lampiran');
				$file2 = array('upload_data' => $this->upload->data());

				$data = array(
					'id_kategori'=>htmlentities($post['kategori']), 
					'id_rak' => htmlentities($post['rak']), 
					'isbn' => htmlentities($post['isbn']), 
                    'lampiran' => $file2['upload_data']['file_name'],
					'title'  => htmlentities($post['title']),
					'pengarang'=> htmlentities($post['pengarang']), 
					'penerbit'=> htmlentities($post['penerbit']),  
					'thn_buku' => htmlentities($post['thn']), 
					'isi' => $this->input->post('ket'), 
					'jml'=> htmlentities($post['jml']),  
					'tgl_masuk' => date('Y-m-d H:i:s')
				);

				
			}else{
				$data = array(
					'id_kategori'=>htmlentities($post['kategori']), 
					'id_rak' => htmlentities($post['rak']), 
					'isbn' => htmlentities($post['isbn']), 
					'title'  => htmlentities($post['title']), 
					'pengarang'=> htmlentities($post['pengarang']), 
					'penerbit'=> htmlentities($post['penerbit']),    
					'thn_buku' => htmlentities($post['thn']), 
					'isi' => $this->input->post('ket'), 
					'jml'=> htmlentities($post['jml']),  
					'tgl_masuk' => date('Y-m-d H:i:s')
				);
			}

			$this->db->where('id_buku',htmlentities($post['edit']));
			$this->db->update('tbl_buku', $data);

			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-success">
			<p> Edit Buku Sukses !</p>
			</div></div>');
			redirect(base_url('data')); 
		}
		
	}

	public function kategori()
	{
		
        $this->data['idbo'] = $this->session->userdata('ses_id');
		$this->data['kategori'] =  $this->db->query("SELECT * FROM tbl_kategori ORDER BY id_kategori DESC");

		if(!empty($this->input->get('id'))){
			$id = $this->input->get('id');
			$count = $this->M_Admin->CountTableId('tbl_kategori','id_kategori',$id);
			if($count > 0)
			{			
				$this->data['kat'] = $this->db->query("SELECT *FROM tbl_kategori WHERE id_kategori='$id'")->row();
			}else{
				echo '<script>alert("KATEGORI TIDAK DITEMUKAN");window.location="'.base_url('data/kategori').'"</script>';
			}
		}

        $this->data['title_web'] = 'Data Kategori ';
        
        // Gunakan layout berbeda berdasarkan level user
        if($this->session->userdata('level') == 'Petugas') {
            $this->load->view('petugas_header_view',$this->data);
            $this->load->view('kategori/kat_view_petugas',$this->data);
            $this->load->view('petugas_footer_view',$this->data);
        } else {
            $this->load->view('header_view',$this->data);
            $this->load->view('sidebar_view',$this->data);
            $this->load->view('kategori/kat_view',$this->data);
            $this->load->view('footer_view',$this->data);
        }
	}

	public function katproses()
	{
		if(!empty($this->input->post('tambah')))
		{
			$post= $this->input->post();
			$data = array(
				'nama_kategori'=>htmlentities($post['kategori']),
			);

			$this->db->insert('tbl_kategori', $data);

			
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-success">
			<p> Tambah Kategori Sukses !</p>
			</div></div>');
			redirect(base_url('data/kategori'));  
		}

		if(!empty($this->input->post('edit')))
		{
			$post= $this->input->post();
			$data = array(
				'nama_kategori'=>htmlentities($post['kategori']),
			);
			$this->db->where('id_kategori',htmlentities($post['edit']));
			$this->db->update('tbl_kategori', $data);


			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-success">
			<p> Edit Kategori Sukses !</p>
			</div></div>');
			redirect(base_url('data/kategori')); 		
		}

		if(!empty($this->input->get('kat_id')))
		{
			$this->db->where('id_kategori',$this->input->get('kat_id'));
			$this->db->delete('tbl_kategori');

			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-warning">
			<p> Hapus Kategori Sukses !</p>
			</div></div>');
			redirect(base_url('data/kategori')); 
		}
	}

	public function rak()
	{
		
        $this->data['idbo'] = $this->session->userdata('ses_id');
		$this->data['rakbuku'] =  $this->db->query("SELECT * FROM tbl_rak ORDER BY id_rak DESC");

		if(!empty($this->input->get('id'))){
			$id = $this->input->get('id');
			$count = $this->M_Admin->CountTableId('tbl_rak','id_rak',$id);
			if($count > 0)
			{	
				$this->data['rak'] = $this->db->query("SELECT *FROM tbl_rak WHERE id_rak='$id'")->row();
			}else{
				echo '<script>alert("KATEGORI TIDAK DITEMUKAN");window.location="'.base_url('data/rak').'"</script>';
			}
		}

        $this->data['title_web'] = 'Data Rak Buku ';
        
        // Gunakan layout berbeda berdasarkan level user
        if($this->session->userdata('level') == 'Petugas') {
            $this->load->view('petugas_header_view',$this->data);
            $this->load->view('rak/rak_view_petugas',$this->data);
            $this->load->view('petugas_footer_view',$this->data);
        } else {
            $this->load->view('header_view',$this->data);
            $this->load->view('sidebar_view',$this->data);
            $this->load->view('rak/rak_view',$this->data);
            $this->load->view('footer_view',$this->data);
        }
	}

	public function rakdetail()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$rak_id = $this->input->get('rak_id');
		
		if(!empty($rak_id)){
			$count = $this->M_Admin->CountTableId('tbl_rak','id_rak',$rak_id);
			if($count > 0)
			{
				$this->data['rak'] = $this->db->query("SELECT * FROM tbl_rak WHERE id_rak='$rak_id'")->row();
				$query_buku = $this->db->query("SELECT b.id_buku, b.buku_id, b.isbn, b.title, b.pengarang, b.penerbit, b.thn_buku, b.jml, b.sampul, b.tgl_masuk, k.nama_kategori 
					FROM tbl_buku b 
					LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori 
					WHERE b.id_rak='$rak_id' 
					ORDER BY b.id_buku DESC");
				$this->data['buku'] = $query_buku->result_array();
			}else{
				echo '<script>alert("RAK TIDAK DITEMUKAN");window.location="'.base_url('data/rak').'"</script>';
				exit;
			}
		}else{
			echo '<script>alert("RAK ID TIDAK VALID");window.location="'.base_url('data/rak').'"</script>';
			exit;
		}

        $this->data['title_web'] = 'Detail Buku di Rak - Petugas';
        if($this->session->userdata('level') == 'Petugas') {
            $this->load->view('petugas_header_view',$this->data);
            $this->load->view('rak/rak_detail_petugas',$this->data);
            $this->load->view('petugas_footer_view',$this->data);
        } else {
            $this->load->view('header_view',$this->data);
            $this->load->view('sidebar_view',$this->data);
            $this->load->view('rak/rak_detail',$this->data);
            $this->load->view('footer_view',$this->data);
        }
	}

	public function rakproses()
	{
		if(!empty($this->input->post('tambah')))
		{
			$post= $this->input->post();
			$data = array(
				'nama_rak'=>htmlentities($post['rak']),
			);

			$this->db->insert('tbl_rak', $data);

			
			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-success">
			<p> Tambah Rak Buku Sukses !</p>
			</div></div>');
			redirect(base_url('data/rak'));  
		}

		if(!empty($this->input->post('edit')))
		{
			$post= $this->input->post();
			$data = array(
				'nama_rak'=>htmlentities($post['rak']),
			);
			$this->db->where('id_rak',htmlentities($post['edit']));
			$this->db->update('tbl_rak', $data);


			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-success">
			<p> Edit Rak Sukses !</p>
			</div></div>');
			redirect(base_url('data/rak')); 		
		}

		if(!empty($this->input->get('rak_id')))
		{
			$this->db->where('id_rak',$this->input->get('rak_id'));
			$this->db->delete('tbl_rak');

			$this->session->set_flashdata('pesan','<div id="notifikasi"><div class="alert alert-warning">
			<p> Hapus Rak Buku Sukses !</p>
			</div></div>');
			redirect(base_url('data/rak')); 
		}
	}
}
