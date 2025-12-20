<?php
    //buoc 1: tao ket noi
    $conn = mysqli_connect('localhost','root','','giangdayonline');
    //buoc 2: kiem tra ket noi
    if (!$conn) {
        die("ket noi that bai: ".mysqli_connect_error());
    }

    //buoc 3: viet cau lenh truy van 
    $sql = "DELETE FROM khoa WHERE MaKhoa=1";
    //buoc 4: thuc hien record
    if (mysqli_query($conn,$sql)){
        echo "xoa du lieu thanh cong";
    }else{
        echo "Loi: ".$sql."<br>".mysqli_error($conn);
    }

    //buoc 5:ngat ket noi
    mysqli_close($conn);
?>