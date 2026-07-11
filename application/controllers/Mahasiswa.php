<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mahasiswa extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'mahasiswa') {
            redirect('auth/login');
        }
        $this->load->model('M_mahasiswa');
        $this->load->model('M_jadwal');
    }

    // ============================================
    // METHOD DASHBOARD DIHAPUS DAN DIGANTI REDIRECT KE BIODATA
    // ============================================
    public function dashboard()
    {
        redirect('mahasiswa/biodata');
    }

    // ============================================
    // METHOD BIODATA (HALAMAN UTAMA MAHASISWA)
    // ============================================
    public function biodata()
    {
        $id_mahasiswa = $this->session->userdata('id_mahasiswa');

        $data['title'] = 'Biodata Mahasiswa';
        $data['active_menu'] = 'biodata';
        $data['page_title'] = 'Biodata';
        $data['page_subtitle'] = 'Data diri mahasiswa PUSKOM UNIM';
        
        // Mengambil data mahasiwa terupdate dari database
        $data['mahasiswa'] = $this->M_mahasiswa->get_mahasiswa_by_id($id_mahasiswa);
        
        // Kirim nama ke topbar secara konsisten menggunakan nama_lengkap dari database
        $data['nama_user'] = !empty($data['mahasiswa']->nama_lengkap) ? $data['mahasiswa']->nama_lengkap : 'Mahasiswa Baru';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_mahasiswa', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('mahasiswa/biodata', $data);
        $this->load->view('templates/footer');
    }

    // ============================================
    // METHOD UPDATE BIODATA (SUDAH DIPERBAIKI MENYELURUH)
    // ============================================
    public function update_biodata()
    {
        $id_mahasiswa = $this->session->userdata('id_mahasiswa');

        // Menangkap semua data form berdasarkan atribut 'name' di view biodata.php
        $data = array(
            'jalur_masuk'       => $this->input->post('jalur_masuk'),
            'nama_lengkap'      => $this->input->post('nama'), // Mapping input 'nama' ke kolom 'nama_lengkap'
            'email'             => $this->input->post('email'),
            'tempat_lahir'      => $this->input->post('tempat_lahir'),
            'tanggal_lahir'     => $this->input->post('tanggal_lahir'),
            'jenis_kelamin'     => $this->input->post('jenis_kelamin'),
            'tinggi_badan'      => $this->input->post('tinggi_badan'),
            'berat_badan'       => $this->input->post('berat_badan'),
            'status_masuk'      => $this->input->post('status_masuk'),
            'prodi_1'           => $this->input->post('prodi_1'),
            'prodi_2'           => $this->input->post('prodi_2'),
            'pilihan_kelas'     => $this->input->post('pilihan_kelas'),
            'kewarganegaraan'   => $this->input->post('kewarganegaraan'),
            'agama'             => $this->input->post('agama'),
            'status_sipil'      => $this->input->post('status_sipil'),
            'no_ktp'            => $this->input->post('no_ktp'),
            'nisn'              => $this->input->post('nisn'),
            'no_hp'             => $this->input->post('no_telp'), // Mapping input 'no_telp' ke kolom 'no_hp'
            'alamat'            => $this->input->post('alamat'),
            'rt'                => $this->input->post('rt'),
            'rw'                => $this->input->post('rw'),
            'desa'              => $this->input->post('desa'),
            'kecamatan'         => $this->input->post('kecamatan'),
            'kabupaten'         => $this->input->post('kabupaten'),
            'ijazah_used'       => $this->input->post('ijazah_used'),
            'nama_sekolah'      => $this->input->post('nama_sekolah'),
            'alamat_sekolah'    => $this->input->post('alamat_sekolah'),
            'provinsi_sekolah'  => $this->input->post('provinsi_sekolah'),
            'jurusan_sekolah'   => $this->input->post('jurusan_sekolah'),
            'tahun_lulus'       => $this->input->post('tahun_lulus'),
            'nomor_ijazah'      => $this->input->post('nomor_ijazah'),
            'prestasi'          => $this->input->post('prestasi'),
            'nama_ayah'         => $this->input->post('nama_ayah'),
            'nama_ibu'          => $this->input->post('nama_ibu'),
            'alamat_orang_tua'  => $this->input->post('alamat_orang_tua'),
            'telp_orang_tua'    => $this->input->post('telp_orang_tua'),
            'pekerjaan_ayah'    => $this->input->post('pekerjaan_ayah'),
            'pekerjaan_ibu'     => $this->input->post('pekerjaan_ibu'),
            'pendidikan_ayah'   => $this->input->post('pendidikan_ayah'),
            'pendidikan_ibu'    => $this->input->post('pendidikan_ibu')
        );

        if ($this->M_mahasiswa->update_biodata($id_mahasiswa, $data)) {
            $this->session->set_flashdata('success', 'Biodata pendaftaran berhasil disimpan ke sistem!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data biodata pendaftaran.');
        }
        redirect('mahasiswa/biodata');
    }

    // ============================================
    // METHOD JADWAL
    // ============================================
    public function jadwal()
    {
        $data['title'] = 'Jadwal Pelatihan';
        $data['active_menu'] = 'jadwal';
        $data['page_title'] = 'Jadwal Pelatihan';
        $data['page_subtitle'] = 'Daftar jadwal pelatihan PUSKOM UNIM';

        $jadwal = $this->M_jadwal->get_all_jadwal();

        foreach ($jadwal as $j) {
            $j->total_peserta = $this->M_mahasiswa->count_peserta_jadwal($j->id_jadwal);
        }
        $data['jadwal'] = $jadwal;

        $id_mahasiswa = $this->session->userdata('id_mahasiswa');
        $mahasiswa = $this->M_mahasiswa->get_mahasiswa_by_id($id_mahasiswa);
        $data['nama_user'] = $mahasiswa->nama_lengkap ?? 'Mahasiswa';
        $data['is_verified'] = ($mahasiswa->status_verifikasi == 'terverifikasi');

        $terdaftar = $this->M_mahasiswa->get_jadwal_terdaftar_ids($id_mahasiswa);
        $data['jadwal_terdaftar_ids'] = array_map(function ($item) {
            return $item->id_jadwal;
        }, $terdaftar);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_mahasiswa', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('mahasiswa/jadwal', $data);
        $this->load->view('templates/footer');
    }

    // ============================================
    // METHOD DAFTAR JADWAL
    // ============================================
    public function daftar_jadwal($id_jadwal)
    {
        $id_mahasiswa = $this->session->userdata('id_mahasiswa');

        $mahasiswa = $this->M_mahasiswa->get_mahasiswa_by_id($id_mahasiswa);
        if ($mahasiswa->status_verifikasi != 'terverifikasi') {
            $this->session->set_flashdata('error', 'Akun Anda belum terverifikasi! Silahkan hubungi admin.');
            redirect('mahasiswa/jadwal');
        }

        if ($this->M_mahasiswa->cek_sudah_daftar($id_mahasiswa, $id_jadwal)) {
            $this->session->set_flashdata('error', 'Anda sudah mendaftar jadwal ini!');
            redirect('mahasiswa/jadwal');
        }

        $jadwal = $this->M_jadwal->get_jadwal_by_id($id_jadwal);
        $jumlah_peserta = $this->M_mahasiswa->count_peserta_jadwal($id_jadwal);
        if ($jumlah_peserta >= $jadwal->kuota) {
            $this->session->set_flashdata('error', 'Kuota jadwal ini sudah penuh!');
            redirect('mahasiswa/jadwal');
        }

        $data = array(
            'id_mahasiswa' => $id_mahasiswa,
            'id_jadwal' => $id_jadwal,
            'tanggal_daftar' => date('Y-m-d H:i:s'),
            'status_kehadiran' => 'belum'
        );

        if ($this->M_mahasiswa->daftar_jadwal($data)) {
            $this->session->set_flashdata('success', 'Berhasil mendaftar jadwal!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mendaftar jadwal!');
        }
        redirect('mahasiswa/jadwal');
    }

    // ============================================
    // METHOD PEMBAYARAN
    // ============================================
    public function pembayaran()
    {
        $id_mahasiswa = $this->session->userdata('id_mahasiswa');

        $data['title'] = 'Pembayaran';
        $data['active_menu'] = 'pembayaran';
        $data['page_title'] = 'Pembayaran';
        $data['page_subtitle'] = 'Upload bukti pembayaran PUSKOM UNIM';
        $data['pembayaran'] = $this->M_mahasiswa->get_pembayaran($id_mahasiswa);

        $mahasiswa = $this->M_mahasiswa->get_mahasiswa_by_id($id_mahasiswa);
        $data['nama_user'] = $mahasiswa->nama_lengkap ?? 'Mahasiswa';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_mahasiswa', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('mahasiswa/pembayaran', $data);
        $this->load->view('templates/footer');
    }

    // ============================================
    // METHOD UPLOAD PEMBAYARAN
    // ============================================
    public function upload_pembayaran()
    {
        $id_mahasiswa = $this->session->userdata('id_mahasiswa');

        $config['upload_path'] = './uploads/pembayaran/';
        $config['allowed_types'] = 'jpg|jpeg|png|pdf';
        $config['max_size'] = 2048;
        $config['encrypt_name'] = true;

        $this->load->library('upload', $config);

        if (!is_dir('./uploads/pembayaran/')) {
            mkdir('./uploads/pembayaran/', 0777, true);
        }

        if ($this->upload->do_upload('bukti_pembayaran')) {
            $upload_data = $this->upload->data();
            $bukti = $upload_data['file_name'];

            $data = array(
                'id_mahasiswa' => $id_mahasiswa,
                'bukti_pembayaran' => $bukti,
                'status_pembayaran' => 'pending',
                'tanggal_upload' => date('Y-m-d H:i:s')
            );

            if ($this->M_mahasiswa->insert_pembayaran($data)) {
                $this->session->set_flashdata('success', 'Bukti pembayaran berhasil diupload!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menyimpan data!');
            }
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
        }
        redirect('mahasiswa/pembayaran');
    }
}