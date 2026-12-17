<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Payment_model extends CI_Model {

    function get_payments() {
        $this->db->order_by('TID','DESC');
        $this->db->select('
            gp_transaction.TID,
            gp_transaction.gTID,
            gp_transaction.UID,
            gp_transaction.MSID,
            gp_transaction.payment_type,
            gp_transaction.txnature,
            gp_transaction.paid,
            gp_transaction.notes,
            gp_transaction.pdate,
            gp_transaction.time,
            gp_transaction.filename,
            gp_transaction.status,
            gp_transaction.receipt,
            gp_membership.type,
            gp_members.gUID,
            gp_members.title,
            gp_members.firstname,
            gp_members.lastname,
        ',true);
        $this->db->join('gp_members', 'gp_members.UID = gp_transaction.UID', 'left');
        $this->db->join('gp_membership', 'gp_membership.MSID = gp_transaction.MSID', 'left');
        $q = $this->db->get('gp_transaction');
        return $this->get_return_data($q);
    }

    function get_payment($TID) {
        $this->db->select('
            gp_transaction.TID,
            gp_transaction.gTID,
            gp_transaction.UID,
            gp_transaction.MSID,
            gp_transaction.amount,
            gp_transaction.payment_type,
            gp_transaction.txnature,
            gp_transaction.paid,
            gp_transaction.branch,
            gp_transaction.notes,
            gp_transaction.pdate,
            gp_transaction.time,
            gp_transaction.filename,
            gp_transaction.status,
            gp_transaction.receipt,
            gp_membership.type,
            gp_members.gUID,
            gp_members.title,
            gp_members.firstname,
            gp_members.lastname,
            gp_members.affiliation,
            gp_members.aff_address,
        ',true);
        $this->db->where('TID', $TID);
        $this->db->join('gp_members', 'gp_members.UID = gp_transaction.UID', 'inner-left');
        $this->db->join('gp_membership', 'gp_membership.MSID = gp_transaction.MSID', 'inner-left');
        $q = $this->db->get('gp_transaction');
        if ($q->num_rows() == 1) :
            return $q->row();
        endif;
    }

	function get_payments500() {
		$this->db->order_by('TID','DESC');
		$this->db->limit('500');
		$this->db->select('
            gp_transaction.TID,
            gp_transaction.gTID,
            gp_transaction.UID,
            gp_transaction.MSID,
            gp_transaction.payment_type,
            gp_transaction.txnature,
            gp_transaction.paid,
            gp_transaction.notes,
            gp_transaction.pdate,
            gp_transaction.time,
            gp_transaction.filename,
            gp_transaction.status,
            gp_transaction.receipt,
            gp_membership.type,
            gp_members.gUID,
            gp_members.title,
            gp_members.firstname,
            gp_members.lastname,
        ',true);
		$this->db->join('gp_members', 'gp_members.UID = gp_transaction.UID', 'left');
		$this->db->join('gp_membership', 'gp_membership.MSID = gp_transaction.MSID', 'left');
		$q = $this->db->get('gp_transaction');
		return $this->get_return_data($q);
	}
    function get_payments800() {
        $this->db->order_by('TID','DESC');
        $this->db->limit('800');
        $this->db->select('
            gp_transaction.TID,
            gp_transaction.gTID,
            gp_transaction.UID,
            gp_transaction.MSID,
            gp_transaction.payment_type,
            gp_transaction.txnature,
            gp_transaction.paid,
            gp_transaction.notes,
            gp_transaction.pdate,
            gp_transaction.time,
            gp_transaction.filename,
            gp_transaction.status,
            gp_transaction.receipt,
            gp_membership.type,
            gp_members.gUID,
            gp_members.title,
            gp_members.firstname,
            gp_members.lastname,
        ',true);
        $this->db->join('gp_members', 'gp_members.UID = gp_transaction.UID', 'left');
        $this->db->join('gp_membership', 'gp_membership.MSID = gp_transaction.MSID', 'left');
        $q = $this->db->get('gp_transaction');
        return $this->get_return_data($q);
    }
    function get_payments200() {
        $this->db->order_by('TID','DESC');
        $this->db->limit('200');
        $this->db->select('
            gp_transaction.TID,
            gp_transaction.gTID,
            gp_transaction.UID,
            gp_transaction.MSID,
            gp_transaction.payment_type,
            gp_transaction.txnature,
            gp_transaction.paid,
            gp_transaction.notes,
            gp_transaction.pdate,
            gp_transaction.time,
            gp_transaction.filename,
            gp_transaction.status,
            gp_transaction.receipt,
            gp_membership.type,
            gp_members.gUID,
            gp_members.title,
            gp_members.firstname,
            gp_members.lastname,
        ',true);
        $this->db->join('gp_members', 'gp_members.UID = gp_transaction.UID', 'left');
        $this->db->join('gp_membership', 'gp_membership.MSID = gp_transaction.MSID', 'left');
        $q = $this->db->get('gp_transaction');
        return $this->get_return_data($q);
    }
	function get_payments50() {
		$this->db->order_by('TID','DESC');
		$this->db->limit('50');
		$this->db->select('
            gp_transaction.TID,
            gp_transaction.gTID,
            gp_transaction.UID,
            gp_transaction.MSID,
            gp_transaction.payment_type,
            gp_transaction.txnature,
            gp_transaction.paid,
            gp_transaction.notes,
            gp_transaction.pdate,
            gp_transaction.time,
            gp_transaction.filename,
            gp_transaction.status,
            gp_transaction.receipt,
            gp_membership.type,
            gp_members.gUID,
            gp_members.title,
            gp_members.firstname,
            gp_members.lastname,
        ',true);
		$this->db->join('gp_members', 'gp_members.UID = gp_transaction.UID', 'left');
		$this->db->join('gp_membership', 'gp_membership.MSID = gp_transaction.MSID', 'left');
		$q = $this->db->get('gp_transaction');
		return $this->get_return_data($q);
	}
	function get_paymentsC1() {
		$this->db->order_by('TID','DESC');
		$this->db->select('
            gp_transaction.TID,
            gp_transaction.gTID,
            gp_transaction.UID,
            gp_transaction.MSID,
            gp_transaction.payment_type,
            gp_transaction.txnature,
            gp_transaction.paid,
            gp_transaction.notes,
            gp_transaction.pdate,
            gp_transaction.time,
            gp_transaction.filename,
            gp_transaction.status,
            gp_transaction.receipt,
            gp_membership.type,
            gp_members.gUID,
            gp_members.title,
            gp_members.firstname,
            gp_members.lastname,
        ',true);
		$this->db->join('gp_members', 'gp_members.UID = gp_transaction.UID', 'left');
		$this->db->join('gp_membership', 'gp_membership.MSID = gp_transaction.MSID', 'left');
		$q = $this->db->get_where('gp_transaction',['txnature'=>'cluster 1' ]);
		return $this->get_return_data($q);
	}
	function get_paymentsC2() {
		$this->db->order_by('TID','DESC');
		$this->db->select('
            gp_transaction.TID,
            gp_transaction.gTID,
            gp_transaction.UID,
            gp_transaction.MSID,
            gp_transaction.payment_type,
            gp_transaction.txnature,
            gp_transaction.paid,
            gp_transaction.notes,
            gp_transaction.pdate,
            gp_transaction.time,
            gp_transaction.filename,
            gp_transaction.status,
            gp_transaction.receipt,
            gp_membership.type,
            gp_members.gUID,
            gp_members.title,
            gp_members.firstname,
            gp_members.lastname,
        ',true);
		$this->db->join('gp_members', 'gp_members.UID = gp_transaction.UID', 'left');
		$this->db->join('gp_membership', 'gp_membership.MSID = gp_transaction.MSID', 'left');
		$q = $this->db->get_where('gp_transaction',['txnature'=>'cluster 2' ]);
		return $this->get_return_data($q);
	}
	function get_paymentsCon() {
		$this->db->order_by('TID','DESC');
		$this->db->select('
            gp_transaction.TID,
            gp_transaction.gTID,
            gp_transaction.UID,
            gp_transaction.MSID,
            gp_transaction.payment_type,
            gp_transaction.txnature,
            gp_transaction.paid,
            gp_transaction.notes,
            gp_transaction.pdate,
            gp_transaction.time,
            gp_transaction.filename,
            gp_transaction.status,
            gp_transaction.receipt,
            gp_membership.type,
            gp_members.gUID,
            gp_members.title,
            gp_members.firstname,
            gp_members.lastname,
        ',true);
		$this->db->join('gp_members', 'gp_members.UID = gp_transaction.UID', 'left');
		$this->db->join('gp_membership', 'gp_membership.MSID = gp_transaction.MSID', 'left');
		$q = $this->db->get_where('gp_transaction',['txnature'=>'PSM Convention' ]);
		return $this->get_return_data($q);
	}


    function updatePayment($TID, $data) {
        $this->db->where('TID', $TID);
        return $this->db->update('gp_transaction', $data);
    }

    function status($TID) {
        $payment = $this->get_payment($TID);
        if ($payment->status === 'uncleared') :
            $status = 1;
        else :
            $status = 1;
        endif;
        $this->db->set('status', $status);
        $this->db->where('TID', $TID);
        return $this->db->update('gp_transaction');
        // function status($TID) {
        // $payment = $this->get_payment($TID);
        // $this->db->set('status', (($payment->status)?0:1) );
        // $this->db->where('TID', $TID);
        // return $this->db->update('gp_transaction');
        // }
	}

    function delete_pay($TID){
        $this->db->where('TID', $TID);
        return $this->db->delete('gp_transaction');
    }

    function get_return_data($q) {
        if ($q->num_rows() > 0) :
            return $q->result();
        endif;
        return NULL;
    }

}
