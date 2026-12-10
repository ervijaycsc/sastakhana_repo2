         <!-- ========== Footer Start ========== -->
               <footer class="footer">
                   <div class="container-fluid">
                       <div class="row">
                           <div class="col-12 text-center">
                               <script>document.write(new Date().getFullYear())</script> &copy; Created by <iconify-icon icon="solar:hearts-bold-duotone" class="fs-18 align-middle text-danger"></iconify-icon> <a
                                   href="#" class="fw-bold footer-text" target="_blank">Sasstakhana</a>
                           </div>
                       </div>
                   </div>
               </footer>
               <!-- ========== Footer End ========== -->



               <!-- Modal -->
               <div class="modal fade compose-mail" id="compose-modal" tabindex="-1" aria-labelledby="compose-modalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                         <div class="modal-content">
                              <div class="modal-header overflow-hidden bg-primary p-2">
                                   <h5 class="modal-title text-white" id="compose-modalLabel">New Message</h5>
                                   <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body p-4">
                                   <div class="overflow-hidden">

                                        <div class="mb-2">
                                             <input type="email" class="form-control" id="toEmail" placeholder="To: ">
                                        </div>
                                        <div class="mb-2">
                                             <input type="text" class="form-control" id="subject" placeholder="Subject ">
                                        </div>

                                        <div class="my-2">
                                             <div id="snow-editor2" style="height: 200px;"></div>
                                        </div>

                                        <div class="d-flex float-end">
                                             <div class="dropdown me-1">
                                                  <a href="javascript:void(0);" class="dropdown-toggle arrow-none btn btn-light" data-bs-toggle="dropdown" aria-expanded="false">
                                                       <i class="ri-more-2-fill fs-18"></i>
                                                  </a>
                                                  <div class="dropdown-menu dropdown-menu-up">
                                                       <a href="javascript:void(0);" class="dropdown-item">Default to full screen</a>
                                                       <div class="dropdown-divider"></div>
                                                       <a href="javascript:void(0);" class="dropdown-item">Label</a>
                                                       <a href="javascript:void(0);" class="dropdown-item">Palin text mode</a>
                                                       <div class="dropdown-divider"></div>
                                                       <a href="javascript:void(0);" class="dropdown-item">Smart Compose Feedback</a>
                                                  </div>
                                             </div>
                                             <a href="javascript: void(0);" class="btn btn-light compose-close"><i class="ri-delete-bin-line fs-18"></i></a>
                                        </div>
                                        <div>
                                             <a href="javascript: void(0);" class="btn btn-primary">Send</a>
                                        </div>

                                   </div>
                              </div>
                         </div>
                    </div>
               </div>
          </div>
          <!-- ==================================================== -->
          <!-- End Page Content -->
          <!-- ==================================================== -->

     </div>
     <!-- END Wrapper -->
<!--     <script src="<?=base_url('admin_css');?>/assets2/bootstrap/js/bootstrap.min.js"></script>
     <!-- Vendor Javascript (Require in all Page) -->
     <script src="<?=base_url('admin_css/');?>assets/js/vendor.js"></script>

     <!-- App Javascript (Require in all Page) -->
     <script src="<?=base_url('admin_css/');?>assets/js/app.js"></script>

      <!-- <script src="<?=base_url();?>admin_css/assets/scripts/jquery.min.js"></script> -->
      <script type="text/javascript" src="<?php echo base_url();?>admin_css/assets2/ckeditor/ckeditor.js"></script>




           <!-- Vector Map Js -->
     <script src="<?=base_url('admin_css/');?>assets/vendor/jsvectormap/js/jsvectormap.min.js"></script>
     <script src="<?=base_url('admin_css/');?>assets/vendor/jsvectormap/maps/world-merc.js"></script>
     <script src="<?=base_url('admin_css/');?>assets/vendor/jsvectormap/maps/world.js"></script>

     <!-- Dashboard Js -->
     <script src="<?=base_url('admin_css/');?>assets/js/pages/dashboard-analytics.js"></script>
