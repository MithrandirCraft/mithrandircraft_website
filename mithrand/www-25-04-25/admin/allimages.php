<?php include'header.php'; ?>




                    <!-- [ navigation menu ] end -->
                    <div class="pcoded-content">
                        <!-- [ breadcrumb ] start -->
                        <div class="page-header card">
                            <div class="row align-items-end">
                                <div class="col-lg-12">
                                    <div class="page-header-title">
                                        <i class="feather icon-home bg-c-blue"></i>
                                        <div class="d-inline">
                                            <h5>All Images</h5>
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

                                            <div class="col-xl-12 col-md-12">
                                                <div class="card table-card">
                                                    <div class="card-header">
                                                        <h5>All Orders</h5>
                                                        <div class="card-header-right">
                                                            <ul class="list-unstyled card-option">
                                                                <li class="first-opt"><i class="feather icon-chevron-left open-card-option"></i></li>
                                                                <li><i class="feather icon-maximize full-card"></i></li>
                                                                <li><i class="feather icon-minus minimize-card"></i></li>
                                                                <li><i class="feather icon-refresh-cw reload-card"></i></li>
                                                                <li><i class="feather icon-trash close-card"></i></li>
                                                                <li><i class="feather icon-chevron-left open-card-option"></i></li>
                                                            </ul>
                                                        </div>
                                                    </div>



                                                    <div class="card-block">
                                                        <div class="table-responsive">
                                                            <table class="table table-hover m-b-0">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Image</th>

                                                                        <th>Thumbnail</th>

                                                                        <th>Category</th>
                                                                        <!-- <th>Name</th> -->
                                                                        
                                                                        <th>Action</th>
                                                                        
                                                                        
                                                                    </tr>
                                                                </thead>
                                                                <tbody>

                                                                      <?php



// include 'dbconnection.php';

 $conn = OpenCon();



     $get_posts = "select * from images";
 
     $run_posts = mysqli_query($conn,$get_posts);
 
     while($row_posts = mysqli_fetch_array($run_posts)) {
     
    $name = $row_posts['name'];

    $thumb = $row_posts['thumb'];
    $category = $row_posts['category'];

    $id = $row_posts['id'];
   

    


  
  
?>
 

                                                                    <tr>
                                                                        <td><img width="300px" src="../uimages/<?php echo $name; ?>"></td>

                                                                         <td><img width="200px" src="../uimages/thumbs/<?php echo $thumb; ?>"></td>

                                                                          <td><?php echo $category; ?></td>
                                                                        <!-- <td>jhon</td> -->

                                                                        

                                                                        
                                                                   
                                                                       
                                                                        

                                                                     

                                                                      
  
      <td>
  
      <a href="delete.php?id=<?php echo $id; ?>" class="btn btn-small btn-primary" >Delete Image</a>
   
 
  </td>

  
      
  




                                                                    </tr>

                                                                <?php } ?>

                                                                    


                                                                   
                                                                   
                                                                    
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                    </div>
                                                </div>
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
</body>

</html>
