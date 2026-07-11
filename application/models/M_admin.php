<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_admin extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    // ========== LOGIN ==========
    public function check_login($username, $password)
    {
        $this->db->where('username', $username);
        $query = $this->db->get('admin');

        if ($query->num_rows() == 1) {
            $admin = $query->row();
            if (password_verify($password, $admin->password)) {
                return $admin;
            }
        }
        return false;
    }

    // ========== MAHASISWA ==========
    public function get_all_mahasiswa()
    {
        $this->db->order_by('id_mahasiswa', 'DESC');
        $query = $this->db->get('mahasiswa');
        return $query->result();
    }

    public function update_status_verifikasi($id, $status)
    {
        $this->db->where('id_mahasiswa', $id);
        return $this->db->update('mahasiswa', array('status_verifikasi' => $status));
    }

    // ========== ADMIN ==========
    public function get_admin_by_id($id)
    {
        $this->db->where('id_admin', $id);
        $query = $this->db->get('admin');
        return $query->row();
    }

    // ========== PEMBAYARAN ==========
    public function get_all_pembayaran()
    {
        $this->db->select('pembayaran.*, mahasiswa.nim, mahasiswa.nama_lengkap as nama');
        $this->db->from('pembayaran');
        $this->db->join('mahasiswa', 'mahasiswa.id_mahasiswa = pembayaran.id_mahasiswa');
        $this->db->order_by('pembayaran.tanggal_upload', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    public function update_status_pembayaran($id, $status, $keterangan)
    {
        $data = array(
            'status_pembayaran' => $status,
            'keterangan' => $keterangan
        );
        $this->db->where('id_pembayaran', $id);
        return $this->db->update('pembayaran', $data);
    }
}
