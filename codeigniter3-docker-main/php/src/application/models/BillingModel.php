<?php

class BillingModel extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function getBillingByOrder($order_id) {
        // Retrieve billing information for a specific order
        $query = $this->current_db->get_where('Billing', ['order_id' => $order_id]);
        return $query->row();
    }

    public function getBillingDetails($order_id)
    {
        // Assuming you have a Billing table with relevant columns
        $this->current_db->select('*');
        $this->current_db->from('Billing');
        $this->current_db->where('order_id', $order_id);
        $query = $this->current_db->get();

        return $query->row();
    }

    public function getBillingDetails_by_role($order_id,$id)
    {
        //SELECT * FROM `Billing` as b, Patients as p, Orders where b.order_id = Orders.order_id and p.patient_id = Orders.patient_id and p.login_credentials_id = 6;
        // Assuming you have a Billing table with relevant columns
        $sql = "SELECT * FROM `Billing` as b, Patients as p, Orders where b.order_id = Orders.order_id and p.patient_id = Orders.patient_id and Orders.order_id = ? and p.login_credentials_id = ?  ";
        $query = $this->current_db->query($sql, array($order_id,$id));
        $patient = $query->row();

        return $query->row();
    }

    public function updateBilling($order_id, $data) {
        // Update billing information in the database
        $this->current_db->where('order_id', $order_id);
        $this->current_db->set($data); // Use set method to update the entry
        $this->current_db->update('Billing');
    }

    public function save_billing($data)
    {
        // Insert billing data into the 'billing' table
        $this->current_db->insert('Billing', $data);
    }
}
