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
						
					<h4 class="box-title">City</h4>
						<br>
				<a href="<?=base_url("web_admin/add_city"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light" style="float: right; margin-right: 20px;">Add City </button></a>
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
								
								<th>State</th>
								<th>City</th>
								
								
								
							
								<th>Action</th>
							</tr>
						</thead>
						
						<tbody>
							<?php if($cities){ ?>
							<?php foreach ($cities as $key => $value) {
							 ?>
							<tr>
							
								<td><?php if($state){ ?>
								<?php foreach ($state as $key => $svalue) { ?>
								<?php if($svalue->id == $value->state_id){ ?>



								<?= $svalue->name; ?> <?php } } } ?></td>

								


								<td><?=$value->name; ?></td>
								
								
								
								
								<td><a href="<?=base_url("web_admin/edit_city/{$value->id}");?>">Edit</a> | <a href="<?=base_url("web_admin/delete_city/{$value->id}");?>">Delete</a></td>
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
