<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * This script handles the users page and login page
 *
 * @author 
 * @copyright 2013
 * 
 */

class Users extends CI_Controller {

    function __construct() {
        parent::__construct();
        if (!$this->authentication->is_logged_in()) :
            $flashdata = array('login_error' => 'Session Expired! You have been Logout.', 'err' => 1);
            $this->session->set_flashdata($flashdata);
            redirect('login');
        endif;
    }
    
    public function index() {
        $this->load->model('users/user_model', 'users');
        $data['users'] = $this->users->get_users();
        $data['title'] = 'Admin Users | PSM Inc.';
        $data['main_content'] = 'user/index';
        $this->load->view('include/template',$data);
    }

    public function add() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('firstname', 'Firstname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('lastname', 'Lastname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|xss_clean|valid_email');
        $this->form_validation->set_rules('address', 'Address', 'trim');
        $this->form_validation->set_rules('contact', 'Contact Number', 'trim|xss_clean');
        $this->form_validation->set_rules('active', 'Active', 'trim|xss_clean');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean|min_length[4]');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean|min_length[4]');
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'trim|required|xss_clean|matches[password]');
        
        $this->form_validation->set_message('required', 'err');
        
        if ($this->form_validation->run()) :    // validation ok
            $userdata = array(
                'firstname' => $this->form_validation->set_value('firstname'),
                'lastname' => $this->form_validation->set_value('lastname'),
                'email' => $this->form_validation->set_value('email'),
                'address' => $this->form_validation->set_value('address'),
                'contact' => $this->form_validation->set_value('contact'),
                'activated' => $this->form_validation->set_value('active'),
                'username' => $this->form_validation->set_value('username'),
                'password' => $this->form_validation->set_value('password'),
                'last_ip' => $this->input->ip_address(),
            );
            if ($this->authentication->create_user($userdata)) : // success
                $flashdata = array('users_error' => 'Successfully Added!.');
                $this->session->set_flashdata($flashdata);
                redirect('users');
            else :
                $flashdata = array('users_error' => $this->authentication->get_error_message());
                $this->session->set_flashdata($flashdata);
            endif;
        endif;
        
        $data['title'] = 'Add New Admin User | PSM Inc.';
        $data['main_content'] = 'user/add';
        $this->load->view('include/template',$data);
    }

    public function edit($UID) {
        $this->load->model('users/user_model', 'users');
        $this->load->library('form_validation');
        $this->form_validation->set_rules('firstname', 'Firstname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('lastname', 'Lastname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|xss_clean|valid_email');
        $this->form_validation->set_rules('cemail', 'cEmail', 'trim|required|xss_clean|valid_email');
        $this->form_validation->set_rules('address', 'Address', 'trim');
        $this->form_validation->set_rules('contact', 'Contact Number', 'trim|xss_clean');
        $this->form_validation->set_rules('active', 'Active', 'trim|xss_clean');
         $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean|min_length[4]');
        $this->form_validation->set_rules('cusername', 'cUsername', 'trim|required|xss_clean|min_length[4]');
        $this->form_validation->set_rules('password', 'Password', 'trim|xss_clean');
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'trim|xss_clean|matches[password]');
        
        $this->form_validation->set_message('required', 'err');
        
        if ($this->form_validation->run()) :    // validation ok
            if ($this->authentication->update_user(
                    $UID,
                    $this->form_validation->set_value('firstname'),
                    $this->form_validation->set_value('lastname'),
                    $this->form_validation->set_value('email'),
                    $this->form_validation->set_value('cemail'),
                    $this->form_validation->set_value('address'),
                    $this->form_validation->set_value('contact'),
                    $this->form_validation->set_value('active'),
                    $this->form_validation->set_value('username'),
                    $this->form_validation->set_value('cusername'),
                    $this->form_validation->set_value('password')
                )) : // success
                $flashdata = array('users_error' => 'Successfully Updated!.');
                $this->session->set_flashdata($flashdata);
                redirect('users');
            else :
                $flashdata = array('users_error' => $this->authentication->get_error_message());
                $this->session->set_flashdata($flashdata);
            endif;
        endif;
        
        $data['user'] = $this->users->get_user_by_id($UID);
        $data['title'] = 'Update Admin User | PSM Inc.';
        $data['main_content'] = 'user/edit';
        $this->load->view('include/template',$data);
    }

    function delete($UID) {
        $this->load->model('users/user_model', 'users');
        if ($this->users->delete_user($UID)) :
            $flashdata = array('users_error' => 'User is Successfully Deleted!');
            $this->session->set_flashdata($flashdata);
        endif;
        redirect('users');
    }
}