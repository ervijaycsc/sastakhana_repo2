<?php
class Admin_status extends CI_Model {

	 public function status_query($table,$where,$update){
		
	    $this->db->where($where)
		       ->update($table,$update);
	}

	public function team_status($id,$update)
	{
		$q=$this->db->query("update team_tbl set status='$update' where id='$id'");
	}


	public function award_status($id,$update)
	{
		$q=$this->db->query("update award_tbl set status='$update' where id='$id'");
	}

	public function service_pro_status($id,$update)
	{
		$q=$this->db->query("update service_pro_tbl set status='$update' where id='$id'");
	}
	
	public function citycat_status1($id,$update){
		$q=$this->db->query("update city_cat_tbl set status='$update' where id='$id'");
	}
	
	public function statecat_status1($id,$update){
		$q=$this->db->query("update state_cat_tbl set status='$update' where id='$id'");
	}
	
	public function developercat_status1($id,$update){
		$q=$this->db->query("update developer_cat_tbl set status='$update' where id='$id'");
	}
	
	

	public function leader_status($id,$update)
	{
		$q=$this->db->query("update leader_tbl set status='$update' where id='$id'");
	}
	public function faq_status($id,$update)
	{
		$q=$this->db->query("update faq_tbl set status='$update' where id='$id'");
	}

	public function location_status1($id,$update)
	{
		$q=$this->db->query("update location_cat_tbl set status='$update' where id='$id'");
	}

	public function bhk_status1($id,$update)
	{
		$q=$this->db->query("update bhk_cat_tbl set status='$update' where id='$id'");
	}
	
		public function office_status1($id,$update)
	{
		$q=$this->db->query("update office_cat_tbl set status='$update' where id='$id'");
	}
	
	
	public function contact_service_status1($id,$update)
	{
		$q=$this->db->query("update contact_cat_tbl set status='$update' where id='$id'");
	}
	
	

	public function sq_status1($id,$update)
	{
		$q=$this->db->query("update sq_cat_tbl set status='$update' where ids='$id'");
	}

	public function pstatus_status1($id,$update)
	{
		$q=$this->db->query("update pstatus_cat_tbl set status='$update' where id='$id'");
	}

	public function ptype_status1($id,$update)
	{
		$q=$this->db->query("update ptype_cat_tbl set status='$update' where id='$id'");
	}

	public function pd_status1($id,$update)
	{
		$q=$this->db->query("update pd_cat_tbl set status='$update' where id='$id'");
	}

	public function po_status1($id,$update)
	{
		$q=$this->db->query("update po_cat_tbl set status='$update' where id='$id'");
	}

	public function ut_status1($id,$update)
	{
		$q=$this->db->query("update ut_cat_tbl set status='$update' where id='$id'");
	}

	public function pp_status1($id,$update)
	{
		$q=$this->db->query("update pp_cat_tbl set status='$update' where id='$id'");
	}

	public function cf_status1($id,$update)
	{
		$q=$this->db->query("update cf_cat_tbl set status='$update' where id='$id'");
	}
	public function pp2_status1($id,$update)
	{
		$q=$this->db->query("update pp2_cat_tbl set status='$update' where id='$id'");
	}

	public function br_status1($id,$update)
	{
		$q=$this->db->query("update br_cat_tbl set status='$update' where id='$id'");
	}

	public function la_status1($id,$update)
	{
		$q=$this->db->query("update la_cat_tbl set status='$update' where id='$id'");
	}


	public function service_upload_status3($id,$update)
	{
		$q=$this->db->query("update service_tbl set status='$update' where id='$id'");
	}






	




	public function service_upload_status($id,$update)
	{
		$q=$this->db->query("update service_tbl set status='$update' where id='$id'");
	}
	public function citypopular_status1($id,$update){
		$q=$this->db->query("update cityservice_tbl set popular_status='$update' where id='$id'");
	}
	public function sservice_upload_status($id,$update)
	{
		$q=$this->db->query("update sservice_tbl set status='$update' where id='$id'");
	}
	public function cityupload_status1($id,$update){
		$q=$this->db->query("update cityservice_tbl set status='$update' where id='$id'");
	}
	public function popular_status1($id,$update){
		$q=$this->db->query("update cast_tbl set popular_status='$update' where id='$id'");
	}

	public function popularp_status1($id,$update){
		$q=$this->db->query("update service_tbl set popular_status='$update' where id='$id'");
	}


		public function header_status1($id,$update){
		$q=$this->db->query("update cast_tbl set header_status='$update' where id='$id'");
	}
	
