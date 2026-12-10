<?php

function servicepack($limit){

         $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('cast_tbl');
         $ci->db->limit($limit);
   $ci->db->order_by('id','desc');
        $query = $ci->db->get();
        return $query->result();

}

function getdatabydateslug($table,$array){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($array);
   // $ci->db->where("cdate BETWEEN '$to' AND '$from'");

    return $ci->db->get($table)->result();

  }
  
    function getdatabydatesluglocation($table,$array){

  $ci =& get_instance();

  $ci->db->select("*");

  //$ci->db->where($array);

  $ci->db->like($array);

  //$ci->db->like($field,$id);

  //  $ci->db->limit($start,$end);

  return $ci->db->get($table)->result();

  }

function getdatabydateslugfmin_maxmain($table,$from,$to){

    $ci =& get_instance(); // Get the CodeIgniter instance
    
    $from = (int) $from;  // or (float) if needed
$to = (int) $to; 

    // Select all columns from the table
    $ci->db->select("*");
    
    // Add conditions for the 'price' and 'eprice' fields
    $ci->db->where('price >=', $from);
    $ci->db->where('eprice <=', $to);
    
    // Optionally, you can also filter by 'status' if required
    // $ci->db->where('status', '1');
    
    // Execute the query and fetch results as an array of objects
    return $ci->db->get($table)->result();
    
  
    
	//	echo $ci->db->last_query();die;

	}


function getdatabydateslugfmin_max($table,$from,$to){

		$ci =& get_instance();

		$ci->db->select("*");

    	$ci->db->where('eprice >=', $from);
        $ci->db->where('eprice <=', $to);
    //    $ci->db->where('status','1');
		return $ci->db->get($table)->result();
		//echo $ci->db->last_query();die;

	}




  function getdatass($table){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where('status','0');

    return $ci->db->get($table)->result();

  }


function getdatabydateslugf($table,$from,$to){

		$ci =& get_instance();

		$ci->db->select("*");

	//	$ci->db->where($array);
		//$ci->db->where("created_date BETWEEN '$from' AND '$to'");
		
		$ci->db->where('DATE(date) >=', $from);
        $ci->db->where('DATE(date) <=', $to);

		return $ci->db->get($table)->result();
		//echo $ci->db->last_query();die;

	}
	
	
	
	
	
	
	function getdatabydateslugfproperty_enquiry($table,$from,$to){

		$ci =& get_instance();

		$ci->db->select("*");

	//	$ci->db->where($array);
		//$ci->db->where("created_date BETWEEN '$from' AND '$to'");
		
		$ci->db->where('DATE(end_date) >=', $from);
        $ci->db->where('DATE(end_date) <=', $to);

		return $ci->db->get($table)->result();
		//echo $ci->db->last_query();die;

	}
	
	
	function getdatabydateslugfproperty_enquirycarrer($table,$from,$to){

		$ci =& get_instance();

		$ci->db->select("*");

	//	$ci->db->where($array);
		//$ci->db->where("created_date BETWEEN '$from' AND '$to'");
		
		$ci->db->where('DATE(date) >=', $from);
        $ci->db->where('DATE(date) <=', $to);

		return $ci->db->get($table)->result();
		//echo $ci->db->last_query();die;

	}
	

function chargelist(){

         $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('hotelcharge_tbl');
      //   $ci->db->limit($limit);
  // $ci->db->order_by('id','desc');
        $query = $ci->db->get();
        return $query->result();

}



function packmenu(){

          $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('cast_tbl');
        $ci->db->where('header_status','1');
         // $ci->db->limit($limit);
        $query = $ci->db->get();
        return $query->result();

}

function packcontent(){

          $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('sservice_tbl');
        //$ci->db->where('header_status','1');
         // $ci->db->limit($limit);
        $ci->db->order_by('id','desc');
        $query = $ci->db->get();
        return $query->result();

}

function packcontentinner(){

          $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('tourday_wise');
        //$ci->db->where('header_status','1');
         // $ci->db->limit($limit);
        $ci->db->order_by('id','desc');
        $query = $ci->db->get();
        return $query->result();

}


function moreblog(){

          $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('day_bwise');
        //$ci->db->where('header_status','1');
         // $ci->db->limit($limit);
        //$ci->db->order_by('id','desc');
        $query = $ci->db->get();
        return $query->result();

}


function get_review(){

 $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('review_tbl');
        //$ci->db->where('header_status','1');
         // $ci->db->limit($limit);
        $ci->db->order_by('id','desc');
        $query = $ci->db->get();
        return $query->result();
  
}



