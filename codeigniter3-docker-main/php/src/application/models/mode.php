<?php
class mode extends CI_Model {

    public function generateRandomKey() {
        // Generate a random 16-byte key (128 bits)
        $key = bin2hex(random_bytes(16));

        return $key;
    }

    public function encryptData($data, $key) {
        // Make sure to properly escape and sanitize input to prevent SQL injection
        $data = $this->db->escape($data);
        $key = $this->db->escape($key);

        $query = $this->db->query("SELECT AES_ENCRYPT($data, $key) AS encrypted_data");
        $result = $query->row();

        return $result->encrypted_data;
    }

    public function decryptData($encryptedData, $key) {
        $encryptedData = $this->db->escape($encryptedData);
        $key = $this->db->escape($key);

        $query = $this->db->query("SELECT AES_DECRYPT($encryptedData, $key) AS decrypted_data");
        $result = $query->row();

        return $result->decrypted_data;
    }

    // ... other methods in your model

}




?>