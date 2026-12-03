<?php


include 'dbconnection.php';


$license = $_POST['license'];
$orderid = $_POST['orderid'];
 $useremail = $_POST['email'];
 $email='corammers@gmail.com';

            $conn = OpenCon();

            
            $sql = "UPDATE orders SET license='$license' WHERE Id='$orderid'";
            
            if ($conn->query($sql) === TRUE) {
                echo "New record created successfully";

error_reporting(-1);
ini_set('display_errors', 'On');
set_error_handler("var_dump");


  $to = 'corammers@gmail.com';
    
   
    $email= 'junaidrajpoot143@gmail.com';
   


  
    $headers = "From: " . $email . "\r\n"; // Sender's E-mail
    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

    $message ='<table style="width:100%">
       
        
        <tr><td>Text: </td></tr>

        
        
    </table>';

    if (@mail($to, $email, $message, $headers))
    {
        echo "Mail send successfully";
    }else{
        echo 'failed';
    }




                
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
            
            CloseCon($conn);
           
         
                
        



?>