<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt phòng - Homestay</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 500px; margin: auto; }
        .form-group { margin-bottom: 15px; }
        input, textarea { width: 100%; padding: 8px; margin-top: 5px; }
        button { background: #ff5722; color: white; padding: 10px; border: none; width: 100%; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Điền thông tin đặt phòng</h2>
    <form action="index.php?controller=booking&action=create" method="POST">
        <input type="hidden" name="room_id" value="<?php echo $_GET['room_id']; ?>">
        
        <div class="form-group">
            <label>Họ tên:</label>
            <input type="text" name="guest_name" required>
        </div>
        <div class="form-group">
            <label>Số điện thoại:</label>
            <input type="text" name="guest_phone" required>
        </div>
        <div class="form-group">
            <label>Ngày nhận:</label>
            <input type="date" name="check_in_date" required>
        </div>
        <div class="form-group">
            <label>Ngày trả:</label>
            <input type="date" name="check_out_date" required>
        </div>
        <button type="submit">Gửi yêu cầu đặt phòng</button>
    </form>
</body>
</html>