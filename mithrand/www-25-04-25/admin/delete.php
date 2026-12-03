<?php


include 'dbconnection.php';


$id = $_GET['id'];


          

            $conn = OpenCon();


          

            
            $sql = "DELETE FROM images WHERE id='$id'";
            
            if ($conn->query($sql) === TRUE) {
               // echo "New record created successfully";


                 echo "<script>window.open('allimages.php','_self')</script>";



            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
            
            CloseCon($conn);
           
        
                    
                
        



?>