<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Payments extends CI_Controller {

	function __construct() {
		parent::__construct();
		if (!$this->authentication->is_logged_in()) :
			redirect('login');
		endif;
		$this->load->model('payment_model', 'payment');
	}

	public function index() {
		$this->load->model('member_model', 'members');
		$member = $this->members->get_member_by_id($this->authentication->get_user_id());
		$data['membership'] = $this->members->get_membership_type_by_id($member->MSID);
		$data['member'] = $member;
		$data['payments'] = $this->payment->get_payments_by_UID($this->authentication->get_user_id());
		$data['title'] = 'Payments | PSM Inc.';
		$data['main_content'] = 'payment/index';
		$this->load->view('include/template',$data);
	}

	public function view_payment_history(){
		$this->load->model('member_model', 'members');
		$member = $this->members->get_member_by_id($this->authentication->get_user_id());
		$data['membership'] = $this->members->get_membership_type_by_id($member->MSID);
		$data['member'] = $member;
		$data['payments'] = $this->payment->get_payments_by_UID($this->authentication->get_user_id());
		$data['title'] = 'Payment History | PSM Inc.';
		$data['main_content'] = 'payment/history';
		$this->load->view('include/template',$data);
	}
	public function view_dragonpay(){
		$this->load->model('member_model', 'members');
		$member = $this->members->get_member_by_id($this->authentication->get_user_id());
		$data['membership'] = $this->members->get_membership_type_by_id($member->MSID);
		$data['member'] = $member;
		$data['payments'] = $this->payment->get_payments_by_UID($this->authentication->get_user_id());
		$data['title'] = 'Dragonpay information | PSM Inc.';
		$data['main_content'] = 'payment/dragonpay';
		$this->load->view('include/template',$data);
	}

	public function make_payment(){
		$this->load->model('member_model', 'members');
		$member = $this->members->get_member_by_id($this->authentication->get_user_id());
		$data['membership'] = $this->members->get_membership_type_by_id($member->MSID);
		$data['member'] = $member;

		$this->load->library('form_validation');
		$this->form_validation->set_rules('amount', 'Amount', 'trim|required');
		$this->form_validation->set_rules('payment_type', 'Payment Type', 'trim|required');
		$this->form_validation->set_rules('txnature', 'Tx Nature', 'trim|required');
		$this->form_validation->set_rules('date', 'Date Paid', 'trim|required');
		$this->form_validation->set_rules('paid', 'Amount Paid', 'trim|required');
		$this->form_validation->set_rules('branch', 'Branch', 'trim|required');
		$this->form_validation->set_rules('notes', 'Notes', 'trim|required');
		$this->form_validation->set_message('required', 'err');

		if ($this->form_validation->run()) :    // validation ok
			$paymentdata = array(
				'UID' => $member->UID,
				'MSID' => $member->MSID,
				'amount' => round($this->form_validation->set_value('amount'), 2),
				'payment_type' => $this->form_validation->set_value('payment_type'),
				'txnature' => $this->form_validation->set_value('txnature'),
				'paid' => round(str_replace(',', '', $this->form_validation->set_value('paid')), 2),
				'branch' => $this->form_validation->set_value('branch'),
				'notes' => $this->form_validation->set_value('notes'),
				'pdate' => date('Y-m-d', strtotime($this->form_validation->set_value('date'))),
				'time' => date('H:i:s'),
				'status' => 0,
				'created' => date('Y-m-d')
			);
			if ($gTID = $this->payment->save($paymentdata)) : // success
				$this->send_email($gTID);
				$flashdata = array('message' => 'Payment Successfully Submitted!.');
				$this->session->set_flashdata($flashdata);
				redirect('payments');
			else :
				$flashdata = array('message' => $this->authentication->get_error_message());
				$this->session->set_flashdata($flashdata);
				redirect('payments');
			endif;
		endif;

		$data['title'] = 'Payment Form | PSM Inc.';
		$data['main_content'] = 'payment/payment';
		$this->load->view('include/template',$data);
	}


	function send_email($gTID){
		$transaction = $this->payment->get_payment_by_gTID($gTID);
		$to = $transaction->email;
		$subject = 'Payment Details | PSM.org.ph';

		$body = 'Thank you for submitting your payment details to Philippine Society of Microbiology, Inc.'."\n";
		$body .= 'Below are the payment details you just made:';
		$body .= 'Reference no.: '.$gTID."\n";    //<<paper no. assigned by the system>>
		$body .= 'ID no: '. $transaction->gUID."\n";    //<<Author's name>>
		$body .= 'Name: '. $transaction->title.' '.$transaction->firstname . ' ' . $transaction->lastname."\n";    //<<Author's name>>
		$body .= 'Affiliation: '. $transaction->affiliation."\n";       //<<Affiliation>>
		$body .= 'Affiliation Address: '. $transaction->aff_address."\n"; //<<Affiliation address>>
		$body .= 'Email Address: '. $transaction->email."\n\n";
		$body .=  'Membership Type: '.$transaction->type."\n";
		$body .=  'Payment Type: '.$transaction->payment_type."\n";
		$body .=  'Amount Paid: '.$transaction->paid."\n";
		$body .=  'Date Paid: '.$transaction->pdate."\n";
		$body .=  'Time Paid: '.$transaction->time."\n";
		$body .=  'Branch Code: '.$transaction->branch."\n";
		$body .=  'Payment Notes: '."\n".$transaction->notes."\n";
		$attach = './uploads/payments/'.$transaction->filename;

		$this->load->library('email');

		$config['protocol'] = 'sendmail';
		$config['mailpath'] = '/usr/sbin/sendmail';
		$config['charset'] = 'iso-8859-1';
		$config['mailtype'] = 'html';
		$config['wordwrap'] = TRUE;

		$this->email->initialize($config);
		$this->email->clear(TRUE);
		//pass support101
		$this->email->from('support@psm.org.ph', 'Payment Details | PSM.org.ph');
		$this->email->reply_to('support@psm.org.ph', 'PSM Support');
		$this->email->to($to);
		$this->email->bcc('faoronkenlee@gmail.com');
		$this->email->subject($subject);
		$this->email->message(nl2br($body));
		$this->email->attach($attach);
		return $this->email->send();
	}
}

/* End of file _index.php */
/* Location: ./application/controllers/_index.php */