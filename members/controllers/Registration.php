<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Registration extends CI_Controller {

    function __construct() {
        parent::__construct();
        $this->load->model('member_model', 'members');
    }

    public function index() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('membership', 'Membership', 'trim|required');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean|min_length[4]|callback_check_username_exists');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean|min_length[4]');
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'trim|required|xss_clean|matches[password]');

        $this->form_validation->set_rules('title', 'Title', 'trim|xss_clean');
        $this->form_validation->set_rules('firstname', 'Firstname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('lastname', 'Lastname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('maiden', 'Maiden', 'trim|xss_clean');
        $this->form_validation->set_rules('gender', 'Gender', 'trim|xss_clean');//'trim|required|xss_clean'
        $this->form_validation->set_rules('nationality', 'Nationality', 'trim');//'trim|required'
        $this->form_validation->set_rules('address', 'Address', 'trim');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|xss_clean|is_unique[gp_members.email]|valid_email|callback_check_email_exists');
        $this->form_validation->set_rules('contact', 'Contact Number', 'trim|xss_clean');
        $this->form_validation->set_rules('mobile', 'Mobile', 'trim|xss_clean');
        $this->form_validation->set_rules('fax', 'FAX', 'trim|xss_clean');
        $this->form_validation->set_rules('affiliation', 'Institution/Affiliation', 'trim|xss_clean');
        $this->form_validation->set_rules('aff_address', 'Institution/Affiliation Address', 'trim|xss_clean');
        $this->form_validation->set_rules('caprandom','captcha', 'trim|required');
        $this->form_validation->set_rules('captcha','captcha', 'trim|required|matches[caprandom]');

        $this->form_validation->set_message('matches', 'Your Password did not Match');
        $this->form_validation->set_message('valid_email', 'You Have entered an invalid email address');

        $data['error'] = '';
        if ($this->form_validation->run()) :    // validation ok
            $memberdata = array(
                'MSID' => $this->form_validation->set_value('membership'),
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
                'password' => $this->form_validation->set_value('password'),
                'last_ip' => $this->input->ip_address(),
                'last_login' => date('Y-m-d')
            );
            if (!is_null($memberdata['gUID'] = $this->authentication->createMember($memberdata))) : // success
                if ($this->email_confirmation($memberdata)) :
                    $flashdata = array('members_error' => 'Registration Successful.<br />  We sent your login credentials to your email address.<br /> Please check your email.', 'err' => 0);
                    $this->session->set_flashdata($flashdata);
                endif;
                redirect('login');
            else :
                $data['error'] = $this->authentication->get_error_message();
             endif;
        endif;

        $data['random'] = random_string('alnum', 5);
        $data['membership'] = $this->members->get_membership_type();
        $data['countries'] = $this->authentication->getCountries();
        $data['title'] = 'Registration | PSM Inc.';
        $data['main_content'] = 'registration/index';
        $this->load->view('include/template',$data);
    }

    function email_confirmation($memberdata){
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

        $to = $memberdata['email'];
        $subject = 'PSM Sign-up Email Confirmation';
        
        // HTML Email Template
        $body = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .email-container { max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { background-color: #1e5fa8; padding: 30px 20px; text-align: center; }
        .header h1 { color: #ffffff; margin: 0; font-size: 32px; font-weight: bold; letter-spacing: 2px; }
        .content { background-color: #fafaf8; padding: 40px 30px; }
        .content h2 { color: #1e5fa8; margin-top: 0; }
        .content p { color: #333333; line-height: 1.6; margin: 10px 0; }
        .credentials-box { background-color: #ffffff; border-left: 4px solid #1e5fa8; padding: 15px 20px; margin: 20px 0; }
        .credentials-box p { margin: 8px 0; font-family: monospace; }
        .credentials-box strong { color: #1e5fa8; }
        .footer { background-color: #f0f0f0; padding: 20px; text-align: center; font-size: 12px; color: #666666; }
        .footer p { margin: 5px 0; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>PSM</h1>
        </div>
        <div class="content">
            <h2>Welcome to PSM Registration Portal!</h2>
            <p>Dear ' . $memberdata['title'] . ' ' . $memberdata['firstname'] . ' ' . $memberdata['lastname'] . ',</p>
            <p>Thank you for creating an account on registration.psm.org.ph. Your registration has been successfully completed.</p>
            
            <div class="credentials-box">
                <p><strong>User ID:</strong> ' . $memberdata['gUID'] . '</p>
                <p><strong>Username:</strong> ' . $memberdata['username'] . '</p>
                <p><strong>Password:</strong> ' . $memberdata['password'] . '</p>
            </div>
            
            <p><strong>Important:</strong> Please do not forget your User ID. This is an important identifier for all of our events.</p>
            
            <p>This account can be used to:</p>
            <ul>
                <li>Submit abstracts to the PSM</li>
                <li>View registration status</li>
                <li>Download files from the PSM portal</li>
            </ul>
            
            <p>If you experience technical difficulties using the site, please email <a href="mailto:support@psm.org.ph" style="color: #1e5fa8;">support@psm.org.ph</a>.</p>
            
            <p>Kind regards,<br>
            <strong>The Philippine Society for Microbiology, Inc.</strong></p>
        </div>
        <div class="footer">
            <p>Powered by</p>
            <p><strong>Philippine Society for Microbiology</strong></p>
            <p>&copy; ' . date('Y') . ' PSM. All rights reserved.</p>
        </div>
    </div>
</body>
</html>';


        //pass support101
        $this->email->from('notify@psm.org.ph', 'Notifications @PhilSocMicro');
//        $this->email->reply_to('support@psm.org.ph', 'Support PSM');
        $this->email->to($to);
        $this->email->bcc('faoronkenlee@gmail.com');
        $this->email->subject($subject);
        $this->email->message($body);

        return $this->email->send();
    }

    function test_email(){
        $this->load->library('email');
        
        // SMTP Configuration - Modern Gmail/Google Workspace
        // Option 1: Use Gmail App Password (recommended for testing)
        // Go to: https://myaccount.google.com/apppasswords
        // Generate 16-character app password and use it below
        
        $config['protocol'] = 'smtp';
        $config['smtp_host'] = 'smtp.gmail.com';
        $config['smtp_port'] = 587; // Use 587 for TLS
        $config['smtp_user'] = 'notify@psm.org.ph'; // Your Gmail or Google Workspace email
        $config['smtp_pass'] = 'sewfzpfsmzfvaixq'; // 16-character App Password (remove spaces)
        $config['smtp_crypto'] = 'tls';
        $config['smtp_timeout'] = 30;
        $config['charset'] = 'utf-8';
        $config['mailtype'] = 'text';
        $config['wordwrap'] = TRUE;
        $config['crlf'] = "\r\n";
        $config['newline'] = "\r\n";

        // Alternative: Use a different SMTP service
        // Mailtrap (for testing): smtp.mailtrap.io, port 2525
        // SendGrid: smtp.sendgrid.net, port 587
        // Mailgun: smtp.mailgun.org, port 587
        // Amazon SES: email-smtp.region.amazonaws.com, port 587

        $this->email->initialize($config);

        $this->email->from('notify@psm.org.ph', 'PSM Notifications Test');
        $this->email->to('faoronkenlee@gmail.com');
        $this->email->subject('Test Subject - ' . date('Y-m-d H:i:s'));
        $this->email->message('Test Body - this is just a normal test email sent via SMTP.');
        
        echo '<h3>Email Test Results:</h3>';
        if ($this->email->send()) {
            echo '<p style="color: green;">✓ Email sent successfully!</p>';
        } else {
            echo '<p style="color: red;">✗ Email failed to send.</p>';
        }
        echo '<hr>';
        echo '<h4>Debug Information:</h4>';
        echo $this->email->print_debugger(array('headers', 'subject', 'body'));
    }
    public function check_username_exists($username)
    {
        $this->form_validation->set_message('check_username_exists', 'That username is taken. Please choose a different one');
        if ($this->members->check_username_exists($username))
        {
            return TRUE;
        }

        return FALSE;
    }

    // Check if email exists
    public function check_email_exists($email)
    {
        $this->form_validation->set_message('check_email_exists', 'That email is taken. Please use a different one');
        if ($this->members->check_email_exists($email))
        {
            return TRUE;
        }
        return FALSE;
    }

}