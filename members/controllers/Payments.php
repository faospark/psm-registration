<?php
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Payments extends CI_Controller {

	public function __construct() {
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
		$data['title'] = 'Dragonpay Information | PSM Inc.';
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
		$this->form_validation->set_rules('branch', 'Branch', 'trim');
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

		$body = '<!doctype html>
<html>
<head>
	<meta name="viewport" content="width=device-width" />
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	<title>PSM Payment Notification</title>
	<style>
		/* -------------------------------------
			GLOBAL RESETS
		------------------------------------- */
		img {
			border: none;
			-ms-interpolation-mode: bicubic;
			max-width: 100%; }

		body {
			background-color: #f6f6f6;
			font-family: sans-serif;
			-webkit-font-smoothing: antialiased;
			font-size: 14px;
			line-height: 1.4;
			margin: 0;
			padding: 0;
			-ms-text-size-adjust: 100%;
			-webkit-text-size-adjust: 100%; }

		table {
			border-collapse: separate;
			mso-table-lspace: 0pt;
			mso-table-rspace: 0pt;
			width: 100%; }
		table td {
			font-family: sans-serif;
			font-size: 14px;
			vertical-align: top; }

		/* -------------------------------------
			BODY & CONTAINER
		------------------------------------- */

		.body {
			background-color: #f6f6f6;
			width: 100%; }

		/* Set a max-width, and make it display as block so it will automatically stretch to that width, but will also shrink down on a phone or something */
		.container {
			display: block;
			Margin: 0 auto !important;
			/* makes it centered */
			max-width: 580px;
			padding: 10px;
			width: 580px; }

		/* This should also be a block element, so that it will fill 100% of the .container */
		.content {
			box-sizing: border-box;
			display: block;
			Margin: 0 auto;
			max-width: 580px;
			padding: 10px; }

		/* -------------------------------------
			HEADER, FOOTER, MAIN
		------------------------------------- */
		.main {
			background: #ffffff;
			border-radius: 3px;
			width: 100%; }

		.wrapper {
			box-sizing: border-box;
			padding: 20px; }

		.content-block {
			padding-bottom: 10px;
			padding-top: 10px;
		}
		.bg-blue{
		background: #042e44;
		}
		.white{
		color: white;
		}

		.footer {
			clear: both;
			Margin-top: 10px;
			text-align: center;
			width: 100%; }
		.footer td,
		.footer p,
		.footer span,
		.footer a {
			color: #999999;
			font-size: 12px;
			text-align: center; }

		/* -------------------------------------
			TYPOGRAPHY
		------------------------------------- */
		h1,
		h2,
		h3,
		h4 {
			color: #000000;
			font-family: sans-serif;
			font-weight: 400;
			line-height: 1.4;
			margin: 0;
			Margin-bottom: 30px; }

		h1 {
			font-size: 35px;
			font-weight: 300;
			text-align: center;
			text-transform: capitalize; }

		p,
		ul,
		ol {
			font-family: sans-serif;
			font-size: 14px;
			font-weight: normal;
			margin: 0;
			Margin-bottom: 15px; }
		p li,
		ul li,
		ol li {
			list-style-position: inside;
			margin-left: 5px; }

		a {
			color: #3498db;
			text-decoration: underline; }

		/* -------------------------------------
			BUTTONS
		------------------------------------- */
		.btn {
			box-sizing: border-box;
			width: 100%; }
		.btn > tbody > tr > td {
			padding-bottom: 15px; }
		.btn table {
			width: auto; }
		.btn table td {
			background-color: #ffffff;
			border-radius: 5px;
			text-align: center; }
		.btn a {
			background-color: #ffffff;
			border: solid 1px #3498db;
			border-radius: 5px;
			box-sizing: border-box;
			color: #3498db;
			cursor: pointer;
			display: inline-block;
			font-size: 14px;
			font-weight: bold;
			margin: 0;
			padding: 12px 25px;
			text-decoration: none;
			text-transform: capitalize; }

		.btn-primary table td {
			background-color: #3498db; }

		.btn-primary a {
			background-color: #3498db;
			border-color: #3498db;
			color: #ffffff; }

		/* -------------------------------------
			OTHER STYLES THAT MIGHT BE USEFUL
		------------------------------------- */
		.last {
			margin-bottom: 0; }

		.first {
			margin-top: 0; }

		.align-center {
			text-align: center; }

		.align-right {
			text-align: right; }

		.align-left {
			text-align: left; }

		.clear {
			clear: both; }

		.mt0 {
			margin-top: 0; }

		.mb0 {
			margin-bottom: 0; }

		.preheader {
			color: transparent;
			display: none;
			height: 0;
			max-height: 0;
			max-width: 0;
			opacity: 0;
			overflow: hidden;
			mso-hide: all;
			visibility: hidden;
			width: 0; }

		.powered-by a {
			text-decoration: none; }

		hr {
			border: 0;
			border-bottom: 1px solid #f6f6f6;
			Margin: 20px 0; }

		/* -------------------------------------
			RESPONSIVE AND MOBILE FRIENDLY STYLES
		------------------------------------- */
		@media only screen and (max-width: 620px) {
			table[class=body] h1 {
				font-size: 28px !important;
				margin-bottom: 10px !important; }
			table[class=body] p,
			table[class=body] ul,
			table[class=body] ol,
			table[class=body] td,
			table[class=body] span,
			table[class=body] a {
				font-size: 16px !important; }
			table[class=body] .wrapper,
			table[class=body] .article {
				padding: 10px !important; }
			table[class=body] .content {
				padding: 0 !important; }
			table[class=body] .container {
				padding: 0 !important;
				width: 100% !important; }
			table[class=body] .main {
				border-left-width: 0 !important;
				border-radius: 0 !important;
				border-right-width: 0 !important; }
			table[class=body] .btn table {
				width: 100% !important; }
			table[class=body] .btn a {
				width: 100% !important; }
			table[class=body] .img-responsive {
				height: auto !important;
				max-width: 100% !important;
				width: auto !important; }}

		/* -------------------------------------
			PRESERVE THESE STYLES IN THE HEAD
		------------------------------------- */
		@media all {
			.ExternalClass {
				width: 100%; }
			.ExternalClass,
			.ExternalClass p,
			.ExternalClass span,
			.ExternalClass font,
			.ExternalClass td,
			.ExternalClass div {
				line-height: 100%; }
			.apple-link a {
				color: inherit !important;
				font-family: inherit !important;
				font-size: inherit !important;
				font-weight: inherit !important;
				line-height: inherit !important;
				text-decoration: none !important; }
			.btn-primary table td:hover {
				background-color: #34495e !important; }
			.btn-primary a:hover {
				background-color: #34495e !important;
				border-color: #34495e !important; } }

	</style>
</head>
<body class="">
<table border="0" cellpadding="0" cellspacing="0" class="body">
<tbody>
	<tr>
		<td>&nbsp;</td>
		<td class="container">
			<div class="content">

				<!-- START CENTERED WHITE CONTAINER -->
				<span class="preheader">PSM Payment Notification</span>
				<table class="main">
				<tbody>
					<!-- START MAIN CONTENT AREA -->
					<tr>
						<td class="wrapper">
							<table border="0" cellpadding="0" cellspacing="0">
							<tr>
							<td class="bg-blue" style="padding: 1rem"><h2 class="white" style="margin-bottom: 0">PSM Payment Notification</h2></td>
							</tr>
								<tr>
									<td style="padding: 1rem; background-color: #E3F2FD">';
		$body .= 'Thank you for submitting your payment details to Philippine Society of Microbiology, Inc.'.'<br>';
		$body .= 'Below are the payment details you just made:<br>';
		$body .= 'Reference no.: '.$gTID.'<br>';    //<<paper no. assigned by the system>>
		$body .= 'ID no: '. $transaction->gUID.'<br>';    //<<Author's name>>
		$body .= 'Name: '. $transaction->title.' '.$transaction->firstname . ' ' . $transaction->lastname.'<br>';    //<<Author's name>>
		$body .= 'Affiliation: '. $transaction->affiliation.'<br>';       //<<Affiliation>>
		$body .= 'Affiliation Address: '. $transaction->aff_address.'<br>'; //<<Affiliation address>>
		$body .= 'Email Address: '. $transaction->email.'<br><br> ';
		$body .=  'Membership Type: '.$transaction->type.'<br>';
		$body .=  'Payment Type: '.$transaction->payment_type.'<br>';
		$body .=  'Amount Paid: '.$transaction->paid.'<br>';
		$body .=  'Date Paid: '.$transaction->pdate.'<br>';
		$body .=  'Time Paid: '.$transaction->time.'<br>';
		$body .=  'Branch Code: '.$transaction->branch.'<br>';
		$body .=  'Payment Notes: '."\n".$transaction->notes.'<br>';
		$body .=  '</td>
								</tr>
							</table>
						</td>
					</tr>
				</tbody>
					<!-- END MAIN CONTENT AREA -->
				</table>

				<!-- START FOOTER -->
				<div class="footer">
					<table border="0" cellpadding="0" cellspacing="0">
						<tr>
							<td class="content-block">
								<span class="apple-link">Juan V. Pancho, Los Banos, Laguna, Philippines 1st floor SEARCA Hotel Residence Business Center, U.P. Los Banos, College, 4031, Laguna , PHILIPPINES</span>
<!--								<br> Don\'t like these emails? <a href="http://i.imgur.com/CScmqnj.gif">Unsubscribe</a>.-->
							</td>
						</tr>
						<tr>
							<td class="content-block powered-by">
								Powered by <a href="http://www.psm.org.ph">PSM</a>.
							</td>
						</tr>
					</table>
				</div>
				<!-- END FOOTER -->

				<!-- END CENTERED WHITE CONTAINER -->
			</div>
		</td>
		<td>&nbsp;</td>
	</tr>
	</tbody>
</table>
</body>
</html>';
		$attach = './uploads/payments/'.$transaction->filename;

		$this->load->library('email');

		// SMTP Configuration
		$config['protocol'] = 'smtp';
		$config['smtp_host'] = 'smtp.gmail.com';
		$config['smtp_port'] = 587;
		$config['smtp_user'] = 'notify@psm.org.ph';
		$config['smtp_pass'] = 'sewfzpfsmzfvaixq';
		$config['smtp_crypto'] = 'tls';
		$config['smtp_timeout'] = 30;
		$config['charset'] = 'utf-8';
		$config['mailtype'] = 'html';
		$config['wordwrap'] = TRUE;
		$config['crlf'] = "\r\n";
		$config['newline'] = "\r\n";

		$this->email->initialize($config);
		$this->email->clear(TRUE);
		//pass support101
		$this->email->from('support@psm.org.ph', 'Payment Details | PSM.org.ph');
		$this->email->reply_to('support@psm.org.ph', 'PSM Support');
		$this->email->to($to);
		$this->email->bcc('faoronkenlee@gmail.com');
		$this->email->subject($subject);
		$this->email->message($body);
		$this->email->attach($attach);
		$this->load->library('encryption');
		return $this->email->send();
	}
}

/* End of file _index.php */
/* Location: ./application/controllers/_index.php */