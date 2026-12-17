<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Abstracts extends CI_Controller {

    function __construct() {
        parent::__construct();
        if (!$this->authentication->is_logged_in()) :
            redirect('login');
        endif;
        $this->load->model('abstract_model', 'abstract');
    }

    public function index() {
        $data['files'] = $this->abstract->get_files($this->authentication->get_user_id());
        $member = $this->members->get_member_by_id($this->authentication->get_user_id());
        $data['member'] = $member;
        $data['title'] = 'Abstracts | PSM Inc.';
        $data['main_content'] = 'abstracts/index';
        $this->load->view('include/template',$data);
    }

    function upload_file() {
        $member = $this->members->get_member_by_id($this->authentication->get_user_id());
        $data['member'] = $member;
        $this->load->library('form_validation');
        $this->form_validation->set_rules('title', 'Title', 'trim|required|xss_clean');
        $this->form_validation->set_rules('category1', 'Category 1', 'trim|required');
        $this->form_validation->set_rules('category2', 'Category 2', 'trim|required');
        $this->form_validation->set_rules('category3', 'Category 3', 'trim|required');
        $this->form_validation->set_rules('category4', 'Category 4', 'trim|required');

        if ($this->form_validation->run()) :    // validation ok
            $UID = $this->authentication->get_user_id();
            $filedata = array(
                'UID' => $UID,
                'title' => $this->form_validation->set_value('title'),
                'category1' => $this->form_validation->set_value('category1'),
                'category2' => $this->form_validation->set_value('category2'),
                'category3' => $this->form_validation->set_value('category3'),
                'category4' => $this->form_validation->set_value('category4'),
                'status' => 'pending'
            );
            if (!$this->authentication->validate_upload_file()) :
                $FID = $this->abstract->upload_file($filedata);
                if ($FID) : // success
                    if ($this->abstract_notification($UID, $FID)) :
                        $flashdata = array('message' => 'Abstract Successfully Uploaded!.');
                        $this->session->set_flashdata($flashdata);
                        redirect('abstracts');
                    endif;
                endif;
            else :
                if ($this->authentication->get_error_message()) :
                    $flashdata = array('message' => $this->authentication->get_error_message());
                else :
                    $flashdata = array('message' => 'No File Found! Try Again.');
                endif;
                $this->session->set_flashdata($flashdata);
            endif;
        endif;

        $data['title'] = 'Abstract Upload | PSM Inc.';
        $data['main_content'] = 'abstracts/upload';
        $this->load->view('include/template',$data);
    }

    function delete($FID){
        if ($this->abstract->delete($FID)) :
            $flashdata = array('message' => 'Abstract Deleted!.');
            $this->session->set_flashdata($flashdata);
        endif;
        redirect('abstracts');
    }

    function abstract_notification($UID, $FID){
        $this->load->model('member_model', 'members');
        $member = $this->members->get_member_by_id($UID);
        $abstract = $this->abstract->get_file_by_id($FID);

        $category1 = array('P' => 'Professional', 'NP' => 'Undergraduate');
        $category2 = array('C' => 'Competing', 'NC' => 'Non-competing');
        $category3 = array(
            'OP' => 'Oral presentation',
            'PP' => 'Poster presentation'
        );
        $category4 = array(
            'BM' => 'Basic Microbiology',
            'ME' => 'Microbiology Education',
            'FE' => 'Food Microbiology',
            'MM' => 'Medical Microbiology',
            'VM' => 'Veterinary Microbiology',
            'AgriM' => 'Agricultural Microbiology',
            'AquaM' => 'Aquatic Microbiology',
            'EM' => 'Environmental Microbiology',
            'IM' => 'Industrial Microbiology'
        );

        $to = $member->email;

        $subject = 'Abstract Received | PSM.org.ph';

        $ref = $abstract->category3.'-'.$abstract->category2.'-'.$abstract->category1.'-'.$abstract->FID;
        $body = 'ABSTRACTS' . "\n";
        $body .= 'DATE: '.date('Y-m-d') ."\n";
        $body .= 'Reference no.: '.$ref."\n";                          //<<paper no. assigned by the system>>
        $body .=  $member->firstname . ' ' . $member->lastname."\n";    //<<Author's name>>
        $body .=  $member->affiliation."\n";                            //<<Affiliation>>
        $body .=  $member->aff_address."\n";                            //<<Affiliation address>>
        $body .=  $member->email."\n\n";                                  //<<Email address linked to account>>. \n\n";

        $body .= 'Dear '.$member->title .' '. $member->lastname. ','."\n\n"; //<<Salutation>> <<Lastname>>,

        $body .= 'We acknowledge receipt of your abstract for the PSM Annual Convention and Scientific Meeting for this Fiscal Year .'."\n\n";
        $body .= 'Below are the abstract details. If the information is not shown in this message, please contact support@psm.org.ph.' . "\n\n";

        $body .= 'Abstract Details' . "\n\n";

        $body .= 'Reference no.: '.$ref."\n";
        $body .= 'Title: '.$abstract->title."\n";
        $body .= 'Status: Under Review'."\n";
        $body .= 'Presentation type: ' .$category1[$abstract->category1] . ' ' .
                                        $category2[$abstract->category2] . ' ' .
                                        $category3[$abstract->category3]."\n";
        $body .= 'Section: '.$category4[$abstract->category4]."\n\n";

        $body .= 'You will be notified regarding the acceptance of your submission starting April 30 (estimated date).'."\n\n";

        $body .= 'Thank you for your interest.'."\n\n";

        $body .= 'Yours sincerely.'."\n\n";

        $body .= 'PSM Annual Convention and Scientific Meeting'."\n";
        $body .= 'Technical Secretariat'."\n\n";

        $body .= 'https://www.psm.org.ph';

        $this->load->library('email');

        $config['protocol'] = 'sendmail';
        $config['mailpath'] = '/usr/sbin/sendmail';
        $config['charset'] = 'iso-8859-1';
        $config['mailtype'] = 'html';
        $config['wordwrap'] = TRUE;

        $this->email->initialize($config);
        $this->email->clear(TRUE);
        //pass support101
        $this->email->from('notify@psm.org.ph', 'Notifications @PhilSocMicro');
        $this->email->reply_to('support@psm.org.ph', 'Support PSM');
        $this->email->to($to);
        $this->email->bcc('faoronkenlee@gmal.com');

        $this->email->subject($subject);
        $this->email->message(nl2br($body));

        if ($this->email->send()) :
            $fto = NULL;
            $attach = './uploads/abstracts/'.$abstract->filename;
            if ($abstract->category3 === 'PP') :
                $fto = 'administrator@psm.org.ph';
            endif;
            if (($abstract->category3 === 'OP') && ($abstract->category2 === 'C')) :
                $fto = 'administrator@psm.org.ph';
            endif;
            if (($abstract->category3 === 'OP') && ($abstract->category2 === 'NC')) :
                $fto = 'administrator@psm.org.ph';
            endif;
            if ($fto):
                return $this->forward_abstract_submission($fto, $subject, $body, $attach);
            else :
                return TRUE;
            endif;
        endif;
    }

    function forward_abstract_submission($fto, $subject, $body, $attach){
        $this->load->library('email');

        $config['protocol'] = 'sendmail';
        $config['mailpath'] = '/usr/sbin/sendmail';
        $config['charset'] = 'iso-8859-1';
        $config['mailtype'] = 'html';
        $config['wordwrap'] = TRUE;

        $this->email->initialize($config);
        $this->email->clear(TRUE);
        //pass support101
        $this->email->from('notify@psm.org.ph', 'Notifications @PhilSocMicro');
        $this->email->reply_to('support@psm.org.ph', 'Support PSM');
        $this->email->to($fto);
        //old output
        $this->email->bcc('faoronkenlee@gmail.com');

        $this->email->subject($subject);
        $this->email->message(nl2br($body));

        $this->email->attach($attach);

        return $this->email->send();
        //return $this->email->print_debugger();
     }
}