<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mass_email extends CI_Controller {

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
        if ($this->input->post('export')) :
            $this->download_csv();
            return;
        endif;

        $data['membership_types'] = $this->members->get_membership_type();
        $data['title'] = 'Export Members | PSM Inc.';
        $data['main_content'] = 'mass_email/emailform';
        $this->load->view('include/template', $data);
    }

    private function download_csv() {
        $msid = trim((string) $this->input->post('msid', TRUE));
        $status = trim((string) $this->input->post('status', TRUE));

        $this->db->select('gp_members.gUID, gp_members.title, gp_members.firstname, gp_members.lastname, gp_members.email, gp_membership.type AS membership_type, gp_members.affiliation, gp_members.contact, gp_members.mobile, gp_members.activated, gp_members.created');
        $this->db->from('gp_members');
        $this->db->join('gp_membership', 'gp_membership.MSID = gp_members.MSID', 'left');

        if ($msid !== '' && ctype_digit($msid)) :
            $this->db->where('gp_members.MSID', (int) $msid);
        endif;

        if ($status === 'active') :
            $this->db->where('gp_members.activated', 1);
        elseif ($status === 'inactive') :
            $this->db->where('gp_members.activated', 0);
        endif;

        $this->db->order_by('gp_members.lastname', 'ASC');
        $this->db->order_by('gp_members.firstname', 'ASC');
        $query = $this->db->get();

        $filename = 'psm-members-' . date('Y-m-d') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($output, array(
            'PSM ID',
            'Title',
            'First Name',
            'Last Name',
            'Email',
            'Membership Type',
            'Affiliation',
            'Contact',
            'Mobile',
            'Status',
            'Date Registered'
        ));

        foreach ($query->result() as $row) :
            fputcsv($output, array(
                $row->gUID,
                $row->title,
                $row->firstname,
                $row->lastname,
                $row->email,
                $row->membership_type,
                $row->affiliation,
                $row->contact,
                $row->mobile,
                $row->activated ? 'Active' : 'Inactive',
                $row->created
            ));
        endforeach;

        fclose($output);
        exit;
    }
}