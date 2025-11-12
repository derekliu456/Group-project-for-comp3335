<?php

class ResultsModel extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function getResultsByOrder($order_id) {
        $this->current_db->where('order_id', $order_id);
        $query = $this->current_db->get('Results');
        return $query->row();
    }

    public function getResultsByOrder_by_role($order_id,$id) {
        $sql = "SELECT r.* FROM `Results` as r, Patients as p, Orders as o where o.order_id = r.order_id and o.patient_id = o.patient_id and o.order_id = ? and p.login_credentials_id = ?";
        $query = $this->current_db->query($sql, array($order_id,$id));
        return $query->row();
    }

    // 

    public function update_result($id, $data){
        $this->current_db->where('result_id', $id);
        $this->current_db->update('Results',$data);
    }
   
    
}
