<?php

class TestsCatalogModel extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function getAllTests() {
        // Retrieve all tests from the catalog
        $query = $this->current_db->get('TestsCatalog');
        return $query->result();
    }

    public function getTestsCatalog($test_code) {
        // Retrieve all tests from the catalog
        $query = $this->current_db->get_where('TestsCatalog', array('test_code' => $test_code));
        return $query->row();
    }

    public function update_testsCatalog($id, $name, $description, $cost) {
        $data = array(
            'name' => $name,
            'description' => $description,
            'cost' => $cost
        );
    
        $this->current_db->where('test_code', $id);
        $this->current_db->update('TestsCatalog', $data);
    }

    public function insert_testsCatalog($data) {
        // Insert data into the 'your_table' table
        $this->current_db->insert('TestsCatalog', $data);

        // Return the ID of the last inserted row
        return $this->current_db->insert_id();
    }
    



    // Add other methods as needed for tests catalog
}
