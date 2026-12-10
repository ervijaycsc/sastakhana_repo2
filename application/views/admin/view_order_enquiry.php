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
                                    <li class="breadcrumb-item active">Order List</li>
                                </ol>
                            </div>
                        </div>
                    </div>



                    <div class="row">
                         <div class="col-xl-12">
                              <div class="card">
                                   <div class="card-header d-flex justify-content-between align-items-center border-bottom">
                                        <div>
                                             <h4 class="card-title mb-0">Order List</h4>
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
					<!-- <form action="<?=base_url('web_admin/excl2');?>" method="GET">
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
									
									 </form>-->
									 </div>

					

					<!-- /.box-title -->

                			<div class="table-responsive">

                            <table id="example-edit"  class="table align-middle text-nowrap table-hover table-centered mb-0">

                            <thead>
                            <tr>
                                <th>User Name</th>
                                <th>Mobile</th>
                                <th>Order ID</th>
                                <th>Status</th>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            
                            
                            <tbody>
                            
                            <?php foreach($orders as $row){ ?>
                            
                            <tr>
                            
                            <td>
                            <?= $row->f_name ?>
                            </td>
                            
                            <td>
                            <?= $row->mobile ?>
                            </td>
                            
                            <td>
                            <?= $row->unique_order_id ?>
                            </td>
                            
                           <td>
                           <?php

							if($row->order_status=='0') {

							?>

							<!--<a href='<?=base_url("web_admin/ptype_cat_statuse/{$value->id}/0");?>'  title="Deactive"><span class="badge bg-success-subtle text-success py-1 px-2 fs-13">Active</span></a>-->
							<a href='#'  title="Pending"><span class="badge bg-success-subtle text-success py-1 px-2 fs-13">Pending</span></a>

							<?php } elseif($row->order_status=='1') { ?>

							<a href='#'  title="Approved"><span class="badge bg-danger-subtle text-danger py-1 px-2 fs-13">Approved</span></a>

							<?php } elseif($row->order_status=='2') { ?>

							<a href='#'  title="Reject"><span class="badge bg-danger-subtle text-danger py-1 px-2 fs-13">Reject</span></a>

							<?php } elseif($row->order_status=='3') { ?>

							<a href='#'  title="Pause"><span class="badge bg-danger-subtle text-danger py-1 px-2 fs-13">Pause</span></a>

							<?php } ?> 

							</td>
                           
                           
                           
                           <!-- <td>
                            <?= $row->order_status ?>
                            </td>-->
                            
                            <td>
                            <?= $row->items_name ?>
                            </td>
                            
                            <td>
                            <?= $row->qty ?>
                            </td>
                            
                            <td>
                            <?= $row->price ?>
                            </td>
                            
                            <td>
                            <?= $row->payment; ?>
                            </td>
                            
                            
                            <td>
                            
                            <a href="<?= base_url('Web_admin/delete_order/'.$row->order_id) ?>"
                            onclick="return confirm('Delete this order?')"
                            class="btn btn-danger btn-sm">
                            Delete
                            </a>
                            
                            </td>
                            
                            
                            </tr>
                            
                            
                            <?php } ?>
                            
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

