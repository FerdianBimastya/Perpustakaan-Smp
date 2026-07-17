<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {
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
		// Validasi akses untuk laporan (hanya Petugas dan Kepala Sekolah)
		if($this->session->userdata('level') != 'Petugas' && $this->session->userdata('level') != 'Kepala Sekolah'){
			redirect(base_url('dashboard'));
		}
	}

	public function peminjaman()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		
		$tanggal_mulai = $this->input->get('tanggal_mulai');
		$tanggal_selesai = $this->input->get('tanggal_selesai');
		
		$where_clause = "";
		$bindings = array();
		if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
			$where_clause = " WHERE p.tgl_pinjam BETWEEN ? AND ? ";
			$bindings = array($tanggal_mulai, $tanggal_selesai);
		}
		
		// Query untuk laporan peminjaman
		$this->data['peminjaman'] = $this->db->query("
			SELECT 
				p.pinjam_id,
				p.anggota_id,
				l.nama as nama_anggota,
				p.tgl_pinjam,
				p.tgl_balik,
				p.status,
				p.tgl_kembali,
				COUNT(pb.buku_id) as jumlah_buku
			FROM tbl_pinjam p
			LEFT JOIN tbl_login l ON p.anggota_id = l.anggota_id
			LEFT JOIN tbl_pinjam pb ON p.pinjam_id = pb.pinjam_id
			$where_clause
			GROUP BY p.pinjam_id, p.anggota_id, l.nama, p.tgl_pinjam, p.tgl_balik, p.status, p.tgl_kembali
			ORDER BY p.tgl_pinjam DESC
		", $bindings)->result_array();
		
		$this->data['tanggal_mulai'] = $tanggal_mulai;
		$this->data['tanggal_selesai'] = $tanggal_selesai;
        $this->data['title_web'] = 'Laporan Peminjaman';
        
        // Gunakan layout berbeda berdasarkan level user
        if($this->session->userdata('level') == 'Petugas') {
            $this->load->view('petugas_header_view',$this->data);
            $this->load->view('laporan/peminjaman_view_petugas',$this->data);
            $this->load->view('petugas_footer_view',$this->data);
        } elseif($this->session->userdata('level') == 'Kepala Sekolah') {
            $this->load->view('kepsek_header_view',$this->data);
            $this->load->view('laporan/peminjaman_view_kepsek',$this->data);
            $this->load->view('kepsek_footer_view',$this->data);
        } else {
            $this->load->view('header_view',$this->data);
            $this->load->view('sidebar_view',$this->data);
            $this->load->view('laporan/peminjaman_view',$this->data);
            $this->load->view('footer_view',$this->data);
        }
	}

	public function buku()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		
		$tanggal_mulai = $this->input->get('tanggal_mulai');
		$tanggal_selesai = $this->input->get('tanggal_selesai');
		
		$where_clause = "";
		$bindings = array();
		if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
			$where_clause = " WHERE b.tgl_masuk BETWEEN ? AND ? ";
			$bindings = array($tanggal_mulai, $tanggal_selesai);
		}
		
		// Query untuk laporan buku
		$this->data['buku'] = $this->db->query("
			SELECT 
				b.buku_id,
				b.isbn,
				b.title,
				b.pengarang,
				b.penerbit,
				b.thn_buku,
				b.jml,
				k.nama_kategori,
				r.nama_rak,
				b.tgl_masuk,
				(SELECT COUNT(*) FROM tbl_pinjam WHERE buku_id = b.buku_id AND status = 'Dipinjam') as sedang_dipinjam
			FROM tbl_buku b
			LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori
			LEFT JOIN tbl_rak r ON b.id_rak = r.id_rak
			$where_clause
			ORDER BY b.tgl_masuk DESC
		", $bindings)->result_array();
		
		$this->data['tanggal_mulai'] = $tanggal_mulai;
		$this->data['tanggal_selesai'] = $tanggal_selesai;
        $this->data['title_web'] = 'Laporan Buku';
        
        // Gunakan layout berbeda berdasarkan level user
        if($this->session->userdata('level') == 'Petugas') {
            $this->load->view('petugas_header_view',$this->data);
            $this->load->view('laporan/buku_view_petugas',$this->data);
            $this->load->view('petugas_footer_view',$this->data);
        } elseif($this->session->userdata('level') == 'Kepala Sekolah') {
            $this->load->view('kepsek_header_view',$this->data);
            $this->load->view('laporan/buku_view_kepsek',$this->data);
            $this->load->view('kepsek_footer_view',$this->data);
        } else {
            $this->load->view('header_view',$this->data);
            $this->load->view('sidebar_view',$this->data);
            $this->load->view('laporan/buku_view',$this->data);
            $this->load->view('footer_view',$this->data);
        }
	}

	public function anggota()
	{
		$this->data['idbo'] = $this->session->userdata('ses_id');
		
		$tanggal_mulai = $this->input->get('tanggal_mulai');
		$tanggal_selesai = $this->input->get('tanggal_selesai');
		
		$where_clause = " WHERE l.level = 'Anggota' ";
		$bindings = array();
		if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
			$where_clause .= " AND l.tgl_bergabung BETWEEN ? AND ? ";
			$bindings = array($tanggal_mulai, $tanggal_selesai);
		}
		
		// Query untuk laporan anggota
		$this->data['anggota'] = $this->db->query("
			SELECT 
				l.anggota_id,
				l.nama,
				l.tempat_lahir,
				l.tgl_lahir,
				l.jenkel,
				l.alamat,
				l.telepon,
				l.email,
				l.tgl_bergabung,
				COUNT(p.id_pinjam) as total_pinjam,
				COUNT(CASE WHEN p.status = 'Dipinjam' THEN 1 END) as sedang_pinjam
			FROM tbl_login l
			LEFT JOIN tbl_pinjam p ON l.anggota_id = p.anggota_id
			$where_clause
			GROUP BY l.anggota_id, l.nama, l.tempat_lahir, l.tgl_lahir, l.jenkel, l.alamat, l.telepon, l.email, l.tgl_bergabung
			ORDER BY l.tgl_bergabung DESC
		", $bindings)->result_array();
		
		$this->data['tanggal_mulai'] = $tanggal_mulai;
		$this->data['tanggal_selesai'] = $tanggal_selesai;
        $this->data['title_web'] = 'Laporan Anggota';
        
        // Gunakan layout berbeda berdasarkan level user
        if($this->session->userdata('level') == 'Petugas') {
            $this->load->view('petugas_header_view',$this->data);
            $this->load->view('laporan/anggota_view_petugas',$this->data);
            $this->load->view('petugas_footer_view',$this->data);
        } elseif($this->session->userdata('level') == 'Kepala Sekolah') {
            $this->load->view('kepsek_header_view',$this->data);
            $this->load->view('laporan/anggota_view_kepsek',$this->data);
            $this->load->view('kepsek_footer_view',$this->data);
        } else {
            $this->load->view('header_view',$this->data);
            $this->load->view('sidebar_view',$this->data);
            $this->load->view('laporan/anggota_view',$this->data);
            $this->load->view('footer_view',$this->data);
        }
	}

	public function cetak_peminjaman()
	{
		$tanggal_mulai = $this->input->get('tanggal_mulai');
		$tanggal_selesai = $this->input->get('tanggal_selesai');
		
		$where_clause = "";
		$bindings = array();
		if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
			$where_clause = " WHERE p.tgl_pinjam BETWEEN ? AND ? ";
			$bindings = array($tanggal_mulai, $tanggal_selesai);
		}
		
		$this->data['peminjaman'] = $this->db->query("
			SELECT 
				p.pinjam_id,
				p.anggota_id,
				l.nama as nama_anggota,
				p.tgl_pinjam,
				p.tgl_balik,
				p.status,
				p.tgl_kembali,
				COUNT(pb.buku_id) as jumlah_buku
			FROM tbl_pinjam p
			LEFT JOIN tbl_login l ON p.anggota_id = l.anggota_id
			LEFT JOIN tbl_pinjam pb ON p.pinjam_id = pb.pinjam_id
			$where_clause
			GROUP BY p.pinjam_id, p.anggota_id, l.nama, p.tgl_pinjam, p.tgl_balik, p.status, p.tgl_kembali
			ORDER BY p.tgl_pinjam DESC
		", $bindings)->result_array();
		
		$this->data['tanggal_mulai'] = $tanggal_mulai;
		$this->data['tanggal_selesai'] = $tanggal_selesai;
		$this->load->view('laporan/cetak_peminjaman',$this->data);
	}

	public function cetak_buku()
	{
		$tanggal_mulai = $this->input->get('tanggal_mulai');
		$tanggal_selesai = $this->input->get('tanggal_selesai');
		
		$where_clause = "";
		$bindings = array();
		if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
			$where_clause = " WHERE b.tgl_masuk BETWEEN ? AND ? ";
			$bindings = array($tanggal_mulai, $tanggal_selesai);
		}
		
		$this->data['buku'] = $this->db->query("
			SELECT 
				b.buku_id,
				b.isbn,
				b.title,
				b.pengarang,
				b.penerbit,
				b.thn_buku,
				b.jml,
				k.nama_kategori,
				r.nama_rak,
				b.tgl_masuk,
				(SELECT COUNT(*) FROM tbl_pinjam WHERE buku_id = b.buku_id AND status = 'Dipinjam') as sedang_dipinjam
			FROM tbl_buku b
			LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori
			LEFT JOIN tbl_rak r ON b.id_rak = r.id_rak
			$where_clause
			ORDER BY b.tgl_masuk DESC
		", $bindings)->result_array();
		
		$this->data['tanggal_mulai'] = $tanggal_mulai;
		$this->data['tanggal_selesai'] = $tanggal_selesai;
		$this->load->view('laporan/cetak_buku',$this->data);
	}

	public function cetak_anggota()
	{
		$tanggal_mulai = $this->input->get('tanggal_mulai');
		$tanggal_selesai = $this->input->get('tanggal_selesai');
		$download = $this->input->get('download');
		if ($download == 'doc') {
			header("Content-Type: application/msword");
			header("Content-Disposition: attachment; filename=\"Laporan_Anggota_".date('Ymd_His').".doc\"");
			header("Pragma: public");
			header("Cache-Control: no-cache, must-revalidate");
		}
		
		$where_clause = " WHERE l.level = 'Anggota' ";
		$bindings = array();
		if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
			$where_clause .= " AND l.tgl_bergabung BETWEEN ? AND ? ";
			$bindings = array($tanggal_mulai, $tanggal_selesai);
		}
		
		$this->data['anggota'] = $this->db->query("
			SELECT 
				l.anggota_id,
				l.nama,
				l.tempat_lahir,
				l.tgl_lahir,
				l.jenkel,
				l.alamat,
				l.telepon,
				l.email,
				l.tgl_bergabung,
				COUNT(p.id_pinjam) as total_pinjam,
				COUNT(CASE WHEN p.status = 'Dipinjam' THEN 1 END) as sedang_pinjam
			FROM tbl_login l
			LEFT JOIN tbl_pinjam p ON l.anggota_id = p.anggota_id
			$where_clause
			GROUP BY l.anggota_id, l.nama, l.tempat_lahir, l.tgl_lahir, l.jenkel, l.alamat, l.telepon, l.email, l.tgl_bergabung
			ORDER BY l.tgl_bergabung DESC
		", $bindings)->result_array();
		
		$this->data['tanggal_mulai'] = $tanggal_mulai;
		$this->data['tanggal_selesai'] = $tanggal_selesai;
		$this->load->view('laporan/cetak_anggota',$this->data);
	}
}