<?php
    //bước 1: tạo kết nối
    $conn = mysqli_connect('localhost', 'root', '','giangdayonline');
    //buoc 2: kiem tra ket noi
    if (!$conn){
        die ("ket noi that bai: ".mysqli_connect_error());
    }
    //buoc 3:viet cau truy van
    $sql = "UPDATE Khoa SET TenKhoa = 'UTT-CNTT',
            GhiChu = 'Truong DH Cong nghe GTVT' WHERE MaKhoa=1";
    //buoc 4: thuc hien them record
    if (mysqli_query($conn,$sql)){
        echo "Cap nhat du lieu thanh cong";
    }else{
        echo "Loi: ".$sql . "<br>" . mysqli_error($conn);
    }

    //buoc 5: ngat ket noi
    mysqli_close($conn);
?>