<?php

	 function category_show_dropdown(){

      

      $ci =& get_instance();

      $ci->db->select("*");

      $ci->db->from("category");

      return $ci->db->get()->result();



    }
    
    


     function hotelroom11(){

    	$ci =& get_instance();

    	$ci->db->select("*");

    	$ci->db->from("tbl_hotelroom");

    	$ci->db->order_by("room_id","Desc");

    	$ci->db->where("room_status",1);



 return $ci->db->get()->result();



    }

    function room_number(){

      $ci =& get_instance();

      $ci->db->select("*");

      $ci->db->from("tbl_room_number");

      //$ci->db->order_by("room_id","Desc");

     // $ci->db->where("status",1);



 return $ci->db->get()->result();



    }



    function get_book_room($room_id,$room_no){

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



function get_book_room2($room_id,$room_no){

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







	function menu_show_all(){

	 $ci =& get_instance();

      $ci->db->select("*");

      $ci->db->from("cat");

      return $ci->db->get()->result();

	}

	function pincode_select(){

	 $ci =& get_instance();

      $ci->db->select("*");

      $ci->db->from("states");

	  $ci->db->where("country_id",101);

      return $ci->db->get()->result();

	}

	function product_show(){

	 $ci =& get_instance();

      $ci->db->select("*");

      $ci->db->from("product");

	  $ci->db->order_by("pro_id","Desc");

      return $ci->db->get()->result();

	}

	function cat_show(){

	 $ci =& get_instance();

      $ci->db->select("*");

      $ci->db->from("category");

	  //$ci->db->order_by("pro_id","Desc");

      return $ci->db->get()->result();

	}

	function sub_show1(){

	 $ci =& get_instance();

      $ci->db->select("*");

      $ci->db->from("subcategory");

	  //$ci->db->order_by("pro_id","Desc");

      return $ci->db->get()->result();

	}






?>

