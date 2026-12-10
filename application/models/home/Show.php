<?php
class Show extends CI_Model {

public function page_show($table){
		  $q=$this->db->select('*')
	        ->where('status','1')
	       ->where('quick','0')
			     ->get($table);
		     return $q->result();

	}
	
	
	
	
		   public function get_posts($offset = 0, $limit = 8) {
        $q = $this->db->get('service_tbl', $limit, $offset); // 'posts' is the table name
      //  return $query->result_array(); // Return posts as an array
   			if($q->num_rows()){
			  return  $q->result_array();
			  } else {
			  return false;
			  }
    }



	public function getdatpagination($table,$start_from,$end,$where,$a){
	    $ac='eprice';
		
		if(isset($_GET['min'])) {
			$mi=$_GET['min'];
			$ma=$_GET['max'];
		$q=$this->db->select('*')
		           ->where($where)
				    ->where('price >=', $mi)
				    ->where('eprice <=', $ma)
	              //->where('id <', $id)
				  //->Order_by('offer_price','asc')
		           ->limit($start_from,$end)
				   ->get($table);
        if($q->num_rows()){
			  return $q->result();
			  } else {
			  return false;
			  }
		} else {
			
			$q=$this->db->select('*')
		           ->where($where)
				    //->where($ac.'<='.$min)
				    //->where($ac.'>='.$max)
	               //->Order_by('offer_price',$a)
		           ->limit($start_from,$end)
				   ->get($table);
        if($q->num_rows()){
			  return $q->result();
			  } else {
			  return false;
			  }
		}		  
	}
	
	
	
	
	
	public function getdatpagination3($table, $start_from, $end, $where = [], $order = 'asc') {
    $this->db->select('*');
    
    // Apply basic where conditions
    if (!empty($where)) {
        $this->db->where($where);
    }

    // Price filter from GET (if exists)
    if (isset($_GET['min']) && isset($_GET['max'])) {
        $min = $_GET['min'];
        $max = $_GET['max'];

        $this->db->where('price >=', $min);
        $this->db->where('eprice <=', $max);
    }

    // Optional: you can sort by any column if needed (e.g., 'offer_price')
    // $this->db->order_by('offer_price', $order);

    $query = $this->db->limit($start_from, $end)->get($table);

    if ($query->num_rows() > 0) {
        return $query->result();
    } else {
        return false;
    }
}

	
	
	
	
	
	
	
	
	
	
	public function getdatpaginationdesc($table,$start_from,$end,$where,$a){
	    
			
			$q=$this->db->select('*')
		           ->where($where)
				    ->order_by('id','desc')
				    //->where($ac.'>='.$max)
	               //->Order_by('offer_price',$a)
		           ->limit($start_from,$end)
				   ->get($table);
        if($q->num_rows()){
			  return $q->result();
			  } else {
			  return false;
			  }
				  
	}
	
	public function getdatpaginationdesc1($table,$start_from,$end,$a){
	    
			
			$q=$this->db->select('*')
		           //->where($where)
				    ->order_by('id','desc')
				    //->where($ac.'>='.$max)
	               //->Order_by('offer_price',$a)
		           ->limit($start_from,$end)
				   ->get($table);
        if($q->num_rows()){
			  return $q->result();
			  } else {
			  return false;
			  }
				  
	}

		public function query_showbyslug($table,$where){
		  $q=$this->db->select('*')->where($where)->get($table);
		  if($q->num_rows()){
			  return $q->result();
			  } else {
			  return false;
			  }
		}
	
	
	
	
	
	
	
	
	
	
	
	

	 public function get_filtered_products($categories) {
        if (empty($categories)) {
            $this->db->where('status','1');
            return $this->db->get('service_tbl')->result();
        }


        //  $ci =& get_instance();
     // $this->db->select('*');
       // $this->db->from('service_tbl');
     //   $this->db->join('bhk_cat_tbl', 'bhk_cat_tbl.id = service_tbl.duration','left');
       // $this->db->where('bhk_cat_tbl.id',$categories);
       // $ci->db->group_by('tbl_tcourses.vendor');
       // return $this->db->get()->result();





         $this->db->join('sq_cat_tbl', 'sq_cat_tbl.ids = service_tbl.help_support','left');
        $this->db->where('status','1');
        $this->db->where_in('ptypev',$categories);
        return $this->db->get('service_tbl')->result();
    }
    
    
    public function get_filtered_products1($categories1) {
        if (empty($categories1)) {
            $this->db->where('status','1');
            return $this->db->get('service_tbl')->result();
        }

         $this->db->join('sq_cat_tbl', 'sq_cat_tbl.ids = service_tbl.help_support','left');

        $this->db->where('status','1');
        $this->db->where_in('duration',$categories1);
        return $this->db->get('service_tbl')->result();
    }


