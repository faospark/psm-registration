<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Schedules_model extends CI_Model {

    function get_schedules(){
        $query = $this->db->get('gp_schedules');
        if ($query->num_rows() > 0) :
            return $query->result();
        endif;
        return NULL;
    }

    function get_schedule_by_id($SID) {
        $this->db->where('SID', $SID);
        $query = $this->db->get('gp_schedules');
        if ($query->num_rows() == 1) :
            return $query->row();
        endif;
        return NULL;
    }

    function insert($data) {
        return $this->db->insert('gp_schedules', $data);
    }

    function update($data){
        $this->db->where('SID', $data['SID']);
        return $this->db->update('gp_schedules', $data);
    }

    function delete($SID) {
        $this->db->where('SID', $SID);
        return $this->db->delete('gp_schedules');
    }
}