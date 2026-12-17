<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Downloads extends CI_Controller {

    function __construct() {
        parent::__construct();
        if (!$this->authentication->is_logged_in()) :
            redirect('login');
        endif;
    }

    public function index() {
        $data['title'] = 'Downloads | PSM Inc.';
        $data['main_content'] = 'downloads/index';
        $this->load->view('include/template',$data);
    }
}