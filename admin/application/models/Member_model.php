<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Member_model extends CI_Model {

    function get_members() {
        $q = $this->db->get('gp_members');
        return $this->get_return_data($q);
    }
	function get_members50() {
		$this->db->order_by('UID','DESC');
		$this->db->limit('50');
		$q = $this->db->get('gp_members');
		return $this->get_return_data($q);
	}
	function get_recent_members($limit = 10) {
		$this->db->select('UID, gUID, firstname, lastname, email, MSID, activated, created, last_login');
		$this->db->order_by('UID', 'DESC');
		$this->db->limit((int) $limit);
		$q = $this->db->get('gp_members');
		return $this->get_return_data($q);
	}
    function get_members200() {
        $this->db->order_by('UID','DESC');
        $this->db->limit('200');
        $q = $this->db->get('gp_members');
        return $this->get_return_data($q);
    }
    function get_members500() {
        $this->db->order_by('UID','DESC');
        $this->db->limit('500');
        $q = $this->db->get('gp_members');
        return $this->get_return_data($q);
    }
	function get_members800() {
		$this->db->order_by('UID','DESC');
		$this->db->limit('800');
		$q = $this->db->get('gp_members');
		return $this->get_return_data($q);
	}
    function get_memberslastAtoD() {
        $q = $this->db->query("SELECT * FROM `gp_members` WHERE `lastname` REGEXP '^[A-D]' ORDER BY `UID` DESC");
        return $this->get_return_data($q);
    }
    function get_memberslastEtoO() {
        $q = $this->db->query("SELECT * FROM `gp_members` WHERE `lastname` REGEXP '^[E-O]' ORDER BY `UID` DESC");
        return $this->get_return_data($q);
    }
    function get_memberslastPtoZ() {
        $q = $this->db->query("SELECT * FROM `gp_members` WHERE `lastname` REGEXP '^[P-Z]' ORDER BY `UID` DESC");
        return $this->get_return_data($q);
    }
    function get_members_by_letter($letter) {
        $letter = strtoupper(substr(trim($letter), 0, 1));
        if (!preg_match('/^[A-Z]$/', $letter)) {
            return NULL;
        }
        $this->db->like('lastname', $letter, 'after');
        $this->db->order_by('lastname', 'ASC');
        $this->db->order_by('firstname', 'ASC');
        $q = $this->db->get('gp_members');
        return $this->get_return_data($q);
    }
    function search_members($query) {
        $query = trim($query);
        if ($query === '') {
            return NULL;
        }
        $this->db->like('firstname', $query);
        $this->db->or_like('lastname', $query);
        $this->db->or_like('email', $query);
        $this->db->or_like('username', $query);
        $this->db->or_like('gUID', $query);
        $this->db->order_by('lastname', 'ASC');
        $this->db->order_by('firstname', 'ASC');
        $this->db->limit(500);
        $q = $this->db->get('gp_members');
        return $this->get_return_data($q);
    }
    function get_members_by_type($msid) {
        $this->db->where('MSID', (int) $msid);
        $this->db->order_by('lastname', 'ASC');
        $this->db->order_by('firstname', 'ASC');
        $q = $this->db->get('gp_members');
        return $this->get_return_data($q);
    }
    function update_membership_type($UID, $MSID) {
        $this->db->set('MSID', (int) $MSID);
        $this->db->where('UID', (int) $UID);
        return $this->db->update('gp_members');
    }

    function get_members_datatable($start = 0, $length = 25, $search = '', $msid = '', $status = '', $letter = '', $order_col = 'UID', $order_dir = 'DESC') {
        $allowed_cols = array('UID', 'lastname', 'MSID', 'created', 'last_login');
        if (!in_array($order_col, $allowed_cols, TRUE)) {
            $order_col = 'UID';
        }
        $order_dir = (strtoupper($order_dir) === 'ASC') ? 'ASC' : 'DESC';

        $recordsTotal = (int) $this->db->count_all('gp_members');

        $apply_filters = function() use ($search, $msid, $status, $letter) {
            if ($msid !== '' && (int) $msid > 0) {
                $this->db->where('MSID', (int) $msid);
            }
            if ($status === '1' || $status === '0') {
                $this->db->where('activated', (int) $status);
            }
            if ($letter !== '' && preg_match('/^[A-Z]$/i', $letter)) {
                $this->db->like('lastname', strtoupper($letter), 'after');
            }
            if ($search !== '') {
                $this->db->group_start();
                $this->db->like('firstname', $search);
                $this->db->or_like('lastname', $search);
                $this->db->or_like('email', $search);
                $this->db->or_like('username', $search);
                $this->db->or_like('gUID', $search);
                if (ctype_digit($search)) {
                    $this->db->or_where('UID', (int) $search);
                }
                $this->db->group_end();
            }
        };

        $this->db->from('gp_members');
        $apply_filters();
        $recordsFiltered = (int) $this->db->count_all_results();

        $this->db->select('UID, gUID, firstname, lastname, email, username, MSID, activated, created, last_login');
        $this->db->from('gp_members');
        $apply_filters();
        $this->db->order_by($order_col, $order_dir);
        if ($order_col === 'lastname') {
            $this->db->order_by('firstname', $order_dir);
        }
        if ($length > 0) {
            $this->db->limit((int) $length, max(0, (int) $start));
        }
        $q = $this->db->get();

        return array(
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $q->result()
        );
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

    function save_image($UID) {
        $directory = '../uploads/member/';
        $config = $this->set_details_config($directory);
        $this->load->library('Upload', $config);
        $this->upload->initialize($config);

        $upload = $this->upload->do_upload('image');
        $data = $this->upload->data();
        if ($upload === FALSE) :
            $flashdata = array('members_error' => $this->upload->display_errors());
            $this->session->set_flashdata($flashdata);
            redirect('members');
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

    function set_details_config($directory) {
        $config = array(
            'upload_path' => $directory,
            'allowed_types' => 'gif|jpg|png',
            'max_size' => 0,
            'max_width' => 0,
            'max_height' => 0
        );
        return $config;
    }

    function update_image($UID, $image) {
        $this->db->set('image', $image);
        $this->db->where('UID', $UID);
        $this->db->update('gp_members');
        return $this->db->affected_rows() > 0;
    }

    function updatemember($UID, $data) {
        $this->db->where('UID', $UID);
        if ($this->db->update('gp_members', $data)) :
            if ($_FILES['image']['size'] != 0) :
                return $this->save_image($UID);
            endif;
            return TRUE;
        endif;
        return TRUE;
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
        $details = "../uploads/member/$image";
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

}
