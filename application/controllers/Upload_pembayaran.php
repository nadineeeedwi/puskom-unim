<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Upload_pembayaran extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('form', 'url'));
    }

    public function index() {
        $this->load->view('upload_form');
    }

    public function do_upload() {
        // Folder tujuan
        $upload_path = 'application/views/upload/pembayaran/';

        // Buat folder otomatis jika belum ada
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        // Konfigurasi upload
        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|pdf';
        $config['max_size']      = 2048; // 2MB
        $config['file_name']     = 'bayar_' . date('Ymd_His') . '_' . uniqid();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('bukti_pembayaran')) {
            // Upload gagal
            $error = $this->upload->display_errors();
            echo "<h3>Upload GAGAL</h3>";
            echo "<p style='color:red'>$error</p>";
            echo "<a href='javascript:history.back()'>← Coba lagi</a>";
        } else {
            // Upload berhasil
            $upload_data = $this->upload->data();
            echo "<h3>✅ Upload BERHASIL</h3>";
            echo "<p>File: <strong>" . $upload_data['file_name'] . "</strong></p>";
            echo "<p>Ukuran: " . round($upload_data['file_size'] / 1024, 2) . " KB</p>";
            echo "<p>Disimpan di: <code>" . $upload_path . "</code></p>";
            echo "<a href='" . site_url('upload_pembayaran') . "'>← Upload lagi</a>";
        }
    }
}
?>