	public function d_tourpopular_status1($id,$update){
		$q=$this->db->query("update destination_tour_tbl set popular_status='$update' where id='$id'");
	}
	public function set_status11($id,$update){
		$q=$this->db->query("update setisfy_tbl set status='$update' where id='$id'");
	}
	public function review_status1($id,$update){
		$q=$this->db->query("update review_tbl set status='$update' where id='$id'");
	}
	public function image_activee1($id,$update){
		$q=$this->db->query("update group_tbl set active='$update' where id='$id'");
	}

	public function career_status2($id,$update){
		$q=$this->db->query("update career_tbl set status='$update' where id='$id'");
	}
	
		public function question_status2($id,$update){
		$q=$this->db->query("update career_tbl set status='$update' where id='$id'");
	}

	public function accom_active1($id,$update){
		$q=$this->db->query("update accom_tbl set active='$update' where id='$id'");
	}

	public function day_active1($id,$update){
		$q=$this->db->query("update day_wise set active='$update' where id='$id'");
	}
	


	public function tourimage_activee1($id,$update){
		$q=$this->db->query("update tourgroup_tbl set active='$update' where id='$id'");
	}

	public function cityimage_activee1($id,$update){
		$q=$this->db->query("update citygroup_tbl set active='$update' where id='$id'");
	}
	public function holiday_status1($id,$update){
		$q=$this->db->query("update holiday_type_tbl set status='$update' where id='$id'");
	}
	

	public function work_status($id,$update)
	{
		$q=$this->db->query("update work_process_tbl set status='$update' where id='$id'");
	}
	public function letest_newsstatus($id,$update){
		$q=$this->db->query("update letest_news_tbl set status='$update' where id='$id'");

	}
	public function logo_status1($id,$update){
		
		$q=$this->db->query("update conact_table set status='$update' where id='$id'");
	    
		
	}

	public function rel_status1($id,$update){
		$q=$this->db->query("update religion_tbl set status='$update' where id='$id'");
	}

	public function quicklink_status1($id,$update){
		$q=$this->db->query("update quicklink_tbl set status='$update' where id='$id'");
	}
	
	public function quickcor_statuse1($id,$update){
		$q=$this->db->query("update page_tbl set quickcor='$update' where id='$id'");
	}
		public function client_statuse1($id,$update){
		$q=$this->db->query("update page_tbl set clientquick='$update' where id='$id'");
	}
	
	public function headerquick_statuse1($id,$update){
		$q=$this->db->query("update page_tbl set headerquick='$update' where id='$id'");
	}

	public function star_status1($id,$update){
		$q=$this->db->query("update star_tbl set status='$update' where id='$id'");
	}
		public function productstatus1($id,$update){
		$q=$this->db->query("update product_tbl set status='$update' where id='$id'");
	}

	public function limited_statuse1($id,$update){
		$q=$this->db->query("update product_tbl set limitedstatus='$update' where id='$id'");
	}
	public function day_statuse1($id,$update){
		$q=$this->db->query("update product_tbl set daystatus='$update' where id='$id'");
	}

	public function add_statuse1($id,$update){
		$q=$this->db->query("update product_tbl set addstatus='$update' where id='$id'");
	}

	public function trendstatus1($id,$update){
		$q=$this->db->query("update product_tbl set trendstatus='$update' where id='$id'");
	}

	public function cashbackstore_statuse1($id,$update){
		$q=$this->db->query("update cashback_product_tbl set topstatus='$update' where id='$id'");
	}

	public function padam_status1($id,$update){
		$q=$this->db->query("update padam_tbl set status='$update' where id='$id'");
	}

	public function ccat_status1($id,$update){
		$q=$this->db->query("update business_category set status='$update' where id='$id'");
	}

	public function bcat_status1($id,$update){
		$q=$this->db->query("update blog_cat_tbl set status='$update' where id='$id'");
	}

	public function bcattag_status1($id,$update){
		$q=$this->db->query("update blog_cattag_tbl set status='$update' where id='$id'");
	}
	

	public function gallerycat_status($id,$update){
		$q=$this->db->query("update gallery_cat_tbl set status='$update' where id='$id'");
	}

	public function type_status1($id,$update){
		$q=$this->db->query("update tour_type_tbl set status='$update' where id='$id'");
	}

	public function ccoupan_status1($id,$update){
		$q=$this->db->query("update coupan_cat_tbl set status='$update' where id='$id'");
	}