function service_show($limit){
  $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('cast_tbl');
   $ci->db->limit($limit);
   $ci->db->where('status','1');
   $ci->db->order_by('id','desc');
  $query = $ci->db->get();
  return $query->result();
}

function ad(){
    $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('advertisment');
 //  $ci->db->limit($limit);
  $ci->db->where('status','1');
  $query = $ci->db->get();
  return $query->result();
}


function seeing_show(){

    $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('destination_tour_tbl');
 //  $ci->db->limit($limit);
  $ci->db->where('status','1');
      $ci->db->order_by('id','desc');
  $query = $ci->db->get();
  return $query->result();

}

function cityservice($limit){

    $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('cityservice_tbl');
   $ci->db->limit($limit);
  $ci->db->where('status','1');
      $ci->db->order_by('id','desc');
  $query = $ci->db->get();
  return $query->result();


}

function cityserviceall(){

    $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('cityservice_tbl');
   //$ci->db->limit($limit);
  $ci->db->where('status','1');
      $ci->db->order_by('id','desc');
  $query = $ci->db->get();
  return $query->result();


}

function review(){

     $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('review_tbl');
 //  $ci->db->limit($limit);
  $ci->db->where('status','1');
      $ci->db->order_by('id','desc');
  $query = $ci->db->get();
  return $query->result();

}

function seightservice_show($limit){
  $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('destination_tour_tbl');
  $ci->db->where('status','1');
   $ci->db->limit($limit);
  $query = $ci->db->get();
  return $query->result();
}

function seighttour_show(){
  $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('destination_tour_tbl');
   //$ci->db->limit($limit);
  $query = $ci->db->get();
  return $query->result();
}

function seightservice_showall(){
 $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('destination_tour_tbl');
   //$ci->db->limit($limit);
  $query = $ci->db->get();
  return $query->result();
  
}

function service_showall(){
  $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('cast_tbl');
   $ci->db->where('status','1');
  // $ci->db->limit($limit);
  $query = $ci->db->get();
  return $query->result();
}

function popular_pack(){
    $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('cast_tbl');
  $ci->db->where('popular_status','1');
  // $ci->db->limit($limit);
  $query = $ci->db->get();
  return $query->row();
}

function destination_tour_popular_pack(){
    $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('destination_tour_tbl');
  $ci->db->where('popular_status','1');
  // $ci->db->limit($limit);
//  $ci->db->where('status','1');

  $query = $ci->db->get();
  return $query->row();
}


function destination_city_popular_pack(){
    $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('cityservice_tbl');
  $ci->db->where('popular_status','1');
  // $ci->db->limit($limit);
//  $ci->db->where('status','1');

  $query = $ci->db->get();
  return $query->result();
}



  function setisfy_show(){

        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('setisfy_client_tbl');
        $query = $ci->db->get();
        return $query->result();

  }
  function banner_slider(){
    $ci =& get_instance();
    $ci->db->select('*');
    $ci->db->from('slidebanner_tbl');
    $ci->db->where('status','1');
    $query = $ci->db->get();
    return $query->result();
  }

  function workprocess_show(){

        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('work_process_tbl');
        $ci->db->where('status','1');
        $query = $ci->db->get();
        return $query->result();

  }
  function footer_slide(){
    $ci =& get_instance();
    $ci->db->select ('*');
    $ci->db->from('slide_tbl');
    $ci->db->where('status','1');
    $query = $ci->db->get();
    return $query->result();
  }
  function page_showall(){
     $ci =& get_instance();
    $ci->db->select ('*');
    $ci->db->from('page_tbl');
  //  $ci->db->where('quickcor','1');
    $ci->db->where('status','1');
    $query = $ci->db->get();
    return $query->result();
  }
  function page_showallheader(){
    $ci =& get_instance();
    $ci->db->select('*');
    $ci->db->from('page_tbl');
     $ci->db->where('headerquick','1');
     $ci->db->where('status','1');
    $query = $ci->db->get();
    return $query->result();
  }
  function setisfy_contentshow(){
    $ci =& get_instance();
    $ci->db->select ('*');
    $ci->db->from('setisfy_tbl');
    $ci->db->where('status','1');
    $query = $ci->db->get();
    return $query->row();
  }

  function page_showquick($quick){
        $ci =& get_instance();
    $ci->db->select('*');
    $ci->db->from('page_tbl');
    $ci->db->where('quick',$quick);
    $ci->db->where('status','1');
    $query = $ci->db->get();
    return $query->result(); 
  }
    function page_showclient($cquick){
        $ci =& get_instance();
    $ci->db->select('*');
    $ci->db->from('page_tbl');
    $ci->db->where('clientquick',$cquick);
    $ci->db->where('status','1');
    $query = $ci->db->get();
    return $query->result(); 
  }
  

