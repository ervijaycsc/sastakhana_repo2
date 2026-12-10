<?php
class Update_model extends CI_Model{
	
	public function query_update($table,$where,$array){
		  $q=$this->db->where($where)->update($table,$array);
		  
		}
	public function view_query($table,$array){
		$q=$this->db->select('*')->where($array)->get($table);
		if($q->num_rows()){
			  return $q->row();
			  } else {
			  return false;
			  }
		}
}	
?>