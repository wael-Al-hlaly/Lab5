
<?php
session_start();
require 'db.php';

// التأكد أن المستخدم مدير
if (!isset($_SESSION['user_id']) || $_SESSION['account_type'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_name = trim($_POST['product_name'] ?? '');
    $price = $_POST['price'] ?? '';
    $discount_coupon = $_POST['discount_coupon'] ?? 0;
    $remaining_amount = $_POST['remaining_amount'] ?? 0;

    if ($product_name === '' || $price === '' || !is_numeric($price)
        || !is_numeric($discount_coupon) || !is_numeric($remaining_amount)) {

        $error = 'يرجى إدخال بيانات صحيحة';

    } else {

        $image_name = null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

            $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                $error = 'حدث خطأ أثناء رفع الصورة';

            } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {
                $error = 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت';

            } else {

                $file_type = mime_content_type($_FILES['image']['tmp_name']);

                if (!in_array($file_type, $allowed_types, true)) {
                    $error = 'يسمح فقط بصور JPG و PNG و WEBP';

                } else {

                    $upload_dir = 'uploads/';

                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }

                    $extension = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp'
                    ][$file_type];

                    $image_name = uniqid('product_', true) . '.' . $extension;

                    if (!move_uploaded_file(
                        $_FILES['image']['tmp_name'],
                        $upload_dir . $image_name
                    )) {
                        $error = 'تعذر حفظ الصورة';
                    }
                }
            }
        }

        if ($error === '') {

            $stmt = $pdo->prepare(
                "INSERT INTO products
                (product_name, price, discount_coupon, remaining_amount, image)
                VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $product_name,
                $price,
                $discount_coupon,
                $remaining_amount,
                $image_name
            ]);

            $success = 'تمت إضافة المنتج بنجاح';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة منتج</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="form-card">

        <h2>إضافة منتج جديد</h2>

        <?php if ($error !== ''): ?>
            <div class="alert danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <div class="alert success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <label>اسم المنتج</label>
            <input type="text" name="product_name" required>

            <label>سعر المنتج</label>
            <input type="number" name="price" step="0.01" min="0" required>

            <label>كوبون الخصم</label>
            <input type="number" name="discount_coupon" step="0.01" min="0" value="0">

            <label>المبلغ المتبقي</label>
            <input type="number" name="remaining_amount" step="0.01" min="0" value="0">

            <label>صورة المنتج</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">

            <button type="submit">حفظ المنتج</button>

        </form>

        <a href="dashboard.php">العودة إلى لوحة التحكم</a>

    </div>

</div>

</body>
</html>
