<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// application/controllers/SecretaryController.php

class SecretaryController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->helper('form');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->library('fpdf186/fpdf.php');
        $this->load->model('SecretaryModel');
        $this->load->model('PatientModel');
        $this->load->model('AppointmentModel');
        $this->load->model('OrderModel');
        $this->load->model('BillingModel');
        $this->load->model('ResultsModel');
        $this->load->model('LoginCredentialModel');
        $this->load->model('InsurancePlanModel');
        $this->load->model('InsuranceCompanyModel');
        $this->load->model('TestsCatalogModel');
    }

    public function index() {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);

    
        // Load the view
        $this->load->view('header');
        $this->load->view('Secretary/secretary_dashboard');
        $this->load->view('footer');
    }
    

    public function appointment_management() {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);

        
        $data['appointments'] = $this->AppointmentModel->getAllappointments();

        $this->load->view('header');
        $this->load->view('Secretary/appointment_management', $data);
        $this->load->view('footer');
    }

    public function view_patient($patient_id)
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Get patient details
        $data['patient'] = $this->PatientModel->getPatientDetails($patient_id);

        // Check if the patient has insurance details
        if ($data['patient']->has_insurance) {
            // Get insurance details using InsurancePlanModel
            $data['insurance_details'] = $this->InsurancePlanModel->getInsurancePlan($patient_id);
        }

        // Load the view
        $this->load->view('header');
        $this->load->view('Secretary/patient_detail', $data);
        $this->load->view('footer');
    }

    public function edit_appointment($appointment_id)
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Load appointment data from the model based on the appointment_id
        $data['appointment'] = $this->AppointmentModel->get_appointment($appointment_id);
    
        // Load the view with appointment data for editing
        $this->load->view('header');
        $this->load->view('Secretary/appointment_edit', $data);
        $this->load->view('footer');
    }
    

    public function update_appointment($appointment_id)
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Set validation rules
        $this->form_validation->set_rules('appointment_date', 'Appointment Date', 'required');
        $this->form_validation->set_rules('appointment_time', 'Appointment Time', 'required');
    
        if ($this->form_validation->run() == false) {
            // Validation failed, load the edit view with validation errors
            $data['appointment'] = $this->AppointmentModel->get_appointment($appointment_id);
            $this->load->view('appointment/edit', $data);
        } else {
            // Validation passed, update the appointment in the model
            $date = $this->input->post('appointment_date');
            $time = $this->input->post('appointment_time');
            $datetime = "$date $time:00"; // Assuming your database column is in "Y-m-d H:i:s" format
    
            $data = array(
                'appointment_date' => $datetime
                // Add other fields as needed
            );
    
            // Update the appointment in the model
            $this->AppointmentModel->update_appointment($appointment_id, $data);
    
            // Redirect to the appointment list or show a success message
            redirect('SecretaryController/index');
        }
    }

    public function create_appointment()
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        $this->load->view('header');
        $this->load->view('Secretary/create_appointment');
        $this->load->view('footer');
    }

    public function create_insurance_plan()
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        $data['insurance_companies'] = $this->InsuranceCompanyModel->getInsuranceCompanies();
    
        // Set validation rules
        $this->form_validation->set_rules('insurance_number', 'Insurance Number', 'required');
        $this->form_validation->set_rules('insurance_company_id', 'Insurance Company', 'required');
        $this->form_validation->set_rules('patient_id', 'Patient ID', 'required');
    
        if ($this->form_validation->run() === FALSE) {
            // If validation fails, load the create insurance plan view
            $this->load->view('header');
            $this->load->view('Secretary/create_insurance_plan', $data);
            $this->load->view('footer');
        } else {
            $data = array(
                'insurance_number' => $this->input->post('insurance_number'),
                'insurance_company_id' => $this->input->post('insurance_company_id'),
                'patient_id' => $this->input->post('patient_id')
            );
    
            // Call the function in the model to insert the data
            $this->InsurancePlanModel->create_insurance_plan($data);
    
            // Redirect to a success page or any other appropriate action
            redirect('SecretaryController/insurance_management');
        }
    }

    public function edit_insurance_plan($insurance_plan_id)
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Fetch the insurance plan data by ID
        $data['insurance_plan'] = $this->InsurancePlanModel->getInsurancePlan($insurance_plan_id);
        $data['insurance_companies'] = $this->InsuranceCompanyModel->getInsuranceCompanies();

        // Load the edit insurance plan view with the data
        $this->load->view('header');
        $this->load->view('Secretary/edit_insurance_plan', $data);
        $this->load->view('footer');
    }

    public function update_insurance_plan($insurance_plan_id)
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Validation rules for the form fields
        $this->form_validation->set_rules('insurance_number', 'Insurance Number', 'required');
        $this->form_validation->set_rules('insurance_company_id', 'Insurance Company', 'required');
        $this->form_validation->set_rules('patient_id', 'Patient ID', 'required');

        if ($this->form_validation->run() == false) {
            // If validation fails, reload the edit insurance plan page
            $data['insurance_companies'] = $this->InsuranceCompanyModel->getInsuranceCompanies();
            $this->load->view('edit_insurance_plan', $data);
        } else {
            // If validation passes, update the data into the database
            $data = array(
                'insurance_number' => $this->input->post('insurance_number'),
                'insurance_company_id' => $this->input->post('insurance_company_id'),
                'patient_id' => $this->input->post('patient_id'),
            );

            $this->InsurancePlanModel->updateInsurancePlan($insurance_plan_id, $data);

            // Redirect to the insurance management page
            redirect('SecretaryController/insurance_management');
        }
    }

    public function save_appointment()
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Load the model
        $this->load->model('AppointmentModel');

        // Get form data
        $patient_id = $this->input->post('patient_id');
        $appointment_date = $this->input->post('appointment_date');
        $appointment_time = $this->input->post('appointment_time');

        // Create an array with appointment data
        $appointment_data = array(
            'patient_id' => $patient_id,
            'appointment_date' => $appointment_date . ' ' . $appointment_time,
        );

        // Save the appointment to the database
        $this->AppointmentModel->create_appointment($appointment_data);

        // Redirect to the appointment list page
        redirect('SecretaryController/index');
    }

    public function order_management()
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Get orders from the database
        $data['orders'] = $this->OrderModel->get_orders();

        // Load the view
        $this->load->view('header');
        $this->load->view('Secretary/order_management', $data);
        $this->load->view('footer');
    }

    public function insurance_management() {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Retrieve insurance plan details
        $data['insurancePlans'] = $this->InsurancePlanModel->getAllInsurancePlans();
        
        // Load the view
        $this->load->view('header');
        $this->load->view('Secretary/insurance_management', $data);
        $this->load->view('footer');
    }

    public function view_billing($order_id)
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Get billing details based on the order ID
        $billing_data = $this->BillingModel->getBillingDetails($order_id);

        // Pass the billing details to the view
        $data['billing_data'] = $billing_data;

        // Load the view
        $this->load->view('header');
        $this->load->view('Secretary/view_billing', $data);
        $this->load->view('footer');
    }

    public function update_billing($order_id)
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Get the selected payment status from the form
        $payment_status = $this->input->post('payment_status');
        $insurance_claim_status = $this->input->post('insurance_claim_status');

        // Prepare data for update
        $data = array(
            'billed_amount' => $this->input->post('billed_amount'),
            'payment_status' => $payment_status,
            'insurance_claim_status' => $insurance_claim_status,
        );

        // Update the payment status in the database
        $this->BillingModel->updateBilling($order_id, $data);

        // Redirect back to the billing details page
        redirect('SecretaryController/view_billing/' . $order_id);
    }

    public function view_result($order_id)
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Get results details
        $result = $this->ResultsModel->getResultsByOrder($order_id);

        if (!$result) {
            // Handle if results are not found, e.g., show an error page or redirect
            show_error('Results not found', 404);
        }

        // Create a new PDF instance
        $pdf = new FPDF();
        $pdf->AddPage();

        // Set font
        $pdf->SetFont('Times', 'B', 14); // Font: Times New Roman, Style: Bold, Size: 14

        $pdf->Cell(0, 10, 'Result Details', 0, 1, 'C'); // Move to the center

        // Set font for content
        $pdf->SetFont('Times', '', 11); // Font: Times New Roman, Style: Regular, Size: 11

        // Add content to PDF
        $pdf->Cell(0, 10, 'Result ID: ' . $result->result_id, 0, 1, 'C');
        $pdf->Cell(0, 10, 'Order ID: ' . $result->order_id, 0, 1, 'C');
        $pdf->Cell(0, 10, 'Result ID: ' . $result->report_url, 0, 1, 'C');
        $pdf->Cell(0, 10, 'Interpretation: ' . $result->interpretation, 0, 1, 'C');
        $pdf->Cell(0, 10, 'Reporting Pathologist: ' . $result->reporting_pathologist, 0, 1, 'C');
    
        // Output PDF to browser and force download
        $pdf->Output('result.pdf', 'I');
    }    

    public function edit_profile()
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Assume you have the logged-in user's ID
        $user_id = $this->session->userdata('user_id');

        // Fetch user details for the logged-in user
        $data['user'] = $this->LoginCredentialModel->getUserById($user_id);

        // Load the view
        $this->load->view('edit_profile');
    }

    public function update_password()
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Get form input
        $password = $this->input->post('password');

        // Assume you have the logged-in user's ID
        $user_id = $this->session->userdata('user_id');

        // Update password
        $this->LoginCredentialModel->updatePassword($user_id, $password);

        // Redirect to the profile page or any other appropriate page
        redirect('SecretaryController/edit_profile');
    }

    public function create_order_billing()
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        $data['testsCatalog'] = $this->TestsCatalogModel->getAllTests();

        $this->load->view('header');
        $this->load->view('Secretary/create_order_billing', $data);
        $this->load->view('footer');
    }

    public function save_order_billing()
    {
        if (!$this->session->userdata('username')) {
            redirect('LoginController');
        }
        
        if ($this->session->userdata('role') !== 'secretary') {
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);

        
        // Order data
        $order_data = array(
            'patient_id' => $this->input->post('patient_id'),
            'test_code' => $this->input->post('test_name'),
            'ordering_physician' => $this->input->post('ordering_physician'),
            'order_date' => $this->input->post('order_date'),
        );

        // Save order and get order_id
        $order_id = $this->OrderModel->save_order_billing($order_data);

        // Billing data
        $billing_data = array(
            'order_id' => $order_id,
            'billed_amount' => $this->input->post('billed_amount'),
        );

        $this->BillingModel->save_billing($billing_data);

        // Redirect to a success page or display a success message
        redirect('SecretaryController/order_management');
    }
}
