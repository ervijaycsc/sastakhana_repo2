<?php
class Login_model extends CI_Model{
	
	public function login($table,$array){
		  $q=$this->db->where($array)->get($table);
		  if($q->num_rows()){
			  return $q->row();
			  } else {
			  return false;
			  }
		}
}	
?>