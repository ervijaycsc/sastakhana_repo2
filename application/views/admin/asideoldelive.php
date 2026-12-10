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



                        <!-- <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarDashboardss" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarDashboardss">
                                   <span class="nav-icon">
                                          <i class="ri-home-office-line"></i>
                                   </span>
                                   <span class="nav-text" style="color: #fff;"> Home </span>
                              </a>
                              <div class="collapse" id="sidebarDashboardss">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewlogo');?>">Logo & Contact</a>
                                        </li>-->
                                       <!--  <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewbanner'); ?>">Banner</a>
                                        </li>-->
                                      <!--  <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewad'); ?>">Developer</a>
                                        </li>-->

                                       

                                       <!--  <li class="sub-nav-item">
                                            
                                        </li> -->

                                        

                                      
                                        
                                        
                                        
                                        


                                        
                                  <!-- </ul>
                              </div>
                         </li>-->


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

<!--                                         <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewcast'); ?>">Property Subcategory</a>
                                        </li>

                                         <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewvendor'); ?>">Property Amenities</a>
                                        </li>

                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/view_serviceupload'); ?>">Property List</a>
                                        </li>

                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/add_service_upload'); ?>">Add Commercial Property</a>
                                        </li>
                                        
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/add_service_upload2'); ?>">Add Residential Property</a>
                                            
                                        </li>
                                        <li class="sub-nav-item">
                                              <a class="sub-nav-link" href="<?=base_url('web_admin/add_service_upload3'); ?>">Add Coming Soon Property</a>
                                            
                                        </li>-->
                                       
                                       <!--  <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="property-add.html">Add Property</a>
                                        </li> -->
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
                                         <!--<li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewcareerenquiry2/'); ?>">Career Enquiry</a>
                                        </li>-->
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
                                        
                                      <!--  <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewquestion/'); ?>">Contact Question</a>
                                        </li>-->
                                   </ul>
                              </div>
                         </li>
                        
                        

                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarPages" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarPages">
                                   <span class="nav-icon">
                                        <i class="ri-pages-line"></i>
                                   </span>
                                   <span class="nav-text"> Pages </span>
                              </a>
                              <div class="collapse" id="sidebarPages">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewpage'); ?>">Add Pages</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewabout'); ?>">About</a>
                                        </li>
                                       <!--
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewtestimonial'); ?>">Testimonials</a>
                                        </li>
                                       <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewteam'); ?>">Team</a>
                                        </li>
                                         <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewleader'); ?>">Leadership</a>
                                        </li>

                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewaward'); ?>">Awards</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewservice'); ?>">Service</a>
                                        </li>

                                          <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewfaq'); ?>">FAQ</a>
                                        </li>-->
                                       <!--  <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="pages-calendar.html">Calendar</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="pages-invoice.html">Invoice</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="pages-faqs.html">FAQs</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="pages-comingsoon.html">Coming Soon</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="pages-timeline.html">Timeline</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="pages-pricing.html">Pricing</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="pages-maintenance.html">Maintenance</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="pages-404.html">404 Error</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="pages-404-alt.html">404 Error (alt)</a>
                                        </li> -->
                                   </ul>
                              </div>
                         </li> <!-- end Pages Menu -->

                                                    <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#propertySetting" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarProperty">
                                   <span class="nav-icon">
                                        <i class="ri-community-line"></i>
                                   </span>
                                   <span class="nav-text"> Property Setting  </span>
                              </a>
                              <div class="collapse" id="propertySetting">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewcontact_category'); ?>">Contact Category</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewstate_category'); ?>">State Category</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewdeveloper_category'); ?>">Popular Developer </a>
                                        </li>
                                        
                                        
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewptype_category'); ?>">Property Type</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewlocation_category'); ?>">Property Location</a>
                                        </li>
                                         <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewbhk_category'); ?>">Property BHK</a>
                                        </li>
                                        
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewoffice_category'); ?>">Office space & retail shops</a>
                                        </li>
                                        
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewcity_category'); ?>">Property City</a>
                                        </li>
                                        
                                         <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewsq_category'); ?>">Property Area</a>
                                        
                                        </li>
                                        
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewpd2_category'); ?>">Project Detail</a>
                                        </li>

                                         <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewpo_category'); ?>">Possession On</a>
                                        </li>

                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewcf_category'); ?>">Configuration</a>
                                        </li>


                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewpstatus_category'); ?>">Property Project Status</a>
                                        </li>


                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewut_category'); ?>"> Unit Type </a>
                                        </li>


                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewpp_category'); ?>"> Size in Payment Section </a>
                                        </li>

                                         <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewpp2_category'); ?>"> Price in Payment Section </a>
                                        </li>


                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewbr_category'); ?>"> Bedrooms </a>
                                        </li>

                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewla_category'); ?>"> Lounge Area </a>
                                        </li>


                                        
                                   </ul>
                              </div>
                         </li>







                        



                         <!-- <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarProperty" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarProperty">
                                   <span class="nav-icon">
                                        <i class="ri-community-line"></i>
                                   </span>
                                   <span class="nav-text"> Property  </span>
                              </a>
                              <div class="collapse" id="sidebarProperty">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="property-grid.html">Property Grid</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="property-list.html">Property List</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="property-details.html">Property Details</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="property-add.html">Add Property</a>
                                        </li>
                                   </ul>
                              </div>
                         </li> --> <!-- end Pages Menu -->


                       


                        
                          <!-- <a class="sub-nav-link" href=""></a> -->

                        
                       


                           <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarCarrer" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCarrer">
                                   <span class="nav-icon">
                                        <i class="ri-contacts-book-3-line"></i>
                                   </span>
                                   <span class="nav-text"> Career </span>
                              </a>
                              <div class="collapse" id="sidebarCarrer">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewcareer/'); ?>">List View</a>
                                        </li>
                                        
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/add_career/'); ?>">Add Career</a>
                                        </li>
                                         <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewcareerenquiry2/'); ?>">Career Enquiry</a>
                                        </li>
                                   </ul>
                              </div>
                         </li> <!-- end Pages Menu -->




                         <!-- <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarCustomers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCustomers">
                                   <span class="nav-icon">
                                        <i class="ri-contacts-book-3-line"></i>
                                   </span>
                                   <span class="nav-text"> Customers </span>
                              </a>
                              <div class="collapse" id="sidebarCustomers">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="#">List View</a>
                                        </li>

                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="#">Add Customer</a>
                                        </li>
                                   </ul>
                              </div>
                         </li> --> <!-- end Pages Menu -->

                         
               
                         <!-- <li class="nav-item">
                              <a class="nav-link" href="#">
                                   <span class="nav-icon">
                                        <i class="ri-home-office-line"></i>
                                   </span>
                                   <span class="nav-text">Orders</span>
                              </a>
                         </li>

                         <li class="nav-item">
                              <a class="nav-link" href="#">
                                   <span class="nav-icon">
                                        <i class="ri-arrow-left-right-line"></i>
                                   </span>
                                   <span class="nav-text">Transactions</span>
                              </a>
                         </li> -->

                       <!--  <li class="nav-item">
                              <a class="nav-link" href="reviews.html">
                                   <span class="nav-icon">
                                        <i class="ri-chat-quote-line"></i>
                                   </span>
                                   <span class="nav-text">Reviews</span>
                              </a>
                         </li>-->

                         <!--
                         <li class="nav-item">
                              <a class="nav-link" href="inbox.html">
                                   <span class="nav-icon">
                                        <i class="ri-inbox-line"></i>
                                   </span>
                                   <span class="nav-text">Inbox</span>
                              </a>
                         </li>-->
               
                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarBlog" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarBlog">
                                   <span class="nav-icon">
                                        <i class="ri-news-line"></i>
                                   </span>
                                   <span class="nav-text">Blog & News </span>
                              </a>
                              <div class="collapse" id="sidebarBlog">
                                   <ul class="nav sub-navbar-nav">
                                       
                                        <!-- <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewblog'); ?>">Blog List</a>
                                        </li>

                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href=""></a>
                                        </li>-->
                                        
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewnews'); ?>">News & Article List</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewblog'); ?>">Blog Details</a>
                                        </li>    
                                        
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewblog_category'); ?>">Blog Category</a>
                                        </li> 

                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewblog_categorytag'); ?>">Blog Tag</a>
                                        </li> 
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/add_blog'); ?>">Add Blog</a>
                                        </li>
                                        <li  class="sub-nav-item"><a class="sub-nav-link" href="<?=base_url('web_admin/viewpackreview'); ?>">Blog Review </a></li>                           
                                   </ul>
                              </div>
                         </li> <!-- end Pages Menu -->

                          <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarGallery" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarGallery">
                                   <span class="nav-icon">
                                        <i class="ri-news-line"></i>
                                   </span>
                                   <span class="nav-text">Gallery </span>
                              </a>
                              <div class="collapse" id="sidebarGallery">
                                   <ul class="nav sub-navbar-nav">
                                       
                                        <!-- <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewblog'); ?>">Blog List</a>
                                        </li>

                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href=""></a>
                                        </li>-->
                                        
                                           
                                        
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewgallery_category'); ?>">Gallery Category</a>
                                        </li> 
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="<?=base_url('web_admin/viewgallery'); ?>">Gallery List</a>
                                        </li>                           
                                   </ul>
                              </div>
                         </li> <!-- end Pages Menu -->

                         <li class="menu-title">Custom</li>









                      <!--   <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarAuthentication" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarAuthentication">
                                   <span class="nav-icon">
                                        <i class="ri-lock-password-line"></i>
                                   </span>
                                   <span class="nav-text"> Authentication </span>
                              </a>
                              <div class="collapse" id="sidebarAuthentication">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="auth-signin.html">Sign In</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="auth-signup.html">Sign Up</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="auth-password.html">Reset Password</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="auth-lock-screen.html">Lock Screen</a>
                                        </li>
                                   </ul>
                              </div>
                         </li>-->

                      <!--   <li class="nav-item">
                              <a class="nav-link" href="widgets.html">
                                   <span class="nav-icon">
                                        <i class="ri-shapes-line"></i>
                                   </span>
                                   <span class="nav-text">Widgets</span>
                                   <span class="badge bg-danger badge-pill text-end">Hot</span>
                              </a>
                         </li>-->

                       <!--  <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarLayouts" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLayouts">
                                   <span class="nav-icon">
                                        <i class="ri-layout-line"></i>
                                   </span>
                                   <span class="nav-text"> Layouts </span>
                              </a>
                              <div class="collapse" id="sidebarLayouts">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="layouts-dark-sidenav.html" target="_blank">Dark Sidenav</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="layouts-dark-topnav.html" target="_blank">Dark Topnav</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="layouts-simple-sidenav.html" target="_blank">Simple Sidenav</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="layouts-small-sidenav.html" target="_blank">Small Sidenav</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="layouts-small-hover.html" target="_blank">Small Hover</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="layouts-small-hover-active.html" target="_blank">Small Hover Active</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="layouts-hidden-sidenav.html" target="_blank">Hidden Sidenav</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" target="_blank" href="layouts-dark.html">
                                                  <span class="nav-text">Dark Mode</span>
                                                  <span class="badge badge-soft-danger badge-pill text-end">Hot</span>
                                             </a>
                                        </li>
                                   </ul>
                              </div>
                         </li>

                         <li class="menu-title">Components</li>

                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarBaseUI" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarBaseUI">
                                   <span class="nav-icon"><i class="ri-contrast-drop-line"></i></span>
                                   <span class="nav-text"> Base UI </span>
                              </a>
                              <div class="collapse" id="sidebarBaseUI">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-accordion.html">Accordion</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-alerts.html">Alerts</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-avatar.html">Avatar</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-badge.html">Badge</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-breadcrumb.html">Breadcrumb</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-buttons.html">Buttons</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-card.html">Card</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-carousel.html">Carousel</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-collapse.html">Collapse</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-dropdown.html">Dropdown</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-list-group.html">List Group</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-modal.html">Modal</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-tabs.html">Tabs</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-offcanvas.html">Offcanvas</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-pagination.html">Pagination</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-placeholders.html">Placeholders</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-popovers.html">Popovers</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-progress.html">Progress</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-scrollspy.html">Scrollspy</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-spinners.html">Spinners</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-toasts.html">Toasts</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="ui-tooltips.html">Tooltips</a>
                                        </li>
                                   </ul>
                              </div>
                         </li>--> <!-- end Base UI Menu -->

                        <!-- <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarExtendedUI" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarExtendedUI">
                                   <span class="nav-icon"><i class="ri-briefcase-line"></i></span>
                                   <span class="nav-text"> Advanced UI </span>
                              </a>
                              <div class="collapse" id="sidebarExtendedUI">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="extended-ratings.html">Ratings</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="extended-sweetalert.html">Sweet Alert</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="extended-swiper-silder.html">Swiper Slider</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="extended-scrollbar.html">Scrollbar</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="extended-toastify.html">Toastify</a>
                                        </li>
                                   </ul>
                              </div>
                         </li>--> <!-- end Extended UI Menu -->

                         <!--<li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarCharts" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCharts">
                                   <span class="nav-icon">
                                        <i class="ri-bar-chart-line"></i>
                                   </span>
                                   <span class="nav-text"> Charts </span>
                              </a>
                              <div class="collapse" id="sidebarCharts">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-area.html">Area</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-bar.html">Bar</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-bubble.html">Bubble</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-candlestick.html">Candlestick</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-column.html">Column</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-heatmap.html">Heatmap</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-line.html">Line</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-mixed.html">Mixed</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-timeline.html">Timeline</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-boxplot.html">Boxplot</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-treemap.html">Treemap</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-pie.html">Pie</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-radar.html">Radar</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-radialbar.html">RadialBar</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-scatter.html">Scatter</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="charts-apex-polar-area.html">Polar Area</a>
                                        </li>
                                   </ul>
                              </div>
                         </li>--> <!-- end Chart library Menu -->

                        <!-- <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarForms" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarForms">
                                   <span class="nav-icon">
                                        <i class="ri-survey-line"></i>
                                   </span>
                                   <span class="nav-text"> Forms </span>
                              </a>
                              <div class="collapse" id="sidebarForms">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="forms-basic.html">Basic Elements</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="forms-checkbox-radio.html">Checkbox &amp; Radio</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="forms-choices.html">Choice Select</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="forms-clipboard.html">Clipboard</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="forms-flatepicker.html">Flatepicker</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="forms-validation.html">Validation</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="forms-wizard.html">Wizard</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="forms-fileuploads.html">File Upload</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="forms-editors.html">Editors</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="forms-input-mask.html">Input Mask</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="forms-range-slider.html">Slider</a>
                                        </li>
                                   </ul>
                              </div>
                         </li>--> <!-- end Form Menu -->

                         <!--<li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarTables" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarTables">
                                   <span class="nav-icon">
                                        <i class="ri-table-line"></i>
                                   </span>
                                   <span class="nav-text"> Tables </span>
                              </a>
                              <div class="collapse" id="sidebarTables">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="tables-basic.html">Basic Tables</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="tables-gridjs.html">Grid Js</a>
                                        </li>
                                   </ul>
                              </div>
                         </li>--> <!-- end Table Menu -->

                         <!--<li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarIcons" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarIcons">
                                   <span class="nav-icon">
                                        <i class="ri-pencil-ruler-2-line"></i>
                                   </span>
                                   <span class="nav-text"> Icons </span>
                              </a>
                              <div class="collapse" id="sidebarIcons">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="icons-remix.html">Remix Icons</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="icons-solar.html">Solar Icons</a>
                                        </li>
                                   </ul>
                              </div>
                         </li>--> <!-- end Icons library Menu -->

                         <!--<li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarMaps" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarMaps">
                                   <span class="nav-icon">
                                        <i class="ri-road-map-line"></i>
                                   </span>
                                   <span class="nav-text"> Maps </span>
                              </a>
                              <div class="collapse" id="sidebarMaps">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="maps-google.html">Google Maps</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="maps-vector.html">Vector Maps</a>
                                        </li>
                                   </ul>
                              </div>
                         </li>--> <!-- end Map Menu -->

                         <!--<li class="menu-title">Style</li>

                         <li class="nav-item">
                              <a class="nav-link" href="javascript:void(0);">
                                   <span class="nav-icon">
                                        <i class="ri-shield-star-line"></i>
                                   </span>
                                   <span class="nav-text">Badge Menu</span>
                                   <span class="badge bg-primary badge-pill text-end">1</span>
                              </a>
                         </li>

                         <li class="nav-item">
                              <a class="nav-link menu-arrow" href="#sidebarMultiLevelDemo" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarMultiLevelDemo">
                                   <span class="nav-icon">
                                        <i class="ri-share-line"></i>
                                   </span>
                                   <span class="nav-text"> Menu Items </span>
                              </a>
                              <div class="collapse" id="sidebarMultiLevelDemo">
                                   <ul class="nav sub-navbar-nav">
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link" href="javascript:void(0);">Menu Item 1</a>
                                        </li>
                                        <li class="sub-nav-item">
                                             <a class="sub-nav-link  menu-arrow" href="#sidebarItemDemoSubItem" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarItemDemoSubItem">
                                                  <span> Menu Item 2 </span>
                                             </a>
                                             <div class="collapse" id="sidebarItemDemoSubItem">
                                                  <ul class="nav sub-navbar-nav">
                                                       <li class="sub-nav-item">
                                                            <a class="sub-nav-link" href="javascript:void(0);">Menu Sub item</a>
                                                       </li>
                                                  </ul>
                                             </div>
                                        </li>
                                   </ul>
                              </div>
                         </li>--> <!-- end Demo Menu Item -->

                        <!-- <li class="nav-item">
                              <a class="nav-link disabled" href="javascript:void(0);">
                                   <span class="nav-icon">
                                        <i class="ri-prohibited-2-line"></i>
                                   </span>
                                   <span class="nav-text"> Disable Item </span>
                              </a>
                         </li>--> <!-- end Demo Menu Item -->
                    </ul>
               </div>
          </div>
          <!-- ========== App Menu End ========== -->
	























































