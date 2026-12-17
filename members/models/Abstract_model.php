<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Abstract_model extends CI_Model {

    function get_files($UID){
        $this->db->where('UID', $UID);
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
                return $this->save_file($FID);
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
            $this->delete($FID);
            $flashdata = array('message' => $this->upload->display_errors());
            $this->session->set_flashdata($flashdata);
            redirect('abstracts');
        else:
            $file = $this->get_file_by_id($FID);
            if ($file->file) :
                $this->delete_file($file->file);
            endif;
            $newname = $file->category3.'-'.$file->category2.'-'.$file->category1.'-'.$FID.$data['file_ext'];
            $filename = $directory . $data['file_name'];
            chmod($filename, 0777);

            $newfilename = $directory . $newname;
            rename($filename, $newfilename);
            return $this->update_file($FID, $newname);
        endif;
    }

    function set_details_config($directory) {
        $type = 'doc|docx';
        $config = array(
            'upload_path' => $directory,
            'allowed_types' => $type,
            'max_size' => 0
        );
        return $config;
    }

    function update_file($FID, $file) {
        $this->db->set('file', $file);
        $this->db->set('filename', $file);
        $this->db->where('FID', $FID);
        $this->db->update('gp_abstracts');
        if ($this->db->affected_rows() > 0) :
            return $FID;
        endif;
        return FALSE;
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
        return TRUE;
    }
}