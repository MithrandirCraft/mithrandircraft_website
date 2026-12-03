<?php include'header.php'; 

$orderid=$_GET['id'];

?>




                    <!-- [ navigation menu ] end -->
                    <div class="pcoded-content">
                        <!-- [ breadcrumb ] start -->
                        <div class="page-header card">
                            <div class="row align-items-end">
                                <div class="col-lg-12">
                                    <div class="page-header-title">
                                        <i class="feather icon-home bg-c-blue"></i>
                                        <div class="d-inline">
                                            <h5>All Orders</h5>
                                            <!-- <span>lorem ipsum dolor sit amet, consectetur adipisicing elit</span> -->
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>


                        <!-- [ breadcrumb ] end -->
                        <div class="pcoded-inner-content">
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <div class="page-body">
                                        <!-- [ page content ] start -->
                                       <div class="row">
                                    <div class="col-sm-12">
                                       <!-- Basic Form Inputs card start -->
                                       <div class="card">

         <tbody>
                                                                 

 
              
                                                                   
                                                                    
                                                                </tbody>                                	
                                          
                                          <div class="card-block">
                                             <h4 class="sub-title">Image Upload Form</h4>
                                             <form id="addlicense">
                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Select image</label>
                                                   <div class="col-sm-10">
                                                      <input type="file" name="img" class="form-control">

                                                       
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Select Thumbnail</label>
                                                   <div class="col-sm-10">
                                                      <input type="file" name="thumb" class="form-control">

                                                       
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">Select Category</label>
                                                   <div class="col-sm-10">
                                                     

                                                      <select name="category" class="form-control">
                                                        <option>mithrandircraft</option>
                                                        <option>survival</option>
                                                        <option>Salas</option>
                                                        <option>concursos</option>
                                                          
                                                      </select>

                                                       
                                                </div>
                                            </div>


                                                <div class="form-group row">
                                                  <div class="alert alert-success"  id="alertss"role="alert" style="display: none; width: 100%">
                     Email Send Successfully
                     </div>
                                                   <div class="col-sm-12">
                                                    <center>
                                                      <input type="submit"  id="submi" class="button" value="Upload Image"></center>
                                                   </div>
                                                </div>

                                                
                                               
                                               
                                             </form>
                                             
                                             
                                          </div>
                                       </div>
                                       <!-- Basic Form Inputs card end -->
                                       <!-- Input Grid card start -->
                                     
                                       <!-- Input Grid card end -->
                                       
                                       <!-- Input Alignment card start -->
                                     
                                       <!-- Input Alignment card end -->
                                    </div>
                                 </div>
                                        <!-- [ page content ] end -->
                                    </div>
                                </div>
                            </div>
                        </div>






                    </div>
                    <!-- [ style Customizer ] start -->
                    <div id="styleSelector">
                    </div>
                    <!-- [ style Customizer ] end -->
                </div>
            </div>
        </div>
    </div>
    
   <?php include'footer.php'; ?>


   <script type="text/javascript">
       $( "#addlicense" ).submit(function( event ) {

 var form_data = new FormData(document.querySelector('#addlicense')); 

 

 $.ajax({
                       url: "addimageajax.php",
                  type: "POST",
                  data:  form_data,
                  contentType: false,
                       cache: false,
                  processData:false,
                  beforeSend : function()
                  
                  {
               
              
                   $("#submi").attr("value","Please Wait");
                   
               
                  },
                  success: function(data)
                    {

                       
                         $("#submi").attr("value","Image Uploaded");
                      $("#alertss").css("display","block").delay(3000).fadeOut();
                    
                    // window.location.href = "allimages.php";
                    // }                 
                  location.reload();
                  },
                   error: function(e) 
                    {
                       
                    }          
      });

return false;
});

   </script>
</body>

</html>
