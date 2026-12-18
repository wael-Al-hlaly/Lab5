
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['account_type'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>لوحة التحكم</h1>

    <h3>
        مرحباً بك يا <?= htmlspecialchars($username) ?>
    </h3>

    <div class="dashboard">

        <a href="add_product.php" class="dashboard-btn">
            إضافة منتج
        </a>

        <a href="users.php" class="dashboard-btn">
            إدارة المستخدمين
        </a>

        <a href="products.php" class="dashboard-btn">
            عرض المنتجات
        </a>

        <a href="logout.php" class="dashboard-btn logout">
            تسجيل خروج
        </a>

    </div>

</div>

</body>
</html>
