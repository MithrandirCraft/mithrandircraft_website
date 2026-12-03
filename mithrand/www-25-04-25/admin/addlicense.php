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
                                                                 

                                                                      <?php



// include 'dbconnection.php';

 $conn = OpenCon();



     $get_posts = "select * from orders where Id='$orderid'";
 
     $run_posts = mysqli_query($conn,$get_posts);
 
     while($row_posts = mysqli_fetch_array($run_posts)) {
     
    $license = $row_posts['license'];
    $email = $row_posts['email'];

}
  
?>
 
              
                                                                   
                                                                    
                                                                </tbody>                                	
                                          
                                          <div class="card-block">
                                             <h4 class="sub-title">Add License</h4>
                                             <form id="addlicense">
                                                <div class="form-group row">
                                                   <label class="col-sm-2 col-form-label">License Number</label>
                                                   <div class="col-sm-10">
                                                      <input type="text" name="license" value="<?php echo $license; ?>" class="form-control">

                                                       <input type="hidden" name="orderid" value="<?php echo $orderid; ?>" class="form-control">

                                                       <input type="hidden" name="email" value="<?php echo $email; ?>" class="form-control">
                                                   </div>
                                                </div>


                                                <div class="form-group row">
                                                  <div class="alert alert-success"  id="alertss"role="alert" style="display: none; width: 100%">
                     Email Send Successfully
                     </div>
                                                   <div class="col-sm-12">
                                                    <center>
                                                      <input type="submit"  id="submi" class="button" value="Add License"></center>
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
                       url: "phpmail/mail.php",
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

                       
                         $("#submi").attr("value","license Added");
                      $("#alertss").css("display","block").delay(3000).fadeOut();
                    
                    window.location.href = "AllTestimonies.php";
                    // }                 
                  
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
