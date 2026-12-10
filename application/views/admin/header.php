<!DOCTYPE html>
<html lang="en">

<head>
     <!-- Title Meta -->
     <meta charset="utf-8" />
     <title>Sastakhana</title>
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="description" content="A fully responsive premium admin dashboard template, Real Estate Management Admin Template" />
     <meta name="author" content="Techzaa" />
     <meta http-equiv="X-UA-Compatible" content="IE=edge" />


      <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css"> -->

        <!-- Optional theme -->
        <script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>
		<link href="<?=base_url('admin_css');?>/assets/plugins/datatables/dataTables.min.css" rel="stylesheet" type="text/css">
        <!-- Latest compiled and minified JavaScript -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
        

     <!-- App favicon -->
    <link rel="shortcut icon" href="<?=base_url('assetsh_css/'); ?>img/favicon2.png" type="image/x-icon" />
     <!-- <link rel="shortcut icon" href="assets/images/favicon.ico"> -->
<script src="<?=base_url('admin_css');?>/assets/plugins/jQuery/jquery-1.12.4.min.js"></script>
        <script src="<?=base_url('admin_css');?>/assets/plugins/jquery-ui-1.12.1/jquery-ui.min.js"></script>
     <!-- Vendor css (Require in all Page) -->
  	<?=link_tag('admin_css/assets/css/vendor.min.css');?>
     <!-- <link href="assets/css/vendor.min.css" rel="stylesheet" type="text/css" /> -->

     <!-- Icons css (Require in all Page) -->
    <?=link_tag('admin_css/assets/css/icons.min.css');?>
     <!-- <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" /> -->

     <!-- App css (Require in all Page) -->
    <?=link_tag('admin_css/assets/css/app.min.css');?>
     <!-- <link href="assets/css/app.min.css" rel="stylesheet" type="text/css" /> -->

     <!-- Theme Config js (Require in all Page) -->
    <?=link_tag('admin_css/assets/js/config.min.js');?> 
     <!-- <script src="assets/js/config.min.js"></script> -->

     <?=link_tag('admin_css/assets2/plugin/datatables/media/css/jquery.dataTables.min.css');?>
     
     <?//=link_tag('admin_css/assets2/styles/style.min.css');?>

      <style>
     	.wrapper .main-nav{
     		background-color:#174403 !important
     	}
     	html[data-menu-color=dark]{
     		--bs-main-nav-bg: #1C252E!important;
     	}
     	.wrapper .main-nav .navbar-nav .sub-navbar-nav .sub-nav-item .sub-nav-link.active, .wrapper .main-nav .navbar-nav .sub-navbar-nav .sub-nav-item .sub-nav-link:active, .wrapper .main-nav .navbar-nav .sub-navbar-nav .sub-nav-item .sub-nav-link:focus, .wrapper .main-nav .navbar-nav .sub-navbar-nav .sub-nav-item .sub-nav-link:hover{
     		color:#fff !important;
     	}

     	.wrapper .main-nav .navbar-nav .nav-item .nav-link.active{
     		color:#fff!important;
     	}
     	.wrapper .main-nav .navbar-nav .nav-item .nav-link.active, .wrapper .main-nav .navbar-nav .nav-item .nav-link.show, .wrapper .main-nav .navbar-nav .nav-item .nav-link:active, .wrapper .main-nav .navbar-nav .nav-item .nav-link:focus, .wrapper .main-nav .navbar-nav .nav-item .nav-link:hover{
     		color:#fff!important;
     	}
     .container, .container-fluid, .container-lg, .container-md, .container-sm, .container-xl, .container-xxl{
     	background-color: #fff;
     }


.wrapper .page-content{
	border-right:10px solid #1c252e!important;
}
a.dropdown-toggle.btn.btn-sm.btn-outline-light.rounded{
     display:none;
}


button.button-toggle-menu.topbar-button {
    display: none;
}
.card-title{
     margin-left:-21px;
}
    .d-md-block {
        display: none !important;
    }

