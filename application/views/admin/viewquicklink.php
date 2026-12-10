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
						
					<h4 class="box-title">Quick Link</h4>
						<br>
				<a href="<?=base_url("web_admin/add_quick"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light" style="float: right; margin-right: 20px;">Add Quick</button></a>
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
								<th>Quick Name</th>
								<th>Quick Url</th>
								
								
								
								<th>Status</th>
								<th>Action</th>
							</tr>
						</thead>
						
						<tbody>
							<?php if($user){ ?>
							<?php foreach ($user as $key => $value) {
							 ?>
							<tr>
							
								<td><?=$value->quick_name; ?></td>
								<td><?=$value->quick_url; ?></td>
								
								
								
								<td>
									<?php
									if($value->status=='1') {
									?>
									<a href='<?=base_url("web_admin/quicklink_statuse/{$value->id}/0");?>'  title="Deactive"><span class="btn btn-success btn-xs"><span class="glyphicon glyphicon-ok"></span></span></a>
									<?php } else { ?>
									<a href='<?=base_url("web_admin/quicklink_statuse/{$value->id}/1");?>'  title="Active"><span class="btn btn-danger btn-xs"><span class="glyphicon glyphicon-remove"></span></span></a>
									<?php } ?>
									</td>
								<td><a href="<?=base_url("web_admin/edit_quick/{$value->id}");?>">Edit</a> | <a href="<?=base_url("web_admin/delete_quick/{$value->id}");?>">Delete</a></td>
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
