<style type="text/css">

    .error_class{

        color: red;

    }
    .form-group {
    margin-bottom: 1.25rem !important;
}


.ckeeditor br {
    display: none; /* Br tags ko visually hide kar deta hai */
}


</style>
<script>
        function validateForm(event) {
            // पेज रीलोड रोकें
            event.preventDefault();

            // Input values प्राप्त करें
            const sel = document.getElementById('sel').value
            const meta_title = document.getElementById('meta_title').value.trim();
            const meta_key = document.getElementById('meta_key').value.trim();
            const meta_desc = document.getElementById('meta_desc').value.trim();
            const tname = document.getElementById('tname').value.trim();
          //  const short_desc = document.getElementById('short_desc').value.trim();
          //  const short_desc = document.getElementById('short_desc').value.trim();
     // const short_desc = CKEDITOR.instances['short_desc'].getData().trim();
            const property_type = document.getElementById('property_type').value;
            const city = document.getElementById('city').value;
            const location = document.getElementById('location').value;
            const price = document.getElementById('price').value.trim();
            const eprice = document.getElementById('eprice').value.trim();
            const iframe = document.getElementById('iframe').value.trim();
            const project_detail_ = document.getElementById('project_detail_').value;
            const possession_on = document.getElementById('possession_on').value;
            const duration = document.getElementById('duration').value;
            const help_support = document.getElementById('help_support').value;
            const configuration = document.getElementById('configuration').value;
            const project_status = document.getElementById('project_status').value;

            const youtube_url = document.getElementById('youtube_url').value.trim();
//            const tcontent = document.getElementById('tcontent').value.trim();
  //          const inclusion = document.getElementById('inclusion').value.trim();
    //        const exclusion = document.getElementById('exclusion').value.trim();
            const file = document.getElementById('file').files[0];
            const file2 = document.getElementById('file2').files[0];
            const file3 = document.getElementById('file3').files[0];

            // Validation
            
            if (sel === "") {
                alert("category is required!");
                return false;
            }

            if (meta_title === "") {
                alert("Meta title is required!");
                return false;
            }

            if (meta_key === "") {
                alert("Meta Keyword is required!");
                return false;
            }

            if (meta_desc === "") {
                alert("Meta Description is required!");
                return false;
            }


            if (tname === "") {
                alert("Property Title is required!");
                return false;
            }

            /*if (short_desc === "") {
                alert("overview is required!");
                return false;
            }*/

             if (property_type === "") {
                alert("Property Type is required!");
                return false;
            }


            if (city === "") {
                alert("City is required!");
                return false;
            }

             if (location === "") {
                alert("Location is required!");
                return false;
            }

             if (price === "") {
                alert("Price is required!");
                return false;
            }

            if (eprice === "") {
                alert("Ending Price is required!");
                return false;
            }
            if (iframe === "") {
                alert("iFrame is required!");
                return false;
            }
            if (project_detail_ === "") {
                alert("Property Detail is required!");
                return false;
            }

            if (possession_on === "") {
                alert("Possession On is required!");
                return false;
            }

            if (duration === "") {
                alert("Office space & retail shops is required!");
                return false;
            }
             if (help_support === "") {
                alert("Area is required!");
                return false;
            }
            if (configuration === "") {
                alert("Configuration is required!");
                return false;
            }
             if (project_status === "") {
                alert("Project Status is required!");
                return false;
            }
            if (youtube_url === "") {
                alert("Youtube Url is required!");
                return false;
            }

            /*if (tcontent === "") {
                alert("Specification is required!");
                return false;
            }
            if (inclusion === "") {
                alert("About Developer is required!");
                return false;
            }
            if (exclusion === "") {
                alert("Disclaimer is required!");
                return false;
            }*/


            if (!file) {
                alert("Please upload an Property Image!");
                return false;
            }

            // Validate image type
            const validExtensions = ['image/jpeg', 'image/png', 'image/gif'];
            if (!validExtensions.includes(file.type)) {
                alert("Only 2PG, PNG, and GIF images are allowed!");
                return false;
            }

            // Validate image size (e.g., max 2MB)
            if (file.size > 1 * 1024 * 1024) {
                alert("Image size must not exceed 1MB!");
                return false;
            }
            
            if (!file3) {
                alert("Please upload an Video Thumbnail Image!");
                return false;
            }

            // Validate image type
            const validExtensions3 = ['image/jpeg', 'image/png', 'image/gif'];
            if (!validExtensions3.includes(file3.type)) {
                alert("Only JPG, PNG, and GIF images are allowed!");
                return false;
            }

            // Validate image size (e.g., max 2MB)
            if (file3.size > 1 * 1024 * 1024) {
                alert("Video Thumbnail Image size must not exceed 1MB!");
                return false;
            }

            // अगर सभी वैलिडेशन पास हो जाएं तो फॉर्म सबमिट करें
            document.getElementById('myForm').submit();
        }
    </script>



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
                                <h4 class="mb-0 fw-semibold"><a href="<?=base_url("web_admin/view_serviceupload"); ?>"><button class="btn btn-info btn-sm waves-effect waves-light">Property List</button></a>
                                <a href="<?=base_url("csv_upload"); ?>">
										<button class="btn btn-info btn-sm waves-effect waves-light">Upload Using CSV</button>
									</a>
                                </h4>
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
                                             <h4 class="card-title mb-0">Add Property </h4>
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
					<!-- /.box-title onsubmit="validateDropdown(event)"-->
					<div class="card-content">
						<form class="form-horizontal" name="myForm" id="myForm" method="post" enctype="multipart/form-data" action="https://newkeyshousing.com/web_admin/add_service_upload/" >





							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Category</label>
								<?=form_error('sel');?>
								<!--	<select class="form-control" id="cat11" name="sel" required>-->
									<select class="form-control requird" id="sel" name="sel">
										<!--<option value="">-- Please Select --</option>-->
										<?php if($category){  ?>
											<?php  foreach ($category as $key => $categoryvalue) { 
											if($categoryvalue->id == '30'){
											?>
										<option value="<?=$categoryvalue->id; ?>" <?php if(set_value('sel') == $categoryvalue->id){ echo "selected";}else { echo ""; } ?>><?=$categoryvalue->cast_cat_name; ?></option>
									<?php } } } ?>
									</select>
								
							</div>
							
						


							<!--<div class="form-group">
							    <label id="dropdown2-label" class="col-sm-3 control-label" for="dropdown2"></label>-->
							<!--	<label for="inp-type-3" class="col-sm-3 control-label">SubCategory</label>-->
								<!--<?=form_error('duration');?>
									<select class="form-control" id="subcat11" name="duration">
											<option>-- Please Select --</option>
											
										
									</select>
								
							</div>-->


							<!-- 	<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Tour Type</label>
								<div class="col-sm-9">
									<select class="form-control" id="tourtype" name="tourtype">
											<option>-- Please Select --</option>
										<?php if($typetcategory){ ?>
										<?php foreach ($typetcategory as $key => $typetcategoryvalue) { ?>
											<option value="<?=$typetcategoryvalue->id; ?>"><?=$typetcategoryvalue->cast_cat_name; ?></option>
										<?php } } ?>
										
									</select>
								</div>
							</div> -->

								<!-- 	<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Holiday Category</label>
								<div class="col-sm-9">
									<select class="form-control" id="holiday" name="holiday">
											<option>-- Please Select --</option>
										<?php if($holidaycategory){ ?>
										<?php foreach ($holidaycategory as $key => $holidaycategoryvalue) { ?>
											<option value="<?=$holidaycategoryvalue->id; ?>"><?=$holidaycategoryvalue->cast_cat_name; ?></option>
										<?php } } ?>
										
									</select>
								</div>
							</div> -->


								<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Meta Title</label>
								
										<?=form_error('meta_title');?>
									<?php $data=array('class'=>'form-control','name'=>'meta_title','id'=>'meta_title','placeholder'=>'Enter Meta Title','value'=>set_value('meta_title'),'required');?>
								<?=form_input($data);?>
								
							</div>

								<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Meta Keyword</label>
								
										<?=form_error('meta_key');?>
									<?php $data=array('class'=>'form-control required','name'=>'meta_key','id'=>'meta_key','placeholder'=>'Enter Meta Keyword','value'=>set_value('meta_key'));?>
								<?=form_input($data);?>
								
							</div>


								<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Meta Description</label>
								
								<?=form_error('meta_desc');?>
									<?php $data=array('class'=>'form-control required','name'=>'meta_desc','id'=>'meta_desc','placeholder'=>'Enter Meta Description','value'=>set_value('meta_desc'));?>
								<?=form_input($data);?>
								
							</div>


							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Property Title</label>
								
										<?=form_error('tname');?>
									<?php $data=array('class'=>'form-control required','name'=>'tname','id'=>'tname','placeholder'=>'Enter Property Title','value'=>set_value('tname'));?>
								<?=form_input($data);?>
								
							</div>


								<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Overview</label>
								
								<?=form_error('short_desc');?>
									<?php $data=array('class'=>'','name'=>'short_desc','id'=>'short_desc','placeholder'=>'Enter Short Description Overview','value'=>set_value('short_desc'));?>
									
									<script>
            // Initialize CKEditor
            CKEDITOR.replace('short_desc');
        </script>
        
								<?=form_textarea($data);?>
								
							</div>


							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Property Type</label>
								
								<?=form_error('property_type');?>
								<select name="property_type" id="property_type" class="form-control">
									<option value="">-- Select Project Status --</option>

									<?php $ptype=getdata('ptype_cat_tbl');
									if($ptype){ foreach($ptype as $ptypev){
									 ?>
									<option  value="<?=$ptypev->id; ?>" <?php if(set_value('property_type') == $ptypev->id){ echo "selected";}else { echo ""; } ?> ><?=$ptypev->cast_cat_name; ?></option>
								<?php } } ?>
								</select>

							</div>
							
							
							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">City</label>

								<?=form_error('city');?>
								<select name="city" id="city" class="form-control">
									<option value="">-- Select city --</option>

									<?php $city=getdata('city_cat_tbl');
									if($city){ foreach($city as $cityv){
									 ?>
									<option  value="<?=$cityv->id; ?>" <?php if(set_value('city') == $cityv->id){ echo "selected";}else { echo ""; } ?>><?=$cityv->cast_cat_name; ?></option>
								<?php } } ?>
								</select>

							</div>
							

								<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Location</label>

								<?=form_error('location');?>
								<select name="location" id="location" class="form-control">
									<option value="">-- Select Location --</option>

									<?php $location=getdata('location_cat_tbl');
									if($location){ foreach($location as $locationv){
									 ?>
									<option  value="<?=$locationv->cast_cat_name; ?>" <?php if(set_value('location') == $locationv->cast_cat_name){ echo "selected";}else { echo ""; } ?>><?=$locationv->cast_cat_name; ?></option>
								<?php } } ?>
								</select>


								
										
									<!-- <?php $data=array('class'=>'form-control required','name'=>'location','placeholder'=>'Enter Location','value'=>set_value('location'));?>
									<?=form_input($data);?> -->
								
							</div>

							
							
								<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Staring Price</label>
								
										<?=form_error('price');?>
									<?php $data=array('class'=>'form-control required','name'=>'price','id'=>'price','placeholder'=>'Enter Starting Price eg. 1000000','value'=>set_value('price'));?>
								<?=form_input($data);?>
								
							</div>


								<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Ending Price</label>
								
										<?=form_error('eprice');?>
									<?php $data=array('class'=>'form-control required','name'=>'eprice','id'=>'eprice','placeholder'=>'Enter Ending Price eg. 100000000','value'=>set_value('eprice'));?>
								<?=form_input($data);?>
								
							</div>
							
							
							
							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Location Iframe</label>
								
									<?=form_error('iframe');?>
									<?php $data=array('class'=>'form-control required','name'=>'iframe','id'=>'iframe','placeholder'=>'Enter Location iframe code','value'=>set_value('iframe'));?>
								<?=form_input($data);?>
								
							</div>
							
							
							


							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Project Details</label>
								

									<?=form_error('project_detail_');?>
								<select name="project_detail_" id="project_detail_" class="form-control">
									<option value="">-- Select Project Detail--</option>

									<?php $pdnew=getdata('pd_cat_tbl');
									if($pdnew){ foreach($pdnew as $pdnewv){
									 ?>
									<option  value="<?=$pdnewv->id; ?>" <?php if(set_value('project_detail_') == $pdnewv->id){ echo "selected";}else { echo ""; } ?>><?=$pdnewv->cast_cat_name; ?></option>
								<?php } } ?>
								</select>

							</div>

							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Possession On</label>
								

									<?=form_error('possession_on');?>
								<select name="possession_on" id="possession_on" class="form-control">
									<option value="">-- Select  Possession On --</option>

									<?php $ponew=getdata('po_cat_tbl');
									if($ponew){ foreach($ponew as $ponewv){
									 ?>
									<option value="<?=$ponewv->id; ?>" <?php if(set_value('possession_on') == $ponewv->id){ echo "selected";}else { echo ""; } ?>><?=$ponewv->cast_cat_name; ?></option>
								<?php } } ?>
								</select>

							</div>




								<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Office space & retail shops </label>
								

									<?=form_error('duration');?>
								<select name="duration" id="duration" class="form-control">
									<option value="">-- Select office space & retail shops --</option>

									<?php $bhk=getdata('office_cat_tbl');
									if($bhk){ foreach($bhk as $bhkv){
									 ?>
									<option  value="<?=$bhkv->cast_cat_name; ?>" <?php if(set_value('duration') == $bhkv->cast_cat_name){ echo "selected";}else { echo ""; } ?>><?=$bhkv->cast_cat_name; ?></option>
								<?php } } ?>
								</select>




										<!-- <?=form_error('duration');?>
									<?php $data=array('class'=>'form-control required','name'=>'duration','placeholder'=>'Enter BHK','value'=>set_value('duration'));?>
								<?=form_input($data);?> -->
								
							</div>
						
							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Area</label>
								
								<?=form_error('help_support');?>
								<select name="help_support" id="help_support" class="form-control">
									<option value="">-- Select Area --</option>

									<?php $sq=getdata('sq_cat_tbl');
									if($sq){ foreach($sq as $sqv){
									 ?>
									<option  value="<?=$sqv->ids; ?>" <?php if(set_value('help_support') == $sqv->ids){ echo "selected";}else { echo ""; } ?>><?=$sqv->cast_cat_name; ?></option>
								<?php } } ?>
								</select>




										<!-- <?=form_error('help_support');?>
									<?php $data=array('class'=>'form-control required','name'=>'help_support','placeholder'=>'Enter Square Ft','value'=>set_value('help_support'));?>
								<?=form_input($data);?> -->
								
							</div>

							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label"> Configuration </label>
								
								<?=form_error('configuration');?>
								<select name="configuration" id="configuration" class="form-control">
									<option value="">-- Select Configuration --</option>

									<?php $cf=getdata('cf_cat_tbl');
									if($cf){ foreach($cf as $cfv){
									 ?>
									<option  value="<?=$cfv->id; ?>" <?php if(set_value('configuration') == $cfv->id){ echo "selected";}else { echo ""; } ?>><?=$cfv->cast_cat_name; ?></option>
								<?php } } ?>
								</select>

							</div>




							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Project Status</label>
								
								<?=form_error('project_status');?>
								<select name="project_status" id="project_status" class="form-control">
									<option value="">-- Select Project Status --</option>

									<?php $pstatus=getdata('pstatus_cat_tbl');
									if($pstatus){ foreach($pstatus as $pstatusv){
									 ?>
									<option  value="<?=$pstatusv->id; ?>" <?php if(set_value('project_status') == $pstatusv->id){ echo "selected";}else { echo ""; } ?>><?=$pstatusv->cast_cat_name; ?></option>
								<?php } } ?>
								</select>

							</div>


							

								<!-- <div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Overview</label>
								<div class="col-sm-9">
										<?=form_error('about_tour');?>
									<?php $data=array('class'=>'form-control required','name'=>'about_tour','placeholder'=>'Enter Overview','value'=>set_value('about_tour'));?>
								<?=form_input($data);?>
								</div>
							</div> -->


							



							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Property Image</label>
								

								<input type="file" name="file" id="file" class="form-control">
								<span style="color:red;font-size:11px;">Project Image Diamension : 850 px * 550 px</span>

								
							</div>

							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Brochure</label>
								

								<input type="file" name="file2" id="file2" class="form-control">

								
							</div>



							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Video Thumbnail Image</label>
								<span style="color:red;font-size:11px;">Project Image Diamension : 800 px * 612 px</span>
								

								<input type="file" name="file3" id="file3" class="form-control">

								
							</div>

							<div class="form-group">
								<label for="inp-type-3" class="col-sm-3 control-label">Property Youtube embed vedio url</label>
								

								<input type="text" name="youtube_url" id="youtube_url" placeholder="Enter Youtube Url" class="form-control">

								
							</div>


							
							
							
				 			<div class="form-group">
								<label for="inp-type-4" class="col-sm-3 control-label">Specification</label>
								
									<?=form_error('tcontent');?>
									<?php $data=array('class'=>'ckeditor','name'=>'tcontent','id'=>'tcontent','placeholder'=>'Enter Specification','value'=>set_value('tcontent'));?>
									
									
        
								<?=form_textarea($data);?>
								
							</div>


							<div class="form-group">
								<label for="inp-type-4" class="col-sm-3 control-label">About Developer</label>
								
									<?=form_error('inclusion');?>
									<?php $data=array('class'=>'ckeditor','name'=>'inclusion','id'=>'inclusion','placeholder'=>'Enter About Developer.','value'=>set_value('inclusion'));?>
									
									
								<?=form_textarea($data);?>
								
							</div>

								<div class="form-group">
								<label for="inp-type-4" class="col-sm-3 control-label">Disclaimer</label>
								
									<?=form_error('exclusion');?>
									<?php $data=array('class'=>'ckeditor required','name'=>'exclusion','id'=>'exclusion','placeholder'=>'Enter Disclaimer.','value'=>set_value('exclusion'));?>
									
								<?=form_textarea($data);?>
								
							</div>





							<div class="form-group">
								<label for="inp-type-4" class="col-sm-3 control-label">Amenities</label>
								
							

								<?php $amenities=getdata('vendor_tbl'); ?>
								<?php if($amenities){ foreach($amenities as $amenitiesv){ ?>

								<input type="checkbox" name="amenities[]" value="<?=$amenitiesv->id; ?>"> <?=$amenitiesv->title; ?>	&nbsp;&nbsp;&nbsp;&nbsp;


								<?php } } ?>

								
							</div>




							<!---	<div class="form-group">
								<label for="inp-type-4" class="col-sm-3 control-label">Cancellatio Policy</label>
								<div class="col-sm-9">
									<?=form_error('cancelp');?>
									<?php $data=array('class'=>'ckeditor','name'=>'cancelp','placeholder'=>'Enter Policy.','value'=>set_value('cancelp'));?>
								<?=form_textarea($data);?>
								</div>
							</div>

								<div class="form-group">
								<label for="inp-type-4" class="col-sm-3 control-label">Inner Line Permit</label>
								<div class="col-sm-9">
									<?=form_error('innerline');?>
									<?php $data=array('class'=>'ckeditor','name'=>'innerline','placeholder'=>'Enter Content.','value'=>set_value('innerline'));?>
								<?=form_textarea($data);?>
								</div>
							</div>

								<div class="form-group">
								<label for="inp-type-4" class="col-sm-3 control-label">Accomdation</label>
								<div class="col-sm-9">
									<?=form_error('accomdation');?>
									<?php $data=array('class'=>'ckeditor','name'=>'accomdation','placeholder'=>'Enter Content.','value'=>set_value('accomdation'));?>
								<?=form_textarea($data);?>
								</div>
							</div>



							
								<div class="form-group">
								<label for="inp-type-4" class="col-sm-3 control-label">Other Charges</label>
								<div class="col-sm-9">
									<?=form_error('hcontent');?>
									<?php $data=array('class'=>'ckeditor','name'=>'hcontent','placeholder'=>'Enter Other Content.','value'=>set_value('hcontent'));?>
								<?=form_textarea($data);?>
								</div>
							</div> -->

						

							
									<div class="form-group margin-bottom-0">
								<div class="col-sm-offset-3 col-sm-9">
									<!--<input type="button" name="submit2" value="submit" class="btn btn-info btn-sm waves-effect waves-light">-->
									 <button type="button" onclick="validateForm(event)" class="btn btn-info btn-sm waves-effect waves-light">Submit</button>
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



