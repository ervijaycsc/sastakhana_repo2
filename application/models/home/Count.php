<?php
class Count extends CI_Model {

	public function subpara_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		//$this->db->where("package_id",$update_id);
		 return $q->result();
		 
	}

	
}
?>