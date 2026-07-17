<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
	function __construct(){
	 parent::__construct();
        $this->load->helper(array('form', 'url'));
	 }

	public function index()
	{
		$this->data['title_web'] = 'Login | Sistem Informasi Perpustakaan';
		$this->load->view('login_view',$this->data);
	}

    public function auth()
    {
        $user = htmlspecialchars($this->input->post('user',TRUE),ENT_QUOTES);
        $pass = htmlspecialchars($this->input->post('pass',TRUE),ENT_QUOTES);
        // auth
        $proses_login = $this->db->query("SELECT * FROM tbl_login WHERE user='$user' AND pass = md5('$pass')");
        $row = $proses_login->num_rows();
        if($row > 0)
        {
            $hasil_login = $proses_login->row_array();

            // create session
            $this->session->set_userdata('masuk_sistem_rekam',TRUE);
            $this->session->set_userdata('level',$hasil_login['level']);
            $this->session->set_userdata('ses_id',$hasil_login['id_login']);
            $this->session->set_userdata('anggota_id',$hasil_login['anggota_id']);

            echo '<script>window.location="'.base_url().'dashboard";</script>';
        }else{

            echo '<script>alert("Login Gagal, Periksa Kembali Username dan Password Anda");
            window.location="'.base_url().'"</script>';
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        echo '<script>window.location="'.base_url().'";</script>';
    }

    public function reset_password()
    {
        if($this->input->method() != 'post'){
            $response = array(
                'status' => 'error',
                'message' => 'Method tidak valid.'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
            return;
        }

        $user = htmlspecialchars($this->input->post('user', TRUE), ENT_QUOTES);
        $email = htmlspecialchars($this->input->post('email', TRUE), ENT_QUOTES);
        $new_pass = $this->input->post('new_pass', TRUE);
        $conf_pass = $this->input->post('conf_pass', TRUE);

        if(empty($user) || empty($email) || empty($new_pass) || empty($conf_pass)){
            $response = array(
                'status' => 'error',
                'message' => 'Semua kolom wajib diisi.'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
            return;
        }

        if($new_pass !== $conf_pass){
            $response = array(
                'status' => 'error',
                'message' => 'Konfirmasi kata sandi tidak cocok.'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
            return;
        }

        // Cek kecocokan ID Anggota dan Email
        $query = $this->db->query("SELECT * FROM tbl_login WHERE user = ? AND email = ?", array($user, $email));
        if($query->num_rows() == 0){
            $response = array(
                'status' => 'error',
                'message' => 'Kombinasi ID Anggota dan Alamat Email tidak cocok atau tidak terdaftar.'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
            return;
        }

        // Update kata sandi
        $hashed_pass = md5(htmlspecialchars($new_pass, ENT_QUOTES));
        $this->db->query("UPDATE tbl_login SET pass = ? WHERE user = ? AND email = ?", array($hashed_pass, $user, $email));

        if($this->db->affected_rows() > 0){
            $response = array(
                'status' => 'success',
                'message' => 'Kata sandi berhasil disetel ulang. Silakan masuk menggunakan kata sandi baru Anda.'
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'Gagal mereset kata sandi atau kata sandi baru sama dengan kata sandi lama.'
            );
        }

        header('Content-Type: application/json');
        echo json_encode($response);
    }
}
