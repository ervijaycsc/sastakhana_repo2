<?php $logo=logo_show_index();  ?>

          <!-- ========== App Menu Start ========== -->
          <div class="main-nav">
               <!-- Sidebar Logo -->
               <div class="logo-box">
                    <a href="#" class="logo-dark">
                        <img src="<?=base_url('admin_css/assets/Untitled.png'); ?>" class="logo-sm" alt="logo sm" width="100" height="70px">
                         <img src="<?=base_url('admin_css/assets/Untitled.png'); ?>" class="logo-lg" alt="logo dark" width="50" style="height:50px;">
                    </a>

                    <a href="#" class="logo-light">
                        
                         <img src="<?=base_url('admin_css/assets/Untitled.png'); ?>" class="logo-sm" alt="logo sm">
                         <img src="<?=base_url('admin_css/assets/Untitled.png'); ?>" class="logo-lg" alt="logo light">
                    </a>
               </div>

               <!-- Menu Toggle Button (sm-hover) -->
               <button type="button" class="button-sm-hover" aria-label="Show Full Sidebar">
                    <i class="ri-menu-2-line fs-24 button-sm-hover-icon"></i>
               </button>

               <div class="scrollbar" data-simplebar>

                    <ul class="navbar-nav" id="navbar-nav">

                         <li class="menu-title">Menu</li>

                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarDashboards" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarDashboards">
                                   <span class="nav-icon">
                                        <i class="ri-dashboard-2-line"></i>
                                   </span>
                                   <span class="nav-text" style="color: #fff;"> Dashboards </span>
                              </a>
                              <div class="collapse" id="sidebarDashboards">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('dashbord/'); ?>">Dashboard</a>
                                        </li>
                                     <!--    <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="#">Agent</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="#">Customer</a>
                                        </li> -->
                                   </ul>
                              </div>
                         </li>



                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarProperty" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarProperty">
                                   <span class="nav-icon">
                                        <i class="ri-community-line"></i>
                                   </span>
                                   <span class="nav-text"> Category  </span>
                              </a>
                              <div class="collapse" id="sidebarProperty">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewcast_category'); ?>">Sastakhana Category</a>
                                        </li>


                                   </ul>
                              </div>
                         </li>
                         
                         
                           <li class="nav-item">
                              <a class="nav-link" href="<?=base_url('web_admin/view_pack_enquiry'); ?>">
                                   <span class="nav-icon">
                                        <i class="ri-discuss-line"></i>
                                   </span>
                                   <span class="nav-text">Campaign</span>
                              </a>
                         </li>
                         
                          <li class="nav-item">
                              <a class="nav-link" href="<?=base_url('web_admin/view_promotion_plan'); ?>">
                                   <span class="nav-icon">
                                        <i class="ri-discuss-line"></i>
                                   </span>
                                   <span class="nav-text">Promotion Plan</span>
                              </a>
                         </li>


                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarAgents" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarAgents">
                                   <span class="nav-icon">
                                        <i class="ri-group-line"></i>
                                   </span>
                                   <span class="nav-text"> Registration </span>
                              </a>
                              <div class="collapse" id="sidebarAgents">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewregister'); ?>">Customer</a>
                                        </li>
                                        
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewregister2'); ?>">Marchent</a>
                                        </li>

                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/view_serviceupload2'); ?>">Items List</a>
                                        </li> 
                                     
                                   </ul>
                              </div>
                         </li> <!-- end Pages Menu -->

                        
                           <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarCarrer" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCarrer">
                                   <span class="nav-icon">
                                        <i class="ri-contacts-book-3-line"></i>
                                   </span>
                                   <span class="nav-text"> Contact Enquiry </span>
                              </a>
                              <div class="collapse" id="sidebarCarrer">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewcontactenquiry'); ?>">Contact Enquiry</a>
                                        </li>
                                        
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewquestion/'); ?>">Contact Question</a>
                                        </li>

                                   </ul>
                              </div>
                         </li>
                        
                        
                          <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarCarrer1" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCarrer1">
                                   <span class="nav-icon">
                                        <i class="ri-contacts-book-3-line"></i>
                                   </span>
                                   <span class="nav-text"> Order Enquiry </span>
                              </a>
                              <div class="collapse" id="sidebarCarrer1">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/view_order_enquiry'); ?>">Order Enquiry</a>
                                        </li>
                                        

                                   </ul>
                              </div>
                         </li>
                        
                        



                                              <!-- end Demo Menu Item -->
                    </ul>
               </div>
          </div>
          <!-- ========== App Menu End ========== -->
	























































