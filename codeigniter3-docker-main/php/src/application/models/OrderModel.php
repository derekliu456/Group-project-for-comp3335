<?php
class OrderModel extends CI_Model
{
    public function __construct()
    {
    }

    // Get a specific order by order_id
    public function get_order($order_id)
    {
        $query = $this->current_db->get_where('Orders', array('order_id' => $order_id));
        return $query->row(); // Return a single row
    }

    // Get a specific order by patient_id
    public function get_order_by_users($patient_id)
    {
        $this->current_db->select('order_id', 'ordering_physician', 'order_date','STATUS');
        $query = $this->current_db->get_where('Orders', array('patient_id' => $patient_id));
        return $query->result(); // Return a single row
    }

    // Get all orders
    public function get_all_orders()
    {
        $query = $this->current_db->get('Orders');
        return $query->result(); // Return all rows
    }

    public function getOrdersByPatient($patient_id) {
        // Retrieve orders for a specific patient
        $this->current_db->select('*');
        $this->current_db->from('Orders');
        $this->current_db->where('patient_id', $patient_id);
        $query = $this->current_db->get();
        return $query->result();
    }

    public function get_orders()
    {
        // Retrieve orders from the database with patient and test names
        $this->current_db->select('Orders.*, Patients.name AS patient_name, TestsCatalog.name AS test_name');
        $this->current_db->from('Orders');
        $this->current_db->join('TestsCatalog', 'Orders.test_code = TestsCatalog.test_code');
        $this->current_db->join('Patients', 'Orders.patient_id = Patients.patient_id');
        $query = $this->current_db->get();
    
        return $query->result();
    }

    public function get_orders_patient($id)
    {
        $this->current_db->select("patient_id")->get_where('Patients', ['login_credentials_id' => $id])->row();
        $data = $this->current_db->select("patient_id")->get_where('Patients', ['login_credentials_id' => $id])->row();

        // Retrieve orders from the database with patient and test names
        $this->current_db->select('Orders.*, Patients.name AS patient_name, TestsCatalog.name AS test_name');
        $this->current_db->from('Orders');
        $this->current_db->join('TestsCatalog', 'Orders.test_code = TestsCatalog.test_code');
        $this->current_db->join('Patients', 'Orders.patient_id = Patients.patient_id');
        // Add a WHERE clause to filter by the specified LoginCredential ID
        $this->current_db->where('Orders.patient_id', $data->patient_id);
        $query = $this->current_db->get();
        return $query->result();
    } 
    
    public function save_order_billing($data) {
        // Save the order and billing information to the database
        $this->current_db->insert('Orders', $data);
        return $this->current_db->insert_id(); // Get the last inserted id (order_id)
    }
    
    
    public function get_orders_results(){
        // Retrieve orders from the database with patient and test names
        $this->current_db->select('*');
        $this->current_db->from('ResultView');

        $query = $this->current_db->get();
    
        return $query->result();
    }
}
?>
