<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        if (!$this->authentication->is_logged_in()) :
            $flashdata = array('login_error' => 'Session Expired! You have been Logout.', 'err' => 1);
            $this->session->set_flashdata($flashdata);
            redirect('login');
        endif;
        $this->load->model('dashboard_model', 'dashboard');
        $this->load->model('member_model', 'members');
        $this->load->model('abstract_model', 'abstract');
        $this->load->model('payment_model', 'payment');
    }

    public function index() {
        $this->db->select('activated');
        $this->db->from('gp_members');
        $data['memberscount'] = $this->db->count_all_results();
        $this->db->select('activated');
        $this->db->from('gp_abstracts');
        $data['abstractcount'] = $this->db->count_all_results();
        $this->db->select('TID');
        $this->db->from('gp_transaction');
        $data['paymentcount'] = $this->db->count_all_results();

        $this->load->library('form_validation');
        $this->form_validation->set_rules('date1', 'Date 1', 'trim|required');
        $this->form_validation->set_rules('date2', 'Date 2', 'trim');

        if ($this->form_validation->run()) :
            $date1 = date('Y-m-d', strtotime($this->form_validation->set_value('date1')));
            $date2 = date('Y-m-d', strtotime($this->form_validation->set_value('date2')));
            $this->payments_csv($date1, $date2);
        endif;

        $this->load->library('form_validation');
        $this->form_validation->set_rules('date3', 'Date 3', 'trim|required');
        $this->form_validation->set_rules('date4', 'Date 4', 'trim');
        if ($this->form_validation->run()) :
            $date3 = date('Y-m-d', strtotime($this->form_validation->set_value('date3')));
            $date4 = date('Y-m-d', strtotime($this->form_validation->set_value('date4')));
            $this->members_csv($date3, $date4);
        endif;
        $data['title'] = 'PSM Dashboard';
        $data['main_content'] = 'dashboard/index';
        $this->load->view('include/template',$data);
    }

    public function payments_csv($date1, $date2){
        $this->dashboard->download_payments($date1, $date2);
        redirect('dashboard');
    }
    public function members_csv($date3, $date4){
        $this->dashboard->export_members($date3, $date4);
        redirect('dashboard');
    }
}

/* End of file _index.php */
/* Location: ./application/controllers/_index.php */