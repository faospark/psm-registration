<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Members extends CI_Controller {

    function __construct() {
        parent::__construct();
        if (!$this->authentication->is_logged_in()) :
            redirect('login');
        endif;
        $this->load->model('member_model', 'members');
    }

    public function index(){
        $member = $this->members->get_member_by_id($this->authentication->get_user_id());
        $data['member'] = $member;
        $data['membership'] = $this->members->get_membership_type_by_id($member->MSID);
        $data['title'] = 'Account | PSM Inc.';
        $data['main_content'] = 'member/index';
        $this->load->view('include/template',$data);
    }
    public function membership_status(){
        $member = $this->members->get_member_by_id($this->authentication->get_user_id());
        $data['member'] = $member;
        $data['title'] = 'Change Member ship Status | PSM Inc.';
        $data['main_content'] = 'member/request';
        $this->load->view('include/template',$data);
    }

    public function edit() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean|min_length[4]');
        $this->form_validation->set_rules('cusername', 'cUsername', 'trim|required|xss_clean|min_length[4]');
        $this->form_validation->set_rules('password', 'Password', 'trim|xss_clean');
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'trim|xss_clean|matches[password]');
        $this->form_validation->set_rules('title', 'Title', 'trim|required|xss_clean');
        $this->form_validation->set_rules('chapter', 'Chapter', 'trim');
        $this->form_validation->set_rules('division', 'Division', 'trim');
        $this->form_validation->set_rules('firstname', 'Firstname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('lastname', 'Lastname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('maiden', 'Maiden', 'trim|xss_clean');
        $this->form_validation->set_rules('gender', 'Gender', 'trim|xss_clean');
        $this->form_validation->set_rules('nationality', 'Nationality', 'trim|xss_clean');
        $this->form_validation->set_rules('address', 'Address', 'trim');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|xss_clean|valid_email');
        $this->form_validation->set_rules('cemail', 'cEmail', 'trim|required|xss_clean|valid_email');
        $this->form_validation->set_rules('contact', 'Contact Number', 'trim|xss_clean');
        $this->form_validation->set_rules('mobile', 'Mobile', 'trim|xss_clean');
        $this->form_validation->set_rules('fax', 'FAX', 'trim|xss_clean');
        $this->form_validation->set_rules('affiliation', 'Institution/Affiliation', 'trim|xss_clean');
        $this->form_validation->set_rules('aff_address', 'Institution/Affiliation Address', 'trim|xss_clean');

        $this->form_validation->set_message('required', 'err');
        
        if ($this->form_validation->run()) :    // validation ok
            $memberdata = array(
                'chapter' => $this->form_validation->set_value('chapter'),
                'division' => $this->form_validation->set_value('division'),
                'title' => $this->form_validation->set_value('title'),
                'firstname' => $this->form_validation->set_value('firstname'),
                'lastname' => $this->form_validation->set_value('lastname'),
                'maiden' => $this->form_validation->set_value('maiden'),
                'gender' => $this->form_validation->set_value('gender'),
                'nationality' => $this->form_validation->set_value('nationality'),
                'address' => $this->form_validation->set_value('address'),
                'email' => $this->form_validation->set_value('email'),
                'contact' => $this->form_validation->set_value('contact'),
                'mobile' => $this->form_validation->set_value('mobile'),
                'fax' => $this->form_validation->set_value('fax'),
                'affiliation' => $this->form_validation->set_value('affiliation'),
                'aff_address' => $this->form_validation->set_value('aff_address'),
                'activated' => 1,
                'username' => $this->form_validation->set_value('username'),
                'last_ip' => $this->input->ip_address(),
            );
            if ($this->authentication->updateMember(
                $this->authentication->get_user_id(),
                    $this->form_validation->set_value('cemail'),
                    $this->form_validation->set_value('cusername'),
                    $this->form_validation->set_value('password'),
                    $memberdata
                )) : // success
                $flashdata = array('message' => 'Account Successfully Updated!.');
                $this->session->set_flashdata($flashdata);
                redirect('profile');
            else :
                $flashdata = array('members_error' => $this->authentication->get_error_message());
                $this->session->set_flashdata($flashdata);
            endif;
        endif;
        
        $data['member'] = $this->members->get_member_by_id($this->authentication->get_user_id());
        $data['countries'] = $this->authentication->getCountries();
        $data['title'] = 'Edit Profile | PSM Inc.';
        $data['main_content'] = 'member/edit';
        $this->load->view('include/template',$data);
    }


    function email_confirmation(){
        $member = $this->members->get_member_by_id($this->authentication->get_user_id());
        $to = $member->email;
        $subject = 'PSM.org.ph | Sign-up Email Confirmation';
        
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
        
        // HTML Email Template
        $body = '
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
        .content h2 { color: #1e5fa8; margin-top: 0; }
        .content p { color: #333333; line-height: 1.6; margin: 10px 0; }
        .credentials-box { background-color: #ffffff; border-left: 4px solid #1e5fa8; padding: 15px 20px; margin: 20px 0; }
        .credentials-box p { margin: 8px 0; }
        .credentials-box strong { color: #1e5fa8; }
        .footer { background-color: #f0f0f0; padding: 20px; text-align: center; font-size: 12px; color: #666666; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header"><h1>PSM</h1></div>
        <div class="content">
            <h2>Email Confirmation</h2>
            <p>Dear ' . $member->title . ' ' . $member->firstname . ' ' . $member->lastname . ',</p>
            <p>Thank you for creating an account on registration.psm.org.ph.</p>
            <div class="credentials-box">
                <p><strong>User ID:</strong> ' . $member->gUID . '</p>
                <p><strong>Username:</strong> ' . $member->username . '</p>
            </div>
            <p><strong>Important:</strong> Please do not forget your ID no. This will be your permanent PSM ID no.</p>
            <p>This account can be used to submit abstracts to the PSM, view registration status, and download files from the PSM portal.</p>
            <p>If you experience technical difficulties using the site, please email <a href="mailto:support@psm.org.ph" style="color: #1e5fa8;">support@psm.org.ph</a>.</p>
            <p>Kind regards,<br><strong>The Philippine Society for Microbiology</strong></p>
        </div>
        <div class="footer">
            <p>Powered by</p>
            <p><strong>Philippine Society for Microbiology</strong></p>
            <p>&copy; ' . date('Y') . ' PSM. All rights reserved.</p>
        </div>
    </div>
</body>
</html>';

        $this->email->from('notify@psm.org.ph', 'Notifications @PhilSocMicro');
        $this->email->reply_to('support@psm.org.ph', 'Support PSM');
        $this->email->to($to);
        $this->email->bcc('faoronkenlee@gmail.com');
        $this->email->subject($subject);
        $this->email->message($body);

        if ($this->email->send()) :
            redirect('profile');
        else :
            print_r($this->email->print_debugger());
        endif;
    }

    public function membership_account_update(){
        $this->load->library('form_validation');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean|min_length[4]');
        $this->form_validation->set_rules('cusername', 'cUsername', 'trim|required|xss_clean|min_length[4]');
        $this->form_validation->set_rules('password', 'Password', 'trim|xss_clean');
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'trim|xss_clean|matches[password]');

        $this->form_validation->set_rules('title', 'Title', 'trim|required|xss_clean');
        $this->form_validation->set_rules('firstname', 'Firstname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('lastname', 'Lastname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('maiden', 'Maiden', 'trim|xss_clean');
        $this->form_validation->set_rules('gender', 'Gender', 'trim|required|xss_clean');
        $this->form_validation->set_rules('nationality', 'Nationality', 'trim|required|xss_clean');
        $this->form_validation->set_rules('address', 'Address', 'trim');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|xss_clean|valid_email');
        $this->form_validation->set_rules('cemail', 'cEmail', 'trim|required|xss_clean|valid_email');
        $this->form_validation->set_rules('contact', 'Contact Number', 'trim|xss_clean');
        $this->form_validation->set_rules('mobile', 'Mobile', 'trim|xss_clean');
        $this->form_validation->set_rules('fax', 'FAX', 'trim|xss_clean');
        $this->form_validation->set_rules('affiliation', 'Institution/Affiliation', 'trim|xss_clean');
        $this->form_validation->set_rules('aff_address', 'Institution/Affiliation Address', 'trim|xss_clean');

        $this->form_validation->set_message('required', 'err');

        if ($this->form_validation->run()) :    // validation ok
            $memberdata = array(
                'title' => $this->form_validation->set_value('title'),
                'firstname' => $this->form_validation->set_value('firstname'),
                'lastname' => $this->form_validation->set_value('lastname'),
                'maiden' => $this->form_validation->set_value('maiden'),
                'gender' => $this->form_validation->set_value('gender'),
                'nationality' => $this->form_validation->set_value('nationality'),
                'address' => $this->form_validation->set_value('address'),
                'email' => $this->form_validation->set_value('email'),
                'contact' => $this->form_validation->set_value('contact'),
                'mobile' => $this->form_validation->set_value('mobile'),
                'fax' => $this->form_validation->set_value('fax'),
                'affiliation' => $this->form_validation->set_value('affiliation'),
                'aff_address' => $this->form_validation->set_value('aff_address'),
                'activated' => 1,
                'username' => $this->form_validation->set_value('username'),
                'last_ip' => $this->input->ip_address(),
            );
            if ($this->authentication->updateMember(
                $this->authentication->get_user_id(),
                $this->form_validation->set_value('cemail'),
                $this->form_validation->set_value('cusername'),
                $this->form_validation->set_value('password'),
                $memberdata
            )) : // success
                $flashdata = array('message' => 'Account Successfully Updated!.');
                $this->session->set_flashdata($flashdata);
                redirect('member');
            else :
                $flashdata = array('members_error' => $this->authentication->get_error_message());
                $this->session->set_flashdata($flashdata);
            endif;
        endif;

        $data['member'] = $this->members->get_member_by_id($this->authentication->get_user_id());
        $data['countries'] = $this->authentication->getCountries();
        $data['title'] = 'Edit Profile | PSM Inc.';
        $data['main_content'] = 'member/membership-update';
        $this->load->view('include/template',$data);
    }
}