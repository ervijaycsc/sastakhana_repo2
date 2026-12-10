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
                                             <h4 class="card-title mb-0">Campign List</h4>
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

						<!-- <a href="<?//=base_url("web_admin/add_register"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light" style="float: right; margin-right: 20px;">Create Registration</button></a> -->
						
						    <div class="col-xl-12">
					 <form action="<?=base_url('web_admin/excl2');?>" method="GET">
                                        <div class="row">
										<div class="col-md-12">
										    
									 	<div class="col-md-3">
										<div class="form-group">
                                            <label for="exampleName">Date From *</label>
                                           
                                           <input type="date" class="form-control" id="exampleName" name="start_date" aria-describedby="emailHelp" placeholder="">
											<?=form_error('fromdate');?>
                                        </div>
										</div>
										
										
										<div class="col-md-3" style="float:left;">
										<div class="form-group">
                                            <label for="exampleName">Date To *</label>
                                            <input type="date" class="form-control" id="exampleName" name="end_date" aria-describedby="emailHelp" placeholder="">
											<?=form_error('todate');?>
                                        </div>
										</div>
										
										
									 	<div class="col-md-3">
										<div class="form-group">
                                            <label for="exampleName">.</label>
                                           <input type="submit" class="form-control btn btn-success" id="empname" name="submit" value="Download">
										
                                        </div>
									 </div> 
									 </div></div>
									 <!--</div></div>-->
									 </form>
									 </div>

					

					<!-- /.box-title -->

			<div class="table-responsive">
							<table id="example-edit"  class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">

							<tr>

								<th>Marchent Name</th>
								<th>Image</th>

								<th>Campaign Name</th>

								<th> Description</th>

								<th>Start Date</th>

							
								<th>End Date</th>
								<th>Created Date</th>
								<th>Status</th>
								<th>Approval</th>
                                
							

								

								<th>Action</th>

							</tr>

						</thead>

						

						<tbody>

							<?php 
						
							if($service){ ?>

							<?php foreach ($service as $key => $value) {
							    $MarchentName=getdatasingle('tbl_user',array('id'=>$value->user_id));

							?>

						

							<tr>
								    <td><?=$MarchentName->f_name; ?></td>
								    <td><img src="<?=base_url('upload/img/'.$value->image); ?>" width="20"></td>
									<td><?=$value->title; ?></td>

									<td><?=$value->description; ?></td>

									<td><?=$value->start_date; ?></td>

									<td><?=$value->end_date; ?></td>
									<td><?=$value->created_at; ?></td>
									
									 <td>

									 <?php if($value->status=='1') {  ?>
									 <a href='<?=base_url("web_admin/status/{$value->id}/0");?>/campaign/<?=$this->uri->segment(2);?>'  title="Deactive" class="badge bg-success-subtle text-success py-1 px-2 fs-13">Active</a><?php } else { ?>
                                     <a href='<?=base_url("web_admin/status/{$value->id}/1");?>/campaign/<?=$this->uri->segment(2);?>'  title="Active" class="badge bg-success-subtle text-danger py-1 px-2 fs-13">Deactive</a>
									 <?php } ?>

									</td>
											       
                                    <td>

									<?php

									if($value->approved_status=='0') {

									?>

									<!--<a href='<?=base_url("web_admin/ptype_cat_statuse/{$value->id}/0");?>'  title="Deactive"><span class="badge bg-success-subtle text-success py-1 px-2 fs-13">Active</span></a>-->
									<a href='#'  title="Pending"><span class="badge bg-success-subtle text-success py-1 px-2 fs-13">Pending</span></a>

									<?php } elseif($value->approved_status=='1') { ?>

									<a href='#'  title="Approved"><span class="badge bg-danger-subtle text-danger py-1 px-2 fs-13">Approved</span></a>

									<?php } elseif($value->approved_status=='2') { ?>

									<a href='#'  title="Reject"><span class="badge bg-danger-subtle text-danger py-1 px-2 fs-13">Reject</span></a>

									<?php } elseif($value->approved_status=='3') { ?>

									<a href='#'  title="Pause"><span class="badge bg-danger-subtle text-danger py-1 px-2 fs-13">Apouse</span></a>

									<?php } ?> 

									</td>

								

									<!-- <td><a href="<?=base_url('web_admin/view_detail/').$value->id ?>">View Details</a></td> -->

								<td> 
									 <div class="d-flex gap-2">
                                 <!-- <a href="#!" class="btn btn-light btn-sm"><iconify-icon icon="solar:eye-broken" class="align-middle fs-18"></iconify-icon></a> -->

                                <!--  <a href="<?=base_url("web_admin/edit_cast/{$value->id}");?>" class="btn btn-soft-primary btn-sm"><iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon></a> -->
                                 
                                 <a href="<?=base_url("web_admin/delete_packenquiry/{$value->id}");?>" class="btn btn-soft-danger btn-sm"><i class="fa fa-trash-o"></i></a> 
                                 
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