    public function get_filtered_products2($categories2) {
        if (empty($categories2)) {
            $this->db->where('status','1');
            return $this->db->get('service_tbl')->result();
        }

         $this->db->join('po_cat_tbl', 'po_cat_tbl.id = service_tbl.possession_on','left');
         $this->db->join('sq_cat_tbl', 'sq_cat_tbl.ids = service_tbl.help_support','left');
        
        $this->db->where('status','1');
        $this->db->where_in('possession_on',$categories2);
        return $this->db->get('service_tbl')->result();
    }
    
    
    // In your Show_model.php (or the model where you're interacting with the database)

public function get_filtered_products_count($category_id, $property_typeb, $bedroom, $possession, $amenities, $min_price, $max_price) {
    // Start the query
    $this->db->select('COUNT(*) as total');  // We just need the count of rows
    $this->db->from('service_tbl');  // Replace with the actual table name where products are stored
    
    // Apply filters
    if ($category_id != '0') {
        $this->db->where('cat_id', $category_id);
    }

    if (!empty($property_typeb)) {
        $this->db->where_in('ptypev', $property_typeb);
    }

    if (!empty($bedroom)) {
        $this->db->where_in('duration', $bedroom);
    }

    if (!empty($possession)) {
        $this->db->where_in('possession_on', $possession);
    }

    	
    if (!empty($amenities)) {
            $this->db->group_start(); // Open grouping for OR conditions
            foreach ($amenities as $amenity) {
                $this->db->or_where("FIND_IN_SET('$amenity', amenities) >", 0);
            }
            $this->db->group_end(); // Close grouping
        }	

        if (!empty($min_price) && is_numeric($min_price)) {
        $this->db->where('eprice >=', (float)$min_price);
    }

    if (!empty($max_price) && is_numeric($max_price)) {
        $this->db->where('eprice <=', (float)$max_price);
    }


    /*if (!empty($amenities)) {
        $this->db->where_in('amenities', $amenities);
    }*/

    // Handle price range filtering (in Crores)
  /*  if (!empty($min_price)) {
        $this->db->where('price >=', $min_price);
    }

    if (!empty($max_price)) {
        $this->db->where('eprice <=', $max_price);
    }*/

    // Execute the query and return the result
    $query = $this->db->get();
    $result = $query->row();

    // Return the total number of records
    return isset($result->total) ? $result->total : 0;
}


public function get_filtered_products_count_catnullf($property_typeb, $bedroom, $possession, $amenities, $min_price, $max_price) {
        // Start building the query
        $this->db->from('service_tbl');

        // Apply filters
        /*if ($category_id != '0') {
            $this->db->where('cat_id', $category_id);
        }*/

        if (!empty($property_typeb)) {
            $this->db->where_in('ptypev', $property_typeb);
        }

        if (!empty($bedroom)) {
            $this->db->where_in('duration', $bedroom);
        }

        if (!empty($possession)) {
            $this->db->where_in('possession_on', $possession);
        }

        if (!empty($amenities)) {
            $this->db->group_start(); // Open grouping for OR conditions
            foreach ($amenities as $amenity) {
                $this->db->or_where("FIND_IN_SET('$amenity', amenities) >", 0);
            }
            $this->db->group_end(); // Close grouping
        }

        if (!empty($min_price) && is_numeric($min_price)) {
            $this->db->where('eprice >=', (float)$min_price);
        }

        if (!empty($max_price) && is_numeric($max_price)) {
            $this->db->where('eprice <=', (float)$max_price);
        }

        // Get the total count of filtered products
        return $this->db->count_all_results();
    }




public function get_filtered_products_countf($category_id, $property_typeb, $bedroom, $possession, $amenities, $min_price, $max_price) {
        // Start building the query
        $this->db->from('service_tbl');

        // Apply filters
        if ($category_id != '0') {
            $this->db->where('cat_id', $category_id);
        }

        if (!empty($property_typeb)) {
            $this->db->where_in('ptypev', $property_typeb);
        }

        if (!empty($bedroom)) {
            $this->db->where_in('duration', $bedroom);
        }

        if (!empty($possession)) {
            $this->db->where_in('possession_on', $possession);
        }

        if (!empty($amenities)) {
            $this->db->group_start(); // Open grouping for OR conditions
            foreach ($amenities as $amenity) {
                $this->db->or_where("FIND_IN_SET('$amenity', amenities) >", 0);
            }
            $this->db->group_end(); // Close grouping
        }

        if (!empty($min_price) && is_numeric($min_price)) {
            $this->db->where('eprice >=', (float)$min_price);
        }

        if (!empty($max_price) && is_numeric($max_price)) {
            $this->db->where('eprice <=', (float)$max_price);
        }

        // Get the total count of filtered products
//        return $this->db->count_all_results();
        //    $query = $this->db->get();
         return $this->db->count_all_results();
  //  $result = $query->row();

  //  return isset($result->total) ? $result->total : 0;
  
  
    }





















public function get_filtered_products_count_catnull($property_typeb, $bedroom, $possession, $amenities, $min_price, $max_price) {

    $this->db->select('COUNT(*) as total');
    $this->db->from('service_tbl');  // Replace with the actual table name
    
    // Apply filters, but without category_id
    if (!empty($property_typeb)) {
        $this->db->where_in('ptypev', $property_typeb);
    }

    if (!empty($bedroom)) {
        $this->db->where_in('duration', $bedroom);
    }

    if (!empty($possession)) {
        $this->db->where_in('possession_on', $possession);
    }

    if (!empty($amenities)) {
            $this->db->group_start(); // Open grouping for OR conditions
            foreach ($amenities as $amenity) {
                $this->db->or_where("FIND_IN_SET('$amenity', amenities) >", 0);
            }
            $this->db->group_end(); // Close grouping
        }

      if (!empty($min_price) && is_numeric($min_price)) {
        $this->db->where('eprice >=', (float)$min_price);
    }

    if (!empty($max_price) && is_numeric($max_price)) {
        $this->db->where('eprice <=', (float)$max_price);
    }
  

    // Execute the query and return the result
    $query = $this->db->get();
    $result = $query->row();

    return isset($result->total) ? $result->total : 0;
}



    
    
    
public function get_filtered_products12($category_id, $property_typeb, $bedroom, $possession, $amenities, $min_price = null, $max_price = null, $limit = null, $offset = null) {
    $this->db->select('*');
    $this->db->from('service_tbl');
    $this->db->where('status', '1');

    if (!is_null($category_id)) {
        $this->db->where('cat_id', $category_id);
    }

    if (!empty($property_typeb)) {
        $this->db->where_in('ptypev', $property_typeb);
    }

    if (!empty($bedroom)) {
        $this->db->where_in('duration', $bedroom);
    }

    if (!empty($possession)) {
        $this->db->where_in('possession_on', $possession);
    }

    if (!empty($amenities)) {
        $this->db->group_start();
        foreach ($amenities as $amenity) {
            $this->db->or_where("FIND_IN_SET('$amenity', amenities) >", 0);
        }
        $this->db->group_end();
    }

   
   
   if (!empty($min_price) && is_numeric($min_price) && !empty($max_price) && is_numeric($max_price)) {
    if ($min_price == 100000000 && $max_price == 100000000) {
        // Don't apply any filter, show all projects
    } else {
        $this->db->where('eprice >=', (float)$min_price);
        $this->db->where('eprice <=', (float)$max_price);
    }
} else {
    if (!empty($min_price) && is_numeric($min_price)) {
        $this->db->where('eprice >=', (float)$min_price);
    }

    if (!empty($max_price) && is_numeric($max_price)) {
        $this->db->where('eprice <=', (float)$max_price);
    }
}

   
   
   
   /* if (!empty(($min_price) && is_numeric($min_price))) {
        $this->db->where('eprice >=', (float)$min_price);
    }

    if (!empty(($max_price) && is_numeric($max_price))) {
        $this->db->where('eprice <=', (float)$max_price);
    }*/

    // Apply pagination if limit is set
    if (!is_null($limit)) {
        $this->db->limit($limit, $offset ?? 0);
    }

    $query = $this->db->get();
    return $query->result();
}

    
  
  
     public function get_filtered_products12catnull($property_typeb, $bedroom, $possession, $amenities, $min_price = null, $max_price = null, $limit = null, $offset = null) {
        $this->db->select('*');
        $this->db->from('service_tbl');
        $this->db->where('status', '1');
        


        // Filter by categories
        if (!empty($property_typeb)) {
            $this->db->where_in('ptypev', $property_typeb);
        }

        // Filter by brands
        if (!empty($bedroom)) {
            $this->db->where_in('duration', $bedroom);
        }
        
        if (!empty($possession)) {
            $this->db->where_in('possession_on', $possession);
        }
        
        if (!empty($amenities)) {
            $this->db->group_start(); // Open grouping for OR conditions
            foreach ($amenities as $amenity) {
                $this->db->or_where("FIND_IN_SET('$amenity', amenities) >", 0);
            }
            $this->db->group_end(); // Close grouping
        }

        
         /*if (!is_null($min_price) && !is_null($max_price)) {
            $this->db->or_where('price >=', $min_price);
            $this->db->or_where('eprice <=', $max_price);
        }*/
        
        if (!empty(($min_price) && is_numeric($min_price))) {
        $this->db->where('eprice >=', (float)$min_price);
    }

    if (!empty(($max_price) && is_numeric($max_price))) {
        $this->db->where('eprice <=', (float)$max_price);
    }

            // Apply pagination if limit is set
    if (!is_null($limit)) {
        $this->db->limit($limit, $offset ?? 0);
    }
     
        // Filter by price ranges
        /*if (!empty($prices)) {
            $price_conditions = [];
            foreach ($prices as $price_range) {
                [$min, $max] = explode('-', $price_range);
                $price_conditions[] = "(price >= $min AND price <= $max)";
            }
            $this->db->where('(' . implode(' OR ', $price_conditions) . ')');
        }*/

        $query = $this->db->get();
        return $query->result();
    //    return $this->db->get()->result();
    }
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    

