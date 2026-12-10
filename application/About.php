<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About extends CI_Controller {

	 function __construct() {
     parent::__construct();
     $this->load->helper('form');
	 $this->load->helper('html');
	 $this->load->helper('url');
	 $this->load->library('form_validation');
	 $this->load->library('session');
	 $this->load->model('home/Show');
	 $this->load->model('home/Add');
	 //$this->load->model('edit');
	// $this->load->model('del');
    }
	public function index()
	{   
	    $data['menu']=$this->Show->menu_show('cat');
		$data['category']=$this->Show->category_show('category');
		$data['about']=$this->Show->pemp_show('pemp');
		$data['logo']=$this->Show->logo_show('logo');
		$data['view']='home/about';
		$this->load->view('home/index1',$data);
		
	}
	public function page($url){
		$data['user']=$this->Show->category_show_pages('category','cat_url',$url);
		$data['menu']=$this->Show->menu_show('cat');
		$data['category']=$this->Show->category_show('category');
		$data['events']=$this->Show->product_show('product');
		$data['about']=$this->Show->pemp_show('pemp');
		$data['logo']=$this->Show->logo_show('logo');
		$data['view']='home/pages';
		$this->load->view('home/index1',$data);
	}
	
}
?>
