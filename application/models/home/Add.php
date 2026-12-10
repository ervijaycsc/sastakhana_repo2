<?php
class Add extends CI_Model {

	public function guest_login_registration($table,$where,$email,$array){
		$q=$this->db->select('*')
		        ->where($where,$email)
		          ->get($table);
		            if(!$q->num_rows()){
						$q=$this->db->insert($table,$array);
					//	$q=$this->db->insert('admin',$array);
					} else {
						return False;
					}
	}


//	$query = $this->db->get('table1');
//foreach ($query->result() as $row) {
   //   $this->db->insert('table2',$row);
//}

	public function horoscop_insert($table,$array){
	   $q=$this->db->insert($table,$array);
	}

	 public function add_wish_list($id=NULL){

           $data = array(

              'cus_id' => $id,
              'pro_id' => $this->input->post('productid'),
              'created_at' => date('Y-m-d'),

            );

           $query = $this->db->get_where('tbl_wish_list',array('pro_id' => $this->input->post('productid')));
           $check =  $query->first_row();
           if ($check) {
             return 1;
           }else{
             $this->db->insert('tbl_wish_list',$data);
             return 2;
           }



       }



public function registration_insert($table,$where,$email,$where1,$email1,$array){
		
		
	   $q=$this->db->select('*')
		        ->where($where,$email)
		        ->where($where1,$email1)
			     ->get($table);
		            if(!$q->num_rows()){
						$q=$this->db->insert($table,$array);
					} else {
						return False;
					}
	}
	
public function user_access($table,$where,$email,$array){
		
	 $q=$this->db->select('*')
		        ->where($where,$email)
		      
			     ->get($table);
		            if(!$q->num_rows()){
						$q=$this->db->insert($table,$array);
					} else {
						return False;
					} 
            			 
	}

	public function addrequest($table,$array)
	{
			$q=$this->db->insert($table,$array);
	}


	
	  public function franchise_insert($table,$array){
	$q=$this->db->insert($table,$array);
}
	
	


	public function job_enquiry($table,$array){
		
		
	   $q=$this->db->insert($table,$array);
			     
            			 
	}
	public function anupam_enquiry($table,$array){
		 $q=$this->db->insert($table,$array);
	}


    public function user_enquiry($table,$array){
		
		
	   $q=$this->db->insert($table,$array);
			     
            			 
	}
	public function student_enquiry($table,$array){
		$q=$this->db->insert($table,$array);
	}

	  public function user_online($table,$array){
		
		
	   $q=$this->db->insert($table,$array);
			     
            			 
	}
	
	public function contact_enquiry($table,$array){
		
		
	   $q=$this->db->insert($table,$array);
			     
            			 
	}
	
	public function member_add($table,$array){
		
		
	   $q=$this->db->insert($table,$array);
			     
            			 
	}
	public function user_donation($table,$array){
		
		
	   $q=$this->db->insert($table,$array);
			     
            			 
	}
	
	  
}
?>