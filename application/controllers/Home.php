<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
	private $model;
	 function __construct() {
     parent::__construct();
      error_reporting(1);
     $this->load->helper('form');
	 $this->load->helper('html');
	 $this->load->helper('url');
	 $this->load->library('form_validation');
	 $this->load->library('session');
	 $this->load->model('home/Show');
	 $this->load->model('home/Add');
	 $this->load->model('home/Insert_model');
	 $this->load->model('home/Login_model');
	 $this->load->model('admin/Admin_show');
	  $this->load->library('form_validation');
	 //$this->load->library('pagination');
	 $this->load->model('home/Count');
	 $this->load->model('home/Forgota');
    }


	 private function global_pagination($table, $per_page, $start_from, $page, $array, $url) {
    // Preserve query parameters
    $loc = '';
    $pro = isset($_GET['pro']) ? '&pro=' . $_GET['pro'] : '';

    if (isset($_GET['loc']))  $loc .= '&loc=' . $_GET['loc'];
    if (isset($_GET['brand'])) $loc .= '&brand=' . $_GET['brand'];
    if (isset($_GET['min']) && isset($_GET['max'])) $loc .= '&min=' . $_GET['min'] . '&max=' . $_GET['max'];

    // Fetch data
    $users = $this->Show->getdatpagination($table,$per_page,$start_from,$array,$a,$mi,$m);
    $count = $this->Show->query_showbyslug($table, $array);
    $total_records = count($count);
    $totalPages = ceil($total_records / $per_page);

    // Ensure valid page number
    $currentPage = max(1, min($page, $totalPages));

    $html = '<ul class="page-pagination">';

    // **Previous Page Link**
    if ($currentPage > 1) {
        $prevPage = $currentPage - 1;
        $html .= '<li><a class="page-numbers previous" href="' . $url . '/?page=' . $prevPage . $loc . $pro . '">Previous</a></li>';
    }

    // **Page Number Display Logic**
    $pageLinks = 5; // Show 5 page links at a time
    $startPage = max(1, $currentPage - floor($pageLinks / 2));
    $endPage = min($totalPages, $startPage + $pageLinks - 1);

    if ($startPage > 1) {
        $html .= '<li><a class="page-numbers" href="' . $url . '/?page=1' . $loc . $pro . '">1</a></li>';
        if ($startPage > 2) {
            $html .= '<li><span class="page-numbers dots">...</span></li>';
        }
    }

    for ($i = $startPage; $i <= $endPage; $i++) {
        if ($i == $currentPage) {
            $html .= '<li class="page current"><span class="page-numbers current">' . $i . '</span></li>';
        } else {
            $html .= '<li><a class="page-numbers" href="' . $url . '/?page=' . $i . $loc . $pro . '">' . $i . '</a></li>';
        }
    }

    if ($endPage < $totalPages) {
        if ($endPage < $totalPages - 1) {
            $html .= '<li><span class="page-numbers dots">...</span></li>';
        }
        $html .= '<li><a class="page-numbers" href="' . $url . '/?page=' . $totalPages . $loc . $pro . '">' . $totalPages . '</a></li>';
    }

    // **Next Page Link**
    if ($currentPage < $totalPages) {
        $nextPage = $currentPage + 1;
        $html .= '<li><a class="page-numbers next" href="' . $url . '/?page=' . $nextPage . $loc . $pro . '">Next</a></li>';
    }

    $html .= '</ul>';

    return array('pagination' => $html, 'userdata' => $users, 'total_records' => $total_records);
}


	 private function global_pagination2($table, $per_page, $start_from, $page, $array, $url) {
    // Preserve query parameters
    $loc = '';
    $pro = isset($_GET['pro']) ? '&pro=' . $_GET['pro'] : '';

    if (isset($_GET['loc']))  $loc .= '&loc=' . $_GET['loc'];
    if (isset($_GET['brand'])) $loc .= '&brand=' . $_GET['brand'];
    if (isset($_GET['min']) && isset($_GET['max'])) $loc .= '&min=' . $_GET['min'] . '&max=' . $_GET['max'];

    // Fetch data
    $user = $this->Show->getdatpagination($table,$per_page,$start_from,$array,$a,$mi,$m);
    $count = $this->Show->query_showbyslug($table, $array);
    $total_records = count($count);
    $totalPages = ceil($total_records / $per_page);

    // Ensure valid page number
    $currentPage = max(1, min($page, $totalPages));

    $html = '<ul class="page-pagination">';

    // **Previous Page Link**
    if ($currentPage > 1) {
        $prevPage = $currentPage - 1;
        $html .= '<li><a class="page-numbers previous" href="' . $url . 'page=' . $prevPage . $loc . $pro . '">Previous</a></li>';
    }

    // **Page Number Display Logic**
    $pageLinks = 5; // Show 5 page links at a time
    $startPage = max(1, $currentPage - floor($pageLinks / 2));
    $endPage = min($totalPages, $startPage + $pageLinks - 1);

    if ($startPage > 1) {
        $html .= '<li><a class="page-numbers" href="' . $url . 'page=1' . $loc . $pro . '">1</a></li>';
        if ($startPage > 2) {
            $html .= '<li><span class="page-numbers dots">...</span></li>';
        }
    }

    for ($i = $startPage; $i <= $endPage; $i++) {
        if ($i == $currentPage) {
            $html .= '<li class="page current"><span class="page-numbers current">' . $i . '</span></li>';
        } else {
            $html .= '<li><a class="page-numbers" href="' . $url . 'page=' . $i . $loc . $pro . '">' . $i . '</a></li>';
        }
    }

    if ($endPage < $totalPages) {
        if ($endPage < $totalPages - 1) {
            $html .= '<li><span class="page-numbers dots">...</span></li>';
        }
        $html .= '<li><a class="page-numbers" href="' . $url . 'page=' . $totalPages . $loc . $pro . '">' . $totalPages . '</a></li>';
    }

    // **Next Page Link**
    if ($currentPage < $totalPages) {
        $nextPage = $currentPage + 1;
        $html .= '<li><a class="page-numbers next" href="' . $url . 'page=' . $nextPage . $loc . $pro . '">Next</a></li>';
    }

    $html .= '</ul>';

    return array('pagination' => $html, 'userdata' => $user, 'total_records' => $total_records);
}


	 private function global_pagination3($table, $per_page, $start_from, $page, $array, $url) {
    // Preserve query parameters
    $loc = '';
    $pro = isset($_GET['pro']) ? '&pro=' . $_GET['pro'] : '';

    if (isset($_GET['loc']))  $loc .= '&loc=' . $_GET['loc'];
    if (isset($_GET['brand'])) $loc .= '&brand=' . $_GET['brand'];
    if (isset($_GET['min']) && isset($_GET['max'])) $loc .= '&min=' . $_GET['min'] . '&max=' . $_GET['max'];

    // Fetch data
    $user = $this->Show->getdatpagination3($table,$per_page,$start_from,$array);
    $count = $this->Show->query_showbyslug($table, $array);
    $total_records = count($count);
    $totalPages = ceil($total_records / $per_page);

    // Ensure valid page number
    $currentPage = max(1, min($page, $totalPages));

    $html = '<ul class="page-pagination">';

    // **Previous Page Link**
    if ($currentPage > 1) {
        $prevPage = $currentPage - 1;
        $html .= '<li><a class="page-numbers previous" href="' . $url . 'page=' . $prevPage . $loc . $pro . '">Previous</a></li>';
    }

    // **Page Number Display Logic**
    $pageLinks = 5; // Show 5 page links at a time
    $startPage = max(1, $currentPage - floor($pageLinks / 2));
    $endPage = min($totalPages, $startPage + $pageLinks - 1);

    if ($startPage > 1) {
        $html .= '<li><a class="page-numbers" href="' . $url . 'page=1' . $loc . $pro . '">1</a></li>';
        if ($startPage > 2) {
            $html .= '<li><span class="page-numbers dots">...</span></li>';
        }
    }

    for ($i = $startPage; $i <= $endPage; $i++) {
        if ($i == $currentPage) {
            $html .= '<li class="page current"><span class="page-numbers current">' . $i . '</span></li>';
        } else {
            $html .= '<li><a class="page-numbers" href="' . $url . 'page=' . $i . $loc . $pro . '">' . $i . '</a></li>';
        }
    }

    if ($endPage < $totalPages) {
        if ($endPage < $totalPages - 1) {
            $html .= '<li><span class="page-numbers dots">...</span></li>';
        }
        $html .= '<li><a class="page-numbers" href="' . $url . 'page=' . $totalPages . $loc . $pro . '">' . $totalPages . '</a></li>';
    }

    // **Next Page Link**
    if ($currentPage < $totalPages) {
        $nextPage = $currentPage + 1;
        $html .= '<li><a class="page-numbers next" href="' . $url . 'page=' . $nextPage . $loc . $pro . '">Next</a></li>';
    }

    $html .= '</ul>';

    return array('pagination' => $html, 'userdata' => $user, 'total_records' => $total_records);
}









	public function index()
	{  

		$data['view']='home/new_main';
		$this->load->view('home/index',$data);
		
	}
	
	public function delete_account()
	{  
	    
	    $this->form_validation->set_rules('email', 'Email', 'required');
		
	  if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else {

     $email = $this->input->post('email', true);

    if (empty($email)) {
        $this->session->set_flashdata('error', 'Please enter email ID.');
        redirect('delete-account');
    }

    $user = $this->db
        ->where('email', $email)
        ->get('tbl_user')
        ->row();

    if (!$user) {
        $this->session->set_flashdata('error', 'User account not found.');
        redirect('delete-account');
    }

    // Hard delete nahi hoga, sirf status change hoga
    $this->db
        ->where('email', $email)
        ->update('tbl_user', [
            'status' => '0'
        ]);

    if ($this->db->affected_rows() > 0) {
        $this->session->set_flashdata(
            'success',
            'User account deleted successfully.'
        );
    } else {
        $this->session->set_flashdata(
            'error',
            'User account is already inactive.'
        );
    }

    redirect('delete-account');

			}
	    
		$data['view']='home/delete_account';
		$this->load->view('home/index',$data);
		
	}
	
	
	public function delete_user()
{
    $email = $this->input->post('email', true);

    if (empty($email)) {
        $this->session->set_flashdata('error', 'Please enter email ID.');
        redirect('delete-account');
    }

    $user = $this->db
        ->where('email', $email)
        ->get('tbl_user')
        ->row();

    if (!$user) {
        $this->session->set_flashdata('error', 'User account not found.');
        redirect('delete-account');
    }

    // Hard delete nahi hoga, sirf status change hoga
    $this->db
        ->where('email', $email)
        ->update('tbl_user', [
            'status' => 0
        ]);

    if ($this->db->affected_rows() > 0) {
        $this->session->set_flashdata(
            'success',
            'User account deleted successfully.'
        );
    } else {
        $this->session->set_flashdata(
            'error',
            'User account is already inactive.'
        );
    }

    redirect('delete-account');
  //  		$data['view']='home/delete_account';
//		$this->load->view('home/index',$data);
}
	
	public function privacys()
	{  

		$data['view']='home/privacy_policys';
		$this->load->view('home/index',$data);
		
	}
	
		public function terms()
	{  

		$data['view']='home/terms';
		$this->load->view('home/index',$data);
		
	}
	
		public function refund()
	{  

		$data['view']='home/refund';
		$this->load->view('home/index',$data);
		
	}







	public function web_login(){
	   $this->form_validation->set_rules('username', 'Username', 'required');
       $this->form_validation->set_rules('password', 'Password', 'required');
	   $this->form_validation->set_error_delimiters('<div class="ak">', '</div>');
	   if ($this->form_validation->run() == FALSE)
			{
			$data['error']=false;
			}
			else
			{
			$array=array('username'=>$this->input->post('username'),'password'=>$this->input->post('password'));
			//print_r($array);
			$this->load->model('Login');
			if($this->Login->admin_login('admin',$array)) {
			    //$data=array('username'=>'');
				$user=$this->input->post('username');
				$this->session->set_userdata('username',$user);
				//base_url('news_admin/');
				//echo $user;
				return redirect (base_url('dashbord'));
			}
			 else {
				$data['error']='Invalid Username & Password';
			}
			}
	   $this->load->view('home/web_login',$data);
	}





	

	public function web_logout(){
		$this->session->unset_userdata('username');
		return redirect (base_url('home/admin'));
	}


	public function faq()
	{  
		
		$data['view']='home/faq';
		$this->load->view('home/index',$data); 
		
	}

	public function terms_of_service()
	{  
		
		$data['view']='home/terms_of_service';
		$this->load->view('home/index',$data); 
		
	}

	public function privacy_policy()
	{  
		
		$data['view']='home/privacy_policy';
		$this->load->view('home/index',$data); 
		
	}


	public function refund_policy()
	{  
		
		$data['view']='home/refund_policy';
		$this->load->view('home/index',$data); 
		
	}


	public function about() {
		
		$data['view'] = 'home/about';
		$this->load->view('home/index', $data);
	}





}
?>
