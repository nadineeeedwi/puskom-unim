<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function simpan_pembayaran($data) {
        return $this->db->insert('pembayaran', $data);
    }
}
?>