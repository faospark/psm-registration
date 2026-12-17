<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Event_model extends CI_Model {

    function get_events_by_UID($UID) {
        $this->db->select('
            gp_events.TID,
            gp_events.UID,
            gp_events.MSID,
            gp_events.event_type,
            gp_events.txnature,
            gp_events.paid,
            gp_events.notes,
            gp_events.pdate,
            gp_events.time,
            gp_events.status,
            gp_membership.type
        ', true);
        $this->db->where('gp_events.UID', $UID);
        $this->db->join('gp_membership', 'gp_membership.MSID = gp_events.MSID', 'inner-left');
        $q = $this->db->get('gp_events');
        return $this->get_return_data($q);
    }

    function get_event($TID) {
        $this->db->where('TID', $TID);
        $q = $this->db->get('gp_events');
        if ($q->num_rows() == 1) :
            return $q->row();
        endif;
    }
    function get_events_by_UID_5($UID) {
        $this->db->select('
            gp_events.TID,
            gp_events.UID,
            gp_events.MSID,
            gp_events.event_type,
            gp_events.txnature,
            gp_events.paid,
            gp_events.notes,
            gp_events.pdate,
            gp_events.time,
            gp_events.filename,
            gp_events.status,
            gp_membership.type
        ', true);
        $this->db->where('gp_events.UID', $UID);
        $this->db->join('gp_membership', 'gp_membership.MSID = gp_events.MSID', 'inner-left');
        $this->db->limit('5');
        $this->db->order_by('gp_events.TID', 'desc');
        $q = $this->db->get('gp_events');
        return $this->get_return_data($q);
    }

    function get_event_by_gTID($gTID) {
        $this->db->select('
            gp_events.TID,
            gp_events.UID,
            gp_events.MSID,
            gp_events.event_type,
            gp_events.txnature,
            gp_events.paid,
            gp_events.branch,
            gp_events.notes,
            gp_events.pdate,
            gp_events.time,
            gp_events.filename,
            gp_events.status,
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
        $this->db->join('gp_members', 'gp_members.UID = gp_events.UID', 'inner-left');
        $this->db->join('gp_membership', 'gp_membership.MSID = gp_events.MSID', 'inner-left');
        $q = $this->db->get('gp_events');
        if ($q->num_rows() == 1) :
            return $q->row();
        endif;
    }

    function save($data) {
        if ($this->db->insert('gp_events', $data)) :
            $TID = $this->db->insert_id();
            $gTID = $this->update_gTID($TID);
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
        $this->db->update('gp_events');
        return $gTID;
    }


    function updatePayment($TID, $data) {
        $this->db->where('TID', $TID);
        if ($this->db->update('gp_events', $data)) :
            return TRUE;
        endif;
        return TRUE;
    }

    function deletePaymentFile($filename) {
        $details = "../uploads/events/" . $filename;
        @unlink($details);
    }

    function get_return_data($q) {
        if ($q->num_rows() > 0) :
            return $q->result();
        endif;
        return NULL;
    }

}
