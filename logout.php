<?php
session_start();
session_destroy();//huy toan bo session
header("Location: dangnhap.php"); //chn hg ve trang dnhap
exit();
?>