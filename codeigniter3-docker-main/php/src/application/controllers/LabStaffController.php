<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LabStaffController extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->model('LabStaffModel');
        $this->load->model('TestsCatalogModel');
        $this->load->model('OrderModel');
        $this->load->model('ResultsModel');
    }

    public function index()
	{
        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "lab_staff") {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);

		$data['TestsCatalog'] = $this->LabStaffModel->getTestsCatalog();
        $this->load->view('header');
        $this->load->view('LabStaff/labstaff_dashboard',$data);
        $this->load->view('footer');
	}

    public function getTestsCatalog($id)
	{
        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "lab_staff") {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);

		$data['TestsCatalog'] = $this->TestsCatalogModel->getTestsCatalog($id);
        $this->load->view('header');
        $this->load->view('LabStaff/TestsCatalog',$data);
        $this->load->view('footer');
	}


    public function update_testsCatalog($id){

        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "lab_staff") {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);




        $this->form_validation->set_rules('cost', 'Cost', 'required|numeric');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('name', 'Name', 'required');

        if($this->form_validation->run() == false){
            $data['TestsCatalog'] = $this->TestsCatalogModel->getTestsCatalog($id);
            $data['show_alert'] = true;
            $message = 'Input Validation is invalid';
            $this->session->set_flashdata('fail_message', $message);

            $this->load->view('header');
            $this->load->view('LabStaff/TestsCatalog', $data);
            $this->load->view('footer');

        } else {
            $cost = $this->input->post('cost');
            $description = $this->input->post('description');
            $name = $this->input->post('name');

            $this->TestsCatalogModel->update_testsCatalog($id,$name,$description,$cost);

            $message = 'Tests Catalog '. $id .' updated successfully';

            $this->session->set_flashdata('success_message', $message);

            redirect('LabStaffController/index');
        }

    }

    public function create_testsCatalog()
    {
        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "lab_staff") {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        $this->load->view('header');
        $this->load->view('LabStaff/create_testsCatalog');
        $this->load->view('footer');
    }

    public function save_testsCatalog()
    {
        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "lab_staff") {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        $this->form_validation->set_rules('cost', 'Cost', 'required|numeric');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('name', 'Name', 'required');

        if($this->form_validation->run() == false){
            $message = 'Input Validation is invalid';
            $this->session->set_flashdata('fail_message', $message);

            $this->load->view('header');
            $this->load->view('LabStaff/create_testsCatalog');
            $this->load->view('footer');

        } else {
            $cost = $this->input->post('cost');
            $description = $this->input->post('description');
            $name = $this->input->post('name');
            // Create an array with appointment data
            $testsCatalog_data = array(
                'cost' => $cost,
                'description' => $description,
                'name' => $name, // Set the default status (you can adjust this based on your status table)
            );
            $insert_id = $this->TestsCatalogModel->insert_testsCatalog($testsCatalog_data);
            $message = 'Tests Catalog '. $insert_id .' added successfully';
            $this->session->set_flashdata('success_message', $message);
            redirect('LabStaffController/index');
        }
    }

    public function view_result($order_id)
    {
        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "lab_staff") {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Get results details
        $results = $this->ResultsModel->getResultsByOrder($order_id);
    
        if (!$results) {
            // Handle if results are not found, e.g., show an error page or redirect
            show_error('Results not found', 404);
        }
        // Load view with data
        $data['results'] = $results;
        $this->load->view('header');
        $this->load->view('LabStaff/view_result', $data);
        $this->load->view('footer');
    }

    public function result_management()
    {
        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "lab_staff") {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Get orders from the database
        $data['orders'] = $this->OrderModel->get_orders_results();
        // Load the view
        $this->load->view('header');
        $this->load->view('LabStaff/result_management', $data);
        $this->load->view('footer');
    }

    public function create_result($id){
        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "lab_staff") {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        // Get orders from the database
        $data['order_id'] = $id;
        // Load the view
        $this->load->view('header');
        $this->load->view('LabStaff/create_result', $data);
        $this->load->view('footer');

    }

    public function insert_data() {
        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "lab_staff") {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);

        $this->load->library('form_validation');
        // rule message 
        $this->form_validation->set_message('Checkorder', 'The order ID is not valid.');
        $this->form_validation->set_message('required', 'The %s field is required.');
        // Form validation rules
        $this->form_validation->set_rules('order_id', 'order ID', 'required|callback_Checkorder');
        $this->form_validation->set_rules('report_url', 'report url', 'required');
        $this->form_validation->set_rules('interpretation', 'interpretation', 'required');
        $this->form_validation->set_rules('reporting_pathologist', 'reporting pathologist', 'required');
        
        if ($this->form_validation->run()) {
            $data = [
                'order_id' => $this->input->post('order_id'),
                'report_url' => $this->input->post('report_url'),
                'interpretation' => $this->input->post('interpretation'),
                'reporting_pathologist' => $this->input->post('reporting_pathologist')
            ];
            
            $this->LabStaffModel->insert_data($data);

            $message = 'Order '. $this->input->post('order_id') .' add Result Record successfully';

            $this->session->set_flashdata('success_message', $message);

            redirect('LabStaffController/result_management');
            
        } else {
            $validation_errors = [
                'order_id_error' => form_error('order_id'),
                'report_url_error' => form_error('report_url'),
                'interpretation_error' => form_error('interpretation'),
                'reporting_pathologist_error' => form_error('reporting_pathologist')
            ];
            
            $formatted_errors = '';
            foreach ($validation_errors as $error) {
                if (!empty($error)) {
                    
                    $formatted_errors .= $error . ' ';
                }
            }
            $message = 'Input Validation is invalid';
            $this->session->set_flashdata('fail_message', $message);

            $this->load->view('header');
            $this->load->view('LabStaff/create_result/'.$this->input->post('order_id'), $data);
            $this->load->view('footer');
            
        }
    }
    
    public function Checkorder($order){
        if($this->LabStaffModel->checkorderID($order)){
            return true;
        }else{
            return false;
        }
    }

    public function update_data(){

        if (!$this->session->userdata('username')) {
            // Redirect to the login page
            redirect('LoginController');
        }

        if ($this->session->userdata('role') != "lab_staff") {
            // Redirect to the login page
            redirect('LoginController');
        }
        $this->current_db = $this->load->database($this->session->userdata('role'), TRUE);


        $this->load->library('form_validation');
        // rule message 
        $this->form_validation->set_message('Checkorder', 'The order ID is not valid.');
        $this->form_validation->set_message('required', 'The %s field is required.');
        // Form validation rules
        $this->form_validation->set_rules('result_id', 'result ID', 'required');
        $this->form_validation->set_rules('order_id', 'order ID', 'required');
        $this->form_validation->set_rules('report_url', 'report url', 'required');
        $this->form_validation->set_rules('interpretation', 'interpretation', 'required');
        $this->form_validation->set_rules('reporting_pathologist', 'reporting pathologist', 'required');

        if($this->form_validation->run() == false){
            // Get results details
            $results = $this->ResultsModel->getResultsByOrder($this->input->post('order_id'));
            $data['results'] = $results;
            $data['show_alert'] = true;
            $message = 'Input Validation is invalid';
            $this->session->set_flashdata('fail_message', $message);
            $this->load->view('header');
            $this->load->view('LabStaff/view_result', $data);
            $this->load->view('footer');
        } else {
            $data = [
                'report_url' => $this->input->post('report_url'),
                'interpretation' => $this->input->post('interpretation'),
                'reporting_pathologist' => $this->input->post('reporting_pathologist')
            ];
            $id = $this->input->post('result_id');

            $this->ResultsModel->update_result($id,$data);

            $message = 'Result '. $id .' updated successfully';

            $this->session->set_flashdata('success_message', $message);

            redirect('LabStaffController/result_management');
        }

    }


}