	public function group_showreview($table){
		  $q=$this->db->select('*')
		  ->where('status','1')
		  ->order_by('id','desc')
		  ->get($table);
		     return $q->result();

	}
	
	
	
	
	
	
	
	
	

		public function query_showbyslugsingle($table,$where){
		  $q=$this->db->select('*')->where($where)->get($table);
		  if($q->num_rows()){
			  return $q->row();
			  } else {
			  return false;
			  }
		}

	public function top_store($table){

		 $q=$this->db->select('*')
	        ->where('topstatus','1')
	      // ->where('quick','0')
			     ->get($table);
		     return $q->result();


	}
	 

		public function featuregroup_show($table,$where,$url){
		  $q=$this->db->select('*')
		  ->where($where,$url)
		 // ->where('status','1')
	       ->where('deal','1')
		  ->get($table);
		     return $q->result();

	}
	public function featured_show($table){
		  $q=$this->db->select('*')
		//  ->where($where,$url)
		  ->where('status','1')
	       ->where('deal','1')
		  ->get($table);
		     return $q->result();

	}
		public function cashback_show($table){
		  $q=$this->db->select('*')
		//  ->where($where,$url)
		 // ->where('status','1')
	       ->where('deal','3')
		  ->get($table);
		     return $q->result();

	}
	public function hotdeal_show($table){
		  $q=$this->db->select('*')
		//  ->where($where,$url)
		  ->where('status','1')
	       ->where('deal','1')
	        ->where('daystatus','1')
		  ->get($table);
		     return $q->result();

	}
		public function hotdeal_showall($table){
		  $q=$this->db->select('*')
		//  ->where($where,$url)
		  ->where('status','1')
	      
	        ->where('daystatus','1')
		  ->get($table);
		     return $q->result();

	}
	
