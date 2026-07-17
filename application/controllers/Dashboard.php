<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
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
		$this->data['title_web'] = 'Dashboard ';
		$this->data['count_pengguna']=$this->db->query("SELECT * FROM tbl_login")->num_rows();
		$this->data['count_buku']=$this->db->query("SELECT * FROM tbl_buku")->num_rows();
		$this->data['count_pinjam']=$this->db->query("SELECT * FROM tbl_pinjam WHERE status IN ('Dipinjam', 'Menunggu Pengembalian')")->num_rows();
		$this->data['count_kembali']=$this->db->query("SELECT * FROM tbl_pinjam WHERE status = 'Di Kembalikan'")->num_rows();
		
		$level = $this->session->userdata('level');
		if($level == 'Anggota'){
			$anggotaId = $this->session->userdata('anggota_id');
			$this->data['title_web'] = 'Dashboard Siswa';
			$this->data['profil_siswa'] = $this->M_Admin->get_tableid_edit('tbl_login','anggota_id',$anggotaId);
			
			$this->data['total_pinjam_saya'] = $this->db
				->where('anggota_id',$anggotaId)
				->from('tbl_pinjam')
				->count_all_results();
				
			$this->data['pinjam_aktif_saya'] = $this->db
				->where('anggota_id',$anggotaId)
				->where_in('status', array('Dipinjam', 'Menunggu Pengembalian'))
				->from('tbl_pinjam')
				->count_all_results();
				
			$this->data['pinjam_selesai_saya'] = $this->db
				->where('anggota_id',$anggotaId)
				->where('status','Di Kembalikan')
				->from('tbl_pinjam')
				->count_all_results();
			
			$denda = $this->db->select_sum('denda','total_denda')
				->from('tbl_denda d')
				->join('tbl_pinjam p','p.pinjam_id = d.pinjam_id','left')
				->where('p.anggota_id',$anggotaId)
				->get()->row();
			$this->data['total_denda_saya'] = !empty($denda->total_denda) ? (float)$denda->total_denda : 0;
			
			$this->data['pinjaman_aktif'] = $this->db->query("
				SELECT DISTINCT pinjam_id, tgl_pinjam, tgl_balik, lama_pinjam, status
				FROM tbl_pinjam 
				WHERE anggota_id = ? AND status IN ('Dipinjam', 'Menunggu Pengembalian')
				ORDER BY tgl_balik ASC
				LIMIT 5
			", array($anggotaId))->result_array();
			
			$this->data['riwayat_pinjam'] = $this->db->query("
				SELECT DISTINCT pinjam_id, tgl_pinjam, tgl_balik, tgl_kembali, status
				FROM tbl_pinjam 
				WHERE anggota_id = ?
				ORDER BY tgl_pinjam DESC
				LIMIT 6
			", array($anggotaId))->result_array();
			
			$this->data['kategori_favorit'] = $this->db->query("
				SELECT IFNULL(k.nama_kategori,'Tidak Diketahui') AS nama_kategori, COUNT(*) as total
				FROM tbl_pinjam p
				LEFT JOIN tbl_buku b ON p.buku_id = b.buku_id
				LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori
				WHERE p.anggota_id = ?
				GROUP BY nama_kategori
				ORDER BY total DESC
				LIMIT 5
			", array($anggotaId))->result_array();
			
			$this->data['rekomendasi_buku'] = $this->db->query("
				SELECT 
					b.id_buku, 
					b.buku_id, 
					b.title, 
					b.pengarang, 
					b.sampul, 
					COALESCE(b.jml, 0) as jml,
					COALESCE(k.nama_kategori, 'Umum') as nama_kategori,
					COALESCE(COUNT(DISTINCT p.id_pinjam), 0) as total_pinjam,
					COALESCE(SUM(CASE WHEN p.status IN ('Dipinjam', 'Menunggu Persetujuan') THEN 1 ELSE 0 END), 0) as sedang_dipinjam
				FROM tbl_buku b
				LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori
				LEFT JOIN tbl_pinjam p ON p.buku_id = b.buku_id
				WHERE b.title IS NOT NULL AND TRIM(b.title) != ''
				GROUP BY b.id_buku, b.buku_id, b.title, b.pengarang, b.sampul, b.jml, k.nama_kategori
				ORDER BY total_pinjam DESC, b.tgl_masuk DESC
			")->result_array();
			
			// Top 3 Peminjam Terbanyak
			$this->data['top_peminjam'] = $this->db->query("
				SELECT 
					l.anggota_id,
					l.nama,
					l.jenkel,
					l.foto,
					COUNT(p.id_pinjam) as total_pinjam
				FROM tbl_login l
				JOIN tbl_pinjam p ON l.anggota_id = p.anggota_id
				WHERE l.level = 'Anggota'
				GROUP BY l.anggota_id, l.nama, l.jenkel, l.foto
				ORDER BY total_pinjam DESC
				LIMIT 3
			")->result_array();
			
			// Statistik Perpustakaan
			$this->data['total_anggota'] = $this->db->where('level','Anggota')->from('tbl_login')->count_all_results();
			$this->data['total_buku'] = $this->db->from('tbl_buku')->count_all_results();
			$this->data['total_eksemplar'] = $this->db->select_sum('jml','total')->from('tbl_buku')->get()->row()->total;
			$this->data['total_eksemplar'] = !empty($this->data['total_eksemplar']) ? (int)$this->data['total_eksemplar'] : 0;
		}elseif($level == 'Petugas'){
			$this->data['title_web'] = 'Dashboard Petugas';
			
			$overdueList = $this->db->query("
				SELECT DISTINCT p.pinjam_id, p.anggota_id, l.nama, l.telepon, p.tgl_pinjam, p.tgl_balik
				FROM tbl_pinjam p
				LEFT JOIN tbl_login l ON p.anggota_id = l.anggota_id
				WHERE p.status IN ('Dipinjam', 'Menunggu Pengembalian') 
				AND p.tgl_balik < ?
				ORDER BY p.tgl_balik ASC
			", array(date('Y-m-d')))->result_array();
			$this->data['overdue_list'] = $overdueList;
			$this->data['total_terlambat'] = !empty($overdueList) ? count($overdueList) : 0;
			
			$today = $this->db->query("
				SELECT COUNT(DISTINCT pinjam_id) as total 
				FROM tbl_pinjam 
				WHERE DATE(tgl_pinjam) = ?", array(date('Y-m-d')))->row();
			$this->data['pinjam_hari_ini'] = !empty($today->total) ? (int)$today->total : 0;
			
			$this->data['recent_pinjam'] = $this->db->query("
				SELECT DISTINCT p.pinjam_id, l.nama, p.tgl_pinjam, p.tgl_balik, p.status
				FROM tbl_pinjam p
				LEFT JOIN tbl_login l ON p.anggota_id = l.anggota_id
				ORDER BY p.tgl_pinjam DESC
				LIMIT 6
			")->result_array();
			
			$this->data['popular_books'] = $this->db->query("
				SELECT b.buku_id, b.title, b.pengarang, IFNULL(k.nama_kategori,'Umum') as nama_kategori,
					COUNT(p.id_pinjam) as total_pinjam
				FROM tbl_buku b
				LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori
				LEFT JOIN tbl_pinjam p ON p.buku_id = b.buku_id
				GROUP BY b.buku_id, b.title, b.pengarang, k.nama_kategori
				ORDER BY total_pinjam DESC, b.tgl_masuk DESC
				LIMIT 5
			")->result_array();
			
			$this->data['total_buku_dipinjam'] = $this->db->query("
				SELECT IFNULL(SUM(jml),0) as total FROM tbl_buku
			")->row()->total;
			
			// Statistik Perpustakaan
			$this->data['total_anggota'] = $this->db->where('level','Anggota')->from('tbl_login')->count_all_results();
			$this->data['total_buku'] = $this->db->from('tbl_buku')->count_all_results();
			$this->data['total_eksemplar'] = $this->db->select_sum('jml','total')->from('tbl_buku')->get()->row()->total;
			$this->data['total_eksemplar'] = !empty($this->data['total_eksemplar']) ? (int)$this->data['total_eksemplar'] : 0;
			
			// Top 3 Peminjam Terbanyak
			$this->data['top_peminjam'] = $this->db->query("
				SELECT 
					l.anggota_id,
					l.nama,
					l.foto,
					COUNT(DISTINCT p.id_pinjam) as total_pinjam
				FROM tbl_login l
				LEFT JOIN tbl_pinjam p ON l.anggota_id = p.anggota_id
				WHERE l.level = 'Anggota'
				GROUP BY l.anggota_id, l.nama, l.foto
				ORDER BY total_pinjam DESC
				LIMIT 3
			")->result_array();
		}elseif($level == 'Kepala Sekolah'){
			$this->data['title_web'] = 'Dashboard Kepala Sekolah';
			
			$this->data['total_anggota'] = $this->db->where('level','Anggota')->from('tbl_login')->count_all_results();
			$this->data['total_petugas'] = $this->db->where('level','Petugas')->from('tbl_login')->count_all_results();
			$this->data['count_buku'] = $this->db->query("SELECT * FROM tbl_buku")->num_rows();
			$this->data['count_pinjam'] = $this->db->query("SELECT * FROM tbl_pinjam WHERE status IN ('Dipinjam', 'Menunggu Pengembalian')")->num_rows();
			$this->data['count_kembali'] = $this->db->query("SELECT * FROM tbl_pinjam WHERE status = 'Di Kembalikan'")->num_rows();
			
			$this->data['pinjam_bulan_ini'] = $this->db->query("
				SELECT COUNT(DISTINCT pinjam_id) as total
				FROM tbl_pinjam
				WHERE MONTH(tgl_pinjam) = ? AND YEAR(tgl_pinjam) = ?
			", array(date('m'),date('Y')))->row()->total;
			$this->data['buku_baru'] = $this->db->query("
				SELECT COUNT(*) as total FROM tbl_buku
				WHERE MONTH(tgl_masuk) = ? AND YEAR(tgl_masuk) = ?
			", array(date('m'),date('Y')))->row()->total;
			
			$this->data['pinjam_trend'] = $this->db->query("
				SELECT DATE_FORMAT(tgl_pinjam,'%M') as bulan, COUNT(DISTINCT pinjam_id) as total
				FROM tbl_pinjam
				WHERE tgl_pinjam >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
				GROUP BY YEAR(tgl_pinjam), MONTH(tgl_pinjam)
				ORDER BY tgl_pinjam ASC
			")->result_array();
			
			$this->data['kategori_populer'] = $this->db->query("
				SELECT k.nama_kategori, COUNT(p.id_pinjam) as total
				FROM tbl_pinjam p
				LEFT JOIN tbl_buku b ON p.buku_id = b.buku_id
				LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori
				GROUP BY k.nama_kategori
				ORDER BY total DESC
				LIMIT 5
			")->result_array();
			
			$this->data['leaderboard_top'] = $this->db->query("
				SELECT l.anggota_id, l.nama, COUNT(p.id_pinjam) as total_pinjam
				FROM tbl_login l
				LEFT JOIN tbl_pinjam p ON l.anggota_id = p.anggota_id
				WHERE l.level = 'Anggota'
				GROUP BY l.anggota_id, l.nama
				ORDER BY total_pinjam DESC
				LIMIT 5
			")->result_array();
		}
		
		// Gunakan layout yang berbeda berdasarkan level user
		if($level == 'Anggota') {
			// Layout baru untuk siswa (tanpa sidebar, dengan top navigation)
			$this->load->view('student_header_view',$this->data);
			$this->load->view('dashboard_user_view',$this->data);
			$this->load->view('student_footer_view',$this->data);
		} elseif($level == 'Petugas') {
			// Layout baru untuk petugas (tanpa sidebar, dengan top navigation)
			$this->load->view('petugas_header_view',$this->data);
			$this->load->view('dashboard_petugas_view',$this->data);
			$this->load->view('petugas_footer_view',$this->data);
		} elseif($level == 'Kepala Sekolah') {
			// Layout baru untuk Kepala Sekolah (tanpa sidebar, dengan top navigation)
			$this->load->view('kepsek_header_view',$this->data);
			$this->load->view('dashboard_kepsek_view',$this->data);
			$this->load->view('kepsek_footer_view',$this->data);
		} else {
			// Layout lama untuk level lainnya
			$this->load->view('header_view',$this->data);
			$this->load->view('sidebar_view',$this->data);
			$this->load->view('dashboard_view',$this->data);
			$this->load->view('footer_view',$this->data);
		}
	}

	public function ajukanpinjam()
	{
		// Hanya untuk anggota
		if($this->session->userdata('level') != 'Anggota'){
			$response = array(
				'status' => 'error',
				'message' => 'Anda tidak memiliki akses untuk fungsi ini.'
			);
			header('Content-Type: application/json');
			echo json_encode($response);
			return;
		}

		if($this->input->method() != 'post'){
			$response = array(
				'status' => 'error',
				'message' => 'Method tidak valid.'
			);
			header('Content-Type: application/json');
			echo json_encode($response);
			return;
		}

		$post = $this->input->post();
		$buku_id = htmlentities($post['buku_id']);
		$id_buku = htmlentities($post['id_buku']);
		$tgl_pinjam = htmlentities($post['tgl_pinjam']);
		$lama_pinjam = htmlentities($post['lama_pinjam']);
		$anggota_id = $this->session->userdata('anggota_id');

		// Validasi input
		if(empty($buku_id) || empty($tgl_pinjam) || empty($lama_pinjam) || empty($anggota_id)){
			$response = array(
				'status' => 'error',
				'message' => 'Data tidak lengkap.'
			);
			header('Content-Type: application/json');
			echo json_encode($response);
			return;
		}

		// Cek apakah buku ada
		$cek_buku = $this->db->query("SELECT * FROM tbl_buku WHERE buku_id = ? AND id_buku = ?", 
			array($buku_id, $id_buku))->num_rows();
		
		if($cek_buku == 0){
			$response = array(
				'status' => 'error',
				'message' => 'Buku tidak ditemukan.'
			);
			header('Content-Type: application/json');
			echo json_encode($response);
			return;
		}

		// Cek stok tersedia
		$buku = $this->db->query("SELECT jml FROM tbl_buku WHERE buku_id = ?", array($buku_id))->row();
		$total_stok = isset($buku->jml) ? (int)$buku->jml : 0;
		
		$sedang_dipinjam = $this->db->query("
			SELECT COUNT(*) as total 
			FROM tbl_pinjam 
			WHERE buku_id = ? AND status IN ('Dipinjam', 'Menunggu Persetujuan')
		", array($buku_id))->row()->total;
		
		$tersedia = $total_stok - $sedang_dipinjam;
		
		if($tersedia <= 0){
			$response = array(
				'status' => 'error',
				'message' => 'Buku sedang tidak tersedia untuk dipinjam.'
			);
			header('Content-Type: application/json');
			echo json_encode($response);
			return;
		}

		// Generate pinjam_id
		$pinjam_id = $this->M_Admin->buat_kode('tbl_pinjam','PJ','id_pinjam','ORDER BY id_pinjam DESC LIMIT 1');
		
		// Hitung tanggal kembali
		$tgl_balik = date('Y-m-d', strtotime('+'.$lama_pinjam.' days', strtotime($tgl_pinjam)));

		// Insert data pinjam dengan status "Menunggu Persetujuan"
		$data = array(
			'pinjam_id' => $pinjam_id,
			'anggota_id' => $anggota_id,
			'buku_id' => $buku_id,
			'status' => 'Menunggu Persetujuan',
			'tgl_pinjam' => $tgl_pinjam,
			'lama_pinjam' => $lama_pinjam,
			'tgl_balik' => $tgl_balik,
			'tgl_kembali' => '0'
		);

		$this->db->insert('tbl_pinjam', $data);

		if($this->db->affected_rows() > 0){
			$response = array(
				'status' => 'success',
				'message' => 'Peminjaman berhasil diajukan. Silakan tunggu persetujuan dari petugas.'
			);
		} else {
			$response = array(
				'status' => 'error',
				'message' => 'Gagal mengajukan peminjaman. Silakan coba lagi.'
			);
		}

		header('Content-Type: application/json');
		echo json_encode($response);
	}
	
	// Method untuk mendapatkan jumlah notifikasi via AJAX
	public function get_notification_count()
	{
		if($this->session->userdata('level') == 'Petugas') {
			$pending_count = $this->db->query("
				SELECT COUNT(DISTINCT pinjam_id) as total
				FROM tbl_pinjam
				WHERE status IN ('Menunggu Persetujuan', 'Menunggu Pengembalian')
			")->row()->total;
			
			header('Content-Type: application/json');
			echo json_encode(array('count' => (int)$pending_count));
		} else {
			header('Content-Type: application/json');
			echo json_encode(array('count' => 0));
		}
	}

}
