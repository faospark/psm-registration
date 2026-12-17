<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * This script handles the customers page and login page
 *
 * @author 
 * @copyright 2013
 * 
 */

class Members extends CI_Controller {

    function __construct() {
        parent::__construct();
        if (!$this->authentication->is_logged_in()) :
            $flashdata = array('login_error' => 'Session Expired! You have been Logout.', 'err' => 1);
            $this->session->set_flashdata($flashdata);
            redirect('login');
        endif;
        $this->load->model('member_model', 'members');
    }
    
    public function index() {
        $this->db->select('activated');
        $this->db->from('gp_members');
        $data['memberscount'] = $this->db->count_all_results();
        $data['membership_types'] = $this->members->get_membership_type();
        $data['recent_members'] = $this->members->get_recent_members(10);
        $data['title'] = 'Members Manager';
        $data['main_content'] = 'member/index';
        $this->load->view('include/template',$data);
    }
    private function render_listview($data) {
        $data['membership_types'] = $this->members->get_membership_type();
        $data['main_content'] = 'member/listview';
        $this->load->view('include/template', $data);
    }
    public function fullist() {
        $data['members'] = $this->members->get_members();
        $data['title'] = 'Full list Members';
        $data['num'] = 'all';
        $this->render_listview($data);
    }
	public function recent50() {
		$data['members'] = $this->members->get_members50();
		$data['title'] = 'Recent 50 Members';
		$data['num'] = '50';
		$this->render_listview($data);
	}
    public function recent200() {
        $data['members'] = $this->members->get_members200();
        $data['title'] = 'Recent 200 Members';
        $data['num'] = '200';
        $this->render_listview($data);
    }
    public function recent500() {
        $data['members'] = $this->members->get_members500();
        $data['title'] = 'Recent 500 Members';
        $data['num'] = '500';
        $this->render_listview($data);
    }
	public function recent800() {
		$data['members'] = $this->members->get_members800();
		$data['title'] = 'Recent 800 Members';
		$data['num'] = '800';
		$this->render_listview($data);
	}
    public function letter_atod() {
        $data['members'] = $this->members->get_memberslastAtoD();
        $data['title'] = 'Member list Letter A to D';
        $data['num'] = '200';
        $this->render_listview($data);
    }
    public function letter_etoo() {
        $data['members'] = $this->members->get_memberslastEtoO();
        $data['title'] = 'Member list Letter E to O ';
        $data['num'] = '200';
        $this->render_listview($data);
    }
    public function letter_ptoz() {
        $data['members'] = $this->members->get_memberslastPtoZ();
        $data['title'] = 'Member list Letter P to Z ';
        $data['num'] = '200';
        $this->render_listview($data);
    }
    public function by_letter($letter = '') {
        $letter = strtoupper(substr(trim($letter), 0, 1));
        if (!preg_match('/^[A-Z]$/', $letter)) {
            redirect('members');
        }
        $data['members'] = $this->members->get_members_by_letter($letter);
        $data['active_letter'] = $letter;
        $data['title'] = 'Member list Letter ' . $letter;
        $data['num'] = '200';
        $this->render_listview($data);
    }
    public function search() {
        $query = trim((string) $this->input->get_post('q', TRUE));
        if ($query === '') {
            redirect('members');
        }
        $data['members'] = $this->members->search_members($query);
        $data['search_query'] = $query;
        $data['title'] = 'Search Members: ' . htmlspecialchars($query, ENT_QUOTES, 'UTF-8');
        $data['num'] = 'search';
        $this->render_listview($data);
    }
    public function by_type($msid = 0) {
        $msid = (int) $msid;
        if ($msid <= 0) {
            redirect('members');
        }
        $type_obj = $this->members->get_membership_type_by_id($msid);
        $data['members'] = $this->members->get_members_by_type($msid);
        $data['title'] = 'Members: ' . ($type_obj ? $type_obj->type : 'Type #' . $msid);
        $data['num'] = 'type';
        $this->render_listview($data);
    }
    public function datatable() {
        header('Content-Type: application/json');
        $draw = (int) $this->input->get('draw');
        $start = max(0, (int) $this->input->get('start'));
        $length = (int) $this->input->get('length');
        if ($length <= 0 || $length > 200) {
            $length = 25;
        }

        $search_arr = $this->input->get('search');
        $search = (is_array($search_arr) && isset($search_arr['value'])) ? trim((string) $search_arr['value']) : '';
        $msid = trim((string) $this->input->get('msid'));
        $status = trim((string) $this->input->get('status'));
        $letter = trim((string) $this->input->get('letter'));

        $col_map = array(0 => 'UID', 1 => 'lastname', 2 => 'MSID');
        $order_arr = $this->input->get('order');
        $order_col = 'UID';
        $order_dir = 'DESC';
        if (is_array($order_arr) && isset($order_arr[0]['column'])) {
            $col_idx = (int) $order_arr[0]['column'];
            if (isset($col_map[$col_idx])) {
                $order_col = $col_map[$col_idx];
            }
            $order_dir = (isset($order_arr[0]['dir']) && strtolower($order_arr[0]['dir']) === 'asc') ? 'ASC' : 'DESC';
        }

        $res = $this->members->get_members_datatable($start, $length, $search, $msid, $status, $letter, $order_col, $order_dir);
        $rows = array();
        foreach ($res['data'] as $m) {
            $created_ts = !empty($m->created) ? strtotime((string) $m->created) : FALSE;
            $login_ts = !empty($m->last_login) ? strtotime((string) $m->last_login) : FALSE;
            $rows[] = array(
                'uid' => (int) $m->UID,
                'guid' => (string) ($m->gUID ?? ''),
                'firstname' => (string) ($m->firstname ?? ''),
                'lastname' => (string) ($m->lastname ?? ''),
                'email' => (string) ($m->email ?? ''),
                'msid' => (int) ($m->MSID ?? 0),
                'activated' => !empty($m->activated) ? 1 : 0,
                'created' => $created_ts ? date('M d, Y', $created_ts) : '—',
                'last_login' => ($login_ts && $login_ts > 0) ? date('M d, Y', $login_ts) : 'Never'
            );
        }

        echo json_encode(array(
            'draw' => $draw,
            'recordsTotal' => $res['recordsTotal'],
            'recordsFiltered' => $res['recordsFiltered'],
            'data' => $rows
        ));
    }