		public function hotdeal_showmiss($table){
		  $q=$this->db->select('*')
		//  ->where($where,$url)
		  ->where('status','1')
	       ->where('daystatus','0')
	       ->where('deal','1')
		  ->get($table);
		     return $q->result();

	}
	
	public function hotdealday_show($table){
		  $q=$this->db->select('*')
		//  ->where($where,$url)
		  ->where('status','1')
	       ->where('daystatus','1')
		  ->get($table);
		     return $q->result();

	}
	
		public function hotdeal_showmain($table){
		  $q=$this->db->select('*')
		  ->limit(20)
		  ->where('status','1')
		 ->where('deal','2')
		  ->get($table);
		     return $q->result();

	}
	

	
	
	

	public function cfeaturegroup_show($table,$where,$url){
		  $q=$this->db->select('*')
		  ->where($where,$url)
		 // ->where('status','1')
	       ->where('deal','1')
		  ->get($table);
		     return $q->result();

	}

		public function othergroup_show($table,$where,$url){
		  $q=$this->db->select('*')
		   ->where($where,$url)
		 // ->where('status','1')
	       ->where('deal','2')
		  ->get($table);
		     return $q->result();

	}

		public function cothergroup_show($table,$where,$url){
		  $q=$this->db->select('*')
		   ->where($where,$url)
		 // ->where('status','1')
	       ->where('deal','2')
		  ->get($table);
		     return $q->result();

	}
	public function limited_show($table){
		  $q=$this->db->select('*')
		  // ->where($where,$url)
		 // ->where('status','1')
	       ->where('limitedstatus','1')
		  ->get($table);
		     return $q->row();

	}

	public function trend_show($table){
		 $q=$this->db->select('*')
		  // ->where($where,$url)
		 // ->where('status','1')
	       ->where('trendstatus','1')
		  ->get($table);
		     return $q->result();

	}

	public function adver_show($table){
		 $q=$this->db->select('*')
		  // ->where($where,$url)
		 // ->where('status','1')
	       ->where('addstatus','1')
		  ->get($table);
		     return $q->result();
	}

	public function featuredcast_show($table){
			$q=$this->db->select('*')
			//->limit(15)
			 ->where('cast_id','6')
			->get($table);
			return $q->result();

	}
	public function fastivaldealcast_show($table){

			$q=$this->db->select('*')
			//->limit(15)
			 ->where('cast_id','7')
			->get($table);
			return $q->result();

	}

	