<!--      <script src="<?=base_url('admin_css');?>/assets/plugins/datatables/dataTables-active.js"></script> -->
     <script src="<?=base_url();?>admin_css/assets2/plugin/datatables/media/js/jquery.dataTables.min.js"></script>
  <script src="<?=base_url();?>admin_css/assets2/plugin/datatables/media/js/dataTables.bootstrap.min.js"></script>
  <script src="<?=base_url();?>admin_css/assets2/plugin/editable-table/mindmup-editabletable.js"></script>
  <script src="<?=base_url();?>admin_css/assets2/scripts/datatables.demo.min.js"></script>
  


<script>




    CKEDITOR.replace('tcontent', {
        enterMode: CKEDITOR.ENTER_BR,  // This will replace <p> tags with <br> tags
        shiftEnterMode: CKEDITOR.ENTER_BR  // This will use <br> on Shift + Enter
    });
</script>

<script>
    CKEDITOR.replace('inclusion', {
        enterMode: CKEDITOR.ENTER_BR,  // This will replace <p> tags with <br> tags
        shiftEnterMode: CKEDITOR.ENTER_BR  // This will use <br> on Shift + Enter
    });
</script>

<script>
    CKEDITOR.replace('exclusion', {
        enterMode: CKEDITOR.ENTER_BR,  // This will replace <p> tags with <br> tags
        shiftEnterMode: CKEDITOR.ENTER_BR  // This will use <br> on Shift + Enter
    });
</script>

<script>
    CKEDITOR.replace('short_desc', {
        enterMode: CKEDITOR.ENTER_BR,  // This will replace <p> tags with <br> tags
        shiftEnterMode: CKEDITOR.ENTER_BR  // This will use <br> on Shift + Enter
    });
</script>


<!--<script>
    var editorData = CKEDITOR.instances.editor1.getData();
var cleanedData = editorData.replace(/<p>/g, "").replace(/<\/p>/g, "");
CKEDITOR.instances.editor1.setData(cleanedData);
</script>-->

  <!-- <script src="<?=base_url();?>admin_css/assets2/scripts/jquery.min.js"></script>
  <script src="<?=base_url();?>admin_css/assets2/scripts/modernizr.min.js"></script>
  <script src="<?=base_url();?>admin_css/assets2/plugin/bootstrap/js/bootstrap.min.js"></script>
  <script src="<?=base_url();?>admin_css/assets2/plugin/mCustomScrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
  <script src="<?=base_url();?>admin_css/assets2/plugin/nprogress/nprogress.js"></script>
  <script src="<?=base_url();?>admin_css/assets2/plugin/sweet-alert/sweetalert.min.js"></script>
  <script src="<?=base_url();?>admin_css/assets2/plugin/waves/waves.min.js"></script>




  <script src="<?=base_url();?>admin_css/assets2/plugin/fullscreen/jquery.fullscreen-min.js"></script> -->

  <!-- Percent Circle -->
<!--   <script src="<?=base_url();?>admin_css/assets2/plugin/percircle/js/percircle.js"></script> -->

  <!-- Google Chart -->
<!--   <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script> -->

  <!-- Chartist Chart -->
<!--   <script src="<?=base_url();?>admin_css/assets2/plugin/chart/chartist/chartist.min.js"></script>
  <script src="<?=base_url();?>admin_css/assets2/scripts/chart.chartist.init.min.js"></script> -->

  <!-- FullCalendar -->
