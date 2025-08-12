<?php
require_once 'config/database.php';
require_once 'includes/auth_check.php';

// Lấy danh sách phòng và loại phòng, ảnh phòng
$db = getDB();
$rooms = $db->fetchAll("SELECT r.*, t.TypeName, i.RoomImageName FROM Room r
    LEFT JOIN RoomType t ON r.RoomTypeID = t.RoomTypeID
    LEFT JOIN RoomImage i ON r.RoomImageID = i.RoomImageID
    ORDER BY r.RoomID ASC");

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách phòng - Hotel Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .room-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            overflow: hidden;
            transition: transform 0.2s;
        }
        .room-card:hover {
            transform: translateY(-5px);
        }
        .room-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }
        .room-info {
            padding: 20px;
        }
        .room-title {
            font-size: 1.3rem;
            font-weight: 600;
        }
        .room-type {
            font-size: 1rem;
            color: #764ba2;
        }
        .room-price {
            color: #28a745;
            font-weight: bold;
            font-size: 1.1rem;
        }
        .btn-room {
            border-radius: 20px;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hotel"></i> Hotel Management
            </a>
            <div class="navbar-nav ms-auto">
                <?php if (isLoggedIn()): ?>
                    <span class="navbar-text me-3">
                        <i class="fas fa-user"></i> Xin chào, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </span>
                    <a class="nav-link" href="auth/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Đăng xuất
                    </a>
                <?php else: ?>
                    <a class="nav-link" href="auth/login.php">
                        <i class="fas fa-sign-in-alt"></i> Đăng nhập
                    </a>
                    <a class="nav-link" href="auth/register.php">
                        <i class="fas fa-user-plus"></i> Đăng ký
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <div class="container py-5">
        <h2 class="text-center text-white mb-5"><i class="fas fa-bed"></i> Danh sách phòng khách sạn</h2>
        <div class="row">
            <?php foreach ($rooms as $room): ?>
                <div class="col-md-4">
                    <div class="room-card mb-4">
                        <img src="img/<?php echo htmlspecialchars($room['RoomImageName']); ?>" class="room-img" alt="Phòng <?php echo htmlspecialchars($room['RoomNumber']); ?>">
                        <div class="room-info">
                            <div class="room-title">Phòng số: <?php echo htmlspecialchars($room['RoomNumber']); ?></div>
                            <div class="room-type">Loại: <?php echo htmlspecialchars($room['TypeName']); ?></div>
                            <div class="room-price">Giá: <?php echo number_format($room['Price']); ?> VND/đêm</div>
                            <div>Đánh giá: <?php echo htmlspecialchars($room['Rate']); ?>/5</div>
                            <div>Trạng thái: <?php echo htmlspecialchars($room['Status']); ?></div>
                            <div class="mt-3">
                                <a href="room_detail.php?id=<?php echo $room['RoomID']; ?>" class="btn btn-primary btn-room">
                                    <i class="fas fa-info-circle"></i> Chi tiết
                                </a>
                                <a href="booking.php?room_id=<?php echo $room['RoomID']; ?>" class="btn btn-success btn-room">
                                    <i class="fas fa-calendar-check"></i> Đặt phòng
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>