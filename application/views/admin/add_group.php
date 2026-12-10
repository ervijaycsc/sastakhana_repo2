<style type="text/css">

    .error_class{

        color: red;

    }
    .form-group {
    margin-bottom: 1.25rem !important;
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
                                <h4 class="mb-0 fw-semibold"><a href="<?=base_url("web_admin/view_serviceupload"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light">Property List</button></a></h4>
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
                                             <h4 class="card-title mb-0"> Photo Gallery </h4>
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

					
				</div>

				<!-- /.box-content card white -->





				<div class="col-lg-12 col-xs-12">



				<div class="box-content card white">

				

			<div class="table-responsive">
							<table id="example-edit"  class="table align-middle text-nowrap table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">

							<tr>

								

							<!--	<th>title</th>-->

								<th>Image</th>

							
								<th>Action</th>

							</tr>

						</thead>

						

						<tbody>

							<?php if($group){ ?>

							<?php foreach ($group as $key => $value) {

							 ?>

							<tr>

								

								

							<!--	<td><?=$value->agroup; ?></td>-->

								<td><img src="<?=base_url(); ?>upload/img/<?=$value->image; ?>" width="100"></td>

								

							
								<td>

									 <div class="d-flex gap-2">
                                 <!--<a href="<?=base_url("web_admin/edit_group/{$value->package_id}/{$value->id}");?>" class="btn btn-soft-primary btn-sm"><iconify-icon icon="solar:pen-2-broken" class="align-middle fs-18"></iconify-icon></a>-->
                                 
                                 <a href="<?=base_url("web_admin/group_delete/{$value->package_id}/{$value->id}");?>" class="btn btn-soft-danger btn-sm"><iconify-icon icon="solar:trash-bin-minimalistic-2-broken" class="align-middle fs-18"></iconify-icon></a> 
                                 
                                  </div>


									<!-- <a href="">Edit</a> | <a href="">Delete</a> --></td>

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



		</div>

	<!-- </div>

</div> -->













































