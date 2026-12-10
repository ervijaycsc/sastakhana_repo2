<?php
class Admin_show extends CI_Model {


		public function ajaxdata_showcats($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->result();
            			 
	}

	public function query_showbyslugby($table,$where,$name,$order){
		  $q=$this->db->select('*')->where($where)->order_by($name,$order)->get($table);
		  if($q->num_rows()){
			  return $q->result();
			  } else {
			  return false;
			  }
		}
		
		
	public function get_orders()
{
    return $this->db
        ->select('
            tbl_user.f_name,
            tbl_user.mobile,

            user_order_details.id as order_id,
            user_order_details.unique_order_id,
            user_order_details.order_status,
            user_order_details.payment,

            order_items_details.id as item_id,
            order_items_details.items_name,
            order_items_details.qty,
            order_items_details.price
        ')
        ->from('user_order_details')
        ->join(
            'tbl_user',
            'tbl_user.id=user_order_details.user_id',
            'left'
        )
        ->join(
            'order_items_details',
            'order_items_details.user_order_details_id=user_order_details.id',
            'left'
        )
        ->order_by('user_order_details.id', 'ASC')
        ->get()
        ->result();
}	


	public function slide_show($table){
		$q=$this->db->select('*')
		//->where('status','1')
		->get($table);
		return $q->result();
	}
	public function slide1_show($table){
		$q=$this->db->select('*')
		->where('status','1')
		->get($table);
		return $q->result();
	}
	public function premimimreg_show($table){

				$q=$this->db->select('*')
				->where('status','1')
		->get($table);
		return $q->result();


	}
	    public function blog_show($table){
		$q=$this->db->select('*')
		->where('status','1')
		->get($table);
		return $q->result();


	}

		public function freereg_show($table){

		$q=$this->db->select('*')
		->where('status','0')
		->get($table);
		return $q->result();


	}

		public function malereg_show($table){

				$q=$this->db->select('*')
				->where('gender','Male')
		->get($table);
		return $q->result();


	}

			public function femalereg_show($table){

				$q=$this->db->select('*')
				->where('gender','Female')
		->get($table);
		return $q->result();


	}

	

	public function ajaxdata_show2($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->result();
            			 
	}
		public function register_show($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}
	
	
	

































	

		 public function get_parameter($table)
	{

		$q=$this->db->select('*')
		// ->where($where,$id)
			     ->get($table);
		     return $q->result();
	}
	public function get_parameterid($table,$where,$id){

		$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->row();

	}
	public function edit_show_para($table,$where,$id){

			$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->row();

	}
		public function doctor_show($table,$where,$id){

			$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->row();

	}
	

	public function pack_show($table){

			$q=$this->db->select('*')
			     ->get($table);
		     return $q->row();

	}

	public function sub_show($table){

			$q=$this->db->select('*')
			     ->get($table);
		     return $q->result();

	}
	public function re_show($table,$where,$id){
			$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->result();

	}

	public function show_parame($table,$where,$id){

		$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->result();
	}
	public function ajaxdata_show1para($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->result();
            			 
	}
	public function testimonial_show($table){
		$q=$this->db->select('*')
		        //->where('tstatus','1')
		         ->order_by("id", "desc")
			     ->get($table);
		     return $q->result();
            			 
	}
	public function testimonial_view($table,$where,$id){
		$q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}
		public function order_show11($table,$where,$id){

		  $q=$this->db->select('*')
		  ->where($where,$id)
		  ->get($table);
		     return $q->row();

	}
	
	public function single_show($table,$where,$id){

		  $q=$this->db->select('*')
		  ->where($where,$id)
		  ->get($table);
		     return $q->row();

	}






















	public function show_logo($table){
		$q=$this->db->select('*')
		->get($table);
		return $q->result();
	}
	public function welcome_show($table){
		$q=$this->db->select('*')
		->get($table);
		return $q->result();
	}
	
	public function edugate_show($table){
		$q=$this->db->select('*')
		->get($table);
		return $q->result();
	}

	public function show_inner_edu($table,$where,$id){
		$q=$this->db->select('*')
		->where($where,$id)
		->get($table);
		return $q->result();

	}
	public function show_fe($table){
		$q=$this->db->select('*')
		->get($table);
		return $q->result();
	}
	public function get_roomid2($table,$where,$id){
		$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->row();

	}
	public function show_inner_feature($table,$where,$id){
		$q=$this->db->select('*')
		->where($where,$id)
		->get($table);
		return $q->result();
	}
	public function top_show($table){
		$q=$this->db->select('*')
		->get($table);
		return $q->result();
	}
	public function get_roomid3($table,$where,$id){
		$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->row();

	}
	public function show_toper($table,$where,$id){
		$q=$this->db->select('*')
		->where($where,$id)
		->get($table);
		return $q->result();
	}
	public function menus_show($table){
		$q=$this->db->select('*')
		->get($table);
		return $q->result();

	}
		public function smenus_show($table){
		$q=$this->db->select('*')
		->get($table);
		return $q->result();

	}
	public function sm_show($table){
		$q=$this->db->select('*')
		->get($table);
		return $q->result();

	}
		public function sm_show1($table){
		$q=$this->db->select('*')
	    ->order_by("id", "desc")
		->get($table);
		return $q->result();

	}
	public function aboutc_show($table){
		$q=$this->db->select('*')
		->get($table);
		return $q->result();

	}
	public function get_roomidcourse2($table,$where,$id){
		$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->row();

	}
	public function show_inner_class($table,$where,$id){
		$q=$this->db->select('*')
		->where($where,$id)
		->get($table);
		return $q->result();
	}
	public function show_class($table,$where,$id){
		$q=$this->db->select('*')
			->where($where,$id)
		->get($table);
		return $q->result();

	}

public function show_content_class($table,$where,$id){
		$q=$this->db->select('*')
		->where($where,$id)
		->get($table);
		return $q->result();
	}
	public function show_jobpost($table){
		$q=$this->db->select('*')
		
		->get($table);
		return $q->result();
	}
	public function get_roomidofer($table,$where,$id){
		$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->row();

	}
	public function student_per_show($table,$where,$id){
		$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->row();

	}
	public function career_show($table){
		$q=$this->db->select('*')
		
			     ->get($table);
		     return $q->result();
		
	}
	public function get_roomidcompe($table,$where,$id){
		$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->row();

	}
		public function get_roomidanswer($table,$where,$id){
		$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->row();

	}














	public function show_staff(){
		$this->db->select('*');
		$this->db->from('staff_managment AS vk');
		$this->db->join('staff AS v','vk.staff = v.id','INNER');
		       $query = $this->db->get();
		        return $query->result();



	}

	public function show_staff_cat($table){
		
		
	   $q=$this->db->select('*')
	          
			     ->get($table);
		     return $q->result();
            			 
	}

	public function staffcate_show($table){
		
		
	   $q=$this->db->select('*')
	          
			     ->get($table);
		     return $q->result();
            			 
	}

	public function staff_ma_show($table){

$q=$this->db->select('*')
->get($table);
return $q->result();

	}
	public function manage_staff_show($table){
	 $q=$this->db->select('*')
			     ->get($table);
		     return $q->result();


		    }


		    public function manage_hotel_show($table){
	 $q=$this->db->select('*')
			     ->get($table);
		     return $q->result();


		    }

		    public function room_show_model($table){
		    	$q=$this->db->select('*')
		    	->get($table);
		    	return $q->result();
		    }
		    public function room_delete_show($table){
		    	$q=$this->db->select('*')
		    	->get($table);
		    	return $q->result();
		    }

		    public function get_roomid($table,$where,$id)
	{

		$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->row();
	}
	public function eminities_shoe_model($table,$where,$id){
	$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->result();
		    }

		    public function room_emi_delete_show($table,$where,$id){
		    		$q=$this->db->select('*')
		    	->get($table);
		    	return $q->result();
		    }

		    public function edit_show_emi($table,$where,$id){
		$q=$this->db->select('*')
		 ->where($where,$id)
		    	->get($table);
		    	return $q->row();
	}
	public function edit_show_room($table,$where,$id){
$q=$this->db->select('*')
		 ->where($where,$id)
		    	->get($table);
		    	return $q->row();

	}
	public function more_img($table,$where,$id){
		$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->result();
		    
	}
	public function edit_show_more($table,$where,$id){

			$q=$this->db->select('*')
		 ->where($where,$id)
		    	->get($table);
		    	return $q->row();
	}
	public function show_rservice($table,$where,$id){
		$q=$this->db->select('*')
		->where($where,$id)
		->get($table);
		return $q->result();
	}
	public function show_rservice_delete($table){
		$q=$this->db->select('*')
		->get($table);
		return $q->result();
	}
	public function edit_show_rservice($table,$where,$id){
		$q=$this->db->select('*')
		 ->where($where,$id)
		    	->get($table);
		    	return $q->row();

	}
	 public function hotel_service_s($table){
		    	$q=$this->db->select('*')
		    	->get($table);
		    	return $q->result();
		    }
    public function room_no_show($table,$where,$id)
    {
    		$q=$this->db->select('*')
    		 ->where($where,$id)
		    	->get($table);
		    	return $q->result();
    }
    public function r_nu_show($table,$where,$id){

    	$q=$this->db->select('*')
    		 ->where($where,$id)
		    	->get($table);
		    	return $q->row();
    }
    public function travel_show_model($table){
    	$q=$this->db->select('*')
    	->get($table);
    	return $q->result();
    }
    public function edit_show1($table,$id)
    {
    	$q=$this->db->select('*')
    		 ->where($where,$id)
		    	->get($table);
		    	return $q->row();
    }
    public function edit_show_t($table,$where,$id){
				$q=$this->db->select('*')
    		 ->where($where,$id)
		    	->get($table);
		    	return $q->row();

	}
	public function enquiry_show_model(){
		

		      
		$this->db->select('*');    
$this->db->from('enquiry');
$this->db->join('tbl_hotelroom', 'enquiry.r_id = tbl_hotelroom.room_id');
//$this->db->join('table3', 'table1.id = table3.id');
$query = $this->db->get();
return $query->result();



	}
		public function ajaxdata_showrooom($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->result();
            			 
	}
	public function check_show($table){
		$this->db->from('checkavail');
$this->db->join('tbl_hotelroom', 'checkavail.r_id = tbl_hotelroom.room_id');
$this->db->order_by("id", "desc");;
//$this->db->join('table3', 'table1.id = table3.id');
$query = $this->db->get();
		     return $query->result();

	}
	public function rasoi_itemshow($table){
		$q=$this->db->select('*')
    	->get($table);
    	return $q->result();

	}
	public function edit_singlei($table,$where,$id){
		$q=$this->db->select('*')
		->where($where,$id)
    	->get($table);
    	return $q->row();


	}
	 public function oget_roomid($table,$where,$id)
	{

		$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->row();
	}
	public function ajaxdata_showitem($table,$where,$id){

		  $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->result();


	}
	public function cutomer_item_model($table,$where,$id){

		$this->db->from('tbl_cutomer_order');
$this->db->join('tbl_rasoi', 'tbl_cutomer_order.item = tbl_rasoi.rasoi_id');
//$this->db->join('table3', 'table1.id = table3.id');
$this->db->where($where,$id);
$query = $this->db->get();
		     return $query->result();
		

	}
	public function edit_custrsoi_show($table,$where,$id){

		$q=$this->db->select('*')
		 ->where($where,$id)
		    	->get($table);
		    	return $q->row();

	}
	public function ajaxdata_showitem2($table,$where,$id){

		  $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->result();


	}
	public function rasoi_edititemshow($table){
		$q=$this->db->select('*')
    	->get($table);
    	return $q->result();

	}
	public function show_booked_number($table){
		$q=$this->db->select('*')
    	->get($table);
    	return $q->result();

	}
	public function room_form_show($table,$where,$id){

		$q=$this->db->select('*')
		->where($where,$id)
    	->get($table);
    	return $q->row();

	}
	public function invoice_show($table,$where,$id)
{

$q=$this->db->select('*')
		//->where($where,$room_id)
		->where($where,$id)
    	->get($table);
    	return $q->row();
}
public function in_showf($table,$where,$id)
{
$this->db->from('tbl_cutomer_order');
$this->db->join('tbl_rasoi', 'tbl_cutomer_order.item = tbl_rasoi.rasoi_id');
//$this->db->join('table3', 'tbl_cutomer_order.croom_id = tbl_hotelroom.id');
$this->db->where($where,$id);
$query = $this->db->get();
		     return $query->result();
}
public function in_room($table,$where,$id)
{
$this->db->from('tbl_hotelroom');
$this->db->join('checkavail', 'tbl_hotelroom.room_id = checkavail.r_id');
//$this->db->join('table3', 'tbl_cutomer_order.croom_id = tbl_hotelroom.id');
$this->db->where($where,$id);
$query = $this->db->get();
		     return $query->row();
}
public function gallery_show($table){
		$q=$this->db->select('*')
		        //->where($where,$id)
				->order_by('gid','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function faqshow($table){
		$q=$this->db->select('*')
		->order_by('faq_id','desc')
		->get($table);
		return $q->result();
	}
	public function faqe_show($table,$where,$id){
		$q=$this->db->select('*')
		->where($where,$id)
		->get($table);
		return $q->row();
	}
	public function banner_show($table){
		
		
	   $q=$this->db->select('*')
	          ->order_by('id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function course_show($table){
		
		
	   $q=$this->db->select('*')
	          ->order_by('id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
		public function result_show($table){
		
		
	   $q=$this->db->select('*')
	          ->order_by('id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	
	







	/*------------------------------------------------*/

	public function user_registration($table){
		
		
	   $q=$this->db->select('*')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function Admin_show_image($table){
		
		
	   $q=$this->db->select('*')
			     ->get($table);
		     return $q->row();
            			 
	}
	
	public function user_profile($table){
		
		
	   $q=$this->db->select('*')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function category_show($table){
		
		
	   $q=$this->db->select('*')
			     ->get($table);
		     return $q->result();
            			 
	}
	
	
	public function text_news_show($table){
		
		
	   $q=$this->db->select('*')
	         ->where('news_type','text_news')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function text_news_view($table,$where,$id){
		$q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}
	public function package_show($table){
		
		
	   $q=$this->db->select('*')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function user_enquiry_package($table){
		
		
	   $q=$this->db->select('*')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function package_enquiry_view($table,$where,$id){
		$q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}
	public function video_news_show($table){
		
		
	   $q=$this->db->select('*')
	         ->where('news_type','video_news')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function video_news_view($table,$where,$id){
		$q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}
	public function youtube_news_show($table){
		
		
	   $q=$this->db->select('*')
	         ->where('news_type','youtube_news')
			     ->get($table);
		     return $q->result();
            			 
	}
	
	
	public function logo_show($table){
		
		
	   $q=$this->db->select('*')
	          ->order_by('id','desc')
			     ->get($table);
		     return $q->row();
            			 
	}
	public function logo_view($table,$where,$id){
		$q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}
	public function pemplate_view($table,$where,$id){
		$q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}
	
	public function all_category_show($table){
		
		
	   $q=$this->db->select('*')
	          ->order_by('cid','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function menucate_show($table){
		
		
	   $q=$this->db->select('*')
	          
			     ->get($table);
		     return $q->result();
            			 
	}
	public function category_show_menu($table){
		
		
	   $q=$this->db->select('*')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function menu_show(){
		
		
	    /* $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->result(); */ 
			  $this->db->select('*');
		$this->db->from('category AS s');
		$this->db->join('cat AS c', 's.menu_id = c.id', 'INNER');
		$query = $this->db->get();
		return $query->result(); 
            			 
	}
	public function pemplate_show($table){
		
		
	   $q=$this->db->select('*')
			     ->get($table);
		     return $q->row();
            			 
	}
	public function video_show($table){
		
		
	   $q=$this->db->select('*')
	            ->order_by('id','desc')
			     ->get($table);
		     return $q->row();
            			 
	}
	public function product_view($table,$where,$id){
		$q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}
	public function about_show($table){
		$q=$this->db->select('*')
		        //->where('status','1')
			     ->get($table);
		     return $q->row();
            			 
	}
	public function about_view($table,$where,$id){
		$q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}
	public function contact_enquiry_show($table){
		$q=$this->db->select('*')
		        //->where('status','1')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function contact_enquiry_view($table,$where,$id){
		$q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}
	public function user_enquiry_show($table){
		$q=$this->db->select('*')
		        //->where('status','1')
			     ->get($table);
		     return $q->result();
			
            			 
	}
	public function pro_show_match(){
		/* $q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->result(); */
			 $this->db->select('*');
		$this->db->from('enquiry AS s');
		$this->db->join('product AS c', 's.pro_id = c.id', 'INNER');
		$query = $this->db->get();
		return $query->result();
            			 
	}
	public function user_enquiry_view($table,$where,$id){
		$q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}
	
	public function contact_enquiry($table){
		$q=$this->db->select('*')
		        //->where($where,$id)
				->order_by('id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function email_subscribe_show($table){
		$q=$this->db->select('*')
		        //->where($where,$id)
				->order_by('id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function donation_rate_show($table){
		$q=$this->db->select('*')
		        //->where($where,$id)
				->order_by('rid','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function pages_show($table){
		$q=$this->db->select('*')
		        //->where($where,$id)
				->order_by('pid','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function pages_view($table,$where,$id){
		$q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}
	public function member_show($table){
		$q=$this->db->select('*')
		        //->where($where,$id)
				->order_by('id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function donation_enquiry($table){
		$q=$this->db->select('*')
		        //->where($where,$id)
				->order_by('id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function category_view($table,$where,$id){
		$q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}
	
	public function ajaxdata_show1($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->result();
            			 
	}

	public function subcategory_show111(){
		/* $q=$this->db->select('*')
		        ->where($where,$id)
			     ->get($table);
		     return $q->result(); */
			 $this->db->select('*');
		$this->db->from('cat AS s');
		$this->db->from('category AS s');
		$this->db->join('subcategory AS c', 's.pro_id = c.id', 'INNER');
		$query = $this->db->get();
		return $query->result();
            			 
	}
	public function subcategory_show(){
		$this->db->select('*');
		$this->db->from('subcategory AS c');
		$this->db->join('cat AS m', 'c.menu_id = m.id', 'INNER');
		$this->db->join('category AS s', 'c.cat_id = s.cid', 'INNER');
		$query = $this->db->get();
		return $query->result();
            			 
	}
	public function pincode_show($table){
		
		
	   $q=$this->db->select('*')
	         //->where($where,$id)
			     ->get($table);
		     return $q->result();
            			 
	}
	public function other_image_show($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->result();
            			 
	}
	public function show_query($table){
		 $q=$this->db->select('*')
	                ->get($table);
		     return $q->result();

	}
	
	
	
}
?>