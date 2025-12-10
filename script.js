function validateForm(event) {
    // Ngăn form submit mặc định (vì ta sẽ xử lý bằng JavaScript)
    event.preventDefault(); 

    // Lấy giá trị từ các trường nhập liệu
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    
    // Lấy thẻ div dùng để hiển thị thông báo
    const messageDiv = document.getElementById('message');

    // Xóa nội dung và lớp CSS cũ (nếu có)
    messageDiv.textContent = '';
    messageDiv.className = ''; 

    // Kiểm tra (Validation Logic)
    if (username === '' || password === '') {
        // Trường hợp 1: Username hoặc Password bị bỏ trống
        messageDiv.textContent = 'Vui lòng nhập đầy đủ Tên người dùng và Mật khẩu!';
        messageDiv.className = 'error'; // Áp dụng lớp CSS màu đỏ
    } else {
        // Trường hợp 2: Đã nhập đầy đủ (Giả định validate thành công)
        // Trong thực tế, bạn sẽ gửi dữ liệu này đến server để xác thực
        messageDiv.textContent = 'Đăng nhập thành công!';
        messageDiv.className = 'success'; // Áp dụng lớp CSS màu xanh
        
        // Bạn có thể thêm lệnh chuyển hướng người dùng sau khi đăng nhập thành công ở đây
        // Ví dụ: window.location.href = 'trang_chu.html';
    }

    // Luôn trả về false để ngăn form submit lại sau khi validation
    return false;
}