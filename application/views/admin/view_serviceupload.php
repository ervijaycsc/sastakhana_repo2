<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style type="text/css">

	.error_class{

		color: red;

	}

</style>

            <!-- ==================================================== -->
          <!-- Start right Content here -->
          <!-- ==================================================== -->
          <div class="page-content">

               <!-- Start Container Fluid -->
               <div class="container-fluid">

                    <!-- ========== Page Title Start ========== -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="mb-0 fw-semibold"> <a href="<?=base_url("web_admin/add_service_upload"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light">Add Property</button></a> </h4>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Listing List</li>
                                </ol>
                            </div>
                        </div>
                    </div>



                    <div class="row">
                         <div class="col-xl-12">
                              <div class="card">
                                   <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                                        <div>
                                             <h4 class="card-title mb-0">Property List</h4>
                                        </div>
                                        <div class="dropdown">
                                             <a href="#" class="dropdown-toggle btn btn-sm btn-outline-light rounded" data-bs-toggle="dropdown" aria-expanded="false">
                                                  This Month
                                             </a>
                                             <!-- <div class="dropdown-menu dropdown-menu-end">
                                                 
                                                  <a href="#!" class="dropdown-item">Download</a>
                                                 
                                                  <a href="#!" class="dropdown-item">Export</a>
                                                
                                                  <a href="#!" class="dropdown-item">Import</a>
                                             </div> -->
                                        </div>
                                   </div>



				
					<?php
					if(isset($success)){
						echo "<center><p style='color:green'>$success</p></center>";
					} else if(isset($error)){
						echo "<center><p style='color:red;'>$error</p></center>";
					}
					?>
					<!-- /.box-title -->
			<div class="table-responsive">
							<table id="example-edit"  class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
							<tr>
								<th>Admin/Agent</th>
								<th>Category</th>
								<!--<th>Subcategory</th>-->
								<th>Title</th>
							<!-- 	<th>Type</th> -->
								<!--<th>Background Image</th>-->
								<th>Photo Gallery</th>
								<th>Floor Plan</th>
								<th>Payment</th>
								<!-- <th>For Cycle</th> -->
								<!-- <th>Amenities </th> -->
									<!-- <th>hotel charge</th> -->

								<th>Popular Deal</th> 
								<th>Status</th>
								<th>Action</th>
							</tr>
						</thead>
						
						<tbody>
							<?php if($user){ ?>
							<?php foreach ($user as $key => $value) {
							 ?>
							<tr>
							
								
								<td><?php if($value->by_property == "admin"){

									echo "Admin";

								 } elseif($value->by_property != "admin") { 

									$usersagent=getdatasingle('tbl_user',array('id'=>$value->by_property));

									echo $usersagent->f_name;


								 } else {} ?>
									




								</td>


								<?php if($category){ ?>
								<?php foreach ($category as $key => $categoryvalue) { ?>
									<?php if($categoryvalue->id == $value->cat_id){ ?>


								<td><?=$categoryvalue->cast_cat_name; ?></td>

							<?php } } } ?>

							<!--<?php if($subcategory){ ?>
								<?php foreach ($subcategory as $key => $subcategoryvalue) { ?>
									<?php if($subcategoryvalue->id == $value->subcat_id){ ?>


								<td><?=$subcategoryvalue->cast_name; ?></td>

							<?php } } } ?>-->


								<td><?=$value->title; ?></td>
								
								<!--<td><img src="<?=base_url(); ?>upload/img/<?=$value->image; ?>" width="100" height="100"></td>-->
								<td><a href="<?=base_url("web_admin/add_group/{$value->id}"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light">Add Photo gallery</button></a></td>
								<td><a href="<?=base_url("web_admin/add_daywise/{$value->id}"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light">Add Floor Plan</button></a></td>
								<td><a href="<?=base_url("web_admin/add_accom/{$value->id}"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light">Add Payment</button></a></td>
								<?php if($value->tourtype == 23){ ?>
								<!-- <td><a href="<?=base_url("web_admin/add_cycle/{$value->id}"); ?>"> -->Cycle</a></td>
								<?php } else{ ?>
								<!-- <td><a href="#">Cycle</a></td> -->
								
								<?php } ?>
								<!-- <td><a href="<?=base_url("web_admin/add_icon/{$value->id}"); ?>">Amenities </a></td> -->

                                	<!-- <td><a href="<?=base_url("web_admin/add_hotelc/{$value->id}"); ?>">hotel charge</a></td> -->
								
								 <td>
									<?php
									if($value->popular_status=='1') {
									?>
									<a href='<?=base_url("web_admin/popularp_status/{$value->id}/0");?>'  title="Deactive"><span class="badge bg-success-subtle text-success py-1 px-2 fs-13">Active</span></a>
									<?php } else { ?>
									<a href='<?=base_url("web_admin/popularp_status/{$value->id}/1");?>'  title="Active"><span class="badge bg-danger-subtle text-danger py-1 px-2 fs-13">Deactive</span></a>
									<?php } ?>
									</td> 


								<td>
									<?php
									if($value->status=='1') {
									?>
									<a href='<?=base_url("web_admin/serviceupload_status/{$value->id}/0");?>'  title="Deactive"><span class="badge bg-success-subtle text-success py-1 px-2 fs-13">Active</span></a>
									<?php } else { ?>
									<a href='<?=base_url("web_admin/serviceupload_status/{$value->id}/1");?>'  title="Active"><span class="badge bg-danger-subtle text-danger py-1 px-2 fs-13">Deactive</span></a>
									<?php } ?>
									</td>





									
								<td>

									 <div class="d-flex gap-2">
                                 <!-- <a href="#!" class="btn btn-light btn-sm"><iconify-icon icon="solar:eye-broken" class="align-middle fs-18"></iconify-icon></a> -->

                                 <a href="<?=base_url("web_admin/service_upload_edit/{$value->id}");?>" class="btn btn-soft-primary btn-sm"><i class="fa fa-edit"></i></a>
                                 
                                 <a href="<?=base_url("web_admin/delete_service_content/{$value->id}");?>" class="btn btn-soft-danger btn-sm"><i class="fa fa-trash-o"></i></a> 
                                 
                                  </div>


									<!-- <a href="<?=base_url("web_admin/service_upload_edit/{$value->id}");?>">Edit</a> | <a href="<?=base_url("web_admin/delete_service_content/{$value->id}");?>">Delete</a> -->

								</td>
							</tr>
							<?php } } ?>
						
						</tbody>
					</table>
				</div>
					</div>
					<!-- /.card-content -->
				</div>
				<!-- /.box-content card white -->
			</div>

		</div>
	</div>
<!-- </div> -->
