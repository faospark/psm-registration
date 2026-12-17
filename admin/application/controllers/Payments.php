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
        $data['payments'] = $this->payment->get_payments500();
        $this->db->select('TID');
        $this->db->from('gp_transaction');
        $data['paymentcount'] = $this->db->count_all_results();
        $data['title'] = 'Recent Payments | PSM Inc.';
        $data['num'] = 'Full list';
        $data['main_content'] = 'payment/payment-home';
        $this->load->view('include/template',$data);
    }
	public function fulllist() {
		$data['payments'] = $this->payment->get_payments();
		$data['title'] = 'Full list Payments | PSM Inc.';
        $data['num'] = 'Full list';
		$data['main_content'] = 'payment/index';
		$this->load->view('include/template',$data);
	}

    public function recent50() {
        $data['payments'] = $this->payment->get_payments200();
        $data['title'] = 'Recent 200 Payments | PSM Inc.';
        $data['num'] = '50';
        $data['main_content'] = 'payment/index';
        $this->load->view('include/template',$data);
    }
    public function recent200() {
        $data['payments'] = $this->payment->get_payments200();
        $data['title'] = 'Recent 200 Payments | PSM Inc.';
        $data['num'] = '200';
        $data['main_content'] = 'payment/index';
        $this->load->view('include/template',$data);
    }

    public function recent500() {
        $data['payments'] = $this->payment->get_payments500();
        $data['title'] = 'Recent 500 Payments | PSM Inc.';
        $data['num'] = '500';
        $data['main_content'] = 'payment/index';
        $this->load->view('include/template',$data);
    }
    public function recent800() {
        $data['payments'] = $this->payment->get_payments800();
        $data['title'] = 'Recent 800 Payments | PSM Inc.';
        $data['num'] = '800';
        $data['main_content'] = 'payment/index';
        $this->load->view('include/template',$data);
    }
	public function recentC1() {
		$data['payments'] = $this->payment->get_paymentsC1();
		$data['title'] = 'Cluster 1 Payments | PSM Inc.';
		$data['num'] = '800';
		$data['main_content'] = 'payment/index';
		$this->load->view('include/template',$data);
	}
	public function recentC2() {
		$data['payments'] = $this->payment->get_paymentsC2();
		$data['title'] = 'Cluster 2 Payments | PSM Inc.';
		$data['num'] = '800';
		$data['main_content'] = 'payment/index';
		$this->load->view('include/template',$data);
	}
	public function recentCon() {
		$data['payments'] = $this->payment->get_paymentsCon();
		$data['title'] = 'Convention Payments | PSM Inc.';
		$data['num'] = '800';
		$data['main_content'] = 'payment/index';
		$this->load->view('include/template',$data);
	}

    public function details($TID){
        $this->load->library('form_validation');
        $this->form_validation->set_rules('paid', 'Amount Paid', 'trim|required');
        $this->form_validation->set_rules('status', 'Status', 'trim|required');
        $this->form_validation->set_rules('receipt', 'Receipt', 'trim');
        $this->form_validation->set_message('required', 'err');

        if ($this->form_validation->run()) :    // validation ok
            $paymentdata = array(
                'paid' => $this->form_validation->set_value('paid'),
                'status' => $this->form_validation->set_value('status'),
                'receipt' => $this->form_validation->set_value('receipt')
            );
            if ($this->payment->updatePayment($TID, $paymentdata)) : // success
                $flashdata = array('message' => 'Payment Successfully Updated!.');
                $this->session->set_flashdata($flashdata);
                redirect(current_url());
            endif;
        endif;

        $data['payment'] = $this->payment->get_payment($TID);
        $data['title'] = 'Payments | PSM Inc.';
        $data['main_content'] = 'payment/details';
        $this->load->view('include/template',$data);
    }

    public function status($TID){
        if ($this->payment->status($TID)) :
            $flashdata = array('message' => 'Status Successfully Changed', 'err' => 0);
            $this->session->set_flashdata($flashdata);
        endif;
        redirect('payments');
    }

    public function delete($TID){
        if ($this->payment->delete_pay($TID)) :
            $flashdata = array('message' => 'Status Deleted', 'err' => 0);
            $this->session->set_flashdata($flashdata);
        endif;
        redirect('payments');
    }
}

/* End of file _index.php */
/* Location: ./application/controllers/_index.php */
