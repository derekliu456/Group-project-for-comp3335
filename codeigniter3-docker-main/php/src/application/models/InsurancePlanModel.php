<?php

class InsurancePlanModel extends CI_Model {

    public function __construct() {
        parent::__construct();
        // Load the database library
    }

    public function getAllInsurancePlans() {
        // Assuming you have loaded the necessary models and set up relationships
        $this->current_db->select('IP.insurance_plan_id, IP.insurance_number, IC.company_name, P.name AS patient_name');
        $this->current_db->from('InsurancePlan AS IP');
        $this->current_db->join('InsuranceCompany AS IC', 'IP.insurance_company_id = IC.insurance_company_id');
        $this->current_db->join('Patients AS P', 'IP.patient_id = P.patient_id');
        
        $query = $this->current_db->get();
        return $query->result();
    }

    public function getInsurancePlan($id){

        $data = $this->current_db->select("patient_id")->get_where('Patients', ['patient_id' => $id])->row();
        
        // Assuming you have loaded the database library in your CodeIgniter controller or model
        $this->current_db->select('IP.insurance_plan_id, IP.insurance_number, IP.patient_id, IC.insurance_company_id, IC.company_name, IC.email, IC.phone');
        $this->current_db->from('InsurancePlan AS IP');
        $this->current_db->join('InsuranceCompany AS IC', 'IP.insurance_company_id = IC.insurance_company_id');
        $this->current_db->where('IP.patient_id', $data->patient_id);

        $query = $this->current_db->get();
        return $query->row();
        // You can then use $result to access the retrieved records

    } 

    public function create_insurance_plan($data)
    {
        // Insert the data into the 'InsurancePlan' table
        $this->current_db->insert('InsurancePlan', $data);
    }

    public function updateInsurancePlan($insurance_plan_id, $data)
    {
        $this->current_db->where('insurance_plan_id', $insurance_plan_id);
        $this->current_db->update('InsurancePlan', $data);
    }
}