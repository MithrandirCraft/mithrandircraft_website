<?php


include 'dbconnection.php';

$category = $_POST['category'];
$img = $_FILES['img']['name'];
$post_image_tmp = $_FILES['img']['tmp_name'];


            move_uploaded_file($post_image_tmp,"../uimages/$img");


            $img_thumb = $_FILES['thumb']['name'];
$post_image_tmp_thumb = $_FILES['thumb']['tmp_name'];


            move_uploaded_file($post_image_tmp_thumb,"../uimages/thumbs/$img_thumb");

            $conn = OpenCon();


          

            
            $sql = "INSERT INTO images (name,category,thumb) VALUES ('$img','$category','$img_thumb')";
            
            if ($conn->query($sql) === TRUE) {
                echo "New record created successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
            
            CloseCon($conn);
           
        
                    
                
        



?>