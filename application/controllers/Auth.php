<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        // Load library
        $this->load->database();
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
        $this->load->model('M_admin');
        $this->load->model('M_mahasiswa');

        // Set timezone
        date_default_timezone_set('Asia/Makassar');

        // Skip CSRF untuk method do_login
        if ($this->input->method() === 'post' && $this->uri->segment(2) === 'do_login') {
            $this->config->set_item('csrf_protection', FALSE);
        }
    }

    public function index()
    {
        $this->login();
    }

    public function login()
    {
        // Cek jika sudah login
        if ($this->session->userdata('logged_in') === true) {
            if ($this->session->userdata('role') == 'admin') {
                redirect('admin/dashboard');
            } else {
                // ============================================
                // PERUBAHAN 1: Ubah dari dashboard ke biodata
                // ============================================
                redirect('mahasiswa/biodata'); // <-- UBAH INI
            }
            return;
        }

        $data['title'] = 'Login PUSKOM UNIM';
        $this->load->view('templates/auth_header', $data);
        $this->load->view('auth/login');
        $this->load->view('templates/auth_footer');
    }

    public function do_login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $role = $this->input->post('role');

        if ($role == 'admin') {
            $admin = $this->M_admin->check_login($username, $password);
            if ($admin) {
                $session_data = array(
                    'logged_in' => true,
                    'id_admin' => $admin->id_admin,
                    'nama' => $admin->nama_lengkap,
                    'role' => 'admin'
                );
                $this->session->set_userdata($session_data);
                redirect('admin/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Username atau password admin salah!');
                redirect('auth/login');
            }
        } else {
            $mahasiswa = $this->M_mahasiswa->check_login($username, $password);
            if ($mahasiswa) {
                $session_data = array(
                    'logged_in' => true,
                    'id_mahasiswa' => $mahasiswa->id_mahasiswa,
                    'nama' => $mahasiswa->nama_lengkap,
                    'role' => 'mahasiswa'
                );
                $this->session->set_userdata($session_data);
                // ============================================
                // PERUBAHAN 2: Ubah dari dashboard ke biodata
                // ============================================
                redirect('mahasiswa/biodata'); // <-- UBAH INI
            } else {
                $this->session->set_flashdata('error', 'NIM atau password mahasiswa salah!');
                redirect('auth/login');
            }
        }
    }

    public function register()
    {
        $data['title'] = 'Register Mahasiswa';
        $this->load->view('templates/auth_header', $data);
        $this->load->view('auth/register');
        $this->load->view('templates/auth_footer');
    }

    public function do_register()
    {
        $this->form_validation->set_rules('nim', 'NIM', 'required|is_unique[mahasiswa.nim]');
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[mahasiswa.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('auth/register');
        }

        $data = array(
            'nim' => $this->input->post('nim'),
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'email' => $this->input->post('email'),
            'password' => md5($this->input->post('password')),
            'jurusan' => $this->input->post('jurusan'),
            'no_hp' => $this->input->post('no_hp'),
            'status_verifikasi' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        );

        if ($this->db->insert('mahasiswa', $data)) {
            $this->session->set_flashdata('success', 'Registrasi berhasil! Silahkan login.');
            redirect('auth/login');
        } else {
            $this->session->set_flashdata('error', 'Registrasi gagal! Silahkan coba lagi.');
            redirect('auth/register');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        $this->session->set_flashdata('success', 'Anda telah logout');
        redirect('auth/login');
    }
}
