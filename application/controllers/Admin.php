<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('auth/login');
        }
        $this->load->model('M_admin');
        $this->load->model('M_jadwal');
    }

    public function dashboard()
    {
        $data['title'] = 'Dashboard Admin';
        $data['active_menu'] = 'dashboard';
        $data['page_title'] = 'Dashboard';
        $data['page_subtitle'] = 'Kelola sistem PUSKOM UNIM dengan mudah';
        $data['total_mahasiswa'] = $this->db->count_all('mahasiswa');
        $data['pending_verifikasi'] = $this->db->get_where('mahasiswa', array('status_verifikasi' => 'pending'))->num_rows();
        $data['pending_pembayaran'] = $this->db->get_where('pembayaran', array('status_pembayaran' => 'pending'))->num_rows();
        $data['total_jadwal'] = $this->db->count_all('jadwal');
        $data['admin_name'] = $this->session->userdata('nama') ?? 'Admin';
        $data['nama_user'] = $data['admin_name'];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/footer');
    }

    public function mahasiswa()
    {
        $data['title'] = 'Data Mahasiswa';
        $data['active_menu'] = 'mahasiswa';
        $data['page_title'] = 'Data Mahasiswa';
        $data['page_subtitle'] = 'Kelola data mahasiswa PUSKOM UNIM';
        $data['mahasiswa'] = $this->M_admin->get_all_mahasiswa();
        $data['nama_user'] = $this->session->userdata('nama') ?? 'Admin';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/mahasiswa/index', $data);
        $this->load->view('templates/footer');
    }

    public function verifikasi($id)
    {
        $status = $this->input->post('status');
        if ($this->M_admin->update_status_verifikasi($id, $status)) {
            $this->session->set_flashdata('success', 'Status verifikasi berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate status!');
        }
        redirect('admin/mahasiswa');
    }

    public function pembayaran()
    {
        $data['title'] = 'Data Pembayaran';
        $data['active_menu'] = 'pembayaran';
        $data['page_title'] = 'Data Pembayaran';
        $data['page_subtitle'] = 'Kelola pembayaran peserta PUSKOM UNIM';
        $data['pembayaran'] = $this->M_admin->get_all_pembayaran();
        $data['nama_user'] = $this->session->userdata('nama') ?? 'Admin';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/pembayaran/index', $data);
        $this->load->view('templates/footer');
    }

    public function update_pembayaran($id)
    {
        $status = $this->input->post('status');
        $keterangan = $this->input->post('keterangan');

        if ($this->M_admin->update_status_pembayaran($id, $status, $keterangan)) {
            $this->session->set_flashdata('success', 'Status pembayaran berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate status!');
        }
        redirect('admin/pembayaran');
    }

    public function hapus_pembayaran($id)
    {
        $this->db->where('id_pembayaran', $id);
        $pembayaran = $this->db->get('pembayaran')->row();

        if ($pembayaran && $pembayaran->bukti_pembayaran) {
            $file_path = 'uploads/pembayaran/' . $pembayaran->bukti_pembayaran;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

        $this->db->where('id_pembayaran', $id);
        if ($this->db->delete('pembayaran')) {
            $this->session->set_flashdata('success', 'Data pembayaran berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data!');
        }
        redirect('admin/pembayaran');
    }

    public function jadwal()
    {
        $data['title'] = 'Kelola Jadwal';
        $data['active_menu'] = 'jadwal';
        $data['page_title'] = 'Kelola Jadwal';
        $data['page_subtitle'] = 'Atur jadwal pelatihan PUSKOM UNIM';
        $data['jadwal'] = $this->M_jadwal->get_all_jadwal();
        $data['nama_user'] = $this->session->userdata('nama') ?? 'Admin';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/jadwal/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah_jadwal()
    {
        $data = array(
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'tanggal' => $this->input->post('tanggal'),
            'waktu_mulai' => $this->input->post('waktu_mulai'),
            'waktu_selesai' => $this->input->post('waktu_selesai'),
            'tempat' => $this->input->post('tempat'),
            'kuota' => $this->input->post('kuota'),
            'created_by' => $this->session->userdata('id_admin')
        );

        if ($this->M_jadwal->insert_jadwal($data)) {
            $this->session->set_flashdata('success', 'Jadwal berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan jadwal!');
        }
        redirect('admin/jadwal');
    }

    public function edit_jadwal($id)
    {
        $data = array(
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'tanggal' => $this->input->post('tanggal'),
            'waktu_mulai' => $this->input->post('waktu_mulai'),
            'waktu_selesai' => $this->input->post('waktu_selesai'),
            'tempat' => $this->input->post('tempat'),
            'kuota' => $this->input->post('kuota')
        );

        if ($this->M_jadwal->update_jadwal($id, $data)) {
            $this->session->set_flashdata('success', 'Jadwal berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate jadwal!');
        }
        redirect('admin/jadwal');
    }

    public function hapus_jadwal($id)
    {
        if ($this->M_jadwal->delete_jadwal($id)) {
            $this->session->set_flashdata('success', 'Jadwal berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus jadwal!');
        }
        redirect('admin/jadwal');
    }

    public function profile()
    {
        $data['title'] = 'Profil Admin';
        $data['active_menu'] = 'profile';
        $data['page_title'] = 'Profil Admin';
        $data['page_subtitle'] = 'Informasi akun administrator';
        $data['admin'] = $this->M_admin->get_admin_by_id($this->session->userdata('id_admin'));
        $data['nama_user'] = $this->session->userdata('nama') ?? 'Admin';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/profile', $data);
        $this->load->view('templates/footer');
    }

    public function peserta_jadwal($id_jadwal)
    {
        $data['title'] = 'Daftar Peserta Jadwal';
        $data['active_menu'] = 'jadwal';
        $data['page_title'] = 'Daftar Peserta';
        $data['page_subtitle'] = 'Lihat dan kelola peserta jadwal pelatihan';
        $data['nama_user'] = $this->session->userdata('nama') ?? 'Admin';

        $this->db->where('id_jadwal', $id_jadwal);
        $data['jadwal'] = $this->db->get('jadwal')->row();

        if (!$data['jadwal']) {
            show_404();
        }

        $this->db->select('pendaftaran_jadwal.*, mahasiswa.nim, mahasiswa.nama_lengkap, mahasiswa.email');
        $this->db->from('pendaftaran_jadwal');
        $this->db->join('mahasiswa', 'mahasiswa.id_mahasiswa = pendaftaran_jadwal.id_mahasiswa');
        $this->db->where('pendaftaran_jadwal.id_jadwal', $id_jadwal);
        $data['peserta'] = $this->db->get()->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/peserta_jadwal', $data);
        $this->load->view('templates/footer');
    }

    public function update_kehadiran($id_pendaftaran)
    {
        $status = $this->input->post('status_kehadiran');

        $this->db->where('id_pendaftaran', $id_pendaftaran);
        if ($this->db->update('pendaftaran_jadwal', ['status_kehadiran' => $status])) {
            $this->session->set_flashdata('success', 'Status kehadiran berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui status!');
        }

        redirect($this->agent->referrer());
    }

    /**
     * Halaman biodata mahasiswa untuk admin
     */
    public function biodata()
    {
        $data['title'] = 'Data Biodata Mahasiswa';
        $data['active_menu'] = 'biodata';
        $data['page_title'] = 'Data Biodata Mahasiswa';
        $data['page_subtitle'] = 'Kelola data biodata mahasiswa PUSKOM UNIM';
        $data['nama_user'] = $this->session->userdata('nama') ?? 'Admin';

        $this->load->model('M_biodata');
        $data['biodata'] = $this->M_biodata->get_all_biodata();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar_admin', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('admin/biodata/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Update status biodata
     */
    public function update_biodata_status($id_biodata)
    {
        $status = $this->input->post('status');
        $this->load->model('M_biodata');

        if ($this->M_biodata->update_status_biodata($id_biodata, $status)) {
            $this->session->set_flashdata('success', 'Status biodata berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate status!');
        }
        redirect('admin/biodata');
    }
}