<!--   <script src="<?=base_url();?>admin_css/assets2/plugin/moment/moment.js"></script>
  <script src="<?=base_url();?>admin_css/assets2/plugin/fullcalendar/fullcalendar.min.js"></script>
  <script src="<?=base_url();?>admin_css/assets2/scripts/fullcalendar.init.js"></script>

  <script src="<?=base_url();?>admin_css/assets2/scripts/main.min.js"></script>
  <script src="<?=base_url();?>admin_css/assets2/color-switcher/color-switcher.min.js"></script> -->







 <script>
        // जब पहला ड्रॉपडाउन बदले तो लेबल को अपडेट करें
        $(document).ready(function() {
            $('#cat11').change(function() {
                var selectedValue = $(this).val();
                $.ajax({
                  //  url: 'update_label.php', // PHP फाइल का नाम जो लेबल को प्रोसेस करेगी
                     url:'<?=base_url('web_admin/ajaxdatacat1u');?>', // PHP फाइल का नाम जो लेबल को प्रोसेस करेगी
                    type: 'POST',
                    data: { value: selectedValue },
                    success: function(response) {
                        $('#dropdown2-label').text(response); // दूसरे ड्रॉपडाउन का लेबल अपडेट करें
                    }
                });
            });
        });
    </script>

<script type="text/javascript">

  $(document).ready(function(){

  $('#cat11').on('change', function() {
    
       var catname1 = this.value;

  
      
       $.ajax({
                   url:'<?=base_url('web_admin/ajaxdatacat1');?>',
                   data:{catname1:catname1},
                   type:'post',
                   success:function(data){
                    
                     $('#subcat11').html(data);
                //alert(data);
                   }

        });
});

   $('#subcat11').on('change', function() {
       var subname = this.value;
       //var url = $('#url').val();
       
       $.ajax({
                   url: '<?=base_url('web_admin/ajaxdatacat2');?>',
                   data:{subname:subname},
                   type:'post',
                   success:function(data){
                    //alert(data);
                     $('#subchild1').html(data);
          
                   }

        });

       
});


  });
</script>



<script type="text/javascript">
  $(document).ready(function(){

  $('#cat1').on('change', function() {
    
       var catname1 = this.value;

  
      
       $.ajax({
                   url:'<?=base_url('web_admin/ajaxdatatopcoupan');?>',
                   data:{catname1:catname1},
                   type:'post',
                   success:function(data){
                    
                     $('#subcat1').html(data);
                //alert(data);
                   }

        });
});

   $('#subcat1').on('change', function() {
       var subname = this.value;
       //var url = $('#url').val();
       
       $.ajax({
                   url: '<?=base_url('web_admin/ajaxdatatopcoupan1');?>',
                   data:{subname:subname},
                   type:'post',
                   success:function(data){
                    
                     $('#subchild').html(data);
          
                   }

        });

       
});


  });
</script>


        <script type="text/javascript">
  $(document).ready(function(){

  $('#parameter1').on('change', function() {
       var catname1 = this.value;

       
      
       $.ajax({
                   url:'<?=base_url('health_admin/ajaxdata1para');?>',
                   data:{parameter1:catname1},
                   type:'post',
                   success:function(data){
                    
                     $('#sub').html(data);
                //alert(data);
                   }

        });
});
  });
</script>

 <script type="text/javascript">
  /* get subcategory*/
$(document).ready(function(){

  $('#cast_cat').on('change', function() {
       var catname = this.value;

      //alert(catname);
/*$('#sel2').html('<option value="">-- Select --</option>');*/

       $.ajax({
                   url:'<?=base_url('web_admin/ajaxdata');?>',
                   data:{catname:catname},
                   type:'post',
                   success:function(data){
                    
                     $('#cast_name').html(data);
          
                   }

        });
});
});
</script>

<script type="text/javascript">
  /* get subcategory*/
$(document).ready(function(){

  $('#coupan_cat').on('change', function() {
       var catname = this.value;

      //alert(catname);
/*$('#sel2').html('<option value="">-- Select --</option>');*/

       $.ajax({
                   url:'<?=base_url('web_admin/ajaxdatacoupan');?>',
                   data:{catname:catname},
                   type:'post',
                   success:function(data){
                    
                     $('#coupan_name').html(data);
          
                   }

        });
});
});
</script>




</body>


</html>





</body>
</html>