	public function p_show($table,$where,$url){
		
		
	   $q=$this->db->select('*')
	        //->where('pro_status','1')
			 ->where($where,$url)
	           ->get($table);
		     return $q->row();
            			 
	}
	public function ajaxdata_showcats($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->result();
            			 
	}



	

	
	public function get_customer($table){
		 $q=$this->db->select('*')
	       
			     ->get($table);
		     return $q->result();
	}


public function search1()
{
      $gender = $this->input->get('gender');
    $age1 = $this->input->get('age1');
 $age2 = $this->input->get('age2');
    $religion = $this->input->get('religion');

    $catid = getcatname($gender);
    $this->db->select('*');
    $this->db->from('registration');

    if ($gender=='all') {
      //$this->db->like('gender',$gender);
      //$this->db->where('gender',$catid->gender);
    }else if ($gender=='Male'){
      //$this->db->where('gender',$catid->gender);
  $this->db->where('gender',$catid->gender);
      $this->db->like('gender',$gender);
    } else{
 $this->db->like('gender',$gender);
  //$this->db->where('gender',$catid->gender);
}

    return $this->db->get()->result();

    // $query = $this->db->select('*')->from('tbl_product_detail')
    //    ->where("product_name LIKE '%$data%'")->get();
    //
    //    return $query->result();
}




public function searchhoro()
{
      $gender = $this->input->get('gender');
    $age1 = $this->input->get('age1');
 $age2 = $this->input->get('age2');
    $gotham = $this->input->get('gotham');
      $uname = $this->input->get('uname');
        $height1 = $this->input->get('height1');
          $height2 = $this->input->get('height2');

        // echo $uname; die();

    $catid = getcatname($gender,$gotham,$uname);
    $this->db->select('*');
    $this->db->from('registration');

    if ($gender=='Male'){
      //$this->db->where('gender',$catid->gender);
  $this->db->where('gender',$catid->gender);
      $this->db->like('gender',$gender);
        $this->db->where('u_name',$catid->uname);
      $this->db->like('u_name',$uname);
    } else{
 $this->db->like('gender',$gender);
  $this->db->like('u_name',$uname);

  //$this->db->where('gender',$catid->gender);
}

    return $this->db->get()->result();

    // $query = $this->db->select('*')->from('tbl_product_detail')
    //    ->where("product_name LIKE '%$data%'")->get();
    //
    //    return $query->result();
}



	public function ajaxdata_show2($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->result();
            			 
	}

	public function menu_status11($id,$update){
		
		$q=$this->db->query("update registration set status='$update' where u_email='$id'");
	}


	public function pageq_show($table){
		  $q=$this->db->select('*')
	        ->where('status','1')
	       ->where('quick','1')
			     ->get($table);
		     return $q->result();

	}
	public function cast_show1s($table){
			$q=$this->db->select('*')
			->where('status','1')
			->get($table);
			return $q->result();

	}

public function cast_show($table){
			$q=$this->db->select('*')
			//->where('status','1');
			->get($table);
			return $q->result();

	}

	public function cast_showshort($table){
			$q=$this->db->select('*')
			->limit(15)
			->get($table);
			return $q->result();

	}

	public function cast_showsort($table){
			$q=$this->db->select('*')
			->limit(15)
			->get($table);
			return $q->result();

	}

	public function castsortlist_show($table){
			$q=$this->db->select('*')
			 ->where('sstatus','1')
			->get($table);
			return $q->result();

	}
	
	 public function get_roomid1($table,$where,$id)
	{

		$q=$this->db->select('*')
		 ->where($where,$id)
			     ->get($table);
		     return $q->row();
	}

	public function block_status1($id,$update){
		$q=$this->db->query("update request set status='$update' where id='$id'");
	}

		public function shortlist_statuse1($id,$update){
		$q=$this->db->query("update registration set sstatus='$update' where id='$id'");
	}
	
	

public function groupadvertisment_show($table){
		  $q=$this->db->select('*')
	        ->where('status','1')
	       ->where('id','1')
			     ->get($table);
		     return $q->result();

	}
	public function groupadvertisment2_show($table){
		  $q=$this->db->select('*')
	        ->where('status','1')
	       ->where('id','2')
			     ->get($table);
		     return $q->result();

	}
	public function ajaxdata_show1state($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->result();
            			 
	}
	function get_search($gender= NULL,$age1=NULL,$age2=NULL,$relision=NULL) {
  $gender = $this->input->post('gender');
  $religion = $this->input->post('religion');

echo $religion;

   $this->db->like('gender', $gender);
       	$this->db->or_like('relation', $religion);






  $query = $this->db->get('registration');
  return $query->result();
}



















	public function package_show($table){
		  $q=$this->db->select('*')
	        ->where('status','1')
	       
			     ->get($table);
		     return $q->result();

	}

	public function package_showc($table){
		  $q=$this->db->select('*')
	        ->where('status','1')
	       
			     ->get($table);
		     return $q->result();

	}

	public function ajaxdata_showrooom($table,$where,$id){
		
		
	


	  $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->result();
            			 
	}

	public function ajaxdata_showrooom12($table,$where,$id){
		
		



	  $q=$this->db->select('*')
	         ->where($where,$id)
			     ->get($table);
		     return $q->row();
            			 
	}

	public function invice_show($table){
		
		$q=$this->db->select('*')
		     
		            ->get($table);
			 return $q->row();
		
	}

	public function relation_show($table){
		  $q=$this->db->select('*')
	     		 ->get($table);
		     return $q->result();

	}

	public function book_order($table){
		  $q=$this->db->select('*')
	     		 ->get($table);
		     return $q->result();

	}
	public function book_order1($table){
		  $q=$this->db->select('*')
	     		 ->get($table);
		     return $q->result();

	}

	
		public function ps_show($table){
		  $q=$this->db->select('*')
	     		 ->get($table);
		     return $q->row();

	}
	public function pac_show($table){
		  $q=$this->db->select('*')
	     		 ->get($table);
		     return $q->row();

	}
		
