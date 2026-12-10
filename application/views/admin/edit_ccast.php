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
                                <h4 class="mb-0 fw-semibold"> <a href="<?=base_url("web_admin/viewcast_category"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light"> Category List</button></a> </h4>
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
                                             <h4 class="card-title mb-0">Edit Category </h4>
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

						<form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?=base_url("web_admin/edit_ccast/{$user->id}");?>">



						<div class="form-group">

								<label for="inp-type-3" class="col-sm-3 control-label">Category</label>

								

										<?=form_error('cast_cat_name');?>

									<?php $data=array('class'=>'form-control required','name'=>'cast_cat_name','placeholder'=>'Enter Property Category','value'=>$user->name);?>

								<?=form_input($data);?>

								

							</div>



							<!--	<div class="form-group">

								<label for="inp-type-3" class="col-sm-3 control-label">Title</label>

							

										<?=form_error('tname');?>

									<?php $data=array('class'=>'form-control required','name'=>'tname','placeholder'=>'Enter Title','value'=>$user->title);?>

								<?=form_input($data);?>

							

							</div>-->

							



							<!-- <div class="form-group">

								<label for="inp-type-3" class="col-sm-3 control-label">About Property</label>

								<div class="col-sm-9">

										<?=form_error('about_tour');?>

									<?php $data=array('class'=>'form-control required','name'=>'about_tour','placeholder'=>'Enter about property','value'=>$user->about_tour);?>

								<?=form_input($data);?>

								</div>

							</div> -->



						<!-- 	<div class="form-group">

								<label for="inp-type-3" class="col-sm-3 control-label">background Image</label>

								<div class="col-sm-9">



								<input type="file" name="file" class="form-control">

								<img src="<?=base_url(); ?>upload/img/<?=$user->image; ?>" width="100" height="100">

								</div>

							</div>
 -->








						<!-- 	<div class="form-group">

								<label for="inp-type-4" class="col-sm-3 control-label">Description</label>

								<div class="col-sm-9">

									<?=form_error('tcontent');?>

									<?php $data=array('class'=>'ckeditor','name'=>'tcontent','placeholder'=>'Enter Description.','value'=>$user->description);?>

								<?=form_textarea($data);?>

								</div>

							</div> -->

			

						

							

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

