<?php

class Admin_edit extends CI_Model {


	public function view_query($table,$array){
		$q=$this->db->select('*')->where($array)->get($table);
		if($q->num_rows()){
			  return $q->row();
			  } else {
			  return false;
			  }
		}

		public function query_update($table,$where,$array){
		  $q=$this->db->where($where)->update($table,$array);
		  
		}


	public function slide_edetails($table,$where,$array,$id){

		$this->db->where($where,$id)

		->update($table,$array);

	}



	public function slide_show_e($table,$where,$id){

		$q=$this->db->select('*')

		->where($where,$id)

		->get($table);

		return $q->row();



	}



	public function letest_news_show($table,$where,$id){

		$q=$this->db->select('*')

		->where($where,$id)

		->get($table);

		return $q->row();

	}

	public function letest_news_edit($table,$where,$array,$id){

		$this->db->where($where,$id)

		->update($table,$array);

	}



























		public function logo_e_show($table,$where,$id){

		$q=$this->db->select('*')

		->where($where,$id)

		->get($table);

		return $q->row();

	}

	public function logo_edetails($table,$where,$array,$id){



		$this->db->where($where,$id)

				->update($table,$array);



	}



	

	

	public function testimonial_edit_show($table,$where,$id){

		

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	   

		return $q->row();

		

	}

	public function testimonial_edit($table,$where,$array,$id){

		//print_r($data);

		//$this->load->database();

	    $this->db->where($where, $id)

		       ->update($table,$array);

		

		

	}

public function edit_room_s($table,$where,$array,$id){

		$this->db->where($where, $id)

		       ->update($table, $array);

	}







	public function welcome_show_e($table,$where,$id){

		$q=$this->db->select('*')

		->where($where,$id)

		->get($table);

		return $q->row();

	}

	public function welcome_edetails($table,$where,$array,$id){



		$this->db->where($where,$id)

				->update($table,$array);

	}

	

	public function eduget_show_e($table,$where,$id){



		$q=$this->db->select('*')

		->where($where,$id)

		->get($table);

		return $q->row();

	}

	public function edugatee_details($table,$where,$array,$id){

		$this->db->where($where,$id)

				->update($table,$array);

	}

	public function shows_inner_edu($table,$where,$id){

		$q=$this->db->select('*')

		->where($where,$id)

		->get($table);

		return $q->row();

	}

	public function edit_inner_edu($table,$where,$array,$id){

		$this->db->where($where,$id)

		->update($table,$array);

	}

	public function feature_show_e($table,$where,$id){

		$q=$this->db->select('*')

		->where($where,$id)

		->get($table);

		return $q->row();

	}

	public function edit_featur($table,$where,$array,$id){

		$this->db->where($where,$id)

		->update($table,$array);

	}

	public function shows_inner_feature($table,$where,$id){

			$q=$this->db->select('*')

		->where($where,$id)

		->get($table);

		return $q->row();

	}

	public function edite_inner_feature($table,$where,$array,$id){

		$this->db->where($where,$id)

		->update($table,$array);

	}

	public function edit_top_show($table,$where,$id){

		$q=$this->db->select('*')

		->where($where,$id)

		->get($table);

		return $q->row();

	}

	public function edittop_title($table,$where,$array,$id){

		$this->db->where($where,$id)

		->update($table,$array);

	}

	public function shows_topper($table,$where,$id){

		$q=$this->db->select('*')

		->where($where,$id)

		->get($table);

		return $q->row();

	}

	public function topperstudent_edit($table,$where,$array,$id){

		$this->db->where($where,$id)

		->update($table,$array);

	}

	

	public function banner_edit_show($table,$where,$id){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

	}

	public function banner_edit($table,$where,$array,$id){

		

	    $this->db->where($where, $id)

		       ->update($table, $array);

	}

	public function coursed_eshow($table,$where,$id){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

	}

	public function editcourse_d($table,$where,$array,$id){

		 $this->db->where($where, $id)

		       ->update($table, $array);

	}

	public function editresult_d($table,$where,$array,$id){

		 $this->db->where($where, $id)

		       ->update($table, $array);

	}

	

		public function resultd_eshow($table,$where,$id){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

	}

