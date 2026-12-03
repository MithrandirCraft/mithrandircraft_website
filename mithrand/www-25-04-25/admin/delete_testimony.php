<?php 

$Id= $_GET['pid'];


include 'dbconnection.php';




            $conn = OpenCon();


            
            $sql = "DELETE FROM testimonies WHERE Id='$Id'";
            
            if ($conn->query($sql) === TRUE) {
                echo "<script>window.open('AllTestimonies.php','_self')</script>";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
            
            CloseCon($conn);


?>