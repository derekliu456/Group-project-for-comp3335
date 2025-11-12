<?php

class SecretaryModel extends CI_Model {

    public function __construct() {
        parent::__construct();
        // Load the database library
    }

    // Example: Get upcoming appointments for the secretary's dashboard
    public function getStaffDashboardData() {
        // Retrieve data from the StaffDashboard view
        $query = $this->current_db->get('StaffDashboard');
        return $query->result();
    }
}