	public function home_about_show($table){
		$q=$this->db->select('*')
		->get($table);
		return $q->row();
	}

public function parameter_showc($table,$limit,$offset){
		  $q=$this->db->select('*')
		   	->limit($limit,$offset)
	        ->where('status','1')
	    
			     ->get($table);
		     return $q->result();

	}

	public function group_show($table){
		  $q=$this->db->select('*')
		  
		  ->get($table);
		     return $q->result();

	}

		public function group_showss($table){
		  $q=$this->db->select('*')
		  ->where('status','1')
		  ->get($table);
		     return $q->result();

	}


	public function group1_show($table){
		  $q=$this->db->select('*')
		  ->where('status','1')
		   ->where('gender','Female')
		  ->get($table);
		     return $q->result();

	}
	public function group2_show($table){
		  $q=$this->db->select('*')
		  ->where('status','1')
		  ->where('gender','Male')
		  ->get($table);
		     return $q->result();

	}
		public function group_show1($table){
		  $q=$this->db->select('*')
		    ->where('status','1')
		  ->get($table);
		     return $q->result();

	}

	


	public function show_user($table,$where,$email){

		  $q=$this->db->select('*')
		  ->where($where,$email)
		  ->get($table);
		     return $q->row();

	}
		public function ab_detail($table,$where,$url){
		
		
	   $q=$this->db->select('*')
	        ->where('status','1')
			 ->where($where,$url)
	           ->get($table);
		     return $q->row();
            			 
	}

		public function abinner_detail($table,$where,$url){
		
		
	   $q=$this->db->select('*')
	     //   ->where('status','1')
			 ->where($where,$url)
	           ->get($table);
		     return $q->row();
            			 
	}

		public function abp_detail($table,$where,$url){
		
		
	   $q=$this->db->select('*')
	        //->where('pro_status','1')
			 ->where($where,$url)
	           ->get($table);
		     return $q->row();
            			 
	}


