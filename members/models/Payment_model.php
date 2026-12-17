<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Payment_model extends CI_Model {

    function get_payments_by_UID($UID) {
        $this->db->select('
            gp_transaction.TID,
            gp_transaction.UID,
            gp_transaction.MSID,
            gp_transaction.amount,
            gp_transaction.payment_type,
            gp_transaction.txnature,
            gp_transaction.paid,
            gp_transaction.notes,
            gp_transaction.pdate,
            gp_transaction.time,
            gp_transaction.filename,
            gp_transaction.status,
            gp_membership.type
        ', true);
        $this->db->where('gp_transaction.UID', $UID);
        $this->db->join('gp_membership', 'gp_membership.MSID = gp_transaction.MSID', 'inner-left');
        $q = $this->db->get('gp_transaction');
        return $this->get_return_data($q);
    }

    function get_payment($TID) {
        $this->db->where('TID', $TID);
        $q = $this->db->get('gp_transaction');
        if ($q->num_rows() == 1) :
            return $q->row();
        endif;
    }
    function get_payments_by_UID_5($UID) {
        $this->db->select('
            gp_transaction.TID,
            gp_transaction.UID,
            gp_transaction.MSID,
            gp_transaction.amount,
            gp_transaction.payment_type,
            gp_transaction.txnature,
            gp_transaction.paid,
            gp_transaction.notes,
            gp_transaction.pdate,
            gp_transaction.time,
            gp_transaction.filename,
            gp_transaction.status,
            gp_membership.type
        ', true);
        $this->db->where('gp_transaction.UID', $UID);
        $this->db->join('gp_membership', 'gp_membership.MSID = gp_transaction.MSID', 'inner-left');
        $this->db->limit('5');
        $this->db->order_by('gp_transaction.TID', 'desc');
        $q = $this->db->get('gp_transaction');
        return $this->get_return_data($q);
    }

    function get_payment_by_gTID($gTID) {
        $this->db->select('
            gp_transaction.TID,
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
            gp_membership.type,
            gp_members.gUID,
            gp_members.title,
            gp_members.firstname,
            gp_members.lastname,
            gp_members.affiliation,
            gp_members.aff_address,
            gp_members.email
        ',true);
        $this->db->where('gTID', $gTID);
        $this->db->join('gp_members', 'gp_members.UID = gp_transaction.UID', 'inner-left');
        $this->db->join('gp_membership', 'gp_membership.MSID = gp_transaction.MSID', 'inner-left');
        $q = $this->db->get('gp_transaction');
        if ($q->num_rows() == 1) :
            return $q->row();
        endif;
    }

    function save($data) {
        if ($this->db->insert('gp_transaction', $data)) :
            $TID = $this->db->insert_id();
            $gTID = $this->update_gTID($TID);
            if ($_FILES['attach']['size'] != 0) :
                $this->save_file($TID, $data['UID']);
            endif;
            return $gTID;
        endif;
        return NULL;
    }

    function update_gTID($TID){
        $dig5 = strlen($TID);
        $x = '';
        if ($dig5 < 5 ) :
            $i = $dig5;
            for($i; $i < 5; $i++) :
                $x .= '0';
            endfor;
        endif;
        $gTID = 'P'.date('Y-m-d') . '-' .$x.$TID;
        $this->db->set('gTID', $gTID);
        $this->db->where('TID', $TID);
        $this->db->update('gp_transaction');
        return $gTID;
    }

    function save_file($TID, $UID) {
        $directory = 'uploads/payments/';
        $config = $this->set_details_config($directory);
        $this->load->library('Upload', $config);
        $this->upload->initialize($config);

        $upload = $this->upload->do_upload('attach');
        $data = $this->upload->data();
        if ($upload === FALSE) :
            $flashdata = array('message' => $this->upload->display_errors());
            $this->session->set_flashdata($flashdata);
            redirect('payments');
        else:
            $trans = $this->get_payment($TID);
            if ($trans->filename) :
                $this->deletePaymentFile($trans->filename);
            endif;
            $newname = $trans->MSID . '-' . $TID . $data['file_ext'];
            $filename = $directory . $data['file_name'];
            chmod($filename, 0777);

            $newfilename = $directory . $newname;
            rename($filename, $newfilename);
            return $this->update_file($TID, $newname);
        endif;
    }

    function set_details_config($directory) {
        $config = array(
            'upload_path' => $directory,
            'allowed_types' => 'gif|jpg|png|pdf',
            'max_size' => 0,
            'max_width' => 0,
            'max_height' => 0
        );
        return $config;
    }

    function update_file($TID, $filename) {
        $this->db->set('filename', $filename);
        $this->db->where('TID', $TID);
        $this->db->update('gp_transaction');
        return $this->db->affected_rows() > 0;
    }

    function updatePayment($TID, $data) {
        $this->db->where('TID', $TID);
        if ($this->db->update('gp_transaction', $data)) :
            if ($_FILES['attach']['size'] != 0) :
                return $this->save_file($TID, $data['UID']);
            endif;
            return TRUE;
        endif;
        return TRUE;
    }

    function deletePaymentFile($filename) {
        $details = "../uploads/payments/" . $filename;
        @unlink($details);
    }

    function get_return_data($q) {
        if ($q->num_rows() > 0) :
            return $q->result();
        endif;
        return NULL;
    }

}
