<?php 

include '../dbconnection.php';

use PHPMailer\PHPMailer\PHPMailer;

use PHPMailer\PHPMailer\SMTP;

use PHPMailer\PHPMailer\Exception;



//Load Composer's autoloader

require 'autoload.php';




// $phrase=$_POST['phrase'];
// $attribu=$_POST['attribu'];



$license = $_POST['license'];
$orderid = $_POST['orderid'];
 $useremail = $_POST['email'];



         $conn = OpenCon();

            
            $sql = "UPDATE orders SET license='$license' WHERE Id='$orderid'";
            
            if ($conn->query($sql) === TRUE) {
                echo "New record created successfully";




                
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
            
            CloseCon($conn);
           


// Instantiation and passing `true` enables exceptions





//Instantiation and passing `true` enables exceptions

$mail = new PHPMailer(true);



try {

    //Server settings

    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output

    $mail->isSMTP();                                            //Send using SMTP

    $mail->Host       = 'corammers.com';                     //Set the SMTP server to send through

    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication

    $mail->Username   = 'ilan@corammers.com';                     //SMTP username

    $mail->Password   = '@J=+Fi}xGh3A';                               //SMTP password

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         //Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged

    $mail->Port       = 587;                                    //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above





     

   //Recipients

    $mail->setFrom('ilan@corammers.com', 'Corammers');

    $mail->addAddress($useremail, 'Customer');     //Add a recipient

    $mail->addAddress('ilan@corammers.com');               //Name is optional

    $mail->addReplyTo('ilan@corammers.com', 'Corammers');

    $mail->addCC('cc@example.com');

    $mail->addBCC('bcc@example.com');





    // Content

    $mail->isHTML(true); // Set email format to HTML




	$mail->Subject = 'New Submission';

   $mail->Body    = '<b>License :'.$license.'</b><br>';







    



    $mail->send();

    echo 'Email Has Been Sent';

} catch (Exception $e) {

    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";

}













?>