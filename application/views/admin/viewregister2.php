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
                                <h4 class="mb-0 fw-semibold"> <!-- <a href="<?=base_url("web_admin/add_ppcategory"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light" style="float: right; margin-right: 20px;">Add Size (Sq. Ft.)</button></a> --> </h4>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Marchent Listing List</li>
                                </ol>
                            </div>
                        </div>
                    </div>



                    <div class="row">
                         <div class="col-xl-12">
                              <div class="card">
                                   <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                                        <div>
                                             <h4 class="card-title mb-0">Marchent List</h4>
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

			<div class="col-xs-12">

					<div class="card-content">

						<div class="box-content">

					<table id="example-edit" class="display" style="width: 100%">

						<thead>

							<tr>

								

								<th>Type</th>
								<th>Full Name</th>
							<!--	<th>Last Name</th>-->

								<th>Email</th>
								<th>Mobile</th>
								<th>Status</th>

								<th>Action</th>

							</tr>

						</thead>

						

						<tbody>

							<?php if($user){ ?>

							<?php foreach ($user as $key => $value) {
							    if($value->agent =='2'){
							    //$userType=getdatasingle('');

							 ?>

							<tr>
							    <td>
							    <?php if($value->agent == '1'){ 
								echo "Customer";
								 } elseif($value->agent == '2'){
								 echo "Marchent";
								 
								 } else {}?>
								</td>
								<td><?=$value->f_name; ?></td>
								<td><?=$value->email; ?></td>
								<td><?=$value->mobile; ?></td>
	

								<td>

									<?php

									if($value->status=='1') {

									?>

									<a href='<?=base_url("web_admin/packagemember_statuse/{$value->id}/0");?>'  title="Deactive"><span class="badge bg-success-subtle text-success py-1 px-2 fs-13">Active</span></a>

									<?php } else { ?>

									<a href='<?=base_url("web_admin/packagemember_statuse/{$value->id}/1");?>'  title="Active"><span class="badge bg-danger-subtle text-danger py-1 px-2 fs-13">Deactive</span></a>

									<?php } ?>

									</td>

								<td>


									 <div class="d-flex gap-2">
                                  <a href="<?=base_url('web_admin/view_detail/'.$value->id); ?>" class="btn btn-light btn-sm"><iconify-icon icon="solar:eye-broken" class="align-middle fs-18"></iconify-icon></a> 

                                 <a href="<?=base_url("web_admin/delete_register/{$value->id}");?>" class="btn btn-soft-danger btn-sm"><i class="fa fa-trash-o"></i></a> 
                                 
                                  </div>


							</tr>

							<?php } } } ?>

						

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

