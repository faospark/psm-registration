<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Settings extends CI_Controller {

    function __construct() {
        parent::__construct();
        if (!$this->authentication->is_logged_in()) :
            $flashdata = array('login_error' => 'Session Expired! You have been Logout.', 'err' => 1);
            $this->session->set_flashdata($flashdata);
            redirect('login');
        endif;
        $this->load->model('settings_model', 'settings');
    }

    public function index() {
        $data['title'] = 'Settings | PSM Inc.';
        $data['main_content'] = 'settings/index';
        $this->load->view('include/template',$data);
    }

    public function membership($type = null, $MSID = null){
        $this->load->library('form_validation');
        $this->form_validation->set_rules('type', 'Type', 'trim|required|xss_clean');
        $this->form_validation->set_rules('publish', 'Publish', 'trim|xss_clean');
        $this->form_validation->set_message('required', 'err');
        if ($this->form_validation->run()) :    // validation ok
            $memberdata = array(
                'type' => $this->form_validation->set_value('type'),
                'publish' => $this->form_validation->set_value('show')
            );
            if ($type == 'edit') :
                if (! is_null($this->settings->update_membership_type($memberdata, $MSID))) :
                    $flashdata = array('members_error' => 'Successfully Updated!.');
                    $this->session->set_flashdata($flashdata);
                endif;
            else :
                if (! is_null($this->settings->add_membership_type($memberdata))) :
                    $flashdata = array('members_error' => 'Successfully Added!.');
                    $this->session->set_flashdata($flashdata);
                endif;
            endif;
            redirect('settings/membership');
        endif;
        $data['membership'] = $this->settings->get_memberships();
        if ($type) :
            $data['mem'] = $this->settings->get_membership($MSID);
        endif;
        $data['title'] = 'Settings - Memberships | PSM Inc.';
        $data['main_content'] = 'settings/membership/index';
        $this->load->view('include/template',$data);
    }

    public function delete($MSID){
        $this->settings->delete_membership_type($MSID);
        $flashdata = array('members_error' => 'Successfully Deleted!.');
        $this->session->set_flashdata($flashdata);
        redirect('settings/membership');
    }
}