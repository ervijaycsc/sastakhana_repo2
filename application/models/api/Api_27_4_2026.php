<?php

class Api extends CI_Model
{

    public function check_record($table, $array)
    {

        $q = $this->db->where($array)->get($table);

        if ($q->num_rows()) {
            return true;
        } else {
            return false;
        }
    }

    public function insert_record($table, $array)
    {

        $this->db->insert($table,$array);
        return $this->db->insert_id();
    }

    public function get_single_record($table, $where,$select="*")
    {
        $this->db->select($select);
        $this->db->where($where);
        return $this->db->get($table)->row_array();
    }

    public function get_last_record($table, $where)
    {

        $this->db->select('*');
        $this->db->from($table);
        $this->db->where($where);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();
        $otp_data = $query->row();
        return $otp_data;
    }

    public function get_property_list($category_id, $location,$page,$userId)
    {
        $limit = 50;
        $offset = ($page - 1) * $limit;

        $this->db->select('S.id,S.title,S.image,S.location,S.conbine_price,S.by_property,S.duration2,S.duration,SQ.cast_cat_name,CT.cast_cat_name AS city_name');
        $this->db->from('service_tbl S');
        $this->db->join('sq_cat_tbl SQ', 'SQ.ids = S.help_support', 'inner');
        $this->db->join('city_cat_tbl CT', 'CT.id = S.city', 'inner');
        if($category_id!=''){
            $this->db->where('S.cat_id',$category_id);
        }
        if($location!=''){
            //$this->db->where("LOWER(S.location) LIKE", "%" . strtolower($location) . "%", false);
            $this->db->like('LOWER(S.location)', strtolower($location), 'both');
        }

        if($userId!=''){
            $this->db->where('S.by_property',$userId);
        }

        $this->db->where('S.status',1);
        $this->db->order_by('S.id','desc');

        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        $data = $query->result();
        //echo $this->db->last_query();die;
        return $data;
    }

    public function count_property_list($category_id, $location,$userId)
    {
        

        $this->db->select('COUNT(*) as total');
        $this->db->from('service_tbl S');
        $this->db->join('sq_cat_tbl SQ', 'SQ.ids = S.help_support', 'inner');
        $this->db->join('city_cat_tbl CT', 'CT.id = S.city', 'inner');
        if($category_id!=''){
            $this->db->where('S.cat_id',$category_id);
        }
        if($location!=''){
            //$this->db->where("LOWER(S.location) LIKE", "%" . strtolower($location) . "%", false);
            $this->db->like('LOWER(S.location)', strtolower($location), 'both');
        }

        if($userId!=''){
            $this->db->where('S.by_property',$userId);
        }

        $this->db->where('S.status',1);
        $query = $this->db->get();
        $row = $query->row();
        return $row->total;
    }

