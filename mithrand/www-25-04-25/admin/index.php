<?php include'header.php'; 



$conn = OpenCon();



     $get_posts = "select * from orders";
 
     $run_posts = mysqli_query($conn,$get_posts);
     

     $counter=0;
 
     while($row_posts = mysqli_fetch_array($run_posts)) {
     
    // $pid = $row_posts['Id'];
    // $testimony = $row_posts['testimony'];
    // $university = $row_posts['university'];
    // $country = $row_posts['country'];
    // $status = $row_posts['status'];

    $counter=$counter+1;

}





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
                                            <h5>Dashboard</h5>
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

                                             <!-- product profit start -->
                                            
                                            <div class="col-xl-3 col-md-6">
                                                <div class="card prod-p-card card-blue">
                                                    <div class="card-body">
                                                        <div class="row align-items-center m-b-30">
                                                            <div class="col">
                                                                <h6 class="m-b-5 text-white">Total Sales</h6>
                                                            <h3 class="m-b-0 f-w-700 text-white"><?php echo $counter; ?></h3>
                                                            </div>
                                                            <div class="col-auto">
                                                                <i class="fas fa-database text-c-blue f-18"></i>
                                                            </div>
                                                        </div>
                                                      <!--   <p class="m-b-0 text-white"><span class="label label-primary m-r-10">+12%</span>From Previous Month</p> -->
                                                    </div>
                                                </div>
                                            </div>
                                            
                                          <!--   <div class="col-xl-3 col-md-6">
                                                <div class="card prod-p-card card-yellow">
                                                    <div class="card-body">
                                                        <div class="row align-items-center m-b-30">
                                                            <div class="col">
                                                                <h6 class="m-b-5 text-white">Product Sold</h6>
                                                                <h3 class="m-b-0 f-w-700 text-white">6,784</h3>
                                                            </div>
                                                            <div class="col-auto">
                                                                <i class="fas fa-tags text-c-yellow f-18"></i>
                                                            </div>
                                                        </div>
                                                        <p class="m-b-0 text-white"><span class="label label-warning m-r-10">+52%</span>From Previous Month</p>
                                                    </div>
                                                </div>
                                            </div> -->
                                            <!-- product profit end -->


                                         

                                      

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