	public function cast_statuse1($id,$update){
		$q=$this->db->query("update cast_tbl set status='$update' where id='$id'");
	}

	public function destination_tour_statuse1($id,$update){
		$q=$this->db->query("update destination_tour_tbl set status='$update' where id='$id'");
	}
	
	public function coupan_statuse1($id,$update){
		$q=$this->db->query("update coupan_tbl set status='$update' where id='$id'");
	}
	
		public function scast_statuse1($id,$update){
		$q=$this->db->query("update subcast set status='$update' where id='$id'");
	}

			public function scoupan_statuse1($id,$update){
		$q=$this->db->query("update subcoupan set status='$update' where id='$id'");
	}
	
			public function packagemember_statuse1($id,$update){
		$q=$this->db->query("update registration set status='$update' where id='$id'");
	}
	

	public function height_status1($id,$update){
		$q=$this->db->query("update height_tbl set status='$update' where id='$id'");
	}
	public function weight_status1($id,$update){
		$q=$this->db->query("update weight_tbl set status='$update' where id='$id'");
	}

public function hobby_status1($id,$update){
		$q=$this->db->query("update hobby_tbl set status='$update' where id='$id'");
	}

public function occuption_status1($id,$update){
		$q=$this->db->query("update occuption_tbl set status='$update' where id='$id'");
	}
	public function gotham_status1($id,$update){
		$q=$this->db->query("update gotham_tbl set status='$update' where id='$id'");
	}

	public function zodiac_status1($id,$update){
		$q=$this->db->query("update zodiac set status='$update' where id='$id'");
	}
	


public function lang_status1($id,$update){
		$q=$this->db->query("update lang_tbl set status='$update' where id='$id'");
	}
public function page_status1($id,$update){
		$q=$this->db->query("update page_tbl set status='$update' where id='$id'");
	}
	public function qua_status1($id,$update){
		$q=$this->db->query("update edu_tbl set status='$update' where id='$id'");
	}

	public function quick_status1($id,$update){
		$q=$this->db->query("update page_tbl set quick='$update' where id='$id'");
	}

	

	public function group_statuse1($id,$update){
		$q=$this->db->query("update edusub_tbl set status='$update' where id='$id'");
	}

		public function income_status1($id,$update){
		$q=$this->db->query("update income_tbl set status='$update' where id='$id'");
	}

			public function country_status1($id,$update){
		$q=$this->db->query("update countries set status='$update' where id='$id'");
	}
		public function pagead_statuse1($id,$update){
		$q=$this->db->query("update pagead_tbl set status='$update' where id='$id'");
	}

			public function ad_statuse1($id,$update){
		$q=$this->db->query("update advertisment set status='$update' where id='$id'");
	}

			public function package_status1($id,$update){
		$q=$this->db->query("update package_tbl set status='$update' where id='$id'");
	}

		public function benefit_statuse1($id,$update){
		$q=$this->db->query("update benefit_tbl set status='$update' where id='$id'");
	}


	



















	


	public function smenup_status11($id,$update){
		$q=$this->db->query("update smenup_tbl set status='$update' where s_id='$id'");
	}

		public function menup_status11($id,$update){
		$q=$this->db->query("update menusp set status='$update' where id='$id'");
	}

		public function coupan_status11($id,$update){
		$q=$this->db->query("update coupan_tbl set status='$update' where id='$id'");
	}

		public function risk_status11($id,$update){
		$q=$this->db->query("update risk_tbl set status='$update' where id='$id'");
	}
		public function habbit_status11($id,$update){
		$q=$this->db->query("update habit_tbl set status='$update' where id='$id'");
	}

	public function why_status11($id,$update){
		$q=$this->db->query("update why_tbl set status='$update' where id='$id'");
	}
	public function testi_status($id,$update){
		
		$q=$this->db->query("update testimonial set status='$update' where id='$id'");
	}
		public function slide_status($id,$update){
		$q=$this->db->query("update slide_tbl set status='$update' where id='$id'");
	}
		public function book_status11($id,$update){
		$q=$this->db->query("update bookc_tbl set status='$update' where id='$id'");
	}

public function home_status_home($id,$update){
		$q=$this->db->query("update home_table set status='$update' where id='$id'");
	}
		public function fslide_status($id,$update){
		$q=$this->db->query("update slide2_tbl set status='$update' where id='$id'");
	}
			public function regist_status11($id,$update){
		$q=$this->db->query("update registration set status='$update' where id='$id'");
	}
public function banner_status1($id,$update){
		
		$q=$this->db->query("update banner_tbl set status='$update' where id='$id'");
	}
	public function blog_status1($id,$update){
		
		$q=$this->db->query("update blog_tbl set status='$update' where id='$id'");
	}

