<?php

class LabStaffModel extends CI_Model {

    public function __construct() {
        parent::__construct();
        // Load the database library
    }

    
    public function getTestsCatalog() {
        //get table testsCatalog in the current_db
        $query = $this->current_db->get('TestsCatalog');
        return $query->result_array();
    }

    public function checkorderID($order_ID){
        $this->current_db->where('order_id', $order_ID); 
        $query = $this->current_db->get('Orders');

        return $query->num_rows() > 0;

    }

    public function insert_data($data) {
        return $this->current_db->insert('Results', $data);
    }
}