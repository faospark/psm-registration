<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Activities extends CI_Controller {

    function __construct() {
        parent::__construct();
        if (!$this->authentication->is_logged_in()) :
            redirect('login');
        endif;
        $this->load->model('abstract_model', 'abstract');
        $this->load->model('payment_model', 'payment');
    }

    public function index() {
        $member = $this->members->get_member_by_id($this->authentication->get_user_id());
        $data['membership'] = $this->members->get_membership_type_by_id($member->MSID);
        $data['member'] = $member;
        $data['payments'] = $this->payment->get_payments_by_UID_5($this->authentication->get_user_id());
        $data['files'] = $this->abstract->get_files($this->authentication->get_user_id());
        $data['title'] = 'Activities | PSM Inc.';
        $data['main_content'] = 'activities/index';
        $this->load->view('include/template',$data);
    }
}