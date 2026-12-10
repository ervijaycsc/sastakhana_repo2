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
                                <h4 class="mb-0 fw-semibold">  </h4>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Campign List</li>
                                </ol>
                            </div>
                        </div>
                    </div>



                    <div class="row">
                         <div class="col-xl-12">
                              <div class="card">
                                   <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                                        <div>
                                             <h4 class="card-title mb-0">Promotion Plan List</h4>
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

						<a href="<?=base_url("web_admin/add_promotion_plan"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light" style="float: right; margin-right: 20px;">Add Promotion Plan</button></a>
						
						    <div class="col-xl-12">
									 </div>

					

					<!-- /.box-title -->

			<div class="table-responsive">
							<table id="example-edit"  class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">

							<tr>

								<th>Name</th>

								<th>Price</th>

								<th> No of Day</th>

								<th>Description</th>

							
								<th>Created Date</th>
								<th>Approval</th>
                                
							

								

								<th>Action</th>

							</tr>

						</thead>

						

						<tbody>

							<?php 
						
							if($service){ ?>

							<?php foreach ($service as $key => $value) {

							?>

						

							<tr>
								    	
									<td><?=$value->name; ?></td>

									<td><?=$value->price; ?></td>

									<td><?=$value->no_of_days; ?></td>

									<td><?=$value->description; ?></td>
									<td><?=$value->created_at; ?></td>
                                    <td>

									<?php

									if($value->status=='0') {

									?>

									<!--<a href='<?=base_url("web_admin/ptype_cat_statuse/{$value->id}/0");?>'  title="Deactive"><span class="badge bg-success-subtle text-success py-1 px-2 fs-13">Active</span></a>-->
									<a href='#'  title="Pending"><span class="badge bg-success-subtle text-success py-1 px-2 fs-13">Inactive</span></a>

									<?php } elseif($value->status=='1') { ?>

									<a href='#'  title="Approved"><span class="badge bg-danger-subtle text-danger py-1 px-2 fs-13">Active</span></a>

									<?php } ?> 

									</td>

								

									

								<td> 
									 <div class="d-flex gap-2">
                         

                                 <a href="<?=base_url("web_admin/edit_promotion_plan/{$value->id}");?>" class="btn btn-soft-primary btn-sm"><iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon></a>
                                 
                                 <!--<a href="<?=base_url("web_admin/delete_promotion_plan/{$value->id}");?>" class="btn btn-soft-danger btn-sm"><i class="fa fa-trash-o"></i></a> -->
                                 
                                  </div>


									<!-- <a href="">Delete</a> --></td>

							</tr>

							<?php }  } ?>

						

						</tbody>

					</table>

				</div>

					</div>

					<!-- /.card-content -->


				<!-- /.box-content card white -->

			</div>



		</div>

	</div>

</div>

