<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LoginController extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('form'); // Load the Form Helper
        $this->load->library('session'); // Load the session library
		$this->load->model('LoginCredentialModel');
	}

	public function index()
	{
        
		$this->load->helper('url');
		$this->load->view('login');
	}

    public function process_login()
    {
        // Validate user credentials
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $role = $this->input->post('role'); // Added line to get role from form

        $this->current_db = $this->load->database($role, TRUE);
        $user = $this->LoginCredentialModel->validate_user($username, $password, $role);
    
        if ($user) {
            if ($user->role !== $role) {
                show_error('Invalid role');
            }
    
            // Set session data
            $userdata = array(
                'user_id' => $user->login_credentials, // assuming you have a user id
                'username' => $user->username,
                'role' => $user->role
            );
    
            $this->session->set_userdata($userdata);
    
            // Redirect based on role
            switch ($user->role) {
                case 'lab_staff':
                    redirect('LabStaffController');
                    break;
                case 'secretary':
                    redirect('SecretaryController');
                    break;
                case 'patient':
                    redirect('PatientController');
                    break;
                default:
                    show_error('Invalid role');
            }
        } else {
            // Invalid credentials
            $data['error'] = 'Invalid username or password';
            $this->load->view('login', $data);
        }
    }

    public function logout()
    {
        // Destroy session and redirect to login page
        $this->session->sess_destroy();
        $this->db->close();
        redirect('LoginController');
    }
}