function project_show(){
  $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('service_tbl');
  $ci->db->where('status','1');
  $query = $ci->db->get();
  return $query->result();
}

function projectpopular_show(){
  $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('service_tbl');
  $ci->db->where('popular_status','1');
  $query = $ci->db->get();
  return $query->result();
}

function single_show(){
  $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('service_tbl');
  $ci->db->where('status','1');
  $query = $ci->db->get();
  return $query->row();
}


function letest_show(){
  $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('letest_news_tbl');
  $ci->db->where('status','1');
  $query = $ci->db->get();
  return $query->result();
}
function blog_list(){
   $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('blog_tbl');
  $ci->db->order_by('id','desc');
  $ci->db->where('status','1');
  $query = $ci->db->get();
  return $query->result(); 
}

function newsa_list(){
   $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('news_tbl');
  $ci->db->order_by('id','desc');
  $ci->db->where('status','1');
  $query = $ci->db->get();
  return $query->result(); 
}

function news_list(){
  $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from('letest_news_tbl');
  $ci->db->order_by('id','desc');
  $ci->db->where('status','1');
  $query = $ci->db->get();
  return $query->result();
}


  function get_sku()
    {

        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('sku_tbl');
        $query = $ci->db->get();
        return $query->row();

    }

    function home_content(){
        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('home_table');
        $ci->db->where('status','1');
        $query = $ci->db->get();
        return $query->row();      
    }

    function specification_show(){
        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('facility_tbl');
        $query = $ci->db->get();
        return $query->result();      
    }

     function get_banner()
    {

        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('banner_tbl');
        $ci->db->where('status','1');
        $query = $ci->db->get();
        return $query->result();

    }


  function cyclecost()
    {

        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('cycle_tbl');
       // $ci->db->where('status','1');
        $query = $ci->db->get();
        return $query->result();

    }
     function iconlist()
    {

        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('icon_tbl');
       // $ci->db->where('status','1');
        $query = $ci->db->get();
        return $query->result();

    }
    


     function hotelcategoryvalue()
    {

        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('hotel_category_tbl');
      //  $ci->db->where('status','1');
        $query = $ci->db->get();
        return $query->result();

    }

    

     function get_newsa()
    {

        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('news_tbl');
        $ci->db->where('status','1');
        $query = $ci->db->get();
        return $query->result();

    }


      function team_show($limit)
    {

        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('team_tbl');
         $ci->db->limit($limit);  
        $query = $ci->db->get();
        return $query->result();

    }
    function team_showall(){

                $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('team_tbl');
        $ci->db->where('status','1');
       //  $ci->db->limit($limit);  
        $query = $ci->db->get();
        return $query->result();

    }

     function category_show(){
        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('cast_cat_tbl');
        $query = $ci->db->get();
        return $query->result();



     }

       function categoryreviewvalue(){
        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('cast_cat_tbl');
        $query = $ci->db->get();
        return $query->result();



     }

            function bloglist(){
        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('blog_tbl');
        $ci->db->where('status','1');
        $query = $ci->db->get();
        return $query->result();



     }

     


     

      function holidaycategory_show(){
        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('holiday_type_tbl');
        $query = $ci->db->get();
        return $query->result();



     }
     

       function typecategory_show(){
        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('tour_type_tbl');
        $ci->db->where('status','1');
        $query = $ci->db->get();
        return $query->result();



     }

     function subcategoryi_show(){
        $ci =& get_instance();
        $ci->db->select('*');
        $ci->db->from('cast_tbl');
        $query = $ci->db->get();
        return $query->result();



     }

    function countProduct(){

      $ci =& get_instance();
      $ci->db->select("*");
      $ci->db->from("product_tbl");
      $query = $ci->db->get();
       return $query->num_rows();

    }

   

  function answermenu_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("menusmore_tbl");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }
  function paramter_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("menus");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }

    function getcatname($id,$gtham,$uname){

      $ci =& get_instance();
      $ci->db->select("*");
      $ci->db->from("registration");
      $ci->db->where('gender',$id);
       $ci->db->where('gotham',$gtham);
        $ci->db->where('u_name',$uname);
      return $ci->db->get()->row();

    }

  function get_member($userid){
     $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("registration");
      $ci->db->where("id",$userid);
      return $ci->db->get()->row();
  }




   function answersub_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("smenumore_tbl");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }

  function menu_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("menus");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }

    function cmenu_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("cmenus");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }

   function rmenu_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("rmenus");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }
    function rsub_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("rmenusub_tbl");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }

  function admissionmenu_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("admissionmenus");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }

    function admissionsub_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("admissionmenusub_tbl");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }
   function jobatmenu_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("jobatmenus");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }

    function jobatsub_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("jobatmenusub_tbl");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }






  function sub_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("smenu_tbl");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }
   function csub_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("cmenu_tbl");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }
  


	 function logo_show_index(){
      
      $ci =& get_instance();
      $ci->db->select("*");
      $ci->db->from("conact_table");
      $ci->db->where("status",1);
      
       return $ci->db->get()->row();

    }

   

    function hotelroom(){
    	$ci =& get_instance();
    	$ci->db->select("*");
    	$ci->db->from("tbl_hotelroom");
    	$ci->db->order_by("room_id","Desc");
    	$ci->db->where("room_status",1);

 return $ci->db->get()->result();

    }
 function hotelroomhot(){
      $ci =& get_instance();
      $ci->db->select("*");
      $ci->db->from("tbl_hotelroom");
      //$ci->db->order_by("room_id","Desc");
      $ci->db->where("hot_deal",1);

 return $ci->db->get()->row();

    }

     
 function get_book_roomhome($room_id,$room_no){
      $ci =& get_instance();
      $ci->db->select("*");
      $ci->db->from("checkavail");
      $ci->db->where("r_id",$room_id);
      $ci->db->where("room",$room_no);
        $ci->db->where("status",1);
      //$ci->db->order_by("room_id","Desc");
     // $ci->db->where("status",1);

 return $ci->db->get()->row();

    }
      function testimonial(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("testimonial");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }

     function partner_show(){
    $ci =& get_instance();
    $ci->db->select("*");
      $ci->db->from("vendor_tbl");
     // $ci->db->where("status",'1');
      return $ci->db->get()->result();
  }

  





	function category(){
		$ci =& get_instance();
      $ci->db->select("*");
      $ci->db->from("category");
      $ci->db->where("status",1);
      
       return $ci->db->get()->result();
	}
	function user_image(){
		
	  
	  $ci =& get_instance();
	  $email = $ci->session->userdata('user_email');
      $ci->db->select("*");
      $ci->db->from("user_profile");
      //$ci->db->where("status",1);
      $ci->db->where("u_email",$email);
      
       return $ci->db->get()->row();
	}
	function user_package_status(){
	  $ci =& get_instance();
	  $email = $ci->session->userdata('user_email');
      $ci->db->select("*");
      $ci->db->from("user_package");
      //$ci->db->where("status",1);
      $ci->db->where("u_email",$email);
      
       return $ci->db->get()->row();
	}
	

	
	
	function subcategory_show(){
	  $ci =& get_instance();
	  $ci->db->select("*");
      $ci->db->from("subcategory");
      $ci->db->where("sub_status",'1');
      return $ci->db->get()->result();
	}
	function cat(){
	  $ci =& get_instance();
	  $ci->db->select("*");
      $ci->db->from("cat");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
	}
	function all_category_product_show(){
	  $ci =& get_instance();
	  $ci->db->select("*");
      $ci->db->from("product");
      $ci->db->where("pro_status",'1');
	  $ci->db->where("f_status",'0');
	  $ci->db->where("offer_status",'0');
      return $ci->db->get()->result();
	}
    function offer_product(){
	  $ci =& get_instance();
	  $ci->db->select("*");
      $ci->db->from("product");
      $ci->db->where("offer_status",'1');
      return $ci->db->get()->result();
	}
	function other_product_image_show(){
	  $ci =& get_instance();
	  $ci->db->select("*");
      $ci->db->from("product_image");
      $ci->db->where("status",'1');
      return $ci->db->get()->result();
	}

	 
