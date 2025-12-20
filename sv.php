<?php
// Bước 1. Kết nối CSDL
$conn = mysqli_connect('localhost', 'root', '', 'GiangDayOnline');
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

// Bước 2. Tạo câu truy vấn
$sql = "SELECT id, HoTen, NgaySinh FROM sinhvien";

// Bước 3. Thực thi câu truy vấn và gán vào $result
$result = mysqli_query($conn, $sql);

// Bước 4. Xử lý dữ liệu trả về
// Kiểm tra số lượng record trả về có lớn hơn 0
if (mysqli_num_rows($result) > 0) {
    echo "<h2>Danh Sách Sinh Viên</h2>";
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Họ Tên</th><th>Ngày Sinh</th></tr>";
    
    // Sử dụng vòng lặp while để lặp kết quả
    while ($row = mysqli_fetch_assoc($result)) {
        
        // HIỂN THỊ DỮ LIỆU ĐÚNG TÊN CỘT
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["HoTen"] . "</td>";
        echo "<td>" . $row["NgaySinh"] . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";

} else {
    echo "Không có record nào trong bảng sinh viên.";
}

// Bước 5. Ngắt kết nối
mysqli_close($conn);

?>
