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
						
					<h4 class="box-title">Product</h4>
						<br>
				<a href="<?=base_url("web_admin/viewproduct"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light" style="float: right; margin-right: 20px;">View Product</button></a>
		
				<br><br>

			

					<?php
					if(isset($success)){
						echo "<center><p style='color:green'>$success</p></center>";
					} else if(isset($error)){
						echo "<center><p style='color:red;'>$error</p></center>";
					}
					?>
					<!-- /.box-title -->
					<div class="card-content">
						<form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?=base_url("web_admin/add_product/");?>">

						




<div class="col-md-4">
    <div class="form-group">

     <label for="sel1"><b>Category:</b></label>
    <select class="form-control" id="cat11" name="cat11">
       <option value="">--select--</option>
       <?php if($category){ ?>
       <?php foreach ($category as $key => $categoryvalue) { ?>
       <option value="<?=$categoryvalue->id; ?>"><?=$categoryvalue->cast_cat_name; ?></option>
       <?php }
   } ?>
     </select>
    
  </div>
</div>
<div class="col-md-4">
  <div class="form-group">

     <label for="sel1"><b>Subcategory:</b></label>
    <select class="form-control" id="subcat11" name="subcat11" class="subcategory">
       <option value="">--select--</option>
       
     </select>
    
  </div>
</div>
<div class="col-md-4">
    <div class="form-group">

     <label for="sel1"><b>Subchild:</b></label>
    <select class="form-control" id="subchild1" name="subchild1" class="subchild">
       <option value="">--select--</option>
       
     </select>
    
  </div>
</div>

<!-- <div class="col-md-12">


<div class="form-group">
 <label for="image"><b>Product Image: (Width : 800px , Height : 800px)</b></label>
<input type="file" name="file" >
</div>

</div> -->
 


<div class="col-md-12">


<div class="form-group">
 <label for="image"><b>Product Featured Image:</b></label>
<input type="file" name="file" >
</div>

</div>

<div class="col-md-12">
      <div class="form-group">
  
        <label for="status"><b>Product Title:</b></label>
        
        <input type="text" name="productname" class="form-control" placeholder="Product title" required>

      </div>
</div>
 

<div class="col-md-12">
      <div class="form-group">
  
        <label for="status"><b>Product Content:</b></label>
        
        <textarea class="form-control ckeditor" name="description" ></textarea>

      </div>
</div>


<div class="col-md-4">
  <div class="form-group">
  
  <label for="status"><b>Price:</b></label>
  <input type="number" name="price" id="price" class="form-control" required>

</div>
</div>

<div class="col-md-4">
  <div class="form-group">
  
  <label for="status"><b>Offer Price:</b></label>
  <input type="number" name="offerprice" id="offerprice" class="form-control" required>

</div>
</div>


 <div class="col-md-6">
   <div class="form-group">
  <?php
    $input = array(
      'name' => 'shopby',
      'id'    => 'product_short_name',
      'class' => 'form-control',
    );
  ?>
  
    <label for="imageTitle"><b>Shop By:</b></label><span style="color:red">*</span>
  <?php echo form_input($input);?>
</div>
 </div>
 


<div class="col-md-4">
  <div class="form-group">
  
  <label for="status"><b>Post By:</b></label>
  <input type="text" name="postby" id="postby" class="form-control" required>

</div>
</div>





 
<div class="col-md-12">
    <div class="form-group">
  
      <label for="status"><b>Set as Featured OR Other Deal:</b> </label>
      
      <div class="checkbox">
         <!--   <label><input type="radio" name="feature" value="3" checked> New Product</label> -->
          <label><input type="radio" name="feature" value="1"> Featured Product</label>
         
           <label><input type="radio" name="feature" value="2"> Hot Deal</label>

              <label><input type="radio" name="feature" value="3"> CashBack Deal</label>

               <label><input type="radio" name="feature" value="4"> Advertisment </label>
           <!-- <label><input type="radio" name="feature" value="4"> Latest Deals</label> -->
      </div>


    </div>
</div>


<div class="col-md-12">
    <div class="form-group">
  
      <label for="status"><b>Set as Sponsored Or None:</b> </label>
      
      <div class="checkbox">
         <!--   <label><input type="radio" name="feature" value="3" checked> New Product</label> -->
          <label><input type="radio" name="sponsor" value="1"> Sponsored</label>
            <label><input type="radio" name="sponsor" value="2"> Cashback</label>  
       
           <label><input type="radio" name="sponsor" value="3"> None</label>

            
           <!-- <label><input type="radio" name="feature" value="4"> Latest Deals</label> -->
      </div>


    </div>
</div>

<div class="col-md-4">
  <div class="form-group">
  
  <label for="status"><b>Cash Back Amount:</b></label>
  <input type="text" name="cashback_amount" id="cashback_amount" class="form-control" required>

</div>
</div>

<div class="col-md-4">
  <div class="form-group">
  
  <label for="status"><b>Deal Url:</b></label>
  <input type="text" name="dealurl" id="dealurl" class="form-control" required>

</div>
</div>


<div class="col-md-4">
  <div class="form-group">
  
  <label for="status"><b>Campaign:</b></label>
  <input type="text" name="compaign" id="compaign" class="form-control" required>

</div>
</div>







							
									<div class="form-group margin-bottom-0">
								<div class="col-sm-offset-3 col-sm-9">
							 <input type="submit" name="submit" value="submit" class="btn btn-info btn-sm waves-effect waves-light">
								</div>
							</div>
						</form>
					</div>
					<!-- /.card-content -->
				</div>
				<!-- /.box-content card white -->


		

