?>

<?php

  function admin_login(){

    

    $ci =& get_instance();

    $id = $ci->session->userdata('id');

    $ci->db->select("*");

    $ci->db->from("tbl_admin");

    

    $ci->db->where("id",$id);

    

    return $ci->db->get()->row();

    

  }

  function getdatadescbyname($table,$array,$name){
    $ci =& get_instance();
    $ci->db->select("*");
    $ci->db->Order_by($name,'asc');
    $ci->db->where($array);
    return $ci->db->get($table)->result();
  }


    function getdatabydateslugsearch1($table,$cat,$subcat){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where('cat_id',$cat);
    $ci->db->where('subcat_id',$subcat);
  //  $ci->db->where("created_date BETWEEN '$to' AND '$from'");

    return $ci->db->get($table)->result();
  //   $ci->db->get($table)->result();
  //  echo $ci->db->last_query();die;

  }

  function getdatabydateslugsearch111($table,$cat){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where('cat_id',$cat);
  //  $ci->db->where('subcat_id',$subcat);
  //  $ci->db->where("created_date BETWEEN '$to' AND '$from'");

    return $ci->db->get($table)->result();
  //   $ci->db->get($table)->result();
  //  echo $ci->db->last_query();die;

  }


  function getdatabydateslugsearch122($table,$subcat){

    $ci =& get_instance();

    $ci->db->select("*");

  //  $ci->db->where('cat_id',$cat);
    $ci->db->where('subcat_id',$subcat);
  //  $ci->db->where("created_date BETWEEN '$to' AND '$from'");

    return $ci->db->get($table)->result();
  //   $ci->db->get($table)->result();
  //  echo $ci->db->last_query();die;

  }



  
