<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Events extends CI_Controller {

	public function __construct() {
		parent::__construct();
		if (!$this->authentication->is_logged_in()) :
			redirect('login');
		endif;
		$this->load->model('event_model', 'event');
	}

	public function index() {
		$this->load->model('member_model', 'members');
		$member = $this->members->get_member_by_id($this->authentication->get_user_id());
		$data['membership'] = $this->members->get_membership_type_by_id($member->MSID);
		$data['member'] = $member;
		$data['events'] = $this->event->get_events_by_UID($this->authentication->get_user_id());
		$data['title'] = 'Events | PSM Inc.';
		$data['main_content'] = 'event/index';
		$this->load->view('include/template',$data);
	}
	public function view_event_history(){
		$this->load->model('member_model', 'members');
		$member = $this->members->get_member_by_id($this->authentication->get_user_id());
		$data['membership'] = $this->members->get_membership_type_by_id($member->MSID);
		$data['member'] = $member;
		$data['events'] = $this->event->get_events_by_UID($this->authentication->get_user_id());
		$data['title'] = 'Event History | PSM Inc.';
		$data['main_content'] = 'event/history';
		$this->load->view('include/template',$data);
	}

	public function make_event(){
		$this->load->model('member_model', 'members');
		$member = $this->members->get_member_by_id($this->authentication->get_user_id());
		$data['membership'] = $this->members->get_membership_type_by_id($member->MSID);
		$data['member'] = $member;

		$this->load->library('form_validation');
		$this->form_validation->set_rules('amount', 'Amount', 'trim');
		$this->form_validation->set_rules('event_type', 'Event Type', 'trim');
		$this->form_validation->set_rules('txnature', 'Tx Nature', 'trim');
		$this->form_validation->set_rules('date', 'Date Paid', 'trim');
		$this->form_validation->set_rules('paid', 'Amount Paid', 'trim');
		$this->form_validation->set_rules('branch', 'Branch', 'trim');
		$this->form_validation->set_rules('notes', 'Notes', 'trim');
		$this->form_validation->set_message('required', 'err');

		if ($this->form_validation->run()) :    // validation ok
			$eventdata = array(
				'UID' => $member->UID,
				'MSID' => $member->MSID,
				'amount' => round($this->form_validation->set_value('amount'), 2),
				'event_type' => $this->form_validation->set_value('event_type'),
				'txnature' => $this->form_validation->set_value('txnature'),
				'paid' => round(str_replace(',', '', $this->form_validation->set_value('paid')), 2),
			//	'branch' => $this->form_validation->set_value('branch'),
				'notes' => $this->form_validation->set_value('notes'),
				'pdate' => date('Y-m-d', strtotime($this->form_validation->set_value('date'))),
				'time' => date('H:i:s'),
				'status' => 0,
				'created' => date('Y-m-d')
			);
			if ($gTID = $this->event->save($eventdata)) : // success
				$flashdata = array('message' => 'Event Successfully Submitted!.');
				$this->session->set_flashdata($flashdata);
				redirect('events');
			else :
				$flashdata = array('message' => $this->authentication->get_error_message());
				$this->session->set_flashdata($flashdata);
				redirect('events');
			endif;
		endif;

		$data['title'] = 'Event Form | PSM Inc.';
		$data['main_content'] = 'event/event';
		$this->load->view('include/template',$data);
	}

}

/* End of file _index.php */
/* Location: ./application/controllers/_index.php */