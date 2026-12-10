<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Web_admin extends CI_Controller {

	 function __construct() {
     parent::__construct();
         error_reporting(0);
     $this->load->helper('form');
	 $this->load->helper('html');
	require_once(APPPATH . "/third_party/PHPMailer/class.phpmailer.php");
	 $this->load->helper('url');
	 $this->load->library('session');
	 $this->load->model('admin/Admin_show');
	 $this->load->model('admin/Admin_delete');
	 $this->load->model('admin/Admin_edit');
	 $this->load->model('admin/Admin_add');
	 $this->load->model('admin/Admin_status');
	  $this->load->model('admin/Admin_count');
	  $this->load->model('admin/Update_model');
	 //$this->load->model('admin/admin_publish');
	 
	 $this->load->library('form_validation');
	 if(!$this->session->userdata('username'))
		 return redirect (base_url('home/web_login'));
    }

	public function index()
	{   
	   
	
		$data['view']='admin/main';
		$this->load->view('admin/index',$data);
	}

    public function viewcast_category(){

		$data['user']=$this->Admin_show->slide_show('business_category');	

			$data['view']='admin/viewcast_category';
			$this->load->view('admin/index',$data);
		}

		public function add_castcategory(){

			$this->form_validation->set_rules('cast_cat_name','Category Name','required');
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
						$detail = array
					(
						
						'name'=>$this->input->post('cast_cat_name')
				);

              
              $msg=$this->Admin_add->logo_details('business_category',$detail);       
           
				if($msg==0) {
					$data['success']= 'Category  inserted successfully.';
					} else {
					$data['error']= 'Category inserted unsuccessfully.';
				}
			}

			$data['view']='admin/add_castcategory';
			$this->load->view('admin/index',$data);
		}
		public function cast_cat_statuse($id,$update){
			$msg=$this->Admin_status->ccat_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewcast_category'));
		}

		}
		public function delete_ccat($id){

			 $this->db->where('id',$id);
    $this->db->delete('business_category');
    redirect(base_url() .'web_admin/viewcast_category/'.$id);


		}
		public function edit_ccast($id){

		$this->form_validation->set_rules('cast_cat_name','Category Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

					$detail = array
					(
						
					'name'=>$this->input->post('cast_cat_name'),

					);
					if($msg=$this->Admin_edit->slide_edetails('business_category','id',$detail,$id)==false)
				
					{
						$data['success'] = ' Category Updated Successfully !';
					}
					else
					{
						$data['error']   = ' Category Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('business_category','id',$id);



		$data['view']='admin/edit_ccast';
		$this->load->view('admin/index',$data);

		}

      	public function view_promotion_plan(){
		$data['service']=$this->Admin_show->slide_show('promotion_plans');	
    	$data['view']='admin/view_promotion_plan';
	    $this->load->view('admin/index',$data);		
		}


        		public function add_promotion_plan(){

			$this->form_validation->set_rules('name','Name','required');
			$this->form_validation->set_rules('price','Price','required');
			$this->form_validation->set_rules('no_of_days','No Of Days','required');
			
			
			$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

						$detail = array
					(
						'name'=>$this->input->post('name'),
						'price'=>$this->input->post('price'),
						'no_of_days'=>$this->input->post('no_of_days'),
						'description'=>$this->input->post('description'),
				);
                $msg=$this->Admin_add->logo_details('promotion_plans',$detail);       
			  
				if($msg==0) {
					$data['success']= 'Promotion Plan inserted successfully.';
					} else {
					$data['error']= 'Promotion Plan inserted unsuccessfully.';
				}
							}

			$data['view']='admin/add_promotion_plan';
			$this->load->view('admin/index',$data);
		}



        	public function edit_promotion_plan($id){

		
				$this->form_validation->set_rules('name','Name','required');
				$this->form_validation->set_rules('price','Price','required');
				$this->form_validation->set_rules('no_of_days','No Of Days','required');
			//		$this->form_validation->set_rules('content','Content','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

		
					$detail = array
					(
						
					'name'=>$this->input->post('name'),
					'price'=>$this->input->post('price'),
					'no_of_days'=>$this->input->post('no_of_days'),
					'description'=>$this->input->post('content')
						
				
				);
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('promotion_plans','id',$detail,$id)==false)
					
					{
						$data['success'] = 'Promotion Plan Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Promotion Plan Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('promotion_plans','id',$id);



		$data['view']='admin/edit_promotion_plan';
		$this->load->view('admin/index',$data);

		}


       /* public function delete_promotion_plan($id){

		$this->db->where('id',$id);
    $this->db->delete('contact_enquiry_question');
    redirect(base_url() .'web_admin/view_promotion_plan/'.$id);

		}*/


    
    
    
    	public function view_pack_enquiry(){


		$data['service']=$this->Admin_show->slide_show('campaign');	




	$data['view']='admin/view_pack_enquiry';
	$this->load->view('admin/index',$data);		
		}



		public function delete_packenquiry($id){

				$this->db->where('id',$id);
    $this->db->delete('campaign');
    redirect(base_url() .'web_admin/view_pack_enquiry/'.$id);

		}





			public function excl2(){
			    
			     if(isset($_GET['submit'])  == 'Download'){
			         
			  //  print_r($_GET);die;
			         
			    //echo $_GET['todate'];
		        
		        $todate=date_create($_GET['end_date']);
		        
		       // echo $todate;
        	        
		        $fromdate=date_create($_GET['start_date']);
             
               // echo $fromdate;
                $rec=getdatabydateslugfproperty_enquiry('campaign',$_GET['start_date'],$_GET['end_date']);
             
              //  echo '<pre>';
             //   print_r($rec);die();    
        
        
                if($rec){
                    //if ($user) {
                    
                $columnHeader = '';  
                $columnHeader = "SN" . "\t" . "Campagin Title" . "\t" . "Description" . "\t". "Start date" . "\t". "End_Date" . "\t". "Status" . "\t";  
  
                //$setData = ''; 
                $rowData = '';
                $i=1;
                 foreach ($rec as $values) {
                //$packname=getdatasingle('service_tbl',array('id'=>$values->id));

                   // $status = ($values->status ==1) ? 'Active' : 'Deactive';
                     
                $value = '"' . $i . '"' . "\t" .'"' . $values->title . '"' . "\t" .'"' . $values->description . '"'  . "\t" .'"' . $values->start_date . '"'  . "\t" . '"' . $values->end_date . '"' . "\t". '"' . $values->approved_status . '"'  . "\n";
                    
                $rowData .= $value; 
                //$setData .= trim($rowData) . "\n";  
               // echo $rec->name;
               $i++;
                } 
                
                 $setData .= trim($rowData) . "\n";   
                }
        	     //}
			    //header("Content-type: application/octet-stream");  
            header("Content-type: application/x-excel");
            header("Content-Disposition: attachment; filename=User_Detail_Reoprt.xls");  
            header("Pragma: no-cache");  
            header("Expires: 0");  
  
            echo ucwords($columnHeader) . "\n" . $setData . "\n";  

        	}
			}


        	public function viewregister(){
			$data['user']=$this->Admin_show->slide_show('tbl_user');	
			$data['view']='admin/viewregister';
		    $this->load->view('admin/index',$data);
		}
		
		public function viewregister2(){
			$data['user']=$this->Admin_show->slide_show('tbl_user');	
			$data['view']='admin/viewregister2';
		    $this->load->view('admin/index',$data);
		}


            public function view_serviceupload2(){

		$data['item']=$this->Admin_show->testimonial_show('items');
		$data['user']=$this->Admin_show->testimonial_show('tbl_user');
		$data['category']=$this->Admin_show->testimonial_show('business_category');

		$data['view']='admin/view_serviceupload2';
		$this->load->view('admin/index',$data);
	}


    public function add_group($id){

	
	
$data['group']=$this->Admin_show->show_parame('items_image','items_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('items','id',$id);
	

		$data['view']='admin/add_group';
		$this->load->view('admin/index',$data);

	}


	public function image_active($id,$update,$package){
			$msg=$this->Admin_status->image_activee1($id,$update);
			if($msg==0){
				redirect (base_url('web_admin/add_group/').$package);
			}
		}


	public function group_delete($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('group_tbl');
    redirect(base_url() .'web_admin/add_group/'.$package_id);
	}


	public function edit_group($package_id,$id){



			$this->form_validation->set_rules('package_id');
		$this->form_validation->set_rules('title','Title','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

					//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array(
				'package_id' =>$this->input->post('package_id'),
				'agroup' =>$this->input->post('title')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);

			}else {


				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();

				   	$array = array(
				'package_id' =>$this->input->post('package_id'),
				'agroup' =>$this->input->post('title'),
				'image'=>$gallery['file_name'] 
			);


				   }
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('group_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['group_show']=$this->Admin_show->edit_show_para('group_tbl','id',$id);

		$data['view']='admin/edit_group';
		$this->load->view('admin/index',$data);





	}


	public function viewcontactenquiry(){


	$data['contact']=$this->Admin_show->slide_show('contact_enquiry');	


	$data['view']='admin/viewcontactenquiry';
	$this->load->view('admin/index',$data);		
		}
		
public function delete_enquiry($id){

				$this->db->where('id',$id);
    $this->db->delete('contact_enquiry');
    redirect(base_url() .'web_admin/viewcontactenquiry/'.$id);

		}		
		
public function viewquestion(){

		$data['user']=$this->Admin_show->slide_show('contact_enquiry_question');	

			$data['view']='admin/viewquestion';
			$this->load->view('admin/index',$data);
		}		
		
		
public function delete_question($id){

			 $this->db->where('id',$id);
    $this->db->delete('contact_enquiry_question');
    redirect(base_url() .'web_admin/viewquestion/'.$id);


		}


public function question_status1($id,$update){
			$msg=$this->Admin_status->question_status2($id,$update);
		if($msg==0){
		
		redirect (base_url('web_admin/viewquestion'));
		}

		}

		public function edit_question($id){
	    $this->form_validation->set_rules('title', 'Title', 'required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


				$title=$this->input->post('title');
					$detail = array
					(
				
						'title'=>$this->input->post('title'),

					);
			
					if($msg=$this->Admin_edit->slide_edetails('contact_enquiry_question','id',$detail,$id)==false)
					
					{
						$data['success'] = 'Question Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Question Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('contact_enquiry_question','id',$id);



		$data['view']='admin/edit_question';
		$this->load->view('admin/index',$data);

		}
		
		
		
		public function view_detail($id){
		$data['user']=$this->Admin_show->student_per_show('tbl_user','id',$id);
	
		$data['view']='admin/view_detail';
		$this->load->view('admin/index',$data);
	}	
		
		
		public function view_order_enquiry(){
	    $data['orders'] = $this->Admin_show->get_orders();
	//	$data['service']=$this->Admin_show->slide_show('order_items_details');	
	    $data['view']='admin/view_order_enquiry';
    	$this->load->view('admin/index',$data);		
		}
		
		
	public function delete_order($id)
{

    // pehle order ke items delete honge
    $this->db->where('user_order_details_id',$id);
    $this->db->delete('order_items_details');


    // fir order delete hoga
    $this->db->where('id',$id);
    $this->db->delete('user_order_details');


    $this->session->set_flashdata(
        'success',
        'Order Deleted Successfully'
    );

    redirect('web_admin/view_order_enquiry');

}
		
	public function delete_orderenquiry($id){

	$this->db->where('id',$id);
    $this->db->delete('order_items_details');
    redirect(base_url() .'web_admin/view_order_enquiry/'.$id);

	}
		
		
		





























	
		
	public function viewcontactenquiryp(){


	$data['contactpopup']=$this->Admin_show->slide_show('enquiry2_tbl');	


	$data['view']='admin/viewcontactenquiryp';
	$this->load->view('admin/index',$data);		
		}
		
	public function delete_enquiryp($id){

	$this->db->where('id',$id);
    $this->db->delete('enquiry2_tbl');
    redirect(base_url() .'web_admin/viewcontactenquiryp/'.$id);

		}

		
		

		






	

		public function view_city_enquiry(){


	$data['contact']=$this->Admin_show->slide_show('enquiry_tbl');	


	$data['view']='admin/view_city_enquiry';
	$this->load->view('admin/index',$data);		
		}
		
		public function delete_cityenquiry($id){

				$this->db->where('id',$id);
    $this->db->delete('enquiry_tbl');
    redirect(base_url() .'web_admin/view_city_enquiry/'.$id);

		}

		public function viewc_detail($id){
		$data['user']=$this->Admin_show->student_per_show('enquiry_tbl','id',$id);
		/*$data['user2']=$this->Admin_show->slide_show('cast_tbl');	
		$data['user3']=$this->Admin_show->slide_show('cast_cat_tbl');*/
		$data['user4']=$this->Admin_show->slide_show('cityservice_tbl');


		$data['view']='admin/viewc_detail';
		$this->load->view('admin/index',$data);
	}



	public function view_seight_enquiry(){


	$data['contact']=$this->Admin_show->slide_show('enquiry_tbl');	


	$data['view']='admin/view_seight_enquiry';
	$this->load->view('admin/index',$data);		
		}
		
		public function delete_seightenquiry($id){

				$this->db->where('id',$id);
    $this->db->delete('enquiry_tbl');
    redirect(base_url() .'web_admin/view_seight_enquiry/'.$id);

		}

		public function views_detail($id){
		$data['user']=$this->Admin_show->student_per_show('enquiry_tbl','id',$id);
		$data['user2']=$this->Admin_show->slide_show('cast_cat_tbl');	
		$data['user3']=$this->Admin_show->slide_show('sservice_tbl');
		$data['user4']=$this->Admin_show->slide_show('destination_tour_tbl');


		$data['view']='admin/views_detail';
		$this->load->view('admin/index',$data);
	}







	public function viewpackreview(){


	$data['reviewpack']=$this->Admin_show->slide_show('review_tbl');
		$data['servicetbl']=$this->Admin_show->slide_show('service_tbl');	


	$data['view']='admin/viewpackreview';
	$this->load->view('admin/index',$data);		
		}

		public function delete_review($id){

				$this->db->where('id',$id);
    $this->db->delete('review_tbl');
    redirect(base_url() .'web_admin/viewpackreview/'.$id);

		}

		public function review_status1($id,$update){
			$msg=$this->Admin_status->review_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewpackreview'));
		}
		}



public function viewrel(){

		$data['user']=$this->Admin_show->slide_show('religion_tbl');	

			$data['view']='admin/viewrel';
			$this->load->view('admin/index',$data);
		}

		public function add_rel(){

			$this->form_validation->set_rules('rel_name','Test Name','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('rel_name');
						$detail = array
					(
						
						'religion_name'=>$this->input->post('rel_name'),
					

					'rel_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('religion_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Religion Added Successfully !';
					}
					else
					{
						$data['error']   = 'Religion Added Faild !';
					}
			
			}

			$data['view']='admin/add_rel';
			$this->load->view('admin/index',$data);
		}
		public function rel_statuse($id,$update){
			$msg=$this->Admin_status->rel_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewrel'));
		}

		}
		
			public function productstatus($id,$update){
			$msg=$this->Admin_status->productstatus1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewproduct'));
		}

		}
		public function delete_rel($id){

			 $this->db->where('id',$id);
    $this->db->delete('religion_tbl');
    redirect(base_url() .'web_admin/viewrel/'.$id);


		}
		public function edit_rel($id){

				$this->form_validation->set_rules('rel_name','Religion Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('rel_name');
					$detail = array
					(
						
					'religion_name'=>$this->input->post('rel_name'),
						
					'rel_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('religion_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Religion Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Religion Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('religion_tbl','id',$id);



		$data['view']='admin/edit_rel';
		$this->load->view('admin/index',$data);

		}


/*-------------------------------------------------- view destination tour ------------------------ */

	public function viewdestinationtour(){

		$data['user']=$this->Admin_show->slide_show('destination_tour_tbl');	
		$data['cat_show']=$this->Admin_show->slide_show('cast_cat_tbl');	

			$data['view']='admin/viewdestinationtour';
			$this->load->view('admin/index',$data);
		}

		public function add_destination_tour(){

			$data['cat_show']=$this->Admin_show->slide_show('cast_cat_tbl');
			$this->form_validation->set_rules('title','Title','required');
			$this->form_validation->set_rules('duration','Duration','required');
			$this->form_validation->set_rules('cast_cat','Sub Category Name','required');
			$this->form_validation->set_rules('content','Content','required');
			
			
			$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 



							$title=$this->input->post('cast_name');
						$detail = array
					(
						'title'=>$this->input->post('title'),
						'duration'=>$this->input->post('duration'),
						'cast_cat'=>$this->input->post('cast_cat'),
						'cast_name'=>$this->input->post('cast_name'),
						'content'=>$this->input->post('content'),
						'image'=>$gallery['file_name'],
						
					

					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);


						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('destination_tour_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Destination Tour Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Destination Tour Updated Faild !';
					}
			}
			}

			$data['view']='admin/add_destination_tour';
			$this->load->view('admin/index',$data);
		}

public function edit_destination_tour($id){

			$data['cat_show']=$this->Admin_show->slide_show('cast_cat_tbl');	
				$this->form_validation->set_rules('title','Title','required');
				$this->form_validation->set_rules('cast_name','Sub Category','required');
					$this->form_validation->set_rules('content','Content','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				  $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
				$title=$this->input->post('cast_name');
					$detail = array
					(
						
					'cast_cat'=>$this->input->post('cast_cat'),
					'cast_name'=>$this->input->post('cast_name'),
					'title'=>$this->input->post('title'),
					'duration'=>$this->input->post('duration'),
					'content'=>$this->input->post('content'),
						
					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				} else {


					  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
				$title=$this->input->post('cast_name');
					$detail = array
					(
					'title'=>$this->input->post('title'),	
					'duration'=>$this->input->post('duration'),
					'cast_cat'=>$this->input->post('cast_cat'),
					'cast_name'=>$this->input->post('cast_name'),
					'content'=>$this->input->post('content'),
					'image'=>$gallery['file_name'],	
					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);





				}
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('destination_tour_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Destination Tour Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Destination Tour Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('destination_tour_tbl','id',$id);



		$data['view']='admin/edit_destination_tour';
		$this->load->view('admin/index',$data);

		}

			public function destination_tour_statuse($id,$update){
			$msg=$this->Admin_status->destination_tour_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewdestinationtour'));
		}

		}

		public function d_tourpopular_status($id,$update){
		$msg=$this->Admin_status->d_tourpopular_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewdestinationtour'));
		}
	}
	
		public function delete_destination_tour($id){

			 $this->db->where('id',$id);
    $this->db->delete('destination_tour_tbl');
    redirect(base_url() .'web_admin/viewdestinationtour/'.$id);


		}


/*-------------------------------------------------- view destination tour -------------------------*
/*-------------------------------------------------- view subcategory --------------------------- */



	public function viewcast(){

		$data['user']=$this->Admin_show->slide_show('cast_tbl');	
		$data['cat_show']=$this->Admin_show->slide_show('cast_cat_tbl');	

			$data['view']='admin/viewcast';
			$this->load->view('admin/index',$data);
		}

		public function add_cast(){

			$data['cat_show']=$this->Admin_show->slide1_show('cast_cat_tbl');
			$this->form_validation->set_rules('title','Title','required');
		//	$this->form_validation->set_rules('cast_cat','Sub Category Name','required');
		//	$this->form_validation->set_rules('content','Content','required');
			
			
			$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				/*$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else {*/ 
		//			$gallery = $this->upload->data(); 



							$title=$this->input->post('cast_name');
						$detail = array
					(
						'title'=>$this->input->post('title'),
						'cast_cat'=>$this->input->post('cast_cat'),
						'cast_name'=>$this->input->post('cast_name'),
		//				'content'=>$this->input->post('content'),
		//				'image'=>$gallery['file_name'],
						
					

					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);


						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
			
			 $msg=$this->Admin_add->alearady_exitquery_insert('cast_tbl',['cast_name'=>$title],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Sub Category  inserted successfully.';
					} else {
					$data['error']= 'Sub Category inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Sub Category already exist.';
				}
			
			
			
			/*		$msg=$this->Admin_add->logo_details('cast_tbl',$detail);
					if($msg==0)
					{
						$data['success'] = 'Sub Category Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Sub Category Updated Faild !';
					}*/
		//	}
			}

			$data['view']='admin/add_cast';
			$this->load->view('admin/index',$data);
		}
		public function cast_statuse($id,$update){
			$msg=$this->Admin_status->cast_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewcast'));
		}

		}
		public function delete_cast($id){

			 $this->db->where('id',$id);
    $this->db->delete('cast_tbl');
    redirect(base_url() .'web_admin/viewcast/'.$id);


		}
		public function edit_cast($id){

			$data['cat_show']=$this->Admin_show->slide_show('cast_cat_tbl');	
			//	$this->form_validation->set_rules('title','Title','required');
				$this->form_validation->set_rules('cast_name','Sub Category','required');
			//		$this->form_validation->set_rules('content','Content','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

		/*		  $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); */
				
				$title=$this->input->post('cast_name');
					$detail = array
					(
						
					'cast_cat'=>$this->input->post('cast_cat'),
					'cast_name'=>$this->input->post('cast_name'),
					'title'=>$this->input->post('title'),
				//	'content'=>$this->input->post('content'),
						
					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
		/*		} else {


					  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
				$title=$this->input->post('cast_name');
					$detail = array
					(
					'title'=>$this->input->post('title'),	
					'cast_cat'=>$this->input->post('cast_cat'),
					'cast_name'=>$this->input->post('cast_name'),
					'content'=>$this->input->post('content'),
					'image'=>$gallery['file_name'],	
					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);





				}
		*/	
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('cast_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Sub Category Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Sub Category Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('cast_tbl','id',$id);



		$data['view']='admin/edit_cast';
		$this->load->view('admin/index',$data);

		}



/*-------------------------------------------------- view subcategory -------------------------- */		

/*-------------------------------------------------- view home ---------------------------------- */ 

public function add_home(){

		$this->form_validation->set_rules('webname', 'Short Content', 'required');
	
		$this->form_validation->set_rules('content','Address','required');
		$this->form_validation->set_rules('open','Title','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					('webname'=>$this->input->post('webname'),
						
						'opening'=>$this->input->post('open'),
						'address'=>$this->input->post('content'),
						

						'logo'=>$gallery['file_name']
					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('home_table',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			}




		$data['view']='admin/add_home';
		$this->load->view('admin/index',$data);
	}

/*------------------------------------------ client setisfy ---------------------------- */

	public function viewsetisfy(){

		$data['user']=$this->Admin_show->show_logo('setisfy_tbl');

		$data['view']='admin/viewsetisfy';
		$this->load->view('admin/index',$data);
	}

	public function setisfy_show($package_id,$id){

			$this->form_validation->set_rules('title','Title','required');
			
			$this->form_validation->set_rules('point','Point','required');
		
			$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
      	    if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$array = array(
				'setisfy_id' =>$this->input->post('setisfy_id'),
				'title' =>$this->input->post('title'),
				'point' =>$this->input->post('point')
			   

			
				);


	
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('setisfy_client_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Failed';
				}
			}


$data['setisfy1_show']=$this->Admin_show->edit_show_para('setisfy_client_tbl','id',$id);

		$data['view']='admin/setisfy_show';
		$this->load->view('admin/index',$data);






	}
			public function set_status1($id,$update){
			$msg=$this->Admin_status->set_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewsetisfy'));
		}

		}
	

	   public function edit_set($id){

	
	$this->form_validation->set_rules('content', 'Content', 'required');
	
		//$this->form_validation->set_rules('content','Address','required');
		//$this->form_validation->set_rules('open','Title','required');
	
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			   
					$detail = array
					(
						'content'=>$this->input->post('content')
						

						
					);
			

						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->logo_edetails('setisfy_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	
			$data['user']=$this->Admin_edit->logo_e_show('setisfy_tbl','id',$id);
			$data['view']='admin/edit_set';
			$this->load->view('admin/index',$data);


	}




			public function excl(){
			    
			     if(isset($_GET['submit'])  == 'Download'){
			         
			         //print_r($_GET);die;
			         
			    //     echo $_GET['todate'];
		        
		        $todate=date_create($_GET['todate']);
		        
		       // echo $todate;
        	        
		        $fromdate=date_create($_GET['fromdate']);
             
               // echo $fromdate;
                $rec=getdatabydateslugf('contact_enquiry',$_GET['fromdate'],$_GET['todate']);
             
              //  echo '<pre>';
             //   print_r($rec);die();    
        
        
                if($rec){
                    //if ($user) {
                    
                $columnHeader = '';  
                $columnHeader = "SN" . "\t" . "Name" . "\t". "Email" . "\t". "Mobile" . "\t". "Message" . "\t";  
  
                //$setData = ''; 
                $rowData = '';
                $i=1;
                 foreach ($rec as $values) {


                   // $status = ($values->status ==1) ? 'Active' : 'Deactive';
                     
                $value = '"' . $i . '"' . "\t" .'"' . $values->name . '"'  . "\t" . '"' . $values->email . '"' . "\t". '"' . $values->mobile . '"' . "\t". '"' . $values->message . '"'  . "\n";
                    
                $rowData .= $value; 
                //$setData .= trim($rowData) . "\n";  
               // echo $rec->name;
               $i++;
                } 
                
                 $setData .= trim($rowData) . "\n";   
                }
        	     //}
			    //header("Content-type: application/octet-stream");  
            header("Content-type: application/x-excel");
            header("Content-Disposition: attachment; filename=User_Detail_Reoprt.xls");  
            header("Pragma: no-cache");  
            header("Expires: 0");  
  
            echo ucwords($columnHeader) . "\n" . $setData . "\n";  

        	}
			}







			public function excl22(){
			    
			     if(isset($_GET['submit'])  == 'Download'){
			         
			         //print_r($_GET);die;
			         
			    //     echo $_GET['todate'];
		        
		        $todate=date_create($_GET['todate']);
		        
		       // echo $todate;
        	        
		        $fromdate=date_create($_GET['fromdate']);
             
               // echo $fromdate;
                $rec=getdatabydateslugfproperty_enquirycarrer('career_enquiry',$_GET['fromdate'],$_GET['todate']);
             
              //  echo '<pre>';
             //   print_r($rec);die();    
        
        
                if($rec){
                    //if ($user) {
                    
                $columnHeader = '';  
                $columnHeader = "SN" . "\t" . "Career Name" . "\t" . "Experience"  ."\t" . "Name" . "\t". "Email" . "\t". "Mobile" . "\t". "Location" . "\t". "Resume" . "\t";  
  
                //$setData = ''; 
                $rowData = '';
                $i=1;
                 foreach ($rec as $values) {
                $packname=getdatasingle('career_tbl',array('id'=>$values->carrer_id));
                
                $doc=base_url('assets/upload/'.$values->resume);

                   // $status = ($values->status ==1) ? 'Active' : 'Deactive';
                     
                $value = '"' . $i . '"' . "\t" .'"' . $packname->title . '"'  . "\t" .'"' . $values->message . '"'  . "\t" .'"' . $values->name . '"'  . "\t" . '"' . $values->email . '"' . "\t". '"' . $values->mobile . '"'  . "\t". '"' . $values->subject . '"'  . "\t". '"' . $doc . '"'  . "\n";
                    
                $rowData .= $value; 
                //$setData .= trim($rowData) . "\n";  
               // echo $rec->name;
               $i++;
                } 
                
                 $setData .= trim($rowData) . "\n";   
                }
        	     //}
			    //header("Content-type: application/octet-stream");  
            header("Content-type: application/x-excel");
            header("Content-Disposition: attachment; filename=User_Detail_Reoprt.xls");  
            header("Pragma: no-cache");  
            header("Expires: 0");  
  
            echo ucwords($columnHeader) . "\n" . $setData . "\n";  

        	}
			}




























	/*----------------------------------------- end add Facility ---------------------------------- */

/*----------------------------------------- Footer Slide ---------------------------------------- */

	/*----------------------------------------------------- add parameter ------------------------------------------------*/

public function viewslide_banner(){

		$data['user']=$this->Admin_show->slide_show('slidebanner_tbl');	

			$data['view']='admin/viewslide_banner';
			$this->load->view('admin/index',$data);
		}

public function add_slidebanner(){

			$this->form_validation->set_rules('title','Title','required');
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('slidebanner_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Banner Slide Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Banner Slide Inserted Faild !';
					}
		} 	
			}

			$data['view']='admin/add_slidebanner';
			$this->load->view('admin/index',$data);
		}
		public function slidebanner_status($id,$update){
			$msg=$this->Admin_status->slidebanner_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewslide_banner'));
		}

		}
	public function delete_slidebanner($id){

	$this->db->where('id',$id);
    $this->db->delete('slidebanner_tbl');
    redirect(base_url() .'web_admin/viewslide_banner/'.$id);


		}
	public function edit_slidebanner($id){

			$this->form_validation->set_rules('title','Title','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					(
						
						'title'=>$this->input->post('title'));
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				$detail = array
					(	'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('slidebanner_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Banner Slide Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Banner Slide Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('slidebanner_tbl','id',$id);



		$data['view']='admin/edit_slidebanner';
		$this->load->view('admin/index',$data);

		}








	
public function viewslide(){

		$data['user']=$this->Admin_show->slide_show('slide_tbl');	

			$data['view']='admin/viewslide';
			$this->load->view('admin/index',$data);
		}

		public function add_slide(){

			$this->form_validation->set_rules('title','Title','required');
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('slide_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Slide Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Slide Inserted Faild !';
					}
		} 	
			}

			$data['view']='admin/add_slide';
			$this->load->view('admin/index',$data);
		}
		public function slide_status($id,$update){
			$msg=$this->Admin_status->slide_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewslide'));
		}

		}
		public function delete_slide($id){

			 $this->db->where('id',$id);
    $this->db->delete('slide_tbl');
    redirect(base_url() .'web_admin/viewslide/'.$id);


		}
		public function edit_slide($id){

			$this->form_validation->set_rules('title','Title','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					(
						
						'title'=>$this->input->post('title'));
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				$detail = array
					(	'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('slide_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Slide Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Slide Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('slide_tbl','id',$id);



		$data['view']='admin/edit_slide';
		$this->load->view('admin/index',$data);

		}



/*------------------------------------------ Footer Slide ------------------------------------------ */


/* --------------------------------------------- Why Mark---------------------------------------- */

		public function viewwork_process(){

		$data['user']=$this->Admin_show->testimonial_show('work_process_tbl');

		$data['view']='admin/viewwork_process';
		$this->load->view('admin/index',$data);
	}
	public function add_work_process(){

		$this->form_validation->set_rules('tname', 'Title', 'required');
		//$this->form_validation->set_rules('imag_class', 'Image Classs', 'required');
		$this->form_validation->set_rules('tcontent', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {

				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				
				$array = array(
				'title'=>$this->input->post('tname'),
				'code_class'=>$gallery['file_name'],
				'content'=>$this->input->post('tcontent')
				
				//'image'=>$gallery['file_name']
			
				);	
				$msg=$this->Admin_add->testimonial_add('work_process_tbl',$array);
				if($msg==0){
					$data['success']='Why Mark Inserted Successfully';
				} else {
					$data['error']='Why Mark Inserted Faild';
				}
			}
		

		$data['view']='admin/add_work_process';
		$this->load->view('admin/index',$data);
	}
		public function work_process_status($id,$update){
		$msg=$this->Admin_status->work_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewwork_process'));
		}
	}
	public function delete_work_process($id){
		
		 $this->db->where('id',$id);
    $this->db->delete('work_process_tbl');
    redirect(base_url() .'web_admin/viewwork_process/'.$id);

	}
	public function work_process_edit($id){

	$this->form_validation->set_rules('tname', 'Title', 'required');
		//$this->form_validation->set_rules('imag_class', 'Image Classs', 'required');
		$this->form_validation->set_rules('tcontent', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				

					$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
			
			
					$service_detail = array(
				'title'=>$this->input->post('tname'),
				//'code_class'=>$gallery['file_name'],
				'content'=>$this->input->post('tcontent')
				
					);
						//echo '<pre>';

					}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
				
				   	$service_detail = array(
				'title'=>$this->input->post('tname'),
				'code_class'=>$gallery['file_name'],
				'content'=>$this->input->post('tcontent')
				
					);
				

				}
			      
				  if($msg=$this->Admin_edit->testimonial_edit('work_process_tbl','id',$service_detail,$id)==false)
					{
					$data['success']='Why Mark Updated Successfully';
				} else {
					$data['error']='Why Mark Updated Faild';
				}
				 	
			}
		$data['work_process']=$this->Admin_edit->testimonial_edit_show('work_process_tbl','id',$id);
		$data['view']='admin/work_process_edit';
		$this->load->view('admin/index',$data);



	}	


/* --------------------------------------------- Why Mark---------------------------------------- */

/*-------------------------------------- client setisfy --------------------------------- */	

	public function viewhome(){

		$data['user']=$this->Admin_show->show_logo('home_table');

		$data['view']='admin/viewhome';
		$this->load->view('admin/index',$data);
	}

		public function setisfy_status1($id,$update){

		$msg=$this->Admin_status->home_status_home($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewhome'));
		}


	}



	public function add_setisfy_client($id){

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('point','Point','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

			
				$array = array(
				'title' =>$this->input->post('title'),
				//'code'=>$gallery['file_name'],
				'point' =>$this->input->post('point'),
				'setisfy_id' =>$this->input->post('setisfy_id')
			   
		);
				$msg=$this->Admin_add->add_pack('setisfy_client_tbl',$array);
				if($msg==0) {
					$data['success']='Client Added Successfully';
				} else {
					$data['error']='Setisfy Client Added Faild';
				}
			}

$data['facil']=$this->Admin_show->show_parame('setisfy_client_tbl','setisfy_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('setisfy_tbl','id',$id);
		

		$data['view']='admin/add_setisfy_client';
		$this->load->view('admin/index',$data);

	}



	public function delete_setisfy($package_id,$id){


	 $this->db->where('id',$id);
    $this->db->delete('setisfy_client_tbl');
    redirect(base_url() .'web_admin/add_setisfy_client/'.$package_id);

		

	}





	public function home_status1($id,$update){

		$msg=$this->Admin_status->home_status_home($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewhome'));
		}


	}
	public function home_delete($id){
	 $this->db->where('id',$id);
    $this->db->delete('home_table');
    redirect(base_url() .'web_admin/viewhome/'.$id);
	}
	public function edit_home($id){

	
	$this->form_validation->set_rules('webname', 'Short Content', 'required');
	
		$this->form_validation->set_rules('content','Address','required');
		$this->form_validation->set_rules('open','Title','required');
	
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					('webname'=>$this->input->post('webname'),
						
						'opening'=>$this->input->post('open'),
						'address'=>$this->input->post('content')
						

						
					);
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				$detail = array
					('webname'=>$this->input->post('webname'),
						
						'opening'=>$this->input->post('open'),
						'address'=>$this->input->post('content'),
						

						'logo'=>$gallery['file_name']
						

						
				);

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->logo_edetails('home_table','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	
			$data['user']=$this->Admin_edit->logo_e_show('home_table','id',$id);
			$data['view']='admin/edit_home';
			$this->load->view('admin/index',$data);


	}

/*- --------------------------------------------- home ---------------------------------------------- */	

/* --------------------------------------------- testimonial---------------------------------------- */

public function viewtestimonial(){

		$data['user']=$this->Admin_show->testimonial_show('testimonial');

		$data['view']='admin/viewtestimonial';
		$this->load->view('admin/index',$data);
	}
	public function add_testimonial(){

		$this->form_validation->set_rules('tname', 'Name', 'required');
	//	$this->form_validation->set_rules('tdigi', 'Designation', 'required');
		$this->form_validation->set_rules('tcontent', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$array = array(
				'title'=>$this->input->post('tname'),
	//			'position'=>$this->input->post('tdigi'),
				'content'=>$this->input->post('tcontent'),
				
				'image'=>$gallery['file_name']
			
				);	
				$msg=$this->Admin_add->testimonial_add('testimonial',$array);
				if($msg==0){
				    redirect (base_url('web_admin/viewtestimonial'));
					$data['success']='Testimonial Inserted Successfully';
				} else {
					$data['error']='Testimonial Inserted Faild';
				}
			}
		

		$data['view']='admin/add_testimonial';
		$this->load->view('admin/index',$data);
	}
		public function testi_status($id,$update){
		$msg=$this->Admin_status->testi_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewtestimonial'));
		}
	}
	public function delete_testimonial($id){
		
		 $this->db->where('id',$id);
    $this->db->delete('testimonial');
    redirect(base_url() .'web_admin/viewtestimonial/'.$id);

	}
	public function testimonial_edit($id){

	$this->form_validation->set_rules('tname', 'Name', 'required');
	//	$this->form_validation->set_rules('tdigi', 'Designation', 'required');
		$this->form_validation->set_rules('tcontent', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$service_detail = array(
					'title'=>$this->input->post('tname'),
	//			'position'=>$this->input->post('tdigi'),
				'content'=>$this->input->post('tcontent')
				
				
				
			);	
				}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array(
						'title'=>$this->input->post('tname'),
	//			'position'=>$this->input->post('tdigi'),
				'content'=>$this->input->post('tcontent'),
				
				'image'=>$gallery['file_name']
				
					);
						//echo '<pre>';
			        }
				  if($msg=$this->Admin_edit->testimonial_edit('testimonial','id',$service_detail,$id)==false)
					{
					$data['success']='Testimonial Updated Successfully';
				} else {
					$data['error']='Testimonial Updated Faild';
				}
				 	
			}
		$data['testi']=$this->Admin_edit->testimonial_edit_show('testimonial','id',$id);
		$data['view']='admin/testimonial_edit';
		$this->load->view('admin/index',$data);



	}

/* -------------------------------------------- testimonial -------------------------------------- */

/* -------------------------------------------- View Letest News --------------------------------- */

		public function view_letest_news(){

			$data['user']=$this->Admin_show->testimonial_show('letest_news_tbl');


		$data['view']='admin/view_letest_news';
		$this->load->view('admin/index',$data);
			
		}

		public function add_letest_news(){

			$this->form_validation->set_rules('tname','Title','required');
			$this->form_validation->set_rules('s_content','Short Content','required');
			if($this->form_validation->run() == FALSE){

				$data['error']=false;
			}else{

				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$title=$this->input->post('tname');
				$array = array(
							'title'=>$this->input->post('tname'),
							's_content'=>$this->input->post('s_content'),
							'content'=>$this->input->post('tcontent'),
							'image'=>$gallery['file_name'],
							'c_date'=>date('d-m-Y'),
							'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
					);

				//print_r($array);die();
				$msg=$this->Admin_add->testimonial_add('letest_news_tbl',$array);
				//print_r($msg);die();

				if($msg==0){
						$data['success']='Letest News Content Successfully Inserted..';
				}else{
						$data['error']='Letest News Content Not Inserted..';
				}

			}



			$data['view']='admin/add_letest_news';
			$this->load->view('admin/index',$data);
		}

		public function delete_letest_news($id){

			$this->db->where('id',$id);
    		$this->db->delete('letest_news_tbl');
    		redirect(base_url().'web_admin/view_letest_news/'.$id);


		}
	
		public function letest_news_status($id,$update){

			$msg=$this->Admin_status->letest_newsstatus($id,$update);
			if($msg==0){
				//echo "update";
				redirect(base_url().'web_admin/view_letest_news/'.$id);
			}



		}
			public function letest_news_edit($id){

 
				$this->form_validation->set_rules('tname', 'Title', 'required');
		$this->form_validation->set_rules('s_content', 'Short Content', 'required');
		$this->form_validation->set_rules('tcontent', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');

	  
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$title=$this->input->post('tname');
				$service_detail = array(
				'title'=>$this->input->post('tname'),
				's_content'=>$this->input->post('s_content'),
				'content'=>$this->input->post('tcontent'),
				'c_date'=>date('d-m-Y'),
				'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				
				
			);	
				}
				else {
				$this->upload->do_upload('file');
				   $title=$this->input->post('tname');
				   $gallery = $this->upload->data();
					$service_detail = array(
					'title'=>$this->input->post('tname'),
					's_content'=>$this->input->post('s_content'),
					'content'=>$this->input->post('tcontent'),
					'c_date'=>date('d-m-Y'),
					'image'=>$gallery['file_name'],
					'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				
					);
						//echo '<pre>';
			        }
				  if($msg=$this->Admin_edit->testimonial_edit('letest_news_tbl','id',$service_detail,$id)==false)
					{
					$data['success']='Letest News Updated Successfully';
				} else {
					$data['error']='Letest News Updated Faild';
				}
				 	
			}


			

			 $data['edit_show']=$this->Admin_edit->testimonial_edit_show('letest_news_tbl','id',$id);
			//$data['edit_show']=$this->Admin_edit->letest_news_show('letest_news_tbl','id',$id);
			$data['view']='admin/letest_news_edit';
			$this->load->view('admin/index',$data);

		}

		



		public function view_blog(){

			$data['user_blog']=$this->Admin_show->blog_show('blog_tbl');
			//$data['user_view']=$this->Admin_edit->blog_edit('blog_edit');


			$data['view']='admin/view_blog';
			$this->load->view('admin/index',$data);
		}

		public function add_gallery(){
	    $this->form_validation->set_rules('title', 'Title', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
		if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
	    else
			{
				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					( 'gallery_cat'=>$this->input->post('gallery_cat'),
					'title'=>$this->input->post('title'),
					'youtube'=>$this->input->post('youtube'),
			//		'content'=>$this->input->post('content'),
						'image'=>$gallery['file_name'],
						'blog_date'=>date('d-m-Y'));
						//print_r($detail); die;
						$msg=$this->Admin_add->gallery_insert('gallery_tbl',$detail);
					if($msg==0)
					{
						$data['success'] = 'Gallery Image Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Gallery Image Faild !';
					}
					
				} 	
			}

		$data['view']='admin/add_gallery';
		$this->load->view('admin/index',$data);
	}
	public function gallery_edit($id){
		$this->form_validation->set_rules('title', 'Title', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$service_detail = array(

				'gallery_cat'=>$this->input->post('gallery_cat'),
					'title'=>$this->input->post('title'),
					'youtube'=>$this->input->post('youtube'),
					'content'=>$this->input->post('content'),
						//'image'=>$gallery['file_name'],
						'blog_date'=>date('d-m-Y')


				);	
				}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array(

					'gallery_cat'=>$this->input->post('gallery_cat'),
					'title'=>$this->input->post('title'),
					'youtube'=>$this->input->post('youtube'),
					'content'=>$this->input->post('content'),
						'image'=>$gallery['file_name'],
						'blog_date'=>date('d-m-Y')

				    );
						//echo '<pre>';
			        }
				  if($this->Admin_edit->banner_edit('gallery_tbl','id',$service_detail,$id)==false)
					{
						$data['success'] = 'Gallery Image Updated successfully !';
					}
					else
					{
						$data['error']   = 'Gallery Image Updated Faild !';
					}
				 	
			}
		$data['user']=$this->Admin_edit->gallery_edit_show('gallery_tbl','id',$id);
		$data['view']='admin/edit_gallery';
		$this->load->view('admin/index',$data);
	}

	
	public function gallery_status1($id,$update){
			$msg=$this->Admin_status->gallery_status2($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewgallery'));
		}

		}

		public function delete_gallernew($id){

			 $this->db->where('id',$id);
    $this->db->delete('gallery_tbl');
    redirect(base_url() .'web_admin/viewgallery/'.$id);


		}



public function viewcareer(){

		$data['user']=$this->Admin_show->slide_show('career_tbl');	

			$data['view']='admin/viewcareer';
			$this->load->view('admin/index',$data);
		}


public function viewcareerenquiry2(){

	$data['user']=$this->Admin_show->slide_show('career_enquiry');	

	$data['view']='admin/viewcareerenquiry';
	$this->load->view('admin/index',$data);

	}	

	public function delete_careerennew2($id){

			 $this->db->where('id',$id);
    $this->db->delete('career_enquiry');
    redirect(base_url() .'web_admin/viewcareerenquiry2/'.$id);


		}	


public function add_career(){
		$this->form_validation->set_rules('location','Location', 'required');
	    $this->form_validation->set_rules('title', 'Title', 'required');
	   //  $this->form_validation->set_rules('jobdescription', 'Job Description', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
		if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
	    else
			{
				/*$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); */
					$title=$this->input->post('title');
					$detail = array
					(

						'title'=>$this->input->post('title'),
						'metatitle'=>$this->input->post('opening'),
						//'metakey'=>$this->input->post('mkey'),
						'metadescription'=>$this->input->post('specification'),
						//'metadescription'=>$this->input->post('jobdescription'),
						'weblink'=>$this->input->post('location'),
						//'blog_cat'=>$this->input->post('blog_cat'),
						'content'=>$this->input->post('jobdescription'),
					//	'image'=>$gallery['file_name'],
						'blog_date'=>date('d-m-Y'),
					//	'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
						);
						//print_r($detail); die;
				
				             $msg=$this->Admin_add->alearady_exitquery_insert('career_tbl',['title'=>$title],$detail);
                        if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Career  inserted successfully.';
					} else {
					$data['error']= 'Career inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This  Career already exist.';
				}

				
				
				
				
					/*	$msg=$this->Admin_add->banner_insert('career_tbl',$detail);
					if($msg==0)
					{
						$data['success'] = 'Career Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Career Faild !';
					}*/
					
				//} 	
			}
		$data['view']='admin/add_career';
		$this->load->view('admin/index',$data);
	}



/*	public function delete_careernew($id){

			 $this->db->where('id',$id);
    $this->db->delete('career_tbl');
    redirect(base_url() .'web_admin/viewcareer/'.$id);


		}


public function career_status1($id,$update){
			$msg=$this->Admin_status->career_status2($id,$update);
		if($msg==0){
		
		redirect (base_url('web_admin/viewcareer'));
		}

		}

		public function edit_career($id){
	$this->form_validation->set_rules('location','Location', 'required');
	    $this->form_validation->set_rules('title', 'Title', 'required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


				$title=$this->input->post('title');
					$detail = array
					(
				
						'title'=>$this->input->post('title'),
						'metatitle'=>$this->input->post('opening'),
						//'metakey'=>$this->input->post('mkey'),
						'metadescription'=>$this->input->post('specification'),
						'weblink'=>$this->input->post('location'),
						//'blog_cat'=>$this->input->post('blog_cat'),
						'content'=>$this->input->post('jobdescription'),
					//	'image'=>$gallery['file_name'],
						'blog_date'=>date('d-m-Y H:i:s'),
					);
			
					if($msg=$this->Admin_edit->slide_edetails('career_tbl','id',$detail,$id)==false)
					
					{
						$data['success'] = 'Career Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Career Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('career_tbl','id',$id);



		$data['view']='admin/edit_career';
		$this->load->view('admin/index',$data);

		}
*/







		
	public function add_blog(){
	$image="";
	$image2="";
			$this->form_validation->set_rules('weblink','Web link', 'required');
	    $this->form_validation->set_rules('title', 'Title', 'required');
	     $this->form_validation->set_rules('mtitle', 'Meta Title', 'required');
	      $this->form_validation->set_rules('mkey', 'Meta Key', 'required');
	        $this->form_validation->set_rules('metadescription', 'Meta Description', 'required');
	      $this->form_validation->set_rules('content', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
		if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
	    else
			{
				/*$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); */



				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|doc|docx|pdf|png|jpeg|gif';
				$config['max_size']      = 102400; 
				$config['encrypt_name'] = true; 
				$this->load->library('upload', $config);
				
				if (!$this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors()); 
					} else {
					$fileData = $this->upload->data();
					$image = $fileData['file_name'];
				}

				if (!$this->upload->do_upload('fileimage')) {
					$error = array('error' => $this->upload->display_errors()); 
					} else {
					$fileData2 = $this->upload->data();
					$image2 = $fileData2['file_name'];
				}			

                    $blogtag=implode(",",$this->input->post('blog_cattag[]'));

					$title=$this->input->post('title');
					$detail = array
					('title'=>$this->input->post('title'),

						
						'metatitle'=>$this->input->post('mtitle'),
						'metakey'=>$this->input->post('mkey'),
						'metadescription'=>$this->input->post('metadescription'),
						'weblink'=>$this->input->post('weblink'),
						'blog_cat'=>$this->input->post('blog_cat'),
						'blog_cattag'=>$blogtag,
						'content'=>$this->input->post('content'),
						'shortsummary'=>$this->input->post('shortsummary'),
						'image'=>$image,
						'fileimage'=>$image2,

//						'image'=>$gallery['file_name'],
						'blog_date'=>date('d-m-Y'),
						'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
						);
						//print_r($detail); die;
						$msg=$this->Admin_add->banner_insert('blog_tbl',$detail);
					if($msg==0)
					{
						$data['success'] = 'Blog Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'BLog Faild !';
					}
					
			//	} 	
			}
		$data['view']='admin/add_blog';
		$this->load->view('admin/index',$data);
	}

		
		public function blog_status1($id,$update){
			$msg=$this->Admin_status->blog_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewblog'));
		}

		}
		public function delete_blog($id){

			 $this->db->where('id',$id);
    $this->db->delete('blog_tbl');
    redirect(base_url() .'web_admin/viewblog/'.$id);


		}
		public function edit_blog($id){

			$image="";
			$image2="";


			$this->form_validation->set_rules('weblink','Written Name', 'required');
			$this->form_validation->set_rules('title','Title','required');
			  $this->form_validation->set_rules('mtitle', 'Meta Title', 'required');
	      $this->form_validation->set_rules('mkey', 'Meta Key', 'required');
	        $this->form_validation->set_rules('metadescription', 'Meta Description', 'required');
		  $this->form_validation->set_rules('content', 'Content', 'required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


		/*	    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);*/

				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|doc|pdf|docx|png|jpeg|gif';
				$config['max_size']      = 102400; 
				$config['encrypt_name'] = true; 
				$this->load->library('upload', $config);
				$data['user']=$this->Update_model->view_query('blog_tbl',array('id'=>$id));
				if ($this->upload->do_upload('file')=="") {
					$image=$data['user']->image;
					} else {
					$path='upload/img/'.$data['user']->image;	
					unlink($path);	
					$fileData = $this->upload->data();
					$image = $fileData['file_name'];
				}


				if ($this->upload->do_upload('fileimage')=="") {
					$image2=$data['user']->fileimage;
					} else {
					//$path2='upload/img/'.$data['user']->image2;	
					//unlink($path2);	
					$fileData2 = $this->upload->data();
					$image2 = $fileData2['file_name'];
				}

                $blog_catag=implode(",",$this->input->post('blog_cattag[]'));
 
				$title=$this->input->post('title');
					$detail = array
					(
						
						'title'=>$this->input->post('title'),
						'metatitle'=>$this->input->post('mtitle'),
						'metakey'=>$this->input->post('mkey'),
						'metadescription'=>$this->input->post('metadescription'),
						'content'=>$this->input->post('content'),
						'blog_cat'=>$this->input->post('blog_cat'),
						'blog_cattag'=>$blog_catag,
					/*	'blog_cattag'=>$this->input->post('blog_cattag'),*/
						'weblink'=>$this->input->post('weblink'),
						'shortsummary'=>$this->input->post('shortsummary'),
						'image'=>$image,
						'fileimage'=>$image2,
						'blog_date'=>date('d-m-Y'),
						'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
					);
			
				//}

						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('blog_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Blog Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Blog Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('blog_tbl','id',$id);



		$data['view']='admin/edit_blog';
		$this->load->view('admin/index',$data);

		}



		public function delete_newblog(){

			$this->db->where('id',$id);
    		$this->db->delete('blog_tbl');
    		redirect(base_url().'web_admin/view_blog/'.$id);

		}





/*--------------------------------------------- view Letest News --------------------------------- */

/*--------------------------------------------- view destination city ---------------------------- */

public function view_cityserviceupload(){

		$data['user']=$this->Admin_show->testimonial_show('cityservice_tbl');
		$data['category']=$this->Admin_show->testimonial_show('cast_cat_tbl');

		$data['view']='admin/view_cityserviceupload';
		$this->load->view('admin/index',$data);
	}


	public function add_city_upload(){

		$data['category']=$this->Admin_show->testimonial_show('cast_cat_tbl');

		$this->form_validation->set_rules('meta_title', 'Meta Title', 'required');
		$this->form_validation->set_rules('meta_key', 'Meta Keyword', 'required');
		$this->form_validation->set_rules('meta_desc', 'Meta Description', 'required');
		$this->form_validation->set_rules('short_desc', 'Short Description', 'required');
		$this->form_validation->set_rules('city','City','required');
		$this->form_validation->set_rules('location', 'Location', 'required');
		$this->form_validation->set_rules('price', 'Price', 'required');
		$this->form_validation->set_rules('duration', 'Duration', 'required');
		$this->form_validation->set_rules('tname', 'Name', 'required');
		$this->form_validation->set_rules('about_tour','About the tour','required');
		$this->form_validation->set_rules('help_support','Help & Support','required');
		$this->form_validation->set_rules('tcontent', 'Content', 'required');
		$this->form_validation->set_rules('hcontent', 'Hotel Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$title=$this->input->post('tname');

				$array = array(
	
				'cat_id'=>$this->input->post('sel'),
				'meta_title'=>$this->input->post('meta_title'),
				'meta_key'=>$this->input->post('meta_key'),
				'meta_des'=>$this->input->post('meta_desc'),
				'short_title'=>$this->input->post('short_desc'),
				'city'=>$this->input->post('city'),
				'location'=>$this->input->post('location'),
				
				'price'=>$this->input->post('price'),
				'duration'=>$this->input->post('duration'),
				'title'=>$this->input->post('tname'),
				'about_tour'=>$this->input->post('about_tour'),
				'help_support'=>$this->input->post('help_support'),
				'description'=>$this->input->post('tcontent'),
				'h_content'=>$this->input->post('hcontent'),
				'image'=>$gallery['file_name'],
				'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))

				);	
				$msg=$this->Admin_add->testimonial_add('cityservice_tbl',$array);
				if($msg==0){
					$data['success']='Destination City Content Inserted Successfully';
				} else {
					$data['error']='Destination City Content Inserted Faild';
				}
			}


		


		$data['view']='admin/add_city_upload';
		$this->load->view('admin/index',$data);

	}

	public function delete_city_content($id){
		
		$this->db->where('id',$id);
    $this->db->delete('cityservice_tbl');
    redirect(base_url() .'web_admin/view_cityserviceupload/'.$id); 

	}	

	public function cityupload_status($id,$update){
		$msg=$this->Admin_status->cityupload_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/view_cityserviceupload'));
		}
	}


	public function city_upload_edit($id){

			$data['category']=$this->Admin_show->testimonial_show('cast_cat_tbl');
/*			$data['subcategory']=$this->Admin_show->testimonial_show('destination_tour_tbl');*/

		$this->form_validation->set_rules('sel','Category','required');

		$this->form_validation->set_rules('meta_title', 'Meta Title', 'required');
		$this->form_validation->set_rules('meta_key', 'Meta Keyword', 'required');
		$this->form_validation->set_rules('meta_desc', 'Meta Description', 'required');
		$this->form_validation->set_rules('short_desc', 'Short Description', 'required');
		$this->form_validation->set_rules('city','City','required');
		$this->form_validation->set_rules('location', 'Location', 'required');
		$this->form_validation->set_rules('price', 'Price', 'required');
		$this->form_validation->set_rules('duration', 'Duration', 'required');
		$this->form_validation->set_rules('tname', 'Name', 'required');
		$this->form_validation->set_rules('about_tour','About the tour','required');
		$this->form_validation->set_rules('help_support','Help & Support','required');
		$this->form_validation->set_rules('tcontent', 'Content', 'required');
		$this->form_validation->set_rules('hcontent', 'Hotel Content', 'required');


	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
				$title=$this->input->post('tname');						
				$gallery = $this->upload->data();
				$service_detail = array(
				'cat_id'=>$this->input->post('sel'),
				'city'=>$this->input->post('city'),	
				'meta_title'=>$this->input->post('meta_title'),
				'meta_key'=>$this->input->post('meta_key'),
				'meta_des'=>$this->input->post('meta_desc'),
				'short_title'=>$this->input->post('short_desc'),
				'location'=>$this->input->post('location'),
				
				'price'=>$this->input->post('price'),
				'duration'=>$this->input->post('duration'),
				'title'=>$this->input->post('tname'),
				'about_tour'=>$this->input->post('about_tour'),
				'help_support'=>$this->input->post('help_support'),
				'description'=>$this->input->post('tcontent'),
				'h_content'=>$this->input->post('hcontent'),
				//'image'=>$gallery['file_name'],
				'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))

				
				
				
				
				
			);	
				}
				else {
				//	$title=$this->input->post('tname');
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array(
				'cat_id'=>$this->input->post('sel'),
				'city'=>$this->input->post('city'),	
				'meta_title'=>$this->input->post('meta_title'),
				'meta_key'=>$this->input->post('meta_key'),
				'meta_des'=>$this->input->post('meta_desc'),
				'short_title'=>$this->input->post('short_desc'),
				'location'=>$this->input->post('location'),
				
				'price'=>$this->input->post('price'),
				'duration'=>$this->input->post('duration'),
				'title'=>$this->input->post('tname'),
				'about_tour'=>$this->input->post('about_tour'),
				'help_support'=>$this->input->post('help_support'),
				'description'=>$this->input->post('tcontent'),
				'h_content'=>$this->input->post('hcontent'),
				'image'=>$gallery['file_name'],
				'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				
				
					);
						//echo '<pre>';
			        }
				  if($msg=$this->Admin_edit->testimonial_edit('cityservice_tbl','id',$service_detail,$id)==false)
					{
					$data['success']='Destination Tour Updated Successfully';
				} else {
					$data['error']='Destination Tour Updated Faild';
				}
				 	
			}
		$data['service_content']=$this->Admin_edit->testimonial_edit_show('cityservice_tbl','id',$id);
		$data['view']='admin/city_upload_edit';
		$this->load->view('admin/index',$data);








	}

	 	public function citypopular_status($id,$update){
		$msg=$this->Admin_status->citypopular_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/view_cityserviceupload'));
		}
	}

public function add_citygroup($id){

	
		//$data['usersp']=$this->Admin_show->get_parameter('smenu_tbl');	
		//$data['roomservice']=$this->Admin_show->show_rservice('tbl_roomservice');
	
		$this->form_validation->set_rules('title','title','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();

				$array = array(
				
				'agroup' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
					'image'=>$gallery['file_name']

			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('citygroup_tbl',$array);
				if($msg==0) {
					$data['success']=' Image Added Successfully';
				} else {
					$data['error']='Image Added Faild';
				}
			}

$data['group']=$this->Admin_show->show_parame('citygroup_tbl','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('cityservice_tbl','id',$id);
	

		$data['view']='admin/add_citygroup';
		$this->load->view('admin/index',$data);

	}

			public function cityimage_active($id,$update,$package){
			$msg=$this->Admin_status->cityimage_activee1($id,$update);
			if($msg==0){
				redirect (base_url('web_admin/add_citygroup/').$package);
			}
		}

		public function citygroup_delete($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('citygroup_tbl');
    redirect(base_url() .'web_admin/add_citygroup/'.$package_id);

	}
	
		public function edit_citygroup($package_id,$id){



			$this->form_validation->set_rules('package_id');
		$this->form_validation->set_rules('title','Title','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

					//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array(
				'package_id' =>$this->input->post('package_id'),
				'agroup' =>$this->input->post('title')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);

			}else {


				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();

				   	$array = array(
				'package_id' =>$this->input->post('package_id'),
				'agroup' =>$this->input->post('title'),
				'image'=>$gallery['file_name'] 
			);


				   }
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('citygroup_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['group_show']=$this->Admin_show->edit_show_para('citygroup_tbl','id',$id);

		$data['view']='admin/edit_citygroup';
		$this->load->view('admin/index',$data);





	}


/*--------------------------------------------- view destination city ---------------------------- */

/*--------------------------------------------- view seight seeing ------------------------------- */
public function view_sserviceupload(){

		$data['user']=$this->Admin_show->testimonial_show('sservice_tbl');
		$data['category']=$this->Admin_show->testimonial_show('cast_cat_tbl');
			$data['subcategory']=$this->Admin_show->testimonial_show('destination_tour_tbl');

		$data['view']='admin/view_sserviceupload';
		$this->load->view('admin/index',$data);
	}

public function sserviceupload_status($id,$update){
		$msg=$this->Admin_status->sservice_upload_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/view_sserviceupload'));
		}
	}


public function add_sservice_upload(){

		$data['category']=$this->Admin_show->testimonial_show('cast_cat_tbl');

		$this->form_validation->set_rules('sel','Category','required');
	//	$this->form_validation->set_rules('sel1','Subcategory','required');
	//	$this->form_validation->set_rules('meta_title', 'Meta Title', 'required');
	//	$this->form_validation->set_rules('meta_key', 'Meta Keyword', 'required');
	//	$this->form_validation->set_rules('meta_desc', 'Meta Description', 'required');
	//	$this->form_validation->set_rules('short_desc', 'Short Description', 'required');
	//	$this->form_validation->set_rules('location', 'Location', 'required');
	//	$this->form_validation->set_rules('price', 'Price', 'required');
	//	$this->form_validation->set_rules('duration', 'Duration', 'required');
		$this->form_validation->set_rules('tname', 'Name', 'required');
	//	$this->form_validation->set_rules('about_tour','About the tour','required');
	//	$this->form_validation->set_rules('help_support','Help & Support','required');
	//	$this->form_validation->set_rules('tcontent', 'Content', 'required');
	//	$this->form_validation->set_rules('hhcontent','Hotel Description','required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {
			//	$config['upload_path']   = 'upload/img/'; 
			//	$config['allowed_types'] = 'jpg|png|jpeg';
			//	$config['max_size']      = 10240; 
			//	$config['file_name']	= $_FILES['file']['name'];
			//    $this->load->library('upload', $config);
               
				
			//	$this->upload->do_upload('file');
						
			//	$gallery = $this->upload->data();
				$title=$this->input->post('tname');

				$array = array(
				'cat_id'=>$this->input->post('sel'),
			//	'subcat_id'=>$this->input->post('sel1'),	
			//	'meta_title'=>$this->input->post('meta_title'),
			//	'meta_key'=>$this->input->post('meta_key'),
			//	'meta_des'=>$this->input->post('meta_desc'),
			//	'short_title'=>$this->input->post('short_desc'),
			//	'location'=>$this->input->post('location'),
				
			//	'price'=>$this->input->post('price'),
			//	'duration'=>$this->input->post('duration'),
				'title'=>$this->input->post('tname'),
			//	'about_tour'=>$this->input->post('about_tour'),
			//	'help_support'=>$this->input->post('help_support'),
			//	'description'=>$this->input->post('tcontent'),
			//	'hotel_content'=>$this->input->post('hhcontent'),
			//	'image'=>$gallery['file_name'],
				'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))

				);	
				$msg=$this->Admin_add->testimonial_add('sservice_tbl',$array);
				if($msg==0){
					$data['success']='Package Content Inserted Successfully';
				} else {
					$data['error']='Package Content Inserted Faild';
				}
			}


		

		$data['view']='admin/add_sservice_upload';
		$this->load->view('admin/index',$data);
	}	

	public function ajaxdatacat2(){
	    $result=$this->input->post('subname');
		$data['view']=$this->Admin_show->ajaxdata_showcats('destination_tour_tbl','cast_cat',$result);
		 echo "<select name='subchild1'>";
		 echo "<option>Please Select</option>";
		foreach($data['view'] as $values) {
			echo "<option value='".$values->id."'>$values->cast_name</option>";
		}
		 echo "</select>";
	}

		public function delete_sservice_content($id){
		
		$this->db->where('id',$id);
    $this->db->delete('sservice_tbl');
    redirect(base_url() .'web_admin/view_sserviceupload/'.$id); 

	}	

	public function sservice_upload_edit($id){

		$data['category']=$this->Admin_show->testimonial_show('cast_cat_tbl');
		//	$data['subcategory']=$this->Admin_show->testimonial_show('destination_tour_tbl');

		$this->form_validation->set_rules('sel','Category','required');
	//	$this->form_validation->set_rules('sel1','Subcategory','required');
	//	$this->form_validation->set_rules('meta_title', 'Meta Title', 'required');
	//	$this->form_validation->set_rules('meta_key', 'Meta Keyword', 'required');
	//	$this->form_validation->set_rules('meta_desc', 'Meta Description', 'required');
	//	$this->form_validation->set_rules('short_desc', 'Short Description', 'required');
	//	$this->form_validation->set_rules('location', 'Location', 'required');
	//	$this->form_validation->set_rules('price', 'Price', 'required');
	//	$this->form_validation->set_rules('duration', 'Duration', 'required');
		$this->form_validation->set_rules('tname', 'Name', 'required');
	//	$this->form_validation->set_rules('about_tour','About the tour','required');
	//	$this->form_validation->set_rules('help_support','Help & Support','required');
	//	$this->form_validation->set_rules('tcontent', 'Content', 'required');
	//	$this->form_validation->set_rules('hhcontent','Hotel Description','required');


	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
			//	$config['upload_path']   = 'upload/img/'; 
			//	$config['allowed_types'] = 'jpg|png|jpeg';
			//	$config['max_size']      = 10240; 
			//	$config['file_name']	= $_FILES['file']['name'];
			//	$this->load->library('upload', $config);

					$title=$this->input->post('tname');						

          //      if($config['file_name']==""){
				
		//		$this->upload->do_upload('file');
			
		//		$gallery = $this->upload->data();
				$service_detail = array(
				'cat_id'=>$this->input->post('sel'),
				//'subcat_id'=>$this->input->post('sel1'),	
				//'meta_title'=>$this->input->post('meta_title'),
				//'meta_key'=>$this->input->post('meta_key'),
				//'meta_des'=>$this->input->post('meta_desc'),
				//'short_title'=>$this->input->post('short_desc'),
				//'location'=>$this->input->post('location'),
				
			//	'price'=>$this->input->post('price'),
			//	'duration'=>$this->input->post('duration'),
				'title'=>$this->input->post('tname'),
			//	'about_tour'=>$this->input->post('about_tour'),
			//	'help_support'=>$this->input->post('help_support'),
			//	'description'=>$this->input->post('tcontent'),
			//	'hotel_content'=>$this->input->post('hhcontent'),
				//'image'=>$gallery['file_name'],
				'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))

				
				
				
				
				
			);	
				//}
				//else {
			//		$title=$this->input->post('tname');
			//	$this->upload->do_upload('file');
			//   $gallery = $this->upload->data();
			//		$service_detail = array(
			//	'cat_id'=>$this->input->post('sel'),
				//'subcat_id'=>$this->input->post('sel1'),	
				//'meta_title'=>$this->input->post('meta_title'),
			//	'meta_key'=>$this->input->post('meta_key'),
			//	'meta_des'=>$this->input->post('meta_desc'),
			//	'short_title'=>$this->input->post('short_desc'),
			//	'location'=>$this->input->post('location'),
				
			//	'price'=>$this->input->post('price'),
			//	'duration'=>$this->input->post('duration'),
			//	'title'=>$this->input->post('tname'),
			//	'about_tour'=>$this->input->post('about_tour'),
			//	'help_support'=>$this->input->post('help_support'),
			//	'description'=>$this->input->post('tcontent'),
			//	'hotel_content'=>$this->input->post('hhcontent'),
			//	'image'=>$gallery['file_name'],
			//	'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				
				
				//	);
						//echo '<pre>';
			  //     }
				  if($msg=$this->Admin_edit->testimonial_edit('sservice_tbl','id',$service_detail,$id)==false)
					{
					$data['success']='Content Updated Successfully';
				} else {
					$data['error']='Content Updated Faild';
				}
				 	
			}
		$data['service_content']=$this->Admin_edit->testimonial_edit_show('sservice_tbl','id',$id);
		$data['view']='admin/sservice_upload_edit';
		$this->load->view('admin/index',$data);



	}

	public function add_tourgroup($id){

	
		//$data['usersp']=$this->Admin_show->get_parameter('smenu_tbl');	
		//$data['roomservice']=$this->Admin_show->show_rservice('tbl_roomservice');
	
		$this->form_validation->set_rules('title','title','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();

				$array = array(
				
				'agroup' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
					'image'=>$gallery['file_name']

			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('tourgroup_tbl',$array);
				if($msg==0) {
					$data['success']=' Image Added Successfully';
				} else {
					$data['error']='Image Added Faild';
				}
			}

$data['group']=$this->Admin_show->show_parame('tourgroup_tbl','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('sservice_tbl','id',$id);
	

		$data['view']='admin/add_tourgroup';
		$this->load->view('admin/index',$data);

	}

		public function tourimage_active($id,$update,$package){
			$msg=$this->Admin_status->tourimage_activee1($id,$update);
			if($msg==0){
				redirect (base_url('web_admin/add_tourgroup/').$package);
			}
		}


	public function tourgroup_delete($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('tourgroup_tbl');
    redirect(base_url() .'web_admin/add_tourgroup/'.$package_id);

	}

	public function edit_tourgroup($package_id,$id){



			$this->form_validation->set_rules('package_id');
		$this->form_validation->set_rules('title','Title','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

					//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array(
				'package_id' =>$this->input->post('package_id'),
				'agroup' =>$this->input->post('title')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);

			}else {


				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();

				   	$array = array(
				'package_id' =>$this->input->post('package_id'),
				'agroup' =>$this->input->post('title'),
				'image'=>$gallery['file_name'] 
			);


				   }
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('tourgroup_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['group_show']=$this->Admin_show->edit_show_para('tourgroup_tbl','id',$id);

		$data['view']='admin/edit_tourgroup';
		$this->load->view('admin/index',$data);





	}

	public function add_citydaywise($id){

			$this->form_validation->set_rules('daywise','Day Wise','required');
			$this->form_validation->set_rules('title','title','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			
				$array = array(
				
				'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
				'content' =>$this->input->post('content'),
					//'image'=>$gallery['file_name']

			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('cityday_wise',$array);
				if($msg==0) {
					$data['success']='Destination Tour Day Wise Itinerary Added Successfully';
				} else {
					$data['error']='Destination Tour Day Wise Itinerary Added Failed';
				}
			}

$data['daywise']=$this->Admin_show->show_parame('cityday_wise','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('cityservice_tbl','id',$id);
	

		$data['view']='admin/add_citydaywise';
		$this->load->view('admin/index',$data);

}





	public function add_tourdaywise($id){

			//$this->form_validation->set_rules('daywise','Day Wise','required');
			$this->form_validation->set_rules('title','title','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {



				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();



			
				$array = array(
				
				//'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
				'content' =>$this->input->post('content'),
					'image'=>$gallery['file_name']

			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('tourday_wise',$array);
				if($msg==0) {
					$data['success']='Added Successfully';
				} else {
					$data['error']=' Added Failed';
				}
			}

$data['daywise']=$this->Admin_show->show_parame('tourday_wise','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('sservice_tbl','id',$id);
	

		$data['view']='admin/add_tourdaywise';
		$this->load->view('admin/index',$data);

}


	public function tourdaywise_delete($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('tourday_wise');
    redirect(base_url() .'web_admin/add_tourdaywise/'.$package_id);

		

	}
	
		public function citydaywise_delete($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('cityday_wise');
    redirect(base_url() .'web_admin/add_citydaywise/'.$package_id);

		

	}
	
	

		public function edit_tourdaywise($package_id,$id){
        /*$validation=[
                      'field' =>'package_id',
                      'lebel' =>'package_id',
                      'rule'  =>'package_id',

                     ];*/
		//	$this->form_validation->set_rules('daywise','Day Wise','required');
			$this->form_validation->set_rules('title','title','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


						//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();

				
				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array(
				//'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
				'content' =>$this->input->post('content'),
				

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
					} else {


							$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();

				
				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array(
				//'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
				'content' =>$this->input->post('content'),
				'image' =>$gallery['file_name']
				

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);




					}
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('tourday_wise','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Failed';
				}
			}


$data['group_show']=$this->Admin_show->edit_show_para('tourday_wise','id',$id);

		$data['view']='admin/edit_tourdaywise';
		$this->load->view('admin/index',$data);

}




/*--------------------------------------------- view seight seeing -------------------------------- */	




/* --------------------------------------------- Service Upload---------------------------------------- */




public function view_serviceupload(){

		$data['user']=$this->Admin_show->testimonial_show('service_tbl');
		$data['category']=$this->Admin_show->testimonial_show('cast_cat_tbl');
			$data['subcategory']=$this->Admin_show->testimonial_show('cast_tbl');

		$data['view']='admin/view_serviceupload';
		$this->load->view('admin/index',$data);
	}
	public function add_service_upload(){

		$image='';
		$image2='';
		$image3='';

		$data['category']=$this->Admin_show->testimonial_show('cast_cat_tbl');
		$data['typetcategory']=$this->Admin_show->testimonial_show('tour_type_tbl');
		$data['holidaycategory']=$this->Admin_show->testimonial_show('holiday_type_tbl');

		//$this->form_validation->set_rules('sel','Category','required');
	//	$this->form_validation->set_rules('sel1','Subcategory','required');
	
		$this->form_validation->set_rules('meta_title', 'Meta Title', 'required');
		$this->form_validation->set_rules('meta_key', 'Meta Keyword', 'required');
		$this->form_validation->set_rules('meta_desc', 'Meta Description', 'required');
	//	$this->form_validation->set_rules('short_desc', 'Overview', 'required');
		$this->form_validation->set_rules('location', 'Location', 'required');
		$this->form_validation->set_rules('property_type', 'Product Type', 'required');
		$this->form_validation->set_rules('project_detail_', 'Project Detail', 'required');
		$this->form_validation->set_rules('possession_on', 'Possession On', 'required');
		$this->form_validation->set_rules('duration', 'office space & retail shops', 'required');
		$this->form_validation->set_rules('help_support', 'Area', 'required');
		$this->form_validation->set_rules('configuration', 'Configuration', 'required');
		$this->form_validation->set_rules('project_status', 'Project Status', 'required');
	//	$this->form_validation->set_rules('exclusion', 'Disclaimer', 'required');
	//	$this->form_validation->set_rules('inclusion', 'About Developer', 'required');
	//	$this->form_validation->set_rules('tcontent', 'Specification', 'required');
		$this->form_validation->set_rules('iframe', 'Location iframe', 'required');
		$this->form_validation->set_rules('city', 'City', 'required');
		$this->form_validation->set_rules('price', 'Price', 'required');
		$this->form_validation->set_rules('eprice', 'Price', 'required');
	//	$this->form_validation->set_rules('duration', 'Duration', 'required');
		$this->form_validation->set_rules('tname', 'Name', 'required');
	//	$this->form_validation->set_rules('about_tour','Overview','required');
	//	$this->form_validation->set_rules('help_support','Square Ft','required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {
				/*$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();*/


					$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|doc|docx|pdf|png|jpeg|gif';
				$config['max_size']      = 102400; 
				$config['encrypt_name'] = true; 
				$this->load->library('upload', $config);
				
				if (!$this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors()); 
					} else {
					$fileData = $this->upload->data();
					$image = $fileData['file_name'];
				}

				if (!$this->upload->do_upload('file2')) {
					$error = array('error' => $this->upload->display_errors()); 
					} else {
					$fileData2 = $this->upload->data();
					$image2 = $fileData2['file_name'];
				}

				if (!$this->upload->do_upload('file3')) {
					$error = array('error' => $this->upload->display_errors()); 
					} else {
					$fileData3 = $this->upload->data();
					$image3 = $fileData3['file_name'];
				}


				$amen=implode(",",$this->input->post('amenities[]'));
				$title=$this->input->post('tname');
				
				
				$number=$this->input->post('price');

                  function convertToCrores($number) {
                    if ($number < 0) {
                        return "Negative numbers not supported.";
                    }


                     if($number >= '10000000'){

                      $crores = $number / 10000000;

                      return number_format($crores, 2) . ' Cr';

                    }elseif($number >= '100000'){
                    
                    // Convert to crores

                    $lakh = $number / 100000;

                    // Format to 2 decimal places
                    return number_format($lakh, 2) . ' Lakh';
                    } else{}


                }
                 
                 convertToCrores($number);	

                 $number2=$this->input->post('eprice');

                  function convertToCrores2($number2) {
                    if ($number2 < 0) {
                        return "Negative numbers not supported.";
                    }


                     if($number2 >= '10000000'){

                      $crores2 = $number2 / 10000000;

                      return number_format($crores2, 2) . ' Cr*';

                    }elseif($number2 >= '100000'){
                    
                    // Convert to crores

                    $lakh2 = $number2 / 100000;

                    // Format to 2 decimal places
                    return number_format($lakh2, 2) . ' Lakh*';
                    } else{}


                }

                    // Example usage
                  //  $number = 500000; // Change this to test with different numbers
                //    echo convertToCrores2($number2);


                    $conbine_price=convertToCrores($number) .' - '. convertToCrores2($number2);

                


                $title=$this->input->post('tname');
				$array = array(
				'cat_id'=>$this->input->post('sel'),
			//	'subcat_id'=>$this->input->post('sel1'),	

				
				'meta_title'=>$this->input->post('meta_title'),
				'meta_key'=>$this->input->post('meta_key'),
				'meta_des'=>$this->input->post('meta_desc'),
				'short_title'=>$this->input->post('short_desc'),
				'location'=>$this->input->post('location'),
				'city'=>$this->input->post('city'),	
				'price'=>$this->input->post('price'),
				'eprice'=>$this->input->post('eprice'),
				'conbine_price'=>$conbine_price,
				'duration2'=>$this->input->post('duration'),
				'title'=>$this->input->post('tname'),
				//'about_tour'=>$this->input->post('about_tour'),
				'help_support'=>$this->input->post('help_support'),
			//	'description'=>$this->input->post('tcontent'),
				'description'=>str_replace(['<p>', '</p>'], '', $this->input->post('tcontent')),
				'inclusion'=>  preg_replace('/<\/?(p|div)([^>]*)>/', '', $this->input->post('inclusion')),
				'iframe'=>$this->input->post('iframe'),
				'exclusion'=>$this->input->post('exclusion'),
				'accomdation'=>$this->input->post('project_status'),
				'ptypev'=>$this->input->post('property_type'),
				'project_detail_'=>$this->input->post('project_detail_'),
				'possession_on'=>$this->input->post('possession_on'),
				'configuration'=>$this->input->post('configuration'),
				
				'amenities'=>$amen,
				'by_property'=>'admin',

				'image'=>$image,
				'image2'=>$image2,

				'youtube_url'=>$this->input->post('youtube_url'),
				'image3'=>$image3,
				'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))

				);	



             /* $msg=$this->Admin_add->alearady_exitquery_insert('gallery_cat_tbl',['cast_cat_name'=>$title],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Gallery Category  inserted successfully.';
					} else {
					$data['error']= 'Gallery Category inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This  Gallery Category already exist.';
				}*/




				$msg=$this->Admin_add->alearady_exitquery_insert('service_tbl',['title'=>$title],$array);

    


                if(!count($msg)) {

				if($msg==0){
					
					
					$mail = new PHPMailer();
                        $mail->IsSMTP(); // we are going to use SMTP
                        $mail->SMTPAuth   = true; // enabled SMTP authentication
                       // $mail->SMTPDebug = 2;
                       // $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;  // prefix for secure protocol to connect to the server
                        $mail->Host       = "smtp.hostinger.com";      // setting GMail as our SMTP server
                        $mail->Port       = 587;                   // SMTP port to connect to GMail
                        $mail->Username   = "info@newkeyshousing.com";  // user email address
                        $mail->Password   = "New@Key#256";            // password in GMail
                        $mail->SetFrom('info@newkeyshousing.com','Property Update Enquiry From Newy Key Hosuing');  //Who is sending the email
                        $mail->AddReplyTo('rlalita360@gmail.com',"Property Update Enquiry Newy Key Hosuing");  //email address that receives the response
                        $mail->Subject    = "Property Update Enquiry Newy Key Hosuing";
                    //    $html='<a href="https://newkeyshousing.com/"><img src="https://newkeyshousing.com/upload/img/logo.png" style="width:213px;"></a>';
                        $html = '<p> Welcome to Newkey Housing,</p>';
                        $html .= '<p> property Update Successfully..  </p>';
                    //    $html .= '<p> Name : '.$name.'  </p>';
                     //   $html .= '<p> EMail : '.$email.'  </p>';
                    //    $html .= '<p> Mobile : '.$mobile.'  </p>';
                    //    $html .= '<p> Message : '.$msg.'  </p>';
                    //    $html .= '<p> Message : '.$msg.'  </p>';
                        $html .= '<p> Thank you,  </p>';
                        $html .= '<p> Newkey Housing Team  </p>';
                        $mail->Body      = $html;
                
                        $mail->AltBody    = "Property Update Enquiry Newy Key Hosuing";
                        $mail->AddAddress('rlalita360@gmail.com', "Property Update Enquiry Newy Key Hosuing"); 
					     if(!$mail->Send()) {
                       echo $msg = "Error: " . $mail->ErrorInfo; 
                       } else { 
                   
                  	$data['success']='Property Inserted Successfully';	
                    //    $data['success']='Property Updated Successfully';
                           }
               	    
					
					
					
					
				} else {
					$data['error']='Property Inserted Faild';
				}
                } else {
                    
                    
                 $data['error']= 'This Property Title already exist.';   
                    
                    
                }
			}


		

		$data['view']='admin/add_service_upload';
		$this->load->view('admin/index',$data);
	}
	
	
	
	
	
	
	
	
		public function add_service_upload2(){

		$image='';
		$image2='';
		$image3='';

		$data['category']=$this->Admin_show->testimonial_show('cast_cat_tbl');
		$data['typetcategory']=$this->Admin_show->testimonial_show('tour_type_tbl');
		$data['holidaycategory']=$this->Admin_show->testimonial_show('holiday_type_tbl');

		$this->form_validation->set_rules('sel','Category','required');
	//	$this->form_validation->set_rules('sel1','Subcategory','required');
	
		$this->form_validation->set_rules('meta_title', 'Meta Title', 'required');
		$this->form_validation->set_rules('meta_key', 'Meta Keyword', 'required');
		$this->form_validation->set_rules('meta_desc', 'Meta Description', 'required');
	//	$this->form_validation->set_rules('short_desc', 'Overview', 'required');
		$this->form_validation->set_rules('location', 'Location', 'required');
		$this->form_validation->set_rules('property_type', 'Product Type', 'required');
		$this->form_validation->set_rules('project_detail_', 'Project Detail', 'required');
		$this->form_validation->set_rules('possession_on', 'Possession On', 'required');
		$this->form_validation->set_rules('duration', 'BHK', 'required');
		$this->form_validation->set_rules('help_support', 'Area', 'required');
		$this->form_validation->set_rules('configuration', 'Configuration', 'required');
		$this->form_validation->set_rules('project_status', 'Project Status', 'required');
	//	$this->form_validation->set_rules('exclusion', 'Disclaimer', 'required');
	//	$this->form_validation->set_rules('inclusion', 'About Developer', 'required');
	//	$this->form_validation->set_rules('tcontent', 'Specification', 'required');
		$this->form_validation->set_rules('iframe', 'Location iframe', 'required');
		$this->form_validation->set_rules('city', 'City', 'required');
		$this->form_validation->set_rules('price', 'Price', 'required');
		$this->form_validation->set_rules('eprice', 'Price', 'required');
	//	$this->form_validation->set_rules('duration', 'Duration', 'required');
		$this->form_validation->set_rules('tname', 'Name', 'required');
	//	$this->form_validation->set_rules('about_tour','Overview','required');
	//	$this->form_validation->set_rules('help_support','Square Ft','required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {
				/*$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();*/


					$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|doc|docx|pdf|png|jpeg|gif';
				$config['max_size']      = 102400; 
				$config['encrypt_name'] = true; 
				$this->load->library('upload', $config);
				
				if (!$this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors()); 
					} else {
					$fileData = $this->upload->data();
					$image = $fileData['file_name'];
				}

				if (!$this->upload->do_upload('file2')) {
					$error = array('error' => $this->upload->display_errors()); 
					} else {
					$fileData2 = $this->upload->data();
					$image2 = $fileData2['file_name'];
				}

				if (!$this->upload->do_upload('file3')) {
					$error = array('error' => $this->upload->display_errors()); 
					} else {
					$fileData3 = $this->upload->data();
					$image3 = $fileData3['file_name'];
				}


				$amen=implode(",",$this->input->post('amenities[]'));
				$title=$this->input->post('tname');
				
				
				$number=$this->input->post('price');

                  function convertToCrores($number) {
                    if ($number < 0) {
                        return "Negative numbers not supported.";
                    }


                     if($number >= '10000000'){

                      $crores = $number / 10000000;

                      return number_format($crores, 2) . ' Cr';

                    }elseif($number >= '100000'){
                    
                    // Convert to crores

                    $lakh = $number / 100000;

                    // Format to 2 decimal places
                    return number_format($lakh, 2) . ' Lakh';
                    } else{}


                }
                 
                 convertToCrores($number);	

                 $number2=$this->input->post('eprice');

                  function convertToCrores2($number2) {
                    if ($number2 < 0) {
                        return "Negative numbers not supported.";
                    }


                     if($number2 >= '10000000'){

                      $crores2 = $number2 / 10000000;

                      return number_format($crores2, 2) . ' Cr*';

                    }elseif($number2 >= '100000'){
                    
                    // Convert to crores

                    $lakh2 = $number2 / 100000;

                    // Format to 2 decimal places
                    return number_format($lakh2, 2) . ' Lakh*';
                    } else{}


                }

                    // Example usage
                  //  $number = 500000; // Change this to test with different numbers
                //    echo convertToCrores2($number2);


                    $conbine_price=convertToCrores($number) .' - '. convertToCrores2($number2);

                


                $title=$this->input->post('tname');
				$array = array(
				'cat_id'=>$this->input->post('sel'),
			//	'subcat_id'=>$this->input->post('sel1'),	

				
				'meta_title'=>$this->input->post('meta_title'),
				'meta_key'=>$this->input->post('meta_key'),
				'meta_des'=>$this->input->post('meta_desc'),
				'short_title'=>$this->input->post('short_desc'),
				'location'=>$this->input->post('location'),
				'city'=>$this->input->post('city'),	
				'price'=>$this->input->post('price'),
				'eprice'=>$this->input->post('eprice'),
				'conbine_price'=>$conbine_price,
				'duration'=>$this->input->post('duration'),
				'title'=>$this->input->post('tname'),
				//'about_tour'=>$this->input->post('about_tour'),
				'help_support'=>$this->input->post('help_support'),
			//	'description'=>$this->input->post('tcontent'),
				'description'=>str_replace(['<p>', '</p>'], '', $this->input->post('tcontent')),
				'inclusion'=>  preg_replace('/<\/?(p|div)([^>]*)>/', '', $this->input->post('inclusion')),
				'iframe'=>$this->input->post('iframe'),
				'exclusion'=>$this->input->post('exclusion'),
				'accomdation'=>$this->input->post('project_status'),
				'ptypev'=>$this->input->post('property_type'),
				'project_detail_'=>$this->input->post('project_detail_'),
				'possession_on'=>$this->input->post('possession_on'),
				'configuration'=>$this->input->post('configuration'),
				
				'amenities'=>$amen,
				'by_property'=>'admin',

				'image'=>$image,
				'image2'=>$image2,

				'youtube_url'=>$this->input->post('youtube_url'),
				'image3'=>$image3,
				'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))

				);	



             /* $msg=$this->Admin_add->alearady_exitquery_insert('gallery_cat_tbl',['cast_cat_name'=>$title],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Gallery Category  inserted successfully.';
					} else {
					$data['error']= 'Gallery Category inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This  Gallery Category already exist.';
				}*/




				$msg=$this->Admin_add->alearady_exitquery_insert('service_tbl',['title'=>$title],$array);

    


                if(!count($msg)) {

				if($msg==0){
					
					
					$mail = new PHPMailer();
                        $mail->IsSMTP(); // we are going to use SMTP
                        $mail->SMTPAuth   = true; // enabled SMTP authentication
                       // $mail->SMTPDebug = 2;
                       // $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;  // prefix for secure protocol to connect to the server
                        $mail->Host       = "smtp.hostinger.com";      // setting GMail as our SMTP server
                        $mail->Port       = 587;                   // SMTP port to connect to GMail
                        $mail->Username   = "info@newkeyshousing.com";  // user email address
                        $mail->Password   = "New@Key#256";            // password in GMail
                        $mail->SetFrom('info@newkeyshousing.com','Property Update Enquiry From Newy Key Hosuing');  //Who is sending the email
                        $mail->AddReplyTo('rlalita360@gmail.com',"Property Update Enquiry Newy Key Hosuing");  //email address that receives the response
                        $mail->Subject    = "Property Update Enquiry Newy Key Hosuing";
                    //    $html='<a href="https://newkeyshousing.com/"><img src="https://newkeyshousing.com/upload/img/logo.png" style="width:213px;"></a>';
                        $html = '<p> Welcome to Newkey Housing,</p>';
                        $html .= '<p> property Update Successfully..  </p>';
                    //    $html .= '<p> Name : '.$name.'  </p>';
                     //   $html .= '<p> EMail : '.$email.'  </p>';
                    //    $html .= '<p> Mobile : '.$mobile.'  </p>';
                    //    $html .= '<p> Message : '.$msg.'  </p>';
                    //    $html .= '<p> Message : '.$msg.'  </p>';
                        $html .= '<p> Thank you,  </p>';
                        $html .= '<p> Newkey Housing Team  </p>';
                        $mail->Body      = $html;
                
                        $mail->AltBody    = "Property Update Enquiry Newy Key Hosuing";
                        $mail->AddAddress('rlalita360@gmail.com', "Property Update Enquiry Newy Key Hosuing"); 
					     if(!$mail->Send()) {
                       echo $msg = "Error: " . $mail->ErrorInfo; 
                       } else { 
                   
                  	$data['success']='Property Inserted Successfully';	
                    //    $data['success']='Property Updated Successfully';
                           }
               	    
					
					
					
					
				} else {
					$data['error']='Property Inserted Faild';
				}
                } else {
                    
                    
                 $data['error']= 'This Property Title already exist.';   
                    
                    
                }
			}


		

		$data['view']='admin/add_service_upload2';
		$this->load->view('admin/index',$data);
	}




    public function view_serviceupload3(){

		$data['user']=$this->Admin_show->testimonial_show('service_tbl');
		$data['category']=$this->Admin_show->testimonial_show('cast_cat_tbl');
		//	$data['subcategory']=$this->Admin_show->testimonial_show('cast_tbl');

		$data['view']='admin/view_serviceupload3';
		$this->load->view('admin/index',$data);
	}



	public function add_service_upload3(){

		$image='';
		$image2='';
	//	$image3='';

		$data['category']=$this->Admin_show->testimonial_show('cast_cat_tbl');
		$data['typetcategory']=$this->Admin_show->testimonial_show('tour_type_tbl');
		$data['holidaycategory']=$this->Admin_show->testimonial_show('holiday_type_tbl');

		$this->form_validation->set_rules('meta_title', 'Meta Title', 'required');
		$this->form_validation->set_rules('meta_key', 'Meta Keyword', 'required');
		$this->form_validation->set_rules('meta_desc', 'Meta Description', 'required');
		$this->form_validation->set_rules('location', 'Location', 'required');
		$this->form_validation->set_rules('property_type', 'Product Type', 'required');
		$this->form_validation->set_rules('project_detail_', 'Project Detail', 'required');
		$this->form_validation->set_rules('city', 'City', 'required');
		$this->form_validation->set_rules('price', 'Price', 'required');
		$this->form_validation->set_rules('eprice', 'Price', 'required');
		$this->form_validation->set_rules('tname', 'Name', 'required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {
	

					$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|doc|docx|pdf|png|jpeg|gif';
				$config['max_size']      = 102400; 
				$config['encrypt_name'] = true; 
				$this->load->library('upload', $config);
				
				if (!$this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors()); 
					} else {
					$fileData = $this->upload->data();
					$image = $fileData['file_name'];
				}



				if (!$this->upload->do_upload('file2')) {
					$error = array('error' => $this->upload->display_errors()); 
					} else {
					$fileData2 = $this->upload->data();
					$image2 = $fileData3['file_name'];
				}


			//	$amen=implode(",",$this->input->post('amenities[]'));
				$title=$this->input->post('tname');
				
				
				$number=$this->input->post('price');

                  function convertToCrores($number) {
                    if ($number < 0) {
                        return "Negative numbers not supported.";
                    }


                     if($number >= '10000000'){

                      $crores = $number / 10000000;

                      return number_format($crores, 2) . ' Cr';

                    }elseif($number >= '100000'){
                    
                    // Convert to crores

                    $lakh = $number / 100000;

                    // Format to 2 decimal places
                    return number_format($lakh, 2) . ' Lakh';
                    } else{}


                }
                 
                 convertToCrores($number);	

                 $number2=$this->input->post('eprice');

                  function convertToCrores2($number2) {
                    if ($number2 < 0) {
                        return "Negative numbers not supported.";
                    }


                     if($number2 >= '10000000'){

                      $crores2 = $number2 / 10000000;

                      return number_format($crores2, 2) . ' Cr*';

                    }elseif($number2 >= '100000'){
                    
                    // Convert to crores

                    $lakh2 = $number2 / 100000;

                    // Format to 2 decimal places
                    return number_format($lakh2, 2) . ' Lakh*';
                    } else{}


                }

                    // Example usage
                  //  $number = 500000; // Change this to test with different numbers
                //    echo convertToCrores2($number2);


                    $conbine_price=convertToCrores($number) .' - '. convertToCrores2($number2);

                


                $title=$this->input->post('tname');
				$array = array(
				'cat_id'=>$this->input->post('sel'),

				'meta_title'=>$this->input->post('meta_title'),
				'meta_key'=>$this->input->post('meta_key'),
				'meta_des'=>$this->input->post('meta_desc'),

				'location'=>$this->input->post('location'),
				'city'=>$this->input->post('city'),	
				'price'=>$this->input->post('price'),
				'eprice'=>$this->input->post('eprice'),
				'conbine_price'=>$conbine_price,
				'duration2'=>$this->input->post('duration'),
				'title'=>$this->input->post('tname'),

				'ptypev'=>$this->input->post('property_type'),
				'project_detail_'=>$this->input->post('project_detail_'),

				'by_property'=>'admin',
				'coming'=>'1',

				'image'=>$image,

				'image2'=>$image2,
				'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))

				);	


				$msg=$this->Admin_add->alearady_exitquery_insert('service_tbl',['title'=>$title],$array);

                if($msg) {

				if($msg){
					
					
					$mail = new PHPMailer();
                        $mail->IsSMTP(); // we are going to use SMTP
                        $mail->SMTPAuth   = true; // enabled SMTP authentication
                       // $mail->SMTPDebug = 2;
                       // $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;  // prefix for secure protocol to connect to the server
                        $mail->Host       = "smtp.hostinger.com";      // setting GMail as our SMTP server
                        $mail->Port       = 587;                   // SMTP port to connect to GMail
                        $mail->Username   = "info@newkeyshousing.com";  // user email address
                        $mail->Password   = "New@Key#256";            // password in GMail
                        $mail->SetFrom('info@newkeyshousing.com','Property Update Enquiry From Newy Key Hosuing');  //Who is sending the email
                        $mail->AddReplyTo('rlalita360@gmail.com',"Property Update Enquiry Newy Key Hosuing");  //email address that receives the response
                        $mail->Subject    = "Property Update Enquiry Newy Key Hosuing";
                    //    $html='<a href="https://newkeyshousing.com/"><img src="https://newkeyshousing.com/upload/img/logo.png" style="width:213px;"></a>';
                        $html = '<p> Welcome to Newkey Housing,</p>';
                        $html .= '<p> property Update Successfully..  </p>';

                        $html .= '<p> Thank you,  </p>';
                        $html .= '<p> Newkey Housing Team  </p>';
                        $mail->Body      = $html;
                
                        $mail->AltBody    = "Property Update Enquiry Newy Key Hosuing";
                        $mail->AddAddress('rlalita360@gmail.com', "Property Update Enquiry Newy Key Hosuing"); 
					     if(!$mail->Send()) {
                       echo $msg = "Error: " . $mail->ErrorInfo; 
                       } else { 
                   
                  	$data['success']='Property Inserted Successfully';	
                    //    $data['success']='Property Updated Successfully';
                           }

				} else {
					$data['error']='Property Inserted Faild';
				}
                } else {
                    
                    
                 $data['error']= 'This Property Title already exist.';   
                    
                    
                }
			}


		

		$data['view']='admin/add_service_upload3';
		$this->load->view('admin/index',$data);
	}
	
	
public function serviceupload_status3($id,$update){
		$msg=$this->Admin_status->service_upload_status3($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/view_serviceupload3'));
		}
	}

	public function delete_service_content3($id){
		
		$this->db->where('id',$id);
    $this->db->delete('service_tbl');
    redirect(base_url() .'web_admin/view_serviceupload3/'.$id); 

	}


    	public function service_upload_edit3($id){
			$image="";
			$image2="";
		//	$image3="";
			$data['typetcategory']=$this->Admin_show->testimonial_show('tour_type_tbl');
				$data['holidaycategory']=$this->Admin_show->testimonial_show('holiday_type_tbl');

		$data['category']=$this->Admin_show->testimonial_show('cast_cat_tbl');
			$data['subcategory']=$this->Admin_show->testimonial_show('cast_tbl');

		$this->form_validation->set_rules('meta_title', 'Meta Title', 'required');
		$this->form_validation->set_rules('meta_key', 'Meta Keyword', 'required');
		$this->form_validation->set_rules('meta_desc', 'Meta Description', 'required');
		$this->form_validation->set_rules('location', 'Location', 'required');
		$this->form_validation->set_rules('property_type', 'Product Type', 'required');
		$this->form_validation->set_rules('project_detail_', 'Project Detail', 'required');
		$this->form_validation->set_rules('city', 'City', 'required');
		$this->form_validation->set_rules('price', 'Price', 'required');
		$this->form_validation->set_rules('eprice', 'Price', 'required');
		$this->form_validation->set_rules('tname', 'Name', 'required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
			    
			    $cat_shop=$this->input->post('sel');
			    if($cat_shop=='30'){
			        
			        $office_shop22 = $this->input->post('duration');
			        
			    } else{
			        $office_shop2 = $this->input->post('duration');  
			    }
		

				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|doc|pdf|docx|png|jpeg|gif';
				$config['max_size']      = 102400; 
				$config['encrypt_name'] = true; 
				$this->load->library('upload', $config);
				$data['user']=$this->Update_model->view_query('service_tbl',array('id'=>$id));
				if ($this->upload->do_upload('file')=="") {
					$image=$data['user']->image;
					} else {
					$path='upload/img/'.$data['user']->image;	
					unlink($path);	
					$fileData = $this->upload->data();
					$image = $fileData['file_name'];
				}


				if ($this->upload->do_upload('file2')=="") {
					$image2=$data['user']->image2;
					} else {
					//$path2='upload/img/'.$data['user']->image2;	
					//unlink($path2);	
					$fileData2 = $this->upload->data();
					$image2 = $fileData2['file_name'];
				}

				$amen=implode(",",$this->input->post('amenities[]'));
/*				$this->upload->do_upload('file');*/
				$title=$this->input->post('tname');						
		//		$gallery = $this->upload->data();
                
                $number=$this->input->post('price');

                  function convertToCrores($number) {
                    if ($number < 0) {
                        return "Negative numbers not supported.";
                    }


                     if($number >= '10000000'){

                      $crores = $number / 10000000;

                      return number_format($crores, 2) . ' Cr*';

                    }elseif($number >= '100000'){
                    
                    // Convert to crores

                    $lakh = $number / 100000;

                    // Format to 2 decimal places
                    return number_format($lakh, 2) . ' Lakh*';
                    } else{}


                }
                 
                 convertToCrores($number);	

                 $number2=$this->input->post('eprice');

                  function convertToCrores2($number2) {
                    if ($number2 < 0) {
                        return "Negative numbers not supported.";
                    }


                     if($number2 >= '10000000'){

                      $crores2 = $number2 / 10000000;

                      return number_format($crores2, 2) . ' Cr*';

                    }elseif($number2 >= '100000'){
                    
                    // Convert to crores

                    $lakh2 = $number2 / 100000;

                    // Format to 2 decimal places
                    return number_format($lakh2, 2) . ' Lakh*';
                    } else{}


                }

                    // Example usage
                  //  $number = 500000; // Change this to test with different numbers
                //    echo convertToCrores2($number2);


                    $conbine_price=convertToCrores($number) .' - '. convertToCrores2($number2);
               	$service_detail = array(
				'cat_id'=>$this->input->post('sel'),

				'meta_title'=>$this->input->post('meta_title'),
				'meta_key'=>$this->input->post('meta_key'),
				'meta_des'=>$this->input->post('meta_desc'),

				'location'=>$this->input->post('location'),
				'city'=>$this->input->post('city'),	
				'price'=>$this->input->post('price'),
				'eprice'=>$this->input->post('eprice'),
				'conbine_price'=>$conbine_price,
				'duration2'=>$office_shop22,
				'duration'=>$office_shop2,
				'title'=>$this->input->post('tname'),

				'ptypev'=>$this->input->post('property_type'),
				'project_detail_'=>$this->input->post('project_detail_'),

				'by_property'=>'admin',
				'coming'=>'1',

				'image'=>$image,

				'image2'=>$image2,
				'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
			);	

                

				/*}
				else {*/
				  if($msg=$this->Admin_edit->testimonial_edit('service_tbl','id',$service_detail,$id)==false)
					{
					    
				    $mail = new PHPMailer();
                        $mail->IsSMTP(); // we are going to use SMTP
                        $mail->SMTPAuth   = true; // enabled SMTP authentication
                       // $mail->SMTPDebug = 2;
                       // $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;  // prefix for secure protocol to connect to the server
                        $mail->Host       = "smtp.hostinger.com";      // setting GMail as our SMTP server
                        $mail->Port       = 587;                   // SMTP port to connect to GMail
                        $mail->Username   = "info@newkeyshousing.com";  // user email address
                        $mail->Password   = "New@Key#256";            // password in GMail
                        $mail->SetFrom('info@newkeyshousing.com','Property Update Enquiry From Newy Key Hosuing');  //Who is sending the email
                    //    $mail->AddReplyTo('er.vijaykumar87@gmail.com',"Property Update Enquiry Newy Key Hosuing");  //email address that receives the response
                        $mail->AddReplyTo('rlalita360@gmail.com',"Property Update Enquiry Newy Key Hosuing");  //email address that receives the response
                        $mail->Subject    = "Property Update Enquiry Newy Key Hosuing";
                    //    $html='<a href="https://newkeyshousing.com/"><img src="https://newkeyshousing.com/upload/img/logo.png" style="width:213px;"></a>';
                        $html = '<p> Welcome to Newkey Housing,</p>';
                        $html .= '<p> property Update Successfully..  </p>';
                    //    $html .= '<p> Name : '.$name.'  </p>';
                     //   $html .= '<p> EMail : '.$email.'  </p>';
                    //    $html .= '<p> Mobile : '.$mobile.'  </p>';
                    //    $html .= '<p> Message : '.$msg.'  </p>';
                    //    $html .= '<p> Message : '.$msg.'  </p>';
                        $html .= '<p> Thank you,  </p>';
                        $html .= '<p> Newkey Housing Team  </p>';
                        $mail->Body      = $html;
                
                        $mail->AltBody    = "Property Update Enquiry Newy Key Hosuing";
                        $mail->AddAddress('rlalita360@gmail.com', "Property Update Enquiry Newy Key Hosuing"); 
					     if(!$mail->Send()) {
                       echo $msg = "Error: " . $mail->ErrorInfo; 
                       } else { 
                   
                  		
                        $data['success']='Comming soon updated Successfully';
                           }
                	} else {
					$data['error']='Comming soon property updated Faild';
				}
				 	
			}
		$data['service_content']=$this->Admin_edit->testimonial_edit_show('service_tbl','id',$id);
		$data['view']='admin/service_upload_edit3';
		$this->load->view('admin/index',$data);



	}

















	public function ajaxdatacat1u(){
    if (isset($_POST['value'])) {
    $selectedValue = $_POST['value'];

    // लेबल को अपडेट करने के लिए logic
    if ($selectedValue == '30') {
        echo 'Label for Option 1'; // नया लेबल
    } elseif ($selectedValue == '3') {
        echo 'Label for Option 2'; // नया लेबल
    } else {
        echo 'Default Label'; // डिफॉल्ट लेबल
    }
}
}



	public function ajaxdatacat1(){
	    $result=$this->input->post('catname1');
		$data['view']=$this->Admin_show->ajaxdata_showcats('bhk_cat_tbl','title',$result);
	
		 echo "<select name='subcat11' class='form-control' >";
		 echo "<option>Please Select</option>";
		foreach($data['view'] as $values) {
			echo "<option value='".$values->id."'>$values->cast_cat_name</option>";
		}
		 echo "</select>";
	}
	
	/*public function ajaxdatacat1(){
	    $result=$this->input->post('catname1');
		$data['view']=$this->Admin_show->ajaxdata_showcats('cast_tbl','cast_cat',$result);
	
		 echo "<select name='subcat11' class='form-control' >";
		 echo "<option>Please Select</option>";
		foreach($data['view'] as $values) {
			echo "<option value='".$values->id."'>$values->cast_name</option>";
		}
		 echo "</select>";
	}*/

	public function serviceupload_status($id,$update){
		$msg=$this->Admin_status->service_upload_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/view_serviceupload'));
		}
	}


		public function popularp_status($id,$update){
		$msg=$this->Admin_status->popularp_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/view_serviceupload'));
		}
	}


	public function popular_status($id,$update){
		$msg=$this->Admin_status->popular_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewcast'));
		}
	}

	public function header_status($id,$update){
		$msg=$this->Admin_status->header_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewcast'));
		}
	}

	


		
		public function delete_service_content($id){
		
		$this->db->where('id',$id);
    $this->db->delete('service_tbl');
    redirect(base_url() .'web_admin/view_serviceupload/'.$id); 

	}

		public function service_upload_edit($id){
			$image="";
			$image2="";
			$image3="";
			$data['typetcategory']=$this->Admin_show->testimonial_show('tour_type_tbl');
				$data['holidaycategory']=$this->Admin_show->testimonial_show('holiday_type_tbl');

		$data['category']=$this->Admin_show->testimonial_show('cast_cat_tbl');
			$data['subcategory']=$this->Admin_show->testimonial_show('cast_tbl');

		$this->form_validation->set_rules('sel','Category','required');
//		$this->form_validation->set_rules('sel1','Subcategory','required');

		$this->form_validation->set_rules('meta_title', 'Meta Title', 'required');
		$this->form_validation->set_rules('meta_key', 'Meta Keyword', 'required');
		$this->form_validation->set_rules('meta_desc', 'Meta Description', 'required');
		$this->form_validation->set_rules('short_desc', 'Short Description', 'required');
		$this->form_validation->set_rules('location', 'Location', 'required');
		$this->form_validation->set_rules('price', 'Price', 'required');
		$this->form_validation->set_rules('duration', 'BHK', 'required');
		$this->form_validation->set_rules('tname', 'Name', 'required');
	//	$this->form_validation->set_rules('about_tour','About the tour','required');
		$this->form_validation->set_rules('help_support','Square Ft','required');




	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
			    
			    $cat_shop=$this->input->post('sel');
			    if($cat_shop=='30'){
			        
			        $office_shop2 = $this->input->post('duration');
			        
			    } else{
			        $office_shop2 = $this->input->post('duration');  
			    }
		

				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|doc|pdf|docx|png|jpeg|gif';
				$config['max_size']      = 102400; 
				$config['encrypt_name'] = true; 
				$this->load->library('upload', $config);
				$data['user']=$this->Update_model->view_query('service_tbl',array('id'=>$id));
				if ($this->upload->do_upload('file')=="") {
					$image=$data['user']->image;
					} else {
					$path='upload/img/'.$data['user']->image;	
					unlink($path);	
					$fileData = $this->upload->data();
					$image = $fileData['file_name'];
				}


				if ($this->upload->do_upload('file2')=="") {
					$image2=$data['user']->image2;
					} else {
					//$path2='upload/img/'.$data['user']->image2;	
					//unlink($path2);	
					$fileData2 = $this->upload->data();
					$image2 = $fileData2['file_name'];
				}

				if ($this->upload->do_upload('file3')=="") {
					$image3=$data['user']->image3;
					} else {
					//$path2='upload/img/'.$data['user']->image2;	
					//unlink($path2);	
					$fileData3 = $this->upload->data();
					$image3 = $fileData3['file_name'];
				}



				$amen=implode(",",$this->input->post('amenities[]'));
/*				$this->upload->do_upload('file');*/
				$title=$this->input->post('tname');						
		//		$gallery = $this->upload->data();
                
                $number=$this->input->post('price');

                  function convertToCrores($number) {
                    if ($number < 0) {
                        return "Negative numbers not supported.";
                    }


                     if($number >= '10000000'){

                      $crores = $number / 10000000;

                      return number_format($crores, 2) . ' Cr*';

                    }elseif($number >= '100000'){
                    
                    // Convert to crores

                    $lakh = $number / 100000;

                    // Format to 2 decimal places
                    return number_format($lakh, 2) . ' Lakh*';
                    } else{}


                }
                 
                 convertToCrores($number);	

                 $number2=$this->input->post('eprice');

                  function convertToCrores2($number2) {
                    if ($number2 < 0) {
                        return "Negative numbers not supported.";
                    }


                     if($number2 >= '10000000'){

                      $crores2 = $number2 / 10000000;

                      return number_format($crores2, 2) . ' Cr*';

                    }elseif($number2 >= '100000'){
                    
                    // Convert to crores

                    $lakh2 = $number2 / 100000;

                    // Format to 2 decimal places
                    return number_format($lakh2, 2) . ' Lakh*';
                    } else{}


                }

                    // Example usage
                  //  $number = 500000; // Change this to test with different numbers
                //    echo convertToCrores2($number2);


                    $conbine_price=convertToCrores($number) .' - '. convertToCrores2($number2);
                    
                  


              $inputData = $this->input->post('inclusion');


// Input HTML with escaped tags
//$inputData = '<p> &lt;p&gt; &lt;span style=&quot;color: rgb(0, 0, 0); font-family: &amp;quot;Open Sans&amp;quot;, Arial, sans-serif; font-size: 14px; text-align: justify;&quot;&gt;It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.&lt;/span&gt;&lt;/p&gt;</p>';

// Step 1: Decode escaped HTML entities
$decodedData = html_entity_decode($inputData, ENT_QUOTES);

// Step 2: Remove <p>, <span>, and inline styles using preg_replace
$cleanedData = preg_replace('/<\/?p[^>]*>|<\/?span[^>]*>/', '', $decodedData);

// Step 3: Optionally remove inline styles or any remaining attributes
$cleanedData = preg_replace('/ style=("|\')(.*?)("|\')/', '', $cleanedData);

// Output the cleaned content
//echo $cleanedData;

//die();


//                $cleanedData = preg_replace('/<p[^>]*>|<\/p>|<span[^>]*>|<\/span>/', '', $ckeditorData); // Saare <p> aur </p> tags remove ho jayenge
//$cleanedData = preg_replace('/<\/span>/', '', $cleanedData);

               //  $uuclead_data=preg_replace('/<\/span>\s*<\/p>/', '', $ckeditorData);
  //              echo preg_replace('/<p[^>]*>|<\/p>|<span[^>]*>|<\/span>/', '', $cleanedData); die();

    
    
                if($cat_shop=='30'){
                
				$service_detail = array(
				'cat_id'=>$this->input->post('sel'),
				'meta_title'=>$this->input->post('meta_title'),
				'meta_key'=>$this->input->post('meta_key'),
				'meta_des'=>$this->input->post('meta_desc'),
				'short_title'=>$this->input->post('short_desc'),
				'location'=>$this->input->post('location'),
				'city'=>$this->input->post('city'),	
				'price'=>$this->input->post('price'),
		    	'eprice'=>$this->input->post('eprice'),
				'conbine_price'=>$conbine_price,
				'duration2'=>$office_shop2,
			//	'duration'=>$this->input->post('duration'),
					'iframe'=>$this->input->post('iframe'),
				'title'=>$this->input->post('tname'),
			//	'about_tour'=>$this->input->post('about_tour'),
				'help_support'=>$this->input->post('help_support'),
				'description'=>$this->input->post('tcontent'),
				'inclusion'=>  preg_replace('/<\/?(p|div)([^>]*)>/', '', $this->input->post('inclusion')),
				'exclusion'=>$this->input->post('exclusion'),
				'accomdation'=>$this->input->post('project_status'),
				'ptypev'=>$this->input->post('property_type'),
				'project_detail_'=>$this->input->post('project_detail_'),
				'possession_on'=>$this->input->post('possession_on'),
				'configuration'=>$this->input->post('configuration'),

				'image'=>$image,
				'image2'=>$image2,
				'youtube_url'=>$this->input->post('youtube_url'),
				'image3'=>$image3,
				'amenities'=>$amen,

				'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
			);	

                } else {
                    
                    
                	$service_detail = array(
				'cat_id'=>$this->input->post('sel'),
				'meta_title'=>$this->input->post('meta_title'),
				'meta_key'=>$this->input->post('meta_key'),
				'meta_des'=>$this->input->post('meta_desc'),
				'short_title'=>$this->input->post('short_desc'),
				'location'=>$this->input->post('location'),
				'city'=>$this->input->post('city'),	
				'price'=>$this->input->post('price'),
		    	'eprice'=>$this->input->post('eprice'),
				'conbine_price'=>$conbine_price,
				'duration'=>$office_shop2,
			//	'duration'=>$this->input->post('duration'),
					'iframe'=>$this->input->post('iframe'),
				'title'=>$this->input->post('tname'),
			//	'about_tour'=>$this->input->post('about_tour'),
				'help_support'=>$this->input->post('help_support'),
				'description'=>$this->input->post('tcontent'),
				'inclusion'=>  preg_replace('/<\/?(p|div)([^>]*)>/', '', $this->input->post('inclusion')),
				'exclusion'=>$this->input->post('exclusion'),
				'accomdation'=>$this->input->post('project_status'),
				'ptypev'=>$this->input->post('property_type'),
				'project_detail_'=>$this->input->post('project_detail_'),
				'possession_on'=>$this->input->post('possession_on'),
				'configuration'=>$this->input->post('configuration'),

				'image'=>$image,
				'image2'=>$image2,
				'youtube_url'=>$this->input->post('youtube_url'),
				'image3'=>$image3,
				'amenities'=>$amen,

				'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
			);	    
                    
                    
                    
                }

				/*}
				else {*/
				  if($msg=$this->Admin_edit->testimonial_edit('service_tbl','id',$service_detail,$id)==false)
					{
					    
				    $mail = new PHPMailer();
                        $mail->IsSMTP(); // we are going to use SMTP
                        $mail->SMTPAuth   = true; // enabled SMTP authentication
                       // $mail->SMTPDebug = 2;
                       // $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;  // prefix for secure protocol to connect to the server
                        $mail->Host       = "smtp.hostinger.com";      // setting GMail as our SMTP server
                        $mail->Port       = 587;                   // SMTP port to connect to GMail
                        $mail->Username   = "info@newkeyshousing.com";  // user email address
                        $mail->Password   = "New@Key#256";            // password in GMail
                        $mail->SetFrom('info@newkeyshousing.com','Property Update Enquiry From Newy Key Hosuing');  //Who is sending the email
                    //    $mail->AddReplyTo('er.vijaykumar87@gmail.com',"Property Update Enquiry Newy Key Hosuing");  //email address that receives the response
                        $mail->AddReplyTo('rlalita360@gmail.com',"Property Update Enquiry Newy Key Hosuing");  //email address that receives the response
                        $mail->Subject    = "Property Update Enquiry Newy Key Hosuing";
                    //    $html='<a href="https://newkeyshousing.com/"><img src="https://newkeyshousing.com/upload/img/logo.png" style="width:213px;"></a>';
                        $html = '<p> Welcome to Newkey Housing,</p>';
                        $html .= '<p> property Update Successfully..  </p>';
                    //    $html .= '<p> Name : '.$name.'  </p>';
                     //   $html .= '<p> EMail : '.$email.'  </p>';
                    //    $html .= '<p> Mobile : '.$mobile.'  </p>';
                    //    $html .= '<p> Message : '.$msg.'  </p>';
                    //    $html .= '<p> Message : '.$msg.'  </p>';
                        $html .= '<p> Thank you,  </p>';
                        $html .= '<p> Newkey Housing Team  </p>';
                        $mail->Body      = $html;
                
                        $mail->AltBody    = "Property Update Enquiry Newy Key Hosuing";
                        $mail->AddAddress('er.vijaykumar87@gmail.com', "Property Update Enquiry Newy Key Hosuing"); 
					     if(!$mail->Send()) {
                       echo $msg = "Error: " . $mail->ErrorInfo; 
                       } else { 
                   
                  		
                        $data['success']='Property Updated Successfully';
                           }
               	    
					    
					    
					    
					    
					    
					    
					
				} else {
					$data['error']='Property Updated Faild';
				}
				 	
			}
		$data['service_content']=$this->Admin_edit->testimonial_edit_show('service_tbl','id',$id);
		$data['view']='admin/service_upload_edit';
		$this->load->view('admin/index',$data);



	}



public function add_icon($id){

	
		//$data['usersp']=$this->Admin_show->get_parameter('smenu_tbl');	
		//$data['roomservice']=$this->Admin_show->show_rservice('tbl_roomservice');
	
		$this->form_validation->set_rules('title','title','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


				/*$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();*/

				$array = array(
				
				'agroup' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id')
			//		'image'=>$gallery['file_name']

			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('icon_tbl',$array);
				if($msg==0) {
					$data['success']=' Image Added Successfully';
				} else {
					$data['error']='Image Added Faild';
				}
			}

$data['group']=$this->Admin_show->show_parame('icon_tbl','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('service_tbl','id',$id);
	

		$data['view']='admin/add_icon';
		$this->load->view('admin/index',$data);

	}

		public function icon_delete($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('icon_tbl');
    redirect(base_url() .'web_admin/add_icon/'.$package_id);

		

	}

	public function edit_icon($package_id,$id){



			$this->form_validation->set_rules('package_id');
		$this->form_validation->set_rules('title','Title','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

					//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array(
				'package_id' =>$this->input->post('package_id'),
				'agroup' =>$this->input->post('title')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);

			}else {


				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();

				   	$array = array(
				'package_id' =>$this->input->post('package_id'),
				'agroup' =>$this->input->post('title'),
				'image'=>$gallery['file_name'] 
			);


				   }
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('icon_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['group_show']=$this->Admin_show->edit_show_para('icon_tbl','id',$id);

		$data['view']='admin/edit_icon';
		$this->load->view('admin/index',$data);





	}


public function add_group3($id){

	
		//$data['usersp']=$this->Admin_show->get_parameter('smenu_tbl');	
		//$data['roomservice']=$this->Admin_show->show_rservice('tbl_roomservice');
	
		$this->form_validation->set_rules('title','title','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();

				$array = array(
				
				'agroup' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
					'image'=>$gallery['file_name']

			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('group_tbl',$array);
				if($msg==0) {
					$data['success']=' Image Added Successfully';
				} else {
					$data['error']='Image Added Faild';
				}
			}

$data['group']=$this->Admin_show->show_parame('group_tbl','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('service_tbl','id',$id);
	

		$data['view']='admin/add_group3';
		$this->load->view('admin/index',$data);

	}

public function image_active3($id,$update,$package){
			$msg=$this->Admin_status->image_activee1($id,$update);
			if($msg==0){
				redirect (base_url('web_admin/add_group3/').$package);
			}
		}

public function group_delete3($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('group_tbl');
    redirect(base_url() .'web_admin/add_group3/'.$package_id);
	}

	public function edit_group3($package_id,$id){



			$this->form_validation->set_rules('package_id');
		$this->form_validation->set_rules('title','Title','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

					//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array(
				'package_id' =>$this->input->post('package_id'),
				'agroup' =>$this->input->post('title')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);

			}else {


				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();

				   	$array = array(
				'package_id' =>$this->input->post('package_id'),
				'agroup' =>$this->input->post('title'),
				'image'=>$gallery['file_name'] 
			);


				   }
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('group_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['group_show']=$this->Admin_show->edit_show_para('group_tbl','id',$id);

		$data['view']='admin/edit_group3';
		$this->load->view('admin/index',$data);





	}






	
	
	
	
	public function add_hotelc($id){

			$data['hotelcateggory']=$this->Admin_show->manage_hotel_show('hotel_category_tbl');
		//	$data['hotelcateggory']=$this->Admin_show->manage_hotel_show('hotelcharge_tbl');

		//	$this->form_validation->set_rules('daywise','Number','required');
			//$this->form_validation->set_rules('hotelname','Hotel Name','required');
			$this->form_validation->set_rules('location','Cost','required');
			//	$this->form_validation->set_rules('roomcategory','Room Category','required');
			//	$this->form_validation->set_rules('mealplan','Meal Plan','required');
			//		$this->form_validation->set_rules('hotelcategory','Hotel Cateory','required');
					//$this->form_validation->set_rules('content','Hotel Cateory','required');



		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


				
			
				$array = array(
				
				'hotel_category_id' =>$this->input->post('hotel_id'),
				//'day_title' =>$this->input->post('daywise'),
				//'title' =>$this->input->post('hotelname'),
				'location'=>$this->input->post('location'),
				//'roomcategory'=>$this->input->post('roomcategory'),
				//'mealplan'=>$this->input->post('mealplan'),
				//'hotelcategory'=>$this->input->post('hotelcategory'),
				'package_id' =>$this->input->post('package_id'),
				///'content' =>$this->input->post('content'),
				//'image'=>$gallery['file_name']

			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('hotelcharge_tbl',$array);
				if($msg==0) {
					$data['success']='Hotel Charge Added Successfully';
				} else {
					$data['error']='Hotel Charge charge Added Failed';
				}
			}

$data['daywise']=$this->Admin_show->show_parame('hotelcharge_tbl','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('service_tbl','id',$id);
	

		$data['view']='admin/add_hotelc';
		$this->load->view('admin/index',$data);





	}

	public function charge_delete($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('hotelcharge_tbl');
    redirect(base_url() .'web_admin/add_hotelc/'.$package_id);

		

	}



	public function edit_charge($package_id,$id){
        /*$validation=[
                      'field' =>'package_id',
                      'lebel' =>'package_id',
                      'rule'  =>'package_id',

                     ];*/

           $data['hotelcateggory']=$this->Admin_show->manage_hotel_show('hotel_category_tbl');          
		//	$this->form_validation->set_rules('daywise','Day Wise','required');
		//	$this->form_validation->set_rules('hotelname','Hotel Name','required');
			$this->form_validation->set_rules('location','Location','required');
			//	$this->form_validation->set_rules('roomcategory','Room Category','required');
			//	$this->form_validation->set_rules('mealplan','Meal Plan','required');
			//		$this->form_validation->set_rules('hotelcategory','Hotel Cateory','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				
			/*		$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
*/



				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array(
				'hotel_category_id' =>$this->input->post('hotel_id'),
			//	'day_title' =>$this->input->post('daywise'),
				//'title' =>$this->input->post('hotelname'),
				'location'=>$this->input->post('location'),
			//	'roomcategory'=>$this->input->post('roomcategory'),
			//	'mealplan'=>$this->input->post('mealplan'),
			//	'hotelcategory'=>$this->input->post('hotelcategory'),
				'package_id' =>$this->input->post('package_id'),
			//	'content' =>$this->input->post('content'),
			//	'image'=>$gallery['file_name']
				

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);

		
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('hotelcharge_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['group_show']=$this->Admin_show->edit_show_para('hotelcharge_tbl','id',$id);

		$data['view']='admin/edit_charge';
		$this->load->view('admin/index',$data);

}


	
	public function add_cycle($id){

			$data['hotelcateggory']=$this->Admin_show->manage_hotel_show('hotel_category_tbl');

			$this->form_validation->set_rules('daywise','Number','required');
			//$this->form_validation->set_rules('hotelname','Hotel Name','required');
			$this->form_validation->set_rules('location','Cost','required');
			//	$this->form_validation->set_rules('roomcategory','Room Category','required');
			//	$this->form_validation->set_rules('mealplan','Meal Plan','required');
			//		$this->form_validation->set_rules('hotelcategory','Hotel Cateory','required');
					//$this->form_validation->set_rules('content','Hotel Cateory','required');



		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


				
			
				$array = array(
				
				//'hotel_category_id' =>$this->input->post('hotel_id'),
				'day_title' =>$this->input->post('daywise'),
				//'title' =>$this->input->post('hotelname'),
				'location'=>$this->input->post('location'),
				//'roomcategory'=>$this->input->post('roomcategory'),
				//'mealplan'=>$this->input->post('mealplan'),
				//'hotelcategory'=>$this->input->post('hotelcategory'),
				'package_id' =>$this->input->post('package_id'),
				///'content' =>$this->input->post('content'),
				//'image'=>$gallery['file_name']

			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('cycle_tbl',$array);
				if($msg==0) {
					$data['success']='Cycle Added Successfully';
				} else {
					$data['error']='Cycle charge Added Failed';
				}
			}

$data['daywise']=$this->Admin_show->show_parame('cycle_tbl','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('service_tbl','id',$id);
	

		$data['view']='admin/add_cycle';
		$this->load->view('admin/index',$data);





	}





	// accomm

		public function add_accom($id){

			$data['hotelcateggory']=$this->Admin_show->manage_hotel_show('hotel_category_tbl');

			//$this->form_validation->set_rules('daywise','Day Wise','required');
			$this->form_validation->set_rules('hotelname','Unity Name','required');
			$this->form_validation->set_rules('location','Size','required');
				$this->form_validation->set_rules('roomcategory','Price','required');
				$this->form_validation->set_rules('mealplan','Amount','required');
					$this->form_validation->set_rules('hotelcategory','Booking Amount','required');
					//$this->form_validation->set_rules('content','Hotel Cateory','required');



		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			/*		$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();*/


			
				$array = array(
				
				//'hotel_category_id' =>$this->input->post('hotel_id'),
				//'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('hotelname'),
				'location'=>$this->input->post('location'),
				'roomcategory'=>$this->input->post('roomcategory'),
				'mealplan'=>$this->input->post('mealplan'),
				'hotelcategory'=>$this->input->post('hotelcategory'),
				'package_id' =>$this->input->post('package_id'),
				//'content' =>$this->input->post('content'),
				//'image'=>$gallery['file_name']

			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('accom_tbl',$array);
				if($msg==0) {
					$data['success']='Payment Plan Added Successfully';
				} else {
					$data['error']='Payment Plan Added Failed';
				}
			}

$data['daywise']=$this->Admin_show->show_parame('accom_tbl','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('service_tbl','id',$id);
	

		$data['view']='admin/add_accom';
		$this->load->view('admin/index',$data);





	}



		public function edit_cycle($package_id,$id){
        /*$validation=[
                      'field' =>'package_id',
                      'lebel' =>'package_id',
                      'rule'  =>'package_id',

                     ];*/

           $data['hotelcateggory']=$this->Admin_show->manage_hotel_show('hotel_category_tbl');          
			$this->form_validation->set_rules('daywise','Day Wise','required');
		//	$this->form_validation->set_rules('hotelname','Hotel Name','required');
			$this->form_validation->set_rules('location','Location','required');
			//	$this->form_validation->set_rules('roomcategory','Room Category','required');
			//	$this->form_validation->set_rules('mealplan','Meal Plan','required');
			//		$this->form_validation->set_rules('hotelcategory','Hotel Cateory','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				
			/*		$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
*/



				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array(
				'hotel_category_id' =>$this->input->post('hotel_id'),
				'day_title' =>$this->input->post('daywise'),
				//'title' =>$this->input->post('hotelname'),
				'location'=>$this->input->post('location'),
			//	'roomcategory'=>$this->input->post('roomcategory'),
			//	'mealplan'=>$this->input->post('mealplan'),
			//	'hotelcategory'=>$this->input->post('hotelcategory'),
			//	'package_id' =>$this->input->post('package_id'),
			//	'content' =>$this->input->post('content'),
			//	'image'=>$gallery['file_name']
				

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);

		
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('cycle_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['group_show']=$this->Admin_show->edit_show_para('cycle_tbl','id',$id);

		$data['view']='admin/edit_cycle';
		$this->load->view('admin/index',$data);

}

	public function cycle_delete($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('cycle_tbl');
    redirect(base_url() .'web_admin/add_cycle/'.$package_id);

		

	}

	public function accom_active($id,$update,$package){
			$msg=$this->Admin_status->accom_active1($id,$update);
			if($msg==0){
				redirect (base_url('web_admin/add_accom/').$package);
			}
		}

		public function day_active($id,$update,$package){
			$msg=$this->Admin_status->day_active1($id,$update);
			if($msg==0){
				redirect (base_url('web_admin/add_daywise/').$package);
			}
		}

		

	
		public function accom_delete($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('accom_tbl');
    redirect(base_url() .'web_admin/add_accom/'.$package_id);

		

	}
	
	public function edit_accom($package_id,$id){
        /*$validation=[
                      'field' =>'package_id',
                      'lebel' =>'package_id',
                      'rule'  =>'package_id',

                     ];*/

        //   $data['hotelcateggory']=$this->Admin_show->manage_hotel_show('hotel_category_tbl');          
						$this->form_validation->set_rules('hotelname','Unity Name','required');
			$this->form_validation->set_rules('location','Size','required');
				$this->form_validation->set_rules('roomcategory','Price','required');
				$this->form_validation->set_rules('mealplan','Amount','required');
					$this->form_validation->set_rules('hotelcategory','Booking Amount','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				
				/*	$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();*/




				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array(
			//	'hotel_category_id' =>$this->input->post('hotel_id'),
			//	'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('hotelname'),
				'location'=>$this->input->post('location'),
				'roomcategory'=>$this->input->post('roomcategory'),
				'mealplan'=>$this->input->post('mealplan'),
				'hotelcategory'=>$this->input->post('hotelcategory'),
				'package_id' =>$this->input->post('package_id'),
				//'content' =>$this->input->post('content'),
			//	'image'=>$gallery['file_name']
				

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);

			/*} else {*/  


		/*	$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();*/

				/*	$array = array(
						'hotel_category_id' =>$this->input->post('hotel_id'),
				'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('hotelname'),
				'location'=>$this->input->post('location'),
				'roomcategory'=>$this->input->post('roomcategory'),
				'mealplan'=>$this->input->post('mealplan'),
				'hotelcategory'=>$this->input->post('hotelcategory'),
				'package_id' =>$this->input->post('package_id'),
				'content' =>$this->input->post('content'),
				'image'=>$gallery['file_name']
				

				'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);*/

				//}
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('accom_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['group_show']=$this->Admin_show->edit_show_para('accom_tbl','id',$id);

		$data['view']='admin/edit_accom';
		$this->load->view('admin/index',$data);

}



	public function add_bdaywise($id){

		//	$this->form_validation->set_rules('daywise','Day Wise','required');
			$this->form_validation->set_rules('title','title','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


					$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();


			
				$array = array(
				
			//	'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
				'content' =>$this->input->post('content'),
				'image'=>$gallery['file_name']

			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('day_bwise',$array);
				if($msg==0) {
					$data['success']=' Added Successfully';
				} else {
					$data['error']='Added Failed';
				}
			}

$data['daywise']=$this->Admin_show->show_parame('day_bwise','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('blog_tbl','id',$id);
	

		$data['view']='admin/add_bdaywise';
		$this->load->view('admin/index',$data);





	}


		public function daywise_bdelete($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('day_bwise');
    redirect(base_url() .'web_admin/add_bdaywise/'.$package_id);

		

	}
	
	public function edit_bdaywise($package_id,$id){
        /*$validation=[
                      'field' =>'package_id',
                      'lebel' =>'package_id',
                      'rule'  =>'package_id',

                     ];*/
		//	$this->form_validation->set_rules('daywise','Day Wise','required');
			$this->form_validation->set_rules('title','title','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				
					$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();




				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array(
			//	'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
				'content' =>$this->input->post('content'),
				

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);

			} else {  


			$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();

					$array = array(
			//	'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
				'image'=>$gallery['file_name'],
				'content' =>$this->input->post('content')
				

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);

				}
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('day_bwise','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['group_show']=$this->Admin_show->edit_show_para('day_bwise','id',$id);

		$data['view']='admin/edit_bdaywise';
		$this->load->view('admin/index',$data);

}






















	public function add_daywise($id){

			//$this->form_validation->set_rules('daywise','Title','required');
			$this->form_validation->set_rules('title','title','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


					$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();


			
				$array = array(
				
				'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
				'content' =>$this->input->post('content'),
				'lounge' =>$this->input->post('lounge'),
				'bhksmart' =>$this->input->post('bhksmart'),
				'buildup' =>$this->input->post('build_up_area'),
				'image'=>$gallery['file_name']

			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('day_wise',$array);
				if($msg==0) {
					$data['success']='Floor Plan Added Successfully';
				} else {
					$data['error']='Floor Plan Added Failed';
				}
			}

$data['daywise']=$this->Admin_show->show_parame('day_wise','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('service_tbl','id',$id);
	

		$data['view']='admin/add_daywise';
		$this->load->view('admin/index',$data);





	}
		public function daywise_delete($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('day_wise');
    redirect(base_url() .'web_admin/add_daywise/'.$package_id);

		

	}
	
	public function edit_daywise($package_id,$id){
        /*$validation=[
                      'field' =>'package_id',
                      'lebel' =>'package_id',
                      'rule'  =>'package_id',

                     ];*/
		//	$this->form_validation->set_rules('daywise','Day Wise','required');
			$this->form_validation->set_rules('title','title','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				
					$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();




				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array(
				'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
				'content' =>$this->input->post('content'),
				'lounge' =>$this->input->post('lounge'),
				'bhksmart' =>$this->input->post('bhksmart'),
				'buildup' =>$this->input->post('build_up_area')
				

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);

			} else {  


			$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();

					$array = array(
				'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
				'image'=>$gallery['file_name'],
				'lounge' =>$this->input->post('lounge'),
				'bhksmart' =>$this->input->post('bhksmart'),
				'buildup' =>$this->input->post('buildup'),
				'content' =>$this->input->post('content')
				);

				}
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('day_wise','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['group_show']=$this->Admin_show->edit_show_para('day_wise','id',$id);

		$data['view']='admin/edit_daywise';
		$this->load->view('admin/index',$data);

}



		public function edit_citydaywise($package_id,$id){
        /*$validation=[
                      'field' =>'package_id',
                      'lebel' =>'package_id',
                      'rule'  =>'package_id',

                     ];*/
			$this->form_validation->set_rules('daywise','Day Wise','required');
			$this->form_validation->set_rules('title','title','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				
				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array(
				'day_title' =>$this->input->post('daywise'),
				'title' =>$this->input->post('title'),
				'package_id' =>$this->input->post('package_id'),
				'content' =>$this->input->post('content'),
				

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);

				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('cityday_wise','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['group_show']=$this->Admin_show->edit_show_para('cityday_wise','id',$id);

		$data['view']='admin/edit_citydaywise';
		$this->load->view('admin/index',$data);

}



/* -------------------------------------------- Serivce Upload -------------------------------------- */

/*-------------------------------------------- Team ------------------------------------------------ */

public function viewaward(){

		$data['user']=$this->Admin_show->testimonial_show('award_tbl');

		$data['view']='admin/viewaward';
		$this->load->view('admin/index',$data);
	}

	public function add_award(){


		$this->form_validation->set_rules('year', 'Year', 'required');
		$this->form_validation->set_rules('tname', 'Title', 'required');
/*		$this->form_validation->set_rules('f_url', 'Facebook Url', 'required');
		$this->form_validation->set_rules('i_url', 'Instagram Url', 'required');
		$this->form_validation->set_rules('g_url', 'Google Url', 'required');*/
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$array = array(
				'year'=>$this->input->post('year'),
				'team_name'=>$this->input->post('tname'),
				'titletag'=>$this->input->post('titletag'),
				'awardicon'=>$this->input->post('awardicon'),
				'designation'=>$this->input->post('tdigi'),
				//'content'=>$this->input->post('content'),
/*				'instagram_link'=>$this->input->post('i_url'),
				'google_link'=>$this->input->post('g_url'),*/
				
				'image'=>$gallery['file_name']
			
				);	
				$msg=$this->Admin_add->testimonial_add('award_tbl',$array);
				if($msg==0){
					$data['success']='award Inserted Successfully';
				} else {
					$data['error']='award Inserted Faild';
				}
			}
		

		$data['view']='admin/add_award';
		$this->load->view('admin/index',$data);
	}

		public function award_status($id,$update){
		$msg=$this->Admin_status->award_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewaward'));
		}
	}
	public function delete_award($id){
		
		 $this->db->where('id',$id);
    $this->db->delete('award_tbl');
    redirect(base_url() .'web_admin/viewaward/'.$top_id);

	}

	public function award_edit($id){

$this->form_validation->set_rules('year', 'Year', 'required');
		$this->form_validation->set_rules('tname', 'Title', 'required');
	/*	$this->form_validation->set_rules('f_url', 'Facebook Url', 'required');
		$this->form_validation->set_rules('i_url', 'Instagram Url', 'required');
		$this->form_validation->set_rules('g_url', 'Google Url', 'required');*/
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$service_detail = array(
				'year'=>$this->input->post('year'),
				'team_name'=>$this->input->post('tname'),
				'titletag'=>$this->input->post('titletag'),
				'awardicon'=>$this->input->post('awardicon'),
				'designation'=>$this->input->post('tdigi'),
				//'content'=>$this->input->post('content')
/*				'facebook_link'=>$this->input->post('f_url'),
				'instagram_link'=>$this->input->post('i_url'),
				'google_link'=>$this->input->post('g_url')*/
				
				
				
				
			);	
				}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array(
						'year'=>$this->input->post('year'),
						'team_name'=>$this->input->post('tname'),
						'titletag'=>$this->input->post('titletag'),
						'awardicon'=>$this->input->post('awardicon'),
				'designation'=>$this->input->post('tdigi'),
				//'content'=>$this->input->post('content'),
/*				'facebook_link'=>$this->input->post('f_url'),
				'instagram_link'=>$this->input->post('i_url'),
				'google_link'=>$this->input->post('g_url'),*/
				
				'image'=>$gallery['file_name']
				
					);
						//echo '<pre>';
			        }
				  if($msg=$this->Admin_edit->testimonial_edit('award_tbl','id',$service_detail,$id)==false)
					{
					$data['success']='Award Updated Successfully';
				} else {
					$data['error']='Award Updated Faild';
				}
				 	
			}
		$data['testi']=$this->Admin_edit->testimonial_edit_show('award_tbl','id',$id);
		$data['view']='admin/award_edit';
		$this->load->view('admin/index',$data);



	}

public function viewservice(){

		$data['user']=$this->Admin_show->testimonial_show('service_pro_tbl');

		$data['view']='admin/viewservice';
		$this->load->view('admin/index',$data);
	}


	public function add_service(){

		$this->form_validation->set_rules('tname', 'Title', 'required');
		$this->form_validation->set_rules('tdigi', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {
			    
			    
/*			    		$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|doc|docx|pdf|png|jpeg|gif';
				$config['max_size']      = 102400; 
				$config['encrypt_name'] = true; 
				$this->load->library('upload', $config);
				
				if (!$this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors()); 
					} else {
					$fileData = $this->upload->data();
					$image = $fileData['file_name'];
				}*/




				$array = array(
				'team_name'=>$this->input->post('tname'),
				'designation'=>$this->input->post('tdigi'),
				'f_url'=>$this->input->post('f_url')
			//	'image'=>$image
			
				);	
				$msg=$this->Admin_add->testimonial_add('service_pro_tbl',$array);
				if($msg==0){
					$data['success']='Service Inserted Successfully';
				} else {
					$data['error']='Service Inserted Faild';
				}
			}
		

		$data['view']='admin/add_service';
		$this->load->view('admin/index',$data);
	}
	
	
	 /* public function profile(){
			$this->form_validation->set_rules('name', 'Name', 'required');
			$this->form_validation->set_rules('phone', 'Phone', 'required');
			$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
			if ($this->form_validation->run() == FALSE)
			{
				$data['error']=false;
			}
            else {
				$array=array(
				'name'         =>$this->input->post('name'),
				'email'         =>$this->input->post('email'),
				'phone'         =>$this->input->post('phone'),
                'updated_by'           =>$_SERVER['REMOTE_ADDR'],
				'updated_date'         =>date('Y-m-d H:i:s')
				);
				$msg=$this->Update_model->query_update('tbl_admin',['id'=>$this->session->userdata('id')],$array);
				
				if($msg==0) {
					$data['success']='<div class="alert alert-success alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
					<strong>Admin profile updated successfully.</strong> 
					</div>';
					} else {
					$data['success']='<div class="alert alert-danger alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
					<strong>Admin profile updated UnSuccessfully.</strong>
					</div>';
				}
			}			
			$data['user']=$this->Update_model->view_query('tbl_admin',array('id'=>$this->session->userdata('id')));
			$data['heading']='Admin profile';
			$data['title']='Admin profile';
			$data['view']='admin/profile';
			$this->load->view('admin/index',$data);   
		  }*/
		  public function changepassword(){
			$user=$this->Update_model->view_query('tbl_admin',array('id'=>$this->session->userdata('id')));
			$this->form_validation->set_rules('old', 'Old password', 'required');
			$this->form_validation->set_rules('new', 'New password', 'required');
			$this->form_validation->set_rules('con', 'Confirm pasword', 'required');
            $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
			if ($this->form_validation->run() == FALSE)
			{
				$data['error']=false;
			}
			else {
				if($user->password != $this->input->post('old')){
					$data['success']='<div class="alert alert-danger alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
					<strong>Old password not match</strong> 
					</div>';
				} 
				else if($this->input->post('new') !=$this->input->post('con')){
					$data['success']='<div class="alert alert-danger alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
					<strong>New & confirm password not match</strong> 
					</div>';
					
				}
				else {
				$array=array(
				'password'         =>$this->input->post('new'),
                'updated_by'           =>$_SERVER['REMOTE_ADDR'],
				'updated_date'         =>date('Y-m-d H:i:s')
				);
				$msg=$this->Update_model->query_update('tbl_admin',['id'=>$this->session->userdata('id')],$array);
				if($msg==0) {
					$data['success']='<div class="alert alert-success alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
					<strong>Password change successfully.</strong> 
					</div>';
					} else {
					$data['success']='<div class="alert alert-danger alert-dismissable">
					<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
					<strong>Password change UnSuccessfully.</strong>
					</div>';
				}
				}
			}
			$data['heading']='Change password';
			$data['title']='Change password';
			$data['view']='admin/changepassword';
			$this->load->view('admin/index',$data);  
		  }
	
	
	
	
		public function service_pro_status($id,$update){
		$msg=$this->Admin_status->service_pro_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewservice'));
		}
	}
	public function delete_service_pro($id){
		
		 $this->db->where('id',$id);
    $this->db->delete('service_pro_tbl');
    redirect(base_url() .'web_admin/viewservice/'.$top_id);

	}

	public function service_edit($id){

		$this->form_validation->set_rules('tname', 'Title', 'required');
		$this->form_validation->set_rules('tdigi', 'Content', 'required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
			    
			  /*  
			   	$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|doc|pdf|docx|png|jpeg|gif';
				$config['max_size']      = 102400; 
				$config['encrypt_name'] = true; 
				$this->load->library('upload', $config);
				$data['user']=$this->Update_model->view_query('service_pro_tbl',array('id'=>$id));
				if ($this->upload->do_upload('file')=="") {
					$image=$data['user']->image;
					} else {
					$path='upload/img/'.$data['user']->image;	
					unlink($path);	
					$fileData = $this->upload->data();
					$image = $fileData['file_name'];
				}
			    
			  */  
			    
			    
				
			
					$service_detail = array(
						'team_name'=>$this->input->post('tname'),
				'designation'=>$this->input->post('tdigi'),
				'f_url'=>$this->input->post('f_url')
			//	'image'=>$image
			/*	'instagram_link'=>$this->input->post('i_url'),
				'google_link'=>$this->input->post('g_url'),
				
				'image'=>$gallery['file_name']*/
				
					);
						//echo '<pre>';
			
				  if($msg=$this->Admin_edit->testimonial_edit('service_pro_tbl','id',$service_detail,$id)==false)
					{
					$data['success']='Service Updated Successfully';
				} else {
					$data['error']='Service Updated Faild';
				}
				 	
			}
		$data['testi']=$this->Admin_edit->testimonial_edit_show('service_pro_tbl','id',$id);
		$data['view']='admin/service_edit';
		$this->load->view('admin/index',$data);



	}


public function viewfaq(){

		$data['user']=$this->Admin_show->testimonial_show('faq_tbl');

		$data['view']='admin/viewfaq';
		$this->load->view('admin/index',$data);
	}

	public function add_faq(){

		$this->form_validation->set_rules('tname', 'Title', 'required');
	//	$this->form_validation->set_rules('tdigi', 'Designation', 'required');
/*		$this->form_validation->set_rules('f_url', 'Facebook Url', 'required');
		$this->form_validation->set_rules('i_url', 'Instagram Url', 'required');
		$this->form_validation->set_rules('g_url', 'Google Url', 'required');*/
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$array = array(
				'team_name'=>$this->input->post('tname'),
				'designation'=>$this->input->post('tdigi'),
				'content'=>$this->input->post('content'),
/*				'instagram_link'=>$this->input->post('i_url'),
				'google_link'=>$this->input->post('g_url'),*/
				
				'image'=>$gallery['file_name']
			
				);	
				$msg=$this->Admin_add->testimonial_add('faq_tbl',$array);
				if($msg==0){
					$data['success']='faq Inserted Successfully';
				} else {
					$data['error']='faq Inserted Faild';
				}
			}
		

		$data['view']='admin/add_faq';
		$this->load->view('admin/index',$data);
	}

		public function faq_status($id,$update){
		$msg=$this->Admin_status->faq_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewfaq'));
		}
	}
	public function delete_faq($id){
		
		 $this->db->where('id',$id);
    $this->db->delete('faq_tbl');
    redirect(base_url() .'web_admin/viewfaq/'.$top_id);

	}


	public function faq_edit($id){

		$this->form_validation->set_rules('tname', 'Title', 'required');
	//	$this->form_validation->set_rules('tdigi', 'Designation', 'required');
	/*	$this->form_validation->set_rules('f_url', 'Facebook Url', 'required');
		$this->form_validation->set_rules('i_url', 'Instagram Url', 'required');
		$this->form_validation->set_rules('g_url', 'Google Url', 'required');*/
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$service_detail = array(
				'team_name'=>$this->input->post('tname'),
				'designation'=>$this->input->post('tdigi'),
				'content'=>$this->input->post('content')
/*				'facebook_link'=>$this->input->post('f_url'),
				'instagram_link'=>$this->input->post('i_url'),
				'google_link'=>$this->input->post('g_url')*/
				
				
				
				
			);	
				}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array(
						'team_name'=>$this->input->post('tname'),
				'designation'=>$this->input->post('tdigi'),
				'content'=>$this->input->post('content'),
/*				'facebook_link'=>$this->input->post('f_url'),
				'instagram_link'=>$this->input->post('i_url'),
				'google_link'=>$this->input->post('g_url'),*/
				
				'image'=>$gallery['file_name']
				
					);
						//echo '<pre>';
			        }
				  if($msg=$this->Admin_edit->testimonial_edit('faq_tbl','id',$service_detail,$id)==false)
					{
					$data['success']='Faq Updated Successfully';
				} else {
					$data['error']='Faq Updated Faild';
				}
				 	
			}
		$data['testi']=$this->Admin_edit->testimonial_edit_show('faq_tbl','id',$id);
		$data['view']='admin/faq_edit';
		$this->load->view('admin/index',$data);



	}

















public function viewleader(){

		$data['user']=$this->Admin_show->testimonial_show('leader_tbl');

		$data['view']='admin/viewleader';
		$this->load->view('admin/index',$data);
	}


public function viewteam(){

		$data['user']=$this->Admin_show->testimonial_show('team_tbl');

		$data['view']='admin/viewteam';
		$this->load->view('admin/index',$data);
	}
	public function add_leader(){

		$this->form_validation->set_rules('tname', 'Team Name', 'required');
		$this->form_validation->set_rules('tdigi', 'Designation', 'required');
/*		$this->form_validation->set_rules('f_url', 'Facebook Url', 'required');
		$this->form_validation->set_rules('i_url', 'Instagram Url', 'required');
		$this->form_validation->set_rules('g_url', 'Google Url', 'required');*/
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$array = array(
				'team_name'=>$this->input->post('tname'),
				'designation'=>$this->input->post('tdigi'),
				'content'=>$this->input->post('content'),
/*				'instagram_link'=>$this->input->post('i_url'),
				'google_link'=>$this->input->post('g_url'),*/
				
				'image'=>$gallery['file_name']
			
				);	
				$msg=$this->Admin_add->testimonial_add('leader_tbl',$array);
				if($msg==0){
		    redirect (base_url('web_admin/viewleader'));
					$data['success']='Leader Inserted Successfully';
				} else {
					$data['error']='Leader Inserted Faild';
				}
			}
		

		$data['view']='admin/add_leader';
		$this->load->view('admin/index',$data);
	}

		public function leader_status($id,$update){
		$msg=$this->Admin_status->leader_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewleader'));
		}
	}
	public function delete_leader($id){
		
		 $this->db->where('id',$id);
    $this->db->delete('leader_tbl');
    redirect(base_url() .'web_admin/viewleader/'.$top_id);

	}

	public function leader_edit($id){

		$this->form_validation->set_rules('tname', 'Team Name', 'required');
		$this->form_validation->set_rules('tdigi', 'Designation', 'required');
	/*	$this->form_validation->set_rules('f_url', 'Facebook Url', 'required');
		$this->form_validation->set_rules('i_url', 'Instagram Url', 'required');
		$this->form_validation->set_rules('g_url', 'Google Url', 'required');*/
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$service_detail = array(
				'team_name'=>$this->input->post('tname'),
				'designation'=>$this->input->post('tdigi'),
				'content'=>$this->input->post('content')
/*				'facebook_link'=>$this->input->post('f_url'),
				'instagram_link'=>$this->input->post('i_url'),
				'google_link'=>$this->input->post('g_url')*/
				
				
				
				
			);	
				}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array(
						'team_name'=>$this->input->post('tname'),
				'designation'=>$this->input->post('tdigi'),
				'content'=>$this->input->post('content'),
/*				'facebook_link'=>$this->input->post('f_url'),
				'instagram_link'=>$this->input->post('i_url'),
				'google_link'=>$this->input->post('g_url'),*/
				
				'image'=>$gallery['file_name']
				
					);
						//echo '<pre>';
			        }
				  if($msg=$this->Admin_edit->testimonial_edit('leader_tbl','id',$service_detail,$id)==false)
					{
					$data['success']='Leader Updated Successfully';
				} else {
					$data['error']='Leader Updated Faild';
				}
				 	
			}
		$data['testi']=$this->Admin_edit->testimonial_edit_show('leader_tbl','id',$id);
		$data['view']='admin/leader_edit';
		$this->load->view('admin/index',$data);



	}







	public function add_team(){

		$this->form_validation->set_rules('tname', 'Team Name', 'required');
		$this->form_validation->set_rules('tdigi', 'Designation', 'required');
	//	$this->form_validation->set_rules('f_url', 'Facebook Url', 'required');
	//	$this->form_validation->set_rules('i_url', 'Instagram Url', 'required');
//		$this->form_validation->set_rules('g_url', 'Google Url', 'required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$array = array(
				'team_name'=>$this->input->post('tname'),
				'designation'=>$this->input->post('tdigi'),
//				'facebook_link'=>$this->input->post('f_url'),
//				'instagram_link'=>$this->input->post('i_url'),
//				'google_link'=>$this->input->post('g_url'),
				
				'image'=>$gallery['file_name']
			
				);	
				$msg=$this->Admin_add->testimonial_add('team_tbl',$array);
				if($msg==0){
		            redirect (base_url('web_admin/viewteam'));
					$data['success']='Team Inserted Successfully';
				} else {
					$data['error']='Team Inserted Faild';
				}
			}
		

		$data['view']='admin/add_team';
		$this->load->view('admin/index',$data);
	}
		public function team_status($id,$update){
		$msg=$this->Admin_status->team_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewteam'));
		}
	}
	public function delete_team($id){
		
		 $this->db->where('id',$id);
    $this->db->delete('team_tbl');
    redirect(base_url() .'web_admin/viewteam/'.$top_id);

	}
	public function team_edit($id){

		$this->form_validation->set_rules('tname', 'Team Name', 'required');
		$this->form_validation->set_rules('tdigi', 'Designation', 'required');
//		$this->form_validation->set_rules('f_url', 'Facebook Url', 'required');
//		$this->form_validation->set_rules('i_url', 'Instagram Url', 'required');
//		$this->form_validation->set_rules('g_url', 'Google Url', 'required');
	    $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$service_detail = array(
				'team_name'=>$this->input->post('tname'),
				'designation'=>$this->input->post('tdigi'),
//				'facebook_link'=>$this->input->post('f_url'),
//				'instagram_link'=>$this->input->post('i_url'),
//				'google_link'=>$this->input->post('g_url')
				
				
				
				
			);	
				}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array(
						'team_name'=>$this->input->post('tname'),
				'designation'=>$this->input->post('tdigi'),
//				'facebook_link'=>$this->input->post('f_url'),
//				'instagram_link'=>$this->input->post('i_url'),
//				'google_link'=>$this->input->post('g_url'),
				
				'image'=>$gallery['file_name']
				
					);
						//echo '<pre>';
			        }
				  if($msg=$this->Admin_edit->testimonial_edit('team_tbl','id',$service_detail,$id)==false)
					{
					$data['success']='Team Updated Successfully';
				} else {
					$data['error']='Team Updated Faild';
				}
				 	
			}
		$data['testi']=$this->Admin_edit->testimonial_edit_show('team_tbl','id',$id);
		$data['view']='admin/team_edit';
		$this->load->view('admin/index',$data);



	}

/* -------------------------------------------- testimonial -------------------------------------- */


/*-------------------------------------------------------- facility ----------------------------------------------*/



	public function add_facility($id){

	
		//$data['usersp']=$this->Admin_show->get_parameter('smenu_tbl');	
		//$data['roomservice']=$this->Admin_show->show_rservice('tbl_roomservice');
		$this->form_validation->set_rules('facility','facilty','required');
			$this->form_validation->set_rules('facility_code','Code','required');
			//$this->form_validation->set_rules('content','Content','required');
		//$this->form_validation->set_rules('sub','Sub Parameter','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

			

				$array = array(
				'facility' =>$this->input->post('facility'),
				'code'=>$this->input->post('facility_code'),
				'content' =>$this->input->post('content'),
				'home_id' =>$this->input->post('home_id')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('facility_tbl',$array);
				if($msg==0) {
					$data['success']=' Facility Added Successfully';
				} else {
					$data['error']='Facility Added Faild';
				}
			}

$data['facil']=$this->Admin_show->show_parame('facility_tbl','home_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('home_table','id',$id);
		

		$data['view']='admin/add_facility';
		$this->load->view('admin/index',$data);

	}




	public function delete_facility($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('facility_tbl');
    redirect(base_url() .'web_admin/add_facility/'.$package_id);

		

	}
	public function facility_show($package_id,$id){


		$this->form_validation->set_rules('facility_code','Code','required');
			$this->form_validation->set_rules('content','Content','required');
			$this->form_validation->set_rules('homek_id');
		//$this->form_validation->set_rules('facility','facility','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


				
			
				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array('home_id' =>$this->input->post('home_id'),
				'facility' =>$this->input->post('facility'),
				'code'=>$this->input->post('facility_code'),
				'content' =>$this->input->post('content')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);

			
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('facility_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['facility1_show']=$this->Admin_show->edit_show_para('facility_tbl','id',$id);

		$data['view']='admin/facility_show';
		$this->load->view('admin/index',$data);





	}

	/*----------------------------------------- end add Facility ---------------------------------- */


/* ---------------------------------------------- view star -------------------------------------- */

public function viewstar(){

		$data['user']=$this->Admin_show->slide_show('star_tbl');	

			$data['view']='admin/viewstar';
			$this->load->view('admin/index',$data);
		}

		public function add_star(){

			$this->form_validation->set_rules('star_name','Star Name','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('star_name');
						$detail = array
					(
						
						'star'=>$this->input->post('star_name'),
					

					//'rel_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('star_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Star Added Successfully !';
					}
					else
					{
						$data['error']   = 'Star Added Faild !';
					}
			
			}

			$data['view']='admin/add_star';
			$this->load->view('admin/index',$data);
		}
		public function star_statuse($id,$update){
			$msg=$this->Admin_status->star_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewstar'));
		}

		}
		public function delete_star($id){

			 $this->db->where('id',$id);
    $this->db->delete('star_tbl');
    redirect(base_url() .'web_admin/viewstar/'.$id);


		}
		public function edit_star($id){

				$this->form_validation->set_rules('star_name','Religion Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				//$title=$this->input->post('star_name');
					$detail = array
					(
						
					'star'=>$this->input->post('star_name'),
						
					//'rel_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('star_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Star Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Star Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('star_tbl','id',$id);



		$data['view']='admin/edit_star';
		$this->load->view('admin/index',$data);

		}



/* ---------------------------------------------- view padam -------------------------------------- */

public function viewpadam(){

		$data['user']=$this->Admin_show->slide_show('padam_tbl');	

			$data['view']='admin/viewpadam';
			$this->load->view('admin/index',$data);
		}

		public function add_padam(){

			$this->form_validation->set_rules('padam_name','Star Name','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
						//	$title=$this->input->post('star_name');
						$detail = array
					(
						
						'padam'=>$this->input->post('padam_name'),
					

					//'rel_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('padam_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Padam Added Successfully !';
					}
					else
					{
						$data['error']   = 'Padam Added Faild !';
					}
			
			}

			$data['view']='admin/add_padam';
			$this->load->view('admin/index',$data);
		}
		public function padam_statuse($id,$update){
			$msg=$this->Admin_status->padam_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewpadam'));
		}

		}
		public function delete_padam($id){

			 $this->db->where('id',$id);
    $this->db->delete('padam_tbl');
    redirect(base_url() .'web_admin/viewpadam/'.$id);


		}
		public function edit_padam($id){

				$this->form_validation->set_rules('padam_name','padam Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				//$title=$this->input->post('star_name');
					$detail = array
					(
						
					'padam'=>$this->input->post('padam_name'),
						
					//'rel_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('padam_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'padam Updated Successfully !';
					}
					else
					{
						$data['error']   = 'padam Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('padam_tbl','id',$id);



		$data['view']='admin/edit_padam';
		$this->load->view('admin/index',$data);

		}

/* ----------------------------------------------- view Padam-----------------------------------*/

/* ----------------------------------------------- view Track-----------------------------------*/


public function viewtrack(){

			$data['package1']=$this->Admin_show->slide_show('track_tbl');

			$data['user']=$this->Admin_show->slide_show('registration');	
			$data['product']=$this->Admin_show->slide_show('product_tbl');	
			$data['view']='admin/viewtrack';
		$this->load->view('admin/index',$data);

		}

		public function delete_track($id){

				 $this->db->where('id',$id);
    $this->db->delete('track_tbl');
    redirect(base_url() .'web_admin/viewtrack/'.$id);


		}

		/* ----------------------------------------------- view Track-----------------------------------*/

		/* ----------------------------------------------- view Track-----------------------------------*/


public function viewtrackcashback(){

			$data['package1']=$this->Admin_show->slide_show('trackcashback_tbl');

			$data['user']=$this->Admin_show->slide_show('registration');	
			$data['product']=$this->Admin_show->slide_show('cashback_product_tbl');	
			$data['view']='admin/viewtrackcashback';
		$this->load->view('admin/index',$data);

		}

		public function delete_trackcashback($id){

				 $this->db->where('id',$id);
    $this->db->delete('trackcashback_tbl');
    redirect(base_url() .'web_admin/viewtrackcashback/'.$id);


		}

		/* ----------------------------------------------- view Track-----------------------------------*/


			/* ----------------------------------------------- view coupan Track-----------------------------------*/


public function viewtrackcoupan(){

			$data['package1']=$this->Admin_show->slide_show('trackcoupan_tbl');

			$data['user']=$this->Admin_show->slide_show('registration');	
			$data['product']=$this->Admin_show->slide_show('topcoupan_tbl');	
			$data['view']='admin/viewtrackcoupan';
		$this->load->view('admin/index',$data);

		}

		public function delete_trackcoupan($id){

				 $this->db->where('id',$id);
    $this->db->delete('trackcoupan_tbl');
    redirect(base_url() .'web_admin/viewtrackcoupan/'.$id);


		}

		/* ----------------------------------------------- view coupan Track-----------------------------------*/

/* ----------------------------------------------- view quick link -----------------------------------*/


public function viewquicklink(){

		$data['user']=$this->Admin_show->slide_show('quicklink_tbl');	

			$data['view']='admin/viewquicklink';
			$this->load->view('admin/index',$data);
		}

		public function add_quick(){

			$this->form_validation->set_rules('quick_name','Quick Name','required');
			$this->form_validation->set_rules('quick_url','Quick Url','required');
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							//$title=$this->input->post('quick_name');
						$detail = array
					(
						
						'quick_name'=>$this->input->post('quick_name'),
							'quick_url'=>$this->input->post('quick_url'),
					

					//'rel_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('quicklink_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Quick Link Added Successfully !';
					}
					else
					{
						$data['error']   = 'Quick Link Added Faild !';
					}
			
			}

			$data['view']='admin/add_quick';
			$this->load->view('admin/index',$data);
		}
		public function quicklink_statuse($id,$update){
			$msg=$this->Admin_status->quicklink_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewquicklink'));
		}

		}
		public function delete_quick($id){

			 $this->db->where('id',$id);
    $this->db->delete('quicklink_tbl');
    redirect(base_url() .'web_admin/viewquicklink/'.$id);


		}
		public function edit_quick($id){

				$this->form_validation->set_rules('quick_name','Quick Name','required');
					$this->form_validation->set_rules('quick_url','Quick Url','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				//$title=$this->input->post('rel_name');
					$detail = array
					(
						
					'quick_name'=>$this->input->post('quick_name'),
					'quick_url'=>$this->input->post('quick_url'),
						
					//'rel_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('quicklink_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Quick Link Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Quick Link Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('quicklink_tbl','id',$id);



		$data['view']='admin/edit_quick';
		$this->load->view('admin/index',$data);

		}

		/* ------------------------------------ end quick link --------------------------------*/



/* zodic */

public function viewzodiac(){

		$data['user']=$this->Admin_show->slide_show('zodiac');	

			$data['view']='admin/viewzodiac';
			$this->load->view('admin/index',$data);
		}

		public function add_zodiac(){

			$this->form_validation->set_rules('zodiac_name','Zodiac Name','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('zodiac_name');
						$detail = array
					(
						
						'zodiac'=>$this->input->post('zodiac_name'),
					

					'zodiac_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('zodiac',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'zodiac Added Successfully !';
					}
					else
					{
						$data['error']   = 'zodiac Updated Faild !';
					}
			
			}

			$data['view']='admin/add_zodiac';
			$this->load->view('admin/index',$data);
		}
		public function zodiac_statuse($id,$update){
			$msg=$this->Admin_status->zodiac_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewzodiac'));
		}

		}
		public function delete_zodiac($id){

			 $this->db->where('id',$id);
    $this->db->delete('zodiac');
    redirect(base_url() .'web_admin/viewzodiac/'.$id);


		}
		public function edit_zodiac($id){

				$this->form_validation->set_rules('zodiac_name','Zodiac Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('zodiac_name');
					$detail = array
					(
						
					'zodiac'=>$this->input->post('zodiac_name'),
						
					'zodiac_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('zodiac','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'zodiac Updated Successfully !';
					}
					else
					{
						$data['error']   = 'zodiac Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('zodiac','id',$id);



		$data['view']='admin/edit_zodiac';
		$this->load->view('admin/index',$data);

		}

		/* end zodic */
public function viewholiday_category(){

		$data['user']=$this->Admin_show->slide_show('holiday_type_tbl');	

			$data['view']='admin/viewholiday_category';
			$this->load->view('admin/index',$data);
		}



	public function add_holidaycategory(){

			$this->form_validation->set_rules('cast_cat_name','Package Holiday Category Name','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


						$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
			    $this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				//$title=$this->input->post('tname');





							$title=$this->input->post('cast_cat_name');
						$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),
						'title'=>$this->input->post('tname'),
					//	'about_tour'=>$this->input->post('about_tour'),
					//	'help_support'=>$this->input->post('help_support'),
						'description'=>$this->input->post('tcontent'),
					//	'hotel_content'=>$this->input->post('hhcontent'),
						'image'=>$gallery['file_name'],

					

					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('holiday_type_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Package Holiday Category Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Package Holiday Category Updated Faild !';
					}
			
			}

			$data['view']='admin/add_holidaycategory';
			$this->load->view('admin/index',$data);
		}

			public function edit_holiday($id){

				$this->form_validation->set_rules('cast_cat_name','Package Holiday Category Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

					$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				$title=$this->input->post('cast_cat_name');			

                if($config['file_name']==""){
			  
				$this->upload->do_upload('file');
			
				$gallery = $this->upload->data();
					$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),

						'title'=>$this->input->post('tname'),
				//	'about_tour'=>$this->input->post('about_tour'),
				//	'help_support'=>$this->input->post('help_support'),
					'description'=>$this->input->post('tcontent'),
				//	'hotel_content'=>$this->input->post('hhcontent'),
				//	'image'=>$gallery['file_name'],
						
					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
				} else {

						$title=$this->input->post('cast_cat_name');			

					$this->upload->do_upload('file');
			
				$gallery = $this->upload->data();

					$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),

						'title'=>$this->input->post('tname'),
				//	'about_tour'=>$this->input->post('about_tour'),
				//	'help_support'=>$this->input->post('help_support'),
					'description'=>$this->input->post('tcontent'),
				//	'hotel_content'=>$this->input->post('hhcontent'),
					'image'=>$gallery['file_name'],
						
					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);



				}
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('holiday_type_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Package Holiday Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Package Holiday Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('holiday_type_tbl','id',$id);



		$data['view']='admin/edit_holiday';
		$this->load->view('admin/index',$data);

		}

	public function holiday_cat_statuse($id,$update){
			$msg=$this->Admin_status->holiday_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewholiday_category'));
		}

		}


			public function delete_holiday($id){

			 $this->db->where('id',$id);
    $this->db->delete('holiday_type_tbl');
    redirect(base_url() .'web_admin/viewholiday_category/'.$id);


		}


public function viewtoutype_category(){

		$data['user']=$this->Admin_show->slide_show('tour_type_tbl');	

			$data['view']='admin/viewtoutype_category';
			$this->load->view('admin/index',$data);
		}


	public function type_cat_statuse($id,$update){
			$msg=$this->Admin_status->type_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewtoutype_category'));
		}

		}


			public function delete_type($id){

			 $this->db->where('id',$id);
    $this->db->delete('tour_type_tbl');
    redirect(base_url() .'web_admin/viewtoutype_category/'.$id);


		}

		
			public function edit_type($id){

				$this->form_validation->set_rules('cast_cat_name','Package Type Category Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

					$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				$title=$this->input->post('cast_cat_name');			

                if($config['file_name']==""){
			  
				$this->upload->do_upload('file');
			
				$gallery = $this->upload->data();
					$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),

						'title'=>$this->input->post('tname'),
					'about_tour'=>$this->input->post('about_tour'),
				//	'help_support'=>$this->input->post('help_support'),
					'description'=>$this->input->post('tcontent'),
				//	'hotel_content'=>$this->input->post('hhcontent'),
				//	'image'=>$gallery['file_name'],
						
					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
				} else {

						$title=$this->input->post('cast_cat_name');			

					$this->upload->do_upload('file');
			
				$gallery = $this->upload->data();

					$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),

						'title'=>$this->input->post('tname'),
					'about_tour'=>$this->input->post('about_tour'),
				//	'help_support'=>$this->input->post('help_support'),
					'description'=>$this->input->post('tcontent'),
				//	'hotel_content'=>$this->input->post('hhcontent'),
					'image'=>$gallery['file_name'],
						
					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);



				}
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('tour_type_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Package Type Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Package Type Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('tour_type_tbl','id',$id);



		$data['view']='admin/edit_type';
		$this->load->view('admin/index',$data);

		}



	public function add_typecategory(){

			$this->form_validation->set_rules('cast_cat_name','Package Type Category Name','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


						$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
			    $this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				//$title=$this->input->post('tname');





							$title=$this->input->post('cast_cat_name');
						$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),
						'title'=>$this->input->post('tname'),
						'about_tour'=>$this->input->post('about_tour'),
					//	'help_support'=>$this->input->post('help_support'),
						'description'=>$this->input->post('tcontent'),
					//	'hotel_content'=>$this->input->post('hhcontent'),
						'image'=>$gallery['file_name'],

					

					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('tour_type_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Package Type Category Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Package Type Category Updated Faild !';
					}
			
			}

			$data['view']='admin/add_typecategory';
			$this->load->view('admin/index',$data);
		}


public function viewhotel_category(){

		$data['user']=$this->Admin_show->slide_show('hotel_category_tbl');	

			$data['view']='admin/viewhotel_category';
			$this->load->view('admin/index',$data);
		}

public function add_hotelcategory(){

			$this->form_validation->set_rules('hotel_category','Hotel Category Name','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			


					$title=$this->input->post('hotel_category');
							
						$detail = array
					(
						
						'hotel_category'=>$this->input->post('hotel_category'),


					'slug'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
					
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('hotel_category_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Hotel Category Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Hotel Category Updated Faild !';
					}
			
			}

			$data['view']='admin/add_hotelcategory';
			$this->load->view('admin/index',$data);
		}

		public function delete_hotel($id){

			 $this->db->where('id',$id);
    $this->db->delete('hotel_category_tbl');
    redirect(base_url() .'web_admin/viewhotel_category/'.$id);


		}


			public function edit_hotel($id){

				$this->form_validation->set_rules('hotel_category','Hotel Category Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

					$title=$this->input->post('hotel_category');
					$detail = array
					(
						
					'hotel_category'=>$this->input->post('hotel_category'),

'slug'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))

					
				);
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('hotel_category_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Hotel Category Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Hotel Category Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('hotel_category_tbl','id',$id);



		$data['view']='admin/edit_hotel';
		$this->load->view('admin/index',$data);

		}


		public function viewgallery_category(){

		$data['user']=$this->Admin_show->slide_show('gallery_cat_tbl');	

			$data['view']='admin/viewgallery_category';
			$this->load->view('admin/index',$data);
		}

		public function add_gallerycategory(){

			$this->form_validation->set_rules('cast_cat_name','Blog Category Name','required');
		
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


						$title=$this->input->post('cast_cat_name');
						$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),
					
				);
						
							  $msg=$this->Admin_add->alearady_exitquery_insert('gallery_cat_tbl',['cast_cat_name'=>$title],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Gallery Category  inserted successfully.';
					} else {
					$data['error']= 'Gallery Category inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This  Gallery Category already exist.';
				}
				
				
					/*$msg=$this->Admin_add->logo_details('gallery_cat_tbl',$detail);
						if($msg==0)
					{
						$data['success'] = 'Gallery Category Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Gallery Category Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_gallerycategory';
			$this->load->view('admin/index',$data);
		}

		public function gallery_cat_statuse($id,$update){
			$msg=$this->Admin_status->gallerycat_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewgallery_category'));
		}

		}

		public function delete_gallerycat($id){

			 $this->db->where('id',$id);
    $this->db->delete('gallery_cat_tbl');
    redirect(base_url() .'web_admin/viewgallery_category/'.$id);


		}
		
public function edit_gallerycat($id){

				$this->form_validation->set_rules('cast_cat_name','Blog Category Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				
				$title=$this->input->post('cast_cat_name');			

               	$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),

				
				);
					if($msg=$this->Admin_edit->slide_edetails('gallery_cat_tbl','id',$detail,$id)==false)
				
					{
						$data['success'] = 'Gallery Category Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Gallery Category Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('gallery_cat_tbl','id',$id);

		$data['view']='admin/edit_gallerycat';
		$this->load->view('admin/index',$data);

		}


		public function viewblog_categorytag(){

		$data['user']=$this->Admin_show->slide_show('blog_cattag_tbl');	

			$data['view']='admin/viewblog_categorytag';
			$this->load->view('admin/index',$data);
		}

		public function add_blogcategorytag(){

			$this->form_validation->set_rules('cast_cat_name','Blog Tag Name','required');
		
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


						
						$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),
					
				);
						
					$msg=$this->Admin_add->logo_details('blog_cattag_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Blog Tag Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Blog Tag Updated Faild !';
					}
			
			}

			$data['view']='admin/add_blogcategorytag';
			$this->load->view('admin/index',$data);
		}


		public function blog_cattag_statuse($id,$update){
			$msg=$this->Admin_status->bcattag_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewblog_categorytag'));
		}

		}
		public function delete_blogcattag($id){

			 $this->db->where('id',$id);
    $this->db->delete('blog_cattag_tbl');
    redirect(base_url() .'web_admin/viewblog_categorytag/'.$id);


		}


	public function edit_blogcattag($id){

				$this->form_validation->set_rules('cast_cat_name','Blog Tag Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				
				$title=$this->input->post('cast_cat_name');			

               	$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),

				
				);
					if($msg=$this->Admin_edit->slide_edetails('blog_cattag_tbl','id',$detail,$id)==false)
				
					{
						$data['success'] = 'Blog Tag Updated Successfully !';
					}
					else
					{
						$data['error']   = 'BLog Tag Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('blog_cattag_tbl','id',$id);

		$data['view']='admin/edit_blogcattag';
		$this->load->view('admin/index',$data);

		}











		
		public function viewblog_category(){

		$data['user']=$this->Admin_show->slide_show('blog_cat_tbl');	

			$data['view']='admin/viewblog_category';
			$this->load->view('admin/index',$data);
		}


public function add_blogcategory(){

			$this->form_validation->set_rules('cast_cat_name','Blog Category Name','required');
		
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


						$title=$this->input->post('cast_cat_name');
						$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),
					
				);
						
			
			  $msg=$this->Admin_add->alearady_exitquery_insert('blog_cat_tbl',['cast_cat_name'=>$title],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Blog Category  inserted successfully.';
					} else {
					$data['error']= 'Blog Category inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This  Blog Category already exist.';
				}
			
			
			
			/*		$msg=$this->Admin_add->logo_details('blog_cat_tbl',$detail);
			
					if($msg==0)
					{
						$data['success'] = 'Blog Category Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Blog Category Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_blogcategory';
			$this->load->view('admin/index',$data);
		}


		public function blog_cat_statuse($id,$update){
			$msg=$this->Admin_status->bcat_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewblog_category'));
		}

		}
		public function delete_blogcat($id){

			 $this->db->where('id',$id);
    $this->db->delete('blog_cat_tbl');
    redirect(base_url() .'web_admin/viewblog_category/'.$id);


		}
		
	public function edit_blogcat($id){

				$this->form_validation->set_rules('cast_cat_name','Blog Category Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				
				$title=$this->input->post('cast_cat_name');			

               	$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),

				
				);
					if($msg=$this->Admin_edit->slide_edetails('blog_cat_tbl','id',$detail,$id)==false)
				
					{
						$data['success'] = 'Blog Category Updated Successfully !';
					}
					else
					{
						$data['error']   = 'BLog Category Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('blog_cat_tbl','id',$id);

		$data['view']='admin/edit_blogcat';
		$this->load->view('admin/index',$data);

		}

public function viewcf_category(){

		$data['user']=$this->Admin_show->slide_show('cf_cat_tbl');	

			$data['view']='admin/viewcf_category';
			$this->load->view('admin/index',$data);
		}

		public function add_cfcategory(){

			$this->form_validation->set_rules('cast_cat_name','Configuration','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

                    $string=$this->input->post('cast_cat_name');
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					
            $msg=$this->Admin_add->alearady_exitquery_insert('cf_cat_tbl',['cast_cat_name'=>$string],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Configuration  inserted successfully.';
					} else {
					$data['error']= 'Configuration inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Configuration already exist.';
				}

					
					
					/*$msg=$this->Admin_add->logo_details('cf_cat_tbl',$detail);
							if($msg==0)
					{
						$data['success'] = 'Configuration Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Configuration Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_cfcategory';
			$this->load->view('admin/index',$data);
		}

		public function cf_cat_statuse($id,$update){
			$msg=$this->Admin_status->cf_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewcf_category'));
		}

		}

		public function delete_cf($id){

			 $this->db->where('id',$id);
    $this->db->delete('cf_cat_tbl');
    redirect(base_url() .'web_admin/viewcf_category/'.$id);
		}

public function edit_cf($id){

		 $this->form_validation->set_rules('cast_cat_name','Configuration','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('cf_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'Configuration Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Configuration Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('cf_cat_tbl','id',$id);
		$data['view']='admin/edit_cf';
		$this->load->view('admin/index',$data);

		}


public function viewla_category(){

		$data['user']=$this->Admin_show->slide_show('la_cat_tbl');	

			$data['view']='admin/viewla_category';
			$this->load->view('admin/index',$data);
		}

	public function add_lacategory(){

			$this->form_validation->set_rules('cast_cat_name','Lounge Size','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {



                    $string=$this->input->post('cast_cat_name');
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					
					      $msg=$this->Admin_add->alearady_exitquery_insert('la_cat_tbl',['cast_cat_name'=>$string],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Lounge  inserted successfully.';
					} else {
					$data['error']= 'Lounge inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Lounge already exist.';
				}
					
					/*$msg=$this->Admin_add->logo_details('la_cat_tbl',$detail);
							if($msg==0)
					{
						$data['success'] = 'Lounge Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Lounge Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_lacategory';
			$this->load->view('admin/index',$data);
		}

public function la_cat_statuse($id,$update){
			$msg=$this->Admin_status->la_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewla_category'));
		}

		}

		public function delete_la($id){

			 $this->db->where('id',$id);
    $this->db->delete('la_cat_tbl');
    redirect(base_url() .'web_admin/viewla_category/'.$id);
		}

		public function edit_la($id){

		 $this->form_validation->set_rules('cast_cat_name','Lounge Size','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('la_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'Lounge Size Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Lounge Size Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('la_cat_tbl','id',$id);
		$data['view']='admin/edit_la';
		$this->load->view('admin/index',$data);

		}














public function viewbr_category(){

		$data['user']=$this->Admin_show->slide_show('br_cat_tbl');	

			$data['view']='admin/viewbr_category';
			$this->load->view('admin/index',$data);
		}

	public function add_brcategory(){

			$this->form_validation->set_rules('cast_cat_name','Bedroom Size','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
                       $string=$this->input->post('cast_cat_name');
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
		            $msg=$this->Admin_add->alearady_exitquery_insert('br_cat_tbl',['cast_cat_name'=>$string],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Bedrooms  inserted successfully.';
					} else {
					$data['error']= 'Bedrooms inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Bedrooms already exist.';
				}

		
		
		/*			$msg=$this->Admin_add->logo_details('br_cat_tbl',$detail);
					if($msg==0)
					{
						$data['success'] = 'Bedrooms Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Bedrooms Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_brcategory';
			$this->load->view('admin/index',$data);
		}

public function br_cat_statuse($id,$update){
			$msg=$this->Admin_status->br_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewbr_category'));
		}

		}

		public function delete_br($id){

			 $this->db->where('id',$id);
    $this->db->delete('br_cat_tbl');
    redirect(base_url() .'web_admin/viewbr_category/'.$id);
		}

		public function edit_br($id){

		 $this->form_validation->set_rules('cast_cat_name','Bedroom Size','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('br_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'Bedroom Size Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Bedroom Size Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('br_cat_tbl','id',$id);
		$data['view']='admin/edit_br';
		$this->load->view('admin/index',$data);

		}











public function viewpp2_category(){

		$data['user']=$this->Admin_show->slide_show('pp2_cat_tbl');	

			$data['view']='admin/viewpp2_category';
			$this->load->view('admin/index',$data);
		}

	public function add_pp2category(){

			$this->form_validation->set_rules('cast_cat_name','Price','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
                    
                    $title=$this->input->post('cast_cat_name');
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
                
                	$msg=$this->Admin_add->alearady_exitquery_insert('pp2_cat_tbl',['cast_cat_name'=>$title],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Price inserted successfully.';
					} else {
					$data['error']= 'Price inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Price already exist.';
				}


/*					$msg=$this->Admin_add->logo_details('pp2_cat_tbl',$detail);

					if($msg==0)
					{
						$data['success'] = 'Price Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Price Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_pp2category';
			$this->load->view('admin/index',$data);
		}

		public function pp2_cat_statuse($id,$update){
			$msg=$this->Admin_status->pp2_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewpp2_category'));
		}

		}

		public function delete_pp2($id){

			 $this->db->where('id',$id);
    $this->db->delete('pp2_cat_tbl');
    redirect(base_url() .'web_admin/viewpp2_category/'.$id);
		}

		public function edit_pp2($id){

		 $this->form_validation->set_rules('cast_cat_name','Price','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('pp2_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'Price Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Price Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('pp2_cat_tbl','id',$id);
		$data['view']='admin/edit_pp2';
		$this->load->view('admin/index',$data);

		}












		public function viewpp_category(){

		$data['user']=$this->Admin_show->slide_show('pp_cat_tbl');	

			$data['view']='admin/viewpp_category';
			$this->load->view('admin/index',$data);
		}

			public function add_ppcategory(){

			$this->form_validation->set_rules('cast_cat_name','Size','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
                    $title=$this->input->post('cast_cat_name');
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
			
			    	$msg=$this->Admin_add->alearady_exitquery_insert('pp_cat_tbl',['cast_cat_name'=>$title],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Size inserted successfully.';
					} else {
					$data['error']= 'Size inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Size already exist.';
				}
			
			
			/*		$msg=$this->Admin_add->logo_details('pp_cat_tbl',$detail);
			
					if($msg==0)
					{
						$data['success'] = 'Size Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Size Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_ppcategory';
			$this->load->view('admin/index',$data);
		}

		public function pp_cat_statuse($id,$update){
			$msg=$this->Admin_status->pp_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewpp_category'));
		}

		}

		public function delete_pp($id){

			 $this->db->where('id',$id);
    $this->db->delete('pp_cat_tbl');
    redirect(base_url() .'web_admin/viewpp_category/'.$id);
		}


public function edit_pp($id){

		 $this->form_validation->set_rules('cast_cat_name','Unit type','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('pp_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'Size Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Size Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('pp_cat_tbl','id',$id);
		$data['view']='admin/edit_pp';
		$this->load->view('admin/index',$data);

		}
















	    public function viewut_category(){

		$data['user']=$this->Admin_show->slide_show('ut_cat_tbl');	

			$data['view']='admin/viewut_category';
			$this->load->view('admin/index',$data);
		}


			public function add_utcategory(){

			$this->form_validation->set_rules('cast_cat_name','Unit Type','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

                    $string=$this->input->post('cast_cat_name');
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
    
            $msg=$this->Admin_add->alearady_exitquery_insert('ut_cat_tbl',['cast_cat_name'=>$string],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Unit Type  inserted successfully.';
					} else {
					$data['error']= 'Unit Type inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Unit Type already exist.';
				}




/*					$msg=$this->Admin_add->logo_details('ut_cat_tbl',$detail);

					if($msg==0)
					{
						$data['success'] = 'Unit Type Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Unit Type Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_utcategory';
			$this->load->view('admin/index',$data);
		}

		public function ut_cat_statuse($id,$update){
			$msg=$this->Admin_status->ut_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewut_category'));
		}

		}

		public function delete_ut($id){

			 $this->db->where('id',$id);
    $this->db->delete('ut_cat_tbl');
    redirect(base_url() .'web_admin/viewut_category/'.$id);


		}

public function edit_ut($id){

		 $this->form_validation->set_rules('cast_cat_name','Unit type','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('ut_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'Unit Type Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Unit Type Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('ut_cat_tbl','id',$id);
		$data['view']='admin/edit_ut';
		$this->load->view('admin/index',$data);

		}


















public function viewpo_category(){

		$data['user']=$this->Admin_show->slide_show('po_cat_tbl');	

			$data['view']='admin/viewpo_category';
			$this->load->view('admin/index',$data);
		}

	public function add_pocategory(){

			$this->form_validation->set_rules('cast_cat_name','Possesion on','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
                    
                    $string=$this->input->post('cast_cat_name');
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
            $msg=$this->Admin_add->alearady_exitquery_insert('po_cat_tbl',['cast_cat_name'=>$string],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Possesion on  inserted successfully.';
					} else {
					$data['error']= 'Possesion on inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Possesion on already exist.';
				}



/*					$msg=$this->Admin_add->logo_details('po_cat_tbl',$detail);

					if($msg==0)
					{
						$data['success'] = 'Possesion on Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Possesion on Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_pocategory';
			$this->load->view('admin/index',$data);
		}


		public function po_cat_statuse($id,$update){
			$msg=$this->Admin_status->po_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewpo_category'));
		}

		}

		public function delete_po($id){

			 $this->db->where('id',$id);
    $this->db->delete('po_cat_tbl');
    redirect(base_url() .'web_admin/viewpo_category/'.$id);


		}

public function edit_po($id){

		 $this->form_validation->set_rules('cast_cat_name','Possession On','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('po_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'Possession On Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Possession On Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('po_cat_tbl','id',$id);
		$data['view']='admin/edit_po';
		$this->load->view('admin/index',$data);

		}











public function viewpd2_category(){

		$data['user']=$this->Admin_show->slide_show('pd_cat_tbl');	

			$data['view']='admin/viewpd2_category';
			$this->load->view('admin/index',$data);
		}

	public function add_pdcategory(){

			$this->form_validation->set_rules('cast_cat_name','Project Detail','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
                    $string=$this->input->post('cast_cat_name');
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
			
				$msg=$this->Admin_add->alearady_exitquery_insert('pd_cat_tbl',['cast_cat_name'=>$string],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Project Detail inserted successfully.';
					} else {
					$data['error']= 'Project Detail unsuccessfully.';
				}
				} else {
				$data['error']= 'This Project Detail already exist.';
				}
			
			
			/*		$msg=$this->Admin_add->logo_details('pd_cat_tbl',$detail);
						if($msg==0)
					{
						$data['success'] = 'Project Detail Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Project Detail Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_pdcategory';
			$this->load->view('admin/index',$data);
		}


		public function pd_cat_statuse($id,$update){
			$msg=$this->Admin_status->pd_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewpd2_category'));
		}

		}

		public function delete_pd($id){

			 $this->db->where('id',$id);
    $this->db->delete('pd_cat_tbl');
    redirect(base_url() .'web_admin/viewpd2_category/'.$id);


		}

public function edit_pd($id){

		 $this->form_validation->set_rules('cast_cat_name','Project Status','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('pd_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'Project Detail Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Project Detail Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('pd_cat_tbl','id',$id);
		$data['view']='admin/edit_pd';
		$this->load->view('admin/index',$data);

		}











public function viewptype_category(){

		$data['user']=$this->Admin_show->slide_show('ptype_cat_tbl');	

			$data['view']='admin/viewptype_category';
			$this->load->view('admin/index',$data);
		}


public function viewpstatus_category(){

		$data['user']=$this->Admin_show->slide_show('pstatus_cat_tbl');	

			$data['view']='admin/viewpstatus_category';
			$this->load->view('admin/index',$data);
		}




public function viewsq_category(){

		$data['user']=$this->Admin_show->slide_show('sq_cat_tbl');	

			$data['view']='admin/viewsq_category';
			$this->load->view('admin/index',$data);
		}

	public function add_ptypecategory(){

			$this->form_validation->set_rules('cast_cat_name','Property Type','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
                    $string=$this->input->post('cast_cat_name');	
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					/*$msg=$this->Admin_add->logo_details('ptype_cat_tbl',$detail);
				
					if($msg==0)
					{
						$data['success'] = 'Property Type Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Property Type Updated Faild !';
					}*/
					
					
					
					$msg=$this->Admin_add->alearady_exitquery_insert('ptype_cat_tbl',['cast_cat_name'=>$string],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Category inserted successfully.';
					} else {
					$data['error']= 'Category inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Property Type already exist.';
				}
					
					
					
					
					
					
					
					
			
			}

			$data['view']='admin/add_ptypecategory';
			$this->load->view('admin/index',$data);
		}


		public function ptype_cat_statuse($id,$update){
			$msg=$this->Admin_status->ptype_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewptype_category'));
		}

		}

		public function delete_ptype($id){

			 $this->db->where('id',$id);
    $this->db->delete('ptype_cat_tbl');
    redirect(base_url() .'web_admin/viewptype_category/'.$id);


		}

public function edit_ptype($id){

		 $this->form_validation->set_rules('cast_cat_name','Project Status','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('ptype_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'Property Type Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Property Type Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('ptype_cat_tbl','id',$id);
		$data['view']='admin/edit_ptype';
		$this->load->view('admin/index',$data);

		}



	public function add_pstatuscategory(){

			$this->form_validation->set_rules('cast_cat_name','Project Status','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
                    $string=$this->input->post('cast_cat_name');
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
		
		            $msg=$this->Admin_add->alearady_exitquery_insert('pstatus_cat_tbl',['cast_cat_name'=>$string],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Project Status  inserted successfully.';
					} else {
					$data['error']= 'Project Status inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Project Status already exist.';
				}

		
		
		/*			$msg=$this->Admin_add->logo_details('pstatus_cat_tbl',$detail);
					if($msg==0)
					{
						$data['success'] = 'Project Status Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Project Status Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_pstatuscategory';
			$this->load->view('admin/index',$data);
		}

		public function pstatus_cat_statuse($id,$update){
			$msg=$this->Admin_status->pstatus_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewpstatus_category'));
		}

		}

		public function delete_pstatus($id){

			 $this->db->where('id',$id);
    $this->db->delete('pstatus_cat_tbl');
    redirect(base_url() .'web_admin/viewpstatus_category/'.$id);


		}

public function edit_pstatus($id){

		 $this->form_validation->set_rules('cast_cat_name','Project Status','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('pstatus_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'Project Status Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Project Status Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('pstatus_cat_tbl','id',$id);
		$data['view']='admin/edit_pstatus';
		$this->load->view('admin/index',$data);

		}










		public function add_sqcategory(){

			$this->form_validation->set_rules('cast_cat_name','BHK Name','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
                    $string=$this->input->post('cast_cat_name');

					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
				
				
					$msg=$this->Admin_add->alearady_exitquery_insert('sq_cat_tbl',['cast_cat_name'=>$string],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Square ft.  inserted successfully.';
					} else {
					$data['error']= 'Square ft. inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Square ft. already exist.';
				}
					
				
					/*$msg=$this->Admin_add->logo_details('sq_cat_tbl',$detail);
							if($msg==0)
					{
						$data['success'] = 'Square ft. Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Square ft. Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_sqcategory';
			$this->load->view('admin/index',$data);
		}

public function sq_cat_statuse($id,$update){
			$msg=$this->Admin_status->sq_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewsq_category'));
		}

		}

public function delete_sq($id){


			 $this->db->where('ids',$id);
    $this->db->delete('sq_cat_tbl');
    redirect(base_url() .'web_admin/viewsq_category/'.$id);


		}

public function edit_sq($id){

		 $this->form_validation->set_rules('cast_cat_name','Square ft.','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('sq_cat_tbl','ids',$detail,$id)==false)
			
					{
						$data['success'] = 'Square ft. Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Square ft. Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('sq_cat_tbl','ids',$id);
		$data['view']='admin/edit_sq';
		$this->load->view('admin/index',$data);

		}




public function viewcontact_category(){

		$data['user']=$this->Admin_show->slide_show('contact_cat_tbl');	

			$data['view']='admin/viewcontact_category';
			$this->load->view('admin/index',$data);
		}

		public function add_contact_category(){

			$this->form_validation->set_rules('cast_cat_name','Contact Service','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

                    $string=$this->input->post('cast_cat_name');
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
					
					$msg=$this->Admin_add->alearady_exitquery_insert('contact_cat_tbl',['cast_cat_name'=>$string],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Contact Service  inserted successfully.';
					} else {
					$data['error']= 'Contact Service inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Contact Service already exist.';
				}
					
					}

			$data['view']='admin/add_contact_category';
			$this->load->view('admin/index',$data);
		}


public function contact_service_cat_statuse($id,$update){
			$msg=$this->Admin_status->contact_service_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewcontact_category'));
		}

		}

public function delete_contact_service($id){

			 $this->db->where('id',$id);
    $this->db->delete('contact_cat_tbl');
    redirect(base_url() .'web_admin/viewcontact_category/'.$id);


		}


public function edit_contact_service($id){

		 $this->form_validation->set_rules('cast_cat_name','Contact Service','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('contact_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'Contact Service Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Contact Service Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('contact_cat_tbl','id',$id);
		$data['view']='admin/edit_contact_service';
		$this->load->view('admin/index',$data);

		}




public function viewoffice_category(){

		$data['user']=$this->Admin_show->slide_show('office_cat_tbl');	

			$data['view']='admin/viewoffice_category';
			$this->load->view('admin/index',$data);
		}
		
public function office_cat_statuse($id,$update){
			$msg=$this->Admin_status->office_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewoffice_category'));
		}

		}


	public function add_officecategory(){

			$this->form_validation->set_rules('cast_cat_name','Office & Shop Name','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

                    $string=$this->input->post('cast_cat_name');
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
				
				
					$msg=$this->Admin_add->alearady_exitquery_insert('office_cat_tbl',['cast_cat_name'=>$string],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Property Office & Shop  inserted successfully.';
					} else {
					$data['error']= 'Property Office & shop inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Property Office & shop already exist.';
				}
					
					
				
				
				
					/*$msg=$this->Admin_add->logo_details('bhk_cat_tbl',$detail);
						if($msg==0)
					{
						$data['success'] = 'BHK Updated Successfully !';
					}
					else
					{
						$data['error']   = 'BHK Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_officecategory';
			$this->load->view('admin/index',$data);
		}

public function delete_office($id){

			 $this->db->where('id',$id);
    $this->db->delete('office_cat_tbl');
    redirect(base_url() .'web_admin/viewoffice_category/'.$id);


		}

public function edit_office($id){

		 $this->form_validation->set_rules('cast_cat_name','Office & Shop Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('office_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'Office & Shop Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Office & Shop Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('office_cat_tbl','id',$id);
		$data['view']='admin/edit_office';
		$this->load->view('admin/index',$data);

		}















public function viewbhk_category(){

		$data['user']=$this->Admin_show->slide_show('bhk_cat_tbl');	

			$data['view']='admin/viewbhk_category';
			$this->load->view('admin/index',$data);
		}

		public function add_bhkcategory(){

			$this->form_validation->set_rules('cast_cat_name','BHK Name','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

                    $string=$this->input->post('cast_cat_name');
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
				
				
					$msg=$this->Admin_add->alearady_exitquery_insert('bhk_cat_tbl',['cast_cat_name'=>$string],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Property BHK  inserted successfully.';
					} else {
					$data['error']= 'Property BHK inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Property BHK already exist.';
				}
					
					
				
				
				
					/*$msg=$this->Admin_add->logo_details('bhk_cat_tbl',$detail);
						if($msg==0)
					{
						$data['success'] = 'BHK Updated Successfully !';
					}
					else
					{
						$data['error']   = 'BHK Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_bhkcategory';
			$this->load->view('admin/index',$data);
		}
public function bhk_cat_statuse($id,$update){
			$msg=$this->Admin_status->bhk_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewbhk_category'));
		}

		}

public function delete_bhk($id){

			 $this->db->where('id',$id);
    $this->db->delete('bhk_cat_tbl');
    redirect(base_url() .'web_admin/viewbhk_category/'.$id);


		}

public function edit_bhk($id){

		 $this->form_validation->set_rules('cast_cat_name','BHK Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('bhk_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'BHK Updated Successfully !';
					}
					else
					{
						$data['error']   = 'BHK Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('bhk_cat_tbl','id',$id);
		$data['view']='admin/edit_bhk';
		$this->load->view('admin/index',$data);

		}








public function viewlocation_category(){

		$data['user']=$this->Admin_show->slide_show('location_cat_tbl');	

			$data['view']='admin/viewlocation_category';
			$this->load->view('admin/index',$data);
		}

		public function add_locationcategory(){

			$this->form_validation->set_rules('cast_cat_name','Location Name','required');

			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

                    $string=$this->input->post('cast_cat_name');
					$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name'),

					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
			
			
			
					$msg=$this->Admin_add->alearady_exitquery_insert('location_cat_tbl',['cast_cat_name'=>$string],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Property Location  inserted successfully.';
					} else {
					$data['error']= 'Property Location inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Property Location already exist.';
				}
					
					
			
			
			
			
			/*		$msg=$this->Admin_add->logo_details('location_cat_tbl',$detail);
			
					if($msg==0)
					{
						$data['success'] = 'Location Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Location Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_locationcategory';
			$this->load->view('admin/index',$data);
		}
		public function location_cat_statuse($id,$update){
			$msg=$this->Admin_status->location_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewlocation_category'));
		}

		}

		public function delete_location($id){

			 $this->db->where('id',$id);
    $this->db->delete('location_cat_tbl');
    redirect(base_url() .'web_admin/viewlocation_category/'.$id);


		}

		public function edit_location($id){

		 $this->form_validation->set_rules('cast_cat_name','Location Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name'),
				);
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('location_cat_tbl','id',$detail,$id)==false)
			
					{
						$data['success'] = 'Location Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Location Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('location_cat_tbl','id',$id);
		$data['view']='admin/edit_location';
		$this->load->view('admin/index',$data);

		}


public function viewstate_category(){

		$data['user']=$this->Admin_show->slide_show('state_cat_tbl');	

			$data['view']='admin/viewstate_category';
			$this->load->view('admin/index',$data);
		}
	public function add_statecategory(){

		$this->form_validation->set_rules('cast_cat_name','State Name','required');
			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


                $title=$this->input->post('cast_cat_name');
				$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name')
	
				);
				
					$msg=$this->Admin_add->alearady_exitquery_insert('state_cat_tbl',['cast_cat_name'=>$title],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'State inserted successfully.';
					} else {
					$data['error']= 'State inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Satet already exist.';
				}
			
				}

			$data['view']='admin/add_statecategory';
			$this->load->view('admin/index',$data);
		}

public function delete_statecat($id){

			 $this->db->where('id',$id);
    $this->db->delete('state_cat_tbl');
    redirect(base_url() .'web_admin/viewstate_category/'.$id);


		}
public function state_cat_statuse($id,$update){
			$msg=$this->Admin_status->statecat_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewstate_category'));
		}

		}


		public function edit_statecast($id){

				$this->form_validation->set_rules('cast_cat_name','State Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


					$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name')
				);
				
			
					if($msg=$this->Admin_edit->slide_edetails('state_cat_tbl','id',$detail,$id)==false)

					{
						$data['success'] = ' State Updated Successfully !';
					}
					else
					{
						$data['error']   = ' State Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('state_cat_tbl','id',$id);

		$data['view']='admin/edit_statecast';
		$this->load->view('admin/index',$data);

		}



public function viewdeveloper_category(){

		$data['user']=$this->Admin_show->slide_show('developer_cat_tbl');	

			$data['view']='admin/viewdeveloper_category';
			$this->load->view('admin/index',$data);
		}

	public function add_developercategory(){

		$this->form_validation->set_rules('cast_cat_name','Developer Name','required');
			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


                $title=$this->input->post('cast_cat_name');
				$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name')
	
				);
				
					$msg=$this->Admin_add->alearady_exitquery_insert('developer_cat_tbl',['cast_cat_name'=>$title],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Developer inserted successfully.';
					} else {
					$data['error']= 'Developer inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Developer already exist.';
				}
			
				
				/*	$msg=$this->Admin_add->logo_details('city_cat_tbl',$detail);
		
					if($msg==0)
					{
						$data['success'] = 'City Updated Successfully !';
					}
					else
					{
						$data['error']   = 'City Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_developercate';
			$this->load->view('admin/index',$data);
		}

public function delete_developercat($id){

			 $this->db->where('id',$id);
    $this->db->delete('developer_cat_tbl');
    redirect(base_url() .'web_admin/viewdeveloper_category/'.$id);


		}

public function developer_cat_statuse($id,$update){
			$msg=$this->Admin_status->developercat_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewdeveloper_category'));
		}

		}


		public function edit_developercast($id){

				$this->form_validation->set_rules('cast_cat_name','Popular Developer Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


					$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name')
				);
				
			
					if($msg=$this->Admin_edit->slide_edetails('developer_cat_tbl','id',$detail,$id)==false)

					{
						$data['success'] = 'Popular Developer Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Popular Developer Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('developer_cat_tbl','id',$id);

		$data['view']='admin/edit_developercast';
		$this->load->view('admin/index',$data);

		}




















public function viewcity_category(){

		$data['user']=$this->Admin_show->slide_show('city_cat_tbl');	

			$data['view']='admin/viewcity_category';
			$this->load->view('admin/index',$data);
		}

	public function add_citycategory(){

		$this->form_validation->set_rules('cast_cat_name','City Name','required');
			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


                $title=$this->input->post('cast_cat_name');
				$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('cast_cat_name')
	
				);
				
					$msg=$this->Admin_add->alearady_exitquery_insert('city_cat_tbl',['cast_cat_name'=>$title],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'City inserted successfully.';
					} else {
					$data['error']= 'City inserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This City already exist.';
				}
			
				
				/*	$msg=$this->Admin_add->logo_details('city_cat_tbl',$detail);
		
					if($msg==0)
					{
						$data['success'] = 'City Updated Successfully !';
					}
					else
					{
						$data['error']   = 'City Updated Faild !';
					}*/
			
			}

			$data['view']='admin/add_citycategory';
			$this->load->view('admin/index',$data);
		}

public function delete_citycat($id){

			 $this->db->where('id',$id);
    $this->db->delete('city_cat_tbl');
    redirect(base_url() .'web_admin/viewcity_category/'.$id);


		}
		public function edit_citycast($id){

				$this->form_validation->set_rules('cast_cat_name','City Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


					$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('cast_cat_name')
				);
				
			
					if($msg=$this->Admin_edit->slide_edetails('city_cat_tbl','id',$detail,$id)==false)

					{
						$data['success'] = ' City Updated Successfully !';
					}
					else
					{
						$data['error']   = ' City Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('city_cat_tbl','id',$id);

		$data['view']='admin/edit_citycast';
		$this->load->view('admin/index',$data);

		}

public function city_cat_statuse($id,$update){
			$msg=$this->Admin_status->citycat_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewcity_category'));
		}

		}



























		/*--------------------------------- Coupan Category -------------------------------*/




public function viewcoupan_category(){

		$data['user']=$this->Admin_show->slide_show('coupan_cat_tbl');	

			$data['view']='admin/viewcoupan_category';
			$this->load->view('admin/index',$data);
		}

		public function add_coupancategory(){

			$this->form_validation->set_rules('coupan_cat_name','Category Name','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('coupan_cat_name');
						$detail = array
					(
						
						'cast_cat_name'=>$this->input->post('coupan_cat_name'),
					

					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('coupan_cat_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Category Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Category Updated Faild !';
					}
			
			}

			$data['view']='admin/add_coupancategory';
			$this->load->view('admin/index',$data);
		}
		public function coupan_cat_statuse($id,$update){
			$msg=$this->Admin_status->ccoupan_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewcoupan_category'));
		}

		}
		public function delete_ccoupan($id){

			 $this->db->where('id',$id);
    $this->db->delete('coupan_cat_tbl');
    redirect(base_url() .'web_admin/viewcoupan_category/'.$id);


		}
		public function edit_ccoupan($id){

				$this->form_validation->set_rules('coupan_cat_name','Category Name','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('coupan_cat_name');
					$detail = array
					(
						
					'cast_cat_name'=>$this->input->post('coupan_cat_name'),
						
					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('coupan_cat_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Category Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Category Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('coupan_cat_tbl','id',$id);



		$data['view']='admin/edit_ccoupan';
		$this->load->view('admin/index',$data);

		}

		/* --------------------------------------- Coupan ----------------------------------- */

	

/* ------------------------------------------- sub category coupan --------------------------------------- */

	public function viewcoupan(){

		$data['user']=$this->Admin_show->slide_show('coupan_tbl');	
		$data['cat_show']=$this->Admin_show->slide_show('coupan_cat_tbl');	

			$data['view']='admin/viewcoupan';
			$this->load->view('admin/index',$data);
		}

		public function add_coupan(){

			$data['cat_show']=$this->Admin_show->slide_show('coupan_cat_tbl');

			$this->form_validation->set_rules('coupan_cat','Sub Category Name','required');
			
			
			$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('coupan_cat');
						$detail = array
					(
						'cast_cat'=>$this->input->post('coupan_cat'),
						'cast_name'=>$this->input->post('coupan_name'),
						
					

					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('coupan_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Sub Category Added Successfully !';
					}
					else
					{
						$data['error']   = 'Sub Category Added Faild !';
					}
			
			}

			$data['view']='admin/add_coupan';
			$this->load->view('admin/index',$data);
		}
		public function coupan_statuse($id,$update){
			$msg=$this->Admin_status->coupan_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewcoupan'));
		}

		}
		public function delete_coupan($id){

			 $this->db->where('id',$id);
    $this->db->delete('coupan_tbl');
    redirect(base_url() .'web_admin/viewcoupan/'.$id);


		}
		public function edit_coupan($id){

			$data['cat_show']=$this->Admin_show->slide_show('coupan_cat_tbl');	

				$this->form_validation->set_rules('coupan_name','Sub Category','required');


		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('coupan_name');
					$detail = array
					(
						
					'cast_cat'=>$this->input->post('coupan_cat'),
					'cast_name'=>$this->input->post('coupan_name'),
						
					'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('coupan_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Sub Category Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Sub Category Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('coupan_tbl','id',$id);



		$data['view']='admin/edit_coupan';
		$this->load->view('admin/index',$data);

		}

		/* ----------------------------------- end sub coupan ----------------------------------- */
/* ------------------------------------- child coupan ----------------------------------------*/



public function viewsubcoupan(){

		$data['cat_show']=$this->Admin_show->slide_show('coupan_cat_tbl');
		$data['cast']=$this->Admin_show->slide_show('coupan_tbl');	
		$data['subcast']=$this->Admin_show->slide_show('subcoupan');	
			

			$data['view']='admin/viewsubcoupan';
			$this->load->view('admin/index',$data);
		}

		public function add_subcoupan(){

			$data['cat_show']=$this->Admin_show->slide_show('coupan_cat_tbl');
			$data['cast']=$this->Admin_show->slide_show('coupan_tbl');	
				$this->form_validation->set_rules('email','Email','required');
			$this->form_validation->set_rules('address','Address','required');
			$this->form_validation->set_rules('web_url','Web Url','required');

			$this->form_validation->set_rules('scoupan_name','Child Category','required');
			$this->form_validation->set_rules('description','Description','required');
			
			
			$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

						  $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 	


							$title=$this->input->post('scoupan_name');
						$detail = array
					(
						'ccat_id'=>$this->input->post('coupan_cat'),
						'cast_id'=>$this->input->post('coupan_name'),
						'subcast_name'=>$this->input->post('scoupan_name'),
						'description'=>$this->input->post('description'),
						'image'=>$gallery['file_name'],
						'email'=>$this->input->post('email'),
					'address'=>$this->input->post('address'),
					'web_url'=>$this->input->post('web_url'),


					

					'sub_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('subcoupan',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Child Added Successfully !';
					}
					else
					{
						$data['error']   = 'Child Added Faild !';
					}
			
			}
			}

			$data['view']='admin/add_subcoupan';
			$this->load->view('admin/index',$data);
		}
		public function subcoupan_statuse($id,$update){
			$msg=$this->Admin_status->scoupan_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewsubcoupan'));
		}

		}
		public function delete_scoupan($id){

			 $this->db->where('id',$id);
    $this->db->delete('subcoupan');
    redirect(base_url() .'web_admin/viewsubcoupan/'.$id);


		}
		public function edit_scoupan($id){

		$data['cat_show']=$this->Admin_show->slide_show('coupan_cat_tbl');
		$data['cast']=$this->Admin_show->slide_show('coupan_tbl');	
		//$data['subcast']=$this->Admin_show->slide_show('subcast');	
			$this->form_validation->set_rules('description','Description','required');
			$this->form_validation->set_rules('scoupan_name','Child Name','required');
			$this->form_validation->set_rules('email','Email','required');
			$this->form_validation->set_rules('address','Address','required');
			$this->form_validation->set_rules('web_url','Web Url','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				 $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 

		  
				$title=$this->input->post('scoupan_name');
					$detail = array
					(
						
					'ccat_id'=>$this->input->post('coupan_cat'),
					'cast_id'=>$this->input->post('coupan_name'),
					'subcast_name'=>$this->input->post('scoupan_name'),
					'email'=>$this->input->post('email'),
					'address'=>$this->input->post('address'),
					'web_url'=>$this->input->post('web_url'),

'description'=>$this->input->post('description'),
					'sub_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				}else{

					$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 

				  		$title=$this->input->post('scoupan_name');
					$detail = array
					(
						
					'ccat_id'=>$this->input->post('coupan_cat'),
					'cast_id'=>$this->input->post('coupan_name'),
					'subcast_name'=>$this->input->post('scoupan_name'),
					'image'=>$gallery['file_name'],
					'description'=>$this->input->post('description'),
					'email'=>$this->input->post('email'),
					'address'=>$this->input->post('address'),
					'web_url'=>$this->input->post('web_url'),
					'sub_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);


	
}
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('subcoupan','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Child Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Child Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('subcoupan','id',$id);



		$data['view']='admin/edit_scoupan';
		$this->load->view('admin/index',$data);

		}

		/*-------------------------------------------- child coupan ---------------------------------------*/


public function viewsubcast(){

		$data['cat_show']=$this->Admin_show->slide_show('cast_cat_tbl');
		$data['cast']=$this->Admin_show->slide_show('cast_tbl');	
		$data['subcast']=$this->Admin_show->slide_show('subcast');	
			

			$data['view']='admin/viewsubcast';
			$this->load->view('admin/index',$data);
		}

		public function add_subcast(){

			$data['cat_show']=$this->Admin_show->slide_show('cast_cat_tbl');
			$data['cast']=$this->Admin_show->slide_show('cast_tbl');	
			$this->form_validation->set_rules('description','Description','required');

			$this->form_validation->set_rules('scast_name','Child Category','required');
			
			
			$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

					  $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 	

					$title=$this->input->post('scast_name');
						$detail = array
					(
						'ccat_id'=>$this->input->post('cast_cat'),
						'cast_id'=>$this->input->post('cast_name'),
						'subcast_name'=>$this->input->post('scast_name'),
						
						'image'=>$gallery['file_name'],
						'description'=>$this->input->post('description'),	

					'sub_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('subcast',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Child Added Successfully !';
					}
					else
					{
						$data['error']   = 'Child Added Faild !';
					}
			}
			}

			$data['view']='admin/add_subcast';
			$this->load->view('admin/index',$data);
		}
		public function subcast_statuse($id,$update){
			$msg=$this->Admin_status->scast_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewsubcast'));
		}

		}
		public function delete_scast($id){

			 $this->db->where('id',$id);
    $this->db->delete('subcast');
    redirect(base_url() .'web_admin/viewsubcast/'.$id);


		}
		public function edit_scast($id){

		$data['cat_show']=$this->Admin_show->slide_show('cast_cat_tbl');
		$data['cast']=$this->Admin_show->slide_show('cast_tbl');	
		//$data['subcast']=$this->Admin_show->slide_show('subcast');	

			$this->form_validation->set_rules('scast_name','Child Name','required');

				$this->form_validation->set_rules('description','Description','required');
	

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				 $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 




			  
				$title=$this->input->post('scast_name');
					$detail = array
					(
					'description'=>$this->input->post('description'),	
					'ccat_id'=>$this->input->post('cast_cat'),
					'cast_id'=>$this->input->post('cast_name'),
					'subcast_name'=>$this->input->post('scast_name'),
					'sub_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				}else{

					$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 



				$title=$this->input->post('scast_name');
					$detail = array
					(
					'description'=>$this->input->post('description'),	
					'ccat_id'=>$this->input->post('cast_cat'),
					'cast_id'=>$this->input->post('cast_name'),
					'image'=>$gallery['file_name'],
					'subcast_name'=>$this->input->post('scast_name'),
					'sub_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);




}
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('subcast','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Child Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Child Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('subcast','id',$id);



		$data['view']='admin/edit_scast';
		$this->load->view('admin/index',$data);

		}

		public function ajaxdata(){
	    $result=$this->input->post('catname');
		$data['view']=$this->Admin_show->ajaxdata_show2('cast_tbl','cast_cat',$result);
		 echo "<select>";
		  echo "<option>Please Selct</option>";
		
		foreach($data['view'] as $values) {
			echo "<option value='".$values->id."'>$values->cast_name</option>";
		}
		
		 echo "</select>";
	}



		public function ajaxdatacoupan(){
	    $result=$this->input->post('catname');
		$data['view']=$this->Admin_show->ajaxdata_show2('coupan_tbl','cast_cat',$result);
		 echo "<select>";
		  echo "<option>Please Selct</option>";
		
		foreach($data['view'] as $values) {
			echo "<option value='".$values->id."'>$values->cast_name</option>";
		}
		
		 echo "</select>";
	}



	

	public function ajaxdatacat11(){
	    $result=$this->input->post('subname');
		$data['view']=$this->Admin_show->ajaxdata_showcats('subcast','cast_id',$result);
		 echo "<select name='subchild1'>";
		 echo "<option>Please Selct</option>";
		foreach($data['view'] as $values) {
			echo "<option value='".$values->id."'>$values->subcast_name</option>";
		}
		 echo "</select>";
	}



	public function ajaxdatatopcoupan(){
	    $result=$this->input->post('catname1');
		$data['view']=$this->Admin_show->ajaxdata_showcats('coupan_tbl','cast_cat',$result);
		 echo "<select name='subcat1'>";
		 echo "<option>Please Selct</option>";
		foreach($data['view'] as $values) {
			echo "<option value='".$values->id."'>$values->cast_name</option>";
		}
		 echo "</select>";
	}

	public function ajaxdatatopcoupan1(){
	    $result=$this->input->post('subname');
		$data['view']=$this->Admin_show->ajaxdata_showcats('subcoupan','cast_id',$result);
		 echo "<select name='subchild'>";
		 echo "<option>Please Selct</option>";
		foreach($data['view'] as $values) {
			echo "<option value='".$values->id."'>$values->subcast_name</option>";
		}
		 echo "</select>";
	}


public function viewproduct(){

		$data['category']=$this->Admin_show->menus_show('cast_cat_tbl');
		$data['subcategory']=$this->Admin_show->smenus_show('cast_tbl');
		$data['child']=$this->Admin_show->sm_show('subcast');
		$data['user']=$this->Admin_show->sm_show1('product_tbl');
		

		$data['view']='admin/viewproduct';
		$this->load->view('admin/index',$data);
	}

	public function add_product(){
$data['category']=$this->Admin_show->menus_show('cast_cat_tbl');
		$data['subcategory']=$this->Admin_show->smenus_show('cast_tbl');
		$data['child']=$this->Admin_show->sm_show('subcast');




	 $this->form_validation->set_rules('productname', 'Product name', 'required');
	 // $this->form_validation->set_rules('product_short_name', 'Product Short Name', 'required');
	    $this->form_validation->set_rules('price', 'Product Price', 'required');
	      $this->form_validation->set_rules('offerprice', 'Product offer Price', 'required');
	          // $this->form_validation->set_rules('off', 'Product off', 'required');
	             $this->form_validation->set_rules('dealurl', 'Deal url', 'required');
	           //   $this->form_validation->set_rules('feature', 'Product Feature', 'required');
	                $this->form_validation->set_rules('description', 'Product description', 'required');
	                 $this->form_validation->set_rules('cashback_amount', 'CashBack Amount', 'required');
	                //  $this->form_validation->set_rules('sponsor', 'Sponsor', 'required');
	                //  $this->form_validation->set_rules('sku', 'SKU', 'required');
	                    $this->form_validation->set_rules('postby', 'Post By', 'required');
	                      $this->form_validation->set_rules('shopby', 'Shop By', 'required');
	  					  $this->form_validation->set_rules('compaign','Compaign', 'required');

      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				      $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
				
				$product_name=$this->input->post('productname');
				$array=array(
					'cat_id'=>$this->input->post('cat11'),
					'subcat_id'=>$this->input->post('subcat11'),
					'subchild_id'=>$this->input->post('subchild1'),
					'title'=>$this->input->post('productname'),
					//	'content'=>$this->input->post('specification'),
					'product_content'=>$this->input->post('description'),
				'cashback_amount'=>$this->input->post('cashback_amount'),
				'actual_price'=>$this->input->post('price'),
				'offer_price'=>$this->input->post('offerprice'),
				//'product_off'=>$this->input->post('off'),
				'posted_by'=>$this->input->post('postby'),
				'shop_by'=>$this->input->post('shopby'),
				'sponsor'=>$this->input->post('sponsor'),
				'deal'=>$this->input->post('feature'),
				'deal_url'=>$this->input->post('dealurl'),
				'utm_campaign'=>$this->input->post('compaign'),	
				
				//	'product_sku'=>$this->input->post('sku'),
					//'product_gst'=>$this->input->post('gst'),
						'image'=>$gallery['file_name'],
				'slug'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$product_name))),
				'post_date'=>date('d-m-Y')
				
				
				
				);

				//print_r($array);die();
				$msg=$this->Admin_add->add_menu('product_tbl',$array);
				if($msg==0) {
					$data['success']='Product Inserted Successfully';
				} else {
					$data['error']='Product Inserted Faild';
				}
			}
		}
	


$data['view']='admin/add_product';
		$this->load->view('admin/index',$data);

}



	public function product_delete1($id){
		 $this->db->where('id',$id);
    $this->db->delete('product_tbl');
    redirect(base_url() .'web_admin/viewproduct/'.$id);
	
	}

	public function limited_statuse($id,$update){

		$msg=$this->Admin_status->limited_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewproduct'));
		}


	}
	public function day_statuse($id,$update){

		$msg=$this->Admin_status->day_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewproduct'));
		}


	}

	public function add_statuse($id,$update){

		$msg=$this->Admin_status->add_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewproduct'));
		}


	}

	public function trendstatus($id,$update){
		$msg=$this->Admin_status->trendstatus1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewproduct'));
		}


	}

	

	public function edit_product($id){


 $this->form_validation->set_rules('cashback_amount', 'CashBack Amount', 'required');
	 $this->form_validation->set_rules('productname', 'Product name', 'required');
	 // $this->form_validation->set_rules('product_short_name', 'Product Short Name', 'required');
	    $this->form_validation->set_rules('price', 'Product Price', 'required');
	      $this->form_validation->set_rules('offerprice', 'Product offer Price', 'required');
	          // $this->form_validation->set_rules('off', 'Product off', 'required');
	             $this->form_validation->set_rules('dealurl', 'Deal url', 'required');
	              $this->form_validation->set_rules('feature', 'Product Feature', 'required');
	                $this->form_validation->set_rules('description', 'Product description', 'required');
	                //  $this->form_validation->set_rules('specification', 'Product Specification', 'required');
	                  //$this->form_validation->set_rules('sku', 'SKU', 'required');
	                    $this->form_validation->set_rules('postby', 'Post By', 'required');
	                      $this->form_validation->set_rules('shopby', 'Shop By', 'required');
	                      $this->form_validation->set_rules('compaign','Compaign', 'required');
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				 $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 

				$product_name=$this->input->post('productname');
				$array=array('cat_id'=>$this->input->post('cat1'),
					'subcat_id'=>$this->input->post('subcat1'),
					'subchild_id'=>$this->input->post('subchild'),
					'title'=>$this->input->post('productname'),
					//	'content'=>$this->input->post('specification'),
					'product_content'=>$this->input->post('description'),
				'cashback_amount'=>$this->input->post('cashback_amount'),
				'actual_price'=>$this->input->post('price'),
				'offer_price'=>$this->input->post('offerprice'),
				//'product_off'=>$this->input->post('off'),
				'posted_by'=>$this->input->post('postby'),
				'shop_by'=>$this->input->post('shopby'),
				'sponsor'=>$this->input->post('sponsor'),
				'deal'=>$this->input->post('feature'),
				'deal_url'=>$this->input->post('dealurl'),
				'utm_campaign'=>$this->input->post('compaign'),
					
				
					//'product_sku'=>$this->input->post('sku'),
					//'product_gst'=>$this->input->post('gst'),
						//'image'=>$gallery['file_name'],
				'slug' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$product_name))),
				'post_date'=>date('d-m-Y')
				
				
				
				);
				}else{

					$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 

				$product_name=$this->input->post('description');
				$array=array('cat_id'=>$this->input->post('cat1'),
					'subcat_id'=>$this->input->post('subcat1'),
					'subchild_id'=>$this->input->post('subchild'),
					'title'=>$this->input->post('productname'),
				//		'content'=>$this->input->post('specification'),
					'product_content'=>$this->input->post('description'),
				//'product_short_name'=>$this->input->post('product_short_name'),
				'actual_price'=>$this->input->post('price'),
				'offer_price'=>$this->input->post('offerprice'),
				//'product_off'=>$this->input->post('off'),
				'posted_by'=>$this->input->post('postby'),
				'shop_by'=>$this->input->post('shopby'),
				'sponsor'=>$this->input->post('sponsor'),
				'deal'=>$this->input->post('feature'),
				'deal_url'=>$this->input->post('dealurl'),
					'utm_campaign'=>$this->input->post('compaign'),
				
					'product_sku'=>$this->input->post('sku'),
					//'product_gst'=>$this->input->post('gst'),
						'image'=>$gallery['file_name'],
				'slug' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$product_name))),
				'post_date'=>date('d-m-Y')
				
				);

				}
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_menus('product_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']='Product Updated Successfully';
				} else {
					$data['error']='Product Updated Faild';
				}
			}
			$data['category']=$this->Admin_show->menus_show('cast_cat_tbl');
		$data['subcategory']=$this->Admin_show->smenus_show('cast_tbl');
		$data['child']=$this->Admin_show->sm_show('subcast');
		$data['user11']=$this->Admin_edit->menu_show_edit('product_tbl','id',$id);	
		$data['view']='admin/edit_product';
		$this->load->view('admin/index',$data);
	}
/*------------------------------------------------ Add top Coupan ---------------------------------------- */



public function viewtopcoupan(){

		$data['category']=$this->Admin_show->menus_show('coupan_cat_tbl');
		$data['subcategory']=$this->Admin_show->smenus_show('coupan_tbl');
		$data['child']=$this->Admin_show->sm_show('subcoupan');
		$data['user']=$this->Admin_show->sm_show('topcoupan_tbl');
		

		$data['view']='admin/viewtopcoupan';
		$this->load->view('admin/index',$data);
	}

	public function add_topcoupan(){
	$data['category']=$this->Admin_show->menus_show('coupan_cat_tbl');
		$data['subcategory']=$this->Admin_show->smenus_show('coupan_tbl');
		$data['child']=$this->Admin_show->sm_show('subcoupan');

		$this->form_validation->set_rules('title', 'Title', 'required');
		$this->form_validation->set_rules('sdescription', 'Short Content', 'required');
	    $this->form_validation->set_rules('description', 'Product description', 'required');
	    $this->form_validation->set_rules('off', 'off', 'required');
	  
	    $this->form_validation->set_rules('coupancode', 'Coupan Code', 'required');
	    $this->form_validation->set_rules('coupandate', 'Expire Date', 'required');
			$this->form_validation->set_rules('campaign_name', 'Compaign Name', 'required');
			$this->form_validation->set_rules('url', 'Url Link', 'required');

	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				    
				
				$title=$this->input->post('title');
				$array=array(
					'cat_id'=>$this->input->post('cat1'),
					'subcat_id'=>$this->input->post('subcat1'),
					'subchild_id'=>$this->input->post('subchild'),
					'title'=>$this->input->post('title'),
					'sort_description'=>$this->input->post('sdescription'),
					'description'=>$this->input->post('description'),
					'deal'=>$this->input->post('feature'),
					'off'=>$this->input->post('off'),
					'coupan_code'=>$this->input->post('coupancode'),
					'expaire_date'=>$this->input->post('coupandate'),
					'url_link'=>$this->input->post('url'),
					'campaign_name'=>$this->input->post('campaign_name'),
					'slug' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title))),
					'post_date'=>date('d-m-Y')
				
					);

				//print_r($array);die();
				$msg=$this->Admin_add->add_menu('topcoupan_tbl',$array);
				if($msg==0) {
					$data['success']='Coupan Inserted Successfully';
				} else {
					$data['error']='Coupan Inserted Faild';
				}
			}
	


					$data['view']='admin/add_topcoupan';
					$this->load->view('admin/index',$data);

}



	public function topcoupan_delete1($id){
		 $this->db->where('id',$id);
    $this->db->delete('topcoupan_tbl');
    redirect(base_url() .'web_admin/viewtopcoupan/'.$id);
	
	}

	public function edit_topcoupan($id){


	$this->form_validation->set_rules('title', 'Title', 'required');
		$this->form_validation->set_rules('campaign_name', 'Compaign Name', 'required');
			$this->form_validation->set_rules('url', 'Url Link', 'required');

	    $this->form_validation->set_rules('sdescription', 'Short Content', 'required');
	     $this->form_validation->set_rules('description', 'Product description', 'required');
	   
	           $this->form_validation->set_rules('off', 'off', 'required');
	            
	              $this->form_validation->set_rules('feature', 'Feature', 'required');
	                 $this->form_validation->set_rules('coupancode', 'Coupan Code', 'required');
	                    $this->form_validation->set_rules('coupandate', 'Expire Date', 'required');

              
	                   
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				

				$title=$this->input->post('title');
				$array=array('cat_id'=>$this->input->post('cat1'),
					'subcat_id'=>$this->input->post('subcat1'),
					'subchild_id'=>$this->input->post('subchild'),
					'title'=>$this->input->post('title'),
					'url_link'=>$this->input->post('url'),
					'campaign_name'=>$this->input->post('campaign_name'),
						'sort_description'=>$this->input->post('sdescription'),
					'description'=>$this->input->post('description'),
					'deal'=>$this->input->post('feature'),
					'off'=>$this->input->post('off'),
						'coupan_code'=>$this->input->post('coupancode'),
						'expaire_date'=>$this->input->post('coupandate'),
							
				
					
				'slug' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title))),
				'post_date'=>date('d-m-Y')
				
				
				
				);
			
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_menus('topcoupan_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']='Coupan Updated Successfully';
				} else {
					$data['error']='Coupan Updated Faild';
				}
			}
		
		$data['category']=$this->Admin_show->menus_show('coupan_cat_tbl');
		$data['subcategory']=$this->Admin_show->smenus_show('coupan_tbl');
		$data['child']=$this->Admin_show->sm_show('subcoupan');
		$data['user11']=$this->Admin_edit->menu_show_edit('topcoupan_tbl','id',$id);	
		$data['view']='admin/edit_topcoupan';
		$this->load->view('admin/index',$data);
	}



/*------------------------------------------------ Add Cashback Product ---------------------------------------- */



public function viewcashbackproduct(){

		//$data['category']=$this->Admin_show->menus_show('coupan_cat_tbl');
		///$data['subcategory']=$this->Admin_show->smenus_show('coupan_tbl');
		//$data['child']=$this->Admin_show->sm_show('subcoupan');
		$data['user']=$this->Admin_show->sm_show('cashback_product_tbl');
		

		$data['view']='admin/viewcashbackproduct';
		$this->load->view('admin/index',$data);
	}

	public function add_cashbackproduct(){
	///$data['category']=$this->Admin_show->menus_show('coupan_cat_tbl');
	//	$data['subcategory']=$this->Admin_show->smenus_show('coupan_tbl');
	//	$data['child']=$this->Admin_show->sm_show('subcoupan');

		//$this->form_validation->set_rules('title', 'Title', 'required');
		$this->form_validation->set_rules('website', 'Website Name', 'required');
		$this->form_validation->set_rules('coupanname', 'Coupan Name', 'required');
		$this->form_validation->set_rules('description', 'Description', 'required');
	    $this->form_validation->set_rules('othercontent', 'Other Description', 'required');
	    $this->form_validation->set_rules('cashback', 'cashback', 'required');
	  
	    $this->form_validation->set_rules('condition', 'Condition', 'required');
	    $this->form_validation->set_rules('url', 'Url', 'required');
	        $this->form_validation->set_rules('compaign', 'Compaign', 'required');

		
	 
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				      $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
				$title=$this->input->post('coupanname');
				$array=array(
					//'cat_id'=>$this->input->post('cat1'),
					//'subcat_id'=>$this->input->post('subcat1'),
					//'subchild_id'=>$this->input->post('subchild'),
					//'title'=>$this->input->post('title'),
					'website'=>$this->input->post('website'),
					'content'=>$this->input->post('description'),
					'other_content'=>$this->input->post('othercontent'),
					  'coupanname'=>$this->input->post('coupanname'),
				//	'deal'=>$this->input->post('feature'),
					'cashback_price'=>$this->input->post('cashback'),
					'conditionterm'=>$this->input->post('condition'),
					'web_link'=>$this->input->post('url'),
					'image'=>$gallery['file_name'],
					'utm_campaign'=>$this->input->post('compaign'),
					'slug' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
					//'post_date'=>date('d-m-Y')
				
					);

				//print_r($array);die();
				$msg=$this->Admin_add->add_menu('cashback_product_tbl',$array);
				if($msg==0) {
					$data['success']='CashBack Inserted Successfully';
				} else {
					$data['error']='CashBack Inserted Faild';
				}
			}
	
}

					$data['view']='admin/add_cashbackproduct';
					$this->load->view('admin/index',$data);

}



	public function cashback_delete1($id){
		 $this->db->where('id',$id);
    $this->db->delete('cashback_product_tbl');
    redirect(base_url() .'web_admin/viewcashbackproduct/'.$id);
	
	}

	public function edit_cashbackproduct($id){


	$this->form_validation->set_rules('coupanname', 'Coupan Name', 'required');
	$this->form_validation->set_rules('website', 'Website Name', 'required');
	$this->form_validation->set_rules('description', 'Description', 'required');
	    $this->form_validation->set_rules('othercontent', 'Other Description', 'required');
	    $this->form_validation->set_rules('cashback', 'cashback', 'required');
	  
	    $this->form_validation->set_rules('condition', 'Condition', 'required');
	    $this->form_validation->set_rules('url', 'Url', 'required');
	      $this->form_validation->set_rules('compaign', 'Compaign', 'required');

       $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				 $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
			$title=$this->input->post('coupanname');
				$array=array(//'cat_id'=>$this->input->post('cat1'),
					//'subcat_id'=>$this->input->post('subcat1'),
					//'subchild_id'=>$this->input->post('subchild'),
					'content'=>$this->input->post('description'),
					'other_content'=>$this->input->post('othercontent'),
				    'coupanname'=>$this->input->post('coupanname'),
					'cashback_price'=>$this->input->post('cashback'),
					'conditionterm'=>$this->input->post('condition'),
					'web_link'=>$this->input->post('url'),
					   'website'=>$this->input->post('website'),
					   	'utm_campaign'=>$this->input->post('compaign'),
					//'image'=>$gallery['file_name'],
					'slug' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
					//'post_date'=>date('d-m-Y')
				
				
				);
			}else{


					$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
	


				  		$title=$this->input->post('coupanname');
				$array=array(
				    //'cat_id'=>$this->input->post('cat1'),
					//'subcat_id'=>$this->input->post('subcat1'),
					//'subchild_id'=>$this->input->post('subchild'),
					'content'=>$this->input->post('description'),
					'other_content'=>$this->input->post('othercontent'),
					   'coupanname'=>$this->input->post('coupanname'),
					    'website'=>$this->input->post('website'),
				//	'deal'=>$this->input->post('feature'),
					'cashback_price'=>$this->input->post('cashback'),
					'conditionterm'=>$this->input->post('condition'),
					'web_link'=>$this->input->post('url'),
						'utm_campaign'=>$this->input->post('compaign'),
					'image'=>$gallery['file_name'],
					'slug' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
					//'post_date'=>date('d-m-Y')
				
				
				);


				}
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_menus('cashback_product_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']='CashBack Updated Successfully';
				} else {
					$data['error']='CashBack Updated Faild';
				}
			}
		
		//$data['category']=$this->Admin_show->menus_show('coupan_cat_tbl');
		//$data['subcategory']=$this->Admin_show->smenus_show('coupan_tbl');
		//$data['child']=$this->Admin_show->sm_show('subcoupan');
		$data['user11']=$this->Admin_edit->menu_show_edit('cashback_product_tbl','id',$id);	
		$data['view']='admin/edit_cashbackproduct';
		$this->load->view('admin/index',$data);
	}

	public function cashbackstore_statuse($id,$update){
			$msg=$this->Admin_status->cashbackstore_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewcashbackproduct'));
		}

		}











































public function viewheight(){

		$data['user']=$this->Admin_show->slide_show('height_tbl');	

			$data['view']='admin/viewheight';
			$this->load->view('admin/index',$data);
		}

		public function add_height(){

			$this->form_validation->set_rules('height','Height','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('height');
						$detail = array
					(
						
						'height'=>$this->input->post('height'),
					

					'height_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('height_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Height Added Successfully !';
					}
					else
					{
						$data['error']   = 'Height Updated Faild !';
					}
			
			}

			$data['view']='admin/add_height';
			$this->load->view('admin/index',$data);
		}
		public function height_statuse($id,$update){
			$msg=$this->Admin_status->height_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewheight'));
		}

		}
		public function delete_height($id){

			 $this->db->where('id',$id);
    $this->db->delete('height_tbl');
    redirect(base_url() .'web_admin/viewheight/'.$id);


		}
		public function edit_height($id){

				$this->form_validation->set_rules('height','Height','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('height');
					$detail = array
					(
						
					'height'=>$this->input->post('height'),
						
					'height_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('height_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Height Added Successfully !';
					}
					else
					{
						$data['error']   = 'Height Added Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('height_tbl','id',$id);



		$data['view']='admin/edit_height';
		$this->load->view('admin/index',$data);

		}



public function viewweight(){

		$data['user']=$this->Admin_show->slide_show('weight_tbl');	

			$data['view']='admin/viewweight';
			$this->load->view('admin/index',$data);
		}

		public function add_weight(){

			$this->form_validation->set_rules('weight','Weight','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('weight');
						$detail = array
					(
						
						'weight'=>$this->input->post('weight'),
					

					'weight_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('weight_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Weight Added Successfully !';
					}
					else
					{
						$data['error']   = 'Weight Updated Faild !';
					}
			
			}

			$data['view']='admin/add_weight';
			$this->load->view('admin/index',$data);
		}
		public function weight_statuse($id,$update){
			$msg=$this->Admin_status->weight_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewweight'));
		}

		}
		public function delete_weight($id){

			 $this->db->where('id',$id);
    $this->db->delete('weight_tbl');
    redirect(base_url() .'web_admin/viewweight/'.$id);


		}
		public function edit_weight($id){

				$this->form_validation->set_rules('weight','Weight','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('weight');
					$detail = array
					(
						
					'weight'=>$this->input->post('weight'),
						
					'weight_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('weight_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Weight Added Successfully !';
					}
					else
					{
						$data['error']   = 'Weight Added Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('weight_tbl','id',$id);



		$data['view']='admin/edit_weight';
		$this->load->view('admin/index',$data);

		}




public function viewhobby(){

		$data['user']=$this->Admin_show->slide_show('hobby_tbl');	

			$data['view']='admin/viewhobby';
			$this->load->view('admin/index',$data);
		}

		public function add_hobby(){

			$this->form_validation->set_rules('hobby','Hobby','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('hobby');
						$detail = array
					(
						
						'hobby'=>$this->input->post('hobby'),
					

					'hobby_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('hobby_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Hobby Added Successfully !';
					}
					else
					{
						$data['error']   = 'Hobby Updated Faild !';
					}
			
			}

			$data['view']='admin/add_hobby';
			$this->load->view('admin/index',$data);
		}
		public function hobby_statuse($id,$update){
			$msg=$this->Admin_status->hobby_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewhobby'));
		}

		}
		public function delete_hobby($id){

			 $this->db->where('id',$id);
    $this->db->delete('hobby_tbl');
    redirect(base_url() .'web_admin/viewhobby/'.$id);


		}
		public function edit_hobby($id){

				$this->form_validation->set_rules('hobby','Hobby','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('weight');
					$detail = array
					(
						
					'hobby'=>$this->input->post('hobby'),
						
					'hobby_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('hobby_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Hobby Added Successfully !';
					}
					else
					{
						$data['error']   = 'Hobby Added Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('hobby_tbl','id',$id);



		$data['view']='admin/edit_hobby';
		$this->load->view('admin/index',$data);

		}



public function viewoccup(){

		$data['user']=$this->Admin_show->slide_show('occuption_tbl');	

			$data['view']='admin/viewoccup';
			$this->load->view('admin/index',$data);
		}

		public function add_occup(){

			$this->form_validation->set_rules('occuption','Occuption','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('occuption');
						$detail = array
					(
						
						'occuption'=>$this->input->post('occuption'),
					

					'occuption_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('occuption_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Occuption Added Successfully !';
					}
					else
					{
						$data['error']   = 'Occuption Updated Faild !';
					}
			
			}

			$data['view']='admin/add_occup';
			$this->load->view('admin/index',$data);
		}
		public function occuption_statuse($id,$update){
			$msg=$this->Admin_status->occuption_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewoccup'));
		}

		}
		public function delete_occup($id){

			 $this->db->where('id',$id);
    $this->db->delete('occuption_tbl');
    redirect(base_url() .'web_admin/viewoccup/'.$id);


		}
		public function edit_occup($id){

				$this->form_validation->set_rules('occuption','Occuption','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('occuption');
					$detail = array
					(
						
					'occuption'=>$this->input->post('occuption'),
						
					'occuption_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('occuption_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Occuption Added Successfully !';
					}
					else
					{
						$data['error']   = 'Occuption Added Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('occuption_tbl','id',$id);



		$data['view']='admin/edit_occup';
		$this->load->view('admin/index',$data);

		}



public function viewgotham(){

		$data['user']=$this->Admin_show->slide_show('gotham_tbl');	

			$data['view']='admin/viewgotham';
			$this->load->view('admin/index',$data);
		}

		public function add_gotham(){

			$this->form_validation->set_rules('gotham','Gotham','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('gotham');
						$detail = array
					(
						
						'gotham'=>$this->input->post('gotham'),
					

					'gotham_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('gotham_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Gotham Added Successfully !';
					}
					else
					{
						$data['error']   = 'Gotham Updated Faild !';
					}
			
			}

			$data['view']='admin/add_gotham';
			$this->load->view('admin/index',$data);
		}
		public function gotham_statuse($id,$update){
			$msg=$this->Admin_status->gotham_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewgotham'));
		}

		}
		public function delete_gotham($id){

			 $this->db->where('id',$id);
    $this->db->delete('gotham_tbl');
    redirect(base_url() .'web_admin/viewgotham/'.$id);


		}
		public function edit_gotham($id){

				$this->form_validation->set_rules('gotham','Gotham','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('gotham');
					$detail = array
					(
						
					'gotham'=>$this->input->post('gotham'),
						
					'gotham_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('gotham_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Gotham Added Successfully !';
					}
					else
					{
						$data['error']   = 'Gotham Added Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('gotham_tbl','id',$id);



		$data['view']='admin/edit_gotham';
		$this->load->view('admin/index',$data);

		}










public function viewlang(){

		$data['user']=$this->Admin_show->slide_show('lang_tbl');	

			$data['view']='admin/viewlang';
			$this->load->view('admin/index',$data);
		}

		public function add_lang(){

			$this->form_validation->set_rules('lang','Language','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('lang');
						$detail = array
					(
						
						'lang'=>$this->input->post('lang'),
					

					'lang_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('lang_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Language Added Successfully !';
					}
					else
					{
						$data['error']   = 'Language Updated Faild !';
					}
			
			}

			$data['view']='admin/add_lang';
			$this->load->view('admin/index',$data);
		}
		public function lang_statuse($id,$update){
			$msg=$this->Admin_status->lang_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewlang'));
		}

		}
		public function delete_lang($id){

			 $this->db->where('id',$id);
    $this->db->delete('lang_tbl');
    redirect(base_url() .'web_admin/viewlang/'.$id);


		}
		public function edit_lang($id){

				$this->form_validation->set_rules('lang','Language','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('lang');
					$detail = array
					(
						
					'lang'=>$this->input->post('lang'),
						
					'lang_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('lang_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Language Added Successfully !';
					}
					else
					{
						$data['error']   = 'Language Added Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('lang_tbl','id',$id);



		$data['view']='admin/edit_lang';
		$this->load->view('admin/index',$data);

		}



public function viewedu(){

		$data['user']=$this->Admin_show->slide_show('edu_tbl');	

			$data['view']='admin/viewedu';
			$this->load->view('admin/index',$data);
		}

		public function add_qua(){

			$this->form_validation->set_rules('qua','Qualification','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('qua');
						$detail = array
					(
						
						'edu_name'=>$this->input->post('qua'),
					

					'edu_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('edu_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Qualification Added Successfully !';
					}
					else
					{
						$data['error']   = 'Qualification Updated Faild !';
					}
			
			}

			$data['view']='admin/add_qua';
			$this->load->view('admin/index',$data);
		}
		public function qua_statuse($id,$update){
			$msg=$this->Admin_status->qua_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewedu'));
		}

		}
		public function delete_qua($id){

			 $this->db->where('id',$id);
    $this->db->delete('edu_tbl');
    redirect(base_url() .'web_admin/viewedu/'.$id);


		}
		public function edit_qua($id){

				$this->form_validation->set_rules('qua','Qualification','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('qua');
					$detail = array
					(
						
					'edu_name'=>$this->input->post('qua'),
						
					'edu_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('edu_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Qualification Added Successfully !';
					}
					else
					{
						$data['error']   = 'Qualification Added Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('edu_tbl','id',$id);



		$data['view']='admin/edit_qua';
		$this->load->view('admin/index',$data);

		}




public function viewincome(){

		$data['user']=$this->Admin_show->slide_show('income_tbl');	

			$data['view']='admin/viewincome';
			$this->load->view('admin/index',$data);
		}

		public function add_income(){

			$this->form_validation->set_rules('income','Income','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('income');
						$detail = array
					(
						
						'income'=>$this->input->post('income'),
					

					'income_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('income_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Income Package Added Successfully !';
					}
					else
					{
						$data['error']   = 'Income Package Updated Faild !';
					}
			
			}

			$data['view']='admin/add_income';
			$this->load->view('admin/index',$data);
		}
		public function income_statuse($id,$update){
			$msg=$this->Admin_status->income_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewincome'));
		}

		}
		public function delete_income($id){

			 $this->db->where('id',$id);
    $this->db->delete('income_tbl');
    redirect(base_url() .'web_admin/viewincome/'.$id);


		}
		public function edit_income($id){

				$this->form_validation->set_rules('income','Income','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('income');
					$detail = array
					(
						
					'income'=>$this->input->post('income'),
						
					'income_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('income_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Income Added Successfully !';
					}
					else
					{
						$data['error']   = 'Income Added Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('income_tbl','id',$id);



		$data['view']='admin/edit_income';
		$this->load->view('admin/index',$data);

		}







	public function viewpage(){

		$data['user']=$this->Admin_show->slide_show('page_tbl');	

			$data['view']='admin/viewpage';
			$this->load->view('admin/index',$data);
		}

		public function add_page(){

			$this->form_validation->set_rules('title','Page','required');
			$this->form_validation->set_rules('title1','Main Title','required');
			$this->form_validation->set_rules('subtitle1','Sub Title','required');
				$this->form_validation->set_rules('content','Content','required');
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  /*  $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); */

					$title=$this->input->post('title');



					$detail = array
					(
			//			'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'),
						'meta_title'=>$this->input->post('meta_title'),
						'meta_key'=>$this->input->post('meta_key'),
						'meta_des'=>$this->input->post('meta_desc'),
						'main_title'=>$this->input->post('title1'),
						'sub_title'=>$this->input->post('subtitle1'),
						'content'=>$this->input->post('content'),
					'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
					$msg=$this->Admin_add->logo_details('page_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Page Created Successfully !';
					}
					else
					{
						$data['error']   = 'Page Created Faild !';
					}
		} 	
			//}

			$data['view']='admin/add_page';
			$this->load->view('admin/index',$data);
		}
		public function page_statuse($id,$update){
			$msg=$this->Admin_status->page_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewpage'));
		}

		}

		public function quick_statuse($id,$update){
			$msg=$this->Admin_status->quick_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewpage'));
		}
		

		}
		public function quickcor_statuse($id,$update){
			$msg=$this->Admin_status->quickcor_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewpage'));
		}
		

		}
		

		public function client_statuse($id,$update){
			$msg=$this->Admin_status->client_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewpage'));
		}
		

		}
		public function headerquick_statuse($id,$update){
			$msg=$this->Admin_status->headerquick_statuse1($id,$update);
			if($msg==0){
				redirect (base_url('web_admin/viewpage'));
			}
		}
		
		public function delete_page($id){

			 $this->db->where('id',$id);
    $this->db->delete('page_tbl');
    redirect(base_url() .'web_admin/viewpage/'.$id);


		}
		public function edit_page($id){

			$this->form_validation->set_rules('title1','Main Title','required');
			$this->form_validation->set_rules('subtitle1','Sub Title','required');
			$this->form_validation->set_rules('title','Title','required');
			//$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


/*			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); */
				$title=$this->input->post('title');
					$detail = array
					(
						'meta_title'=>$this->input->post('meta_title'),
						'meta_key'=>$this->input->post('meta_key'),
						'meta_des'=>$this->input->post('meta_desc'),
						
						'main_title'=>$this->input->post('title1'),
						'sub_title'=>$this->input->post('subtitle1'),
						'title'=>$this->input->post('title'),
						'content'=>$this->input->post('content'),
					'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
			//	}else { 

/*
						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
						$title=$this->input->post('title');
				$detail = array
					(	'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'),
						'meta_title'=>$this->input->post('meta_title'),
						'meta_key'=>$this->input->post('meta_key'),
						'meta_des'=>$this->input->post('meta_des'),
						'main_title'=>$this->input->post('title1'),
						'sub_title'=>$this->input->post('subtitle1'),
					'content'=>$this->input->post('content'),
				'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
			);*/

            //    }
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('page_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Page Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Page Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('page_tbl','id',$id);



		$data['view']='admin/edit_page';
		$this->load->view('admin/index',$data);

		}


		public function viewnews(){

		$data['user']=$this->Admin_show->slide_show('news_tbl');	

			$data['view']='admin/viewnews';
			$this->load->view('admin/index',$data);
		}


			public function add_news(){
			$this->form_validation->set_rules('weblink','Web link', 'required');
	    $this->form_validation->set_rules('title', 'Title', 'required');
	     $this->form_validation->set_rules('mtitle', 'Meta Title', 'required');
	      $this->form_validation->set_rules('mkey', 'Meta Key', 'required');
	        $this->form_validation->set_rules('metadescription', 'Meta Description', 'required');
	      $this->form_validation->set_rules('content', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
		if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
	    else
			{
				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$title=$this->input->post('title');
					$detail = array
					('title'=>$this->input->post('title'),

						
						'metatitle'=>$this->input->post('mtitle'),
						'metakey'=>$this->input->post('mkey'),
						'metadescription'=>$this->input->post('metadescription'),
						'weblink'=>$this->input->post('weblink'),
						'content'=>$this->input->post('content'),
						'image'=>$gallery['file_name'],
						'blog_date'=>date('d-m-Y'),
						'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
						);
						//print_r($detail); die;
						$msg=$this->Admin_add->banner_insert('news_tbl',$detail);
					if($msg==0)
					{
						$data['success'] = 'News Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'News Faild !';
					}
					
				} 	
			}
		$data['view']='admin/add_news';
		$this->load->view('admin/index',$data);
	}



	public function newsa_status1($id,$update){
			$msg=$this->Admin_status->newsa_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewnews'));
		}

		}
		public function delete_newsa($id){

			 $this->db->where('id',$id);
    $this->db->delete('news_tbl');
    redirect(base_url() .'web_admin/viewnews/'.$id);


		}
		public function edit_newsa($id){
			$this->form_validation->set_rules('weblink','Web link', 'required');
			$this->form_validation->set_rules('title','Title','required');
			  $this->form_validation->set_rules('mtitle', 'Meta Title', 'required');
	      $this->form_validation->set_rules('mkey', 'Meta Key', 'required');
	        $this->form_validation->set_rules('metadescription', 'Meta Description', 'required');
		  $this->form_validation->set_rules('content', 'Content', 'required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				$title=$this->input->post('title');
					$detail = array
					(
						
						'title'=>$this->input->post('title'),

					
						'metatitle'=>$this->input->post('mtitle'),
						'metakey'=>$this->input->post('mkey'),
						'metadescription'=>$this->input->post('metadescription'),
						'content'=>$this->input->post('content'),
						'weblink'=>$this->input->post('weblink'),
						'blog_date'=>date('d-m-Y'),
						'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title))));
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
					$title=$this->input->post('title');
				$detail = array
					(	'title'=>$this->input->post('title'),

					
						'metatitle'=>$this->input->post('mtitle'),
						'metakey'=>$this->input->post('mkey'),
						'metadescription'=>$this->input->post('metadescription'),
						'content'=>$this->input->post('content'),
						'image'=>$gallery['file_name'],
						'blog_date'=>date('d-m-Y'),
						'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title))));

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('news_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'News Updated Successfully !';
					}
					else
					{
						$data['error']   = 'News Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('news_tbl','id',$id);



		$data['view']='admin/edit_newsa';
		$this->load->view('admin/index',$data);

		}



		public function viewgallery(){

		$data['user']=$this->Admin_show->slide_show('gallery_tbl');	

			$data['view']='admin/viewgallery';
			$this->load->view('admin/index',$data);
		}









public function viewblog(){

		$data['user']=$this->Admin_show->slide_show('blog_tbl');	

			$data['view']='admin/viewblog';
			$this->load->view('admin/index',$data);
		}

		


		public function viewseo(){

		$data['user']=$this->Admin_show->slide_show('home_blog');	

			$data['view']='admin/viewseo';
			$this->load->view('admin/index',$data);
		}

		
		
	
		
		public function edit_seo($id){

		
			  $this->form_validation->set_rules('mtitle', 'Meta Title', 'required');
	      $this->form_validation->set_rules('mkey', 'Meta Key', 'required');
	        $this->form_validation->set_rules('metadescription', 'Meta Description', 'required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg|ico';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
			
					$detail = array
					(
						
					

					
						'metatitle'=>$this->input->post('mtitle'),
						'metakey'=>$this->input->post('mkey'),
						'metadescription'=>$this->input->post('metadescription')
						);
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				
				$detail = array
					(	

					
						'metatitle'=>$this->input->post('mtitle'),
						'metakey'=>$this->input->post('mkey'),
						'metadescription'=>$this->input->post('metadescription'),
						
						'fevicon'=>$gallery['file_name']
					);

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('home_blog','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Home Seo Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Home Seo Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('home_blog','id',$id);



		$data['view']='admin/edit_seo';
		$this->load->view('admin/index',$data);

		}


		public function viewvendor(){

		$data['user']=$this->Admin_show->slide_show('vendor_tbl');	

			$data['view']='admin/viewvendor';
			$this->load->view('admin/index',$data);
		}

			public function delete_vendor($id){

			 $this->db->where('id',$id);
    $this->db->delete('vendor_tbl');
    redirect(base_url() .'web_admin/viewvendor/'.$id);


		}

		public function add_vendor(){
	    $this->form_validation->set_rules('title', 'Title', 'required');
	   //  $this->form_validation->set_rules('url', 'Url');
	   
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
		if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
	    else
			{
			/*	$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());*/
			//	}
			//	else { 
				//	$gallery = $this->upload->data(); 
					$title=$this->input->post('title');
					$detail = array
					('title'=>$this->input->post('title')

						
					//	'url'=>$this->input->post('url'),
					
					//	'image'=>$gallery['file_name']
						
						);
						//print_r($detail); die;
				
				
				$msg=$this->Admin_add->alearady_exitquery_insert('vendor_tbl',['title'=>$title],$detail);
              if(!count($msg)) {
				if($msg==0) {
					$data['success']= 'Amenities inserted successfully.';
					} else {
					$data['error']= 'Amenitiesinserted unsuccessfully.';
				}
				} else {
				$data['error']= 'This Amenities already exist.';
				}
				
				
				
				/*	$msg=$this->Admin_add->banner_insert('vendor_tbl',$detail);
					if($msg==0)
					{
						$data['success'] = 'Amenities Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Amenities Failed !';
					}*/
					
			//	} 	
			}
		$data['view']='admin/add_vendor';
		$this->load->view('admin/index',$data);
	}


		
		
	
		
		public function edit_vendor($id){

		
			 $this->form_validation->set_rules('title', 'Title', 'required');
	     $this->form_validation->set_rules('url', 'Url');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


					$detail = array
					(
						
					

					
						'title'=>$this->input->post('title')
					//	'url'=>$this->input->post('url')
						
						);
			

						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('vendor_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Amenities Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Amenities Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('vendor_tbl','id',$id);



		$data['view']='admin/edit_vendor';
		$this->load->view('admin/index',$data);

		}





























	/*----------------------------------------- end add parameter ---------------------------------- */






public function viewcountry(){

		$data['user']=$this->Admin_show->slide_show('countries');	

			$data['view']='admin/viewcountry';
			$this->load->view('admin/index',$data);
		}

		public function add_country(){

			$this->form_validation->set_rules('scord','Short Code','required');
				$this->form_validation->set_rules('country_name','Country','required');
			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
						//	$title=$this->input->post('country_name');
						$detail = array
					(
						
						'sortname'=>$this->input->post('scord'),
						'name'=>$this->input->post('country_name')
					

					//'income_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('countries',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Country Added Successfully !';
					}
					else
					{
						$data['error']   = 'Country Updated Faild !';
					}
			
			}

			$data['view']='admin/add_country';
			$this->load->view('admin/index',$data);
		}
		
		public function delete_country($id){

			 $this->db->where('id',$id);
    $this->db->delete('countries');
    redirect(base_url() .'web_admin/viewcountry/'.$id);


		}
		public function edit_country($id){

		$this->form_validation->set_rules('scord','Short Code','required');
		$this->form_validation->set_rules('country_name','Country','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				//$title=$this->input->post('income');
					$detail = array
					(
						
						'sortname'=>$this->input->post('scord'),
						'income'=>$this->input->post('country_name')
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('countries','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Country Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Country Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('countries','id',$id);



		$data['view']='admin/edit_country';
		$this->load->view('admin/index',$data);

		}

public function viewstate(){

		$data['user']=$this->Admin_show->slide_show('states');	
		$data['country_show']=$this->Admin_show->slide_show('countries');	

			$data['view']='admin/viewstate';
			$this->load->view('admin/index',$data);
		}

		public function add_state(){

			$data['country_show']=$this->Admin_show->slide_show('countries');

			$this->form_validation->set_rules('state','State','required');
			
			
			$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('state');
						$detail = array
					(
						'country_id'=>$this->input->post('country'),
						'name'=>$this->input->post('state')
						
					

					
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('states',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'State Added Successfully !';
					}
					else
					{
						$data['error']   = 'State Added Faild !';
					}
			
			}

			$data['view']='admin/add_state';
			$this->load->view('admin/index',$data);
		}
		
		public function delete_state($id){

			 $this->db->where('id',$id);
    $this->db->delete('state_tbl');
    redirect(base_url() .'web_admin/viewstate/'.$id);


		}
		public function edit_state($id){

					$data['country_show']=$this->Admin_show->slide_show('countries');

			$this->form_validation->set_rules('state','State','required');
			

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('cast_name');
					$detail = array
					(
						
					'country_id'=>$this->input->post('country'),
						'name'=>$this->input->post('state')
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('states','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'State Updated Successfully !';
					}
					else
					{
						$data['error']   = 'State Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('states','id',$id);



		$data['view']='admin/edit_state';
		$this->load->view('admin/index',$data);

		}





public function viewcity(){

		//$data['country_show']=$this->Admin_show->slide_show('contries');
		$data['state']=$this->Admin_show->slide_show('states');	
		$data['cities']=$this->Admin_show->slide_show('cities');	
			

			$data['view']='admin/viewcity';
			$this->load->view('admin/index',$data);
		}

		public function add_city(){

			$data['state']=$this->Admin_show->slide_show('states');

			$this->form_validation->set_rules('city','City','required');
			
			
			$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							//$title=$this->input->post('scast_name');
						$detail = array
					(
					
						'state_id'=>$this->input->post('state'),
						'name'=>$this->input->post('city')
						
					

				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('cities',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'City Added Successfully !';
					}
					else
					{
						$data['error']   = 'CIty Added Faild !';
					}
			
			}

			$data['view']='admin/add_city';
			$this->load->view('admin/index',$data);
		}
		
		public function delete_city($id){

			 $this->db->where('id',$id);
    $this->db->delete('cities');
    redirect(base_url() .'web_admin/viewcity/'.$id);


		}
		public function edit_city($id){

		
		$data['state']=$this->Admin_show->slide_show('states');

			$this->form_validation->set_rules('City','City','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				//$title=$this->input->post('scast_name');
					$detail = array
					(
						
					'state_id'=>$this->input->post('state'),
						'name'=>$this->input->post('city')
						
					//'sub_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('cities','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'City Updated Successfully !';
					}
					else
					{
						$data['error']   = 'City Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('cities','id',$id);



		$data['view']='admin/edit_city';
		$this->load->view('admin/index',$data);

		}




public function viewpagead(){

		//$data['country_show']=$this->Admin_show->slide_show('contries');
		$data['page']=$this->Admin_show->slide_show('page_tbl');	
		$data['pagead']=$this->Admin_show->slide_show('pagead_tbl');	
			

			$data['view']='admin/viewpagead';
			$this->load->view('admin/index',$data);
		}

		public function add_pagead(){

			$data['page']=$this->Admin_show->slide_show('page_tbl');	

			$this->form_validation->set_rules('title','Title','required');
			
			
			$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				   $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
							
						$detail = array
					(
					
						'page_id'=>$this->input->post('page'),
						'title'=>$this->input->post('title'),
						'page_ad'=>$gallery['file_name']

						
					

				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('pagead_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Page Advertisment Added Successfully !';
					}
					else
					{
						$data['error']   = 'Page Advertisment Added Faild !';
					}
			
			}
		}

			$data['view']='admin/add_pagead';
			$this->load->view('admin/index',$data);
		}
		
		public function delete_pagead($id){

			 $this->db->where('id',$id);
    $this->db->delete('pagead_tbl');
    redirect(base_url() .'web_admin/viewpagead/'.$id);


		}
		public function pagead_statuse($id,$update){

		$msg=$this->Admin_status->pagead_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewpagead'));
		}


	}
		

		public function edit_pagead($id){

	
			
		$data['page']=$this->Admin_show->slide_show('page_tbl');

		$this->form_validation->set_rules('title','Title','required');
	
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					('page_id'=>$this->input->post('page'),
						'title'=>$this->input->post('title')
					);
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				$detail = array
					('page_id'=>$this->input->post('page'),
						'title'=>$this->input->post('title'),
						

						'page_ad'=>$gallery['file_name']
				);

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('pagead_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	
			$data['user']=$this->Admin_edit->slide_show_e('pagead_tbl','id',$id);
			$data['view']='admin/edit_pagead';
			$this->load->view('admin/index',$data);


	}


		
public function viewad(){

		//$data['country_show']=$this->Admin_show->slide_show('contries');
		//$data['page']=$this->Admin_show->slide_show('page_tbl');	
		$data['adver']=$this->Admin_show->slide_show('advertisment');	
			

			$data['view']='admin/viewad';
			$this->load->view('admin/index',$data);
		}

		public function add_ad(){

				

			$this->form_validation->set_rules('title2','Url','required');
			
			
			$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				   $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
							
						$detail = array
					(
					
						
						'title'=>$this->input->post('title'),
						'image'=>$gallery['file_name']

						
					

				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('advertisment',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Advertisment Added Successfully !';
					}
					else
					{
						$data['error']   = 'Advertisment Added Faild !';
					}
			
			}
		}

			$data['view']='admin/add_ad';
			$this->load->view('admin/index',$data);
		}
		
		public function delete_ad($id){

			 $this->db->where('id',$id);
    $this->db->delete('advertisment');
    redirect(base_url() .'web_admin/viewad/'.$id);


		}
		public function ad_statuse($id,$update){

		$msg=$this->Admin_status->ad_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewad'));
		}


	}
		

		public function edit_ad($id){

	
			
		//$data['page']=$this->Admin_show->slide_show('page_tbl');

		$this->form_validation->set_rules('title2','Url','required');
	
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					(
						'title'=>$this->input->post('title')
					);
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				$detail = array
					(
						'title'=>$this->input->post('title'),
						

						'image'=>$gallery['file_name']
				);

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('advertisment','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	
			$data['user']=$this->Admin_edit->slide_show_e('advertisment','id',$id);
			$data['view']='admin/edit_ad';
			$this->load->view('admin/index',$data);


	}


		
public function viewpackage(){

		$data['user']=$this->Admin_show->slide_show('package_tbl');	

			$data['view']='admin/viewpackage';
			$this->load->view('admin/index',$data);
		}

		public function add_package(){

			$this->form_validation->set_rules('package','Package','required');
			$this->form_validation->set_rules('price','Price','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('package');
						$detail = array
					(
						
						'package_name'=>$this->input->post('package'),
						'price'=>$this->input->post('price'),
					

					'package_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('package_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = ' Package Added Successfully !';
					}
					else
					{
						$data['error']   = 'Package Updated Faild !';
					}
			
			}

			$data['view']='admin/add_package';
			$this->load->view('admin/index',$data);
		}
		public function package_statuse($id,$update){
			$msg=$this->Admin_status->package_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewpackage'));
		}

		}
		public function delete_package($id){

			 $this->db->where('id',$id);
    $this->db->delete('package_tbl');
    redirect(base_url() .'web_admin/viewpackage/'.$id);


		}
		public function edit_package($id){

				$this->form_validation->set_rules('package','Package','required');
				$this->form_validation->set_rules('price','Price','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('package');
					$detail = array
					(
							'package_name'=>$this->input->post('package'),
					'price'=>$this->input->post('price'),
						
					'package_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('package_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Package Added Successfully !';
					}
					else
					{
						$data['error']   = 'Package Added Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('package_tbl','id',$id);



		$data['view']='admin/edit_package';
		$this->load->view('admin/index',$data);

		}

		public function viewprofit(){

		$data['user']=$this->Admin_show->slide_show('benefit_tbl');	
		$data['package_show']=$this->Admin_show->slide_show('package_tbl');	

			$data['view']='admin/viewprofit';
			$this->load->view('admin/index',$data);
		}

		public function add_benefit(){

			$data['package_show']=$this->Admin_show->slide_show('package_tbl');

			$this->form_validation->set_rules('benefit','Benefit','required');
			
			
			$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							//$title=$this->input->post('cast_cat');
						$detail = array
					(
						'package_id'=>$this->input->post('package'),
						'benefit'=>$this->input->post('benefit')
						
					

					//'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('benefit_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Benefit Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Benefit Updated Faild !';
					}
			
			}

			$data['view']='admin/add_benefit';
			$this->load->view('admin/index',$data);
		}
		public function benefit_statuse($id,$update){
			$msg=$this->Admin_status->benefit_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewprofit'));
		}

		}
		public function delete_benefit($id){

			 $this->db->where('id',$id);
    $this->db->delete('benefit_tbl');
    redirect(base_url() .'web_admin/viewprofit/'.$id);


		}
		public function edit_benefit($id){

			$data['package_show']=$this->Admin_show->slide_show('package_tbl');	

				$this->form_validation->set_rules('benefit','Benefit','required');

		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				//$title=$this->input->post('cast_name');
					$detail = array
					(
						
					'package_id'=>$this->input->post('package'),
					'benefit'=>$this->input->post('benefit'),
						
					//'cast_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('benefit_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Benefit Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Benefit Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('benefit_tbl','id',$id);



		$data['view']='admin/edit_benefit';
		$this->load->view('admin/index',$data);

		}

		public function viewpregister(){

			$data['package1']=$this->Admin_show->slide_show('package_tbl');

			$data['user']=$this->Admin_show->premimimreg_show('registration');	
			$data['view']='admin/viewpregister';
		$this->load->view('admin/index',$data);

		}

		public function viewfregister(){

			$data['package1']=$this->Admin_show->slide_show('package_tbl');

			$data['user']=$this->Admin_show->freereg_show('registration');	
			$data['view']='admin/viewfregister';
		$this->load->view('admin/index',$data);

		}
		

		public function viewfemaleregister(){

			$data['package1']=$this->Admin_show->slide_show('package_tbl');

			$data['user']=$this->Admin_show->femalereg_show('registration');	
			$data['view']='admin/viewfemaleregister';
		$this->load->view('admin/index',$data);

		}


		public function viewmaleregister(){

			$data['package1']=$this->Admin_show->slide_show('package_tbl');

			$data['user']=$this->Admin_show->malereg_show('registration');	
			$data['view']='admin/viewmaleregister';
		$this->load->view('admin/index',$data);

		}

		public function viewallmaleregister($id){

			$data['package1']=$this->Admin_show->slide_show('package_tbl');
			$data['height']=$this->Admin_show->slide_show('height_tbl');
			$data['weight']=$this->Admin_show->slide_show('weight_tbl');
			$data['relation']=$this->Admin_show->slide_show('religion_tbl');
			$data['subcast']=$this->Admin_show->slide_show('subcast');
			$data['cast']=$this->Admin_show->slide_show('cast_tbl');
			$data['castcat']=$this->Admin_show->slide_show('cast_cat_tbl');
			$data['income']=$this->Admin_show->slide_show('income_tbl');
			$data['language']=$this->Admin_show->slide_show('lang_tbl');
			$data['occuption']=$this->Admin_show->slide_show('occuption_tbl');
			$data['education']=$this->Admin_show->slide_show('edu_tbl');	
			$data['edusub']=$this->Admin_show->slide_show('edusub_tbl');	
			$data['user']=$this->Admin_show->register_show('registration','id',$id);	
			$data['view']='admin/viewallmaleregister';
		$this->load->view('admin/index',$data);

		}

public function viewallfemaleregister($id){

			$data['package1']=$this->Admin_show->slide_show('package_tbl');
			$data['height']=$this->Admin_show->slide_show('height_tbl');
			$data['weight']=$this->Admin_show->slide_show('weight_tbl');
			$data['relation']=$this->Admin_show->slide_show('religion_tbl');
			$data['subcast']=$this->Admin_show->slide_show('subcast');
			$data['cast']=$this->Admin_show->slide_show('cast_tbl');
			$data['castcat']=$this->Admin_show->slide_show('cast_cat_tbl');
			$data['income']=$this->Admin_show->slide_show('income_tbl');
			$data['language']=$this->Admin_show->slide_show('lang_tbl');
			$data['occuption']=$this->Admin_show->slide_show('occuption_tbl');
			$data['education']=$this->Admin_show->slide_show('edu_tbl');	
			$data['edusub']=$this->Admin_show->slide_show('edusub_tbl');	
			$data['user']=$this->Admin_show->register_show('registration','id',$id);	
			$data['view']='admin/viewallfemaleregister';
		$this->load->view('admin/index',$data);

		}

		

	

		public function add_register(){

			$this->form_validation->set_rules('membership','Member Ship','required');
			$this->form_validation->set_rules('username','User Name','required');
			$this->form_validation->set_rules('email','Email','required');
			$this->form_validation->set_rules('password','Password','required');
				$this->form_validation->set_rules('mobile','Mobile','required');
			
			

			
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							//$title=$this->input->post('package');
					$chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
			$auto =	substr(str_shuffle($chars),0,3 );
				$auto='Shubh-'.$auto;

						$detail = array
					(
						
						'package'=>$this->input->post('membership'),
						'u_name'=>$this->input->post('username'),
						'u_email'=>$this->input->post('email'),
						'u_password'=>$this->input->post('password'),
						'mobile'=>$this->input->post('mobile'),
						'profile_id'=>strtolower($auto),
						'gender'=>$this->input->post('gender')
					

					//'package_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('registration',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Registration Create Successfully !';
					}
					else
					{
						$data['error']   = 'Registration Create  Updated Faild !';
					}
			
			}

			$data['package1']=$this->Admin_show->slide_show('package_tbl');
		$data['view']='admin/add_register';
		$this->load->view('admin/index',$data);	
		}






		public function packagemember_statuse($id,$update){
			$msg=$this->Admin_status->packagemember_statuse1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewregister'));
		}

		}

	public function delete_register($id){

			 $this->db->where('id',$id);
    $this->db->delete('registration');
    redirect(base_url() .'web_admin/viewregister/'.$id);


		}

		public function viewallregister(){

			$data['package1']=$this->Admin_show->slide_show('package_tbl');
			$data['height']=$this->Admin_show->slide_show('height_tbl');
			$data['weight']=$this->Admin_show->slide_show('weight_tbl');
			$data['relation']=$this->Admin_show->slide_show('religion_tbl');
			$data['subcast']=$this->Admin_show->slide_show('subcast');
			$data['cast']=$this->Admin_show->slide_show('cast_tbl');
			$data['castcat']=$this->Admin_show->slide_show('cast_cat_tbl');
			$data['income']=$this->Admin_show->slide_show('income_tbl');
			$data['language']=$this->Admin_show->slide_show('lang_tbl');
			$data['occuption']=$this->Admin_show->slide_show('occuption_tbl');
			$data['education']=$this->Admin_show->slide_show('edu_tbl');	
			$data['edusub']=$this->Admin_show->slide_show('edusub_tbl');	
			//$data['user']=$this->Admin_show->register_show('registration','id',$id);	
			$data['view']='admin/viewallregister';
		$this->load->view('admin/index',$data);

		}

		public function viewallfregister($id){

			$data['package1']=$this->Admin_show->slide_show('package_tbl');
			$data['height']=$this->Admin_show->slide_show('height_tbl');
			$data['weight']=$this->Admin_show->slide_show('weight_tbl');
			$data['relation']=$this->Admin_show->slide_show('religion_tbl');
			$data['subcast']=$this->Admin_show->slide_show('subcast');
			$data['cast']=$this->Admin_show->slide_show('cast_tbl');
			$data['castcat']=$this->Admin_show->slide_show('cast_cat_tbl');
			$data['income']=$this->Admin_show->slide_show('income_tbl');
			$data['language']=$this->Admin_show->slide_show('lang_tbl');
			$data['occuption']=$this->Admin_show->slide_show('occuption_tbl');
			$data['education']=$this->Admin_show->slide_show('edu_tbl');	
			$data['edusub']=$this->Admin_show->slide_show('edusub_tbl');	
			$data['user']=$this->Admin_show->register_show('registration','id',$id);	
			$data['view']='admin/viewallfregister';
		$this->load->view('admin/index',$data);

		}

public function viewallpregister($id){

			$data['package1']=$this->Admin_show->slide_show('package_tbl');
			$data['height']=$this->Admin_show->slide_show('height_tbl');
			$data['weight']=$this->Admin_show->slide_show('weight_tbl');
			$data['relation']=$this->Admin_show->slide_show('religion_tbl');
			$data['subcast']=$this->Admin_show->slide_show('subcast');
			$data['cast']=$this->Admin_show->slide_show('cast_tbl');
			$data['castcat']=$this->Admin_show->slide_show('cast_cat_tbl');
			$data['income']=$this->Admin_show->slide_show('income_tbl');
			$data['language']=$this->Admin_show->slide_show('lang_tbl');
			$data['occuption']=$this->Admin_show->slide_show('occuption_tbl');
			$data['education']=$this->Admin_show->slide_show('edu_tbl');	
			$data['edusub']=$this->Admin_show->slide_show('edusub_tbl');	
			$data['user']=$this->Admin_show->register_show('registration','id',$id);	
			$data['view']='admin/viewallpregister';
		$this->load->view('admin/index',$data);

		}



		



































public function logoandcontact(){

		$this->form_validation->set_rules('webname', 'Web Name', 'required');
		$this->form_validation->set_rules('email','Primary Email','required');
		$this->form_validation->set_rules('email2','Secondry Email','required');
		$this->form_validation->set_rules('contactno','Contact Number','required');
		$this->form_validation->set_rules('content','Address','required');
		$this->form_validation->set_rules('open','Open Hours','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					('webname'=>$this->input->post('webname'),
						'email'=>$this->input->post('email'),
						'email1'=>$this->input->post('email2'),
						'mobile'=>$this->input->post('contactno'),
						'address'=>$this->input->post('content'),
						

						'logo'=>$gallery['file_name']
					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('conact_table',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			}




		$data['view']='admin/logoandcontact';
		$this->load->view('admin/index',$data);
	}

	public function viewlogo(){

		$data['user']=$this->Admin_show->show_logo('conact_table');

		$data['view']='admin/viewlogo';
		$this->load->view('admin/index',$data);
	}
	public function logo_status11($id,$update){

		$msg=$this->Admin_status->logo_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewlogo'));
		}


	}
	public function logo_delete($id){
		$msg=$this->Admin_delete->logo_deletes('conact_table','id',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
			$data['user']=$this->Admin_show->show_logo('conact_table');
		//$data['user']=$this->Admin_show->menucate_show('cat');
		
		
		$data['view']='admin/viewlogo';
		$this->load->view('admin/index',$data);

	}
	public function edit_logo($id){
		$image="";
		$image1="";
	
		$this->form_validation->set_rules('sitename', 'Site Name', 'required');
	//	$this->form_validation->set_rules('webname', 'Web Name', 'required');
	/*	$this->form_validation->set_rules('email','Primary Email','required|valid_email');
		$this->form_validation->set_rules('email2','Phone no','required');
		$this->form_validation->set_rules('contactno','Contact Number','required');
		$this->form_validation->set_rules('content','Address','required');
		$this->form_validation->set_rules('content2','Address2','required');
		//$this->form_validation->set_rules('account','Account No','required');
			$this->form_validation->set_rules('facebook','Facebook','required');
			$this->form_validation->set_rules('twitter','Twitter','required');
			$this->form_validation->set_rules('google','Google','required');
			$this->form_validation->set_rules('youtube','Youtube','required');
			$this->form_validation->set_rules('instagram','Instagram','required');*/
	
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


					$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|doc|pdf|docx|png|jpeg|gif';
				$config['max_size']      = 102400; 
				$config['encrypt_name'] = true; 
				$this->load->library('upload', $config);
				$data['user']=$this->Update_model->view_query('conact_table',array('id'=>$id));
				if ($this->upload->do_upload('file')=="") {
					$image=$data['user']->logo;
					} else {
					$path='upload/img/'.$data['user']->logo;	
					unlink($path);	
					$fileData = $this->upload->data();
					$image = $fileData['file_name'];
				}

				if ($this->upload->do_upload('file1')=="") {
					$image1=$data['user']->logo1;
					} else {
					$path1='upload/img/'.$data['user']->logo1;	
					unlink($path1);	
					$fileData1 = $this->upload->data();
					$image1 = $fileData1['file_name'];
				}


/*			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					('webname'=>$this->input->post('webname'),
						'wel1'=>$this->input->post('sitename'),
						'email'=>$this->input->post('email'),
						'email1'=>$this->input->post('email2'),
						'mobile'=>$this->input->post('contactno'),
						'address'=>$this->input->post('content'),
						'address2'=>$this->input->post('content2'),
                    	'account'=>$this->input->post('account'),
						'facebook'=>$this->input->post('facebook'),
						'twitter'=>$this->input->post('twitter'),
						'youtube'=>$this->input->post('youtube'),
						'google'=>$this->input->post('google'),
						'instagram'=>$this->input->post('instagram')
					);
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); */
				$detail = array
					(
						'webname'=>$this->input->post('webname'),
					'wel1'=>$this->input->post('sitename'),
						'email'=>$this->input->post('email'),
						'email1'=>$this->input->post('email2'),
						'mobile'=>$this->input->post('contactno'),
						'address'=>$this->input->post('content'),
						'rera'=>$this->input->post('rera'),
						'gst'=>$this->input->post('gst'),
						'address2'=>$this->input->post('content2'),
	//						'account'=>$this->input->post('account'),
						'facebook'=>$this->input->post('facebook'),
						'twitter'=>$this->input->post('twitter'),
						'youtube'=>$this->input->post('youtube'),
						'google'=>$this->input->post('google'),
						'instagram'=>$this->input->post('instagram'),
						'homeyoutube'=>$this->input->post('homeyoutube'),
						

						'logo1'=>$image1,
						'logo'=>$image
				);

//}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->logo_edetails('conact_table','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	
			$data['user']=$this->Admin_edit->logo_e_show('conact_table','id',$id);
			$data['view']='admin/edit_logo';
			$this->load->view('admin/index',$data);


	}






	public function viewmenu(){

		$data['user']=$this->Admin_show->menus_show('menus');

		$data['view']='admin/viewmenu';
		$this->load->view('admin/index',$data);
	}

	public function add_menu(){
	  $this->form_validation->set_rules('menu', 'Menu', 'required');
	    $this->form_validation->set_rules('fasting', 'Fasting required', 'required');
	      $this->form_validation->set_rules('report', 'Report Available', 'required');
	        $this->form_validation->set_rules('price', 'Price', 'required');
	          $this->form_validation->set_rules('oprice', 'Offer Price', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
					'fasting'=>$this->input->post('fasting'),
					'report_availble'=>$this->input->post('report'),
					'price'=>$this->input->post('price'),
					'offer_price'=>$this->input->post('oprice'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_menu('menus',$array);
				if($msg==0) {
					$data['success']='Parameter Inserted Successfully';
				} else {
					$data['error']='Parameter Inserted Faild';
				}
			}
		
		$data['view']='admin/add_menu';
		$this->load->view('admin/index',$data);
	}
	public function menu_status1($id,$update){
	    
		$msg=$this->Admin_status->menu_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/viewmenu/'));
		}
	}
	public function menu_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('menus');
    redirect(base_url() .'health_admin/viewmenu/'.$id);
	
	}
	public function edit_menu($id){
		$this->form_validation->set_rules('menu', 'Menu', 'required');
	  
         $this->form_validation->set_rules('fasting', 'Fasting required', 'required');
	      $this->form_validation->set_rules('report', 'Report Available', 'required');
	        $this->form_validation->set_rules('price', 'Price', 'required');
	          $this->form_validation->set_rules('oprice', 'Offer Price', 'required');
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
					'fasting'=>$this->input->post('fasting'),
					'report_availble'=>$this->input->post('report'),
					'price'=>$this->input->post('price'),
					'offer_price'=>$this->input->post('oprice'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_menus('menus','id',$array,$id);
				if($msg==0) {
					$data['success']='Menu Updated Successfully';
				} else {
					$data['error']='Menu Updated Faild';
				}
			}
		$data['user11']=$this->Admin_edit->menu_show_edit('menus','id',$id);	
		$data['view']='admin/edit_menu';
		$this->load->view('admin/index',$data);
	}
	/*-----------------------------------------------------------------------*/
	public function viewsmenu(){

		$data['user']=$this->Admin_show->smenus_show('smenu_tbl');
		$data['select']=$this->Admin_show->sm_show('menus');

		$data['view']='admin/viewsmenu';
		$this->load->view('admin/index',$data);
	}
	public function add_smenu(){
			$data['select']=$this->Admin_show->sm_show('menus');

	  $this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
	  $this->form_validation->set_rules('scontent', 'Sub Content', 'required');
	  $this->form_validation->set_rules('offer', 'Offer', 'required');
	  $this->form_validation->set_rules('loffer', 'Limited Offer', 'required');
	  $this->form_validation->set_rules('title', 'Title', 'required');
	  $this->form_validation->set_rules('content', 'Content', 'required');
	  $this->form_validation->set_rules('gender', 'Gender', 'required');
	  $this->form_validation->set_rules('fastingtime', 'Fasting time', 'required');
	  $this->form_validation->set_rules('reportingtime', 'Reporting time', 'required');
	   $this->form_validation->set_rules('footer_content', 'Footer Content', 'required');
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('sub_menu');
				$array=array('s_menu_name'=>$this->input->post('sub_menu'),
					'menu_id'=>$this->input->post('menu'),
					'scontent'=>$this->input->post('scontent'),
					'offer'=>$this->input->post('offer'),
					'loffer'=>$this->input->post('loffer'),
					'title'=>$this->input->post('title'),
					'content'=>$this->input->post('content'),
					'gender'=>$this->input->post('gender'),
					'fastingtime'=>$this->input->post('fastingtime'),
					'reportingtime'=>$this->input->post('reportingtime'),
					'footer_content'=>$this->input->post('footer_content'),

				
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('smenu_tbl',$array);
				if($msg==0) {
					$data['success']='Sub Parameter Inserted Successfully';
				} else {
					$data['error']='Sub Parameter Inserted Faild';
				}
			}
		
		$data['view']='admin/add_smenu';
		$this->load->view('admin/index',$data);
	}
	public function smenu_status1($id,$update){
	    
		$msg=$this->Admin_status->smenu_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/viewsmenu/'));
		}
	}
	public function smenu_delete($id){
		 $this->db->where('s_id',$id);
    $this->db->delete('smenu_tbl');
    redirect(base_url() .'health_admin/viewsmenu/'.$id);
	
	}
	public function edit_smenu($id){
		$this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
		  $this->form_validation->set_rules('scontent', 'Sub Content', 'required');
	  $this->form_validation->set_rules('offer', 'Offer', 'required');
	  $this->form_validation->set_rules('loffer', 'Limited Offer', 'required');
	  $this->form_validation->set_rules('title', 'Title', 'required');
	  $this->form_validation->set_rules('content', 'Content', 'required');
	  $this->form_validation->set_rules('gender', 'Gender', 'required');
	  $this->form_validation->set_rules('fastingtime', 'Fasting time', 'required');
	  $this->form_validation->set_rules('footer_content', 'Footer Content', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('sub_menu');
				$array=array('s_menu_name'=>$this->input->post('sub_menu'),
					'menu_id'=>$this->input->post('menu'),
					'scontent'=>$this->input->post('scontent'),
					'offer'=>$this->input->post('offer'),
					'loffer'=>$this->input->post('loffer'),
					'content'=>$this->input->post('content'),
					'gender'=>$this->input->post('gender'),
					'title'=>$this->input->post('title'),
					'fastingtime'=>$this->input->post('fastingtime'),
					'reportingtime'=>$this->input->post('reportingtime'),
					'footer_content'=>$this->input->post('footer_content'),
				
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('smenu_tbl','s_id',$array,$id);
				if($msg==0) {
					$data['success']='Sub Parameter Updated Successfully';
				} else {
					$data['error']='Sub Parameter Updated Faild';
				}
			}
			$data['select']=$this->Admin_show->sm_show('menus');
		$data['user11']=$this->Admin_edit->smenu_show_edit('smenu_tbl','s_id',$id);	
		$data['view']='admin/edit_smenu';
		$this->load->view('admin/index',$data);
	}
/*------------------------------------- Package menu --------------------------------------*/

public function viewmenup(){

		$data['user']=$this->Admin_show->menus_show('menusp');

		$data['view']='admin/viewmenup';
		$this->load->view('admin/index',$data);
	}

	public function add_menup(){
	  $this->form_validation->set_rules('menu', 'Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_menu('menusp',$array);
				if($msg==0) {
					$data['success']='Package Inserted Successfully';
				} else {
					$data['error']='Package Inserted Faild';
				}
			}
		
		$data['view']='admin/add_menup';
		$this->load->view('admin/index',$data);
	}
	public function menup_status1($id,$update){
	    
		$msg=$this->Admin_status->menup_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/viewmenup/'));
		}
	}
	public function menup_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('menusp');
    redirect(base_url() .'health_admin/viewmenup/'.$id);
	
	}
	public function edit_menup($id){
		$this->form_validation->set_rules('menu', 'Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_menus('menusp','id',$array,$id);
				if($msg==0) {
					$data['success']='Menu Package Updated Successfully';
				} else {
					$data['error']='Menu Package Updated Faild';
				}
			}
		$data['user11']=$this->Admin_edit->menu_show_edit('menusp','id',$id);	
		$data['view']='admin/edit_menup';
		$this->load->view('admin/index',$data);
	}
/*-----------------------------------------------------------------------*/
	public function viewsmenup(){

		$data['user']=$this->Admin_show->smenus_show('smenup_tbl');
		$data['select']=$this->Admin_show->sm_show('menusp');

		$data['view']='admin/viewsmenup';
		$this->load->view('admin/index',$data);
	}
	public function add_smenup(){
			$data['select']=$this->Admin_show->sm_show('menusp');
	  $this->form_validation->set_rules('precautions','precautions','required');
	 
	  $this->form_validation->set_rules('scontent', 'Sub Content', 'required');
	  $this->form_validation->set_rules('offer', 'Offer', 'required');
	  $this->form_validation->set_rules('loffer', 'Limited Offer', 'required');
	  $this->form_validation->set_rules('title', 'Title', 'required');
	  $this->form_validation->set_rules('content', 'Content', 'required');
	  $this->form_validation->set_rules('gender', 'Gender', 'required');
	  $this->form_validation->set_rules('fastingtime', 'Fasting time', 'required');
	  $this->form_validation->set_rules('reportingtime', 'Reporting time', 'required');
	   $this->form_validation->set_rules('footer_content', 'Content', 'required');
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('sub_menu');
				$array=array(//'s_menu_name'=>$this->input->post('sub_menu'),
					'menu_id'=>$this->input->post('menu'),
					'precautions'=>$this->input->post('precautions'),
					'scontent'=>$this->input->post('scontent'),
					'offer'=>$this->input->post('offer'),
					'title'=>$this->input->post('title'),
					'loffer'=>$this->input->post('loffer'),
					'content'=>$this->input->post('content'),
					'gender'=>$this->input->post('gender'),
					'fastingtime'=>$this->input->post('fastingtime'),
					'reportingtime'=>$this->input->post('reportingtime'),
					'footer_content'=>$this->input->post('footer_content'),
				
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('smenup_tbl',$array);
				if($msg==0) {
					$data['success']='Package Content Inserted Successfully';
				} else {
					$data['error']='Package Content Inserted Faild';
				}
			}
		
		$data['view']='admin/add_smenup';
		$this->load->view('admin/index',$data);
	}
	public function smenup_status1($id,$update){
	    
		$msg=$this->Admin_status->smenup_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/viewsmenup/'));
		}
	}
	public function smenup_delete($id){
		 $this->db->where('s_id',$id);
    $this->db->delete('smenup_tbl');
    redirect(base_url() .'health_admin/viewsmenup/'.$id);
	
	}
	public function edit_smenup($id){
		//$this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
		  $this->form_validation->set_rules('precautions','precautions','required');
		  $this->form_validation->set_rules('scontent', 'Sub Content', 'required');
	  $this->form_validation->set_rules('offer', 'Offer', 'required');
	  $this->form_validation->set_rules('loffer', 'Limited Offer', 'required');
	  $this->form_validation->set_rules('title', 'Title', 'required');
	  $this->form_validation->set_rules('content', 'Content', 'required');
	  $this->form_validation->set_rules('gender', 'Gender', 'required');
	  $this->form_validation->set_rules('fastingtime', 'Fasting time', 'required');
	     $this->form_validation->set_rules('footer_content', 'Content', 'required');
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('sub_menu');
				$array=array(//'s_menu_name'=>$this->input->post('sub_menu'),
					'precautions'=>$this->input->post('precautions'),
					'menu_id'=>$this->input->post('menu'),
					'scontent'=>$this->input->post('scontent'),
					'offer'=>$this->input->post('offer'),
					'loffer'=>$this->input->post('loffer'),
					'content'=>$this->input->post('content'),
					'gender'=>$this->input->post('gender'),
					'title'=>$this->input->post('title'),
					'fastingtime'=>$this->input->post('fastingtime'),
					'reportingtime'=>$this->input->post('reportingtime'),
					'footer_content'=>$this->input->post('footer_content'),
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('smenup_tbl','s_id',$array,$id);
				if($msg==0) {
					$data['success']='Package Content Updated Successfully';
				} else {
					$data['error']='Package Content Updated Faild';
				}
			}
			$data['select']=$this->Admin_show->sm_show('menusp');
		$data['user11']=$this->Admin_edit->smenu_show_edit('smenup_tbl','s_id',$id);	
		$data['view']='admin/edit_smenup';
		$this->load->view('admin/index',$data);
	}
/*----------------------------------------------------- add parameter ------------------------------------------------*/

	public function add_para($id){

	
		//$data['usersp']=$this->Admin_show->get_parameter('smenu_tbl');	
		//$data['roomservice']=$this->Admin_show->show_rservice('tbl_roomservice');
		$this->form_validation->set_rules('parameter1','Parameter','required');
		$this->form_validation->set_rules('sub','Sub Parameter','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$array = array(
				'parameter' =>$this->input->post('parameter1'),
				'subpara' =>$this->input->post('sub'),
				'package_id' =>$this->input->post('package_id')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('para_meter',$array);
				if($msg==0) {
					$data['success']=' Parameter Added Successfully';
				} else {
					$data['error']='Parameter Added Faild';
				}
			}

$data['parameter']=$this->Admin_show->show_parame('para_meter','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('menusp','id',$id);
		$data['users']=$this->Admin_show->get_parameter('menus');
		$data['parausers']=$this->Admin_show->get_parameter('mpara_meter');
		$data['userssub']=$this->Admin_show->get_parameter('smenu_tbl');

		$data['view']='admin/add_para';
		$this->load->view('admin/index',$data);

	}


	public function ajaxdata1para(){
	    $result=$this->input->post('parameter1');
		$data['view']=$this->Admin_show->ajaxdata_show1para('smenu_tbl','menu_id',$result);
		 echo "<select>";
		 echo "<option>Please Selct</option>";
		foreach($data['view'] as $values) {
			echo "<option value='".$values->s_id."'>$values->s_menu_name</option>";
		}
		 echo "</select>";
	}


	public function delete_para($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('para_meter');
    redirect(base_url() .'health_admin/add_para/'.$package_id);

		

	}
	public function edit_parameter_add($package_id,$id){



			$this->form_validation->set_rules('package_id');
		$this->form_validation->set_rules('parameter1','Parameter','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array('package_id' =>$this->input->post('package_id'),
				'parameter' =>$this->input->post('parameter1')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);


				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('para_meter','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['para_show']=$this->Admin_show->edit_show_para('para_meter','id',$id);
	$data['users']=$this->Admin_show->get_parameter('menus');
		$data['userssub']=$this->Admin_show->get_parameter('smenu_tbl');


		$data['view']='admin/edit_parameter_add';
		$this->load->view('admin/index',$data);





	}

	/*----------------------------------------- end add Sub parameter ---------------------------------- */

/*----------------------------------------------------- add parameter ------------------------------------------------*/

	public function add_mpara($id){

	
		//$data['usersp']=$this->Admin_show->get_parameter('smenu_tbl');	
		//$data['roomservice']=$this->Admin_show->show_rservice('tbl_roomservice');
		$this->form_validation->set_rules('parameter1','Parameter','required');
	
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$array = array(
				'parameter' =>$this->input->post('parameter1'),
			
				'package_id' =>$this->input->post('package_id')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('mpara_meter',$array);
				if($msg==0) {
					$data['success']=' Parameter Added Successfully';
				} else {
					$data['error']='Parameter Added Faild';
				}
			}

$data['parameter']=$this->Admin_show->show_parame('mpara_meter','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('menusp','id',$id);
		$data['users']=$this->Admin_show->get_parameter('menus');
	//	$data['userssub']=$this->Admin_show->get_parameter('smenu_tbl');

		$data['view']='admin/add_mpara';
		$this->load->view('admin/index',$data);

	}




	public function delete_mpara($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('mpara_meter');
    redirect(base_url() .'health_admin/add_mpara/'.$package_id);

		

	}
	public function edit_mparameter_add($package_id,$id){



			$this->form_validation->set_rules('package_id');
		$this->form_validation->set_rules('parameter1','Parameter','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array('package_id' =>$this->input->post('package_id'),
				'parameter' =>$this->input->post('parameter1')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);


				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('mpara_meter','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['para_show']=$this->Admin_show->edit_show_para('mpara_meter','id',$id);
	$data['users']=$this->Admin_show->get_parameter('menus');
		//$data['userssub']=$this->Admin_show->get_parameter('smenu_tbl');


		$data['view']='admin/edit_mparameter_add';
		$this->load->view('admin/index',$data);





	}

	/*----------------------------------------- end add parameter ---------------------------------- */









/*-----------------------------------------------------------------------*/
	public function viewcoupan1(){

		$data['user']=$this->Admin_show->smenus_show('coupan_tbl');
		//$data['select']=$this->Admin_show->sm_show('menusp');

		$data['view']='admin/viewcoupan';
		$this->load->view('admin/index',$data);
	}
	public function add_coupan1(){
		$this->form_validation->set_rules('c_code', 'Coupan Code', 'required');
		$this->form_validation->set_rules('c_rate','Coupan Rate','required');
		$this->form_validation->set_rules('title','Title','required');
	
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					('c_code'=>$this->input->post('c_code'),
						'c_rate'=>$this->input->post('c_rate'),
						'title'=>$this->input->post('title'),
					
						

						'file'=>$gallery['file_name']
					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('coupan_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			}



		
		$data['view']='admin/add_coupan';
		$this->load->view('admin/index',$data);
	}
	public function coupan_status11($id,$update){
	    
		$msg=$this->Admin_status->coupan_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/viewcoupan/'));
		}
	}
	public function coupan_delete1($id){
		 $this->db->where('id',$id);
    $this->db->delete('coupan_tbl');
    redirect(base_url() .'health_admin/viewcoupan/'.$id);
	
	}
	public function edit_coupan1($id){
		//$this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
		 	$this->form_validation->set_rules('c_code', 'Coupan Code', 'required');
		$this->form_validation->set_rules('c_rate','Coupan Rate','required');
		$this->form_validation->set_rules('title','Title','required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					('c_code'=>$this->input->post('c_code'),
						'c_rate'=>$this->input->post('c_rate'),
						'title'=>$this->input->post('title'),
					
						

					);
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				$detail = array
					(
						'c_code'=>$this->input->post('c_code'),
						'c_rate'=>$this->input->post('c_rate'),
						'title'=>$this->input->post('title'),
					
						

						'file'=>$gallery['file_name']);

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->logo_edetails('coupan_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	
			
		$data['user11']=$this->Admin_edit->smenu_show_edit('coupan_tbl','id',$id);	
		$data['view']='admin/edit_coupan';
		$this->load->view('admin/index',$data);
	}
/*----------------------------------------------------- add parameter ------------------------------------------------*/


/*-----------------------------------------------------------------------*/
	public function viewrisk(){

		$data['user']=$this->Admin_show->smenus_show('risk_tbl');
		//$data['select']=$this->Admin_show->sm_show('menusp');

		$data['view']='admin/viewrisk';
		$this->load->view('admin/index',$data);
	}
	public function add_risk(){
		
		$this->form_validation->set_rules('title','Title','required');
	
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 

					$title = $this->input->post('title');

					$detail = array
					(
						'title'=>$this->input->post('title'),
					
						'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title))),

						'file'=>$gallery['file_name']
					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('risk_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			}



		
		$data['view']='admin/add_risk';
		$this->load->view('admin/index',$data);
	}
	public function risk_status1($id,$update){
	    
		$msg=$this->Admin_status->risk_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/viewrisk/'));
		}
	}
	public function risk_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('risk_tbl');
    redirect(base_url() .'health_admin/viewrisk/'.$id);
	
	}
	public function edit_risk($id){
		//$this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
		 	
		$this->form_validation->set_rules('title','Title','required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				$title= $this->input->post('title');
					$detail = array
					(	'title'=>$this->input->post('title'),
					
						'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title))),

					);
			
				}
				else { 


						$this->upload->do_upload('file');

						$title= $this->input->post('title');
					$gallery = $this->upload->data(); 
				$detail = array
					(
						'title'=>$this->input->post('title'),
					
							'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title))),

						'file'=>$gallery['file_name']);

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->logo_edetails('risk_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	
			
		$data['user11']=$this->Admin_edit->smenu_show_edit('risk_tbl','id',$id);	
		$data['view']='admin/edit_risk';
		$this->load->view('admin/index',$data);
	}
/*----------------------------------------------------- add parameter ------------------------------------------------*/

	/*----------------------------------------------------- add parameter ------------------------------------------------*/

	public function add_pararisk($id){

	
		//$data['usersp']=$this->Admin_show->get_parameter('smenu_tbl');	
		//$data['roomservice']=$this->Admin_show->show_rservice('tbl_roomservice');
		$this->form_validation->set_rules('parameter1','Parameter','required');
		//$this->form_validation->set_rules('sub','Sub Parameter','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$array = array(
				'parameter' =>$this->input->post('parameter1'),
				//'subpara' =>$this->input->post('sub'),
				'risk_id' =>$this->input->post('risk_id')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('riskpara_tbl',$array);
				if($msg==0) {
					$data['success']=' Parameter Added Successfully';
				} else {
					$data['error']='Parameter Added Faild';
				}
			}

$data['riskpara']=$this->Admin_show->show_parame('riskpara_tbl','risk_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('risk_tbl','id',$id);
		$data['users']=$this->Admin_show->get_parameter('menus');
		//$data['userssub']=$this->Admin_show->get_parameter('smenu_tbl');

		$data['view']='admin/add_pararisk';
		$this->load->view('admin/index',$data);

	}




	public function delete_pararisk($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('riskpara_tbl');
    redirect(base_url() .'health_admin/add_pararisk/'.$package_id);

		

	}
	public function edit_pararisk_add($package_id,$id){



			$this->form_validation->set_rules('risk_id');
		$this->form_validation->set_rules('parameter1','Parameter','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array('risk_id' =>$this->input->post('risk_id'),
				'parameter' =>$this->input->post('parameter1')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);


				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('riskpara_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['para_show']=$this->Admin_show->edit_show_para('riskpara_tbl','id',$id);
$data['users']=$this->Admin_show->get_parameter('menus');
		$data['view']='admin/edit_pararisk_add';
		$this->load->view('admin/index',$data);





	}

	/*----------------------------------------- end add parameter ---------------------------------- */

/*-------------------------------------------------- Habbit -----------------------------------------------*/


/*-----------------------------------------------------------------------*/
	public function viewhabit(){

		$data['user']=$this->Admin_show->smenus_show('habit_tbl');
		//$data['select']=$this->Admin_show->sm_show('menusp');

		$data['view']='admin/viewhabit';
		$this->load->view('admin/index',$data);
	}
	public function add_habbit(){
		
		$this->form_validation->set_rules('title','Title','required');

	
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
        if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
						$title = $this->input->post('title');
					$detail = array
					(
						
						'file'=>$gallery['file_name'],
						'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title))),
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('habit_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			}


		
		$data['view']='admin/add_habbit';
		$this->load->view('admin/index',$data);
	}
	public function habbit_status1($id,$update){
	    
		$msg=$this->Admin_status->habbit_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/viewhabit/'));
		}
	}
	public function habit_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('habit_tbl');
    redirect(base_url() .'health_admin/viewhabit/'.$id);
	
	}
	public function edit_habit($id){
		//$this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
		 	
		$this->form_validation->set_rules('title','Title','required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				$title = $this->input->post('title');
					$detail = array
					(	'title'=>$this->input->post('title'),
					
						'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))

					);
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
					$title = $this->input->post('title');
				$detail = array
					(
						'title'=>$this->input->post('title'),
					
						'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title))),

						'file'=>$gallery['file_name']);

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->logo_edetails('habit_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	
			
		$data['user11']=$this->Admin_edit->smenu_show_edit('habit_tbl','id',$id);	
		$data['view']='admin/edit_habit';
		$this->load->view('admin/index',$data);
	}
/*----------------------------------------------------- add parameter ------------------------------------------------*/

	/*----------------------------------------------------- add parameter ------------------------------------------------*/

	public function add_parahabit($id){

	
		//$data['usersp']=$this->Admin_show->get_parameter('smenu_tbl');	
		//$data['roomservice']=$this->Admin_show->show_rservice('tbl_roomservice');
		$this->form_validation->set_rules('parameter1','Parameter','required');
		//$this->form_validation->set_rules('sub','Sub Parameter','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$array = array(
				'parameter' =>$this->input->post('parameter1'),
				//'subpara' =>$this->input->post('sub'),
				'habit_id' =>$this->input->post('habit_id')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('habitpara_tbl',$array);
				if($msg==0) {
					$data['success']=' Parameter Added Successfully';
				} else {
					$data['error']='Parameter Added Faild';
				}
			}

$data['riskpara']=$this->Admin_show->show_parame('habitpara_tbl','habit_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('habit_tbl','id',$id);
		$data['users']=$this->Admin_show->get_parameter('menus');
		//$data['userssub']=$this->Admin_show->get_parameter('smenu_tbl');

		$data['view']='admin/add_parahabit';
		$this->load->view('admin/index',$data);

	}




	public function delete_parahabit($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('habitpara_tbl');
    redirect(base_url() .'health_admin/add_parahabit/'.$package_id);

		

	}
	public function edit_parahabit_add($package_id,$id){



			$this->form_validation->set_rules('habit_id');
		$this->form_validation->set_rules('parameter1','Parameter','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array('habit_id' =>$this->input->post('habit_id'),
				'parameter' =>$this->input->post('parameter1')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);


				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('habitpara_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['para_show']=$this->Admin_show->edit_show_para('habitpara_tbl','id',$id);
$data['users']=$this->Admin_show->get_parameter('menus');
		$data['view']='admin/edit_parahabit_add';
		$this->load->view('admin/index',$data);





	}

	/*----------------------------------------- end add parameter ---------------------------------- */

public function add_group1($id){

	
		//$data['usersp']=$this->Admin_show->get_parameter('smenu_tbl');	
		//$data['roomservice']=$this->Admin_show->show_rservice('tbl_roomservice');
	
		$this->form_validation->set_rules('group','Age Group','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$array = array(
				
				'agroup' =>$this->input->post('group'),
				'package_id' =>$this->input->post('package_id')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('group_tbl',$array);
				if($msg==0) {
					$data['success']=' Parameter Added Successfully';
				} else {
					$data['error']='Parameter Added Faild';
				}
			}

$data['group']=$this->Admin_show->show_parame('group_tbl','package_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('menusp','id',$id);
	

		$data['view']='admin/add_group1';
		$this->load->view('admin/index',$data);

	}




	
	public function edit_group1($package_id,$id){



			$this->form_validation->set_rules('package_id');
		$this->form_validation->set_rules('group','Age Group','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array('package_id' =>$this->input->post('package_id'),
				'agroup' =>$this->input->post('group')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);


				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('group_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['group_show']=$this->Admin_show->edit_show_para('group_tbl','id',$id);

		$data['view']='admin/edit_group1';
		$this->load->view('admin/index',$data);





	}

	/*----------------------------------------- end add group ---------------------------------- */

	/*-----------------------------------------------------------------------*/
	public function viewwhy(){

		$data['user']=$this->Admin_show->smenus_show('why_tbl');
	

		$data['view']='admin/viewwhy';
		$this->load->view('admin/index',$data);
	}
	public function add_why(){
		
	
	  $this->form_validation->set_rules('title', 'Title', 'required');
	  $this->form_validation->set_rules('content', 'Content', 'required');
	  $this->form_validation->set_rules('code', 'Code', 'required');
	
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
			
				$array=array(//'s_menu_name'=>$this->input->post('sub_menu'),
					
					'title'=>$this->input->post('title'),
					'code'=>$this->input->post('code'),
					'content'=>$this->input->post('content')
					
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('why_tbl',$array);
				if($msg==0) {
					$data['success']='Inserted Successfully';
				} else {
					$data['error']='Inserted Faild';
				}
			}
		
		$data['view']='admin/add_why';
		$this->load->view('admin/index',$data);
	}
	public function why_status1($id,$update){
	    
		$msg=$this->Admin_status->why_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/viewwhy/'));
		}
	}
	public function why_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('why_tbl');
    redirect(base_url() .'health_admin/viewwhy/'.$id);
	
	}
	public function edit_why($id){
		  $this->form_validation->set_rules('title', 'Title', 'required');
	  $this->form_validation->set_rules('content', 'Content', 'required');
	  $this->form_validation->set_rules('code', 'Code', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('sub_menu');
				$array=array(//'s_menu_name'=>$this->input->post('sub_menu'),
						'title'=>$this->input->post('title'),
					'code'=>$this->input->post('code'),
					'content'=>$this->input->post('content')
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('why_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']='Updated Successfully';
				} else {
					$data['error']='Updated Faild';
				}
			}
	
			$data['user11']=$this->Admin_edit->smenu_show_edit('why_tbl','id',$id);	
		$data['view']='admin/edit_why';
		$this->load->view('admin/index',$data);
	}

			/*-----------------------------------------------------------------------*/
	public function viewbook(){

		$data['user']=$this->Admin_show->smenus_show('bookc_tbl');
	

		$data['view']='admin/viewbook';
		$this->load->view('admin/index',$data);
	}
	public function add_book(){
		
	
	  $this->form_validation->set_rules('title', 'Title', 'required');
	  $this->form_validation->set_rules('content', 'Content', 'required');
	
	
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
			
				$array=array(//'s_menu_name'=>$this->input->post('sub_menu'),
					
					'title'=>$this->input->post('title'),
				
					'content'=>$this->input->post('content')
					
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('bookc_tbl',$array);
				if($msg==0) {
					$data['success']='Inserted Successfully';
				} else {
					$data['error']='Inserted Faild';
				}
			}
		
		$data['view']='admin/add_book';
		$this->load->view('admin/index',$data);
	}
	public function book_status1($id,$update){
	    
		$msg=$this->Admin_status->book_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/viewbook/'));
		}
	}
	public function bookc_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('bookc_tbl');
    redirect(base_url() .'health_admin/viewbook/'.$id);
	
	}
	public function edit_book($id){
		  $this->form_validation->set_rules('title', 'Title', 'required');
	  $this->form_validation->set_rules('content', 'Content', 'required');

      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$array=array(//'s_menu_name'=>$this->input->post('sub_menu'),
						'title'=>$this->input->post('title'),
				
					'content'=>$this->input->post('content')
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('bookc_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']='Updated Successfully';
				} else {
					$data['error']='Updated Faild';
				}
			}
	
			$data['user11']=$this->Admin_edit->smenu_show_edit('bookc_tbl','id',$id);	
		$data['view']='admin/edit_book';
		$this->load->view('admin/index',$data);
	}
/*----------------------------------------------------- add parameter ------------------------------------------------*/



/*------------------------------------------------- Why Choos Us -------------------------------*/


/*-------------------------------------------------------- facility ----------------------------------------------*/



	public function add_choose($id){

	
		//$data['usersp']=$this->Admin_show->get_parameter('smenu_tbl');	
		//$data['roomservice']=$this->Admin_show->show_rservice('tbl_roomservice');
		$this->form_validation->set_rules('choose','choose','required');
		//$this->form_validation->set_rules('sub','Sub Parameter','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$array = array(
				'choose' =>$this->input->post('choose'),
				//'subpara' =>$this->input->post('sub'),
				'home_id' =>$this->input->post('home_id')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_pack('choose_tbl',$array);
				if($msg==0) {
					$data['success']=' choose Added Successfully';
				} else {
					$data['error']='choose Added Faild';
				}
			}

$data['facil']=$this->Admin_show->show_parame('choose_tbl','home_id',$id);
	$data['usersid']=$this->Admin_show->get_parameterid('home_table','id',$id);
		

		$data['view']='admin/add_choose';
		$this->load->view('admin/index',$data);

	}




	public function delete_choose($package_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('choose_tbl');
    redirect(base_url() .'health_admin/add_choose/'.$package_id);

		

	}
	public function choose_show($package_id,$id){



			$this->form_validation->set_rules('home_id');
		$this->form_validation->set_rules('choose','choose','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array('home_id' =>$this->input->post('home_id'),
				'choose' =>$this->input->post('choose')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);


				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('choose_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['facility1_show']=$this->Admin_show->edit_show_para('choose_tbl','id',$id);

		$data['view']='admin/choose_show';
		$this->load->view('admin/index',$data);





	}

	/*----------------------------------------- end add Why Choos Us ---------------------------------- */

/*--------------------------------------------------- footer slide ----------------------------------*/

public function viewfslide(){

		$data['user']=$this->Admin_show->slide_show('slide2_tbl');	

			$data['view']='admin/viewfslide';
			$this->load->view('admin/index',$data);
		}

		public function add_fslide(){

			$this->form_validation->set_rules('title','Title','required');
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('slide2_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Slide Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Slide Inserted Faild !';
					}
		} 	
			}

			$data['view']='admin/add_fslide';
			$this->load->view('admin/index',$data);
		}
		public function fslide_status($id,$update){
			$msg=$this->Admin_status->fslide_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/viewfslide'));
		}

		}
		public function delete_fslide($id){

			 $this->db->where('id',$id);
    $this->db->delete('slide2_tbl');
    redirect(base_url() .'health_admin/viewfslide/'.$id);


		}
		public function edit_fslide($id){

			$this->form_validation->set_rules('title','Title','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					(
						
						'title'=>$this->input->post('title'));
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				$detail = array
					(	'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('slide2_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Slide Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Slide Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('slide2_tbl','id',$id);



		$data['view']='admin/edit_fslide';
		$this->load->view('admin/index',$data);

		}

			/*-----------------------------------footer slide------------------------------------*/

public function oenquiry(){

		$data['user']=$this->Admin_show->slide_show('checkouts');	
		$data['user1']=$this->Admin_show->slide_show('registration');	
		$data['user12']=$this->Admin_show->slide_show('realtion_tbl');	

			$data['view']='admin/oenquiry';
			$this->load->view('admin/index',$data);
		}


public function order_delete($id){

			 $this->db->where('id',$id);
    $this->db->delete('checkouts');
    redirect(base_url() .'health_admin/oenquiry/'.$id);


		}

		public function order_view($id){

	$data['user']=$this->Admin_show->order_show11('checkouts','id',$id);			

$data['view']='admin/order_view';
			$this->load->view('admin/index',$data);

		}

public function pay_status1($id,$update){
			$msg=$this->Admin_status->pay_status12($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/oenquiry'));
		}

		}
		
		/*-----------------------------------Register------------------------------------*/

public function register(){

		$data['user']=$this->Admin_show->slide_show('registration');	

			$data['view']='admin/register';
			$this->load->view('admin/index',$data);
		}
public function register_delete($id){

			 $this->db->where('id',$id);
    $this->db->delete('registration');
    redirect(base_url() .'health_admin/register/'.$id);


		}

		public function register_status1($id,$update){
	    
		$msg=$this->Admin_status->regist_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/register/'));
		}
	}

public function register_view($id){

	$data['user']=$this->Admin_show->order_show11('registration','id',$id);
		$data['select']=$this->Admin_show->pack_show('menusp');			

$data['view']='admin/register_view';
			$this->load->view('admin/index',$data);

		}

		public function viewsub(){

$data['sub']=$this->Admin_show->sub_show('subscribe');	
$data['view']='admin/viewsub';
			$this->load->view('admin/index',$data);

		}

		public function sub_delete($id){

 $this->db->where('id',$id);
    $this->db->delete('subscribe');
    redirect(base_url() .'web_admin/viewsub/'.$id);


		}
		public function viewapp(){

$data['mobile']=$this->Admin_show->sub_show('app_mobile');	
$data['view']='admin/viewapp';
			$this->load->view('admin/index',$data);

		}
		public function app_delete($id){
$this->db->where('id',$id);
    $this->db->delete('app_mobile');
    redirect(base_url() .'health_admin/viewapp/'.$id);

		}

		public function relation_view($id){

		$data['rela']=$this->Admin_show->re_show('realtion_tbl','user_id',$id);		
			$data['view']='admin/relation_view';
			$this->load->view('admin/index',$data);

		}


public function ral_delete($user_id,$id){
$this->db->where('id',$id);
    $this->db->delete('realtion_tbl');
    redirect(base_url() .'health_admin/relation_view/'.$user_id);

		}
		public function viewcon(){
$data['contact']=$this->Admin_show->sub_show('contact_enquiry');	

			$data['view']='admin/viewcon';
			$this->load->view('admin/index',$data);

		}

		public function con_delete($id){

			$this->db->where('id',$id);
    $this->db->delete('contact_enquiry');
    redirect(base_url() .'health_admin/viewcon/'.$id);

		}
		public function reportupload($id){


			$this->form_validation->set_rules('title','Title','required');
	
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg|pdf|docx';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 

					$title = $this->input->post('title');

					$detail = array
					(
						'title'=>$this->input->post('title'),
						'u_id'=>$this->input->post('order_id'),
						'check_id'=>$this->input->post('check_id'),
					
					

						'file'=>$gallery['file_name']
					);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('report',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			}


$data['reportshow']=$this->Admin_show->show_parame('report','u_id',$id);
$data['ousersid']=$this->Admin_show->get_parameterid('checkouts','u_id',$id);

	$data['view']='admin/reportupload';
			$this->load->view('admin/index',$data);

		}
public function delete_report($u_id,$id){


		 $this->db->where('id',$id);
    $this->db->delete('report');
    redirect(base_url() .'health_admin/reportupload/'.$u_id);

		

	}


	public function addbanner(){
	  $image='';
	  $image2='';
	  //  $this->form_validation->set_rules('title', 'Sno', 'required');
	   //   $this->form_validation->set_rules('content', 'Content', 'required');
	   //    $this->form_validation->set_rules('content1', 'Content', 'required');
	          $this->form_validation->set_rules('link_url', 'Link Url', 'required');

	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
		if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
	    else
			{
				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

			//	if ( ! $this->upload->do_upload('file')) {
			//		$error = array('error' => $this->upload->display_errors());
			//	}
			//	else { 
					$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg|gif';
				$config['max_size']      = 102400; 
				$config['encrypt_name'] = true; 
				$this->load->library('upload', $config);
				
				if (!$this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors()); 
					} else {
					$fileData = $this->upload->data();
					$image = $fileData['file_name'];
				}
				
				if (!$this->upload->do_upload('file2')) {
					$error2 = array('error' => $this->upload->display_errors()); 
					} else {
					$fileData2 = $this->upload->data();
					$image2 = $fileData2['file_name'];
				}
			
			
			
			
			
					$gallery = $this->upload->data(); 
					$detail = array
					('title'=>$this->input->post('title'),
						'content'=>$this->input->post('content'),
						'content1'=>$this->input->post('content1'),
						'link_url'=>$this->input->post('link_url'),
						'image'=>$image,
						'image2'=>$image2
						);
						//print_r($detail); die;
						$msg=$this->Admin_add->banner_insert('banner_tbl',$detail);
					if($msg==0)
					{
						$data['success'] = 'Banner Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Banner Faild !';
					}
					
			//	} 	
			}
		$data['view']='admin/addbanner';
		$this->load->view('admin/index',$data);
	}

	public function viewbanner(){

		$data['user']=$this->Admin_show->slide_show('banner_tbl');	

			$data['view']='admin/viewbanner';
			$this->load->view('admin/index',$data);
		}

		
		public function banner_status1($id,$update){
			$msg=$this->Admin_status->banner_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('web_admin/viewbanner'));
		}

		}
		public function delete_banner($id){

			 $this->db->where('id',$id);
    $this->db->delete('banner_tbl');
    redirect(base_url() .'web_admin/viewbanner/'.$id);


		}
		public function edit_banner($id){

		//	$this->form_validation->set_rules('title','Title','required');
		//	 $this->form_validation->set_rules('content', 'Content', 'required');
	     //  $this->form_validation->set_rules('content1', 'Content', 'required');
	       $this->form_validation->set_rules('link_url', 'Link Url', 'required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


                $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg|gif';
				$config['max_size']      = 102400; 
				$config['encrypt_name'] = true; 
				$this->load->library('upload', $config);
				$data['user']=$this->Update_model->view_query('banner_tbl',array('id'=>$id));
				if ($this->upload->do_upload('file')=="") {
					$image=$data['user']->image;
					} else {
					$path='assets/upload/'.$data['user']->image;	
					unlink($path);	
					$fileData = $this->upload->data();
					$image = $fileData['file_name'];
				}
				
					if ($this->upload->do_upload('file2')=="") {
					$image2=$data['user']->image2;
					} else {
					$path2='assets/upload/'.$data['user']->image2;	
					unlink($path2);	
					$fileData2 = $this->upload->data();
					$image2 = $fileData2['file_name'];
				}


//				 if($config['file_name']==""){

//				  	$this->upload->do_upload('file');
//				  	$gallery = $this->upload->data(); 
				
/*					$detail = array
					(
						'content'=>$this->input->post('content'),
						'content1'=>$this->input->post('content1'),
						'title'=>$this->input->post('title'),
						'link_url'=>$this->input->post('link_url'),

					);*/
			
			//	}else { 


//						$this->upload->do_upload('file');
//					$gallery = $this->upload->data(); 
				$detail = array
					(	'image'=>$image,
						'image2'=>$image2,
						'content'=>$this->input->post('content'),
						'content1'=>$this->input->post('content1'),
							'link_url'=>$this->input->post('link_url'),
						'title'=>$this->input->post('title'));

//}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('banner_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Banner Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Banner Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('banner_tbl','id',$id);



		$data['view']='admin/edit_banner';
		$this->load->view('admin/index',$data);

		}





	public function viewfra(){
$data['fran_de']=$this->Admin_show->sub_show('fran_tbl');	

			$data['view']='admin/viewfra';
			$this->load->view('admin/index',$data);

		}

		public function fra_delete($id){

			$this->db->where('id',$id);
    $this->db->delete('fran_tbl');
    redirect(base_url() .'health_admin/viewfra/'.$id);

		}

		public function view_fra($id){

$data['fran_des']=$this->Admin_show->single_show('fran_tbl','id',$id);	

			$data['view']='admin/view_fra';
			$this->load->view('admin/index',$data);

		}
			

public function viewtest(){

		$data['user']=$this->Admin_show->slide_show('test_tbl');	

			$data['view']='admin/viewtest';
			$this->load->view('admin/index',$data);
		}

		public function add_test(){

			$this->form_validation->set_rules('test_name','Test Name','required');
			$this->form_validation->set_rules('test_code','Title','required');
			//$this->form_validation->set_rules('test_detail','Test Detail','required');
			$this->form_validation->set_rules('test_mrp','MRP','required');
			$this->form_validation->set_rules('test_tech','Text Technique','required');
			$this->form_validation->set_rules('test_speciman','Test Speciman','required');
			$this->form_validation->set_rules('test_in','Test Instruction','required');
			$this->form_validation->set_rules('test_run','Test Run Days','required');
			$this->form_validation->set_rules('test_tat','Test TAT','required');
			

				$this->form_validation->set_rules('test_temprature','Test Temprature','required');
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
							$title=$this->input->post('test_name');
						$detail = array
					(
						
						'test_name'=>$this->input->post('test_name'),
						'test_code'=>$this->input->post('test_code'),
						'test_detail'=>$this->input->post('test_detail'),
						'test_mrp'=>$this->input->post('test_mrp'),
						'test_tech'=>$this->input->post('test_tech'),
						'test_speciman'=>$this->input->post('test_speciman'),
						'test_temprature'=>$this->input->post('test_temprature'),
						'test_in'=>$this->input->post('test_in'),
						'test_run'=>$this->input->post('test_run'),
						'test_tat'=>$this->input->post('test_tat'),


					'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('test_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Test Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Test Updated Faild !';
					}
			
			}

			$data['view']='admin/add_test';
			$this->load->view('admin/index',$data);
		}
		public function test_statuse($id,$update){
			$msg=$this->Admin_status->test_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/viewtest'));
		}

		}
		public function delete_test($id){

			 $this->db->where('id',$id);
    $this->db->delete('test_tbl');
    redirect(base_url() .'health_admin/viewtest/'.$id);


		}
		public function edit_test($id){

			$this->form_validation->set_rules('test_name','Test Name','required');
			$this->form_validation->set_rules('test_code','Title','required');
			//$this->form_validation->set_rules('test_detail','Test Detail','required');
			$this->form_validation->set_rules('test_mrp','MRP','required');
			$this->form_validation->set_rules('test_tech','Text Technique','required');
			$this->form_validation->set_rules('test_speciman','Test Speciman','required');
			$this->form_validation->set_rules('test_in','Test Instruction','required');
			$this->form_validation->set_rules('test_run','Test Run Days','required');
			$this->form_validation->set_rules('test_tat','Test TAT','required');
			

				$this->form_validation->set_rules('test_temprature','Test Temprature','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			  
				$title=$this->input->post('test_name');
					$detail = array
					(
						
					'test_name'=>$this->input->post('test_name'),
						'test_code'=>$this->input->post('test_code'),
						'test_detail'=>$this->input->post('test_detail'),
						'test_mrp'=>$this->input->post('test_mrp'),
						'test_tech'=>$this->input->post('test_tech'),
						'test_speciman'=>$this->input->post('test_speciman'),
						'test_temprature'=>$this->input->post('test_temprature'),
						'test_in'=>$this->input->post('test_in'),
						'test_run'=>$this->input->post('test_run'),
						'test_tat'=>$this->input->post('test_tat'),
					'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
			
				
			
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('test_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Test Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Test Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('test_tbl','id',$id);



		$data['view']='admin/edit_test';
		$this->load->view('admin/index',$data);

		}

public function viewpre(){

		$data['user']=$this->Admin_show->slide_show('doc_pre');	
		//$data['userdoc']=$this->Admin_show->slide_show('registration');	

			$data['view']='admin/viewpre';
			$this->load->view('admin/index',$data);
		}

		public function add_pre(){

			//$this->form_validation->set_rules('title','Title','required');
				$this->form_validation->set_rules('pre','Prescription','required');
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


					//$gallery = $this->upload->data(); 

					//$title=$this->input->post('title');



					$detail = array
					(
						//'image'=>$gallery['file_name'],
						//'doctor'=>$this->input->post('doctor'),
						'pre'=>$this->input->post('pre')
					//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
				);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('doc_pre',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Doctor Prescription Created Successfully !';
					}
					else
					{
						$data['error']   = 'Doctor Prescription Created Faild !';
					}
	//	} 	
			}
			//	$data['userdoc']=$this->Admin_show->slide_show('registration');	
			$data['view']='admin/add_pre';
			$this->load->view('admin/index',$data);
		}
		public function pre_statuse($id,$update){
			$msg=$this->Admin_status->pre_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/viewpre'));
		}

		}
		public function delete_pre($id){

			 $this->db->where('id',$id);
    $this->db->delete('doc_pre');
    redirect(base_url() .'health_admin/viewpage/'.$id);


		}
		public function edit_pre($id){

				$this->form_validation->set_rules('pre','Prescription','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			   


					//	$this->upload->do_upload('file');
					//$gallery = $this->upload->data(); 
					//	$title=$this->input->post('title');
				$detail = array
					(	//'image'=>$gallery['file_name'],
					//	'doctor'=>$this->input->post('doctor'),
					'pre'=>$this->input->post('pre')
				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
			);


						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('doc_pre','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Doctor Prescription Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Doctor Prescription Updated Faild !';
					}
		 	
}
		$data['user']=$this->Admin_edit->slide_show_e('doc_pre','id',$id);

	//	$data['userdoc']=$this->Admin_show->slide_show('registration');	

		$data['view']='admin/edit_pre';
		$this->load->view('admin/index',$data);

		}

public function add_doctor($id){
$data['preusers']=$this->Admin_show->get_roomid('doc_pre','id',$id);


$this->form_validation->set_rules('pre_id','Prescription id','required');

 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


$detail = array
					(
						
							'pre_id'=>$this->input->post('pre_id'),
							'doc_id'=>$this->input->post('doctor_id')
							
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->add_inner_edu('pre_doctor',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		
}

	
			//$data['user']=$this->Admin_show->slide_show('pre_doctor');	
			$data['user']=$this->Admin_show->show_inner_edu('pre_doctor','pre_id',$id);



$data['userdoc']=$this->Admin_show->slide_show('registration');	
$data['predoc']=$this->Admin_show->slide_show('doc_pre');	
				
			$data['view']='admin/add_doctor';
			$this->load->view('admin/index',$data);
		}

		

		public function delete_docpre($prer_id,$id){

		 $this->db->where('id',$id);
    $this->db->delete('pre_doctor');
    redirect(base_url() .'health_admin/add_doctor/'.$prer_id);


	}
	public function edit_docpre($edu_id,$id){

	
		$this->form_validation->set_rules('pre_id','Prescription id','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$title=$this->input->post('title');

			
					$detail = array
					(
							'pre_id'=>$this->input->post('pre_id'),
							'doc_id'=>$this->input->post('doctor_id')
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_edit->edit_inner_edu('pre_doctor','id',$detail,$id);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	



		$data['usersiner']=$this->Admin_edit->shows_inner_edu('pre_doctor','id',$id);

		$data['userdoc']=$this->Admin_show->slide_show('registration');


			$data['view']='admin/edit_docpre';
			$this->load->view('admin/index',$data);

	}





































	
	public function viewwelcome(){

		$data['user']=$this->Admin_show->welcome_show('welcome_tbl');

		$data['view']='admin/viewwelcome';
		$this->load->view('admin/index',$data);
	}
	public function add_welcome(){

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'content'=>$this->input->post('content'),
						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('welcome_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			}




		$data['view']='admin/add_welcome';
		$this->load->view('admin/index',$data);
	}
	public function welcome_status1($id,$update){

		$msg=$this->Admin_status->welcome_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewwelcome'));
		}


	}
	public function delete_welcome($id){
			$msg=$this->Admin_delete->welcome_deletes('welcome_tbl','id',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
			$data['user']=$this->Admin_show->welcome_show('welcome_tbl');
		//$data['user']=$this->Admin_show->menucate_show('cat');
		
		
		$data['view']='admin/viewwelcome';
		$this->load->view('admin/index',$data);

	}
	public function edit_welcome($id){

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Address','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					(
						'content'=>$this->input->post('content'),
						'title'=>$this->input->post('title'));
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				$detail = array
					(	'content'=>$this->input->post('content'),
						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->welcome_edetails('welcome_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->welcome_show_e('welcome_tbl','id',$id);



		$data['view']='admin/edit_welcome';
		$this->load->view('admin/index',$data);
	}

		
		public function vieweduget(){

			$data['user']=$this->Admin_show->edugate_show('edugate_tbl');

			$data['view']='admin/vieweduget';
			$this->load->view('admin/index',$data);
		}
		public function add_edugate(){

				$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			
					$detail = array
					(
						'content'=>$this->input->post('content'),
						

					
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->edugate_details('edugate_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			




			$data['view']='admin/add_edugate';
			$this->load->view('admin/index',$data);
		}
		public function eduget_status($id,$update){
			$msg=$this->Admin_status->eduget_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/vieweduget'));
		}

		}
		public function delete_eduget($id){
			$this->db->where('id',$id);
    $this->db->delete('edugate_tbl');
    redirect(base_url() .'pathshaala_admin/vieweduget/'.$id);


		}
		public function edit_eduget($id){

			$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			
					$detail = array
					(
						'content'=>$this->input->post('content'),
						

					
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_edit->edugatee_details('edugate_tbl','id',$detail,$id);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 

			$data['user']=$this->Admin_edit->eduget_show_e('edugate_tbl','id',$id);
			$data['view']='admin/edit_eduget';
			$this->load->view('admin/index',$data);
			

		}
		public function add_inneredu($id){


			$data['users']=$this->Admin_show->get_roomid1('edugate_tbl','id',$id);

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('scontent','Short Content','required');
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$title=$this->input->post('title');

			
					$detail = array
					(
						'scontent'=>$this->input->post('scontent'),
						'content'=>$this->input->post('content'),
						'eduget_id'=>$this->input->post('eduget_id'),
							'title'=>$this->input->post('title'),
							'url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->add_inner_edu('edugatedetail_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			
		$data['users1']=$this->Admin_show->show_inner_edu('edugatedetail_tbl','eduget_id',$id);


			$data['view']='admin/add_inneredu';
			$this->load->view('admin/index',$data);
		}
	public function delete_innereduget($edu_id,$id){

		 $this->db->where('id',$id);
    $this->db->delete('edugatedetail_tbl');
    redirect(base_url() .'pathshaala_admin/add_inneredu/'.$edu_id);


	}
	public function edit_innereduget($edu_id,$id){

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('scontent','Short Content','required');
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$title=$this->input->post('title');

			
					$detail = array
					(
						'scontent'=>$this->input->post('scontent'),
						'content'=>$this->input->post('content'),
						'eduget_id'=>$this->input->post('eduget_id'),
							'title'=>$this->input->post('title'),
							'url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_edit->edit_inner_edu('edugatedetail_tbl','id',$detail,$id);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	



		$data['usersiner']=$this->Admin_edit->shows_inner_edu('edugatedetail_tbl','id',$id);




			$data['view']='admin/edit_innereduget';
			$this->load->view('admin/index',$data);

	}
	public function viewfeatures(){

		$data['user']=$this->Admin_show->show_fe('feature_tbl');


		$data['view']='admin/viewfeatures';
			$this->load->view('admin/index',$data);

	}
	public function add_featurs(){

			$this->form_validation->set_rules('title','Title','required');
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->feature_add('feature_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Feature Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Feature Inserted Faild !';
					}
		} 	
			}

		$data['view']='admin/add_featurs';
		$this->load->view('admin/index',$data);
	}
	public function delete_featurs($id){
		$this->db->where('id',$id);
    $this->db->delete('feature_tbl');
    redirect(base_url() .'pathshaala_admin/viewfeatures/'.$id);
	}
	public function featurs_status($id,$update){
		$msg=$this->Admin_status->feature_statuss($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewfeatures'));
		}

	}
	public function edit_featurs($id){

		$this->form_validation->set_rules('title','Title','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					(
						
						'title'=>$this->input->post('title'));
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				$detail = array
					(	'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->edit_featur('feature_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Feature Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Feature Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->feature_show_e('feature_tbl','id',$id);

		$data['view']='admin/edit_featurs';
		$this->load->view('admin/index',$data);


	}
	public function add_dfeature($id){

		$data['users']=$this->Admin_show->get_roomid2('feature_tbl','id',$id);

		$this->form_validation->set_rules('title','Title','required');
	
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

			$detail = array
					(
						
						'content'=>$this->input->post('content'),
						'feature_id'=>$this->input->post('featur_id'),
							'title'=>$this->input->post('title')
							
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->add_inner_feature('feature_detail_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			
		$data['users1']=$this->Admin_show->show_inner_feature('feature_detail_tbl','feature_id',$id);




		$data['view']='admin/add_dfeature';
		$this->load->view('admin/index',$data);

	}
	public function delete_dfeaturs($fe_id,$id){

		 $this->db->where('id',$id);
    $this->db->delete('feature_detail_tbl');
    redirect(base_url() .'pathshaala_admin/add_dfeature/'.$fe_id);

	}
	public function edit_dfeaturs($fe_id,$id){


		$this->form_validation->set_rules('title','Title','required');
	
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

			$detail = array
					(
						
						'content'=>$this->input->post('content'),
						
							'title'=>$this->input->post('title')
							
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_edit->edite_inner_feature('feature_detail_tbl','id',$detail,$id);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	





	$data['users1']=$this->Admin_edit->shows_inner_feature('feature_detail_tbl','id',$id);


	$data['view']='admin/edit_dfeaturs';
		$this->load->view('admin/index',$data);


	}
	public function viewtopdetail(){

		$data['user']=$this->Admin_show->top_show('toper_tbl');

		$data['view']='admin/viewtopdetail';
		$this->load->view('admin/index',$data);
	}
	public function add_top(){


		$this->form_validation->set_rules('title','Title','required');
	
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

			$detail = array
					(
						
						'content'=>$this->input->post('content'),
					
							'title'=>$this->input->post('title')
							
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->addtoper_title('toper_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			

		$data['view']='admin/add_top';
		$this->load->view('admin/index',$data);
	}
	public function top_status($id,$update){
		
	$msg=$this->Admin_status->top_statuss($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewtopdetail'));
		}

	}
	public function delete_top($id){

		 $this->db->where('id',$id);
    $this->db->delete('toper_tbl');
    redirect(base_url() .'pathshaala_admin/viewtopdetail/'.$id);

	}
	public function edit_top($id){

		$this->form_validation->set_rules('title','Title','required');
	
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

			$detail = array
					(
						
						'content'=>$this->input->post('content'),
					
							'title'=>$this->input->post('title')
							
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_edit->edittop_title('toper_tbl','id',$detail,$id);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->edit_top_show('toper_tbl','id',$id);

		$data['view']='admin/edit_top';
		$this->load->view('admin/index',$data);

	}

	public function add_topper($id){


			$this->form_validation->set_rules('sname','Student Name','required');
			$this->form_validation->set_rules('scourse','Course Name','required');
			$this->form_validation->set_rules('content','Content','required');
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'top_id'=>$this->input->post('top_id'),
						'sname'=>$this->input->post('sname'),
						'scourse'=>$this->input->post('scourse'),
						'content'=>$this->input->post('content'),
						'sflink'=>$this->input->post('sflink'),
						'stlink'=>$this->input->post('stlink'),
						'sylink'=>$this->input->post('sylink'),
						'file'=>$gallery['file_name']
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->topperstudent_add('topper_student_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Topper Student Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Toper Student Inserted Faild !';
					}
		} 	
			}

	$data['users']=$this->Admin_show->get_roomid3('toper_tbl','id',$id);	
	$data['users1']=$this->Admin_show->show_toper('topper_student_tbl','top_id',$id);	

	$data['view']='admin/add_topper';
		$this->load->view('admin/index',$data);

	}
	public function delete_topper($top_id,$id){
		
		 $this->db->where('id',$id);
    $this->db->delete('topper_student_tbl');
    redirect(base_url() .'pathshaala_admin/add_topper/'.$top_id);

	}
	public function edit_topper($top_id,$id){

		$this->form_validation->set_rules('sname','Student Name','required');
			$this->form_validation->set_rules('scourse','Course Name','required');
			$this->form_validation->set_rules('content','Content','required');
			 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

			 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					(
						'top_id'=>$this->input->post('top_id'),
						'sname'=>$this->input->post('sname'),
						'scourse'=>$this->input->post('scourse'),
						'content'=>$this->input->post('content'),
						'sflink'=>$this->input->post('sflink'),
						'stlink'=>$this->input->post('stlink'),
						'sylink'=>$this->input->post('sylink')
					
						);


				}
				else { 
					$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'top_id'=>$this->input->post('top_id'),
						'sname'=>$this->input->post('sname'),
						'scourse'=>$this->input->post('scourse'),
						'content'=>$this->input->post('content'),
						'sflink'=>$this->input->post('sflink'),
						'stlink'=>$this->input->post('stlink'),
						'sylink'=>$this->input->post('sylink'),
						'file'=>$gallery['file_name']
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
				}	//print_r($detail); die;
					if($msg=$this->Admin_edit->topperstudent_edit('topper_student_tbl','id',$detail,$id) == false)
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					
					{
						$data['success'] = 'Topper Student Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Toper Student Updated Faild !';
					}
		} 	


		$data['user']=$this->Admin_edit->shows_topper('topper_student_tbl','id',$id);

		$data['view']='admin/edit_topper';
		$this->load->view('admin/index',$data);
	}


	public function banner_show(){
		$data['user']=$this->Admin_show->banner_show('banner_table');
		$data['view']='admin/banner_show';
		$this->load->view('admin/index',$data);
	}
	public function add_banner(){
	    $this->form_validation->set_rules('title', 'Title', 'required');
	      $this->form_validation->set_rules('content', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
		if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
	    else
			{
				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					('title'=>$this->input->post('title'),
						'content'=>$this->input->post('content'),
						'image'=>$gallery['file_name']
						);
						//print_r($detail); die;
						$msg=$this->Admin_add->banner_insert('banner_table',$detail);
					if($msg==0)
					{
						$data['success'] = 'Banner Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Banner Faild !';
					}
					
				} 	
			}
		$data['view']='admin/add_banner';
		$this->load->view('admin/index',$data);
	}
	public function banner_edit($id){
		$this->form_validation->set_rules('title', 'Title', 'required');
		$this->form_validation->set_rules('content', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$service_detail = array(
					'title'=>$this->input->post('title'),
					'content'=>$this->input->post('content')
			);	
				}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array('title'=>$this->input->post('title'),
					'content'=>$this->input->post('content'),
					'image'=>$gallery['file_name']
					);
						//echo '<pre>';
			        }
				  if($this->Admin_edit->banner_edit('banner_table','id',$service_detail,$id)==false)
					{
						$data['success'] = 'Banner Updated successfully !';
					}
					else
					{
						$data['error']   = 'Banner Updated Faild !';
					}
				 	
			}
		$data['user']=$this->Admin_edit->banner_edit_show('banner_table','id',$id);
		$data['view']='admin/banner_edit';
		$this->load->view('admin/index',$data);
	}
	public function banner_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('banner_table');
    redirect(base_url() .'pathshaala_admin/banner_show/'.$id);
	
	}
	public function banner_status($id,$update){
	    
		$msg=$this->Admin_status->banner_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/banner_show/'));
		}
	}
	public function viewcourse(){

		$data['user']=$this->Admin_show->course_show('coursed_tbl');

		$data['view']='admin/viewcourse';
		$this->load->view('admin/index',$data);
	}
	public function coursed_status1($id,$update){
	    
		$msg=$this->Admin_status->coursed_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewcourse/'));
		}
	}
	public function coursed_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('coursed_tbl');
    redirect(base_url() .'pathshaala_admin/viewcourse/'.$id);
	
	}
	public function edit_coursed($id){

			$this->form_validation->set_rules('title','Title','required');
			$this->form_validation->set_rules('imagecode','Image Code','required');
	
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

			$detail = array
					(
						
						'imagecode'=>$this->input->post('imagecode'),
						'content'=>$this->input->post('content'),
					
							'title'=>$this->input->post('title')
							
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_edit->editcourse_d('coursed_tbl','id',$detail,$id);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	

$data['user']=$this->Admin_edit->coursed_eshow('coursed_tbl','id',$id);
				
				$data['view']='admin/edit_coursed';
		$this->load->view('admin/index',$data);

	}
	public function viewresultd(){

		$data['user']=$this->Admin_show->result_show('resultd_tbl');

		$data['view']='admin/viewresultd';
		$this->load->view('admin/index',$data);
	}
	public function resultd_status1($id,$update){
	    
		$msg=$this->Admin_status->resultd_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewresultd/'));
		}
	}
		public function resultd_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('resultd_tbl');
    redirect(base_url() .'pathshaala_admin/viewresultd/'.$id);
	
	}
	public function edit_resultd($id){

			$this->form_validation->set_rules('title','Title','required');
			$this->form_validation->set_rules('imagecode','Image Code','required');
	
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

			$detail = array
					(
						
						'imagecode'=>$this->input->post('imagecode'),
						'content'=>$this->input->post('content'),
					
							'title'=>$this->input->post('title')
							
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_edit->editresult_d('resultd_tbl','id',$detail,$id);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	

$data['user']=$this->Admin_edit->resultd_eshow('resultd_tbl','id',$id);
				
				$data['view']='admin/edit_resultd';
		$this->load->view('admin/index',$data);

	}
	

	public function status(){
			$id=$this->uri->segment(3);
			$update=$this->uri->segment(4);
			$table=$this->uri->segment(5);
			$url=$this->uri->segment(6);
			$o=$this->uri->segment(7);
			$this->Admin_status->status_query($table,array('id'=>$id),array('status'=>$update));
			redirect (base_url('web_admin/'.$url));
			
		}
	
	public function viewabout(){

		$data['user']=$this->Admin_show->aboutc_show('aboutc_tbl');
		//$data['select']=$this->Admin_show->sm_show('menus');
		//$data['user1']=$this->Admin_show->smenus_show('smenu_tbl');
		

		$data['view']='admin/viewabout';
		$this->load->view('admin/index',$data);
	}


	public function about_edit($id){
					$this->form_validation->set_rules('weblink','Web link', 'required');
			$this->form_validation->set_rules('title','Title','required');
			  $this->form_validation->set_rules('mtitle', 'Meta Title', 'required');
	      $this->form_validation->set_rules('mkey', 'Meta Key', 'required');
	        $this->form_validation->set_rules('metadescription', 'Meta Description', 'required');
		  $this->form_validation->set_rules('content', 'Content', 'required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				$title=$this->input->post('title');
					$detail = array
					(
						
						'title'=>$this->input->post('title'),

					
						'metatitle'=>$this->input->post('mtitle'),
						'metakey'=>$this->input->post('mkey'),
						'metadescription'=>$this->input->post('metadescription'),
						'content'=>$this->input->post('content'),
						
						'blog_date'=>date('d-m-Y'),
						
						'weblink'=>$this->input->post('weblink'),
						'weblink2'=>$this->input->post('weblink2'),
						'weblink3'=>$this->input->post('weblink3'),

						
						'weblink11'=>$this->input->post('weblink11'),
						'weblink21'=>$this->input->post('weblink21'),

						'weblink12'=>$this->input->post('weblink12'),
						'weblink22'=>$this->input->post('weblink22'),

						'weblink13'=>$this->input->post('weblink13'),
						'weblink23'=>$this->input->post('weblink23'),

						'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title))));
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
					$title=$this->input->post('title');
				$detail = array
					(	'title'=>$this->input->post('title'),

					
						'metatitle'=>$this->input->post('mtitle'),
						'metakey'=>$this->input->post('mkey'),
						'metadescription'=>$this->input->post('metadescription'),
						'content'=>$this->input->post('content'),
						'image'=>$gallery['file_name'],
						'blog_date'=>date('d-m-Y'),
						'title_url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title))));

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->slide_edetails('aboutc_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'About Updated Successfully !';
					}
					else
					{
						$data['error']   = 'About Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->slide_show_e('aboutc_tbl','id',$id);

	//	$data['user']=$this->Admin_edit->pemplate_edit_show('aboutc_tbl','id',$id);
		$data['view']='admin/about_edit';
		
		$this->load->view('admin/index',$data);
	}









	public function add_aboutc(){

		$data['select']=$this->Admin_show->sm_show('menus');
		$data['subselect']=$this->Admin_show->sm_show('smenu_tbl');

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'content'=>$this->input->post('content'),
						
						'about_cat'=>$this->input->post('menu'),
						'about_subcat'=>$this->input->post('smenu'),

						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('aboutc_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Content Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Content Inserted Faild !';
					}
		} 	
			}




		$data['view']='admin/add_aboutc';
		$this->load->view('admin/index',$data);
	}
	public function aboutc_status1($id,$update){

		$msg=$this->Admin_status->about1_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewabout'));
		}


	}
	public function about_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('aboutc_tbl');
    redirect(base_url() .'pathshaala_admin/viewabout/'.$id);
	
	}
	public function edit_aboutc($id){

		$data['select']=$this->Admin_show->sm_show('menus');
		$data['subselect']=$this->Admin_show->sm_show('smenu_tbl');

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Address','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 


				  	//$title=$this->input->post('smenu');

				
					$detail = array
					(
						'content'=>$this->input->post('content'),
						'about_cat'=>$this->input->post('menu'),
						'about_subcat'=>$this->input->post('smenu'),
						'title'=>$this->input->post('title')
						//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
					);
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
					//$title=$this->input->post('smenu');
				$detail = array
					(	'content'=>$this->input->post('content'),
						'about_cat'=>$this->input->post('menu'),
						'about_subcat'=>$this->input->post('smenu'),
						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title')
						//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
					);

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->about_edetails('aboutc_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	

		$data['aboutuser']=$this->Admin_edit->about_show_e('aboutc_tbl','id',$id);



		$data['view']='admin/edit_aboutc';
		$this->load->view('admin/index',$data);
	}
	public function viewsmenuc(){

		$data['user']=$this->Admin_show->smenus_show('cmenu_tbl');
		$data['select']=$this->Admin_show->sm_show('cmenus');

$data['view']='admin/viewsmenuc';
		$this->load->view('admin/index',$data);

	}
	public function add_smenuc(){

		$data['select']=$this->Admin_show->sm_show('menus');

		 $this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('sub_menu');
				$array=array('s_menu_name'=>$this->input->post('sub_menu'),
					'menu_id'=>$this->input->post('menu'),
				
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('cmenu_tbl',$array);
				if($msg==0) {
					$data['success']='Course Sub Menu Inserted Successfully';
				} else {
					$data['error']='Course Sub Menu Inserted Faild';
				}
			}
		

	$data['view']='admin/add_smenuc';
		$this->load->view('admin/index',$data);	
	}
	public function cmenu_status1($id,$update){
	    
		$msg=$this->Admin_status->cmenu_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewsmenuc/'));
		}
	}
	public function cmenu_delete($id){
		 $this->db->where('s_id',$id);
    $this->db->delete('cmenu_tbl');
    redirect(base_url() .'pathshaala_admin/viewsmenuc/'.$id);
	
	}
		public function edit_cmenu($id){
		$this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('sub_menu');
				$array=array('s_menu_name'=>$this->input->post('sub_menu'),
					'menu_id'=>$this->input->post('menu'),
				
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('cmenu_tbl','s_id',$array,$id);
				if($msg==0) {
					$data['success']='Sub Menu Updated Successfully';
				} else {
					$data['error']='Sub Menu Updated Faild';
				}
			}
			$data['select']=$this->Admin_show->sm_show('menus');
		$data['user11']=$this->Admin_edit->cmenu_show_edit('cmenu_tbl','s_id',$id);	
		$data['view']='admin/edit_cmenu';
		$this->load->view('admin/index',$data);
	}
	public function view_course(){

		$data['user']=$this->Admin_show->aboutc_show('coursec_tbl');
		$data['select']=$this->Admin_show->sm_show('cmenus');
		$data['user1']=$this->Admin_show->smenus_show('cmenu_tbl');
		

		$data['view']='admin/view_course';
		$this->load->view('admin/index',$data);
	}
	public function add_coursec(){

		$data['select']=$this->Admin_show->sm_show('cmenus');
		$data['subselect']=$this->Admin_show->sm_show('cmenu_tbl');

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'content'=>$this->input->post('content'),
						
						'about_cat'=>$this->input->post('menu'),
						'about_subcat'=>$this->input->post('smenu'),

						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('coursec_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Course Content Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Course Content Inserted Faild !';
					}
		} 	
			}




		$data['view']='admin/add_coursec';
		$this->load->view('admin/index',$data);
	}
		public function coursec_status1($id,$update){

		$msg=$this->Admin_status->course1_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/view_course'));
		}


	}
	public function course_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('coursec_tbl');
    redirect(base_url() .'pathshaala_admin/view_course/'.$id);
	
	}
	public function edit_coursec($id){

		$data['select']=$this->Admin_show->sm_show('cmenus');
		$data['subselect']=$this->Admin_show->sm_show('cmenu_tbl');

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Address','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 


				  	//$title=$this->input->post('smenu');

				
					$detail = array
					(
						'content'=>$this->input->post('content'),
						'about_cat'=>$this->input->post('menu'),
						'about_subcat'=>$this->input->post('smenu'),
						'title'=>$this->input->post('title')
						//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
					);
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
					//$title=$this->input->post('smenu');
				$detail = array
					(	'content'=>$this->input->post('content'),
						'about_cat'=>$this->input->post('menu'),
						'about_subcat'=>$this->input->post('smenu'),
						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title')
						//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
					);

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->about_edetails('coursec_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	

		$data['aboutuser']=$this->Admin_edit->about_show_e('coursec_tbl','id',$id);



		$data['view']='admin/edit_coursec';
		$this->load->view('admin/index',$data);
	}
	
	public function viewcoursemenu(){

		$data['user']=$this->Admin_show->menus_show('cmenus');

		$data['view']='admin/viewcoursemenu';
		$this->load->view('admin/index',$data);
	}

	public function add_coursemenu(){
	  $this->form_validation->set_rules('menu', 'Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_menu('cmenus',$array);
				if($msg==0) {
					$data['success']='Menu Inserted Successfully';
				} else {
					$data['error']='Menu Inserted Faild';
				}
			}
		
		$data['view']='admin/add_coursemenu';
		$this->load->view('admin/index',$data);
	}
	public function crmenu_status1($id,$update){
	    
		$msg=$this->Admin_status->crsmenu_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewcoursemenu/'));
		}
	}
	public function crmenu_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('cmenus');
    redirect(base_url() .'pathshaala_admin/viewcoursemenu/'.$id);
	
	}
	public function edit_crsmenu($id){
		$this->form_validation->set_rules('menu', 'Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_menus('cmenus','id',$array,$id);
				if($msg==0) {
					$data['success']='Menu Updated Successfully';
				} else {
					$data['error']='Menu Updated Faild';
				}
			}
		$data['user11']=$this->Admin_edit->menu_show_edit('cmenus','id',$id);	
		$data['view']='admin/edit_crsmenu';
		$this->load->view('admin/index',$data);
	}
	public function add_class($id){

				$data['users']=$this->Admin_show->get_roomidcourse2('cmenu_tbl','s_id',$id);

		$this->form_validation->set_rules('title','Title','required');
	
		
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

			$detail = array
					(
						
						
						'ccmenu_id'=>$this->input->post('cmenu_id'),
							'title'=>$this->input->post('title')
							
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->add_inner_class('courseclass_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			
		$data['users1']=$this->Admin_show->show_inner_class('courseclass_tbl','ccmenu_id',$id);





		$data['view']='admin/add_class';
		$this->load->view('admin/index',$data);


	}
	public function delete_class($clasmenu_id,$id){

		 $this->db->where('id',$id);
    $this->db->delete('courseclass_tbl');
    redirect(base_url() .'pathshaala_admin/add_class/'.$clasmenu_id);

	}
	public function edit_class($clasmenu_id,$id){


		$this->form_validation->set_rules('title','Title','required');
	
		
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

			$detail = array
					(
						
						
						
							'ccmenu_id'=>$this->input->post('ccmenu_id'),
							'title'=>$this->input->post('title')
							
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_edit->edite_inner_class('courseclass_tbl','id',$detail,$id);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	





	$data['users1']=$this->Admin_edit->shows_inner_class('courseclass_tbl','id',$id);


	$data['view']='admin/edit_class';
		$this->load->view('admin/index',$data);


	}
	public function class_content($id){

			$data['class_select']=$this->Admin_show->show_class('courseclass_tbl','ccmenu_id',$id);

				$data['users']=$this->Admin_show->get_roomidcourse2('cmenu_tbl','s_id',$id);


		$this->form_validation->set_rules('title','Title','required');
	
		
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

			$detail = array
					(
						
						'class_cid'=>$this->input->post('class_id'),
						'cmenu_cid'=>$this->input->post('cmenu_id'),
						'content'=>$this->input->post('content'),
							'title'=>$this->input->post('title')
							
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->add_content_class('courseclass_content_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			
		$data['users1']=$this->Admin_show->show_content_class('courseclass_content_tbl','cmenu_cid',$id);





		$data['view']='admin/class_content';
		$this->load->view('admin/index',$data);


	}
	public function delete_classcontent($clasmenu_id,$id){

		 $this->db->where('ccid',$id);
    $this->db->delete('courseclass_content_tbl');
    redirect(base_url() .'pathshaala_admin/class_content/'.$clasmenu_id);

	}
	public function edit_classcontent($clasmenu_id,$id){

	


		$this->form_validation->set_rules('title','Title','required');
	
		
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

			$detail = array
					(
						
						
						
							'class_cid'=>$this->input->post('class_id'),
						'cmenu_cid'=>$this->input->post('ccmenu_id'),
						'content'=>$this->input->post('content'),
							'title'=>$this->input->post('title')
							
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_edit->edite_inner_classcontent('courseclass_content_tbl','ccid',$detail,$id);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	



	$data['class_select']=$this->Admin_show->show_class('courseclass_tbl');

	$data['users1']=$this->Admin_edit->shows_inner_class_content('courseclass_content_tbl','ccid',$id);


	$data['view']='admin/edit_classcontent';
		$this->load->view('admin/index',$data);


	}
	public function viewresultmenu(){

		$data['user']=$this->Admin_show->menus_show('rmenus');

		$data['view']='admin/viewresultmenu';
		$this->load->view('admin/index',$data);
	}

	public function add_resultmenu(){
	  $this->form_validation->set_rules('menu', 'Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_menu('rmenus',$array);
				if($msg==0) {
					$data['success']='Menu Inserted Successfully';
				} else {
					$data['error']='Menu Inserted Faild';
				}
			}
		
		$data['view']='admin/add_resultmenu';
		$this->load->view('admin/index',$data);
	}
	public function resultmenu_status1($id,$update){
	    
		$msg=$this->Admin_status->resultmenu_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewresultmenu/'));
		}
	}
	public function resultmenu_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('rmenus');
    redirect(base_url() .'pathshaala_admin/viewresultmenu/'.$id);
	
	}
	public function edit_resultmenu($id){
		$this->form_validation->set_rules('menu', 'Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_menus('rmenus','id',$array,$id);
				if($msg==0) {
					$data['success']='Menu Updated Successfully';
				} else {
					$data['error']='Menu Updated Faild';
				}
			}
		$data['user11']=$this->Admin_edit->menu_show_edit('rmenus','id',$id);	
		$data['view']='admin/edit_resultmenu';
		$this->load->view('admin/index',$data);
	}

	public function viewresultsub(){

		$data['user']=$this->Admin_show->smenus_show('rmenusub_tbl');
		$data['select']=$this->Admin_show->sm_show('rmenus');

$data['view']='admin/viewresultsub';
		$this->load->view('admin/index',$data);

	}
	public function add_resultmenusub(){

		$data['select']=$this->Admin_show->sm_show('rmenus');

		 $this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('sub_menu');
				$array=array('s_menu_name'=>$this->input->post('sub_menu'),
					'menu_id'=>$this->input->post('menu'),
				
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('rmenusub_tbl',$array);
				if($msg==0) {
					$data['success']='Result Sub Menu Inserted Successfully';
				} else {
					$data['error']='Result Sub Menu Inserted Faild';
				}
			}
		

	$data['view']='admin/add_resultmenusub';
		$this->load->view('admin/index',$data);	
	}
	public function rsubmenu_status1($id,$update){
	    
		$msg=$this->Admin_status->rmenu_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewresultsub/'));
		}
	}
	public function rmenu_delete($id){
		 $this->db->where('s_id',$id);
    $this->db->delete('rmenusub_tbl');
    redirect(base_url() .'pathshaala_admin/viewresultsub/'.$id);
	
	}
		public function edit_rsubmenu($id){
		$this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('sub_menu');
				$array=array('s_menu_name'=>$this->input->post('sub_menu'),
					'menu_id'=>$this->input->post('menu'),
				
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('rmenusub_tbl','s_id',$array,$id);
				if($msg==0) {
					$data['success']='Sub Menu Updated Successfully';
				} else {
					$data['error']='Sub Menu Updated Faild';
				}
			}
			$data['select']=$this->Admin_show->sm_show('rmenus');
		$data['user11']=$this->Admin_edit->cmenu_show_edit('rmenusub_tbl','s_id',$id);	
		$data['view']='admin/edit_rsubmenu';
		$this->load->view('admin/index',$data);
	}
	public function view_result(){

		$data['user']=$this->Admin_show->welcome_show('resultcontent_tbl');

		$data['view']='admin/view_result';
		$this->load->view('admin/index',$data);
	}
	public function add_resultcontent(){

		//$data['select']=$this->Admin_show->sm_show('cmenus');
		$data['subselect']=$this->Admin_show->sm_show('rmenusub_tbl');

		$this->form_validation->set_rules('title','Title','required');
	
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						
						
						'menu_id'=>$this->input->post('subcat'),
						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('resultcontent_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			}




		$data['view']='admin/add_resultcontent';
		$this->load->view('admin/index',$data);
	}
	public function resultcontent_status1($id,$update){

		$msg=$this->Admin_status->resultc_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/view_result'));
		}


	}
	public function delete_resultcontent($id){
			
		 $this->db->where('id',$id);
    $this->db->delete('resultcontent_tbl');
    redirect(base_url() .'pathshaala_admin/view_result/'.$id);
	
		
		
	}
	public function edit_resultcontent($id){

			$data['subselect']=$this->Admin_show->sm_show('rmenusub_tbl');

		$this->form_validation->set_rules('title','Title','required');
	
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					(
						'menu_id'=>$this->input->post('subcat'),
						'content'=>$this->input->post('content'),
						'title'=>$this->input->post('title'));
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				$detail = array
					(		'menu_id'=>$this->input->post('subcat'),
						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->welcome_edetails('resultcontent_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->welcome_show_e('resultcontent_tbl','id',$id);



		$data['view']='admin/edit_resultcontent';
		$this->load->view('admin/index',$data);
	}
	public function viewadmissionmenu(){

		$data['user']=$this->Admin_show->menus_show('admissionmenus');

		$data['view']='admin/viewadmissionmenu';
		$this->load->view('admin/index',$data);
	}

	public function add_admissionmenu(){
	  $this->form_validation->set_rules('menu', 'Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_menu('admissionmenus',$array);
				if($msg==0) {
					$data['success']='Menu Inserted Successfully';
				} else {
					$data['error']='Menu Inserted Faild';
				}
			}
		
		$data['view']='admin/add_admissionmenu';
		$this->load->view('admin/index',$data);
	}
	public function admissionmenu_status1($id,$update){
	    
		$msg=$this->Admin_status->admissionmenu_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewadmissionmenu/'));
		}
	}
	public function admissionmenu_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('admissionmenus');
    redirect(base_url() .'pathshaala_admin/viewadmissionmenu/'.$id);
	
	}
	public function edit_admissionmenu($id){
		$this->form_validation->set_rules('menu', 'Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_menus('admissionmenus','id',$array,$id);
				if($msg==0) {
					$data['success']='Menu Updated Successfully';
				} else {
					$data['error']='Menu Updated Faild';
				}
			}
		$data['user11']=$this->Admin_edit->menu_show_edit('admissionmenus','id',$id);	
		$data['view']='admin/edit_admissionmenu';
		$this->load->view('admin/index',$data);
	}

	public function viewadmissionsub(){

		$data['user']=$this->Admin_show->smenus_show('admissionmenusub_tbl');
		$data['select']=$this->Admin_show->sm_show('admissionmenus');

$data['view']='admin/viewadmissionsub';
		$this->load->view('admin/index',$data);

	}
	public function add_admissionmenusub(){

		$data['select']=$this->Admin_show->sm_show('admissionmenus');

		 $this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('sub_menu');
				$array=array('s_menu_name'=>$this->input->post('sub_menu'),
					'menu_id'=>$this->input->post('menu'),
				
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('admissionmenusub_tbl',$array);
				if($msg==0) {
					$data['success']='Result Sub Menu Inserted Successfully';
				} else {
					$data['error']='Result Sub Menu Inserted Faild';
				}
			}
		

	$data['view']='admin/add_admissionmenusub';
		$this->load->view('admin/index',$data);	
	}
	public function admissionsubmenu_status1($id,$update){
	    
		$msg=$this->Admin_status->admissionmenu_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewadmissionsub/'));
		}
	}
	public function admissionsubmenu_delete($id){
		 $this->db->where('s_id',$id);
    $this->db->delete('admissionmenusub_tbl');
    redirect(base_url() .'pathshaala_admin/viewadmissionsub/'.$id);
	
	}
		public function edit_admissionsubmenu($id){
		$this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('sub_menu');
				$array=array('s_menu_name'=>$this->input->post('sub_menu'),
					'menu_id'=>$this->input->post('menu'),
				
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('admissionmenusub_tbl','s_id',$array,$id);
				if($msg==0) {
					$data['success']='Sub Menu Updated Successfully';
				} else {
					$data['error']='Sub Menu Updated Faild';
				}
			}
			$data['select']=$this->Admin_show->sm_show('admissionmenus');
		$data['user11']=$this->Admin_edit->cmenu_show_edit('admissionmenusub_tbl','s_id',$id);	
		$data['view']='admin/edit_admissionsubmenu';
		$this->load->view('admin/index',$data);
	}
	public function viewadmissionc(){

		$data['user']=$this->Admin_show->aboutc_show('admissionc_tbl');
		$data['select']=$this->Admin_show->sm_show('admissionmenus');
		$data['user1']=$this->Admin_show->smenus_show('admissionmenusub_tbl');
		

		$data['view']='admin/viewadmissionc';
		$this->load->view('admin/index',$data);
	}
	public function add_admissionc(){

		$data['select']=$this->Admin_show->sm_show('admissionmenus');
		$data['subselect']=$this->Admin_show->sm_show('admissionmenusub_tbl');

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'content'=>$this->input->post('content'),
						
						'about_cat'=>$this->input->post('menu'),
						'about_subcat'=>$this->input->post('smenu'),

						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('admissionc_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Content Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Content Inserted Faild !';
					}
		} 	
			}




		$data['view']='admin/add_admissionc';
		$this->load->view('admin/index',$data);
	}
	public function admissionc_status1($id,$update){

		$msg=$this->Admin_status->admissionc1_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewadmissionc'));
		}


	}
	public function admissionc_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('admissionc_tbl');
    redirect(base_url() .'pathshaala_admin/viewadmissionc/'.$id);
	
	}
	public function edit_admissionc($id){

		$data['select']=$this->Admin_show->sm_show('admissionmenus');
		$data['subselect']=$this->Admin_show->sm_show('admissionmenusub_tbl');

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Address','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 


				  	//$title=$this->input->post('smenu');

				
					$detail = array
					(
						'content'=>$this->input->post('content'),
						'about_cat'=>$this->input->post('menu'),
						'about_subcat'=>$this->input->post('smenu'),
						'title'=>$this->input->post('title')
						//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
					);
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
					//$title=$this->input->post('smenu');
				$detail = array
					(	'content'=>$this->input->post('content'),
						'about_cat'=>$this->input->post('menu'),
						'about_subcat'=>$this->input->post('smenu'),
						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title')
						//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
					);

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->about_edetails('admissionc_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	

		$data['aboutuser']=$this->Admin_edit->about_show_e('admissionc_tbl','id',$id);



		$data['view']='admin/edit_admissionc';
		$this->load->view('admin/index',$data);
	}
	public function jobimage_show(){
		$data['user']=$this->Admin_show->banner_show('jobimage_table');
		$data['view']='admin/jobimage_show';
		$this->load->view('admin/index',$data);
	}
	public function add_jobimage(){
	    $this->form_validation->set_rules('title', 'Title', 'required');
/*	      $this->form_validation->set_rules('content', 'Content', 'required');*/
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
		if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
	    else
			{
				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					('title'=>$this->input->post('title'),
					/*	'content'=>$this->input->post('content'),*/
						'image'=>$gallery['file_name']
						);
						//print_r($detail); die;
						$msg=$this->Admin_add->banner_insert('jobimage_table',$detail);
					if($msg==0)
					{
						$data['success'] = 'Job Image Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Job Image Faild !';
					}
					
				} 	
			}
		$data['view']='admin/add_jobimage';
		$this->load->view('admin/index',$data);
	}
	public function jobimage_edit($id){
		$this->form_validation->set_rules('title', 'Title', 'required');
	/*	$this->form_validation->set_rules('content', 'Content', 'required');*/
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$service_detail = array(
					'title'=>$this->input->post('title')
				/*	'content'=>$this->input->post('content')*/
			);	
				}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array('title'=>$this->input->post('title'),
				/*	'content'=>$this->input->post('content'),*/
					'image'=>$gallery['file_name']
					);
						//echo '<pre>';
			        }
				  if($this->Admin_edit->banner_edit('jobimage_table','id',$service_detail,$id)==false)
					{
						$data['success'] = 'Job Image Updated successfully !';
					}
					else
					{
						$data['error']   = 'Job Image Updated Faild !';
					}
				 	
			}
		$data['user']=$this->Admin_edit->banner_edit_show('jonimage_table','id',$id);
		$data['view']='admin/jobimage_edit';
		$this->load->view('admin/index',$data);
	}
	public function jobimage_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('jobimage_table');
    redirect(base_url() .'pathshaala_admin/jobimage_show/'.$id);
	
	}
	public function jobimage_status($id,$update){
	    
		$msg=$this->Admin_status->jobimage_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/jobimage_show/'));
		}
	}
	public function viewjobpost(){

		$data['user']=$this->Admin_show->show_jobpost('jobpost_tbl');

		$data['view']='admin/viewjobpost';
		$this->load->view('admin/index',$data);
	}

	public function add_jobpost(){

		$this->form_validation->set_rules('job_title', 'Job Tilte', 'required');
		$this->form_validation->set_rules('jobcity','Job City','required');
		$this->form_validation->set_rules('job_exprience','Job Exprience','required');
		
		$this->form_validation->set_rules('content','Content','required');
		$this->form_validation->set_rules('job_salery','Job Salery','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$title=$this->input->post('job_title');
					$detail = array
					('job_category'=>$this->input->post('job_category'),
						'job_type'=>$this->input->post('job_type'),
						'job_title'=>$this->input->post('job_title'),
						'slug' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title))),
						'job_city'=>$this->input->post('jobcity'),
						'job_ex'=>$this->input->post('job_exprience'),
						'job_content'=>$this->input->post('content'),
						

						'image'=>$gallery['file_name'],
						'job_salery'=>$this->input->post('job_salery'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('jobpost_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			}




		$data['view']='admin/add_jobpost';
		$this->load->view('admin/index',$data);
	}

	
	public function jobpost_status1($id,$update){

		$msg=$this->Admin_status->jobpost_status_logo($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewjobpost'));
		}


	}
	public function jobpost_delete($id){

		 $this->db->where('jobpost_id',$id);
    $this->db->delete('jobpost_tbl');
    redirect(base_url() .'pathshaala_admin/viewjobpost/'.$id);
	
	}
	public function edit_jobpost($id){

		$this->form_validation->set_rules('job_title', 'Job Tilte', 'required');
		$this->form_validation->set_rules('jobcity','Job City','required');
		$this->form_validation->set_rules('job_exprience','Job Exprience','required');
		
		$this->form_validation->set_rules('content','Content','required');
		$this->form_validation->set_rules('job_salery','Job Salery','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
					$title=$this->input->post('job_title');
					$detail = array
					('job_category'=>$this->input->post('job_category'),
						'job_type'=>$this->input->post('job_type'),
						'job_title'=>$this->input->post('job_title'),
							'slug' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title))),
						'job_city'=>$this->input->post('jobcity'),
						'job_ex'=>$this->input->post('job_exprience'),
						'job_content'=>$this->input->post('content'),
						

					
						'job_salery'=>$this->input->post('job_salery'));
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
					$title=$this->input->post('job_title');
				$detail = array
					('job_category'=>$this->input->post('job_category'),
						'job_type'=>$this->input->post('job_type'),
						'job_title'=>$this->input->post('job_title'),
							'slug' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title))),
						'job_city'=>$this->input->post('jobcity'),
						'job_ex'=>$this->input->post('job_exprience'),
						'job_content'=>$this->input->post('content'),
						

						'image'=>$gallery['file_name'],
						'job_salery'=>$this->input->post('job_salery'));

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->logo_edetails('jobpost_tbl','jobpost_id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	
			$data['user']=$this->Admin_edit->logo_e_show('jobpost_tbl','jobpost_id',$id);
			$data['view']='admin/edit_jobpost';
			$this->load->view('admin/index',$data);


	}
	/*-------------------------------------- job menu ---------------------------------------*/


	public function viewjobatmenu(){

		$data['user']=$this->Admin_show->menus_show('jobatmenus');

		$data['view']='admin/viewjobatmenu';
		$this->load->view('admin/index',$data);
	}

	public function add_jobatmenu(){
	  $this->form_validation->set_rules('menu', 'Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_menu('jobatmenus',$array);
				if($msg==0) {
					$data['success']='Menu Inserted Successfully';
				} else {
					$data['error']='Menu Inserted Faild';
				}
			}
		
		$data['view']='admin/add_jobatmenu';
		$this->load->view('admin/index',$data);
	}
	public function jobatmenu_status1($id,$update){
	    
		$msg=$this->Admin_status->jobatmenu_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewjobatmenu/'));
		}
	}
	public function jobatmenu_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('jobatmenus');
    redirect(base_url() .'pathshaala_admin/viewjobatmenu/'.$id);
	
	}
	public function edit_jobatmenu($id){
		$this->form_validation->set_rules('menu', 'Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_menus('jobatmenus','id',$array,$id);
				if($msg==0) {
					$data['success']='Menu Updated Successfully';
				} else {
					$data['error']='Menu Updated Faild';
				}
			}
		$data['user11']=$this->Admin_edit->menu_show_edit('jobatmenus','id',$id);	
		$data['view']='admin/edit_jobatmenu';
		$this->load->view('admin/index',$data);
	}

	/*--------------------------------------end menu -------------------------------------*/


		/*--------------------------------- End Sub Job at menu ------------------------------------*/


public function viewjobatsub(){

		$data['user']=$this->Admin_show->smenus_show('jobatmenusub_tbl');
		$data['select']=$this->Admin_show->sm_show('jobatmenus');

$data['view']='admin/viewjobatsub';
		$this->load->view('admin/index',$data);

	}
	public function add_jobatmenusub(){

		$data['select']=$this->Admin_show->sm_show('jobatmenus');

		 $this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('sub_menu');
				$array=array('s_menu_name'=>$this->input->post('sub_menu'),
					'menu_id'=>$this->input->post('menu'),
				
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('jobatmenusub_tbl',$array);
				if($msg==0) {
					$data['success']='Job At Pathshalaa Sub Menu Inserted Successfully';
				} else {
					$data['error']='Job At Pathshalaa Sub Menu Inserted Faild';
				}
			}
		

	$data['view']='admin/add_jobatmenusub';
		$this->load->view('admin/index',$data);	
	}
	public function jobatsubmenu_status1($id,$update){
	    
		$msg=$this->Admin_status->joibatsubmenu_status1($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewjobatsub/'));
		}
	}
	public function jobatsubmenu_delete($id){
		 $this->db->where('s_id',$id);
    $this->db->delete('jobatmenusub_tbl');
    redirect(base_url() .'pathshaala_admin/viewjobatsub/'.$id);
	
	}
		public function edit_jobatsubmenu($id){
		$this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('sub_menu');
				$array=array('s_menu_name'=>$this->input->post('sub_menu'),
					'menu_id'=>$this->input->post('menu'),
				
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('jobatmenusub_tbl','s_id',$array,$id);
				if($msg==0) {
					$data['success']='Sub Menu Updated Successfully';
				} else {
					$data['error']='Sub Menu Updated Faild';
				}
			}
			$data['select']=$this->Admin_show->sm_show('jobatmenus');
		$data['user11']=$this->Admin_edit->cmenu_show_edit('jobatmenusub_tbl','s_id',$id);	
		$data['view']='admin/edit_jobatsubmenu';
		$this->load->view('admin/index',$data);
	}

	/*--------------------------------- End Sub Job at menu ------------------------------------*/

	public function viewfaculty(){

		$data['user']=$this->Admin_show->welcome_show('faculty_tbl');

		$data['view']='admin/viewfaculty';
		$this->load->view('admin/index',$data);
	}
	public function add_faculty(){

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'content'=>$this->input->post('content'),
						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('faculty_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			}




		$data['view']='admin/add_faculty';
		$this->load->view('admin/index',$data);
	}
	public function faculty_status1($id,$update){

		$msg=$this->Admin_status->faculty_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewfaculty'));
		}


	}
	public function delete_faculty($id){

		$this->db->where('id',$id);
    $this->db->delete('faculty_tbl');
    redirect(base_url() .'pathshaala_admin/viewfaculty/'.$id);
	
		

	}
	public function edit_faculty($id){

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Address','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					(
						'content'=>$this->input->post('content'),
						'title'=>$this->input->post('title'));
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				$detail = array
					(	'content'=>$this->input->post('content'),
						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->welcome_edetails('faculty_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->welcome_show_e('faculty_tbl','id',$id);



		$data['view']='admin/edit_faculty';
		$this->load->view('admin/index',$data);
	}

	/*---------------------end faculty content -------------------------------------*/


	public function viewcontact(){

		$data['user']=$this->Admin_show->welcome_show('contact_details');

		$data['view']='admin/viewcontact';
		$this->load->view('admin/index',$data);
	}
	public function add_contactinfo(){

		$this->form_validation->set_rules('contact_title','Title','required');
		$this->form_validation->set_rules('contact_phone','Phone','required');
		$this->form_validation->set_rules('contact_email','Email','required');

			$this->form_validation->set_rules('contact_web','Web','required');
		$this->form_validation->set_rules('address','Address','required');
		//$this->form_validation->set_rules('contact_email','Email','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
          
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				//$title=$this->input->post('sub_menu');
				$array=array(
					'title'=>$this->input->post('contact_title'),
					'phone'=>$this->input->post('contact_phone'),
					'email'=>$this->input->post('contact_email'),
					'web'=>$this->input->post('contact_web'),
					'address'=>$this->input->post('address')
				
				//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('contact_details',$array);
				if($msg==0) {
					$data['success']=' Inserted Successfully';
				} else {
					$data['error']=' Inserted Faild';
				}
			}




		$data['view']='admin/add_contactinfo';
		$this->load->view('admin/index',$data);
	}
	public function contactinfo_status1($id,$update){

		$msg=$this->Admin_status->contactinfo_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewcontact'));
		}


	}
	public function delete_contactinfo($id){

		$this->db->where('id',$id);
    $this->db->delete('contact_details');
    redirect(base_url() .'pathshaala_admin/viewcontact/'.$id);
	
		

	}
	public function edit_contactinfo($id){

	$this->form_validation->set_rules('contact_title','Title','required');
		$this->form_validation->set_rules('contact_phone','Phone','required');
		$this->form_validation->set_rules('contact_email','Email','required');

			$this->form_validation->set_rules('contact_web','Web','required');
		$this->form_validation->set_rules('address','Address','required');

		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
          if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				//$title=$this->input->post('sub_menu');
				$array=array('title'=>$this->input->post('contact_title'),
					'phone'=>$this->input->post('contact_phone'),
					'email'=>$this->input->post('contact_email'),
					'web'=>$this->input->post('contact_web'),
					'address'=>$this->input->post('address')
				
				//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('contact_details','id',$array,$id);
				if($msg==0) {
					$data['success']='Contact Information Updated Successfully';
				} else {
					$data['error']='Contact Information Updated Faild';
				}
			}

		$data['user']=$this->Admin_edit->welcome_show_e('contact_details','id',$id);



		$data['view']='admin/edit_contactinfo';
		$this->load->view('admin/index',$data);
	}


/*-------------------------------------------- franchisee ----------------------------------------*/

	public function viewfrans(){

		$data['user']=$this->Admin_show->welcome_show('fran_tbl');

		$data['view']='admin/viewfrans';
		$this->load->view('admin/index',$data);
	}
	public function add_frans(){

		$this->form_validation->set_rules('menu','Menu','required');
		$this->form_validation->set_rules('title','Title','required');
		
		$this->form_validation->set_rules('content','Content','required');
		//$this->form_validation->set_rules('contact_email','Email','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
          
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				//$title=$this->input->post('sub_menu');
				$array=array(
					'title'=>$this->input->post('title'),
					'menu'=>$this->input->post('menu'),
					'content'=>$this->input->post('content')
					
				
				//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('fran_tbl',$array);
				if($msg==0) {
					$data['success']=' Inserted Successfully';
				} else {
					$data['error']=' Inserted Faild';
				}
			}




		$data['view']='admin/add_frans';
		$this->load->view('admin/index',$data);
	}
	public function frans_status1($id,$update){

		$msg=$this->Admin_status->frans_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewfrans'));
		}


	}
	public function delete_frans($id){

		$this->db->where('id',$id);
    $this->db->delete('fran_tbl');
    redirect(base_url() .'pathshaala_admin/viewfrans/'.$id);
	
		

	}
	public function edit_frans($id){

		$this->form_validation->set_rules('menu','Menu','required');
		$this->form_validation->set_rules('title','Title','required');
		
		$this->form_validation->set_rules('content','Content','required');

		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
          if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				//$title=$this->input->post('sub_menu');
				$array=array('menu'=>$this->input->post('menu'),
					'title'=>$this->input->post('title'),
					'content'=>$this->input->post('content')
				
				//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('fran_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']='Updated Successfully';
				} else {
					$data['error']='Updated Faild';
				}
			}

		$data['user']=$this->Admin_edit->welcome_show_e('fran_tbl','id',$id);



		$data['view']='admin/edit_frans';
		$this->load->view('admin/index',$data);
	}
/*--------------------------------------------------- enquiry franse ---------------------------*/


	public function viewneed(){

		$data['user']=$this->Admin_show->welcome_show('need_tbl');

		$data['view']='admin/viewneed';
		$this->load->view('admin/index',$data);
	}
	public function add_need(){

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'content'=>$this->input->post('content'),
						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('need_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			}




		$data['view']='admin/add_need';
		$this->load->view('admin/index',$data);
	}
	public function need_status1($id,$update){

		$msg=$this->Admin_status->need_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewneed'));
		}


	}
	public function delete_need($id){

		$this->db->where('id',$id);
    $this->db->delete('need_tbl');
    redirect(base_url() .'pathshaala_admin/viewneed/'.$id);
	
		

	}
	public function edit_need($id){

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Address','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					(
						'content'=>$this->input->post('content'),
						'title'=>$this->input->post('title'));
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				$detail = array
					(	'content'=>$this->input->post('content'),
						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->welcome_edetails('need_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	

		$data['user']=$this->Admin_edit->welcome_show_e('need_tbl','id',$id);



		$data['view']='admin/edit_need';
		$this->load->view('admin/index',$data);
	}
	
/*----------------------------------------------------------- we offer ------------------------- */

public function viewoffer(){

		$data['user']=$this->Admin_show->welcome_show('offer_tbl');

		$data['view']='admin/viewoffer';
		$this->load->view('admin/index',$data);
	}
	public function add_offer(){

	
		$this->form_validation->set_rules('title','Title','required');
		
		$this->form_validation->set_rules('content','Content','required');
		//$this->form_validation->set_rules('contact_email','Email','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
          
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				//$title=$this->input->post('sub_menu');
				$array=array(
					'title'=>$this->input->post('title'),
					
					'content'=>$this->input->post('content')
					
				
				//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('offer_tbl',$array);
				if($msg==0) {
					$data['success']=' Inserted Successfully';
				} else {
					$data['error']=' Inserted Faild';
				}
			}




		$data['view']='admin/add_offer';
		$this->load->view('admin/index',$data);
	}
	public function offer_status1($id,$update){

		$msg=$this->Admin_status->offer1_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewoffer'));
		}


	}
	public function delete_offer($id){

		$this->db->where('id',$id);
    $this->db->delete('offer_tbl');
    redirect(base_url() .'pathshaala_admin/viewoffer/'.$id);
	
		

	}
	public function edit_offer($id){

	
		$this->form_validation->set_rules('title','Title','required');
		
		$this->form_validation->set_rules('content','Content','required');

		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
          if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				//$title=$this->input->post('sub_menu');
				$array=array(
					'title'=>$this->input->post('title'),
					'content'=>$this->input->post('content')
				
				//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('offer_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']='Updated Successfully';
				} else {
					$data['error']='Updated Faild';
				}
			}

		$data['user']=$this->Admin_edit->welcome_show_e('offer_tbl','id',$id);



		$data['view']='admin/edit_offer';
		$this->load->view('admin/index',$data);
	}

	/*--------------------------------------------------------- add offer ---------------------------------------*/


	public function addofer($id){


			$data['users']=$this->Admin_show->get_roomidofer('offer_tbl','id',$id);

		$this->form_validation->set_rules('title','Title','required');
	
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$title=$this->input->post('title');

			
					$detail = array
					(
						
						'content'=>$this->input->post('content'),
						'offer_id'=>$this->input->post('offer_id'),
							'title'=>$this->input->post('title'),
							'url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->add_inner_edu('add_offer',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			
		$data['users1']=$this->Admin_show->show_inner_edu('add_offer','offer_id',$id);


			$data['view']='admin/addofer';
			$this->load->view('admin/index',$data);
		}
	public function delete_ofer($edu_id,$id){

		 $this->db->where('id',$id);
    $this->db->delete('add_offer');
    redirect(base_url() .'pathshaala_admin/addofer/'.$edu_id);


	}
	public function edit_ofer($edu_id,$id){

		$this->form_validation->set_rules('title','Title','required');
	
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$title=$this->input->post('title');

			
					$detail = array
					(
						
						'content'=>$this->input->post('content'),
						'offer_id'=>$this->input->post('offer_id'),
							'title'=>$this->input->post('title'),
							'url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_edit->edit_inner_edu('add_offer','id',$detail,$id);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	



		$data['usersiner']=$this->Admin_edit->shows_inner_edu('add_offer','id',$id);




			$data['view']='admin/edit_ofer';
			$this->load->view('admin/index',$data);

	}
	public function viewfransenquiry(){


$data['user']=$this->Admin_show->welcome_show('student_enquiry');

		$data['view']='admin/viewfransenquiry';
			$this->load->view('admin/index',$data);
	}
	public function delete_franinfo($id){

		$this->db->where('id',$id);
    $this->db->delete('student_enquiry');
    redirect(base_url() .'pathshaala_admin/viewfransenquiry/'.$id);


	}
	public function frans_detail($id){


$data['user']=$this->Admin_show->student_per_show('student_enquiry','id',$id);

		$data['view']='admin/frans_detail';
			$this->load->view('admin/index',$data);
	}

/*------------------------------------- Career Enquiry --------------------------------*/

	public function viewcareerenquiry(){


$data['user']=$this->Admin_show->career_show('job_tbl');

		$data['view']='admin/viewcareerenquiry';
			$this->load->view('admin/index',$data);
	}
	public function delete_careeren($id){

		$this->db->where('job_id',$id);
    $this->db->delete('job_tbl');
    redirect(base_url() .'pathshaala_admin/viewcareerenquiry/'.$id);


	}
	public function careeren_detail($id){


$data['user']=$this->Admin_show->student_per_show('job_tbl','job_id',$id);

		$data['view']='admin/careeren_detail';
			$this->load->view('admin/index',$data);
	}

	/*--------------------------------------------Anupam -------------------------------------------*/

	public function viewanupamenquiry(){


$data['user']=$this->Admin_show->career_show('anupam_tbl');

		$data['view']='admin/viewanupamenquiry';
			$this->load->view('admin/index',$data);
	}
	public function delete_anupam($id){

		$this->db->where('id',$id);
    $this->db->delete('anupam_tbl');
    redirect(base_url() .'pathshaala_admin/viewanupamenquiry/'.$id);


	}
	public function anupam_detail($id){


$data['user']=$this->Admin_show->student_per_show('anupam_tbl','id',$id);

		$data['view']='admin/anupam_detail';
			$this->load->view('admin/index',$data);
	}
/*-----------------------------------------------competitive ------------------------------------------*/


public function viewcompe(){

		$data['user']=$this->Admin_show->welcome_show('comp_tbl');

		$data['view']='admin/viewcompe';
		$this->load->view('admin/index',$data);
	}
	public function add_compe(){

	
		$this->form_validation->set_rules('title','Title','required');
		
		//$this->form_validation->set_rules('menu','Menu','required');
		//$this->form_validation->set_rules('contact_email','Email','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
          
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				//$title=$this->input->post('sub_menu');
				$array=array(
					'title'=>$this->input->post('title')
					
				
				
				//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('comp_tbl',$array);
				if($msg==0) {
					$data['success']=' Inserted Successfully';
				} else {
					$data['error']=' Inserted Faild';
				}
			}




		$data['view']='admin/add_compe';
		$this->load->view('admin/index',$data);
	}
	public function compe_status1($id,$update){

		$msg=$this->Admin_status->compe1_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewcompe'));
		}


	}
	public function delete_compe($id){

		$this->db->where('id',$id);
    $this->db->delete('comp_tbl');
    redirect(base_url() .'pathshaala_admin/viewcompe/'.$id);
	
		

	}
	public function edit_compe($id){

	
		$this->form_validation->set_rules('title','Title','required');
		
		//$this->form_validation->set_rules('menu','Menu','required');

		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
          if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				//$title=$this->input->post('sub_menu');
				$array=array(
					'title'=>$this->input->post('title')
					//'menu'=>$this->input->post('menu')
				
				//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('comp_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']='Updated Successfully';
				} else {
					$data['error']='Updated Faild';
				}
			}

		$data['user']=$this->Admin_edit->welcome_show_e('comp_tbl','id',$id);



		$data['view']='admin/edit_compe';
		$this->load->view('admin/index',$data);
	}
/*----------------------------------------------------------Competitvie Exam inner ------------------------------- */

public function add_compeexam($id){


			$data['users']=$this->Admin_show->get_roomidcompe('comp_tbl','id',$id);

		$this->form_validation->set_rules('menu','Menu Name','required');
		$this->form_validation->set_rules('title','Title','required');
	
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$title=$this->input->post('title');

			
					$detail = array
					(
						
						'menu_name'=>$this->input->post('menu'),
						'content'=>$this->input->post('content'),
						'menu'=>$this->input->post('compe_id'),
							'title'=>$this->input->post('title')
							
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->add_inner_edu('compeexam_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			
		$data['users1']=$this->Admin_show->show_inner_edu('compeexam_tbl','menu',$id);


			$data['view']='admin/add_compeexam';
			$this->load->view('admin/index',$data);
		}
	public function delete_compeexam($edu_id,$id){

		 $this->db->where('id',$id);
    $this->db->delete('compeexam_tbl');
    redirect(base_url() .'pathshaala_admin/add_compeexam/'.$edu_id);


	}




	public function edit_compeexam($edu_id,$id){

		$this->form_validation->set_rules('menu','Menu Name','required');

		$this->form_validation->set_rules('title','Title','required');
	
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$title=$this->input->post('title');

			
					$detail = array
					(
							'menu_name'=>$this->input->post('menu'),
						'content'=>$this->input->post('content'),
						'menu'=>$this->input->post('compe_id'),
							'title'=>$this->input->post('title')
						
					
						);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_edit->edit_inner_edu('compeexam_tbl','id',$detail,$id);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	



		$data['usersiner']=$this->Admin_edit->shows_inner_edu('compeexam_tbl','id',$id);




			$data['view']='admin/edit_compeexam';
			$this->load->view('admin/index',$data);

	}

	/*--------------------------------------------- Answers key------------------------------*/


public function viewanswer(){

		$data['user']=$this->Admin_show->welcome_show('answer_tbl');

		$data['view']='admin/viewanswer';
		$this->load->view('admin/index',$data);
	}
	public function add_answer(){

	
		$this->form_validation->set_rules('title','Title','required');
		
		//$this->form_validation->set_rules('menu','Menu','required');
		//$this->form_validation->set_rules('contact_email','Email','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
          
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				//$title=$this->input->post('sub_menu');
				$array=array(
					'title'=>$this->input->post('title')
					
				
				
				//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('answer_tbl',$array);
				if($msg==0) {
					$data['success']=' Inserted Successfully';
				} else {
					$data['error']=' Inserted Faild';
				}
			}




		$data['view']='admin/add_answer';
		$this->load->view('admin/index',$data);
	}
	public function answer_status1($id,$update){

		$msg=$this->Admin_status->answer1_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewanswer'));
		}


	}
	public function delete_answer($id){

		$this->db->where('id',$id);
    $this->db->delete('answer_tbl');
    redirect(base_url() .'pathshaala_admin/viewanswer/'.$id);
	
		

	}
	public function edit_answer($id){

	
		$this->form_validation->set_rules('title','Title','required');
		
		//$this->form_validation->set_rules('menu','Menu','required');

		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
          if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				//$title=$this->input->post('sub_menu');
				$array=array(
					'title'=>$this->input->post('title')
					//'menu'=>$this->input->post('menu')
				
				//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('answer_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']='Updated Successfully';
				} else {
					$data['error']='Updated Faild';
				}
			}

		$data['user']=$this->Admin_edit->welcome_show_e('answer_tbl','id',$id);



		$data['view']='admin/edit_answer';
		$this->load->view('admin/index',$data);
	}

		/*--------------------------------------------- Answers key Solution------------------------------*/


public function add_answerkey($id){


			$data['users']=$this->Admin_show->get_roomidanswer('answer_tbl','id',$id);

	
		$this->form_validation->set_rules('title','Title');
	
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');



		 if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'file'=>$gallery['file_name'],
						
						'content'=>$this->input->post('content'),
						'menu'=>$this->input->post('answerkey_id'),
						
							'title'=>$this->input->post('title')
							);
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('answerkey_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Answers Key Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Answers Key Inserted Faild !';
					}
		} 	
			}


		$data['users1']=$this->Admin_show->show_inner_edu('answerkey_tbl','menu',$id);


			$data['view']='admin/add_answerkey';
			$this->load->view('admin/index',$data);
		}
	public function delete_answerkey($edu_id,$id){

		 $this->db->where('id',$id);
    $this->db->delete('answerkey_tbl');
    redirect(base_url() .'pathshaala_admin/add_answerkey/'.$edu_id);


	}


 

	public function edit_answerkey($edu_id,$id){

		

		$this->form_validation->set_rules('title','Title','required');
	
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');




		     if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				
					$detail = array
					(
					
					
						'content'=>$this->input->post('content'),
						'menu'=>$this->input->post('answerkey_id'),
						
							'title'=>$this->input->post('title'));
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
				$detail = array
					(
						'file'=>$gallery['file_name'],
						
						'content'=>$this->input->post('content'),
						'menu'=>$this->input->post('answerkey_id'),
						'title'=>$this->input->post('title')
						);

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->welcome_edetails('answerkey_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	



		$data['usersiner']=$this->Admin_edit->shows_inner_edu('answerkey_tbl','id',$id);




			$data['view']='admin/edit_answerkey';
			$this->load->view('admin/index',$data);

	}
/*------------------------------------------------- more menu ------------------------------------ */

public function viewmenumore(){

		$data['user']=$this->Admin_show->menus_show('menusmore_tbl');

		$data['view']='admin/viewmenumore';
		$this->load->view('admin/index',$data);
	}

	public function add_moremenu(){
	  $this->form_validation->set_rules('menu', 'Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_menu('menusmore_tbl',$array);
				if($msg==0) {
					$data['success']='Menu Inserted Successfully';
				} else {
					$data['error']='Menu Inserted Faild';
				}
			}
		
		$data['view']='admin/add_moremenu';
		$this->load->view('admin/index',$data);
	}
	public function menumore_status1($id,$update){
	    
		$msg=$this->Admin_status->menumore_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewmenumore/'));
		}
	}
	public function menumore_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('menusmore_tbl');
    redirect(base_url() .'pathshaala_admin/viewmenumore/'.$id);
	
	}
	public function edit_menumore($id){
		$this->form_validation->set_rules('menu', 'Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('menu');
				$array=array('menu_name'=>$this->input->post('menu'),
				
				'menu_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_menus('menusmore_tbl','id',$array,$id);
				if($msg==0) {
					$data['success']='Menu Updated Successfully';
				} else {
					$data['error']='Menu Updated Faild';
				}
			}
		$data['user11']=$this->Admin_edit->menu_show_edit('menusmore_tbl','id',$id);	
		$data['view']='admin/edit_menumore';
		$this->load->view('admin/index',$data);
	}

/*-------------------------------------submenu more ---------------------------------------*/

public function viewsmenumore(){

		$data['user']=$this->Admin_show->smenus_show('smenumore_tbl');
		$data['select']=$this->Admin_show->sm_show('menusmore_tbl');

		$data['view']='admin/viewsmenumore';
		$this->load->view('admin/index',$data);
	}
	public function add_smenumore(){
			$data['select']=$this->Admin_show->sm_show('menusmore_tbl');

	  $this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				
				$title=$this->input->post('sub_menu');
				$array=array('s_menu_name'=>$this->input->post('sub_menu'),
					'menu_id'=>$this->input->post('menu'),
				
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				$msg=$this->Admin_add->add_s_menu('smenumore_tbl',$array);
				if($msg==0) {
					$data['success']='Sub Menu Inserted Successfully';
				} else {
					$data['error']='Sub Menu Inserted Faild';
				}
			}
		
		$data['view']='admin/add_smenumore';
		$this->load->view('admin/index',$data);
	}
	public function smenumore_status1($id,$update){
	    
		$msg=$this->Admin_status->smenumore_status11($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewsmenumore/'));
		}
	}
	public function smenumore_delete($id){
		 $this->db->where('s_id',$id);
    $this->db->delete('smenumore_tbl');
    redirect(base_url() .'pathshaala_admin/viewsmenumore/'.$id);
	
	}
	public function edit_smenumore($id){
		$this->form_validation->set_rules('sub_menu', 'Sub Menu', 'required');
	  
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('sub_menu');
				$array=array('s_menu_name'=>$this->input->post('sub_menu'),
					'menu_id'=>$this->input->post('menu'),
				
				's_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				
				
				
				);
				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_smenus('smenumore_tbl','s_id',$array,$id);
				if($msg==0) {
					$data['success']='Sub Menu Updated Successfully';
				} else {
					$data['error']='Sub Menu Updated Faild';
				}
			}
			$data['select']=$this->Admin_show->sm_show('menusmore_tbl');
		$data['user11']=$this->Admin_edit->smenu_show_edit('smenumore_tbl','s_id',$id);	
		$data['view']='admin/edit_smenumore';
		$this->load->view('admin/index',$data);
	}
/*-------------------------------------- More content --------------------------------------*/

public function viewmorecontent(){

		$data['user']=$this->Admin_show->aboutc_show('morecontent_tbl');
		$data['select']=$this->Admin_show->sm_show('menusmore_tbl');
		$data['user1']=$this->Admin_show->smenus_show('smenumore_tbl');


		

		$data['view']='admin/viewmorecontent';
		$this->load->view('admin/index',$data);
	}
	public function add_morec(){

		$data['select']=$this->Admin_show->sm_show('menusmore_tbl');
		$data['user1']=$this->Admin_show->smenus_show('smenumore_tbl');

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					(
						'content'=>$this->input->post('content'),
						
						'about_cat'=>$this->input->post('menu'),
						'about_subcat'=>$this->input->post('smenu'),

						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->logo_details('morecontent_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Content Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Content Inserted Faild !';
					}
		} 	
			}




		$data['view']='admin/add_morec';
		$this->load->view('admin/index',$data);
	}
	public function morec_status1($id,$update){

		$msg=$this->Admin_status->more1_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewmorecontent'));
		}


	}
	public function morec_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('morecontent_tbl');
    redirect(base_url() .'pathshaala_admin/viewmorecontent/'.$id);
	
	}
	public function edit_morec($id){

	$data['select']=$this->Admin_show->sm_show('menusmore_tbl');
		$data['user1']=$this->Admin_show->smenus_show('smenumore_tbl');

		$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Address','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);


				 if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 


				  	//$title=$this->input->post('smenu');

				
					$detail = array
					(
						'content'=>$this->input->post('content'),
						'about_cat'=>$this->input->post('menu'),
						'about_subcat'=>$this->input->post('smenu'),
						'title'=>$this->input->post('title')
						//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
					);
			
				}
				else { 


						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
					//$title=$this->input->post('smenu');
				$detail = array
					(	'content'=>$this->input->post('content'),
						'about_cat'=>$this->input->post('menu'),
						'about_subcat'=>$this->input->post('smenu'),
						

						'image'=>$gallery['file_name'],
						'title'=>$this->input->post('title')
						//'s_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
					);

}
						//print_r($detail); die;
					//print_r($detail); die;
					if($msg=$this->Admin_edit->about_edetails('morecontent_tbl','id',$detail,$id)==false)
					//'staff_managment','sid',$detail,$id
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
			
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 	

		$data['aboutuser']=$this->Admin_edit->about_show_e('morecontent_tbl','id',$id);



		$data['view']='admin/edit_morec';
		$this->load->view('admin/index',$data);
	}
	public function homeabout_show(){
		$data['user']=$this->Admin_show->banner_show('homeabout_table');
		$data['view']='admin/homeabout_show';
		$this->load->view('admin/index',$data);
	}
	
	public function homeabout_edit($id){
		$this->form_validation->set_rules('title', 'Title', 'required');
		$this->form_validation->set_rules('content', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$service_detail = array(
					'title'=>$this->input->post('title'),
					'content'=>$this->input->post('content')
			);	
				}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array('title'=>$this->input->post('title'),
					'content'=>$this->input->post('content'),
					'image'=>$gallery['file_name']
					);
						//echo '<pre>';
			        }
				  if($this->Admin_edit->banner_edit('homeabout_table','id',$service_detail,$id)==false)
					{
						$data['success'] = 'Home About Updated successfully !';
					}
					else
					{
						$data['error']   = 'Home About Updated Faild !';
					}
				 	
			}
		$data['user']=$this->Admin_edit->banner_edit_show('homeabout_table','id',$id);
		$data['view']='admin/homeabout_edit';
		$this->load->view('admin/index',$data);
	}
	public function homeabout_delete($id){
		 $this->db->where('id',$id);
    $this->db->delete('homeabout_table');
    redirect(base_url() .'pathshaala_admin/homeabout_show/'.$id);
	
	}
	public function homeabout_status($id,$update){
	    
		$msg=$this->Admin_status->homeabout1_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/homeabout_show/'));
		}
	}
	public function viewmission(){

			$data['user']=$this->Admin_show->edugate_show('mission_tbl');

			$data['view']='admin/viewmission';
			$this->load->view('admin/index',$data);
		}
		public function add_mission(){

				$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			
					$detail = array
					(
						'content'=>$this->input->post('content'),
						

					
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->edugate_details('mission_tbl',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			




			$data['view']='admin/add_mission';
			$this->load->view('admin/index',$data);
		}
		public function mission_status($id,$update){
			$msg=$this->Admin_status->mission1_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('pathshaala_admin/viewmission'));
		}

		}
		public function delete_mission($id){
			$this->db->where('id',$id);
    $this->db->delete('mission_tbl');
    redirect(base_url() .'pathshaala_admin/viewmission/'.$id);


		}
		public function edit_mission($id){

			$this->form_validation->set_rules('title','Title','required');
		$this->form_validation->set_rules('content','Content','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			
					$detail = array
					(
						'content'=>$this->input->post('content'),
						

					
						'title'=>$this->input->post('title'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_edit->edugatee_details('mission_tbl','id',$detail,$id);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Updated Successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
		} 

			$data['user']=$this->Admin_edit->eduget_show_e('mission_tbl','id',$id);
			$data['view']='admin/edit_mission';
			$this->load->view('admin/index',$data);
			

		}
		public function viewaskquestion(){

			$data['user']=$this->Admin_show->edugate_show('question_tbl');

			$data['view']='admin/viewaskquestion';
			$this->load->view('admin/index',$data);
		}
		public function questionask_delete($id){
			$this->db->where('id',$id);
    $this->db->delete('question_tbl');
    redirect(base_url() .'pathshaala_admin/viewaskquestion/'.$id);


		}





























































	














	public function menu_category(){
		$data['user']=$this->Admin_show->show_query('cat');
		$data['view']='admin/menu_category';
		$this->load->view('admin/index',$data);
	}
	
	
	public function menu1_delete($id){
		$msg=$this->Admin_delete->menu_delete('cat','id',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
		
		$data['user']=$this->Admin_show->menucate_show('cat');
		
		
		$data['view']='admin/menu_category';
		$this->load->view('admin/index',$data);
	}
	public function staff_category()
	{
		
$data['user']=$this->Admin_show->show_staff('staff');
$data['view']='admin/staff_category';
$this->load->view('admin/index',$data);

	}

public function staff_edit($id){
		 $this->form_validation->set_rules('staff_name','Staff_Name','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


				$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array('name' =>$this->input->post('staff_name'),
				'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title))));


				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_staff('staff','id',$array,$id);
				if($msg==0) {
					$data['success']='Staff Category Updated Successfully';
				} else {
					$data['error']='Staff Category Updated Faild';
				}
			}
		$data['user11']=$this->Admin_edit->staff_show_edit('staff','id',$id);	
		$data['view']='admin/staff_edit';
		$this->load->view('admin/index',$data);
	}


	public function add_staff(){


		 $this->form_validation->set_rules('staff_name','Staff_Name','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

			$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array('name' =>$this->input->post('staff_name'),
				'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title))));
			//$array=array('name'=>$this->input->post('menu'),
          // 'url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))

            	$msg=$this->Admin_add->add_staff('staff',$array);
            	if($msg==0) {
					$data['success']='Staff Category Inserted Successfully';
				} else {
					$data['error']='Staff Category Inserted Faild';
				}
}

	$data['view']='admin/add_staff';
$this->load->view('admin/index',$data);	
	}

	public function staff_status($id,$update){
	    
		$msg=$this->Admin_status->staff_category_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/staff_category'));
		}
	}
	public function staff_delete($id){
		$msg=$this->Admin_delete->staff_delete('staff','id',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
		
		$data['user']=$this->Admin_show->staffcate_show('staff');
		
		
		$data['view']='admin/staff_category';
		$this->load->view('admin/index',$data);
	}

	public function staff_management()
	{
		
$data['user']=$this->Admin_show->show_staff('staff_managment');
$data['view']='admin/staff_management';
$this->load->view('admin/index',$data);

	}
	public function add_staff_emp(){


 $this->form_validation->set_rules('s_staff','Staff Name','required');
  $this->form_validation->set_rules('u_name','Managment Name','required');
   $this->form_validation->set_rules('m_designation','designation','required');
   $this->form_validation->set_rules('m_address','Permanent Address','required');
     $this->form_validation->set_rules('mc_address','Communication Address','required');
     $this->form_validation->set_rules('m_mobile','Mobile','required');
  
     $this->form_validation->set_rules('m_salery','Salery','required');
       $this->form_validation->set_rules('gender','Gender','required');
         $this->form_validation->set_rules('m_dob','DOB','required');
         $this->form_validation->set_rules('m_jdob','Joining Date','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					('staff'=>$this->input->post('s_staff'),
						's_name'=>$this->input->post('u_name'),
						'designation'=>$this->input->post('m_designation'),
						'perm_address'=>$this->input->post('m_address'),
						'comm_address'=>$this->input->post('mc_address'),
						'contect_no'=>$this->input->post('m_mobile'),

						'img'=>$gallery['file_name'],
						'salery'=>$this->input->post('m_salery'),
						'gender'=>$this->input->post('gender'),
						'dob'=>$this->input->post('m_dob'),
						'join_date'=>$this->input->post('m_jdob'));
						//'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
					//print_r($detail); die;
					$msg=$this->Admin_add->emp_detail('staff_managment',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	
			}

        $data['user']=$this->Admin_show->show_staff_cat('staff');
		$data['view']='admin/add_staff_emp';
		$this->load->view('admin/index',$data);
	}
	public function management_staff_status($id,$update){
	    
		$msg=$this->Admin_status->staff_manage_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('health_admin/staff_management'));
		}
	}
	public function staff_manage_delete($id){

			$msg=$this->Admin_delete->staff_manag_delete('staff_managment','sid',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
		
		$data['user']=$this->Admin_show->staff_ma_show('staff_managment');
		
		
		$data['view']='admin/staff_management';
		$this->load->view('admin/index',$data);


	}
	public function edit_staff_emp($id){

			//$data['user1']=$this->Admin_show->category_show_menu('cat');	




 $this->form_validation->set_rules('s_staff','Staff Name','required');
  $this->form_validation->set_rules('u_name','Managment Name','required');
   $this->form_validation->set_rules('m_designation','designation','required');
   $this->form_validation->set_rules('m_address','Permanent Address','required');
     $this->form_validation->set_rules('mc_address','Communication Address','required');
     $this->form_validation->set_rules('m_mobile','Mobile','required');
  
     $this->form_validation->set_rules('m_salery','Salery','required');
       $this->form_validation->set_rules('gender','Gender','required');
         $this->form_validation->set_rules('m_dob','DOB','required');
         $this->form_validation->set_rules('m_jdob','Joining Date','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
				//$this->load->library('upload', $config);
				  if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
					$detail = array
					('staff'=>$this->input->post('s_staff'),
						's_name'=>$this->input->post('u_name'),
						'designation'=>$this->input->post('m_designation'),
						'perm_address'=>$this->input->post('m_address'),
						'comm_address'=>$this->input->post('mc_address'),
						'contect_no'=>$this->input->post('m_mobile'),

					
						'salery'=>$this->input->post('m_salery'),
						'gender'=>$this->input->post('gender'),
						'dob'=>$this->input->post('m_dob'),
						'join_date'=>$this->input->post('m_jdob'));
			
				}
				else { 
						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
					$detail = array
					('staff'=>$this->input->post('s_staff'),
						's_name'=>$this->input->post('u_name'),
						'designation'=>$this->input->post('m_designation'),
						'perm_address'=>$this->input->post('m_address'),
						'comm_address'=>$this->input->post('mc_address'),
						'contect_no'=>$this->input->post('m_mobile'),

						'img'=>$gallery['file_name'],
						'salery'=>$this->input->post('m_salery'),
						'gender'=>$this->input->post('gender'),
						'dob'=>$this->input->post('m_dob'),
						'join_date'=>$this->input->post('m_jdob'));

}

  if($this->Admin_edit->edit_managemt('staff_managment','sid',$detail,$id)==false)
					{
						$data['success'] = 'Management Updated successfully !';
					}
					else
					{
						$data['error']   = 'Management Updated Faild !';
					}





	
		} 	
		


		$data['userc']=$this->Admin_show->manage_staff_show('staff');
		$data['users']=$this->Admin_edit->management_edit_show('staff_managment','sid',$id);


$data['view']='admin/edit_staff_emp';
		$this->load->view('admin/index',$data);

	}
	public function room(){

  $data['user']=$this->Admin_show->room_show_model('tbl_hotelroom');

		$data['view']='admin/room';
		$this->load->view('admin/index',$data);
	}

	public function add_room(){
		//$this->form_validation->set_rules('s_staff','Staff Name','required');

		$this->form_validation->set_rules('title','Room Title','required');
		$this->form_validation->set_rules('room_content','Short Description','required');
		$this->form_validation->set_rules('room_fcontent','Description','required');
		$this->form_validation->set_rules('room_price','Room Price','required');
		$this->form_validation->set_rules('room_perday','day','required');
		
  $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');

				if($this->form_validation->run() == FALSE){
					$data['error']=false;
				}else{


				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
					if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				  	$r_title=$this->input->post('title');
					$detail = array
					('room_title'=>$this->input->post('title'),
						'room_content'=>$this->input->post('room_content'),
						'room_contentfull'=>$this->input->post('room_fcontent'),
						'room_price'=>$this->input->post('room_price'),
						'room_perday'=>$this->input->post('room_perday'),


						'room_img'=>$gallery['file_name'],
					'url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$r_title)))
				);

					$msg=$this->Admin_add->add_room_model('tbl_hotelroom',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Room Added Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
		} 	


				}



		$data['view']='admin/add_room';
		$this->load->view('admin/index',$data);
	}


	public function edit_room($id){
		//$this->form_validation->set_rules('s_staff','Staff Name','required');
				
				




	$this->form_validation->set_rules('title','Room Title','required');
		$this->form_validation->set_rules('room_content','Short Description','required');
		$this->form_validation->set_rules('room_fcontent','Description','required');
		$this->form_validation->set_rules('room_price','Room Price','required');
		$this->form_validation->set_rules('room_perday','day','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
				//$this->load->library('upload', $config);
				  if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
				  	 	$r_title=$this->input->post('title');
					$detail = array
					('room_title'=>$this->input->post('title'),
						'room_content'=>$this->input->post('room_content'),
						'room_contentfull'=>$this->input->post('room_fcontent'),
						'room_price'=>$this->input->post('room_price'),
						'room_perday'=>$this->input->post('room_perday'),
'url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$r_title)))
						);
			
				}
				else { 
						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
					$detail = array
					('room_title'=>$this->input->post('title'),
						'room_content'=>$this->input->post('room_content'),
						'room_price'=>$this->input->post('room_price'),
						'room_perday'=>$this->input->post('room_perday'),

						'room_img'=>$gallery['file_name']);

}

  if($this->Admin_edit->edit_room_edit('tbl_hotelroom','room_id',$detail,$id)==false)
					{
						$data['success'] = 'Hotel Room Updated successfully !';
					}
					else
					{
						$data['error']   = 'Hotel Room Updated Faild !';
					}





	
		} 	
		

	$data['showroom']=$this->Admin_show->edit_show_room('tbl_hotelroom','room_id',$id);



		$data['view']='admin/edit_room';
		$this->load->view('admin/index',$data);
	}





	public function room_status($id,$update){
		$msg=$this->Admin_status->room_status_model($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/room'));
		}


	}
	public function hot_deal($id,$update){
		$msg=$this->Admin_status->room_hotdeal($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/room'));
		}


	}
	public function room_delete($id){

			$msg=$this->Admin_delete->room_delete('tbl_hotelroom','room_id',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
		
		$data['user']=$this->Admin_show->room_delete_show('tbl_hotelroom');
		
		
		$data['view']='admin/staff_management';
		$this->load->view('admin/index',$data);


	}
	public function eminities($id){

		$data['users']=$this->Admin_show->get_roomid('tbl_hotelroom','room_id',$id);
	

		//$data->form_validation->set_rules('room_emid');
		$this->form_validation->set_rules('em_title','Eminities Title','required');
		$this->form_validation->set_rules('em_detail','Eminities Details','required');
		$this->form_validation->set_error_delimiters('<div class="error_class">','</div>');
		  //$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');

		  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'room_eid'=>$this->input->post('room_emid'),
				'em_title'=>$this->input->post('em_title'),
				'em_detail'=>$this->input->post('em_detail')
			
				);
				$msg=$this->Admin_add->room_eminities_model_add('tbl_eminities',$array);
				if($msg==0){
					$data['success']='Eminities Inserted Successfully';
				} else {
					$data['error']='Eminities Inserted Faild';
				}
			}
	$data['users1']=$this->Admin_show->eminities_shoe_model('tbl_eminities','room_eid',$id);

$data['view']='admin/eminities';
		$this->load->view('admin/index',$data);

	}
	public function room_eminities_delete($room_id,$id){

		
		 $this->db->where('em_id',$id);
    $this->db->delete('tbl_eminities');
    redirect(base_url() .'shop_admin/eminities/'.$room_id);

		


	}
	public function edit_eminities($room_id,$id){

		
		//$data['userc']=$this->Admin_show->manage_staff_show('staff');

		$this->form_validation->set_rules('room_emid');
		$this->form_validation->set_rules('em_title','Eminities Title','required');
		$this->form_validation->set_rules('em_detail','Eminities Detail','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array('room_eid' =>$this->input->post('room_emid'),
				'em_title' =>$this->input->post('em_title'),
			    'em_detail' =>$this->input->post('em_detail')

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);


				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_eminities('tbl_eminities','em_id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['userem']=$this->Admin_show->edit_show_emi('tbl_eminities','em_id',$id);

		$data['view']='admin/edit_eminities';
		$this->load->view('admin/index',$data);


	}
	public function moreimage($id){

	$data['users']=$this->Admin_show->get_roomid('tbl_hotelroom','room_id',$id);	


	$this->form_validation->set_rules('room_img_name','Name','required');

	$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');

				if($this->form_validation->run() == FALSE){
					$data['error']=false;
				}else{


				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
					if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
					$detail = array
					(	'room_i_id'=>$this->input->post('room_id'),
						'room_img_title'=>$this->input->post('room_img_name'),
						'room_moreimg'=>$gallery['file_name']);

					$msg=$this->Admin_add->add_room_moreimg('tbl_hotelmoreimg',$detail);
					//$msg=$this->Admin_edit->edit_managemt('cat','id',$array,$id);
					if($msg==0)
					{
						$data['success'] = 'Room Image Upload Successfully !';
					}
					else
					{
						$data['error']   = 'Uploaded Faild !';
					}
		} 	


				}


$data['moreimg']=$this->Admin_show->more_img('tbl_hotelmoreimg','room_i_id',$id);


	$data['view']='admin/moreimage';
		$this->load->view('admin/index',$data);


	}
	public function moreimg_delete($room_id,$id){

		 $this->db->where('more_id',$id);
    $this->db->delete('tbl_hotelmoreimg');
    redirect(base_url() .'shop_admin/moreimage/'.$room_id);


	}
	public function edit_moreimg($room_id,$id){

$this->form_validation->set_rules('room_img_name','Room Title','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {


			    $config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
				//$this->load->library('upload', $config);
				  if($config['file_name']==""){

				  	$this->upload->do_upload('file');
				  	$gallery = $this->upload->data(); 
					$detail = array
					('room_img_title'=>$this->input->post('room_img_name'),
						'room_i_id'=>$this->input->post('room_id')
						

						);
			
				}
				else { 
						$this->upload->do_upload('file');
					$gallery = $this->upload->data(); 
					$detail = array
					('room_img_title'=>$this->input->post('room_img_name'),
						'room_i_id'=>$this->input->post('room_id'),
						

						'room_moreimg'=>$gallery['file_name']);

}

  if($this->Admin_edit->edit_room_more('tbl_hotelmoreimg','more_id',$detail,$id)==false)
					{
						$data['success'] = 'Hotel Image Updated successfully !';
					}
					else
					{
						$data['error']   = 'Hotel Image Updated Faild !';
					}





	
		} 	




$data['useremore']=$this->Admin_show->edit_show_more('tbl_hotelmoreimg','more_id',$id);
$data['view']='admin/edit_moreimg';
		$this->load->view('admin/index',$data);

	}



	public function room_service($id){

		$data['users']=$this->Admin_show->get_roomid('tbl_hotelroom','room_id',$id);	
		//$data['roomservice']=$this->Admin_show->show_rservice('tbl_roomservice');
		$this->form_validation->set_rules('room_service','Room Service','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				$array = array(
				'service_name' =>$this->input->post('room_service'),
				'room_sid' =>$this->input->post('room_emid')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);
				$msg=$this->Admin_add->add_roomservice('tbl_roomservice',$array);
				if($msg==0) {
					$data['success']=' Room Service Added Successfully';
				} else {
					$data['error']=' Added Faild';
				}
			}

$data['roomservice']=$this->Admin_show->show_rservice('tbl_roomservice','room_sid',$id);

		$data['view']='admin/room_service';
		$this->load->view('admin/index',$data);

	}
	public function delete_roomservice($room_id,$id){


		 $this->db->where('rservice_id',$id);
    $this->db->delete('tbl_roomservice');
    redirect(base_url() .'shop_admin/room_service/'.$room_id);

		

	}
	public function edit_roomservice($room_id,$id){



			$this->form_validation->set_rules('room_emid');
		$this->form_validation->set_rules('room_service','Room Service','required');
		
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array('room_sid' =>$this->input->post('room_emid'),
				'service_name' =>$this->input->post('room_service')
			   

				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);


				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_room_s('tbl_roomservice','rservice_id',$array,$id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['userroomservice']=$this->Admin_show->edit_show_rservice('tbl_roomservice','rservice_id',$id);

		$data['view']='admin/edit_roomservice';
		$this->load->view('admin/index',$data);





	}
	public function hotel_service_show(){

		$data['hotelservice']=$this->Admin_show->hotel_service_s('tbl_hotelservice');

$data['view']='admin/hotel_service_show';
		$this->load->view('admin/index',$data);

	}

	public function add_hotel_service(){

		$this->form_validation->set_rules('hotel_service','Hotel Service','required');



		$this->form_validation->set_error_delimiters('<div class="error_class">','</div>');
		  //$this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');

		  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				
				'hservice_name'=>$this->input->post('hotel_service')
			
				);
				$msg=$this->Admin_add->add_hotelservice('tbl_hotelservice',$array);
				if($msg==0){
					$data['success']='Hotel Service  Inserted Successfully';
				} else {
					$data['error']='Hotel Service Inserted Faild';
				}
			}
	



		$data['view']='admin/add_hotel_service';
		$this->load->view('admin/index',$data);


	}
	public function room_no($id){


	$data['users']=$this->Admin_show->get_roomid('tbl_hotelroom','room_id',$id);


		$this->form_validation->set_rules('room_number','Room Number','required');
		$this->form_validation->set_error_delimiters('<div class="error_class">','</div>');

		  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'rn_room_id'=>$this->input->post('room_emid'),
				'rn_number'=>$this->input->post('room_number')
			
				);
				$msg=$this->Admin_add->add_room_number('tbl_room_number',$array);
				if($msg==0){
					$data['success']='Hotel Room  Inserted Successfully';
				} else {
					$data['error']='Hotel Room Inserted Faild';
				}
			}

			$data['room_nu']=$this->Admin_show->room_no_show('tbl_room_number','rn_room_id',$id);

		$data['view']='admin/room_number';
		$this->load->view('admin/index',$data);

	}
	public function room_no_delete($room_id,$id){

		$this->db->where('rn_id',$id);
    $this->db->delete('tbl_room_number');
    redirect(base_url() .'shop_admin/room_no/'.$room_id);


	}
	public function edit_room_number($room_id,$id){
		$data['users']=$this->Admin_show->get_roomid('tbl_hotelroom','room_id',$id);

		$data['en_show']=$this->Admin_show->r_nu_show('tbl_room_number','rn_id',$id);

		$this->form_validation->set_rules('eroom_number','Room Number','required');
				$this->form_validation->set_error_delimiters('<div class="error_class">','</div>');

		  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'rn_room_id'=>$this->input->post('room_emid'),
				'rn_number'=>$this->input->post('eroom_number')
			
				);
				$msg=$this->Admin_edit->edit_eroom_number('tbl_room_number','rn_id',$array,$id);
				if($msg==0){
					$data['success']='Hotel Room  Updated Successfully';
				} else {
					$data['error']='Hotel Room Updated Faild';
				}
			}


			



		$data['view']='admin/edit_room_number';
		$this->load->view('admin/index',$data);



	}
	public function travel_show(){

		$data['travel_s']=$this->Admin_show->travel_show_model('tbl_travel');

			$data['view']='admin/travel_show';
			$this->load->view('admin/index',$data);

	}
	public function add_travel(){


			$this->form_validation->set_rules('place','Place','required');
			$this->form_validation->set_rules('duration','Duration','required');
			$this->form_validation->set_error_delimiters('<div class="error_class">','</div>');

			 if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'place'=>$this->input->post('place'),
				'duration'=>$this->input->post('duration')
			
				);
				$msg=$this->Admin_add->add_travel('tbl_travel',$array);
				if($msg==0){
					$data['success']='Travel Place  Added Successfully';
				} else {
					$data['error']='Travel Place Added Faild';
				}
			}

			$data['view']='admin/add_travel';
			$this->load->view('admin/index',$data);




	}
	public function edit_travel($id){

		

			$this->form_validation->set_rules('place','Place','required');
			$this->form_validation->set_rules('duration','Duration','required');
			$this->form_validation->set_error_delimiters('<div class="error_class">','</div>');

			 if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'place'=>$this->input->post('place'),
				'duration'=>$this->input->post('duration')
			
				);
				$msg=$this->Admin_edit->edit_travel1('tbl_travel','id',$array,$id);
				if($msg==0){
					$data['success']='Travel Place Editted Successfully';
				} else {
					$data['error']='Travel Place Editted Faild';
				}
			}


			$data['edit_show1']=$this->Admin_show->edit_show_t('tbl_travel','id',$id);
			$data['view']='admin/edit_travel';
			$this->load->view('admin/index',$data);





	}
	public function delete_tservice($id){

		//$data['edit_show1']=$this->Admin_show->edit_show_t('tbl_travel','id',$id);
			$msg=$this->Admin_delete->travel_delete('tbl_travel','id',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
		
	$data['travel_s']=$this->Admin_show->travel_show_model('tbl_travel');
		
			$data['view']='admin/travel_show';
			$this->load->view('admin/index',$data);


	}
	public function enquiry_show(){

		$data['enquiry_show']=$this->Admin_show->enquiry_show_model('enquiry');

		$data['view']='admin/enquiry_show';
		$this->load->view('admin/index',$data);
	}
	public function enquiry_tservice($id){

		$msg=$this->Admin_delete->en_delete('enquiry','id',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
		
	$data['enquiry_show']=$this->Admin_show->enquiry_show_model('enquiry');
		
			$data['view']='admin/enquiry_show';
			$this->load->view('admin/index',$data);


	}
	public function enquiry_status($id,$update){

		$msg=$this->Admin_status->enquirym_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/enquiry_show'));
		}


	}
	public function booking_show(){

		$data['booking_show']=$this->Admin_show->check_show('checkavail');
	



$data['view']='admin/booking_show';
$this->load->view('admin/index',$data);

	}
	public function add_booking(){

			$this->form_validation->set_rules('cutomer_name','Customer Name','required');
			$this->form_validation->set_rules('menu','Room Type','required');
				$this->form_validation->set_rules('cat','Room Number','required');
					$this->form_validation->set_rules('checkin','Check In','required');
					$this->form_validation->set_rules('checkout','Check Out','required');
					$this->form_validation->set_rules('adult','Adult','required');
					$this->form_validation->set_rules('kids','Kids','required');
				$this->form_validation->set_rules('cutomer_email','Customer Email','required');
					$this->form_validation->set_rules('cutomer_contact','Customer Contact','required');
					$this->form_validation->set_rules('info','Additional Info','required');
			$this->form_validation->set_error_delimiters('<div class="error_class">','</div>');

			 if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'u_name'=>$this->input->post('cutomer_name'),
				'r_id'=>$this->input->post('menu'),
				'room'=>$this->input->post('cat'),
				'checkind'=>$this->input->post('checkin'),
				'checkout'=>$this->input->post('checkout'),
				'adult'=>$this->input->post('adult'),
				'kids'=>$this->input->post('kids'),
				'u_email'=>$this->input->post('cutomer_email'),
					'u_mobile'=>$this->input->post('cutomer_contact'),
				'u_content'=>$this->input->post('info'),
				'date'=>date('d-m-Y')
			
				);
				$msg=$this->Admin_add->add_book('checkavail',$array);
				if($msg==0){
					$data['success']='Room Booked Successfully';
				} else {
					$data['error']='Room Boked Faild';
				}
			}


$data['view']='admin/add_booking';
$this->load->view('admin/index',$data);

	}
	public function ajaxdatashow(){
	    $result=$this->input->post('catname');
		$data['view']=$this->Admin_show->ajaxdata_showrooom('tbl_room_number','rn_room_id',$result);
		 echo "<select>";
		foreach($data['view'] as $values) {


			$item=$values->rn_number;

			 $array =  explode(',', $item); 
           foreach ($array as $v)  { 

        
           
echo "<option value=".$v.">$v</option>";


        } 

 echo "</select>";
			
		}
		
	}
	public function book_status($id,$update){

			$msg=$this->Admin_status->book_statusm($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/booking_show'));
		}


	}

	public function book_delete($id){

		$msg=$this->Admin_delete->book_delete('checkavail','id',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
		
$data['booking_show']=$this->Admin_show->check_show('checkavail');


$data['view']='admin/booking_show';
$this->load->view('admin/index',$data);

	}

	public function rasoi_item(){

		$data['item_show']=$this->Admin_show->rasoi_itemshow('tbl_rasoi');


		$data['view']='admin/rasoi_item';
$this->load->view('admin/index',$data);
	}
	public function add_rasoiitem(){

		$this->form_validation->set_rules('item_name','Item Name','required');
		$this->form_validation->set_rules('price','Price','required');
		$this->form_validation->set_rules('oprice','Offer Price','required');
		$this->form_validation->set_error_delimiters('<div class="error_class">','</div>');

			 if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'rasoi_item'=>$this->input->post('item_name'),
				'rasoi_price'=>$this->input->post('price'),
				'rasoi_oprice'=>$this->input->post('oprice')
				
				
			
				);
				$msg=$this->Admin_add->add_rasoi('tbl_rasoi',$array);
				if($msg==0){
					$data['success']='Rasoi Item Added Successfully';
				} else {
					$data['error']='Rasoi Item Added Faild';
				}
			}



		$data['view']='admin/add_rasoiitem';
$this->load->view('admin/index',$data);
	}


public function edit_rasoiitem($id){

	

		$this->form_validation->set_rules('item_name','Item Name','required');
		$this->form_validation->set_rules('price','Price','required');
		$this->form_validation->set_rules('oprice','Offer Price','required');
		$this->form_validation->set_error_delimiters('<div class="error_class">','</div>');

			 if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'rasoi_item'=>$this->input->post('item_name'),
				'rasoi_price'=>$this->input->post('price'),
				'rasoi_oprice'=>$this->input->post('oprice')
				);
				$msg=$this->Admin_edit->edit_rasoi('tbl_rasoi','rasoi_id',$array,$id);
				if($msg==0){
					$data['success']='Rasoi Item Editedd Successfully';
				} else {
					$data['error']='Rasoi Item Editedd Faild';
				}
			}

$data['edit_single_show']=$this->Admin_show->edit_singlei('tbl_rasoi','rasoi_id',$id);

		$data['view']='admin/edit_rasoiitem';
$this->load->view('admin/index',$data);
	}
	public function delete_item($id){

				$msg=$this->Admin_delete->item_delete('tbl_rasoi','rasoi_id',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
		
	$data['item_show']=$this->Admin_show->rasoi_itemshow('tbl_rasoi');
		
			$data['view']='admin/rasoi_item';
			$this->load->view('admin/index',$data);


	}

	public function cbook_rasoi($id){

		date_default_timezone_set("Asia/Kolkata");
        //$datentime = date('Y-m-d h:i:sa');

		$data['users']=$this->Admin_show->oget_roomid('checkavail','id',$id);
		$data['item_show']=$this->Admin_show->rasoi_itemshow('tbl_rasoi');


		

		$this->form_validation->set_rules('item','Item','required');
		$this->form_validation->set_rules('price','Price','required');
		$this->form_validation->set_rules('quantity','Price','required');
		$this->form_validation->set_error_delimiters('<div class="error_class">','</div>');

			 if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'customer_id'=>$this->input->post('customer_id'),
				'croom_number'=>$this->input->post('croom_number'),	
				'croom_id'=>$this->input->post('croom_id'),	
				'item'=>$this->input->post('item'),
				'citem_price'=>$this->input->post('price'),
				'quantity'=>$this->input->post('quantity'),
				'date'=>date('Y-m-d H:i:s')
				
				);
				$msg=$this->Admin_add->Add_customer_rasoi('tbl_cutomer_order',$array);
				if($msg==0){
					$data['success']='Item Added Successfully';
				} else {
					$data['error']='Item Added Faild';
				}
			}

	$data['users1']=$this->Admin_show->cutomer_item_model('tbl_cutomer_order','customer_id',$id);


		$data['view']='admin/cbook_rasoi';
			$this->load->view('admin/index',$data);

	}
	public function ajaxdataitem(){

		  $result=$this->input->post('catname');
		$data['view']=$this->Admin_show->ajaxdata_showitem('tbl_rasoi','rasoi_id',$result);
		 echo "<select>";
		foreach($data['view'] as $valuesi) {

           
echo "<option value=".$valuesi->rasoi_id.">$valuesi->rasoi_oprice</option>";


        } 



 echo "</select>";

	}
	public function rasoi_delete($customer_id,$rasoi_id){

		
		 $this->db->where('corder_id',$rasoi_id);
    $this->db->delete('tbl_cutomer_order');
    redirect(base_url() .'shop_admin/cbook_rasoi/'.$customer_id);

		


	}

	public function edit_corder($customer_id,$rasoi_id){

		$data['item_show']=$this->Admin_show->rasoi_itemshow('tbl_rasoi');
		//$data['userc']=$this->Admin_show->manage_staff_show('staff');

		$this->form_validation->set_rules('corder_id');
		$this->form_validation->set_rules('item2','Item','required');
		$this->form_validation->set_rules('price2','Price','required');
			$this->form_validation->set_rules('quantity','Price','required');
		 $this->form_validation->set_error_delimiters('<div class="error_class">', '</div>');
         if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {

				//$title=$this->input->post('staff_name');
		   // $title=$this->input->post('menu');
			$array = array('corder_id'=>$this->input->post('corder_id'),
				'item'=>$this->input->post('item2'),
				'citem_price'=>$this->input->post('price2'),
				'quantity'=>$this->input->post('quantity'),
				'date'=>date('Y-m-d H:i:s')
				//'url'=>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-' ,$title)))
		);


				
				
				//print_r($array);die;
				$msg=$this->Admin_edit->edit_corder('tbl_cutomer_order','corder_id',$array,$rasoi_id);
				if($msg==0) {
					$data['success']=' Updated Successfully';
				} else {
					$data['error']=' Updated Faild';
				}
			}


$data['custorder']=$this->Admin_show->edit_custrsoi_show('tbl_cutomer_order','corder_id',$rasoi_id);
$data['item_show2']=$this->Admin_show->rasoi_edititemshow('tbl_rasoi');

		$data['view']='admin/edit_corder';
		$this->load->view('admin/index',$data);


	}
	public function ajaxdataitem2(){

		  $result=$this->input->post('catname');
		$data['view']=$this->Admin_show->ajaxdata_showitem2('tbl_rasoi','rasoi_id',$result);
		 echo "<select>";
		foreach($data['view'] as $valuesi) {

           
echo "<option value=".$valuesi->rasoi_id.">$valuesi->rasoi_oprice</option>";


        } 

}
public function show_blank_room(){


	$data['customerroom']=$this->Admin_show->show_booked_number('checkavail');

	$data['view']='admin/show_blank_room';
		$this->load->view('admin/index',$data);

}
public function booking($id){

		$data['users']=$this->Admin_show->get_roomid('tbl_hotelroom','room_id',$id);
		//$data['users2']=$this->Admin_show->get_roomid2('tbl_room_number','rn_room_id',$room_number);

		$this->form_validation->set_rules('cutomer_name','Customer Name','required');
			$this->form_validation->set_rules('menu1','Room Type','required');
				$this->form_validation->set_rules('cat1','Room Number','required');
					$this->form_validation->set_rules('checkin','Check In','required');
					$this->form_validation->set_rules('checkout','Check Out','required');
					$this->form_validation->set_rules('adult','Adult','required');
					$this->form_validation->set_rules('kids','Kids','required');
				$this->form_validation->set_rules('cutomer_email','Customer Email','required');
					$this->form_validation->set_rules('cutomer_contact','Customer Contact','required');
					$this->form_validation->set_rules('info','Additional Info','required');
			$this->form_validation->set_error_delimiters('<div class="error_class">','</div>');

			 if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'u_name'=>$this->input->post('cutomer_name'),
				'r_id'=>$this->input->post('menu1'),
				'room'=>$this->input->post('cat1'),
				'checkind'=>$this->input->post('checkin'),
				'checkout'=>$this->input->post('checkout'),
				'adult'=>$this->input->post('adult'),
				'kids'=>$this->input->post('kids'),
				'u_email'=>$this->input->post('cutomer_email'),
					'u_mobile'=>$this->input->post('cutomer_contact'),
				'u_content'=>$this->input->post('info'),
				'date'=>date('d-m-Y')
			
				);
				$msg=$this->Admin_add->add_book('checkavail',$array);
				if($msg==0){
					$data['success']='Room Booked Successfully';
				} else {
					$data['error']='Room Boked Faild';
				}
			}



	//$data['show_booking_form']=$this->Admin_show->room_form_show('tbl_room_number','rn_room_id',$id);

	$data['view']='admin/booking';
	$this->load->view('admin/index',$data);
}

public function ajaxdatashow22(){
	    $result=$this->input->post('catname');
		$data['view']=$this->Admin_show->ajaxdata_showrooom('tbl_room_number','rn_room_id',$result);
		 echo "<select>";
		foreach($data['view'] as $values) {


			$item=$values->rn_number;

			 $array =  explode(',', $item); 
           foreach ($array as $v)  { 



        
           
echo "<option value=".$v.">$v</option>";


        } 

 echo "</select>";
			
		}
		
	}
	public function invoice($room_id,$id){


			$data['foodss']=$this->Admin_show->in_showf('tbl_cutomer_order','customer_id',$id);

			$data['inroom']=$this->Admin_show->in_room('tbl_hotelroom','id',$id);


		$data['invoice']=$this->Admin_show->invoice_show('checkavail','id',$id);




$data['view']='admin/invoice';
		$this->load->view('admin/index',$data);


	}
	public function gallery_show(){

		$data['userg']=$this->Admin_show->gallery_show('gallery');

		$data['view']='admin/gallery_show';
		$this->load->view('admin/index',$data);

	}
	
	public function gallery_delete($id){
		$msg=$this->Admin_delete->banner_delete('gallery','gid',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
		$data['userg']=$this->Admin_show->gallery_show('gallery');
		$data['view']='admin/gallery_show';
		$this->load->view('admin/index',$data);
	}
	public function gallery_status_status($id,$update){
	    
		$msg=$this->Admin_status->gallery_statusb_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/gallery_show'));
		}
	}
	public function faq_show(){

		$data['users1']=$this->Admin_show->faqshow('tbl_faq');

		$data['view']='admin/faq_show';
		$this->load->view('admin/index',$data);
	}

	public function faq(){

		$this->form_validation->set_rules('faq_title','FAQ title','required');
			$this->form_validation->set_rules('faq_detail','Detail','required');
			
			$this->form_validation->set_error_delimiters('<div class="error_class">','</div>');

			 if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'faq_title'=>$this->input->post('faq_title'),
				'faq_content'=>$this->input->post('faq_detail'),
				
			
				);
				$msg=$this->Admin_add->add_faq('tbl_faq',$array);
				if($msg==0){
					$data['success']='FAQ Inserted Successfully';
				} else {
					$data['error']='FAQ Inserted Faild';
				}
			}



		$data['view']='admin/faq';
		$this->load->view('admin/index',$data);
	}
	public function faq_delete($id){
		$msg=$this->Admin_delete->faq_delete('tbl_faq','faq_id',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
		$data['users1']=$this->Admin_show->faqshow('tbl_faq');
		$data['view']='admin/faq_show';
		$this->load->view('admin/index',$data);


	}
	public function edit_faq($id){

		$data['faq_eshow']=$this->Admin_show->faqe_show('tbl_faq','faq_id',$id);


		$this->form_validation->set_rules('faq_title','FAQ title','required');
			$this->form_validation->set_rules('faq_detail','Detail','required');
			
			$this->form_validation->set_error_delimiters('<div class="error_class">','</div>');

			 if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'faq_title'=>$this->input->post('faq_title'),
				'faq_content'=>$this->input->post('faq_detail')
				
			
				);
				$msg=$this->Admin_edit->edit_faq('tbl_faq','faq_id',$array,$id);
				if($msg==0){
					$data['success']='FAQ Updated Successfully';
				} else {
					$data['error']='FAQ Updated Faild';
				}
			}



		$data['view']='admin/edit_faq';
		$this->load->view('admin/index',$data);
	}

	

























	/*---------------------------------------------------------------------*/
	public function category_show(){
		$data['user']=$this->Admin_show->category_show('category');
		
		
		$data['menu_id']=$this->Admin_show->menu_show();
		
		$data['view']='admin/category_show';
		$this->load->view('admin/index',$data);
	}
	public function add_category(){
	$this->form_validation->set_rules('menu', 'Menu', 'required');
	  $this->form_validation->set_rules('category', 'Category', 'required');
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('category');
				$array=array(
				'menu_id'=>$this->input->post('menu'),
				'cat_name'=>$this->input->post('category'),
				'cat_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				);
				//print_r($array);die;
				
				$msg=$this->Admin_add->add_category('business_category',$array);
				if($msg==0) {
					$data['success']='Category Inserted Successfully';
				} else {
					$data['error']='Category Inserted Faild';
				}
					
				
				
			}
		$data['user']=$this->Admin_show->category_show_menu('cat');	
		$data['view']='admin/add_category';
		$this->load->view('admin/index',$data);
	}
	public function category_delete($id){
		$msg=$this->Admin_delete->category_delete('category','cid',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
		
		$data['user']=$this->Admin_show->category_show('category');
		
		$data['menu_id']=$this->Admin_show->menu_show();
		
		$data['view']='admin/category_show';
		$this->load->view('admin/index',$data);
	}
	public function category_edit($id){
	 $this->form_validation->set_rules('menu', 'Menu', 'required');
	  $this->form_validation->set_rules('category', 'Category', 'required');
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('category');
				$array=array(
				'menu_id'=>$this->input->post('menu'),
				'cat_name'=>$this->input->post('category'),
				'cat_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title)))
				);
				//print_r($array);die;
				
				$msg=$this->Admin_edit->edit_category('category','cid',$array,$id);
				if($msg==0) {
					$data['success']='Category Updated Successfully';
				} else {
					$data['error']='Category Updated Faild';
				} 
			}
		$data['user1']=$this->Admin_show->category_show_menu('cat');	
		$data['user']=$this->Admin_edit->category_edit_show('category','cid',$id);	
		$data['view']='admin/category_edit';
		$this->load->view('admin/index',$data);
	}
	public function category_status($id,$update){
	    
		$msg=$this->Admin_status->category_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/category_show'));
		}
	}
	public function category_view($id){
		$data['user']=$this->Admin_show->category_view('category','cid',$id);
		$data['view']='admin/category_view';
		$this->load->view('admin/index',$data);
	}
	public function subcategory_show(){
		$data['subcategory']=$this->Admin_show->subcategory_show('subcategory');
		
		$data['view']='admin/subcategory_show';
		$this->load->view('admin/index',$data);
	}
	public function add_subcategory(){
	$this->form_validation->set_rules('menu', 'Menu', 'required');
	  $this->form_validation->set_rules('category', 'Category', 'required');
	  $this->form_validation->set_rules('sub', 'Sub Category', 'required');
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('sub');
				$array=array(
				'menu_id'=>$this->input->post('menu'),
				'cat_id'=>$this->input->post('category'),
				'sub_name'=>$this->input->post('sub'),
				'sub_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title))),
				'sub_cdate'=>date('d-m-Y')
				);
				//print_r($array);die;
				
				$msg=$this->Admin_add->add_subcategory('subcategory',$array);
				if($msg==0) {
					$data['success']='Sub Category Inserted Successfully';
				} else {
					$data['error']='Sub Category Inserted Faild';
				}
					
				
				
			}
		$data['user']=$this->Admin_show->category_show_menu('cat');	
		$data['view']='admin/add_subcategory';
		$this->load->view('admin/index',$data);
	}
	public function edit_subcategory($id){
	$this->form_validation->set_rules('menu', 'Menu', 'required');
	  $this->form_validation->set_rules('category', 'Category', 'required');
	  $this->form_validation->set_rules('sub', 'Sub Category', 'required');
      
	  
	  $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} else {
				$title=$this->input->post('sub');
				$array=array(
				'menu_id'=>$this->input->post('menu'),
				'cat_id'=>$this->input->post('category'),
				'sub_name'=>$this->input->post('sub'),
				'sub_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title))),
				'sub_cdate'=>date('d-m-Y')
				);
				//print_r($array);die;
				
				$msg=$this->Admin_edit->edit_subcategory('subcategory','sub_id',$array,$id);
				if($msg==0) {
					$data['success']='Sub Category Update Successfully';
				} else {
					$data['error']='Sub Category Update Faild';
				}
					
				
				
			}
		$data['user1']=$this->Admin_edit->subcategory_update_show('subcategory','sub_id',$id);
         $cat_id=$data['user1']->cat_id;
		      // print_r($cat_id);die;
		$data['category_show']=$this->Admin_edit->category_updateshow('category','cid',$cat_id);	
		$data['user']=$this->Admin_show->category_show_menu('cat');	
		$data['view']='admin/edit_subcategory';
		$this->load->view('admin/index',$data);
	}
	public function subcategory_status($id,$update){
	    
		$msg=$this->Admin_status->subcategory_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/subcategory_show'));
		}
	}
	public function subcategory_delete($id){
		$msg=$this->Admin_delete->subcategory_delete(' subcategory','sub_id',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
		
		$data['subcategory']=$this->Admin_show->subcategory_show('subcategory');
		
		$data['view']='admin/subcategory_show';
		$this->load->view('admin/index',$data);
	}
	
	public function pincode(){
		$data['user']=$this->Admin_show->pincode_show('pincode');
		$data['view']='admin/pincode_show';
		$this->load->view('admin/index',$data);
	}
	public function pincode_add(){
		$data['view']='admin/pincode_add';
		$this->load->view('admin/index',$data);
	}
	public function csv_add(){
		
		$msg=$this->Admin_add->csv_pincode_add();
		if($msg==0) {
			$data['success']='Pincode Inserted Successfully';
		} else {
			$data['error']='Pincode Inserted Faild';
		}
		$data['view']='admin/pincode_add';
		$this->load->view('admin/index',$data);
	}
	public function pincode_delete($id){
		$msg=$this->Admin_delete->pincode_delete('pincode','pin_id',$id);
		if($msg==0){
			$data['success']='Pincode Delete Successfully';
		} else {
			$data['error']='Pincode Delete Faild';
		}
		$data['user']=$this->Admin_show->pincode_show('pincode');
		$data['view']='admin/pincode_show';
		$this->load->view('admin/index',$data);
	}
	public function delete_check(){
		$id=$this->input->post('checkbox');
		$msg=$this->Admin_delete->pincode_delete_check('pincode','pin_id',
		$id);
		if($msg==0){
			$data['success']='Pincode Delete Successfully';
		} else {
			$data['error']='Pincode Delete Faild';
		}
		$data['user']=$this->Admin_show->pincode_show('pincode');
		$data['view']='admin/pincode_show';
		$this->load->view('admin/index',$data);
	}
	public function product_status($id,$update){
	    
		$msg=$this->Admin_status->product_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/product_show'));
		}
	}
	public function offer_status($id,$update){
	    
		$msg=$this->Admin_status->offer_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/product_show'));
		}
	}
	public function featured_status($id,$update){
	    
		$msg=$this->Admin_status->featured_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/product_show'));
		}
	}
	public function product_show(){
		$data['view']='admin/product_show';
		$this->load->view('admin/index',$data);
	}
	public function other_image($id){
		$data['value']=$this->Admin_show->other_image_show('product_image','prod_id',$id);
		$data['view']='admin/other_image';
		$this->load->view('admin/index',$data);
	}
	public function other_image_status($id,$update,$b){
	    //$a=$this->uri->segment(3);
		$msg=$this->Admin_status->other_image_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/other_image/'.$b));
		}
	}
	public function other_image_delete($id,$url){
		$msg=$this->Admin_delete->other_image_delete('product_image','id',$url);
		if($msg==0){
			$data['success']='Delete Successfully';
		} else {
			$data['error']='Delete Faild';
		}
		$data['value']=$this->Admin_show->other_image_show('product_image','prod_id',$id);
		$data['view']='admin/other_image';
		$this->load->view('admin/index',$data);
	}
	public function add_other_image($id){
        $this->form_validation->set_rules('title', 'Title', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
		if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
	    else
			{
				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					('other_title'=>$this->input->post('title'),
						'all_image'=>$gallery['file_name'],
						'prod_id'=>$id,
						'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
						$msg=$this->Admin_add->other_image_insert('product_image',$detail);
					if($msg==0)
					{
						$data['success'] = 'Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Inserted Faild !';
					}
					
				} 	
			}
		$data['view']='admin/add_other_image';
		$this->load->view('admin/index',$data);
	}
	public function other_image_edit($pro_id,$prod_id){
		//echo $pro_id;
		//echo "<br>";
		//echo $prod_id;die;
		$this->form_validation->set_rules('title', 'Title', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$service_detail = array('other_title'=>$this->input->post('title'),
				'prod_id'=>$id,
				'u_date'=>date('d-m-Y'));	
				}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array('other_title'=>$this->input->post('title'),
					
					'all_image'=>$gallery['file_name'],
					'prod_id'=>$id,
					'u_date'=>date('d-m-Y'));
						//echo '<pre>';
			        }
				  if($this->Admin_edit->other_image_edit('product_image','id',$service_detail,$prod_id)==false)
					{
						$data['success'] = 'Updated successfully !';
					}
					else
					{
						$data['error']   = 'Updated Faild !';
					}
				 	
			}
		$data['user']=$this->Admin_edit->other_image_edit_show('product_image','id',$prod_id);
		$data['view']='admin/other_image_edit';
		$this->load->view('admin/index',$data);
	}
	public function product_view($id){
		$data['user']=$this->Admin_show->product_view('product','pro_id',$id);
		$data['view']='admin/product_view';
		$this->load->view('admin/index',$data);
	}
	
	public function product_add(){
		$this->form_validation->set_rules('menu', 'Menu', 'required');
		$this->form_validation->set_rules('cat1', 'Category', 'required');
		$this->form_validation->set_rules('sub', 'Sub Category', 'required');
		$this->form_validation->set_rules('city', 'City', 'required');
		$this->form_validation->set_rules('pin', 'Pincode', '');
		$this->form_validation->set_rules('title', 'Title', 'required');
		$this->form_validation->set_rules('rate', 'Rate', 'required|integer');
		$this->form_validation->set_rules('new_rate', 'New Rate', 'required|integer');
		$this->form_validation->set_rules('gst', 'Gst', 'required|integer');
		$this->form_validation->set_rules('content', 'Discription', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
		if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
	    else
			{
				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
				    $title=$this->input->post('title');
				    $pinc=$this->input->post('pin');
					//print_r($pinc);
					$t = implode("," ,$pinc); 
					$gallery = $this->upload->data(); 
					$detail = array(
					    'pro_title'=>$this->input->post('title'),
					    'pro_rate'=>$this->input->post('rate'),
					    'pro_newrate'=>$this->input->post('new_rate'),
					    'pro_content'=>$this->input->post('content'),
					    'pro_content'=>$this->input->post('content'),
					    'pro_image'=>$gallery['file_name'],
						'pro_gst'=>$this->input->post('gst'),
						'del_city'=>$this->input->post('city'),
						
						'pro_deli_pin'=>$t,
						'menu_id'=>$this->input->post('menu'),
						'cat_id'=>$this->input->post('cat1'),
						'subcat_id'=>$this->input->post('sub'),
						'pro_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title))),
						'pc_date'=>date('d-m-Y')
						);
						//echo "<pre>";
						//print_r($detail); die;
						//echo "</pre>";
						$msg=$this->Admin_add->product_insert('product',$detail);
					if($msg==0)
					{
						$data['success'] = 'Product Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Product Faild !';
					}
					
				} 	
			}
		$data['view']='admin/product_add';
		$this->load->view('admin/index',$data);
	}
	public function product_delete($id){
		$msg=$this->Admin_delete->product_delete('product','pro_id',$id);
		if($msg){
			$data['error']='Delete Faild';
		} else {
			$data['success']='Delete Successfully';
		}
		$data['view']='admin/product_show';
		$this->load->view('admin/index',$data);
	}
	public function product_edit($id){
		$this->form_validation->set_rules('menu', 'Menu', 'required');
		$this->form_validation->set_rules('cat1', 'Category', 'required');
		$this->form_validation->set_rules('sub', 'Sub Category', 'required');
		$this->form_validation->set_rules('city', 'City', 'required');
		$this->form_validation->set_rules('pin', 'Pincode', '');
		$this->form_validation->set_rules('title', 'Title', 'required');
		$this->form_validation->set_rules('rate', 'Rate', 'required|integer');
		$this->form_validation->set_rules('new_rate', 'New Rate', 'required|integer');
		$this->form_validation->set_rules('gst', 'Gst', 'required|integer');
		$this->form_validation->set_rules('content', 'Discription', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				$this->upload->do_upload('file');
				    $title=$this->input->post('title');
				     $pinc=$this->input->post('pin');
					//$t=explode(" ",$pinc);
					$t = implode(",",$pinc);
					//echo  $t;die;
				    $gallery = $this->upload->data();
					$detail = array(
					    'pro_title'=>$this->input->post('title'),
					    'pro_rate'=>$this->input->post('rate'),
					    'pro_newrate'=>$this->input->post('new_rate'),
					    'pro_content'=>$this->input->post('content'),
					    'pro_content'=>$this->input->post('content'),
					    //'pro_image'=>$gallery['file_name'],
						'pro_gst'=>$this->input->post('gst'),
						'del_city'=>$this->input->post('city'),
						
						'pro_deli_pin'=>$t,
						'menu_id'=>$this->input->post('menu'),
						'cat_id'=>$this->input->post('cat1'),
						'subcat_id'=>$this->input->post('sub'),
						'pro_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title))),
						'pu_date'=>date('d-m-Y')
						);	
				}
				else {
				    $this->upload->do_upload('file');
				    $title=$this->input->post('title');
				    $pinc=$this->input->post('pin');
					$t = implode("," ,$pinc);
				    $gallery = $this->upload->data();
					$detail = array(
					    'pro_title'=>$this->input->post('title'),
					    'pro_rate'=>$this->input->post('rate'),
					    'pro_newrate'=>$this->input->post('new_rate'),
					    'pro_content'=>$this->input->post('content'),
					    'pro_content'=>$this->input->post('content'),
					    'pro_image'=>$gallery['file_name'],
						'pro_gst'=>$this->input->post('gst'),
						'del_city'=>$this->input->post('city'),
						
						'pro_deli_pin'=>$t,
						'menu_id'=>$this->input->post('menu'),
						'cat_id'=>$this->input->post('cat1'),
						'subcat_id'=>$this->input->post('sub'),
						'pro_url' =>strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-',$title))),
						'pu_date'=>date('d-m-Y')
						);
						//echo '<pre>';
			        }
				  if($this->Admin_edit->product_edit('product','pro_id',$detail,$id)==false)
					{
						$data['success'] = 'Product Updated successfully !';
					}
					else
					{
						$data['error']   = 'Product Updated Faild !';
					}
				 	
			}
		
		//$data['user']=$this->Admin_show->all_category_show('category');
		$data['user2']=$this->Admin_edit->product_edit_show('product','pro_id',$id);
		$id1=$data['user2']->cat_id;
		$id11=$data['user2']->subcat_id;
		$city=$data['user2']->del_city;
		$data['user211']=$this->Admin_edit->product_edit_catshow('category','cid',$id1);
		$data['user22']=$this->Admin_edit->product_edit_subshow('subcategory','sub_id',$id11);
		
		$data['view']='admin/product_edit';
		$this->load->view('admin/index',$data);
	}
	public function events_view($id){
		$data['user']=$this->Admin_show->product_view('product','id',$id);
		$data['view']='admin/events_view';
		$this->load->view('admin/index',$data);
	}
	public function logo_show(){
		$data['user']=$this->Admin_show->logo_show('logo');
		$data['view']='admin/logo_show';
		$this->load->view('admin/index',$data);
	}
	public function logo_status($id,$update){
	    
		$msg=$this->Admin_status->logo_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/logo_show'));
		}
	}
	public function logo_view($id){
		$data['user']=$this->Admin_show->logo_view('logo','id',$id);
		$data['view']='admin/logo_view';
		$this->load->view('admin/index',$data);
	}
	public function logo_edit($id){
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('mobile', 'Mobile', 'required|integer|max_length[10]');
		$this->form_validation->set_rules('address', 'Address', 'required');
		$this->form_validation->set_rules('content', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$service_detail = array(
				'email'=>$this->input->post('email'),
				'phone'=>$this->input->post('mobile'),
				'address'=>$this->input->post('address'),
				'content'=>$this->input->post('content'),
				'date'=>date('d-m-Y'));	
				}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array(
					'email'=>$this->input->post('email'),
					'phone'=>$this->input->post('mobile'),
					'address'=>$this->input->post('address'),
					'content'=>$this->input->post('content'),
					
					'logo'=>$gallery['file_name'],
					'date'=>date('d-m-Y'));	
						//echo '<pre>';
			        }
				  if($this->Admin_edit->logo_update('logo','id',$service_detail,$id)==false)
					{
						$data['success'] = 'Logo Updated successfully !';
					}
					else
					{
						$data['error']   = 'Logo Updated Faild !';
					}
				 	
			}
		$data['user']=$this->Admin_edit->logo_edit_show('logo','id',$id);
		$data['view']='admin/logo_edit';
		$this->load->view('admin/index',$data);
	}
	public function profile(){    
		$this->form_validation->set_rules('name', 'Name', 'required');
	//	$this->form_validation->set_rules('userName', 'User Name', 'required');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
	//	$this->form_validation->set_rules('mobile', 'Mobile', 'required|min_length[10]|integer');
		$this->form_validation->set_rules('password', 'Password', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
/*				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();*/
				$service_detail = array(
				'name'=>$this->input->post('name'),
			//	'username'=>$this->input->post('userName'),
				'email'=>$this->input->post('email'),
				'mobile'=>$this->input->post('phone'),
				'password'=>$this->input->post('password'),
				'u_date'=>date('d-m-Y'));	
/*				}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array(
					'name'=>$this->input->post('name'),
					'username'=>$this->input->post('userName'),
					'email'=>$this->input->post('email'),
					'mobile'=>$this->input->post('mobile'),
				 'password'=>$this->input->post('password'),
					'image'=>$gallery['file_name'],
					'u_date'=>date('d-m-Y'));
						//echo '<pre>';
			        }
*/				  if($this->Admin_edit->admin_profile_edit('admin',$service_detail)==false)
					{
						$data['success'] = 'Profile Updated successfully !';
					}
					else
					{
						$data['error']   = 'Profile Updated Faild !';
					}
				 	
			}
		$data['user']=$this->Admin_edit->admin_profile_show('admin');
		$data['view']='admin/profile';
		$this->load->view('admin/index',$data);
	}
	public function about(){
		
		$data['user']=$this->Admin_show->pemplate_show('pemp');
		$data['view']='admin/about';
		
		$this->load->view('admin/index',$data);
		
	}
	
	public function add_pemp(){
		
		 $this->form_validation->set_rules('title', 'Title', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
		if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
	    else
			{
				$config['upload_path']   = './upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);

				if ( ! $this->upload->do_upload('file')) {
					$error = array('error' => $this->upload->display_errors());
				}
				else { 
					$gallery = $this->upload->data(); 
					$detail = array
					('title'=>$this->input->post('title'),
						'image'=>$gallery['file_name'],
						'c_date'=>date('d-m-Y'));
						//print_r($detail); die;
						$msg=$this->Admin_add->pempl_insert('pemp',$detail);
					if($msg==0)
					{
						$data['success'] = 'Pemplate & About Inserted Successfully !';
					}
					else
					{
						$data['error']   = 'Pemplate & About Faild !';
					}
					
				} 	
			}
		$data['view']='admin/add_pemp';
		
		$this->load->view('admin/index',$data);
		
	}
	public function pemp_status($id,$update){
	    
		$msg=$this->Admin_status->pemp_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/about'));
		}
	}
	public function about_view($id){
		$data['user']=$this->Admin_show->pemplate_view('pemp','id',$id);
		$data['view']='admin/about_view';
		$this->load->view('admin/index',$data);
	}

	public function video_edit($id){
		
		$this->form_validation->set_rules('title', 'Title', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {   
				
			
				//echo $_FILES['file']['name'];die;
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
                if($config['file_name']==""){
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$service_detail = array('title'=>$this->input->post('title'),
				'u_date'=>date('d-m-Y'));	
				}
				else {
				$this->upload->do_upload('file');
				   $gallery = $this->upload->data();
					$service_detail = array('title'=>$this->input->post('title'),
					
					'video'=>$gallery['file_name'],
					'u_date'=>date('d-m-Y'));
						//echo '<pre>';
			        }
				  if($this->Admin_edit->video_edit('video','id',$service_detail,$id)==false)
					{
						$data['success'] = 'Video Updated successfully !';
					}
					else
					{
						$data['error']   = 'Video Updated Faild !';
					}
				 	
			}
		$data['user']=$this->Admin_edit->video_edit_show('video','id',$id);
		$data['view']='admin/video_edit';
		
		$this->load->view('admin/index',$data);
		
	}
	public function video_show(){
		$data['user']=$this->Admin_show->video_show('video');
		$data['view']='admin/video_show';
		
		$this->load->view('admin/index',$data);
	}
	public function video_status($id,$update){
	    
		$msg=$this->Admin_status->video_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/video_show'));
		}
	}
	public function user_enquiry(){
		$data['user']=$this->Admin_show->user_enquiry_show('enquiry');
		$data['view']='admin/user_enquiry';
		
		$this->load->view('admin/index',$data);
	}
	public function enquiry_delete($id){
		$msg=$this->Admin_delete->enquiry_delete('enquiry','id',$id);
		if($msg==0) {
			$data['success']='Enquiry Delete Successfully';
		} else {
			$data['error']='Enquiry Delete Faild';
		}
		$data['user']=$this->Admin_show->user_enquiry_show('enquiry');
		$data['view']='admin/user_enquiry';
		
		$this->load->view('admin/index',$data);
	}
	public function email_subscribe(){
		$data['user']=$this->Admin_show->email_subscribe_show('email_suscribe');
		$data['view']='admin/email_subscribe';
		
		$this->load->view('admin/index',$data);
	}
	public function email_subscribe_delete($id){
		$msg=$this->Admin_delete->email_subscribe_delete('email_suscribe','id',$id);
		if($msg==0) {
			$data['success']='Email Subscribe Delete Successfully';
		} else {
			$data['error']='Email Subscribe Delete Faild';
		}
		$data['user']=$this->Admin_show->email_subscribe_show('email_suscribe');
		$data['view']='admin/email_subscribe';
		
		$this->load->view('admin/index',$data);
	}
	public function contact_enquiry(){
		$data['user']=$this->Admin_show->contact_enquiry('contact_enquiry');
		$data['view']='admin/contact_enquiry';
		
		$this->load->view('admin/index',$data);
	}
	public function contact_enquiry_delete($id){
		$msg=$this->Admin_delete->contact_delete('contact_enquiry','id',$id);
		if($msg==0) {
			$data['success']='Enquiry Delete Successfully';
		} else {
			$data['error']='Enquiry Delete Faild';
		}
		$data['user']=$this->Admin_show->contact_enquiry('contact_enquiry');
		$data['view']='admin/contact_enquiry';
		
		$this->load->view('admin/index',$data);
	}
	public function menu_status($id,$update){
	    
		$msg=$this->Admin_status->menu_category_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/menu_category'));
		}
	}
	public function registration(){
		$data['user']=$this->Admin_show->registration_show('registration');
		$data['view']='admin/registration';
		$this->load->view('admin/index',$data);
	}
	public function registration_delete($id) {
		
		$msg=$this->Admin_delete->registration_delete('registration','id',$id);
		if($msg==0){
			$data['success']='User Registration Delete Successfully';
		}   else {
			$data['success']='User Registration Delete Faild';
		}
		$data['user']=$this->Admin_show->registration_show('registration');
		$data['view']='admin/registration';
		$this->load->view('admin/index',$data);
	}
	public function registration_view($id){
		$data['user']=$this->Admin_show->registration_view('registration','id',$id);
		$data['view']='admin/registration_view';
		$this->load->view('admin/index',$data);
	}
	public function testimonial(){
		$data['user']=$this->Admin_show->testimonial_show('testimonial');
		$data['view']='admin/testimonial';
		$this->load->view('admin/index',$data);
	}
	public function add_testimonial1(){
		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('desi', 'Designation', 'required');
		$this->form_validation->set_rules('content', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$array = array(
				'name'=>$this->input->post('name'),
				'desi'=>$this->input->post('desi'),
				'content'=>$this->input->post('content'),
				
				'image'=>$gallery['file_name'],
				'c_date'=>date('d-m-Y')
				);	
				$msg=$this->Admin_add->testimonial_add('testimonial',$array);
				if($msg==0){
					$data['success']='Testimonial Inserted Successfully';
				} else {
					$data['error']='Testimonial Inserted Faild';
				}
			}
			$data['view']='admin/add_testimonial';
		$this->load->view('admin/index',$data);
	}

	
	public function testimonial_view($id){
		$data['user']=$this->Admin_show->testimonial_view('testimonial','tid',$id);
		$data['view']='admin/testimonial_view';
		$this->load->view('admin/index',$data);
	}
	public function testimonial_edit1($id){
		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('desi', 'Designation', 'required');
		$this->form_validation->set_rules('content', 'Content', 'required');
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {
				$config['upload_path']   = 'upload/img/'; 
				$config['allowed_types'] = 'jpg|png|jpeg';
				$config['max_size']      = 10240; 
				$config['file_name']	= $_FILES['file']['name'];
				$this->load->library('upload', $config);
               
				if($config['file_name']=="") {
				$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$array = array(
				'name'=>$this->input->post('name'),
				'desi'=>$this->input->post('desi'),
				'content'=>$this->input->post('content'),
				
				
				'c_date'=>date('d-m-Y')
				);	
				$msg=$this->Admin_edit->testimonial_edit('testimonial','tid',$array,$id);
				} else {
					$this->upload->do_upload('file');
						
				$gallery = $this->upload->data();
				$array = array(
				'name'=>$this->input->post('name'),
				'desi'=>$this->input->post('desi'),
				'content'=>$this->input->post('content'),
				
				'image'=>$gallery['file_name'],
				'c_date'=>date('d-m-Y')
				);	
				$msg=$this->Admin_edit->testimonial_edit('testimonial','tid',$array,$id);
				}
				if($msg==0){
					$data['success']='Testimonial Updated Successfully';
				} else {
					$data['error']='Testimonial Updated Faild';
				}
			}
		$data['testi']=$this->Admin_edit->testimonial_edit_show('testimonial','tid',$id);
		$data['view']='admin/testimonial_edit';
		$this->load->view('admin/index',$data);
	}
	public function testimonial_delete($id){
		$msg=$this->Admin_delete->testimonial_delete('testimonial','tid',$id);
		if($msg==0){
			$data['success']='Testimonial Delete Successfully';
			
		} else {
			$data['error']='Testimonial Delete Faild';
		}
		$data['user']=$this->Admin_show->testimonial_show('testimonial');
		$data['view']='admin/testimonial';
		$this->load->view('admin/index',$data);
	}
	
	public function donation_rate(){
		$data['user']=$this->Admin_show->donation_rate_show('donation_rate');
		$data['view']='admin/donation_rate';
		$this->load->view('admin/index',$data);
	}
	public function donation_status($id,$update){
		$msg=$this->Admin_status->donation_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/donation_rate'));
		}
	}
	public function donation_add(){
	$this->form_validation->set_rules('rate', 'Donation Rate', 'required|integer');
		
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'rate'=>$this->input->post('rate'),
				'c_date'=>date('d-m-Y')
				);
				$msg=$this->Admin_add->donation_add('donation_rate',$array);
				if($msg==0){
					$data['success']='Donation Rate Inserted Successfully';
				} else {
					$data['error']='Donation Rate Inserted Faild';
				}
			}
		$data['view']='admin/donation_add';
		$this->load->view('admin/index',$data);
	}
	public function donation_edit($id){
		$this->form_validation->set_rules('rate', 'Donation Rate', 'required|integer');
		
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'rate'=>$this->input->post('rate'),
				'c_date'=>date('d-m-Y')
				);
				$msg=$this->Admin_edit->donation_edit('donation_rate','rid',$array,$id);
				if($msg==0){
					$data['success']='Donation Rate Update Successfully';
				} else {
					$data['error']='Donation Rate Update Faild';
				}
			}
		$data['user']=$this->Admin_edit->donation_edit_show('donation_rate','rid',$id);
		$data['view']='admin/donation_edit';
		$this->load->view('admin/index',$data);
	}
	public function donation_delete($id){
		$msg=$this->Admin_delete->donation_delete('donation_rate','rid',$id);
		if($msg==0) {
			$data['success']='Donation Rate Delete Successfully';
		}    else {
			$data['success']='Donation Rate Delete Faild';
		}
		$data['user']=$this->Admin_show->donation_rate_show('donation_rate');
		$data['view']='admin/donation_rate';
		$this->load->view('admin/index',$data);
	}
	public function pages(){
		$data['user']=$this->Admin_show->pages_show('page_title');
		$data['view']='admin/pages';
		$this->load->view('admin/index',$data);
	}
	public function pages_add(){
		$this->form_validation->set_rules('title', 'Title', 'required');
		$this->form_validation->set_rules('content', 'Discription', 'required');
		
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'ptitle'=>$this->input->post('title'),
				'pcontent'=>$this->input->post('content'),
				'c_date'=>date('d-m-Y')
				);
				$msg=$this->Admin_add->pages_add('page_title',$array);
				if($msg==0){
					$data['success']='Pages Inserted Successfully';
				} else {
					$data['error']='Pages Inserted Faild';
				}
				
				
			}
		$data['view']='admin/pages_add';
		$this->load->view('admin/index',$data);
	}
	public function page_edit($id){
		$this->form_validation->set_rules('title', 'Title', 'required');
		$this->form_validation->set_rules('content', 'Discription', 'required');
		
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	  
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			} 
			else {
				$array=array(
				'ptitle'=>$this->input->post('title'),
				'pcontent'=>$this->input->post('content'),
				'c_date'=>date('d-m-Y')
				);
				$msg=$this->Admin_edit->page_edit('page_title','pid',$array,$id);
				if($msg==0){
					$data['success']='Pages Updated Successfully';
				} else {
					$data['error']='Pages Updated Faild';
				}
				
				
			}
		$data['page']=$this->Admin_edit->page_edit_show('page_title','pid',$id);
		$data['view']='admin/page_edit';
		$this->load->view('admin/index',$data);
	}
	public function page_status($id,$update){
		$msg=$this->Admin_status->page_status($id,$update);
		if($msg==0){
		//echo "update";
		redirect (base_url('shop_admin/pages'));
		}
	}
	public function pages_delete($id){
		$msg=$this->Admin_delete->pages_delete('page_title','pid',$id);
		if($msg==0) {
			$data['success']='Pages Delete Successfully';
		}    else {
			$data['success']='Pages  Delete Faild';
		}
		$data['user']=$this->Admin_show->pages_show('page_title');
		$data['view']='admin/pages';
		$this->load->view('admin/index',$data);
	}
	public function pages_view($id){
		$data['user']=$this->Admin_show->pages_view('page_title','pid',$id);
		$data['view']='admin/pages_view';
		$this->load->view('admin/index',$data);
	}

	public function member(){
		$data['user']=$this->Admin_show->member_show('member');
		$data['view']='admin/member';
		$this->load->view('admin/index',$data);
	}
	public function member_delete($id){
		$msg=$this->Admin_delete->member_delete('member','id',$id);
		if($msg==0) {
			$data['success']='Member Delete Successfully';
		}    else {
			$data['success']='Member  Delete Faild';
		}
		$data['user']=$this->Admin_show->member_show('member');
		$data['view']='admin/member';
		$this->load->view('admin/index',$data);
	}
	public function donation_enquiry(){
		$data['user']=$this->Admin_show->donation_enquiry('user_donation');
		$data['view']='admin/donation_enquiry';
		$this->load->view('admin/index',$data);
	}
	public function donation_enquiry_delete($id){
		$msg=$this->Admin_delete->donation_enquiry_delete('user_donation','id',$id);
		if($msg==0) {
			$data['success']='Donation Delete Successfully';
		}    else {
			$data['success']='Donation  Delete Faild';
		}
		$data['user']=$this->Admin_show->donation_enquiry('user_donation');
		$data['view']='admin/donation_enquiry';
		$this->load->view('admin/index',$data);
	}
	
	
	
	public function coupan_show() {

		


		$data['view']='admin/coupan_show';
		$this->load->view('admin/index',$data);
	}
	public function coupan_add() {

				$this->form_validation->set_rules('code', 'Code', 'required');
				$this->form_validation->set_rules('rate', 'Rate', 'required');
				$this->form_validation->set_rules('s_date', 'S_date', 'required');
				$this->form_validation->set_rules('e_date', 'E_date', 'required');
		$this->form_validation->set_rules('content', 'Discription', 'required');
		
	    $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');


$data['view']='admin/coupan_add';
		$this->load->view('admin/index',$data);

	}
}
?>