	public function book_content($table){
		 $q=$this->db->select('*')
	         ->get($table);
		     return $q->row();

	}



















	

public function logo_show($table){
		
		
	   $q=$this->db->select('*')
	        ->where('status','1')
	          ->order_by('id','desc')
			     ->get($table);
		     return $q->row();
            			 
	}
	public function jobimage_show($table){
		
		
	   $q=$this->db->select('*')
	        ->where('status','1')
	          ->order_by('id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function competitive_detail($table){
		
		
	   $q=$this->db->select('*')
	       
	          ->order_by('id','ASC')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function acompetitive_detail($table){
		
		
	   $q=$this->db->select('*')
	      
	          ->order_by('id','ASC')
			     ->get($table);
		     return $q->result();
            			 
	}
		public function current_show($table){
		
		
	   $q=$this->db->select('*')
	        ->where('status','1')
	          ->order_by('jobpost_id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	
		public function result_detail($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	        //->where('pro_status','1')
			 ->where($where,$id)
	           ->get($table);
		     return $q->result();
            			 
	}
	

	
	public function faculty_detail($table){
		
		
	   $q=$this->db->select('*')
	       ->where('status','1')
			
	           ->get($table);
		     return $q->result();
            			 
	}
	public function contactinfo_show($table){
		
		
	   $q=$this->db->select('*')
	       ->where('status','1')
			
	           ->get($table);
		     return $q->result();
            			 
	}
	public function forany_show($table){
		
		
	   $q=$this->db->select('*')
	       ->where('status','1')
			
	           ->get($table);
		     return $q->row();
            			 
	}
		public function forwhy_show($table){
		
		
	   $q=$this->db->select('*')
	       ->where('status','1')
			
	           ->get($table);
		     return $q->row();
            			 
	}
	public function need_show($table){
		
		
	   $q=$this->db->select('*')
	       ->where('status','1')
			
	           ->get($table);
		     return $q->row();
            			 
	}
		public function offer_show($table){
		
		
	   $q=$this->db->select('*')
	       ->where('status','1')
			
	           ->get($table);
		     return $q->row();
            			 
	}

		public function course_detail($table,$where,$url){
		
		
	   $q=$this->db->select('*')
	        //->where('pro_status','1')
			 ->where($where,$url)
	           ->get($table);
		     return $q->row();
            			 
	}
	public function class_detail($table){
		$q=$this->db->select('*')
	        //->where('pro_status','1')
			
	           ->get($table);
		     return $q->result();
            			 
	}
		public function class_name($table,$where,$id){
		$q=$this->db->select('*')
	        //->where('pro_status','1')
			->where($where,$id)
	           ->get($table);
		     return $q->result();
            			 
	}

	public function addoffer_show($table){
		$q=$this->db->select('*')
	        //->where('pro_status','1')
			//->where($where,$id)
	           ->get($table);
		     return $q->result();
            			 
	}
	 public function banner_show($table){
		
		
	   $q=$this->db->select('*')
	         ->where('status','1')
			 ->order_by('id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
 public function welcome_show($table){
		
		
	   $q=$this->db->select('*')
	         ->where('status','1')
			 ->order_by('id','desc')
			     ->get($table);
		     return $q->row();
            			 
	}
	public function topperstudent_show($table){
		
		
	   $q=$this->db->select('*')
	        
			 ->order_by('id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function edugate_show($table){
		
		
	   $q=$this->db->select('*')
	         ->where('status','1')
			 ->order_by('id','desc')
			     ->get($table);
		     return $q->row();
            			 
	}
	public function menuss_show($table,$where,$url){
		
		
	   $q=$this->db->select('*')
	         ->where($where,$url)
			
			     ->get($table);
		     return $q->row();
            			 
	}
























		public function room_view_detail($table,$where,$url){
		
		
	   $q=$this->db->select('*')
	        //->where('pro_status','1')
			 ->where($where,$url)
	           ->get($table);
		     return $q->row();
            			 
	}

	public function room_eminitie_detail($table){

		 $q=$this->db->select('*')
	        //->where('pro_status','1')
			 //->where($where,$room_id)
	           ->get($table);
		     return $q->result();
	}

	public function room_imag_detail($table){

 $q=$this->db->select('*')
	        //->where('pro_status','1')
			 //->where($where,$room_id)
	           ->get($table);
		     return $q->result();



	}
	public function room_number($table){
		$q=$this->db->select('*')
	        //->where('pro_status','1')
			 //->where($where,$room_id)
	           ->get($table);
		     return $q->result();

	}
	public function travel_show($table){
		$q=$this->db->select('*')
		->get($table);
		return $q->result();
	}

	public function allroom_show($table){
$q=$this->db->select('*')
->get($table);
return $q->result();

	}
	public function allroom_eshow($table,$limit,$offset){
		$q=$this->db->select('*')
		//->where('room_eid',$id)
		->limit($limit,$offset)
		->get($table);
		return $q->result();
	}

	public function enquirycheckroom_show($table){

$q=$this->db->select('*')
		//->where('room_eid',$id)
		
		->get($table);
		return $q->result();
		
	}
	 public function search($roomtype='default')
    {
        // Use the Active Record class for safer queries.
        $this->db->select('*');
        $this->db->from('tbl_hotelroom');
        $this->db->like('room_id',$roomtype);
        

        // Execute the query.
        $query = $this->db->get();

        // Return the results.
        return $query->result_array();
    }
    public function room_detls(){

    	$q=$this->db->select('*')
		//->where('room_eid',$id)
		
		->get($table);
		return $q->row();

    }
    public function allgallery_show($table){
    	$q=$this->db->select('*')
		//->where('room_eid',$id)
		
		->get($table);
		return $q->result();

    }
     public function pemp_show($table){
		
		
	   $q=$this->db->select('*')
	         ->where('status','1')
			 ->order_by('id','desc')
			 ->get($table);
			return $q->row();
            			 
	}
	 public function hot_room_show($table){
		
		
	   $q=$this->db->select('*')
	         ->where('hot_deal','1')
			 
			 ->get($table);
			return $q->row();
            			 
	}
	public function faqm_show($table){

		$q=$this->db->select('*')
		->order_by('faq_id','desc')
		->get($table);
		return $q->result();
	}
	 public function getid_show($table,$where,$slug){
		
		
	   $q=$this->db->select('*')
	         ->where($where,$slug)
			
			     ->get($table);
		     return $q->result();
            			 
	}
	public function toppercontent_detail($table){
		$q=$this->db->select('*')
	
		->get($table);
		return $q->row();

	}
	public function topper_student($table){
		$q=$this->db->select('*')
	
		->get($table);
		return $q->result();

	}




   
	  public function category_show($table){
		
		
	   $q=$this->db->select('*')
	         ->where('cstatus','1')
			 ->order_by('cat_name','asc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function menu_show($table){
		
		
	   $q=$this->db->select('*')
	         ->where('status','1')
			 //->order_by('cat_name','asc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function featured_product($table,$limit,$offset){
		
		
	   $q=$this->db->select('*')
	        ->where('f_status','1')
			 ->limit($limit,$offset)
	          //->order_by('id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function featured_product_num_rows($table){
		
		
	   $q=$this->db->select('*')
	        ->where('f_status','1')
	          //->order_by('id','desc')
			     ->get($table);
		     return $q->num_rows();
            			 
	}
	
	
	public function product_single_show($table,$where){
		
		
	   $q=$this->db->select('*')
	        ->where('status','1')
			->where('pro_url',$where)
	          
			     ->get($table);
		     return $q->row();
            			 
	}
	public function product_singlec_show($table,$where){
		
		
	   $q=$this->db->select('*')
	        ->where('status','1')
			->where('cat_url',$where)
	          
			     ->get($table);
		     return $q->result();
            			 
	}
	
	 public function video_show($table){
		
		
	   $q=$this->db->select('*')
	         ->where('status','1')
			 ->order_by('id','desc')
			 ->get($table);
			return $q->row();
            			 
	}
	public function product_show_category($table,$cat_url){
		
		
	   $q=$this->db->select('*')
	        ->where('status','1')
			->where('cat_url',$cat_url)
	          ->order_by('id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function about_show($table){
		
		
	   $q=$this->db->select('*')
	        ->where('status','1')
	          ->order_by('id','desc')
			     ->get($table);
		     return $q->row();
            			 
	}
	public function serach_product_show($table,$where,$match){
		
		
	   $q=$this->db->select('*')
	        ->where('status','1')
			 ->where($where,$match)
	          ->order_by('id','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	//public function serach_product_show_cat($table,$where,$match){
		
		
	  // $q=$this->db->select('*')
	        //->where('status','1')
			 //->where($where,$match)
	         // ->order_by('id','desc')
			    // ->get($table);
		     //return $q->result();
            			 
	//}
	public function testimonial_show($table){
		
		
	   $q=$this->db->select('*')
	        ->where('tstatus','1')
			 //->where($where,$match)
	          ->order_by('tid','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	


	public function event_view_show($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	        ->where('status','1')
			 ->where($where,$id)
	          
			     ->get($table);
		     return $q->row();
            			 
	}
	public function gallery_show($table){
		
		
	   $q=$this->db->select('*')
	        ->where('gstatus','1')
			 //->where($where,$match)
	          ->order_by('gid','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function page1_show($table){
		
		
	   $q=$this->db->select('*')
	        ->where('pstatus','1')
			 //->where($where,$match)
	          ->order_by('pid','desc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function rate_show($table){
		
		
	   $q=$this->db->select('*')
	        ->where('rstatus','1')
			 //->where($where,$match)
	          ->order_by('rid','Asc')
			     ->get($table);
		     return $q->result();
            			 
	}
	public function category_show_pages($table,$where,$url){
		
		
	   $q=$this->db->select('*')
	        ->where('cstatus','1')
			 ->where($where,$url)
	          ->order_by('cid','Asc')
			     ->get($table);
		     return $q->row();
            			 
	}
	public function menu_show_detail($table,$where,$url){
		
		
	   $q=$this->db->select('*')
	        ->where('status','1')
			 ->where($where,$url)
	           ->get($table);
		     return $q->row();
            			 
	}
	public function category_show_detail($table,$where,$url,$where1,$url1){
		
		
	   $q=$this->db->select('*')
	        ->where('cstatus','1')
			 ->where($where,$url)
			 ->where($where1,$url1)
	           ->get($table);
		     return $q->row();
            			 
	}
	
	public function product_show_detail($table,$where,$id,$start_from,$num_rec_per_page){
		
		
	   $q=$this->db->select('*')
	        ->where('pro_status','1')
			 ->where($where,$id)
			   ->limit($num_rec_per_page,$start_from)
	           ->get($table);
		     return $q->result();
            			 
	}
	public function product_num_rows($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	        ->where('pro_status','1')
			 ->where($where,$id)
			  
	           ->get($table);
		     return $q->num_rows();
            			 
	}
	public function product_show_detail_cat($table,$where,$id,$where1,$id1,$start_from,$num_rec_per_page){
		
		
	   $q=$this->db->select('*')
	        //->where('pro_status','1')
			 ->where($where,$id)
			 ->where($where1,$id1)
			 ->limit($num_rec_per_page,$start_from)
	           ->get($table);
		     return $q->result();
            			 
	}
	public function num_rows_cat($table,$where,$id){
		
		
	   $q=$this->db->select('*')
	        //->where('pro_status','1')
			 ->where($where,$id)
			 
	           ->get($table);
		     return $q->num_rows();
            			 
	}
	public function subcategory_show_detail($table,$sub_url,$sub,$menu_id,$id,$cat_id,$cid){
		
		
	   $q=$this->db->select('*')
	        //->where('sub_status','1')
			 ->where($sub_url,$sub)
			 ->where($menu_id,$id)
			 ->where($cat_id,$cid)
	           ->get($table);
		     return $q->row();
            			 
	}
	public function product_show_detail_subcat($table,$menu_id,$mid,$cat_id,$cid,$sub_id,$sid,$start_from,$num_rec_per_page){
		
		
	   $q=$this->db->select('*')
	        //->where('pro_status','1')
			 ->where($menu_id,$mid)
			 ->where($cat_id,$cid)
			 ->where($sub_id,$sid)
			  ->limit($num_rec_per_page,$start_from)
	           ->get($table);
		     return $q->result();
            			 
	}
	
	public function product_view_detail($table,$where,$url){
		
		
	   $q=$this->db->select('*')
	        //->where('pro_status','1')
			 ->where($where,$url)
	           ->get($table);
		     return $q->row();
            			 
	}
	public function pincode_show($table,$where,$match){
		//print_r($array);
		$q=$this->db->select('*')
		           ->where($where,$match)
		           //->where('pro_deli_pin',$pin)
		            ->get($table);
			 return $q->result();
		
	}
}
?>