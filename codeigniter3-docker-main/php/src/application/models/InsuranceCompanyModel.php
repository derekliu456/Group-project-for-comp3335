<?php

class InsuranceCompanyModel extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        // Load the database library
        
    }

    public function getInsuranceCompanies()
    {
        // Assuming you have a table named 'InsuranceCompany' in your database
        $query = $this->current_db->get('InsuranceCompany');
        return $query->result();
    }
}
