<?php
class Public extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function index() {
        $data['title'] = 'Website PUSKOM UNIM';
        $this->load->view('public/index', $data);
    }
}