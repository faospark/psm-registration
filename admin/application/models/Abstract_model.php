<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Abstract_model extends CI_Model {

    function get_files(){
        $this->db->select('
            gp_abstracts.FID,
            gp_members.firstname,
            gp_members.lastname,
            gp_abstracts.filename,
            gp_abstracts.category1,
            gp_abstracts.category2,
            gp_abstracts.category3,
            gp_abstracts.category4,
            gp_abstracts.date,
            gp_abstracts.file,
            gp_abstracts.status
        ',TRUE);
        $this->db->join('gp_members', 'gp_members.UID = gp_abstracts.UID', 'inner');
        $query = $this->db->get('gp_abstracts');
        if ($query->num_rows() > 0) :
            return $query->result();
        endif;
        return NULL;
    }

    function get_file($FID){
        $this->db->select('
            gp_abstracts.FID,
            gp_members.firstname,
            gp_members.lastname,
            gp_abstracts.filename,
            gp_abstracts.category1,
            gp_abstracts.category2,
            gp_abstracts.category3,
            gp_abstracts.category4,
            gp_abstracts.title,
            gp_abstracts.date,
            gp_abstracts.file,
            gp_abstracts.status
        ',TRUE);
        $this->db->where('gp_abstracts.FID', $FID);
        $this->db->join('gp_members', 'gp_members.UID = gp_abstracts.UID', 'inner');
        $query = $this->db->get('gp_abstracts');
        if ($query->num_rows() == 1) :
            return $query->row();
        endif;
        return NULL;
    }

    function update_abstruct($FID, $file) {
        $this->db->where('FID', $FID);
        return $this->db->update('gp_abstracts', $file);
    }

    function get_files_by_cat($cat1, $cat2, $cat3, $cat4){
        $this->db->select('
            gp_abstracts.FID,
            gp_members.firstname,
            gp_members.lastname,
            gp_abstracts.filename,
            gp_abstracts.category1,
            gp_abstracts.category2,
            gp_abstracts.category3,
            gp_abstracts.category4,
            gp_abstracts.date,
            gp_abstracts.file
        ',TRUE);
        if ($cat1) :
            $this->db->where('category1', $cat1);
        endif;
        if ($cat2) :
            $this->db->where('category2', $cat2);
        endif;
        if ($cat3) :
            $this->db->where('category3', $cat3);
        endif;
        if ($cat4) :
            $this->db->where('category4', $cat4);
        endif;
        $this->db->join('gp_members', 'gp_members.UID = gp_abstracts.UID', 'inner');
        $query = $this->db->get('gp_abstracts');
        if ($query->num_rows() > 0) :
            return $query->result();
        endif;
        return NULL;
    }

    function get_files_downloads($dfrom, $dto, $cat1, $cat2, $cat3, $cat4){
        $this->db->select('
            gp_abstracts.FID,
            gp_members.firstname,
            gp_members.lastname,
            gp_abstracts.filename,
            gp_abstracts.category1,
            gp_abstracts.category2,
            gp_abstracts.category3,
            gp_abstracts.category4,
            gp_abstracts.date,
            gp_abstracts.file
        ',TRUE);
        if (($dfrom)&&($dto)) :
            $this->db->where('date BETWEEN "'. date('Y-m-d', strtotime($dfrom)). '" and "'. date('Y-m-d', strtotime($dto)).'"');
        endif;
        if ($cat1) :
            $this->db->where('category1', $cat1);
        endif;
        if ($cat2) :
            $this->db->where('category2', $cat2);
        endif;
        if ($cat3) :
            $this->db->where('category3', $cat3);
        endif;
        if ($cat4) :
            $this->db->where('category4', $cat4);
        endif;
        $this->db->join('gp_members', 'gp_members.UID = gp_abstracts.UID', 'inner');
        $query = $this->db->get('gp_abstracts');
        if ($query->num_rows() > 0) :
            return $query->result();
        endif;
        return NULL;
    }

    function get_file_by_id($FID) {
        $this->db->where('FID', $FID);
        $query = $this->db->get('gp_abstracts');
        if ($query->num_rows() == 1) :
            return $query->row();
        endif;
        return NULL;
    }

    function upload_file($data) {
        $data['date'] = date('Y-m-d H:i:s');
        if ($this->db->insert('gp_abstracts', $data)) :
            $FID = $this->db->insert_id();
            if ($_FILES['rawfile']['size'] != 0) :
                $this->save_file($FID);
            endif;
            return $FID;
        endif;
        return NULL;
    }

    function save_file($FID) {
        $directory = 'uploads/abstracts/';
        $config = $this->set_details_config($directory);
        $this->load->library('Upload', $config);
        $this->upload->initialize($config);

        $upload = $this->upload->do_upload('rawfile');
        $data = $this->upload->data();
        if ($upload === FALSE) :
            $flashdata = array('message' => $this->upload->display_errors());
            $this->session->set_flashdata($flashdata);
            redirect('abstracts');
        else:
            $file = $this->get_file_by_id($FID);
            if ($file->file) :
                $this->delete_file($file->file);
            endif;
            $newname = url_title($file->category3.'-'.$file->category2.'-'.$file->category1, '-', TRUE) . '-' . $FID . $data['file_ext'];
            $filename = $directory . $data['file_name'];
            chmod($filename, 0777);

            $newfilename = $directory . $newname;
            rename($filename, $newfilename);
            return $this->update_file($FID, $newname);
        endif;
    }

    function set_details_config($directory) {
        $type = 'txt|pdf|doc|rtf|xls|ppt|odt|ods';
        $config = array(
            'upload_path' => $directory,
            'allowed_types' => $type,
            'max_size' => '0',
            'max_width' => 0,
            'max_height' => 0
        );
        return $config;
    }

    function update_file($FID, $file) {
        $this->db->set('file', $file);
        $this->db->where('FID', $FID);
        $this->db->update('gp_abstracts');
        return $this->db->affected_rows() > 0;
    }

    function delete_file($file) {
        $files = 'uploads/abstracts/' . $file;
        @unlink($files);
        return TRUE;
    }

    function delete($FID) {
        $file = $this->get_file_by_id($FID);
        $this->db->where('FID', $FID);
        $delete = $this->db->delete('gp_abstracts');
        if ($delete) :
            return $this->delete_file($file->file);
        endif;
    }
}