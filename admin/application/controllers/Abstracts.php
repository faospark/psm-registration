<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Abstracts extends CI_Controller {

    function __construct() {
        parent::__construct();
        if (!$this->authentication->is_logged_in()) :
            $flashdata = array('login_error' => 'Session Expired! You have been Logout.', 'err' => 1);
            $this->session->set_flashdata($flashdata);
            redirect('login');
        endif;
        $this->load->model('abstract_model', 'abstract');
    }

    public function index() {
        $data['cat1'] = NULL;
        $data['cat2'] = NULL;
        $data['cat3'] = NULL;
        $data['cat4'] = NULL;
        $data['files'] = $this->abstract->get_files();
        $data['title'] = 'Abstracts | PSM Inc.';
        $data['main_content'] = 'abstracts/index';
        $this->load->view('include/template',$data);
    }

    public function details($FID){
        $this->load->helper('text');
        $this->load->library('form_validation');
	    $this->form_validation->set_rules('status', 'Status', 'trim|required');
//        $this->form_validation->set_rules('status', 'Status', 'trim');
//        if ($this->form_validation->run()) :
//            $abstruct['status'] = $this->form_validation->set_value('status');
//            $this->abstract->update_abstruct($FID, $abstruct);
//            redirect('abstracts');
//        endif;

	    if ($this->form_validation->run()) :    // validation ok
		    $abstruct = array(
			    'status' => $this->form_validation->set_value('status'),
		    );
		    if ($this->abstract->update_abstruct($FID, $abstruct)) : // success
			    $flashdata = array('message' => 'Abstract updated Updated!');
			    $this->session->set_flashdata($flashdata);
			    redirect(current_url());
		    endif;
	    endif;

        $data['abstract'] = $this->abstract->get_file($FID);
        $data['title'] = 'Abstract Details| PSM Inc.';
        $data['main_content'] = 'abstracts/details';
        $this->load->view('include/template',$data);
    }
    function delete($FID) {
        if ($this->abstract->delete($FID)) :
            $flashdata = array('message' => 'Entry Deleted!.');
            $this->session->set_flashdata($flashdata);
        endif;
        redirect('abstracts');
    }

    public function filtered_search() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('cat1', 'Category 1', 'trim');
        $this->form_validation->set_rules('cat2', 'Category 2', 'trim');
        $this->form_validation->set_rules('cat3', 'Category 3', 'trim');
        $this->form_validation->set_rules('cat4', 'Category 4', 'trim');
        if ($this->form_validation->run()) :
            $cat1 = $this->form_validation->set_value('cat1');
            $cat2 = $this->form_validation->set_value('cat2');
            $cat3 = $this->form_validation->set_value('cat3');
            $cat4 = $this->form_validation->set_value('cat4');
            if (empty($cat1)) :
                $cat1 = 'all';
            endif;
            if (empty($cat2)) :
                $cat2 = 'all';
            endif;
            if (empty($cat3)) :
                $cat3 = 'all';
            endif;
            if (empty($cat4)) :
                $cat4 = 'all';
            endif;
            redirect("abstracts/search/$cat1/$cat2/$cat3/$cat4");
        endif;
    }

    public function search($s1, $s2, $s3, $s4){
        if ($s1 == 'all') :
            $s1 = '';
        endif;
        if ($s2 == 'all') :
            $s2 = '';
        endif;
        if ($s3 == 'all') :
            $s3 = '';
        endif;
        if ($s4 == 'all') :
            $s4 = '';
        endif;

        $data['cat1'] = $s1;
        $data['cat2'] = $s2;
        $data['cat3'] = $s3;
        $data['cat4'] = $s4;
        $data['files'] = $this->abstract->get_files_by_cat($s1, $s2, $s3, $s4);
        $data['title'] = 'Abstracts | PSM Inc.';
        $data['main_content'] = 'abstracts/index';

        $this->load->view('include/template',$data);
    }

    public function downloads(){
        $data['date_from'] = NULL;
        $data['date_to'] = NULL;
        $data['cat1'] = NULL;
        $data['cat2'] = NULL;
        $data['cat3'] = NULL;
        $data['cat4'] = NULL;
        $data['files'] = $this->abstract->get_files();
        $data['title'] = 'Abstracts | PSM Inc.';
        $data['main_content'] = 'abstracts/downloads';
        $this->load->view('include/template',$data);
    }

    public function downloads_filtered_search() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('dfrom', 'From Date', 'trim');
        $this->form_validation->set_rules('dto', 'TO Date', 'trim');
        $this->form_validation->set_rules('cat1', 'Category 1', 'trim');
        $this->form_validation->set_rules('cat2', 'Category 2', 'trim');
        $this->form_validation->set_rules('cat3', 'Category 3', 'trim');
        $this->form_validation->set_rules('cat4', 'Category 4', 'trim');
        if ($this->form_validation->run()) :
            $dfrom = $this->form_validation->set_value('dfrom');
            $dto = $this->form_validation->set_value('dto');
            $cat1 = $this->form_validation->set_value('cat1');
            $cat2 = $this->form_validation->set_value('cat2');
            $cat3 = $this->form_validation->set_value('cat3');
            $cat4 = $this->form_validation->set_value('cat4');
            if (empty($dfrom)) :
                $dfrom = 'all';
            endif;
            if (empty($dto)) :
                $dto = 'all';
            endif;
            if (empty($cat1)) :
                $cat1 = 'all';
            endif;
            if (empty($cat2)) :
                $cat2 = 'all';
            endif;
            if (empty($cat3)) :
                $cat3 = 'all';
            endif;
            if (empty($cat4)) :
                $cat4 = 'all';
            endif;
            redirect("abstracts/downloads-search/$dfrom/$dto/$cat1/$cat2/$cat3/$cat4");
        endif;
    }

    public function downloads_search($dfrom, $dto, $s1, $s2, $s3, $s4){
        if ($dfrom == 'all') :
            $dfrom = '';
        endif;
        if ($dto == 'all') :
            $dto = '';
        endif;
        if ($s1 == 'all') :
            $s1 = '';
        endif;
        if ($s2 == 'all') :
            $s2 = '';
        endif;
        if ($s3 == 'all') :
            $s3 = '';
        endif;
        if ($s4 == 'all') :
            $s4 = '';
        endif;

        $data['date_from'] = $dfrom;
        $data['date_to'] = $dto;
        $data['cat1'] = $s1;
        $data['cat2'] = $s2;
        $data['cat3'] = $s3;
        $data['cat4'] = $s4;
        $data['files'] = $this->abstract->get_files_downloads($dfrom, $dto, $s1, $s2, $s3, $s4);
        $data['title'] = 'Abstracts | PSM Inc.';
        $data['main_content'] = 'abstracts/downloads';

        $this->load->view('include/template',$data);
    }

    public function process_downloads(){
        $selections = $this->input->post('selection', TRUE);
        print_r($selections);

        $dfiles='';
        if (is_array($selections)) :
            foreach($selections as $selected):
                $file_details['path'] = '../uploads/abstracts/'.$selected;
                $file_details['fname'] = $selected;
                $dfiles[] = $file_details;
            endforeach;
        endif;

        if (is_array($dfiles)):
            $zipname = date('Ymd-his').'.zip';
            $zipfullname = '../uploads/downloads/'.$zipname;
            $zip = new ZipArchive;
            $zip->open($zipfullname, ZipArchive::CREATE|ZipArchive::OVERWRITE);
            foreach ($dfiles as $file) {
                if (file_exists($file['path'])) :
                    $zip->addFile($file['path'], $file['fname']);
                else :
                    echo 'The File Does Not Exist.';
                endif;
            }

            if ($zip->close()) :
                redirect(external_url().'uploads/downloads/'.$zipname);
            endif;
        endif;
    }
}
