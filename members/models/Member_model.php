<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Member_model extends CI_Model {

    function get_members() {
        $q = $this->db->get('gp_members');
        return $this->get_return_data($q);
    }

    function get_member_by_id($UID) {
        $this->db->where('UID', $UID);
        $query = $this->db->get('gp_members');
        if ($query->num_rows() == 1) :
            return $query->row();
        endif;
        return NULL;
    }

    function get_membership_type(){
        $this->db->where('publish', 1);
        $q = $this->db->get('gp_membership');
        return $this->get_return_data($q);
    }
    function get_membership_type_by_id($MSID) {
        $this->db->where('gp_membership.MSID', $MSID);
        $query = $this->db->get('gp_membership');
        if ($query->num_rows() == 1) :
            return $query->row();
        endif;
        return NULL;
    }
### Login

    function get_member_by_username($login) {
        $this->db->where('username', strtolower($login));
        $this->db->or_where('LOWER(email)=', strtolower($login));
        $q = $this->db->get('gp_members');

        if ($q->num_rows() == 1) {
            return $q->row();
        }
        return NULL;
    }

### Registration
    /**
     * Check if member name available for registering
     *
     * @param	string
     * @return	bool
     */

    function is_username_available($username) {
        $this->db->select('1', FALSE);
        $this->db->where('LOWER(username)=', strtolower($username));

        $query = $this->db->get('gp_members');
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

        $query = $this->db->get('gp_members');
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

        $query = $this->db->get('gp_members');
        return $query->num_rows() == 1;
    }

    function create_member($data) {
        $data['created'] = date('Y-m-d H:i:s');
        if ($this->db->insert('gp_members', $data)) :
            $UID = $this->db->insert_id();
            if ($_FILES['image']['size'] != 0) :
                $this->save_image($UID);
            endif;
            return $this->update_user_id($UID);
        endif;
        return NULL;
    }

    function update_user_id($UID){
        $dig5 = strlen($UID);
        $x = '';
        if ($dig5 < 5 ) :
            $i = $dig5;
            for($i; $i < 5; $i++) :
                $x .= '0';
            endfor;
        endif;
        $gUID = date('Y') . '-' .$x.$UID;
        $this->db->set('gUID', $gUID);
        $this->db->where('UID', $UID);
        $this->db->update('gp_members');
        return $gUID;
    }
    
        function set_details_config($directory) {
        $config = array(
            'upload_path' => $directory,
            'allowed_types' => 'gif|jpg|png',
            'max_size' => 1024,
            'max_width' => 500,
            'max_height' => 500
        );
        return $config;
    }


    function save_image($UID) {
        $directory = "uploads/member/";
        $config = $this->set_details_config($directory);
        $this->load->library('Upload', $config);
        $this->upload->initialize($config);

        $upload = $this->upload->do_upload('image');
        $data = $this->upload->data();
        if ($upload === FALSE) :
            $flashdata = array('members_error' => $this->upload->display_errors());
            $this->session->set_flashdata($flashdata);
            redirect(current_url());
        else:
            $member = $this->get_member_by_id($UID);
            if ($member->image) :
                $this->deleteUserImage($member->image);
            endif;
            $newname = url_title($member->username, '-', TRUE) . "_" . $UID . $data['file_ext'];
            $filename = $directory . $data['file_name'];
            chmod($filename, 0777);

            $newfilename = $directory . $newname;
            rename($filename, $newfilename);
            return $this->update_image($UID, $newname);
        endif;
    }


    function update_image($UID, $image) {
        $this->db->set('image', $image);
        $this->db->where('UID', $UID);
        $this->db->update('gp_members');
        return $this->db->affected_rows() > 0;
    }

    function updateMember($UID, $data) {
        $this->db->where('UID', $UID);
        if ($this->db->update('gp_members', $data)) :
            if ($_FILES['image']['size'] != 0) :
                return $this->save_image($UID);
            endif;
            return TRUE;
        endif;
        return TRUE;
    }

    function activateAccount($UID) {
        $this->db->set('activated', 1);
        $this->db->where('UID', $UID);
        return $this->db->update('gp_members');
    }

    function lastLogin($UID){
        $this->db->set('last_login', date('Y-m-d H:i:s'));
        $this->db->where('UID', $UID);
        return $this->db->update('gp_members');
    }

    function delete_member($UID) {
        $member = $this->get_member_by_id($UID);
        $this->db->where('UID', $UID);
        $delete = $this->db->delete('gp_members');
        if ($delete) :
            return $this->deleteUserImage($member->image);
        endif;
    }

    function deleteUserImage($image) {
        $details = "../uploads/member/" . $image;
        @unlink($details);
        return TRUE;
    }

    function reset_password($UID, $hashed_password) {
        $this->db->set('password', $hashed_password);
        $this->db->where('UID', $UID);
        return $this->db->update('gp_members');
    }

    function get_return_data($q) {
        if ($q->num_rows() > 0) :
            return $q->result();
        endif;
        return NULL;
    }
    // Check username exists
    public function check_username_exists($username)
    {
        $this->load->model('member_model', 'members');
        $query = $this->db->get_where('gp_members', array('username' => $username));
        if (empty($query->row_array()))
        {
            return TRUE;
        }

        return FALSE;
    }

    // Check email exists
    public function check_email_exists($email)
    {
        $this->load->model('member_model', 'members');
        $query = $this->db->get_where('gp_members', array('email' => $email));
        if (empty($query->row_array()))
        {
            return TRUE;
        }

        return FALSE;
    }

}
