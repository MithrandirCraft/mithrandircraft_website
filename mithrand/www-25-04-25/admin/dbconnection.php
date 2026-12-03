<?php
 function OpenCon()
    {
    $servername = "mithrandjunaidaa.mysql.db";
   $username = "mithrandjunaidaa";
   $password = "Junaid123";
   $dbname="mithrandjunaidaa";
   $conn = new mysqli($servername, $username, $password, $dbname)or die("Connect failed: %s\n". $conn -> error);
    return $conn;
    }
   function CloseCon($conn)
    {
    $conn -> close();
    }


   
?>