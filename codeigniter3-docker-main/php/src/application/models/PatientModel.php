<?php

class PatientModel extends CI_Model {
    
    public function getPatientDetails($patient_id) {
        // Retrieve patient details from the database
        $sql = "SELECT patient_id, name, date_of_birth, AES_DECRYPT(phone,UNHEX(SHA2(l.encryption_key,512))) as phone, AES_DECRYPT(HKID,UNHEX(SHA2(l.encryption_key,512))) as HKID FROM `Patients` as p, LoginCredential as l where l.login_credentials = p.login_credentials_id and l.login_credentials = ?";
        $query = $this->current_db->query($sql, array($patient_id));
        $patient = $query->row();

        // Check if the patient has insurance
        $this->load->model('InsurancePlanModel');
        $insuranceDetails = $this->InsurancePlanModel->getInsurancePlan($patient->patient_id);

        // Set the has_insurance property based on the presence of insurance details
        $patient->has_insurance = ($insuranceDetails) ? true : false;

        return $patient;
    }

    public function updatePatientDetails($patient_id, $data) {
        // Update patient details in the database
        $this->current_db->where('patient_id', $patient_id);
        $this->current_db->update('Patients', $data);
    }

    public function getPatientAppointment($login_id){
        $this->current_db->select('Appointments.*');
        $this->current_db->from('Patients');
        $this->current_db->join('Appointments', 'Appointments.patient_id = Patients.patient_id');
        $this->current_db->where('Patients.login_credentials_id', $login_id);
        $query = $this->current_db->get();
        return $query->result();
        
    }
    
}
