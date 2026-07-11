<?php
class M_jadwal extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_jadwal()
    {
        $this->db->select('jadwal.*, admin.nama_lengkap as created_by_name');
        $this->db->from('jadwal');
        $this->db->join('admin', 'admin.id_admin = jadwal.created_by', 'left');
        $this->db->order_by('tanggal', 'DESC');
        return $this->db->get()->result();
    }

    public function get_jadwal_terbaru($limit = 3)
    {
        $this->db->select('jadwal.*, admin.nama_lengkap as created_by_name');
        $this->db->from('jadwal');
        $this->db->join('admin', 'admin.id_admin = jadwal.created_by', 'left');
        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('waktu_mulai', 'ASC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function get_jadwal_by_id($id_jadwal)
    {
        $this->db->select('jadwal.*, admin.nama_lengkap as created_by_name');
        $this->db->from('jadwal');
        $this->db->join('admin', 'admin.id_admin = jadwal.created_by', 'left');
        $this->db->where('jadwal.id_jadwal', $id_jadwal);
        return $this->db->get()->row();
    }

    public function insert_jadwal($data)
    {
        return $this->db->insert('jadwal', $data);
    }

    public function update_jadwal($id, $data)
    {
        $this->db->where('id_jadwal', $id);
        return $this->db->update('jadwal', $data);
    }

    public function delete_jadwal($id)
    {
        $this->db->where('id_jadwal', $id);
        return $this->db->delete('jadwal');
    }

    public function get_jadwal_aktif()
    {
        $this->db->where('tanggal >=', date('Y-m-d'));
        $this->db->order_by('tanggal', 'ASC');
        return $this->db->get('jadwal')->result();
    }
}
