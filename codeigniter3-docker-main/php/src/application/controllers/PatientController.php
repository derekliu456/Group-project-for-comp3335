<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// application/controllers/SecretaryController.php

class PatientController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->model('PatientModel');
        $this->load->model('InsurancePlanModel');
        $this->load->model('OrderModel');
        $this->load->model('BillingModel');
        $this->load->model('AppointmentModel');
        $this->load->model('TestsCatalogModel');
        $this->load->model('ResultsModel');
        $this->load->model('mode');
        $this->load->model('LoginCredentialModel');

        
        $this->load->library('encryption');
    }

    //http://localhost:7700/index.php/patientController/index
    public function index(){
        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "patient") {
            // Redirect to the login page
            redirect('LoginController');
        }

        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        $data['appointments'] = $this->PatientModel->getPatientAppointment($this->session->userdata('user_id'));
        
        
        $data['key'] = bin2hex(random_bytes(16));



        // Hash the password
        // $data['pwd'] = password_hash($plainPassword, PASSWORD_BCRYPT);
        
        
        $this->load->view('header');
        $this->load->view('Patient/patient_dashboard',$data);
        $this->load->view('footer');
    }

    public function order_management(){
        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "patient") {
            // Redirect to the login page
            redirect('LoginController');
        }

        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Get order details
        $data['orders'] = $this->OrderModel->get_orders_patient($this->session->userdata('user_id'));
        
        $this->load->view('header');
        $this->load->view('Patient/order_management', $data);
        $this->load->view('footer');

    }

    public function view_billing($order_id)
    {
        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "patient") {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Get billing details based on the order ID
        $billing_data = $this->BillingModel->getBillingDetails_by_role($order_id,$this->session->userdata('user_id'));

        $data["id"] = $order_id;

        if (!isset($billing_data)) {
            $this->load->view('header');
            $this->load->view('Patient/view_permission', $data);
            $this->load->view('footer');
        }

        // Pass the billing details to the view
        $data['billing_data'] = $billing_data;

        // Load the view
        $this->load->view('header');
        $this->load->view('Patient/view_billing', $data);
        $this->load->view('footer');
    }

    public function view_result($order_id)
    {
        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "patient") {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        //checkOrderResult

        // Get results details
        $results = $this->ResultsModel->getResultsByOrder_by_role($order_id,$this->session->userdata('user_id'));
    
        if (!$results) {
            // Handle if results are not found, e.g., show an error page or redirect
            $this->load->view('header');
            $this->load->view('Patient/view_permission');
            $this->load->view('footer');
        }
    
        // Load view with data
        $data['results'] = $results;
        $this->load->view('header');
        $this->load->view('Patient/view_result', $data);
        $this->load->view('footer');

    }

    public function getAppointments(){
        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);

        $data['appointments'] = $this->PatientModel->getPatient($this->session->userdata('user_id'));

        $this->load->view('header');
        $this->load->view('Secretary/secretary_dashboard', $data);
        $this->load->view('footer');
    }


    public function profile(){

        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);

        $id = $this->session->userdata("user_id");
        $key = $this->LoginCredentialModel->getEncyptionKey($id);

        $data['patient'] = $this->PatientModel->getPatientDetails($id);

        $this->load->view('header');
        $this->load->view('Patient/profile', $data);
        $this->load->view('footer');

    }

    //it control the iv, ignore 
    public function test_encrpytion() {
        // Your main controller logic here
        $data_to_encrypt = "Hello, World!";
        $key = "0+FyIsiwZcMMDnpVd2j5mG/6NTDm8ywuY8/rXSUVcJU83XSsv+BH2Sfkaw+ZToyUGDlsLL0ZUGe36PixprSkytVpUxTxwgxkrntok8eth13S6NhwBtVpObIRV6U9/i8MJqME3c2d9jVi5ZpVDW0lM1y1ENU9MxzneglHBkVzYrJ+bsAXbbsjwp/GYiDzWaVsjWK5ecsDd8AOlfB1nVa7hoqmmi1vInnVwRL2iS9L4rknSQEpli3jL3SSDCIfB6IlqvZCDuO9k2oeHzApqhM3Ew==";

        
        // generate key
        $this->encryption->initialize(
            array(
                    'cipher' => 'aes-256',
                    'mode' => 'cbc',
                    'key' =>   $data_to_encrypt 
            )
        );
        //patient1_password
        //patient2_password


        // $ciphertext = $this->encryption->encrypt($plain_text);
        
        $data['ciphertext'] = $this->encryption->encrypt($data_to_encrypt);
        $data['decryptext'] = $this->encryption->decrypt($data['ciphertext']);
        $password = 'staff1_password'; // Replace with the actual password entered by the user

        $data['salt'] = PASSWORD_BCRYPT;
        // Hash the password
        $data['hashed_password'] = password_hash($password, '2y');


        $this->load->view('my_view', $data);
    }




}
?>