header {
    position: sticky;
    top: 0;
    background-color: #1c252e;
    z-index: 1005;
    padding-top: 10px;
}


@media (min-width: 1400px) {
    .container-fluid, .container-lg, .container-md, .container-sm, .container-xl, .container-xxl {
        max-width: 100%;
    }
}

     </style> 
</head>

<body>

     <!-- START Wrapper -->
     <div class="wrapper">

          <!-- ========== Topbar Start ========== -->
          <header class="">
               <div class="topbar">
               <div class="container-fluid">
                    <div class="navbar-header">
                         <div class="d-flex align-items-center gap-2">
                              <!-- Menu Toggle Button -->
                              <div class="topbar-item">
                                   <button type="button" class="button-toggle-menu topbar-button">
                                        <i class="ri-menu-2-line fs-24"></i>
                                   </button>
                              </div>

                              <!-- App Search-->
                              <form class="app-search d-none d-md-block me-auto">
                                   <div class="position-relative">
                                        <input type="search" class="form-control border-0" placeholder="Search..." autocomplete="off" value="">
                                        <i class="ri-search-line search-widget-icon"></i>
                                   </div>
                              </form>
                         </div>

                         <div class="d-flex align-items-center gap-1">
                              <!-- Theme Color (Light/Dark) -->
                              <!-- <div class="topbar-item">
                                   <button type="button" class="topbar-button" id="light-dark-mode">
                                        <i class="ri-moon-line fs-24 light-mode"></i>
                                        <i class="ri-sun-line fs-24 dark-mode"></i>
                                   </button>
                              </div> -->

                              <!-- Category -->
                              <div class="dropdown topbar-item d-none d-lg-flex">
                                   <button type="button" class="topbar-button" data-toggle="fullscreen">
                                        <i class="ri-fullscreen-line fs-24 fullscreen"></i>
                                        <i class="ri-fullscreen-exit-line fs-24 quit-fullscreen"></i>
                                   </button>
                              </div>



                              <!-- User -->
                              <div class="dropdown topbar-item">
                                   <a type="button" class="topbar-button" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span class="d-flex align-items-center">
                                            Admin
                                        </span>
                                   </a>
                                   <div class="dropdown-menu dropdown-menu-end">
                                        <!-- item-->
                                        <h6 class="dropdown-header">Welcome Admin</h6>
                              


                                        <div class="dropdown-divider my-1"></div>

                                        	<?php
						if(isset($this->session->userdata['username'])) {
                        $username = ($this->session->userdata['username']);
                        
						?>
						
						<a class="dropdown-item text-danger" href="<?=base_url('web_admin/profile');?>">
						    <span class="align-middle">Change Profile</span>
						</a>


						  <a class="dropdown-item text-danger" href="<?=base_url('home/web_logout');?>">
                                             <iconify-icon icon="solar:logout-3-broken" class="align-middle me-2 fs-18"></iconify-icon><span class="align-middle">Logout</span>
                                        </a>



							<!-- <a href="<?=base_url('web_admin');?>" class="avatar"><img src="" alt=""></a>
					<br>
					<div class="control-item"><a href="<?=base_url('home/web_logout');?>"><i class="fa fa-sign-out"></i> Log out</a></div> -->
					
               
						<?php } else {
							return redirect (base_url('home/web_login'));
						} ?>

                                      
                                   </div>
                              </div>
                         </div>
                    </div>
               </div></div>
          </header>



                    <!-- Right Sidebar (Theme Settings) -->
          <div>
               <div class="offcanvas offcanvas-end border-0 rounded-start-4 overflow-hidden" tabindex="-1" id="theme-settings-offcanvas">
                    <div class="d-flex align-items-center bg-primary p-3 offcanvas-header">
                         <h5 class="text-white m-0">Theme Settings</h5>
                         <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>

                    <div class="offcanvas-body p-0">
                         <div data-simplebar class="h-100">
                              <div class="p-3 settings-bar">

                                   <div>
                                        <h5 class="mb-3 font-16 fw-semibold">Color Scheme</h5>

                                        <div class="form-check mb-2">
                                             <input class="form-check-input" type="radio" name="data-bs-theme" id="layout-color-light" value="light">
                                             <label class="form-check-label" for="layout-color-light">Light</label>
                                        </div>

                                        <div class="form-check mb-2">
                                             <input class="form-check-input" type="radio" name="data-bs-theme" id="layout-color-dark" value="dark">
                                             <label class="form-check-label" for="layout-color-dark">Dark</label>
                                        </div>
                                   </div>

                                   <div>
                                        <h5 class="my-3 font-16 fw-semibold">Topbar Color</h5>

                                        <div class="form-check mb-2">
                                             <input class="form-check-input" type="radio" name="data-topbar-color" id="topbar-color-light" value="light">
                                             <label class="form-check-label" for="topbar-color-light">Light</label>
                                        </div>
                                        <div class="form-check mb-2">
                                             <input class="form-check-input" type="radio" name="data-topbar-color" id="topbar-color-dark" value="dark">
                                             <label class="form-check-label" for="topbar-color-dark">Dark</label>
                                        </div>
                                   </div>


                                   <div>
                                        <h5 class="my-3 font-16 fw-semibold">Menu Color</h5>

                                        <div class="form-check mb-2">
                                             <input class="form-check-input" type="radio" name="data-menu-color" id="leftbar-color-light" value="light">
                                             <label class="form-check-label" for="leftbar-color-light">
                                                  Light
                                             </label>
                                        </div>

                                        <div class="form-check mb-2">
                                             <input class="form-check-input" type="radio" name="data-menu-color" id="leftbar-color-dark" value="dark">
                                             <label class="form-check-label" for="leftbar-color-dark">
                                                  Dark
                                             </label>
                                        </div>
                                   </div>

                                   <div>
                                        <h5 class="my-3 font-16 fw-semibold">Sidebar Size</h5>

                                        <div class="form-check mb-2">
                                             <input class="form-check-input" type="radio" name="data-menu-size" id="leftbar-size-default" value="default">
                                             <label class="form-check-label" for="leftbar-size-default">
                                                  Default
                                             </label>
                                        </div>

                                        <div class="form-check mb-2">
                                             <input class="form-check-input" type="radio" name="data-menu-size" id="leftbar-size-small" value="condensed">
                                             <label class="form-check-label" for="leftbar-size-small">
                                                  Condensed
                                             </label>
                                        </div>

                                        <div class="form-check mb-2">
                                             <input class="form-check-input" type="radio" name="data-menu-size" id="leftbar-hidden" value="hidden">
                                             <label class="form-check-label" for="leftbar-hidden">
                                                  Hidden
                                             </label>
                                        </div>

                                        <div class="form-check mb-2">
                                             <input class="form-check-input" type="radio" name="data-menu-size" id="leftbar-size-small-hover-active" value="sm-hover-active">
                                             <label class="form-check-label" for="leftbar-size-small-hover-active">
                                                  Small Hover Active
                                             </label>
                                        </div>

                                        <div class="form-check mb-2">
                                             <input class="form-check-input" type="radio" name="data-menu-size" id="leftbar-size-small-hover" value="sm-hover">
                                             <label class="form-check-label" for="leftbar-size-small-hover">
                                                  Small Hover
                                             </label>
                                        </div>
                                   </div>

                              </div>
                         </div>
                    </div>
                    <div class="offcanvas-footer border-top p-3 text-center">
                         <div class="row">
                              <div class="col">
                                   <button type="button" class="btn btn-danger w-100" id="reset-layout">Reset</button>
                              </div>
                         </div>
                    </div>
               </div>
          </div>
          <!-- ========== Topbar End ========== -->













