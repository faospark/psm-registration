<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Schedules extends CI_Controller {

    function __construct()
    {
        parent::__construct();
        if (!$this->authentication->is_logged_in()) :
            $flashdata = array('login_error' => 'Session Expired! You have been Logout.', 'err' => 1);
            $this->session->set_flashdata($flashdata);
            redirect('login');
        endif;
        $this->load->model('Schedules_model', 'schedule');
    }

    public function index() {
        $data['schedules'] = $this->schedule->get_schedules();
        $data['title'] = 'Schedules | PSM Inc.';
        $data['main_content'] = 'schedules/index';
        $this->load->view('include/template',$data);
    }

    public function add(){
        $this->load->library('form_validation');
        $this->form_validation->set_rules('title', 'Title', 'trim|required');
        $this->form_validation->set_rules('startdate', 'Start Date', 'trim|required|xss_clean');
        $this->form_validation->set_rules('enddate', 'End date', 'trim|xss_clean');
        $this->form_validation->set_rules('active', 'Active', 'trim|xss_clean');

        $this->form_validation->set_message('required', 'err');

        if ($this->form_validation->run()) :    // validation ok
            $scheddata = array(
                'title' => $this->form_validation->set_value('title'),
                'startdate' => $this->form_validation->set_value('startdate'),
                'enddate' => $this->form_validation->set_value('enddate'),
                'active' => $this->form_validation->set_value('active'),
                'created' => date('Y-m-d H:i:s')
            );
            if ($this->schedule->insert($scheddata)) : // success
                $flashdata = array('schedule_msg' => 'Schedule Successfully Added!.');
                $this->session->set_flashdata($flashdata);
                redirect('schedules');
            endif;
        endif;

        $data['title'] = 'Add New Schedule | PSM Inc.';
        $data['main_content'] = 'schedules/add';
        $this->load->view('include/template',$data);
    }

    public function edit($SID){
        $this->load->library('form_validation');
        $this->form_validation->set_rules('title', 'Title', 'trim|required');
        $this->form_validation->set_rules('startdate', 'Start Date', 'trim|required|xss_clean');
        $this->form_validation->set_rules('enddate', 'End date', 'trim|xss_clean');
        $this->form_validation->set_rules('active', 'Active', 'trim|xss_clean');
        $this->form_validation->set_message('required', 'err');

        if ($this->form_validation->run()) :    // validation ok
            $scheddata = array(
                'SID' => $SID,
                'title' => $this->form_validation->set_value('title'),
                'startdate' => $this->form_validation->set_value('startdate'),
                'enddate' => $this->form_validation->set_value('enddate'),
                'active' => $this->form_validation->set_value('active')
            );
            if ($this->schedule->update($scheddata)) : // success
                $flashdata = array('schedule_msg' => 'Schedule Successfully Updated!.');
                $this->session->set_flashdata($flashdata);
                redirect('schedules');
            endif;
        endif;

        $data['schedule'] = $this->schedule->get_schedule_by_id($SID);
        $data['title'] = 'Edit Schedule | PSM Inc.';
        $data['main_content'] = 'schedules/edit';
        $this->load->view('include/template',$data);
    }

    public function delete($SID) {
        if ($this->schedule->delete($SID)) :
            $flashdata = array('schedule_msg' => 'Schedule Successfully Deleted!');
            $this->session->set_flashdata($flashdata);
        endif;
        redirect('schedules');
    }
}