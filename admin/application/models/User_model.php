<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class User_model extends CI_Model {

    function get_users() {
        $q = $this->db->get('gp_admin_user');
        return $this->get_return_data($q);
    }

    function get_user_by_id($UID) {
        $this->db->where('UID', $UID);
        $query = $this->db->get('gp_admin_user');
        if ($query->num_rows() == 1) :
            return $query->row();
        endif;
        return NULL;
    }

### Login

    function get_user_by_username($login) {
        $this->db->where('username', strtolower($login));
        $this->db->or_where('LOWER(email)=', strtolower($login));
        $q = $this->db->get('gp_admin_user');

        if ($q->num_rows() == 1) {
            return $q->row();
        }
        return NULL;
    }

### Registration
    /**
     * Check if username available for registering
     *
     * @param	string
     * @return	bool
     */

    function is_username_available($username) {
        $this->db->select('1', FALSE);
        $this->db->where('LOWER(username)=', strtolower($username));

        $query = $this->db->get('gp_admin_user');
        return $query->num_rows() == 0;
    }

    /**
     * Check if email available for registering
     *
     * @param	string
     * @return	bool
     */
    function is_email_available($email) {
        $this->db->select('1', FALSE);
        $this->db->where('LOWER(email)=', strtolower($email));

        $query = $this->db->get('gp_admin_user');
        return $query->num_rows() == 0;
    }

    /**
     * Check if email available for registering
     *
     * @param	string
     * @return	bool
     */
    function is_email_exist($email) {
        $this->db->select('1', FALSE);
        $this->db->where('LOWER(email)=', strtolower($email));

        $query = $this->db->get('gp_admin_user');
        return $query->num_rows() == 1;
    }

    function create_user($data) {
        $data['created'] = date('Y-m-d H:i:s');
        if ($this->db->insert('gp_admin_user', $data)) :
            $UID = $this->db->insert_id();
            if ($_FILES['image']['size'] != 0) :
                return $this->save_image($UID);
            endif;
            return TRUE;
        endif;
        return NULL;
    }

    function save_image($UID) {
        $directory = "../uploads/user/";
        $config = $this->set_details_config($directory);
        $this->load->library('Upload', $config);
        $this->upload->initialize($config);

        $upload = $this->upload->do_upload('image');
        $data = $this->upload->data();
        if ($upload === FALSE) :
            $flashdata = array('users_error' => $this->upload->display_errors());
            $this->session->set_flashdata($flashdata);
            redirect('user/add');
        else:
            $user = $this->get_user_by_id($UID);
            if ($user->image) :
                $this->deleteUserImage($user->image);
            endif;
            $newname = url_title($user->username, '-', TRUE) . "_" . $UID . $data['file_ext'];
            $filename = $directory . $data['file_name'];
            chmod($filename, 0777);

            $newfilename = $directory . $newname;
            rename($filename, $newfilename);
            return $this->update_image($UID, $newname);
        endif;
    }

    function set_details_config($directory) {
        $config = array(
            'upload_path' => $directory,
            'allowed_types' => 'gif|jpg|png',
            'max_size' => '0',
            'max_width' => 0,
            'max_height' => 0
        );
        return $config;
    }

    function update_image($UID, $image) {
        $this->db->set('image', $image);
        $this->db->where('UID', $UID);
        $this->db->update('gp_admin_user');
        return $this->db->affected_rows() > 0;
    }

    function update_user($data, $UID) {
        $this->db->where('UID', $UID);
        if ($this->db->update('gp_admin_user', $data)) :
            if ($_FILES['image']['size'] != 0) :
                return $this->save_image($UID);
            endif;
            return TRUE;
        endif;
        return TRUE;
    }

    function delete_user($UID) {
        $user = $this->get_user_by_id($UID);
        $this->db->where('UID', $UID);
        $delete = $this->db->delete('gp_admin_user');
        if ($delete) :
            return $this->deleteUserImage($user->image);
        endif;
    }

    function deleteUserImage($image) {
        $details = "../uploads/user/" . $image;
        @unlink($details);
        return TRUE;
    }

    function reset_password($UID, $hashed_password) {
        $this->db->set('password', $hashed_password);
        $this->db->where('UID', $UID);
        return $this->db->update('gp_admin_user');
    }

    function get_return_data($q) {
        if ($q->num_rows() > 0) :
            return $q->result();
        endif;
        return NULL;
    }

}
