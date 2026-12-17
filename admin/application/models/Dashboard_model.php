<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    public function download_payments($date1, $date2) {
        $table = 'gp_transaction';
        $this->db->select('
            gp_members.gUID,
            gp_membership.type,
            gp_members.title,
            gp_members.firstname,
            gp_members.lastname,
            gp_members.email,
            gp_members.mobile,
            gp_transaction.pdate,
            gp_transaction.amount,
            gp_transaction.paid,
            gp_transaction.notes,
            gp_transaction.TID,
            gp_transaction.filename
        ', TRUE);
        $this->db->order_by('gp_transaction.TID', 'asc');
        $this->db->where('gp_transaction.pdate >=', $date1);
        $this->db->where('gp_transaction.pdate <=', $date2);
        $this->db->join('gp_members', 'gp_members.UID = gp_transaction.UID', 'LEFT');
        $this->db->join('gp_membership', 'gp_membership.MSID = gp_transaction.MSID', 'LEFT');
        $query = $this->db->get($table);

        $this->load->dbutil();
        $delimiter = ',';
        $newline = "\r\n";
        $enclosure = '"';
        $result = $this->dbutil->csv_from_result($query, $delimiter, $newline, $enclosure);

        $FILE = $table.' '.date('Y-m-d-H-i-s',time());
        header('Content-type: application/vnd.ms-excel');
        header('Content-disposition: csv' . date('Y-m-d') . '.csv');
        header('Content-disposition: filename='.$FILE.'.csv');
        print $result;
        exit;
//        return $query->result();
    }

}