    public function get_property_detail($projectId)
    {
        
        $this->db->select('S.*,
        REGEXP_REPLACE(S.short_title, "<[^>]*>", "") AS short_title_no_tag,
        REGEXP_REPLACE(S.description, "<[^>]*>", "") AS description_no_tag,
        REGEXP_REPLACE(S.inclusion, "<[^>]*>", "") AS inclusion_no_tag,
        REGEXP_REPLACE(S.exclusion, "<[^>]*>", "") AS exclusion_no_tag,
        SQ.cast_cat_name,
        CT.cast_cat_name AS city_name,
        CAT.cast_cat_name AS project_details,
        ptype.cast_cat_name AS project_type,
        pstatus.cast_cat_name AS project_status,
        po.cast_cat_name AS possession_on_name,
        cf.cast_cat_name AS configuration_name
        ');
        $this->db->from('service_tbl S');
        $this->db->join('sq_cat_tbl SQ', 'SQ.ids = S.help_support', 'inner');
        $this->db->join('city_cat_tbl CT', 'CT.id = S.city', 'inner');
        $this->db->join('pd_cat_tbl CAT', 'CAT.id = S.project_detail_', 'inner');
        $this->db->join('ptype_cat_tbl ptype', 'ptype.id = S.ptypev', 'inner');
        $this->db->join('pstatus_cat_tbl pstatus', 'pstatus.id = S.accomdation', 'inner');
        $this->db->join('po_cat_tbl po', 'po.id = S.possession_on', 'inner');
        $this->db->join('cf_cat_tbl cf', 'cf.id = S.configuration', 'inner');
        $this->db->where('S.status',1);
        $this->db->where('S.id',$projectId);
        $query = $this->db->get();
        $data = $query->row();
        return $data;
    }

    public function get_amenities($ids)
    {   
        $query = $this->db->query("SELECT title FROM vendor_tbl WHERE FIND_IN_SET(id,'$ids')");
        $result = $query->result();
        return $result;
    }

    public function get_result_record($select,$table, $where)
    {
        $this->db->select($select);
        $this->db->where($where);
        return $this->db->get($table)->result();
    }

    public function get_payment($id)
    {
        $this->db->select('AT.*,
        ut_cat.cast_cat_name AS unit_type,
        pp_cat.cast_cat_name AS size_sqft,
        pp2_cat.cast_cat_name AS price_sqft
        ');
        $this->db->from('accom_tbl AS AT');
        $this->db->join('ut_cat_tbl ut_cat', 'ut_cat.id = AT.title', 'inner');
        $this->db->join('pp_cat_tbl pp_cat', 'pp_cat.id = AT.location', 'inner');
        $this->db->join('pp2_cat_tbl pp2_cat', 'pp2_cat.id = AT.roomcategory', 'inner');
        $this->db->where('AT.package_id',$id);
        return $this->db->get()->result();
    }

    public function get_floor_plan($id)
    {
        $this->db->select('DW.*,
        ut_cat.cast_cat_name AS unit_type,
        sq_cat.cast_cat_name AS size
        ');
        $this->db->from('day_wise AS DW');
        $this->db->join('ut_cat_tbl ut_cat', 'ut_cat.id = DW.bhksmart', 'inner');
        $this->db->join('sq_cat_tbl sq_cat', 'sq_cat.ids = DW.buildup', 'inner');
        $this->db->where('DW.package_id',$id);
        return $this->db->get()->result();
    }

    public function get_trending_projects(){
        $this->db->select('S.id,S.title,S.image,S.location,S.conbine_price,S.by_property,S.duration2,S.duration,SQ.cast_cat_name,CT.cast_cat_name AS city_name');
        $this->db->from('service_tbl S');
        $this->db->join('sq_cat_tbl SQ', 'SQ.ids = S.help_support', 'inner');
        $this->db->join('city_cat_tbl CT', 'CT.id = S.city', 'inner');
        $this->db->where('S.status',1);
        $this->db->order_by('S.id','desc');
        $this->db->limit('10');
        $query = $this->db->get();
        $data = $query->result();
        return $data;
    }

    public function delete_record($table, $where)
    {

        $this->db->where($where);
        return $this->db->delete($table);
    }

    public function get_blog_list($page)
    {
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $this->db->select('B.*,BC.cast_cat_name AS blog_category_name');
        $this->db->from('blog_tbl B');
        $this->db->join('blog_cat_tbl BC', 'BC.id = B.blog_cat', 'inner');
        $this->db->where('B.status',1);
        $this->db->order_by('B.id','desc');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        $data = $query->result();
        //echo $this->db->last_query();die;
        return $data;
    }

    public function count_blog_list()
    {
        
        $this->db->select('COUNT(*) as total');
        $this->db->from('blog_tbl B');
        $this->db->join('blog_cat_tbl BC', 'BC.id = B.blog_cat', 'inner');
        $this->db->where('B.status',1);
        $query = $this->db->get();
        $row = $query->row();
        return $row->total;
    }

    public function get_details($blogId)
    {
       
        $this->db->select('B.*,BC.cast_cat_name AS blog_category_name,GROUP_CONCAT(C.cast_cat_name ORDER BY C.cast_cat_name SEPARATOR ", ") as category_names');
        $this->db->from('blog_tbl B');
        $this->db->join('blog_cat_tbl BC', 'BC.id = B.blog_cat', 'inner');
        $this->db->join("blog_cattag_tbl C", "FIND_IN_SET(C.id, B.blog_cattag)", "left");
        $this->db->where('B.status',1);
        $this->db->where('B.id',$blogId);
        //$this->db->order_by('B.id','desc');
        $query = $this->db->get();
        $data = $query->row();
        //echo $this->db->last_query();die;
        return $data;
    }
    
    public function update_record($table,$where,$array){
        return $this->db->where($where)->update($table,$array);
    }
    
    public function get_similar_projects($subcat_id)
    {
        
        $this->db->select('S.id,S.title,S.image,S.location,S.conbine_price,S.by_property,S.duration2,S.duration,SQ.cast_cat_name,CT.cast_cat_name AS city_name');
        $this->db->from('service_tbl S');
        $this->db->join('sq_cat_tbl SQ', 'SQ.ids = S.help_support', 'inner');
        $this->db->join('city_cat_tbl CT', 'CT.id = S.city', 'inner');
        
        $this->db->where('S.subcat_id',$subcat_id);
        

        // if($userId!=''){
        //     $this->db->where('S.by_property',$userId);
        // }

        $this->db->where('S.status',1);
        $this->db->order_by('S.id','desc');

        $this->db->limit(4);
        $query = $this->db->get();
        $data = $query->result();
        //echo $this->db->last_query();die;
        return $data;
    }
    
    public function get_user_favorite_projects($userId)
    {
        
        $this->db->select('S.id,S.title,S.image,S.location,S.conbine_price,S.by_property,S.duration2,S.duration,SQ.cast_cat_name,CT.cast_cat_name AS city_name');
        $this->db->from('service_tbl S');
        $this->db->join('favorite_properity FP', 'FP.projectId = S.id', 'inner');
        $this->db->join('sq_cat_tbl SQ', 'SQ.ids = S.help_support', 'inner');
        $this->db->join('city_cat_tbl CT', 'CT.id = S.city', 'inner');
        
        //$this->db->where('S.subcat_id',$subcat_id);
        $this->db->where('FP.userId',$userId);

        // if($userId!=''){
        //     $this->db->where('S.by_property',$userId);
        // }

        $this->db->where('S.status',1);
        $this->db->order_by('S.id','desc');

        //$this->db->limit(4);
        $query = $this->db->get();
        $data = $query->result();
        //echo $this->db->last_query();die;
        return $data;
    }
    
    public function get_upcoming_project()
    {
        
        $this->db->select('S.id,S.title,S.image,S.location,S.conbine_price,S.by_property,S.duration2,S.duration,CC.cast_cat_name AS category_name,CT.cast_cat_name AS city_name,PT.cast_cat_name AS property_type,PD.cast_cat_name AS project_details');
        $this->db->from('service_tbl S');
        $this->db->join('cast_cat_tbl CC', 'CC.id = S.cat_id', 'inner');
        $this->db->join('city_cat_tbl CT', 'CT.id = S.city', 'inner');
        $this->db->join('ptype_cat_tbl PT', 'PT.id = S.ptypev', 'inner');
        $this->db->join('pd_cat_tbl PD', 'PD.id = S.project_detail_', 'inner');
        
        $this->db->where('S.status',1);
        $this->db->where('S.coming',1);
        $this->db->order_by('S.id','desc');
        $query = $this->db->get();
        $data = $query->result();
        return $data;
    }
    
    public function get_property_list_by_city_id($city_id,$property_typeb,$bedroom,$possession,$min_price,$max_price,$amenities,$page)
    {
        $limit = 50;
        $offset = ($page - 1) * $limit;

        $this->db->select('S.id,S.title,S.image,S.location,S.conbine_price,S.by_property,S.duration2,S.duration,SQ.cast_cat_name,CT.cast_cat_name AS city_name');
        $this->db->from('service_tbl S');
        $this->db->join('sq_cat_tbl SQ', 'SQ.ids = S.help_support', 'inner');
        $this->db->join('city_cat_tbl CT', 'CT.id = S.city', 'inner');
        $this->db->where('S.city',$city_id);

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

        
         if ($min_price!='' && $max_price!='') {
            $this->db->or_where('price >=', $min_price);
            $this->db->or_where('eprice <=', $max_price);
        }
        
        $this->db->where('S.status',1);
        $this->db->order_by('S.id','desc');

        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        $data = $query->result();
        //echo $this->db->last_query();die;
        return $data;
    }

    public function count_property_list_by_city_id($city_id,$property_typeb,$bedroom,$possession,$min_price,$max_price,$amenities)
    {
        

        $this->db->select('COUNT(*) as total');
        $this->db->from('service_tbl S');
        $this->db->join('sq_cat_tbl SQ', 'SQ.ids = S.help_support', 'inner');
        $this->db->join('city_cat_tbl CT', 'CT.id = S.city', 'inner');
        $this->db->where('S.city',$city_id);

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

        
        if ($min_price!='' && $max_price!='') {
            $this->db->or_where('price >=', $min_price);
            $this->db->or_where('eprice <=', $max_price);
        }
        
        $this->db->where('S.status',1);
        $query = $this->db->get();
        $row = $query->row();
        return $row->total;
    }


    public function get_list_of_project_by_curated_collections_id($collections_id,$property_typeb,$bedroom,$possession,$min_price,$max_price,$amenities,$page)
    {
        $limit = 50;
        $offset = ($page - 1) * $limit;

        $this->db->select('S.id,S.title,S.image,S.location,S.conbine_price,S.by_property,S.duration2,S.duration,SQ.cast_cat_name,CT.cast_cat_name AS city_name');
        $this->db->from('service_tbl S');
        $this->db->join('sq_cat_tbl SQ', 'SQ.ids = S.help_support', 'inner');
        $this->db->join('city_cat_tbl CT', 'CT.id = S.city', 'inner');
        $this->db->where('S.accomdation',$collections_id);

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

        
         if ($min_price!='' && $max_price!='') {
            $this->db->or_where('price >=', $min_price);
            $this->db->or_where('eprice <=', $max_price);
        }
        
        $this->db->where('S.status',1);
        $this->db->order_by('S.id','desc');

        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        $data = $query->result();
        //echo $this->db->last_query();die;
        return $data;
    }

    public function count_list_of_project_by_curated_collections_id($collections_id,$property_typeb,$bedroom,$possession,$min_price,$max_price,$amenities)
    {
        

        $this->db->select('COUNT(*) as total');
        $this->db->from('service_tbl S');
        $this->db->join('sq_cat_tbl SQ', 'SQ.ids = S.help_support', 'inner');
        $this->db->join('city_cat_tbl CT', 'CT.id = S.city', 'inner');
        $this->db->where('S.accomdation',$collections_id);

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

        
        if ($min_price!='' && $max_price!='') {
            $this->db->or_where('price >=', $min_price);
            $this->db->or_where('eprice <=', $max_price);
        }
        
        $this->db->where('S.status',1);
        $query = $this->db->get();
        $row = $query->row();
        return $row->total;
    }
    
    public function delete_user_favorite_projects($where){

        $this->db->where($where);
        return $this->db->delete('favorite_properity');

    }

    public function get_single_record_byId($id)
    {
        $this->db->select("U.id,U.f_name,U.address,U.mobile,U.email,U.image,U.agent,U.active,U.contactPerson,U.fssai_doc,U.merchant_identity,U.pan_card,U.other_doc,S.name as state_name,C.name as city_name");
        $this->db->from("tbl_user AS U");
        $this->db->join("states AS S","U.state=S.id","inner");
        $this->db->join("cities AS C","U.city=C.id","inner");
        $this->db->where("U.id",$id);
        return $this->db->get()->row_array();
    }

    public function get_single_item($id)
    {
        $this->db->select("I.*,BC.name AS category_name");
        $this->db->from("items AS I");
        $this->db->join("business_category AS BC","BC.id=I.category","inner");
        $this->db->where("I.id",$id);
        return $this->db->get()->row_array();
    }

    public function get_items_list($merchentId,$superDiscount,$page)
    {
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $this->db->select("I.*,BC.name AS category_name");
        $this->db->from("items AS I");
        $this->db->join("business_category AS BC","BC.id=I.category","inner");
        //$this->db->where("I.id",$id);
        $this->db->where('I.status',1);
        $this->db->where('I.user_id',$merchentId);

        if($superDiscount!=''){
            $this->db->where('I.superDiscount',$superDiscount);
        }

        $this->db->order_by('I.id','desc');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        $data = $query->result_array();
        //echo $this->db->last_query();die;
        return $data;
    }

    public function count_items_list($merchentId,$superDiscount)
    {
        
        $this->db->select('COUNT(*) as total');
        $this->db->from("items AS I");
        $this->db->join("business_category AS BC","BC.id=I.category","inner");
        //$this->db->where("I.id",$id);
        $this->db->where('I.status',1);
        $this->db->where('I.user_id',$merchentId);
        if($superDiscount!=''){
            $this->db->where('I.superDiscount',$superDiscount);
        }
        $query = $this->db->get();
        $row = $query->row_array();
        return $row['total'];
    }

    public function get_review_list($merchentId,$page,$agent)
    {
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $this->db->select("R.*,U.f_name AS customer_name,U.image");
        $this->db->from("review_tbl AS R");
        $this->db->join("tbl_user AS U","U.id=R.user_id","inner");
        $this->db->where('R.status',1);
        //$this->db->where('R.merchant_id',$merchentId);
        if($agent =='2'){
            $this->db->where('R.merchant_id',$merchant_id);
            
        }
        $this->db->order_by('R.id','desc');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        $data = $query->result_array();
        //echo $this->db->last_query();die;
        return $data;
    }

    public function count_review_list($merchentId,$agent)
    {
        
        $this->db->select('COUNT(*) as total');
        $this->db->from("review_tbl AS R");
        $this->db->join("tbl_user AS U","U.id=R.user_id","inner");
        $this->db->where('R.status',1);
        //$this->db->where('R.merchant_id',$merchentId);
        if($agent =='2'){
            $this->db->where('R.merchant_id',$merchant_id);
            
        }
        
        $query = $this->db->get();
        $row = $query->row_array();
        return $row['total'];
    }

    public function get_admin_details($id)
    {
        $this->db->select("U.id,U.f_name,U.address,U.mobile,U.email,U.image");
        $this->db->from("tbl_user AS U");
        $this->db->where("U.id",$id);
        return $this->db->get()->row_array();
    }
    public function get_user_details($id)
    {
        $this->db->select("U.id,U.f_name,U.address,U.mobile,U.email,U.image");
        $this->db->from("tbl_user AS U");
        $this->db->where("U.id",$id);
        return $this->db->get()->row_array();
    }

    // public function getSupperDiscountItemsList($superDiscount,$page)
    // {
        
        
    //     $this->db->select('u.id as merchant_id, u.f_name AS merchant_name,
    //                i.id as item_id, i.itemName, i.price,
    //                i.superDiscountPrice,i.numberOfItme');
    //     $this->db->from('tbl_user u');
    //     $this->db->join(
    //         '(SELECT items.user_id, MAX(items.id) AS latest_item_id
    //         FROM items
    //         WHERE items.superDiscount = 1
    //         GROUP BY items.user_id) AS x',
    //         'x.user_id = u.id',
    //         'INNER'
    //     );
    //     $this->db->join(
    //         'items i',
    //         'i.id = x.latest_item_id',
    //         'INNER'
    //     );
    //     $this->db->where('i.ItemStatue',1);
    //     $this->db->order_by('i.id', 'DESC');
    //     $this->db->limit(6);

    //     $query = $this->db->get();
    //     $result = $query->result_array();
    //     return $result;

    // }

    // public function getSupperDiscountItemsList($superDiscount, $page, $lat, $lng, $distance = 5)
    // {
    //     $this->db->select("
    //         u.id as merchant_id, 
    //         u.f_name AS merchant_name,
    //         u.lats, u.longs,
    //         i.id as item_id, 
    //         i.itemName, 
    //         i.price,
    //         i.sale_price,
    //         i.discount,
    //         i.superDiscountPrice,
    //         i.superDiscount,
    //         i.numberOfItme,

    //         (6371 * acos(
    //             cos(radians($lat)) 
    //             * cos(radians(u.lats)) 
    //             * cos(radians(u.longs) - radians($lng)) 
    //             + sin(radians($lat)) 
    //             * sin(radians(u.lats))
    //         )) AS distance
    //     ");

    //     $this->db->from('tbl_user u');

    //     $this->db->join(
    //         '(SELECT items.user_id, MAX(items.id) AS latest_item_id
    //         FROM items
    //         WHERE items.superDiscount = 1
    //         GROUP BY items.user_id) AS x',
    //         'x.user_id = u.id',
    //         'INNER'
    //     );

    //     $this->db->join('items i', 'i.id = x.latest_item_id', 'INNER');

    //     $this->db->where('i.ItemStatue', 1);

    //     // 🔥 Distance filter
    //     $this->db->having("distance <=", $distance);

    //     // Optional: sort by nearest first
    //     $this->db->order_by('distance', 'ASC');

    //     $this->db->limit(6);

    //     $query = $this->db->get();
    //     return $query->result_array();
    // }

    public function getSupperDiscountItemsList($superDiscount, $page, $lat, $lng, $distance = 5, $price = null, $pickupTimeFrom = null)
    {
        $this->db->select("
            u.id as merchant_id, 
            u.f_name AS merchant_name,
            u.lats, u.longs,
            i.id as item_id, 
            i.itemName, 
            i.price,
            i.sale_price,
            i.discount,
            i.superDiscountPrice,
            i.superDiscount,
            i.numberOfItme,
            (6371 * acos(
                cos(radians($lat)) 
                * cos(radians(u.lats)) 
                * cos(radians(u.longs) - radians($lng)) 
                + sin(radians($lat)) 
                * sin(radians(u.lats))
            )) AS distance
        ");

        

            

        $this->db->from('tbl_user u');

        $this->db->join(
            '(SELECT items.user_id, MAX(items.id) AS latest_item_id
            FROM items
            WHERE items.superDiscount = 1
            GROUP BY items.user_id) AS x',
            'x.user_id = u.id',
            'INNER'
        );

        $this->db->join('items i', 'i.id = x.latest_item_id', 'INNER');

        $this->db->where('i.ItemStatue', 1);

        // ✅ Optional price filter
        if (!empty($price)) {
            $this->db->where('i.price <=', $price);
        }

        // ✅ Optional pickup time filter
        if (!empty($pickupTimeFrom)) {
            $this->db->where('i.pickupTimeFrom >=', $pickupTimeFrom);
        }

        // 🔥 Distance filter
        // $this->db->having("distance <=", $distance);

       // $this->db->order_by('distance', 'ASC');
        $this->db->order_by('i.id', 'DESC');

        $this->db->limit(6);

        $query = $this->db->get();
        return $query->result_array();
    }

    // public function getHomeItemsList($page,$lat,$lng,$distance,$price,$pickupTimeFrom)
    // {

    //     $limit = 10;
    //     $offset = ($page - 1) * $limit;
        

    //     $this->db->select('u.id as merchant_id, u.f_name AS merchant_name,
    //                i.id as item_id, i.itemName, i.price,
    //                i.superDiscountPrice,i.numberOfItme');
    //     $this->db->from('tbl_user u');
    //     $this->db->join(
    //         '(SELECT items.user_id, MAX(items.id) AS latest_item_id
    //         FROM items
    //         WHERE items.superDiscount = 0
    //         GROUP BY items.user_id) AS x',
    //         'x.user_id = u.id',
    //         'INNER'
    //     );
    //     $this->db->join(
    //         'items i',
    //         'i.id = x.latest_item_id',
    //         'INNER'
    //     );
    //     $this->db->where('i.ItemStatue',1);
    //     $this->db->order_by('i.id', 'DESC');
    //     $this->db->limit($limit, $offset);

    //     $query = $this->db->get();
    //     $result = $query->result_array();
    //     return $result;

    // }

    public function getHomeItemsList($page,$lat,$lng,$distance,$price,$pickupTimeFrom)
    {

        $limit = 10;
        $offset = ($page - 1) * $limit;
        

        $this->db->select("
            u.id as merchant_id, 
            u.f_name AS merchant_name,
            u.lats, u.longs,
            i.id as item_id, 
            i.itemName, 
            i.price,
            i.sale_price,
            i.discount,
            i.superDiscountPrice,
            i.superDiscount,
            i.numberOfItme,
            (6371 * acos(
                cos(radians($lat)) 
                * cos(radians(u.lats)) 
                * cos(radians(u.longs) - radians($lng)) 
                + sin(radians($lat)) 
                * sin(radians(u.lats))
            )) AS distance
        ");

        

            

        $this->db->from('tbl_user u');

        $this->db->join(
            '(SELECT items.user_id, MAX(items.id) AS latest_item_id
            FROM items
            WHERE items.superDiscount = 0
            GROUP BY items.user_id) AS x',
            'x.user_id = u.id',
            'INNER'
        );

        $this->db->join('items i', 'i.id = x.latest_item_id', 'INNER');

        $this->db->where('i.ItemStatue', 1);

        // ✅ Optional price filter
        if (!empty($price)) {
            $this->db->where('i.price <=', $price);
        }

        // ✅ Optional pickup time filter
        if (!empty($pickupTimeFrom)) {
            $this->db->where('i.pickupTimeFrom >=', $pickupTimeFrom);
        }

        // 🔥 Distance filter
        //$this->db->having("distance <=", $distance);

        //$this->db->order_by('distance', 'ASC');
        $this->db->order_by('i.id', 'DESC');

        $this->db->limit($limit, $offset);

        $query = $this->db->get();
        return $query->result_array();

    }

    // public function count_HomeItemsList($lat,$lng,$distance,$price,$pickupTimeFrom)
    // {
        
        
        
    //     $total_rows = $this->db->count_all_results('(
    //         SELECT user_id
    //         FROM items
    //         WHERE superDiscount = 0
    //         GROUP BY user_id
    //     ) t', FALSE);

    //     return $total_rows;
    // }

    public function count_HomeItemsList($lat, $lng, $distance, $price = null, $pickupTimeFrom = null)
    {
        $this->db->select("
            COUNT(DISTINCT u.id) as total,
             (6371 * acos(
                cos(radians($lat)) 
                * cos(radians(u.lats)) 
                * cos(radians(u.longs) - radians($lng)) 
                + sin(radians($lat)) 
                * sin(radians(u.lats))
            )) AS distance
        ");

       

           

        $this->db->from('tbl_user u');

        $this->db->join(
            '(SELECT items.user_id, MAX(items.id) AS latest_item_id
            FROM items
            WHERE items.superDiscount = 0
            GROUP BY items.user_id) AS x',
            'x.user_id = u.id',
            'INNER'
        );

        $this->db->join('items i', 'i.id = x.latest_item_id', 'INNER');

        $this->db->where('i.ItemStatue', 1);

        // ✅ Optional price filter
        if (!empty($price)) {
            $this->db->where('i.price <=', $price);
        }

        // ✅ Optional pickup time filter
        if (!empty($pickupTimeFrom)) {
            $this->db->where('i.pickupTimeFrom >=', $pickupTimeFrom);
        }

        // 🔥 Distance filter
        $this->db->having("distance <=", $distance);

        $query = $this->db->get();
        $row = $query->row_array();

        return $row['total'] ?? 0;
    }
    
    public function get_cart_item($id)
    {
        $this->db->select("C.*,I.itemName,I.ItemStatue,I.itemDescription,I.price,I.sale_price,I.discount,I.superDiscountPrice,I.superDiscount,I.items_weight");
        $this->db->from("add_to_cart AS C");
        $this->db->join("items AS I","I.id=C.items_id","inner");
        $this->db->where("C.user_id",$id);
        $this->db->where("I.ItemStatue",'1');
        return $this->db->get()->result_array(); 
    }

    public function generate_order_id()
    {
        //$query = $this->db->query('CALL SP_Generate_OrderId()'); 
        $query = $this->db->query('CALL SP_Generate_OrderId_New()');
        $res   = $query->result();

        $query->free_result();                  // clear CI result
        $this->db->conn_id->next_result();      // clear MySQLi buffer

        return $res[0]->Order_Id;
    }

    public function get_order_history($user_id,$page,$order_status)
    {
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $this->db->select("OD.*,U.f_name AS customer_name,U.image");
        $this->db->from("user_order_details AS OD");
        $this->db->join("tbl_user AS U","U.id=OD.merchant_id","inner");
        $this->db->where('OD.user_id',$user_id);
        $this->db->where_in('OD.order_status', $order_status);
        $this->db->order_by('OD.id','desc');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        $data = $query->result_array();
        //echo $this->db->last_query();die;
        return $data;
    }

    public function count_order_history($user_id,$order_status)
    {
        
        $this->db->select('COUNT(*) as total');
        $this->db->from("user_order_details AS OD");
        $this->db->join("tbl_user AS U","U.id=OD.merchant_id","inner");
        $this->db->where('OD.user_id',$user_id);
        $this->db->where_in('OD.order_status', $order_status);
        
        $query = $this->db->get();
        $row = $query->row_array();
        return $row['total'];
    }

    public function get_result_record_arr($select,$table, $where)
    {
        $this->db->select($select);
        $this->db->where($where);
        return $this->db->get($table)->result_array();
    }

    public function get_merchant_order($merchant_id,$page,$order_status,$agent)
    {
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $this->db->select("OD.*,U.f_name AS customer_name,U.image");
        $this->db->from("user_order_details AS OD");
        $this->db->join("tbl_user AS U","U.id=OD.merchant_id","inner");
        if($agent =='2'){
            $this->db->where('OD.merchant_id',$merchant_id);
            
        }
        
        $this->db->where_in('OD.order_status', $order_status);
        $this->db->order_by('OD.id','desc');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        $data = $query->result_array();
        //echo $this->db->last_query();die;
        return $data;
    }

    public function count_merchant_order($merchant_id,$order_status,$agent)
    {
        
        $this->db->select('COUNT(*) as total');
        $this->db->from("user_order_details AS OD");
        $this->db->join("tbl_user AS U","U.id=OD.merchant_id","inner");
         if($agent =='2'){
            $this->db->where('OD.merchant_id',$merchant_id);
            
        }
        $this->db->where_in('OD.order_status', $order_status);
        
        $query = $this->db->get();
        $row = $query->row_array();
        return $row['total'];
    }

    public function get_today_sale($id='',$agent='')
    {
        
        $this->db->select_sum('payment');
        $this->db->where('DATE(order_date)', date('Y-m-d'));
        if($agent =='2'){
            $this->db->where('merchant_id',$id);
            
        }
        $this->db->where('order_status',3);
        $query = $this->db->get('user_order_details');
        $row = $query->row();
        $total_sale = ($row->payment !== null) ? $row->payment : 0;
        return $total_sale;
    }

    public function get_campaign_list($merchentId,$page)
    {
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $this->db->select("*");
        $this->db->from("campaign");
        $this->db->where('user_id',$merchentId);

        $this->db->order_by('id','desc');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        $data = $query->result_array();
        //echo $this->db->last_query();die;
        return $data;
    }

    public function count_campaign_list($merchentId)
    {
        
        $this->db->select('COUNT(*) as total');
        $this->db->from("campaign");
        $this->db->where('user_id',$merchentId);
        $query = $this->db->get();
        $row = $query->row_array();
        return $row['total'];
    }

    public function get_payout($merchentId,$from_date = null, $to_date = null,$agent)
    {
        // ---------- PAYMENT LIST ----------
        $this->db->select('id,merchant_id,payment, order_date,order_status,transaction_id');
        $this->db->from('user_order_details');
        $this->db->where('order_status', 3);
        //$this->db->where('merchant_id', $merchentId);
        if($agent =='2'){
            $this->db->where('merchant_id',$merchentId);
            
        }
        if (!empty($from_date)) {
            $this->db->where('order_date >=', $from_date . ' 00:00:00');
        }

        if (!empty($to_date)) {
            $this->db->where('order_date <=', $to_date . ' 23:59:59');
        }

        // default last 30 days if no dates sent
        if (empty($from_date) && empty($to_date)) {
            $this->db->where('order_date >=', date('Y-m-d H:i:s', strtotime('-30 days')));
        }

        $this->db->order_by('id', 'DESC');
        $payments = $this->db->get()->result_array();

        // ---------- TOTAL PAYOUT ----------
        $this->db->select_sum('payment', 'total_payout');
        $this->db->from('user_order_details');
        $this->db->where('order_status', 3);
        //$this->db->where('merchant_id', $merchentId);
        if($agent =='2'){
            $this->db->where('merchant_id',$merchentId);
            
        }

        if (!empty($from_date)) {
            $this->db->where('order_date >=', $from_date . ' 00:00:00');
        }

        if (!empty($to_date)) {
            $this->db->where('order_date <=', $to_date . ' 23:59:59');
        }

        if (empty($from_date) && empty($to_date)) {
            $this->db->where('order_date >=', date('Y-m-d H:i:s', strtotime('-30 days')));
        }

        $total = $this->db->get()->row()->total_payout;

        return [
            'total_payout' => $total ?? 0,
            'payment_list' => $payments
        ];
    }

    public function get_monthly_revenue($merchentId,$year)
    {
        // ---------- MONTHLY DATA ----------

        $this->db->select("
            MONTH(order_date) as month,
            SUM(payment) as total
        ");
        $this->db->from('user_order_details');
        $this->db->where('order_status', 3);
        if($merchentId!=''){
            $this->db->where('merchant_id', $merchentId);
        }
    
        $this->db->where('YEAR(order_date)', $year);
        $this->db->group_by('MONTH(order_date)');
        $this->db->order_by('MONTH(order_date)', 'ASC');

        $rows = $this->db->get()->result_array();

        $months = [
            'jan'=>0,'feb'=>0,'mar'=>0,'apr'=>0,'may'=>0,'jun'=>0,
            'jul'=>0,'aug'=>0,'sep'=>0,'oct'=>0,'nov'=>0,'dec'=>0
        ];

        $totalRevenue = 0;

        foreach ($rows as $row) {
            $key = strtolower(date('M', mktime(0,0,0,$row['month'],1)));
            $months[$key] = (float) $row['total'];
            $totalRevenue += (float) $row['total'];
        }

        return [
            'total_revenue'   => $totalRevenue,
            'monthly_revenue' => $months
        ];
    }

    public function get_live_campaign($limit,$pageNo)
    {
        $perPage = 10;
        $offset  = 0;

        if ($limit == 0 && $pageNo > 0) {
            $offset = ($pageNo - 1) * $perPage;
        }

        $today = date('Y-m-d');

        $this->db->select('u.id,u.f_name,u.image, c.id as campaign_id, c.start_date, c.end_date');
        $this->db->from('tbl_user u');
        $this->db->join('campaign c', 'c.user_id = u.id', 'inner');
        $this->db->where('c.start_date <=', $today);
        $this->db->where('c.end_date >=', $today);
        $this->db->where('c.status',1);
        $this->db->group_by('u.id'); // avoid duplicate merchants
        $this->db->order_by('u.id', 'DESC');

        if ($limit > 0) {
            $this->db->limit($limit);
        } else {
            $this->db->limit($perPage, $offset);
        }

        $result = $this->db->get()->result_array();
        return $result;  


    }

    public function get_all_merchant_campaign($id)
    {

        $this->db->select("U.id,U.f_name,U.image,U.address,U.zip,S.name as state_name,C.name as city_name");
        $this->db->from("tbl_user U");
        $this->db->join("states S", "U.state = S.id", "inner");
        $this->db->join("cities C", "U.city = C.id", "inner");
        $this->db->where('U.id',$id);
        $query = $this->db->get();
        $merchant_details = $query->row_array();
        


        $today = date('Y-m-d');
        $this->db->select('*');
        $this->db->from('campaign');
        $this->db->where('user_id', $id);
        $this->db->where('status',1);
        $this->db->where('start_date <=', $today);
        $this->db->where('end_date >=', $today);
        $this->db->order_by('id', 'DESC');

        $result = $this->db->get()->result_array();
    
        return [
            'merchant_details'   => $merchant_details,
            'campaign_details' => $result
        ];


    }

    public function get_merchant($page,$verify_status,$search)
    {
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $this->db->select("U.id,U.f_name,U.image,U.address,U.zip,U.email,U.contactPerson,U.mobile,U.active AS verify_status,S.name as state_name,C.name as city_name");
        $this->db->from("tbl_user U");
        $this->db->join("states S", "U.state = S.id", "inner");
        $this->db->join("cities C", "U.city = C.id", "inner");
        $this->db->where('U.active',$verify_status);
        $this->db->where('U.agent',2);
        if($search!=''){
            $this->db->like('U.f_name', $search);
        }
        $this->db->order_by('U.id','desc');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        return $query->result_array();
        

    }

    public function count_merchant($verify_status,$search)
    {
      

        $this->db->select('COUNT(*) as total');
        $this->db->from("tbl_user U");
        $this->db->join("states S", "U.state = S.id", "inner");
        $this->db->join("cities C", "U.city = C.id", "inner");
        $this->db->where('U.active',$verify_status);
        $this->db->where('U.agent',2);
        if($search!=''){
            $this->db->like('U.f_name', $search);
        }
       
        $query = $this->db->get();
        $row = $query->row_array();
        return $row['total'];
        

    }

    public function get_manage_user($page,$search)
    {
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $this->db->select("U.id,U.f_name,U.image,U.email,U.mobile");
        $this->db->from("tbl_user U");
        $this->db->where("U.agent",1);
        if($search!=''){
            $this->db->like('U.f_name', $search);
        }
        $this->db->order_by('U.id','desc');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        return $query->result_array();
        

    }

    public function count_manage_user($search)
    {
      

        $this->db->select('COUNT(*) as total');
        $this->db->from("tbl_user U");
        $this->db->where("U.agent",1);
        if($search!=''){
            $this->db->like('U.f_name', $search);
        }
       
        $query = $this->db->get();
        $row = $query->row_array();
        return $row['total'];
        

    }

    public function get_track_order($page,$order_status)
    {
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $this->db->select("OD.*,U.f_name AS customer_name,U.image");
        $this->db->from("user_order_details AS OD");
        $this->db->join("tbl_user AS U","U.id=OD.merchant_id","inner");
        $this->db->where_in('OD.order_status', $order_status);
        $this->db->order_by('OD.id','desc');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        $data = $query->result_array();
        return $data;
    }

    public function count_track_order($order_status)
    {
        
        $this->db->select('COUNT(*) as total');
        $this->db->from("user_order_details AS OD");
        $this->db->join("tbl_user AS U","U.id=OD.merchant_id","inner");
        $this->db->where_in('OD.order_status', $order_status);
        $query = $this->db->get();
        $row = $query->row_array();
        return $row['total'];
    }

    public function get_support_center($page,$agent)
    {
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $this->db->select("CE.*,U.f_name,U.image,U.email,U.mobile");
        $this->db->from("contact_enquiry AS CE");
        $this->db->join("tbl_user AS U","U.id=CE.user_id","inner");
        $this->db->where('CE.agent', $agent);
        $this->db->order_by('CE.id','desc');
        $this->db->limit($limit, $offset);
        $query = $this->db->get();
        $data = $query->result_array();
        return $data;
    }

    public function count_support_center($agent)
    {
        
        $this->db->select('COUNT(*) as total');
        $this->db->from("contact_enquiry AS CE");
        $this->db->join("tbl_user AS U","U.id=CE.user_id","inner");
        $this->db->where('CE.agent', $agent);
        $query = $this->db->get();
        $row = $query->row_array();
        return $row['total'];
    }

    public function get_weekly_sales($merchentId)
    {
        $this->db->select("
            WEEKDAY(order_date) as day_number,
            SUM(payment) as total_sales
        ");
        $this->db->from("user_order_details");
        $this->db->where("order_status", 3);
        if($merchentId!=''){
                $this->db->where('merchant_id', $merchentId);
            }
        $this->db->where("YEARWEEK(order_date,1) = YEARWEEK(CURDATE(),1)");
        $this->db->group_by("day_number");

        $query = $this->db->get()->result();

        // default week structure
        $week = [
            ["day_name"=>"Monday","total_sales"=>0],
            ["day_name"=>"Tuesday","total_sales"=>0],
            ["day_name"=>"Wednesday","total_sales"=>0],
            ["day_name"=>"Thursday","total_sales"=>0],
            ["day_name"=>"Friday","total_sales"=>0],
            ["day_name"=>"Saturday","total_sales"=>0],
            ["day_name"=>"Sunday","total_sales"=>0],
        ];

        foreach ($query as $row) {
            $week[$row->day_number]['total_sales'] = (int)$row->total_sales;
        }

        return $week;
    }

    public function is_referral_exists($code) {
        return $this->db->get_where('tbl_user', ['referral_code' => $code])->num_rows() > 0;
    }

    public function get_reviews_by_merchant($merchant_id) {

        $this->db->select('
            review_tbl.id,
            review_tbl.user_id,
            tbl_user.f_name,
            review_tbl.rating,
            review_tbl.content,
            review_tbl.review_date
        ');
        $this->db->from('review_tbl');
        $this->db->join('tbl_user', 'tbl_user.id = review_tbl.user_id', 'left');
        $this->db->where('review_tbl.merchant_id', $merchant_id);
        $this->db->order_by('review_tbl.review_date', 'DESC');

        return $this->db->get()->result();
    }

    public function get_coupons() {
        return $this->db->order_by('id', 'DESC')->get('coupon')->result();
    }

    public function get_active_coupons() {
        $today = date('Y-m-d');

        $this->db->where('start_date <=', $today);
        $this->db->where('end_date >=', $today);
        $this->db->where('status', 1);
        $this->db->order_by('id', 'DESC');

        return $this->db->get('coupon')->result();
    }

    public function get_weekly_qty($id,$agent)
    {
        $this->db->select_sum('OID.qty');
        $this->db->from('order_items_details AS OID');
        $this->db->join('user_order_details AS UOD','UOD.id=OID.user_order_details_id','inner');
        if($agent==2){
            $this->db->where('UOD.merchant_id',$id);
        }
        $this->db->where('UOD.order_status',3);
        // Week start (Monday) and end (Sunday)
        $this->db->where('DATE(OID.created_at) >=', date('Y-m-d', strtotime('monday this week')));
        $this->db->where('DATE(OID.created_at) <=', date('Y-m-d', strtotime('sunday this week')));

        $query = $this->db->get();  

        return $query->row()->qty ?? 0;
    }

    public function get_impact($id,$agent)
    {
        $this->db->select_sum('OID.qty');
        $this->db->from('order_items_details AS OID');
        $this->db->join('user_order_details AS UOD','UOD.id=OID.user_order_details_id','inner');
        if($agent==2){
            $this->db->where('UOD.merchant_id',$id);
        }else{
            $this->db->where('UOD.user_id',$id);
        }
        $this->db->where('UOD.order_status',3);
        // Week start (Monday) and end (Sunday)
        //$this->db->where('DATE(OID.created_at) >=', date('Y-m-d', strtotime('monday this week')));
        //$this->db->where('DATE(OID.created_at) <=', date('Y-m-d', strtotime('sunday this week')));

        $query = $this->db->get();  

        return $query->row()->qty ?? 0;
    }
    
}
