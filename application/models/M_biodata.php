<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_biodata extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Simpan atau update biodata mahasiswa
     */
    public function simpan_biodata($data)
    {
        // Cek apakah sudah ada data biodata untuk mahasiswa ini
        $this->db->where('id_mahasiswa', $data['id_mahasiswa']);
        $query = $this->db->get('biodata_mahasiswa');

        if ($query->num_rows() > 0) {
            // UPDATE data yang sudah ada
            $this->db->where('id_mahasiswa', $data['id_mahasiswa']);
            return $this->db->update('biodata_mahasiswa', $data);
        } else {
            // INSERT data baru
            return $this->db->insert('biodata_mahasiswa', $data);
        }
    }

    /**
     * Ambil biodata berdasarkan id_mahasiswa
     */
    public function get_biodata_by_mahasiswa($id_mahasiswa)
    {
        $this->db->where('id_mahasiswa', $id_mahasiswa);
        $query = $this->db->get('biodata_mahasiswa');
        return $query->row_array();
    }

    /**
     * Ambil semua biodata untuk admin
     */
    public function get_all_biodata()
    {
        $this->db->select('biodata_mahasiswa.*, mahasiswa.nim, mahasiswa.nama_lengkap, mahasiswa.email');
        $this->db->from('biodata_mahasiswa');
        $this->db->join('mahasiswa', 'mahasiswa.id_mahasiswa = biodata_mahasiswa.id_mahasiswa');
        $this->db->order_by('biodata_mahasiswa.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * Update status verifikasi biodata (admin)
     */
    public function update_status_biodata($id_biodata, $status)
    {
        $this->db->where('id_biodata', $id_biodata);
        return $this->db->update('biodata_mahasiswa', ['status' => $status]);
    }
}
