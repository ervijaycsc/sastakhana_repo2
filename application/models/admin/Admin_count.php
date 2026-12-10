<?php
class Admin_count extends CI_Model {
	public function logoandcontact_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function banner_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function mission_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
		public function feature_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function topper_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function ask_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function testi_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function post_count($table){
		$q = $this->db->query("SELECT count(jobpost_id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function job_count($table){
		$q = $this->db->query("SELECT count(job_id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function cinfo_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function fr_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}






	public function category_count($table){
		$q = $this->db->query("SELECT count(cid) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function logo_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	
	public function about_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function event_count($table){
		$q = $this->db->query("SELECT count(pro_id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function email_subscribe_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function contact_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function testimonial_count($table){
		$q = $this->db->query("SELECT count(tid) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function gallery_count($table){
		$q = $this->db->query("SELECT count(gid) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function donation_rate_count($table){
		$q = $this->db->query("SELECT count(rid) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	public function donation_enquiry_count($table){
		$q = $this->db->query("SELECT count(id) AS num_of_time  FROM $table");
		 return $q->result();
		 
	}
	
}
?>