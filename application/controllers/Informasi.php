<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Informasi extends CI_Controller {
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
	
	public function tata_tertib()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$this->data['title_web'] = 'Tata Tertib Perpustakaan';
		
		// Gunakan layout berbeda berdasarkan level user
		if($this->session->userdata('level') == 'Anggota') {
			$this->load->view('student_header_view',$this->data);
			$this->load->view('informasi/tata_tertib_view',$this->data);
			$this->load->view('student_footer_view',$this->data);
		} else {
			// Untuk level lain, redirect ke dashboard
			redirect(base_url('dashboard'));
		}
	}
	
	public function sanksi()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		$this->data['title_web'] = 'Sanksi Perpustakaan';
		
		// Gunakan layout berbeda berdasarkan level user
		if($this->session->userdata('level') == 'Anggota') {
			$this->load->view('student_header_view',$this->data);
			$this->load->view('informasi/sanksi_view',$this->data);
			$this->load->view('student_footer_view',$this->data);
		} else {
			// Untuk level lain, redirect ke dashboard
			redirect(base_url('dashboard'));
		}
	}
}

