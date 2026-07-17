<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('url');
		$this->load->database();
	}

	public function index() {
		$data['title_web'] = 'Perpustakaan SMPN 3 Raja Desa | Beranda';
		
		$data['count_buku'] = $this->db->count_all('tbl_buku');
		$data['count_pinjam'] = $this->db->count_all('tbl_pinjam');
		$data['count_pengguna'] = $this->db->count_all('tbl_login');

		// Ambil data petugas
		$data['petugas'] = $this->db->query("SELECT * FROM tbl_login WHERE level = 'Petugas' OR level = 'Administrator' ORDER BY id_login ASC")->result_array();

		// Ambil 3 Anggota Teraktif
		$data['anggota_teraktif'] = $this->db->query("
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

		$this->load->view('landing_view', $data);
	}
}
?>
