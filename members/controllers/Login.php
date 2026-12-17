<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');


class Login extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->load->model('schedules_model', 'schedule');
        $data['schedules'] = $this->schedule->get_schedules();
        if ($this->authentication->is_logged_in()) :
            redirect('dashboard');
        else :
            $this->form_validation->set_rules('login', 'Login', 'trim|required|xss_clean');
            $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean');
            $this->form_validation->set_message('required', 'err');

            if ($this->form_validation->run()) : // validation ok
                if ($this->authentication->login($this->form_validation->set_value('login'), $this->form_validation->set_value('password'))) : // success
                    redirect('dashboard');
                else :
                    $flashdata = array('members_error' => 'Invalid username or password!', 'err' => 1);
                    $this->session->set_flashdata($flashdata);
                //                    redirect('login');
                endif;
            endif;
        endif;

        $data['title'] = 'Login | PSM Inc.';
        $data['main_content'] = 'login/index';
        $this->load->view('include/template', $data);
    }

    public function forgot_password()
    {
        $this->load->library('email');
        $config['protocol'] = 'sendmail';
        $config['mailpath'] = '/usr/sbin/sendmail.postfix';
        $config['crlf'] = "\r\n";
        $config['newline'] = "\r\n";
        $config['charset'] = 'iso-8859-1';
        $config['mailtype'] = 'html';
        $config['wordwrap'] = TRUE;
        $this->email->initialize($config);
        //end added line
        $this->form_validation->set_rules('email', 'Email', 'trim|required|xss_clean');
        $this->form_validation->set_message('required', 'err');
        if ($this->form_validation->run()) : // validation ok
            if ($this->authentication->is_email_exist($this->form_validation->set_value('email'))) : // success
                $this->load->model('member_model', 'users');
                $admin = $this->users->get_member_by_username($this->form_validation->set_value('email'));

                $message = 'Email Address : ' . $this->form_validation->set_value('email') . '<br/>';
                $message .= 'Your username : ' . $admin->username . '<br/>';
                $message .= 'To Reset your password ';
                $message .= '<a href="' . base_url() . 'reset-password/' . $admin->UID . '/' . strtotime(date('Y-m-d h:i:s', strtotime(date('Y-m-d h:i:s'))) . "+ 1 day") . '" >Click Here</a>';
                $message .= ' or copy and paste the url below to your browser<br/>';
                $message .= base_url() . 'reset-password/' . $admin->UID . '/' . strtotime(date('Y-m-d h:i:s', strtotime(date('Y-m-d h:i:s'))) . '+ 1 day');

                $to = $this->form_validation->set_value('email');
                $subject = 'Forgot password | PSM Inc.';
                if ($this->sendMail($to, $subject, $message)) :
                    $flashdata = array('members_error' => 'We sent your username and password to your email-address. <br /> Please check your email. ', 'err' => 0);

                else :
                    $flashdata = array('members_error' => 'Email error: <br /> Please Contact the System Administrator', 'err' => 1);
                endif;
                $this->session->set_flashdata($flashdata);
                redirect('login');
            else :
                $flashdata = array('members_error' => 'Email Address Not Found!', 'err' => 1);
                $this->session->set_flashdata($flashdata);
                redirect('forgot-password');
            endif;
        endif;

        $data['title'] = 'Forgot Password | PSM Inc.';
        $data['main_content'] = 'login/forgot-password';
        $this->load->view('include/template', $data);
    }

    function resetpassword()
    {
        $this->load->library('form_validation');
        $this->load->model('Member_model', 'users');
        $UID = urldecode($this->uri->segment(2));
        $period = $this->uri->segment(3);
        $admin = $this->users->get_member_by_id($UID);
        if (strtotime(date('Y-m-d h:i:s')) <= $period) :
            if (!$this->authentication->is_username_available($admin->username)) : // success
                $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean|min_length[4]');
                $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'trim|required|xss_clean|matches[password]');
                $this->form_validation->set_message('required', 'req-box');
                if ($this->form_validation->run()) :
                    if ($this->authentication->reset_password($UID, $this->form_validation->set_value('password'))) :
                        $message = 'You successfully reset your Password  ';
                        $message .= 'You can now login with your new password ';
                        $message .= 'Thank You!';
                        $to = $admin->email;
                        $subject = 'Password Reset | PSM Inc.';
                        if ($this->sendMail($to, $subject, $message)) :
                            $flashdata = array('members_error' => 'Your new password is successfully saved. <br /> Please Login with your new password.', 'err' => 0);
                        else :
                            $flashdata = array('members_error' => 'Email error.<br /> Please Contact the System Administrator!', 'err' => 1);
                        endif;
                        $this->session->set_flashdata($flashdata);
                        redirect('login');
                    endif;
                endif;
                $data['username'] = $admin->email;
                $data['title'] = 'Reset Password | PSM Inc.';
                $data['main_content'] = 'login/resetpassword';
                $this->load->view('include/template', $data);
            endif;
        else :
            $flashdata = array('members_error' => 'Reset Password Request Expired!', 'err' => 1);
            $this->session->set_flashdata($flashdata);
            redirect('login');
        endif;
    }

    function sendMail($to, $subject, $body)
    {
        $this->load->library('email');
        
        // SMTP Configuration
        $config['protocol'] = 'smtp';
        $config['smtp_host'] = 'smtp.gmail.com';
        $config['smtp_port'] = 587;
        $config['smtp_user'] = 'notify@psm.org.ph';
        $config['smtp_pass'] = 'sewfzpfsmzfvaixq';
        $config['smtp_crypto'] = 'tls';
        $config['smtp_timeout'] = 30;
        $config['charset'] = 'utf-8';
        $config['mailtype'] = 'html';
        $config['wordwrap'] = TRUE;
        $config['crlf'] = "\r\n";
        $config['newline'] = "\r\n";
        
        $this->email->initialize($config);
        $this->mail_from = 'notify@psm.org.ph';
        
        // HTML Email Template
        $html_body = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .email-container { max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { background-color: #1e5fa8; padding: 30px 20px; text-align: center; }
        .header h1 { color: #ffffff; margin: 0; font-size: 32px; font-weight: bold; letter-spacing: 2px; }
        .content { background-color: #fafaf8; padding: 40px 30px; }
        .content p { color: #333333; line-height: 1.6; margin: 10px 0; }
        .footer { background-color: #f0f0f0; padding: 20px; text-align: center; font-size: 12px; color: #666666; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header"><h1>PSM</h1></div>
        <div class="content">' . $body . '</div>
        <div class="footer">
            <p>Powered by</p>
            <p><strong>Philippine Society for Microbiology</strong></p>
            <p>&copy; ' . date('Y') . ' PSM. All rights reserved.</p>
        </div>
    </div>
</body>
</html>';
        
        $this->email->from($this->mail_from, 'Notify PSM');
        $this->email->to($to);
        $this->email->subject($subject);
        $this->email->message($html_body);
        return $this->email->send();
    }
    function logout()
    {

        $this->session->set_flashdata('members_error', 'You are now logged out');
        $flashdata = array('members_error' => 'Logout Successful!', 'err' => 0);
        $this->session->set_flashdata($flashdata);
        $this->authentication->logout();
        redirect('login');
    }
}



/* End of file _index.php */
/* Location: ./application/controllers/_index.php */