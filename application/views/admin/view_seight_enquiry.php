<style type="text/css">
	.error_class{
		color: red;
	}
</style>
<div class="fixed-navbar">
	<div class="pull-left">
		<button type="button" class="menu-mobile-button glyphicon glyphicon-menu-hamburger js__menu_mobile"></button>
		<h1 class="page-title"></h1>
		<!-- /.page-title -->
	</div>
</div>

<div id="wrapper">
	<div class="main-content">
		<div class="row small-spacing">
			

<div class="col-lg-12 col-xs-12">

				<div class="box-content card white">
						
					<h4 class="box-title">Domestic City Enquiry</h4>
						<br>
						<!-- <a href="<?//=base_url("web_admin/add_register"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light" style="float: right; margin-right: 20px;">Create Registration</button></a> -->
					
					<!-- /.box-title -->
			<div class="col-xs-12">
					<div class="card-content">
						<div class="box-content">
					<table id="example-edit" class="display" style="width: 100%">
						<thead>
							<tr>
								
								<th>Pack</th>
								<th> Name</th>
								<th>Contact</th>
								<th>Address</th>
								<th>Email</th>
								<th>City</th>
								<!-- <th>Unit of time(Sec)</th> -->
								<th>State</th>
								<th>Date</th>
								<th>View</th>
								<th>Action</th>
							</tr>
						</thead>
						
						<tbody>
							<?php if($contact){ ?>
							<?php foreach ($contact as $key => $value) {
							?>
							<?php if($value->pack == 'Destination Tour'){ ?>
							<tr>
							
									

									<td><?=$value->pack; ?></td>
									<td><?=$value->name; ?></td>
									<td><?=$value->contact; ?></td>
									<td><?=$value->address; ?></td>
									<td><?=$value->email; ?></td>
									<td><?=$value->city; ?></td>
									<td><?=$value->state; ?></td>
									<td><?=$value->e_date; ?></td>
									<td><a href="<?=base_url('web_admin/views_detail/').$value->id ?>">View Details</a></td>

								
								
								
								
								<td> <a href="<?=base_url("web_admin/delete_seightenquiry/{$value->id}");?>">Delete</a></td>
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
