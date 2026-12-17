<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Schedules_model extends CI_Model {
    function get_schedules(){
        $this->db->where('active', 1);
        $query = $this->db->get('gp_schedules');
        if ($query->num_rows() > 0) :
            return $query->result();
        endif;
        return NULL;
    }
}