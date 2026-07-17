<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Leaderboard extends CI_Controller {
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
		
		// Query untuk mendapatkan data peminjam terbanyak dengan poin
		$this->data['leaderboard'] = $this->db->query("
			SELECT 
				l.anggota_id,
				l.nama,
				l.jenkel,
				l.telepon,
				COUNT(p.id_pinjam) as total_pinjam,
				(COUNT(p.id_pinjam) * 10) as total_poin
			FROM tbl_login l
			LEFT JOIN tbl_pinjam p ON l.anggota_id = p.anggota_id
			WHERE l.level = 'Anggota'
			GROUP BY l.anggota_id, l.nama, l.jenkel, l.telepon
			ORDER BY total_pinjam DESC
			LIMIT 10
		")->result_array();
		
        $this->data['title_web'] = 'Leaderboard Peminjam Terbanyak';
        
        // Gunakan layout berbeda berdasarkan level user
        if($this->session->userdata('level') == 'Anggota') {
            $this->load->view('student_header_view',$this->data);
            $this->load->view('leaderboard/leaderboard_siswa_view',$this->data);
            $this->load->view('student_footer_view',$this->data);
        } elseif($this->session->userdata('level') == 'Petugas') {
            $this->load->view('petugas_header_view',$this->data);
            $this->load->view('leaderboard/leaderboard_petugas_view',$this->data);
            $this->load->view('petugas_footer_view',$this->data);
        } elseif($this->session->userdata('level') == 'Kepala Sekolah') {
            $this->load->view('kepsek_header_view',$this->data);
            $this->load->view('leaderboard/leaderboard_kepsek_view',$this->data);
            $this->load->view('kepsek_footer_view',$this->data);
        } else {
            $this->load->view('header_view',$this->data);
            $this->load->view('sidebar_view',$this->data);
            $this->load->view('leaderboard/leaderboard_view',$this->data);
            $this->load->view('footer_view',$this->data);
        }
	}
} 