	public function gallery_status2($id,$update){
		
		$q=$this->db->query("update gallery_tbl set status='$update' where id='$id'");
	}


public function newsa_status1($id,$update){
		
		$q=$this->db->query("update news_tbl set status='$update' where id='$id'");
	}


	public function pay_status12($id,$update){
		$q=$this->db->query("update checkouts set pay='$update' where u_id='$id'");
	}
	public function pre_status1($id,$update){
		$q=$this->db->query("update doc_pre set status='$update' where id='$id'");
	}




	
	public function welcome_status($id,$update){
		$q=$this->db->query("update welcome_tbl set status='$update' where id='$id'");
	}

	public function eduget_status($id,$update){
		$q=$this->db->query("update edugate_tbl set status='$update' where id='$id'");
	}
	public function feature_statuss($id,$update){
		$q=$this->db->query("update feature_tbl set status='$update' where id='$id'");
	}
	public function top_statuss($id,$update){
		$q=$this->db->query("update toper_tbl set status='$update' where id='$id'");
	}
	
		public function banner_status($id,$update){
		
		$q=$this->db->query("update banner_table set status='$update' where id='$id'");
	}
	public function slidebanner_status($id,$update){
		$q=$this->db->query("update slidebanner_tbl set status='$update' where id='$id'");
	}
		public function coursed_status11($id,$update){
		
		$q=$this->db->query("update coursed_tbl set status='$update' where id='$id'");
	}
			public function resultd_status11($id,$update){
		
		$q=$this->db->query("update resultd_tbl set status='$update' where id='$id'");
	}
		public function menu_status11($id,$update){
		
		$q=$this->db->query("update menus set status='$update' where id='$id'");
	}
	public function smenu_status11($id,$update){
		
		$q=$this->db->query("update smenu_tbl set status='$update' where s_id='$id'");
	}
	public function about1_status($id,$update){
		
		$q=$this->db->query("update aboutc_tbl set status='$update' where id='$id'");
	}
	public function cmenu_status11($id,$update){
		
		$q=$this->db->query("update cmenu_tbl set status='$update' where s_id='$id'");
	}
	public function course1_status($id,$update){
		
		$q=$this->db->query("update coursec_tbl set status='$update' where id='$id'");
	}
		public function crsmenu_status11($id,$update){
		
		$q=$this->db->query("update cmenus set status='$update' where id='$id'");
	}
	public function resultmenu_status11($id,$update){
		
		$q=$this->db->query("update rmenus set status='$update' where id='$id'");
	}
	public function rmenu_status1($id,$update){
		
		$q=$this->db->query("update rmenusub_tbl set status='$update' where s_id='$id'");
	}
	public function resultc_status($id,$update){
		$q=$this->db->query("update resultcontent_tbl set status='$update' where id='$id'");
	}
	public function admissionmenu_status11($id,$update){
		
		$q=$this->db->query("update admissionmenus set status='$update' where id='$id'");
	}
	public function admissionmenu_status1($id,$update){
		
		$q=$this->db->query("update admissionmenusub_tbl set status='$update' where s_id='$id'");
	}
		public function admissionc1_status($id,$update){
		
		$q=$this->db->query("update admissionc_tbl set status='$update' where id='$id'");
	}
	public function jobimage_status1($id,$update){
		
		$q=$this->db->query("update jobimage_table set status='$update' where id='$id'");
	}
	public function jobpost_status_logo($id,$update){
		
		$q=$this->db->query("update jobpost_tbl set status='$update' where jobpost_id='$id'");
	}
	public function jobatmenu_status11($id,$update){
		
		$q=$this->db->query("update jobatmenus set status='$update' where id='$id'");
	}
	public function joibatsubmenu_status1($id,$update){
		
		$q=$this->db->query("update jobatmenusub_tbl set status='$update' where s_id='$id'");
	}
	public function faculty_status($id,$update){
		$q=$this->db->query("update faculty_tbl set status='$update' where id='$id'");
	}
	public function contactinfo_status($id,$update){
		$q=$this->db->query("update contact_details set status='$update' where id='$id'");
	}
	public function frans_status($id,$update){
		$q=$this->db->query("update fran_tbl set status='$update' where id='$id'");
	}
	public function why_status($id,$update){
		$q=$this->db->query("update why_tbl set status='$update' where id='$id'");
	}
	public function need_status($id,$update){
		$q=$this->db->query("update need_tbl set status='$update' where id='$id'");
	}
	public function offer1_status($id,$update){
		$q=$this->db->query("update offer_tbl set status='$update' where id='$id'");
	}
	public function compe1_status($id,$update){
		$q=$this->db->query("update comp_tbl set status='$update' where id='$id'");
	}
	public function answer1_status($id,$update){
		$q=$this->db->query("update answer_tbl set status='$update' where id='$id'");
	}
	public function menumore_status11($id,$update){
		$q=$this->db->query("update menusmore_tbl set status='$update' where id='$id'");
	}
	public function smenumore_status11($id,$update){
		$q=$this->db->query("update smenumore_tbl set status='$update' where s_id='$id'");
	}
	public function more1_status($id,$update){
		$q=$this->db->query("update morecontent_tbl set status='$update' where id='$id'");
	}
	public function homeabout1_status($id,$update){
		
		$q=$this->db->query("update homeabout_table set status='$update' where id='$id'");
	}
	public function mission1_status($id,$update){
		$q=$this->db->query("update mission_tbl set status='$update' where id='$id'");
	}













