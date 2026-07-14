<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Phòng - Homestay</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn { padding: 6px 12px; text-decoration: none; color: white; border-radius: 4px; font-size: 14px; }
        .btn-add { background-color: #4CAF50; display: inline-block; margin-bottom: 10px; }
        .btn-edit { background-color: #2196F3; }
        .btn-delete { background-color: #f44336; }
    </style>
</head>
<body>

    <h2>Danh sách Phòng Homestay</h2>
    <a href="index.php?controller=room&action=create" class="btn btn-add">+ Thêm phòng mới</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên phòng</th>
                <th>Loại phòng</th>
                <th>Giá/Đêm</th>
                <th>Sức chứa</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rooms)): ?>
                <?php foreach ($rooms as $room): ?>
                    <tr>
                        <td><?php echo $room['room_id']; ?></td>
                        <td><?php echo $room['room_name']; ?></td>
                        <td><?php echo $room['type_name'] ?? 'Chưa phân loại'; ?></td>
                        <td><?php echo number_format($room['price'], 0, ',', '.'); ?> VNĐ</td>
                        <td><?php echo $room['capacity']; ?> người</td>
                        <td>
                            <?php 
                                if ($room['status'] == 'trong') echo 'Còn trống';
                                elseif ($room['status'] == 'da_dat') echo 'Đã đặt';
                                else echo 'Đang sửa';
                            ?>
                        </td>
                        <td>
                            <a href="index.php?controller=room&action=edit&id=<?php echo $room['room_id']; ?>" class="btn btn-edit">Sửa</a>
                            <a href="index.php?controller=room&action=delete&id=<?php echo $room['room_id']; ?>" class="btn btn-delete" onclick="return confirm('Bạn có chắc chắn muốn xóa phòng này?');">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Chưa có dữ liệu phòng trong hệ thống.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>