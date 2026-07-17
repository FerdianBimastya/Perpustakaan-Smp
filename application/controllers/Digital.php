<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Digital extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->database();
    }

    public function index()
    {
        // Ambil data buku dan kategori dari database
        $buku_db = $this->db->query("
            SELECT b.*, k.nama_kategori
            FROM tbl_buku b
            LEFT JOIN tbl_kategori k ON b.id_kategori = k.id_kategori
            ORDER BY b.id_buku DESC
        ")->result_array();

        $collections = [];
        $colors = ['#2563eb', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#14b8a6', '#f97316', '#dc2626', '#7c3aed', '#0891b2', '#059669', '#d97706'];
        
        foreach($buku_db as $i => $b) {
            $cover = (!empty($b['sampul']) && $b['sampul'] !== '0') ? '<img src="'.base_url('assets_style/image/buku/'.$b['sampul']).'" style="width:100%;height:100%;object-fit:cover;">' : '📚';

            $color = $colors[$i % count($colors)];

            // Tentukan tipe buku (jika ada file lampiran, anggap E-Book)
            $type = (!empty($b['lampiran']) && $b['lampiran'] !== '0') ? 'E-Book' : 'Buku Fisik';

            $collections[] = [
                'id' => $b['id_buku'],
                'buku_id' => $b['buku_id'],
                'title' => $b['title'],
                'type' => $type,
                'category' => !empty($b['nama_kategori']) ? $b['nama_kategori'] : 'Umum',
                'cover' => $cover,
                'color' => $color,
                'year' => !empty($b['thn_buku']) ? $b['thn_buku'] : '-',
                'pages' => !empty($b['jml']) ? $b['jml'] : '0',
                'lampiran' => $b['lampiran']
            ];
        }

        $data['collections'] = $collections;

        $data['stats'] = [
            ['icon'=>'📚','count'=>$this->db->count_all('tbl_buku'),'label'=>'Total Koleksi'],
            ['icon'=>'📥','count'=>$this->db->count_all('tbl_pinjam'),'label'=>'Total Peminjaman'],
            ['icon'=>'🎓','count'=>$this->db->count_all('tbl_login'),'label'=>'Pengguna'],
            ['icon'=>'⭐','count'=>'4.9','label'=>'Rating Layanan'],
        ];

        // Ambil data kategori unik yang ada di tabel buku agar filter pas
        $kategori_list = $this->db->query("
            SELECT k.nama_kategori, COUNT(b.id_buku) as total
            FROM tbl_buku b
            JOIN tbl_kategori k ON b.id_kategori = k.id_kategori
            GROUP BY k.id_kategori
        ")->result_array();
        $data['kategori_list'] = $kategori_list;
        $data['total_buku'] = count($buku_db);


        
        // Cek jika ada buku tanpa kategori
        $buku_umum = $this->db->query("SELECT COUNT(*) as total FROM tbl_buku WHERE id_kategori IS NULL OR id_kategori = 0")->row_array();
        if($buku_umum['total'] > 0) {
            $kategori_list[] = ['nama_kategori' => 'Umum', 'total' => $buku_umum['total']];
        }

        $data['kategori_list'] = $kategori_list;
        $data['total_buku'] = count($collections);

        $level = $this->session->userdata('level');
        if($level == 'Anggota'){
            $data['idbo'] = $this->session->userdata('ses_id');
            $this->load->view('student_header_view', $data);
            $this->load->view('digital', $data);
            $this->load->view('student_footer_view', $data);
        } else {
            $this->load->view('digital', $data);
        }
    }
}