		public function staff_category_status($id,$update){
		
		$q=$this->db->query("update staff set status='$update' where id='$id'");
	    
		
	}

	public function staff_manage_status($id,$update){

		$q=$this->db->query("update staff_managment set sstatus='$update' where sid='$id'");
	}

	public function room_status_model($id,$update){
		$q=$this->db->query("update tbl_hotelroom set room_status='$update' where room_id='$id'");
	}
		public function room_hotdeal($id,$update){
		$q=$this->db->query("update tbl_hotelroom set hot_deal='$update' where room_id='$id'");
	}
	public function enquirym_status($id,$update){
			$q=$this->db->query("update enquiry set status='$update' where id='$id'");
	}
	public function book_statusm($id,$update){
		$q=$this->db->query("update checkavail set status='$update' where id='$id'");
	}
	public function gallery_statusb_status($id,$update){
		
		$q=$this->db->query("update gallery set gstatus='$update' where gid='$id'");
	    
		
	}


	/*--------------------------------------------------*/
	public function text_news_status($id,$update){
		
		$q=$this->db->query("update all_news set status='$update' where id='$id'");
	    
		
	}
	public function video_news_status($id,$update){
		
		$q=$this->db->query("update all_news set status='$update' where id='$id'");
	    
		
	}
	public function you_news_status($id,$update){
		
		$q=$this->db->query("update all_news set status='$update' where id='$id'");
	    
		
	}

	public function product_status($id,$update){
		
		$q=$this->db->query("update product set pro_status='$update' where pro_id='$id'");
	    
		
	}
	public function offer_status($id,$update){
		
		$q=$this->db->query("update product set offer_status='$update' where pro_id='$id'");
	    
		
	}
	public function featured_status($id,$update){
		
		$q=$this->db->query("update product set f_status='$update' where pro_id='$id'");
	    
		
	}
	
	public function pemp_status($id,$update){
		
		$q=$this->db->query("update pemp set status='$update' where id='$id'");
	    
		
	}
	public function video_status($id,$update){
		
		$q=$this->db->query("update video set status='$update' where id='$id'");
	    
		
	}
	public function about_status($id,$update){
		
		$q=$this->db->query("update aboutus_content set status='$update' where id='$id'");
	    
		
	}
	public function category_status($id,$update){
		
		$q=$this->db->query("update category set cstatus='$update' where cid='$id'");
	    
		
	}
	public function menu_category_status($id,$update){
		
		$q=$this->db->query("update cat set status='$update' where id='$id'");
	    
		
	}
	
	public function gallery_status($id,$update){
		
		$q=$this->db->query("update gallery set gstatus='$update' where gid='$id'");
	    
		
	}
	public function donation_status($id,$update){
		
		$q=$this->db->query("update donation_rate set rstatus='$update' where rid='$id'");
	    
		
	}
	public function page_status($id,$update){
		
		$q=$this->db->query("update page_title set pstatus='$update' where pid='$id'");
	    
		
	}
	public function subcategory_status($id,$update){
		
		$q=$this->db->query("update subcategory set sub_status='$update' where sub_id='$id'");
	    
		
	}
	public function other_image_status($id,$update){
		
		$q=$this->db->query("update product_image set status='$update' where id='$id'");
	    
		
	}
}
?>
