<?php
    $con = mysql_connect("localhost","root","");
    if (!$con){
        die('Could not connect: ' . mysql_error());
    }
    echo "Truy nhap thanh cong";
    //code here
    mysql_close($con);
?>