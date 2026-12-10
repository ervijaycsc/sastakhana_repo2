<?php
class Login1 extends CI_Model {
	
	public function admin_login($table,$array){
		//print_r($array);
		$q=$this->db->where($array)
		           ->where('status','1')
		            ->get($table);
					if($q->num_rows()){
						return $q->row();
					} else {
						return false;
					}
		
	}
	public function user_registration($table,$array){
		$q=$this->db->where($array)
		            ->get($table);
					if(!$q->num_rows()){
						$q=$this->db->insert($table,$array);;
					} else {
						return false;
					}
		
		           
		
	}
	public function user_login($table,$array){
		//print_r($array);
		$q=$this->db->where($array)

		         
		            ->get($table);
					if($q->num_rows()){
						return $q->row();
					} else {
						return false;
					}
					//print_r($array);die;
		
	}
	public function user_detail($table){
	   $username =$this->session->userdata['username'];
	   $q=$this->db->select('*')
		        ->where('u_name',$username)
			     ->get($table);
	    
		return $q->row();
	
	}
	

	
}
?>