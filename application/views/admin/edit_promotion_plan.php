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
                                <h4 class="mb-0 fw-semibold"><a href="<?=base_url("web_admin/view_promotion_plan"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light" style="float: right; margin-right: 20px;">Promotion Plan List</button></a></h4>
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
                                             <h4 class="card-title mb-0">Edit Promotion Plan </h4>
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

					<div class="card-content">

						<form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?=base_url("web_admin/edit_promotion_plan/{$user->id}");?>">



						    <div class="form-group">

								<label for="inp-type-3" class="col-sm-3 control-label">Name</label>

								<?=form_error('name');?>

									<?php $data=array('class'=>'form-control required','name'=>'name','placeholder'=>'Enter Promotion Plan Name','value'=>$user->name);?>

								<?=form_input($data);?>

							</div>
							
							 <div class="form-group">

								<label for="inp-type-3" class="col-sm-3 control-label">Price</label>

								<?=form_error('price');?>

									<?php $data=array('class'=>'form-control required','name'=>'price','placeholder'=>'Enter Promotion Plan Price','value'=>$user->price);?>

								<?=form_input($data);?>

							</div>
							
							 <div class="form-group">

								<label for="inp-type-3" class="col-sm-3 control-label">No of Days</label>

								<?=form_error('no_of_days');?>

									<?php $data=array('class'=>'form-control required','name'=>'no_of_days','placeholder'=>'Enter Promotion Plan Price','value'=>$user->no_of_days);?>

								<?=form_input($data);?>

							</div>

								<div class="form-group">

								<label for="inp-type-3" class="col-sm-3 control-label">Description</label>

								<div class="col-sm-9">

									<textarea class="ckeditor" name="content"><?=$user->description; ?></textarea>

								</div>

								</div> 





						

							

									<div class="form-group margin-bottom-0">

								<div class="col-sm-offset-3 col-sm-9">

									<input type="submit" name="submit" value="Update" class="btn btn-info btn-sm waves-effect waves-light">

								</div>

							</div>

						</form>

					</div>

					<!-- /.card-content -->

				</div>

				<!-- /.box-content card white -->

			</div>



		</div>

	</div>

</div>