function getdatadesc5555($table,$array){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->Order_by('id','Desc');

    $ci->db->where($array);

    return $ci->db->get($table)->row();

  }
  function getdata($table,$select="*"){

    $ci =& get_instance();

    $ci->db->select($select);

    $ci->db->where('status','1');

    return $ci->db->get($table)->result();

  }


  function getdataactive($table){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where('active','1');

    return $ci->db->get($table)->result();

  }
  


function getdatalimitquery1($table,$where,$start,$end){

    

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($where);

    

    $ci->db->order_by('id','asc');

    $ci->db->limit($start,$end);

    return $ci->db->get($table)->result();

  }


  function getdatalimitquery($table,$where,$start,$end){

    

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($where);

    

    $ci->db->order_by('id','Desc');

    $ci->db->limit($start,$end);

    return $ci->db->get($table)->result();

  }


    function joint3($id){

      $ci =& get_instance();
      $ci->db->select('S.v_type,S.id');
    
       $ci->db->order_by('title', 'asc');
        $ci->db->from('tbl_managevehicle AS SV');
        $ci->db->join('tbl_summaryvehicle AS M', 'M.pro_id=SV.id', 'inner');
      //  $ci->db->join('tbl_managesite AS S', 'S.id=M.summary_cat', 'inner');
        $ci->db->where('SV.v_number',$id);
       
        //$ci->db->group_by('M.v_type');
       // $this->db->order_by('title', 'asc');
       return $ci->db->get()->result();
    
        //$ci->db->get()->result();
        //echo $ci->db->last_query(); die();
        
        $query = $this->db->get();

 }


  function join1($id){
      $ci =& get_instance();
      $ci->db->select('*');
        $ci->db->from('tbl_tcourses');
        $ci->db->join('tbl_user', 'tbl_user.id = tbl_tcourses.vendor','left');
        $ci->db->where('tbl_tcourses.cat_id',$id);
        $ci->db->group_by('tbl_tcourses.vendor');
        return $ci->db->get()->result();
       // $query = $this->db->get();
  }

  function join12($id){
      $ci =& get_instance();
      $ci->db->select('*');
        $ci->db->from('tbl_tcourses');
        $ci->db->join('tbl_user', 'tbl_user.id = tbl_tcourses.vendor','left');
        $ci->db->join('tbl_category', 'tbl_category.id = tbl_tcourses.cat_id','left');
        $ci->db->join('tbl_subcategory', 'tbl_subcategory.id = tbl_tcourses.subcat_id','left');
        $ci->db->where('tbl_tcourses.vendor',$id);
        //$ci->db->group_by('tbl_tcourses.vendor');
        return $ci->db->get()->result();
       // $query = $this->db->get();
  }


function join123($id){
      $ci =& get_instance();
      $ci->db->select('*');
        $ci->db->from('tbl_tcourses');
        $ci->db->join('tbl_user', 'tbl_user.id = tbl_tcourses.vendor','left');
        $ci->db->join('tbl_category', 'tbl_category.id = tbl_tcourses.cat_id','left');
        $ci->db->join('tbl_subcategory', 'tbl_subcategory.id = tbl_tcourses.subcat_id','left');
        $ci->db->where('tbl_tcourses.vendor',$id);
        $ci->db->group_by('tbl_tcourses.cat_id');
        return $ci->db->get()->result();
       // $query = $this->db->get();
  }


    function jointt($id,$id2){
      $ci =& get_instance();
      $ci->db->select('*');
        $ci->db->from('tbl_tcourses');
        $ci->db->join('tbl_user', 'tbl_user.id = tbl_tcourses.vendor','left');
        $ci->db->where('tbl_tcourses.subcat_id',$id2);
        $ci->db->group_by('tbl_tcourses.vendor');
        return $ci->db->get()->result();
       // $query = $this->db->get();
  }





  function getdatadesc($table,$array){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->Order_by('id','Desc');

    $ci->db->where($array);

    return $ci->db->get($table)->result();

  }


    function getdatadesc2($table,$limit=''){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->Order_by('id','Desc');

    $ci->db->where('status','1');   
    if($limit!=''){
      $ci->db->limit($limit);
    }
   // $ci->db->where($array);

    return $ci->db->get($table)->result();

  }



