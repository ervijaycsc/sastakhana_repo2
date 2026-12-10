<?php
class Edit extends CI_Model {


		public function edit_ppprofile($table,$array,$where,$where1,$user_id,$id){
		$this->db->where($where,$user_id);
		$this->db->where($where1,$id);
		 $this->db->update($table,$array);

	}
	public function query_update($table,$where,$array){
		  $q=$this->db->where($where)->update($table,$array);
		  
		}
		public function edit_pprofile($table,$where,$array,$id){
		$this->db->where($where,$id)
		->update($table,$array);
	}
	
		public function profileshow($table,$where,$id){
		//print_r($a);die;
		//$this->load->database();
	    $q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
	    //print_r($q);exit;
		return $q->row();
		
	}
		public function pprofileshow($table,$where1,$user_id,$where,$id){
		//print_r($a);die;
		//$this->load->database();
	    $q=$this->db->select('*')
		        ->where($where1,$user_id)
		        ->where($where,$id)
			     ->get($table);
	    //print_r($q);exit;
		return $q->row();
		
	}
	public function edit_chngprofile($table,$where,$where1,$array,$id,$old){
		 $q=$this->db->select('*')
		        ->where($where,$id)
		        ->where($where1,$old)
		 ->get($table);
		 	if(!$q->num_rows()){
		$q=$this->db->update($table,$array);
	}else{
		return false;
	}


}


	public function edit_room_s($table,$where,$array,$id){
		$this->db->where($where, $id)
		       ->update($table, $array);
	}



 public function get_updatePassword($email,$password){

  $data = array(

  'u_password' => $password

  );

  $this->db->where('u_email',$email);
  return $this->db->update('registration',$data);


 }
   public function get_customer_email($email){

        $query = $this->db->get_where('registration',array('u_email' => $email));
        return $query->first_row();
       }



	
}
?>