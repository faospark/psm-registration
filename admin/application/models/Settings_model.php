<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Settings_model extends CI_Model {

    function get_memberships(){
        $this->db->order_by('created', 'desc');
        $query = $this->db->get('gp_membership');
        if ($query->num_rows() > 0) :
            return $query->result();
        endif;
        return NULL;
    }

    function get_membership($MSID){
        $this->db->where('MSID', $MSID);
        $query = $this->db->get('gp_membership');
        if ($query->num_rows() == 1) :
            return $query->row();
        endif;
        return NULL;
    }

    function add_membership_type($data){
        $data['created'] = date('Y-m-d H:i:s');
        if ($this->db->insert('gp_membership', $data)) :
            return $this->db->insert_id();
        endif;
        return NULL;
    }
    function update_membership_type($data, $MSID){
        $this->db->where('MSID', $MSID);
        if ($this->db->update('gp_membership', $data)) :
            return $this->db->insert_id();
        endif;
        return NULL;
    }

    function delete_membership_type($MSID){
        $this->db->where('MSID', $MSID);
        return $this->db->delete('gp_membership');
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
            $newname = url_title($file->filename, '-', TRUE) . '_' . $FID . $data['file_ext'];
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