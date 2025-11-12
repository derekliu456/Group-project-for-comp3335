<?php

class LoginCredentialModel extends CI_Model {

    public function __construct() {
    }

    public function validate_user($username, $password, $role)
    {
        // Assuming you have a users table with columns id, username, password, and role
        $query = $this->current_db->get_where('LoginCredential', array('username' => $username, 'role' => $role));

        $data = $query->row();

        if ($data) {
            // Retrieve the hashed password from the database
            $hashedPassword = $data->password;

            // Check if the entered password matches the stored hashed password
            if (password_verify($password, $hashedPassword)) {
                // Passwords match, allow the login
                return $data;
            }
        }
        // No matching user or incorrect password
        return NULL;
    }

    public function getEncyptionKey($id){

        $query = $this->current_db->select('encryption_key')->get_where('LoginCredential',array('login_credentials' => $id));
        return $query->row();

    }


    

    
}
