<?php
    session_start(); //bdau session
    //ktra neu user da dnhap
    if (!isset($_SESSION["username"])){
        //header("Location: dangnhap.php");//chn hg ve trang dnhap
        echo "Chua co session";
        exit();
    }
    else{
        echo "Da co session ".$_SESSION["username"];
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chao mung</title>
</head>
<body>
    <h2>Xin chao, <?php echo $_SESSION["username"]; ?>!</h2>
    <p>Chao mung ban da dang nhap.</p>
    <a href="logout.php">Dang xuat</a>
</body>
</html>