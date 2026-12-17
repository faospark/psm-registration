<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Invitations extends CI_Controller {
    
    function __construct() {
        parent::__construct();
        if (!$this->authentication->is_logged_in()) :
            redirect('login');
        endif;
         //$this->load->model('invitation_model', 'invitation');
    }

    public function index() {
        $data['title'] = 'Invitations | PSM Inc.';
        $data['main_content'] = 'invitation/index';
        $this->load->view('include/template',$data);
    }

    public function view($IID){
        $this->load->model('member_model', 'members');
        $data['member'] = $this->members->get_member_by_id($this->authentication->get_user_id());
        $data['title'] = 'Invitation';

//        ini_set('memory_limit','128M'); // boost the memory limit if it's low <img src="https://davidsimpson.me/wp-includes/images/smilies/icon_wink.gif" alt=";)" class="wp-smiley">
        //$this->load->view('invitation/invitation', $data); // render the view into HTML
//        $html = $this->load->view('invitation/invitation'.$IID, $data, true); // render the view into HTML
//        $mpdf->showImageErrors = true;
//        $this->load->library('pdf');
//
//        $pdf = $this->pdf->load();
//        $pdf->WriteHTML($html); // write the HTML into the PDF
//        echo $pdf->Output(); // save to file because we can

//         echo $pdf->Output(); // save to file because we can
        $html = $this->load->view('invitation/invitation'.$IID, $data, true); // render the view into HTML
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->WriteHTML($html); // write the HTML into the PDF
//        echo $pdf->Output(); // save to file because we can

         echo $mpdf->Output('PSM-Invitation.pdf', 'I'); // save to file because we can
    }
}

/* End of file _index.php */
/* Location: ./application/controllers/_index.php */