function getdatadesc22($table){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->Order_by('id','Desc');

    

    return $ci->db->get($table)->row();

  }

  function getdatanostatus($table){

    $ci =& get_instance();

    $ci->db->select("*");

    

    return $ci->db->get($table)->result();

  }

  

  function getdatabyslug($table,$array){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($array);

    return $ci->db->get($table)->result();

  }
  function getdatabyslugorder($table,$array,$order,$value){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($array);
        $ci->db->order_by($order,$value);
    return $ci->db->get($table)->result();

  }
  
  
  
  
  function getdatabyslugorderlimit($table,$array,$order,$value,$start,$end){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($array);
        $ci->db->order_by($order,$value);
    $ci->db->limit($start,$end);
    return $ci->db->get($table)->result();

  }
  function getdatabyslugbitween($table,$from,$to){

    $ci =& get_instance();

    $ci->db->select("*");
        $ci->db->where("perm_age BETWEEN '$from' AND '$to'");
    return $ci->db->get($table)->result();

  }

  function getdatabyslugnostatus($table,$array){

    $ci =& get_instance();

    $ci->db->select("*");

    

    $ci->db->where($array);

    return $ci->db->get($table)->result();

  }

  function getdatasingle($table,$array){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($array);

    return $ci->db->get($table)->row();

  }

  function getdatasingledes($table){

    $ci =& get_instance();

    $ci->db->select("*");

    //$ci->db->where($array);

    $ci->db->order_by('id',"Desc");

    return $ci->db->get($table)->row();

  }

  

  

  function getdataorderby($table,$array,$name,$order){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($array);

    $ci->db->order_by($name,$order);

    return $ci->db->get($table)->result();

  }

  

  

  function getdatasingledesarray($table,$array){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($array);

    $ci->db->order_by('id',"Desc");

    return $ci->db->get($table)->result();

  }

  function getdatasingleno($table){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where('status','1');   

    return $ci->db->get($table)->row();

  }

  
  
  function getdatabyslug_limitformain($table,$array,$start,$end){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($array);

    $ci->db->order_by('id',"asc");

    $ci->db->limit($start,$end);

    return $ci->db->get($table)->result();

  }

  function getdatabyslug_limit($table,$array,$start,$end){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($array);

    $ci->db->order_by('id',"desc");

    $ci->db->limit($start,$end);

    return $ci->db->get($table)->result();

  }

  function getdatabyslugasc_limit($table,$array,$start,$end){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($array);

    //$ci->db->order_by('id',"Desc");

    $ci->db->limit($start,$end);

    return $ci->db->get($table)->result();

  }

  function getdatabyslugasc1_limit($table,$array,$start,$end){

    

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($array);

    $ci->db->order_by('id',"Desc");

    $ci->db->limit($start,$end);

    return $ci->db->get($table)->result();

  }

  function getdatabyslugascsingle_limit($table,$array,$start,$end){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($array);

    //$ci->db->order_by('id',"Desc");

    $ci->db->limit($start,$end);

    return $ci->db->get($table)->row();

  }

  function descdata($table,$array){

    $ci =& get_instance();

    $ci->db->select("*");

    $ci->db->where($array);

    $ci->db->order_by('id',"Desc");

    return $ci->db->get($table)->row();

  }

  function getdatalike_enquiry($array) {
    $ci =& get_instance();
    // Use Query Builder to create the query
    $ci->db->like('location',$array);
    return $ci->db->get('service_tbl')->result(); //
  }
  
    function getdatalike_enquirymain($name,$cat,$min_price,$max_price) {
    $ci =& get_instance();
     $ci->db->where('location',$name);
    $ci->db->where('cat_id',$cat);
    $ci->db->where('status','1');
      	$ci->db->where('eprice >=', $min_price);
        $ci->db->where('eprice <=', $max_price);
      return $ci->db->get('service_tbl')->result(); 
  }
  
  
   function getdatalike_enquirymainfor_cat($cat,$min_price,$max_price) {
    $ci =& get_instance();
    // Use Query Builder to create the query
    $ci->db->where('cat_id',$cat);
   // $ci->db->where('status','1');
      	$ci->db->where('price >=', $min_price);
        $ci->db->where('eprice <=', $max_price);
  //  $ci->db->like('eprice' >= $min_price AND 'eprice' <= $max_price);
 //   $ci->db->like('eprice' <= $max_price);
//    $ci->db->like('location',$name);
    return $ci->db->get('service_tbl')->result(); //
  }
  
  
  
    function getdatalike_enquirymainno($min_price,$max_price) {
    $ci =& get_instance();
    // Use Query Builder to create the query
//    $ci->db->where('cat_id',$cat);
    $ci->db->where('status','1');
    $ci->db->like('price' >= $min_price AND 'eprice' <= $max_price);
 //   $ci->db->like('eprice' <= $max_price);
  //  $ci->db->like('location',$name);
    return $ci->db->get('service_tbl')->result(); //
  }
  
  

  function getdatalike_enquiry2($array) {
    $ci =& get_instance();
    // Use Query Builder to create the query
    $ci->db->like('ptypev',$array);
    return $ci->db->get('service_tbl')->result(); //
  }

  
  function getdatalike_enquiryaaaa($table,$array){

  $ci =& get_instance();

  $ci->db->select("*");

  //$ci->db->where($array);

  $ci->db->like('location', $array);

  //$ci->db->like($field,$id);

  //  $ci->db->limit($start,$end);

  return $ci->db->get($table)->result();

  }

  

  function getdatalike_order1($table,$array,$field,$id,$start,$end){

  $ci =& get_instance();

  $ci->db->select("*");

  $ci->db->where($array);

  $ci->db->like($field,$id);

    $ci->db->limit($start,$end);

  return $ci->db->get($table)->result();

  }

  function getdatalike_order12($table,$array,$field,$id,$start,$end){

  $ci =& get_instance();

  $ci->db->select("*");

  $ci->db->where($array);

  $ci->db->like($field,$id);

    $ci->db->limit($start,$end);

  return $ci->db->get($table)->row();

  }

  

  function offers(){

    /*$array=array(

                array('id'=>'1','name'=>'ON SALE PRODUCTS'),

                array('id'=>'2','name'=>'HOT PRODUCTS'),

                array('id'=>'3','name'=>'TOP VIEWED'),

          );*/
          
          
          $array=array(

                array('id'=>'1','name'=>'Most Popular'),
                    array('id'=>'2','name'=>'Best Sellers'),
                    array('id'=>'3','name'=>'Latest Items'),

                //array('id'=>'2','name'=>'Best Seller'),

                //array('id'=>'3','name'=>'Most Popular'),
                //array('id'=>'4','name'=>'Featured'),

          );

          return $array;

  }
  
  
  function footer_tags(){
                   $array=array(
                    array('id'=>'1','name'=>'POPULAR'),
                    array('id'=>'2','name'=>'NEW ARRIVALS'),
                    array('id'=>'3','name'=>'SPECIALS'),
                    array('id'=>'4','name'=>'ON SALE'),
                    array('id'=>'5','name'=>'TOP RATED'),
                    );
          return $array;

  }
