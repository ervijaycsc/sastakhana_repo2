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
                                <h4 class="mb-0 fw-semibold"> </h4>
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
                                             <h4 class="card-title mb-0">Contact Enquiry List</h4>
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

                        <div class="col-xl-12">
					<!-- <form action="<?=base_url('excl');?>" method="GET">
                                        <div class="row">
										<div class="col-md-12">
										    
									 	<div class="col-md-3">
										<div class="form-group">
                                            <label for="exampleName">Date From *</label>
                                           
                                           <input type="date" class="form-control" id="exampleName" name="fromdate" aria-describedby="emailHelp" placeholder="">
											<?=form_error('fromdate');?>
                                        </div>
										</div>
										
										
										<div class="col-md-3" style="float:left;">
										<div class="form-group">
                                            <label for="exampleName">Date To *</label>
                                            <input type="date" class="form-control" id="exampleName" name="todate" aria-describedby="emailHelp" placeholder="">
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
									
									 </form>-->
									 </div>
                                    

					<!-- /.box-title -->

			<div class="table-responsive">
							<table id="dataTableExample2"  class="table align-middle text-nowrap table-hover table-centered mb-0">
                                             <thead class="">

							<tr>

								

								<th> Name</th>

								<th>Type</th>

								<th>Email</th>
								<th>Question Type</th>

								<th>Subject</th> 
								<th>Message</th>

								<th>Date</th>
								<th>Action</th>

							</tr>

						</thead>

						

						<tbody>

							<?php if($contact){ ?>

							<?php foreach ($contact as $key => $value) {
							    $userName=getdatasingle('tbl_user',array('id'=>$value->user_id));
							    $userAgent=getdatasingle('tbl_user',array('agent'=>$value->agent));
							    $userQuestion=getdatasingle('contact_enquiry_question',array('id'=>$value->contact_enquiry_question_id));

							 ?>

							<tr>
							    	<td><?=$userName->f_name; ?></td>

									<td><?php if($userAgent->agent == '1'){ echo "Customer"; } elseif($userAgent->agent == '2') {echo "Merchant";} else { echo "";} ?></td>

									<td><?=$userName->email; ?></td>
									<td><?=$userQuestion->title; ?></td>

									<td><?=$value->subject; ?></td> 

									<td><?=$value->message; ?></td>
									<td><?=$value->created_at; ?></td>
									
									<td>

								 <div class="d-flex gap-2">
                                 
                                 <a href="<?=base_url("web_admin/delete_enquiry/{$value->id}");?>" class="btn btn-soft-danger btn-sm"><i class="fa fa-trash-o"></i></a> 
                                 
                                  </div>

                                   <!-- <a href="">Delete</a> --></td>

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