    public function change_membership() {
        header('Content-Type: application/json');
        $csrf = array(
            'csrf_name' => $this->security->get_csrf_token_name(),
            'csrf_hash' => $this->security->get_csrf_hash()
        );
        $uid = (int) $this->input->post('uid');
        $msid = (int) $this->input->post('msid');
        if ($uid <= 0 || $msid <= 0) {
            echo json_encode(array_merge(array('status' => 'error', 'message' => 'Invalid parameters.'), $csrf));
            return;
        }
        $type_obj = $this->members->get_membership_type_by_id($msid);
        if (!$type_obj) {
            echo json_encode(array_merge(array('status' => 'error', 'message' => 'Invalid membership type.'), $csrf));
            return;
        }
        if ($this->members->update_membership_type($uid, $msid)) {
            echo json_encode(array_merge(array('status' => 'ok', 'msid' => $msid, 'type' => $type_obj->type), $csrf));
        } else {
            echo json_encode(array_merge(array('status' => 'error', 'message' => 'Failed to update membership.'), $csrf));
        }
    }


    public function add() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('membership', 'Membership', 'trim|required');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean|min_length[4]');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|xss_clean|min_length[4]');
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'trim|required|xss_clean|matches[password]');

        $this->form_validation->set_rules('title', 'Title', 'trim');
        $this->form_validation->set_rules('firstname', 'Firstname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('title', 'Title', 'trim|required|xss_clean');
        $this->form_validation->set_rules('lastname', 'Lastname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('maiden', 'Maiden', 'trim|xss_clean');
        $this->form_validation->set_rules('gender', 'Gender', 'trim|xss_clean');
        $this->form_validation->set_rules('nationality', 'Nationality', 'trim|xss_clean');
        $this->form_validation->set_rules('address', 'Address', 'trim');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|xss_clean|valid_email');
        $this->form_validation->set_rules('contact', 'Contact Number', 'trim|xss_clean');
        $this->form_validation->set_rules('mobile', 'Mobile', 'trim|xss_clean');
        $this->form_validation->set_rules('fax', 'FAX', 'trim|xss_clean');
        $this->form_validation->set_rules('affiliation', 'Institution/Affiliation', 'trim|xss_clean');
        $this->form_validation->set_rules('aff_address', 'Institution/Affiliation Address', 'trim|xss_clean');
        $this->form_validation->set_rules('active', 'Active', 'trim|xss_clean');

        $this->form_validation->set_message('required', 'err');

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
                'activated' => $this->form_validation->set_value('active'),
                'username' => $this->form_validation->set_value('username'),
                'password' => $this->form_validation->set_value('password'),
                'last_ip' => $this->input->ip_address(),
                'last_login' => date('Y-m-d')
            );
            if (!is_null($cUID = $this->authentication->createMember($memberdata))) : // success
                $flashdata = array('members_error' => 'Successfully Added!.');
                $this->session->set_flashdata($flashdata);
                redirect('members');
            else :
                $flashdata = array('members_error' => $this->authentication->get_error_message());
                $this->session->set_flashdata($flashdata);
            endif;
        endif;
        $data['random'] = random_string('alnum', 5);
        $data['membership'] = $this->members->get_membership_type();
        $data['countries'] = $this->authentication->getCountries();
        $data['title'] = 'Add New Member | PSM Inc.';
        $data['main_content'] = 'member/add';
        $this->load->view('include/template',$data);
    }

    public function edit($UID) {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('membership', 'Membership', 'trim|required');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|xss_clean|min_length[4]');
        $this->form_validation->set_rules('cusername', 'cUsername', 'trim|required|xss_clean|min_length[4]');
        $this->form_validation->set_rules('password', 'Password', 'trim|xss_clean');
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'trim|xss_clean|matches[password]');

        $this->form_validation->set_rules('title', 'Title', 'trim|required');
	    $this->form_validation->set_rules('chapter', 'Chapter', 'trim');
	    $this->form_validation->set_rules('division', 'Division', 'trim');
        $this->form_validation->set_rules('firstname', 'Firstname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('lastname', 'Lastname', 'trim|required|xss_clean');
        $this->form_validation->set_rules('maiden', 'Maiden', 'trim|xss_clean');
        $this->form_validation->set_rules('gender', 'Gender', 'trim|xss_clean');
        $this->form_validation->set_rules('nationality', 'Nationality', 'trim');
        $this->form_validation->set_rules('address', 'Address', 'trim');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|xss_clean|valid_email');
        $this->form_validation->set_rules('cemail', 'Email', 'trim|required|xss_clean|valid_email');
        $this->form_validation->set_rules('contact', 'Contact Number', 'trim|xss_clean');
        $this->form_validation->set_rules('mobile', 'Mobile', 'trim|xss_clean');
        $this->form_validation->set_rules('fax', 'FAX', 'trim|xss_clean');
        $this->form_validation->set_rules('affiliation', 'Institution/Affiliation', 'trim|xss_clean');
        $this->form_validation->set_rules('aff_address', 'Institution/Affiliation Address', 'trim|xss_clean');
        $this->form_validation->set_rules('active', 'Active', 'trim|xss_clean');

        $this->form_validation->set_message('required', 'err');
        
        if ($this->form_validation->run()) :    // validation ok
            $memberdata = array(
                'MSID' => $this->form_validation->set_value('membership'),
                'chapter' => $this->form_validation->set_value('chapter'),
                'division' => $this->form_validation->set_value('division'),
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
                'activated' => $this->form_validation->set_value('active'),
                'username' => $this->form_validation->set_value('username'),
                'last_ip' => $this->input->ip_address()
            );
            if ($this->authentication->updateMember(
                    $UID,
                    $this->form_validation->set_value('cemail'),
                    $this->form_validation->set_value('cusername'),
                    $this->form_validation->set_value('password'),
                    $memberdata
                )) : // success
                $flashdata = array('members_error' => 'Successfully Updated!.');
                $this->session->set_flashdata($flashdata);
                redirect(current_url());
            else :
                $flashdata = array('members_error' => $this->authentication->get_error_message());
                $this->session->set_flashdata($flashdata);
            endif;
        endif;

        $data['membership'] = $this->members->get_membership_type();
        $data['countries'] = $this->authentication->getCountries();
        $data['member'] = $this->members->get_member_by_id($UID);
        $data['title'] = 'Update Member | PSM Inc.';
        $data['main_content'] = 'member/edit';
        $this->load->view('include/template',$data);
    }

    function delete($UID) {
        if ($this->members->delete_member($UID)) :
            $flashdata = array('members_error' => 'Member Deleted!.');
            $this->session->set_flashdata($flashdata);
        endif;
        redirect('members');
    }
}