function websitesetting(){
   $array = array(
     "select" => array(
        array('id'=>'1','name'=>'Live'),
        array('id'=>'2','name'=>'Demo'),
        array('id'=>'3','name'=>'Suspend'),
        array('id'=>'12','name'=>'Bandwidth Exceeded'),
    ),
    "checkbox" => array(
        array('id'=>'4','name'=>'Brand'),
    array('id'=>'5','name'=>'Blogs'),
    array('id'=>'6','name'=>'Coupon'),
        array('id'=>'7','name'=>'Testimonials'),
        array('id'=>'8','name'=>'Tracking'),
        array('id'=>'9','name'=>'Reating'),
        array('id'=>'10','name'=>'Location'),
        array('id'=>'11','name'=>'User'),
        array('id'=>'13','name'=>'Category'),
        array('id'=>'14','name'=>'Sub Category'),
        array('id'=>'15','name'=>'Child Category'),
        array('id'=>'16','name'=>'Color'),
        array('id'=>'17','name'=>'Size'),
    ),
   "order_status" => array(
        array('id'=>'0','name'=>'Pending'),
        array('id'=>'1','name'=>'User Cancel'),
        array('id'=>'2','name'=>'Merchant Cancel'),
        array('id'=>'3','name'=>'Process'),
        array('id'=>'4','name'=>'Shipping'),
        array('id'=>'5','name'=>'Return'),
    ),
  "user_status" => array(
        array('id'=>'1','name'=>'Show'),
      array('id'=>'0','name'=>'hidden'),
        array('id'=>'2','name'=>'Suspended'),
    ),
  
   );
   return $array;
  }
  
  function overview_data($p_id,$arr){

    $arr_data = $arr;
    $arr_data_str = $arr_data[0];
    $arr_data_val = $arr_data[1];

    if($arr_data_str=='Project Area'){
        $row_data = get_single_record_with_where('pd_cat_tbl',array("cast_cat_name"=>$arr_data_val));
        if(!empty($row_data)){
          $update_row = update_record('service_tbl',array("project_detail_"=>$row_data['id']),array('id'=>$p_id));
        }else{
            $insert_id = insert_data('pd_cat_tbl',array("cast_cat_name"=>$arr_data_val,"status"=>"1"));
            $update_row = update_record('service_tbl',array("project_detail_"=>$insert_id),array('id'=>$p_id));
        }
      }else if($arr_data_str=='Area'){
        $row_data = get_single_record_with_where('sq_cat_tbl',array("cast_cat_name"=>$arr_data_val));
        if(!empty($row_data)){
          $update_row = update_record('service_tbl',array("help_support"=>$row_data['id']),array('id'=>$p_id));
        }else{
            $insert_id = insert_data('sq_cat_tbl',array("cast_cat_name"=>$arr_data_val,"status"=>"1"));
            $update_row = update_record('service_tbl',array("help_support"=>$insert_id),array('id'=>$p_id));
        }
      }else if($arr_data_str=='Project Type'){

        $row_data = get_single_record_with_where('ptype_cat_tbl',array("cast_cat_name"=>$arr_data_val));
        if(!empty($row_data)){
          $update_row = update_record('service_tbl',array("ptypev"=>$row_data['id']),array('id'=>$p_id));
        }else{
            $insert_id = insert_data('ptype_cat_tbl',array("cast_cat_name"=>$arr_data_val,"status"=>"1"));
            $update_row = update_record('service_tbl',array("ptypev"=>$insert_id),array('id'=>$p_id));
        }

    }else if($arr_data_str=='Project Status'){

      $row_data = get_single_record_with_where('pstatus_cat_tbl',array("cast_cat_name"=>$arr_data_val));
        if(!empty($row_data)){
          $update_row = update_record('service_tbl',array("accomdation"=>$row_data['id']),array('id'=>$p_id));
        }else{
            $insert_id = insert_data('pstatus_cat_tbl',array("cast_cat_name"=>$arr_data_val,"status"=>"1"));
            $update_row = update_record('service_tbl',array("accomdation"=>$insert_id),array('id'=>$p_id));
        }

    }else if($arr_data_str=='Possession on'){

      $row_data = get_single_record_with_where('po_cat_tbl',array("cast_cat_name"=>$arr_data_val));
        if(!empty($row_data)){
          $update_row = update_record('service_tbl',array("possession_on"=>$row_data['id']),array('id'=>$p_id));
        }else{
            $insert_id = insert_data('po_cat_tbl',array("cast_cat_name"=>$arr_data_val,"status"=>"1"));
            $update_row = update_record('service_tbl',array("possession_on"=>$insert_id),array('id'=>$p_id));
        }

    }else if($arr_data_str=='Configurations'){

      $row_data = get_single_record_with_where('cf_cat_tbl',array("cast_cat_name"=>$arr_data_val));
        if(!empty($row_data)){
          $update_row = update_record('service_tbl',array("configuration"=>$row_data['id']),array('id'=>$p_id));
        }else{
            $insert_id = insert_data('cf_cat_tbl',array("cast_cat_name"=>$arr_data_val,"status"=>"1"));
            $update_row = update_record('service_tbl',array("configuration"=>$insert_id),array('id'=>$p_id));
        }

    }

}

