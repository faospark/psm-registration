<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * This script handles the login page
 *
 * @author RemoteLink Philippines
 * @copyright 2012 RemoteLink Philippines
 * 
 */

class Login extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
    }

    public function index() {
        redirect('login');
    }

    public function admin_login() {
        if ($this->authentication->is_logged_in()) :
            redirect('dashboard');
        else :

            $this->form_validation->set_rules('login', 'Login', 'trim|required');
            $this->form_validation->set_rules('password', 'Password', 'trim|required');

            $this->form_validation->set_message('required', 'err');
            
            if ($this->form_validation->run()) : // validation ok
                if ($this->authentication->login($this->form_validation->set_value('login'), $this->form_validation->set_value('password'))) : // success
                    redirect('dashboard');
                else :
                    $flashdata = array('login_error' => 'Invalid username or password!', 'err' => 1);
                    $this->session->set_flashdata($flashdata);
                    redirect('login');
                endif;
            endif;
        endif;
        
        $data['title'] = 'Administrator | PSM Inc.';
        $data['main_content'] = 'user/login';
        $this->load->view('include/template',$data);
    }

    public function forgot_password() {
        $this->load->library('email');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|xss_clean');
        
        $this->form_validation->set_message('required', 'err');
        
        if ($this->form_validation->run()) : // validation ok
            if ($this->authentication->is_email_exist($this->form_validation->set_value('email'))) : // success
                $this->load->model('users/user_model', 'users');
                $admin = $this->users->get_user_by_username($this->form_validation->set_value('email'));
                
                $message = 'Email Address : ' . $this->form_validation->set_value('email') . "<br>\n";
                $message .= 'Your username : ' . $admin->username . "<br>\n";
                $message .= 'To Reset your password ';
                $message .= '<a href="' . base_url() . 'reset-password/' . $admin->UID . '/' . strtotime(date('Y-m-d h:i:s', strtotime(date('Y-m-d h:i:s'))) . "+ 1 day") . '" >Click Here</a>';
                $message .= ' or copy and paste the url below to your browser<br/>';
                $message .= base_url() . 'reset-password/' . $admin->UID . '/' . strtotime(date('Y-m-d h:i:s', strtotime(date('Y-m-d h:i:s'))) . '+ 1 day');
                
                $to = $this->form_validation->set_value('email');
                $subject = 'Administrator | Forgot password.';
                if ($this->sendMail($to, $subject, $message)) :
                    $flashdata = array('login_error' => 'We sent your username and password to your email-address. Please check your email.', 'err' => 0);
                else :
                    $flashdata = array('login_error' => 'Email error. Please Contact the System Administrator!', 'err' => 1);
                endif;
                $this->session->set_flashdata($flashdata);
                redirect('login');
            else :
                $flashdata = array('login_error' => 'Email Address Not Found!', 'err' => 1);
                $this->session->set_flashdata($flashdata);
                redirect('forgot-password');
            endif;
        endif;
        
        $data['title'] = 'Forgot Password | PSM Inc.';
        $data['main_content'] = 'user/forgot-password';
        $this->load->view('include/template',$data);
    }

    function reset_password($UID, $period) {
        $this->load->library('form_validation');
        $this->load->model('users/user_model', 'users');

        $admin = $this->users->get_user_by_id($UID);
        if (strtotime(date('Y-m-d h:i:s')) <= $period) :
            if (!$this->authentication->is_username_available($admin->username)) : // success
                $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean|min_length[4]');
                $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'trim|required|xss_clean|matches[password]');
                $this->form_validation->set_message('required', 'req-box');
                if ($this->form_validation->run()) :
                    if ($this->authentication->reset_password($UID, $this->form_validation->set_value('password'))) :
                        $message = 'You successfully reset your Password  <br>';
                        $message .= 'You can now login with your new password <br>';
                        $message .= 'Thank You! <br>';
                        $to = $admin->email;
                        $subject = 'Administrator | Account - New Password';
                        if ($this->sendMail($to, $subject, $message)) :
                            $flashdata = array('login_error' => 'Your new password is successfully save. Please Login with your new password.', 'err' => 0);
                        else :
                            $flashdata = array('login_error' => 'Email error. Please Contact the System Administrator!', 'err' => 1);
                        endif;
                        $this->session->set_flashdata($flashdata);
                        redirect('login');
                    endif;
                endif;
                $data['username'] = $admin->email;
                $data['title'] = 'Forgot Password | PSM Inc.';
                $data['main_content'] = 'user/resetpassword';
                $this->load->view('include/template', $data);
            endif;
        else :
            $flashdata = array('login_error' => 'Reset Password Request Expired!', 'err' => 1);
            redirect('login');
        endif;
    }
    
    function sendMail($to, $subject, $body) {
        $this->load->library('email');
        
        $config['protocol'] = 'sendmail';
        $config['mailpath'] = '/usr/sbin/sendmail';
        $config['charset'] = 'iso-8859-1';
        $config['mailtype'] = 'html';
        $config['wordwrap'] = TRUE;

        $this->email->initialize($config);

        $this->email->from('support@registration.psm.org.ph', 'PSM');
        $this->email->reply_to('support@psm.org.ph', 'Registration PSM.org.ph');
        $this->email->to($to);

        $this->email->subject($subject);
        $this->email->message($body);
        
        return $this->email->send();
    }
    
    function logout() {
        $this->authentication->logout();
        $flashdata = array('login_error' => 'Logout Successful!', 'err' => 0);
        $this->session->set_flashdata($flashdata);
        redirect('login');
    }
}



/* End of file _index.php */
/* Location: ./application/controllers/_index.php */