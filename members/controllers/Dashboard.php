<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        if (!$this->authentication->is_logged_in()) :
            redirect('login');
        endif;
       //  $this->load->model('payment_model', 'payment');
	   $this->load->model('member_model', 'members');
    }

    public function index() {
        $this->load->model('schedules_model', 'schedule');
		$member = $this->members->get_member_by_id($this->authentication->get_user_id());
		$data['membership'] = $this->members->get_membership_type_by_id($member->MSID);
        $data['member'] = $member;
        $data['schedules'] = $this->schedule->get_schedules();
        $data['title'] = 'Dashboard | PSM Inc.';
        $data['main_content'] = 'dashboard/index';
        $this->load->view('include/template',$data);
    }
    public function feedback() {
        $data['title'] = 'Feedback | PSM Inc.';
        $data['main_content'] = 'dashboard/feedback';
        $this->load->view('include/template',$data);
    }
}

/* End of file _index.php */
/* Location: ./application/controllers/_index.php */
