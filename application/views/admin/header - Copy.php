<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
	<meta name="description" content="">
	<meta name="author" content="">

	<title>New keys Housing Xpert</title>

	 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css">

        <!-- Optional theme -->
        <script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>

        <!-- Latest compiled and minified JavaScript -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
        

	<!-- Main Styles -->

	<?=link_tag('admin_css/assets/styles/style.min.css');?>
	<!-- mCustomScrollbar -->
	
	<?=link_tag('admin_css/assets/plugin/mCustomScrollbar/jquery.mCustomScrollbar.min.css');?>

	<!-- Waves Effect -->
	
	<?=link_tag('admin_css/assets/plugin/waves/waves.min.css');?>

	<!-- Sweet Alert -->
	
	
	<?=link_tag('admin_css/assets/plugin/sweet-alert/sweetalert.css');?>
	
	<!-- Percent Circle -->
	
	<?=link_tag('admin_css/assets/plugin/percircle/css/percircle.css');?>

	<!-- Chartist Chart -->

	<?=link_tag('admin_css/assets/plugin/chart/chartist/chartist.min.css');?>

	<!-- FullCalendar -->
	
	<?=link_tag('admin_css/assets/plugin/fullcalendar/fullcalendar.min.css');?>

	
	<?=link_tag('admin_css/assets/plugin/fullcalendar/fullcalendar.print.css');?>

	<!-- Color Picker -->

	<?=link_tag('admin_css/assets/color-switcher/color-switcher.min.css');?>

	<?=link_tag('admin_css/assets/plugin/datatables/media/css/jquery.dataTables.min.css');?>

	

	
</head>

<body>
<div class="main-menu">
	<header class="header">
		<a href="#" class="logo">New keys Housing Xpert</a>
		<button type="button" class="button-close fa fa-times js__menu_close"></button>
		<div class="user">


				<?php
						if(isset($this->session->userdata['username'])) {
                        $username = ($this->session->userdata['username']);
                        
						?>


							<a href="<?=base_url('web_admin');?>" class="avatar"><img src="" alt=""><!-- <span class="status online"></span> --></a>
					<!-- <h5 class="name"><a href="#">Admin</a></h5> --><br>
					<div class="control-item"><a href="<?=base_url('home/web_logout');?>"><i class="fa fa-sign-out"></i> Log out</a></div>
					
               
						<?php } else {
							return redirect (base_url('home/web_login'));
						} ?>



		
			<h5 class="position">Administrator</h5>
			<!-- /.name -->
			
			<!-- /.control-wrap -->
		</div>
		<!-- /.user -->
	</header>

	<!-- /.header -->