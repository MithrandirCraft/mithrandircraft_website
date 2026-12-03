<?php session_start();

include("dbconnection.php");

$conn = OpenCon();

$email = $_POST['email'];
$password = $_POST['password'];

   $get_posts = "select email,password from admin where email='$email' and password='$password'";
 
     $result = mysqli_query($conn,$get_posts);
 
    if(!$result || mysqli_num_rows($result) <= 0)
    {
       echo "0";
       
    }

    else{
     
      echo "1";

      $_SESSION['adminusername'] = $email;

      echo $email;

    }

 ?> 

