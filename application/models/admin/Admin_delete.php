<?php
class Admin_delete extends CI_Model {

	public function logo_deletes($table,$where,$id){
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function welcome_deletes($table,$where,$id){
		$this->db->where($where,$id);
		$this->db->delete($table);
	}




	


	public function staff_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}

	public function staff_manag_delete($table,$where,$id){

		$this->db->where($where,$id);
		$this->db->delete($table);

	}
	public function room_delete($table,$where,$id){
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	
	public function room_eminities_delete($table,$where,$room_id,$id){
   
     $this->db->where($where,$room_id);
      $this->db->where($where,$id);
    $this->db->delete($table);
    redirect(base_url() .'shop_admin/eminities/'.$id);
  }
  public function serviceroom_delete($table,$where,$id){
  	$this->db->where($where,$id);
  	$this->db->delete($table);
  }
   public function room_no_delete($table,$where,$room_id,$id){
   	
  $this->db->where($where,$room_id);
      $this->db->where($where,$id);
    $this->db->delete($table);
    redirect(base_url() .'shop_admin/room_no/'.$id);
   	
   }
   public function travel_delete($table,$where,$id){
   	$this->db->where($where,$id);
  	$this->db->delete($table);

   }
   public function en_delete($table,$where,$id){
   		$this->db->where($where,$id);
  	$this->db->delete($table);

   }
   public function item_delete($table,$where,$id){
   	$this->db->where($where,$id);
   	$this->db->delete($table);
   }
   public function book_delete($table,$where,$id){
   		$this->db->where($where,$id);
   	$this->db->delete($table);
   	
   }
   public function faq_delete($table,$where,$id){
   	$this->db->where($where,$id);
   	$this->db->delete($table);
   }





	/*----------------------------------------*/
	
   public function category_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function banner_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function product_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function contact_enquiry_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function user_enquiry_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function menu_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function testimonial_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function gallery_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function contact_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function email_subscribe_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function donation_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function pages_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function member_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	
	public function subcategory_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function pincode_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
	public function pincode_delete_check($table,$where,$id) {
		foreach($id as $value) {
			$this->db->where($where,$value);
			$this->db->delete($table);
		}

		
	}
	public function other_image_delete($table,$where,$id) {
		
		$this->db->where($where,$id);
		$this->db->delete($table);
	}
}
?>