function get_single_record_with_where($table,$where){
  $ci =& get_instance();
  $ci->db->select('*');
  $ci->db->from($table);
  $ci->db->where($where);
  $query = $ci->db->get();
  return $query->row_array();
}

function insert_data($table,$array){
  $ci =& get_instance();
  $ci->db->insert($table,$array);
  $insert_id = $ci->db->insert_id();
  return $insert_id;
}

function update_record($table,$array,$where){
  $ci =& get_instance();
  return $ci->db->where($where)->update($table,$array);
}
  
  function generate_otp($length = 6) {
  return rand(pow(10, $length - 1), pow(10, $length) - 1);
}

function time_ago($datetime)
{
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;

    if ($diff < 60)
        return 'just now';
    elseif ($diff < 3600)
        return floor($diff / 60) . ' minutes ago';
    elseif ($diff < 86400)
        return floor($diff / 3600) . ' hours ago';
    elseif ($diff < 604800)
        return floor($diff / 86400) . ' days ago';
    elseif ($diff < 2592000)
        return floor($diff / 604800) . ' weeks ago';
    elseif ($diff < 31536000)
        return floor($diff / 2592000) . ' months ago';
    else
        return floor($diff / 31536000) . ' years ago';
}

function generate_referral_code($length = 8) {
    return strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, $length));
}

function generate_password($length = 8) {
  return substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, $length);
}
  

?>