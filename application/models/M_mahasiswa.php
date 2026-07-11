<?php
class M_mahasiswa extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    // METHOD LOGIN - TIDAK PAKAI KOLOM STATUS
    public function check_login($nim, $password)
    {
        $this->db->where('nim', $nim);
        $mahasiswa = $this->db->get('mahasiswa')->row();

        if ($mahasiswa) {
            // Verifikasi password (menggunakan MD5)
            if (md5($password) == $mahasiswa->password) {
                return $mahasiswa;
            }
        }
        return false;
    }

    public function get_mahasiswa_by_id($id_mahasiswa)
    {
        $this->db->where('id_mahasiswa', $id_mahasiswa);
        return $this->db->get('mahasiswa')->row();
    }

    public function get_jadwal_terdaftar($id_mahasiswa)
    {
        $this->db->select('pendaftaran_jadwal.*, jadwal.judul, jadwal.tanggal, jadwal.waktu_mulai, jadwal.waktu_selesai, jadwal.tempat');
        $this->db->from('pendaftaran_jadwal');
        $this->db->join('jadwal', 'jadwal.id_jadwal = pendaftaran_jadwal.id_jadwal');
        $this->db->where('pendaftaran_jadwal.id_mahasiswa', $id_mahasiswa);
        $this->db->order_by('pendaftaran_jadwal.tanggal_daftar', 'DESC');
        return $this->db->get()->result();
    }

    public function get_jadwal_terdaftar_ids($id_mahasiswa)
    {
        $this->db->select('id_jadwal');
        $this->db->from('pendaftaran_jadwal');
        $this->db->where('id_mahasiswa', $id_mahasiswa);
        return $this->db->get()->result();
    }

    public function cek_sudah_daftar($id_mahasiswa, $id_jadwal)
    {
        $this->db->where('id_mahasiswa', $id_mahasiswa);
        $this->db->where('id_jadwal', $id_jadwal);
        return $this->db->get('pendaftaran_jadwal')->num_rows() > 0;
    }

    public function count_peserta_jadwal($id_jadwal)
    {
        $this->db->where('id_jadwal', $id_jadwal);
        return $this->db->get('pendaftaran_jadwal')->num_rows();
    }

    public function daftar_jadwal($data)
    {
        return $this->db->insert('pendaftaran_jadwal', $data);
    }

    public function get_pembayaran($id_mahasiswa)
    {
        $this->db->where('id_mahasiswa', $id_mahasiswa);
        $this->db->order_by('tanggal_upload', 'DESC');
        return $this->db->get('pembayaran')->row();
    }

    public function insert_pembayaran($data)
    {
        return $this->db->insert('pembayaran', $data);
    }

    public function update_biodata($id_mahasiswa, $data)
    {
        $this->db->where('id_mahasiswa', $id_mahasiswa);
        return $this->db->update('mahasiswa', $data);
    }
}
