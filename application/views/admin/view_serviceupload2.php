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
                                <h4 class="mb-0 fw-semibold"> <!-- <a href="<?=base_url("web_admin/add_service_upload"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light">Add Property</button></a> --> </h4>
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
                                             <h4 class="card-title mb-0">Marchent Item List</h4>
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
								<th>Store Name</th>
								<th>Category</th>
							
								<th>Title</th>
								<!--<th>Description</th>-->
						        <th>Price</th>
						        <th>Items Weight</th>
								<th>Time From</th>
								<th>Time To</th>
								
								<th>Photo Gallery</th>
							
							
								<th>Status</th>
								<th>Action</th>
							</tr>
						</thead>
						
						<tbody>
							<?php if($item){ ?>
							<?php foreach ($item as $key => $value) {
							    $userstore=getdatasingle('tbl_user',array('id'=>$value->user_id));
							//	if($value->by_property != 'admin'){
							 ?>
							<tr>
							
							<td><?=$userstore->f_name; ?></td>
								<?php if($category){ ?>
								<?php foreach ($category as $key => $categoryvalue) { ?>
									<?php if($categoryvalue->id == $value->category){ ?>


								<td><?=$categoryvalue->name; ?></td>

							<?php } } } ?>

								<td><?=$value->itemName; ?></td>
								<!--<td><?=$value->itemDescription; ?></td>-->
								<td><?=$value->price; ?></td>
								<td><?=$value->items_weight; ?></td>
								<td><?=$value->pickupTimeFrom; ?></td>
								<td><?=$value->pickupTimeTo; ?></td>
								
								
								<td><a href="<?=base_url("web_admin/add_group/{$value->id}"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light"> Photo gallery</button></a></td>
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

                                 <a href="<?=base_url("web_admin/delete_service_content/{$value->id}");?>" class="btn btn-soft-danger btn-sm"><iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="align-middle fs-18"></iconify-icon></a> 
                                 
                                  </div>

								</td>
							</tr>
							<?php } }  ?>
						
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
