<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homestay Khám Phá Cố Đô</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background-color: #f9f9f9; }
        header { background-color: #ff5722; color: white; text-align: center; padding: 1.5rem 0; margin-bottom: 20px;}
        .container { max-width: 1000px; margin: 0 auto; padding: 0 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.3s;}
        .card:hover { transform: translateY(-5px); }
        .card-img { width: 100%; height: 200px; background-color: #ddd; object-fit: cover;}
        .card-body { padding: 15px; }
        .room-title { margin: 0 0 10px; font-size: 1.2rem; color: #333; }
        .price { color: #ff5722; font-weight: bold; font-size: 1.1rem; }
        .status { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; font-weight: bold; margin-top: 10px;}
        .status.trong { background-color: #e8f5e9; color: #2e7d32; }
        .status.da_dat { background-color: #ffebee; color: #c62828; }
        .btn-book { display: block; text-align: center; background-color: #ff5722; color: white; text-decoration: none; padding: 10px; border-radius: 4px; margin-top: 15px; font-weight: bold;}
    </style>
</head>
<body>

    <header>
        <h1>Chào mừng đến với Homestay</h1>
        <p>Tìm và đặt phòng nhanh chóng, tiện lợi</p>
    </header>

    <div class="container">
        <div class="grid">
            <?php if (!empty($rooms)): ?>
                <?php foreach ($rooms as $room): ?>
                    <div class="card">
                        <img src="public/uploads/<?php echo $room['image_url']; ?>" alt="Ảnh phòng" class="card-img" onerror="this.src='https://via.placeholder.com/300x200?text=Room+Image'">
                        
                        <div class="card-body">
                            <h3 class="room-title"><?php echo $room['room_name']; ?></h3>
                            <p>Loại phòng: <strong><?php echo $room['type_name'] ?? 'Chưa cập nhật'; ?></strong></p>
                            <p>Sức chứa: <?php echo $room['capacity']; ?> người</p>
                            <p class="price"><?php echo number_format($room['price'], 0, ',', '.'); ?> VNĐ / Đêm</p>
                            
                            <?php 
                                $statusClass = $room['status'] == 'trong' ? 'trong' : 'da_dat';
                                $statusText = $room['status'] == 'trong' ? 'Còn trống' : ($room['status'] == 'da_dat' ? 'Đã đặt' : 'Đang sửa chữa');
                            ?>
                            <span class="status <?php echo $statusClass; ?>"><?php echo $statusText; ?></span>

                            <?php if ($room['status'] == 'trong'): ?>
                                <a href="index.php?controller=booking&action=create&room_id=<?php echo $room['room_id']; ?>" class="btn-book">Đặt phòng ngay</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                [cite_start]<p>Hiện chưa có phòng nào trong hệ thống[cite: 157].</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>