	public function menu_show_edit($table,$where,$id){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	public function edit_menus($table,$where,$array,$id){

		//print_r($data);

		//$this->load->database();

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

	public function edit_smenus($table,$where,$array,$id){

		//print_r($data);

		//$this->load->database();

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

	public function smenu_show_edit($table,$where,$id){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}



	public function about_show_e($table,$where,$id){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	public function about_edetails($table,$where,$array,$id){

		//print_r($data);

		//$this->load->database();

	    $this->db->where($where, $id)

		       ->update($table, $array);

	}

	

	public function cmenu_show_edit($table,$where,$id){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

		public function shows_inner_class($table,$where,$id){

			$q=$this->db->select('*')

		->where($where,$id)

		->get($table);

		return $q->row();

	}

	public function edite_inner_class($table,$where,$array,$id){

		$this->db->where($where,$id)

		->update($table,$array);

	}

		public function shows_inner_class_content($table,$where,$id){

			$q=$this->db->select('*')

		->where($where,$id)

		->get($table);

		return $q->row();

	}

	public function edite_inner_classcontent($table,$where,$array,$id){

		$this->db->where($where,$id)

		->update($table,$array);

	}























		public function edit_staff($table,$where,$array,$id){

		//print_r($data);

		//$this->load->database();

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}



		public function staff_show_edit($table,$where,$id){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	 public function management_edit_show($table,$where,$id){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	



 public function edit_managemt($table,$where,$array,$id){

		//print_r($data);

		//$this->load->database();

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

	

	public function edit_eminities($table,$where,$array,$id){



  $this->db->where($where, $id)

		       ->update($table, $array);



	}

	public function edit_room_edit($table,$where,$array,$id){



		$this->db->where($where, $id)

				->update($table, $array);

	}

	public function edit_room_more($table,$where,$array,$id){

		$this->db->where($where, $id)

		       ->update($table, $array);

	}

	

	public function edit_eroom_number($table,$where,$array,$id){



			$this->db->where($where, $id)

			->update($table,$array);





	}

	public function edit_travel1($table,$where,$array,$id){



			$this->db->where($where,$id)

			->update($table,$array);



	}

	public function edit_rasoi($table,$where,$array,$id){

		$this->db->where($where,$id)

		->update($table,$array);

	}

	public function edit_corder($table,$where,$array,$rasoi_id){



  $this->db->where($where, $rasoi_id)

		       ->update($table, $array);



	}

	public function gallery_edit_show($table,$where,$id){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	

	public function edit_faq($table,$where,$array,$id){

		//print_r($a);die;

		//$this->load->database();

	  $this->db->where($where, $id)

		       ->update($table, $array);

		

	}





/*-----------------------------------------------------*/	

   public function category_edit_show($table,$where,$id){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	public function edit_category($table,$where,$array,$id){

		//print_r($data);

		//$this->load->database();

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

	

	

	public function logo_edit_show($table,$where,$id){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	public function logo_update($table,$where,$array,$id){

		

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

	public function admin_profile_show($table){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		       

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	public function admin_profile_edit($table,$array){

		

	    $this->db->update($table, $array);

		      

		

		

	}

	public function pemplate_edit_show($table,$where,$id){

		

	    $q=$this->db->select('*')

		       ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	public function pemp_edit($table,$where,$array,$id){

		

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

	public function product_edit_show($table,$where,$id){

		

	    $q=$this->db->select('*')

		       ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	public function product_edit_catshow($table,$where,$id){

		

	    $q=$this->db->select('*')

		       ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	public function product_edit_subshow($table,$where,$id){

		

	    $q=$this->db->select('*')

		       ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	

	

	public function product_edit($table,$where,$array,$id){

		

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

	public function video_edit_show($table,$where,$id){

		

	    $q=$this->db->select('*')

		       ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	public function video_edit($table,$where,$array,$id){

		

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

	public function about_update($table,$where,$array,$id){

		

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

	public function about_edit_show($table,$where,$id){

		//print_r($a);die;

		//$this->load->database();

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	    //print_r($q);exit;

		return $q->row();

		

	}

	

	

	

	

	

	public function gallery_edit($table,$where,$array,$id){

		

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

	public function donation_edit_show($table,$where,$id){

		

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	   

		return $q->row();

		

	}

	public function donation_edit($table,$where,$array,$id){

		

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

	public function page_edit_show($table,$where,$id){

		

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	   

		return $q->row();

		

	}

	public function page_edit($table,$where,$array,$id){

		

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

	public function subcategory_update_show($table,$where,$id){

		

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	   

		return $q->row();

		

	}

	public function category_updateshow($table,$where,$id){

		

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	   

		return $q->row();

		

	}

	public function edit_subcategory($table,$where,$array,$id){

		

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

	public function other_image_edit_show($table,$where,$id){

		

	    $q=$this->db->select('*')

		        ->where($where,$id)

			     ->get($table);

	   

		return $q->row();

		

	}

	public function other_image_edit($table,$where,$array,$id){

		

	    $this->db->where($where, $id)

		       ->update($table, $array);

		

		

	}

}

?>