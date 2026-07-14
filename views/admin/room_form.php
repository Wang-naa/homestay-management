<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($room) ? 'Sửa thông tin phòng' : 'Thêm phòng mới'; ?> - Homestay</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"], select, textarea { 
            width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px;
        }
        .btn { padding: 10px 15px; border: none; color: white; cursor: pointer; border-radius: 4px; font-size: 14px; text-decoration: none;}
        .btn-save { background-color: #4CAF50; }
        .btn-cancel { background-color: #f44336; display: inline-block; text-align: center;}
        .error-msg { color: red; margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>

    <h2><?php echo isset($room) ? 'Chỉnh sửa phòng: ' . $room['room_name'] : 'Thêm phòng mới'; ?></h2>

    <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>

    <form action="index.php?controller=room&action=<?php echo isset($room) ? 'edit&id='.$room['room_id'] : 'create'; ?>" method="POST">
        
        <div class="form-group">
            <label>Tên phòng:</label>
            <input type="text" name="room_name" value="<?php echo isset($room) ? $room['room_name'] : ''; ?>" required>
        </div>

        <div class="form-group">
            <label>Loại phòng:</label>
            <select name="type_id" required>
                <option value="1" <?php echo (isset($room) && $room['type_id'] == 1) ? 'selected' : ''; ?>>Phòng Đơn</option>
                <option value="2" <?php echo (isset($room) && $room['type_id'] == 2) ? 'selected' : ''; ?>>Phòng Đôi</option>
                <option value="3" <?php echo (isset($room) && $room['type_id'] == 3) ? 'selected' : ''; ?>>Phòng Gia Đình</option>
            </select>
        </div>

        <div class="form-group">
            <label>Giá / Đêm (VNĐ):</label>
            <input type="number" name="price" value="<?php echo isset($room) ? $room['price'] : ''; ?>" required>
        </div>

        <div class="form-group">
            <label>Sức chứa (Người):</label>
            <input type="number" name="capacity" value="<?php echo isset($room) ? $room['capacity'] : ''; ?>" required>
        </div>

        <div class="form-group">
            <label>Mô tả tiện nghi:</label>
            <textarea name="description" rows="4"><?php echo isset($room) ? $room['description'] : ''; ?></textarea>
        </div>

        <div class="form-group">
            <label>Trạng thái:</label>
            <select name="status">
                <option value="trong" <?php echo (isset($room) && $room['status'] == 'trong') ? 'selected' : ''; ?>>Còn trống</option>
                <option value="da_dat" <?php echo (isset($room) && $room['status'] == 'da_dat') ? 'selected' : ''; ?>>Đã đặt</option>
                <option value="dang_sua" <?php echo (isset($room) && $room['status'] == 'dang_sua') ? 'selected' : ''; ?>>Đang sửa chữa</option>
            </select>
        </div>

        <input type="hidden" name="old_image" value="<?php echo isset($room) ? $room['image_url'] : 'default.jpg'; ?>">

        <button type="submit" class="btn btn-save">Lưu dữ liệu</button>
        <a href="index.php?controller=room&action=index" class="btn btn-cancel">Hủy bỏ</a>
    </form>

</body>
</html>