<?php 

$Id= $_GET['pid'];


include 'dbconnection.php';




            $conn = OpenCon();


            
            $sql = "UPDATE testimonies SET status='approved' WHERE Id='$Id'";
            
            if ($conn->query($sql) === TRUE) {
                echo "<script>window.open('PendingTestimony.php','_self')</script>";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
            
            CloseCon($conn);


?>