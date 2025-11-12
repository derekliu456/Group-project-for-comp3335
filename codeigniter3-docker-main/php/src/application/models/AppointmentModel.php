<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AppointmentModel extends CI_Model
{
    public function get_appointments()
    {
        // Fetch all appointments from the database
        // You may need to adjust this based on your database structure
        return $this->current_db->get('Appointments')->result();
    }

    public function getAllappointments()
    {
        // Fetch data from the Appointments and Patients tables
        $this->current_db->select('A.appointment_id, P.patient_id, P.name as patient_name, 
            CAST(A.appointment_date AS DATE) as appointment_date, 
            CAST(A.appointment_date AS TIME) as appointment_time, 
            A.status as appointment_status');
        $this->current_db->from('Appointments A');
        $this->current_db->join('Patients P', 'A.patient_id = P.patient_id', 'inner');

        // Execute the query and return the result
        return $this->current_db->get()->result();
    }

    public function get_appointment($appointment_id)
    {
        // Fetch a specific appointment based on the appointment_id
        // You may need to adjust this based on your database structure
        return $this->current_db->get_where('Appointments', ['appointment_id' => $appointment_id])->row();
    }

    public function get_appointment_by_patient($patient_id){
        //get appointment by patent id
        return $this->current_db->get_where('Appointments', ['patient_id' => $patient_id])->result();
    }

    public function update_appointment($appointment_id, $data)
    {
        // Update the appointment in the database based on the appointment_id
        $this->current_db->where('appointment_id', $appointment_id);
        $this->current_db->update('Appointments', $data);
    }

    public function create_appointment($data)
    {
        // Insert appointment data into the database
        $this->current_db->insert('Appointments', $data);
    }
}
