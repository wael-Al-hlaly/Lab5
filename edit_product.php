
<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['account_type'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die('المنتج غير موجود');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['product_name'] ?? '');
    $price = $_POST['price'] ?? '';
    $discount = $_POST['discount_coupon'] ?? '';
    $remaining = $_POST['remaining_amount'] ?? '';

    if (
        $name === '' ||
        !is_numeric($price) || $price < 0 ||
        !is_numeric($discount) || $discount < 0 ||
        !is_numeric($remaining) || $remaining < 0
    ) {

        $error = 'يرجى إدخال بيانات صحيحة';

    } else {

        $imageName = $product['image'];

        
        if (isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

            $allowed = ['image/jpeg', 'image/png', 'image/webp'];

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {

                $error = 'حدث خطأ أثناء رفع الصورة';

            } elseif ($_FILES['image']['size'] > 2 * 1024 * 1024) {

                $error = 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت';

            } else {

                $type = mime_content_type($_FILES['image']['tmp_name']);

                if (!in_array($type, $allowed, true)) {

                    $error = 'نوع الصورة غير مسموح';

                } else {

                    $extensions = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp'
                    ];

                    $newImage = uniqid('product_', true) . '.' . $extensions[$type];

                    if (!move_uploaded_file(
                        $_FILES['image']['tmp_name'],
                        'uploads/' . $newImage
                    )) {

                        $error = 'تعذر حفظ الصورة';

                    } else {

                        $imageName = $newImage;
                    }
                }
            }
        }

        if ($error === '') {

            $update = $pdo->prepare(
                "UPDATE products SET
                product_name = ?,
                price = ?,
                discount_coupon = ?,
                remaining_amount = ?,
                image = ?
                WHERE id = ?"
            );

            $update->execute([
                $name,
                $price,
                $discount,
                $remaining,
                $imageName,
                $id
            ]);

            
            if (
                $imageName !== $product['image'] &&
                !empty($product['image']) &&
                is_file('uploads/' . $product['image'])
            ) {
                unlink('uploads/' . $product['image']);
            }

            header('Location: products.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المنتج</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="form-card">

        <h2>تعديل المنتج</h2>

        <?php if ($error !== ''): ?>
            <div class="alert danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id"
                   value="<?= $product['id'] ?>">

            <label>اسم المنتج</label>
            <input type="text" name="product_name"
                   value="<?= htmlspecialchars($_POST['product_name'] ?? $product['product_name']) ?>"
                   required>

            <label>سعر المنتج</label>
            <input type="number" name="price" step="0.01" min="0"
                   value="<?= htmlspecialchars($_POST['price'] ?? $product['price']) ?>"
                   required>

            <label>كوبون الخصم</label>
            <input type="number" name="discount_coupon" step="0.01" min="0"
                   value="<?= htmlspecialchars($_POST['discount_coupon'] ?? $product['discount_coupon']) ?>"
                   required>

            <label>المبلغ المتبقي</label>
            <input type="number" name="remaining_amount" step="0.01" min="0"
                   value="<?= htmlspecialchars($_POST['remaining_amount'] ?? $product['remaining_amount']) ?>"
                   required>

            <label>صورة المنتج الجديدة</label>
            <input type="file" name="image"
                   accept="image/jpeg,image/png,image/webp">

            <button type="submit">تحديث المنتج</button>

        </form>

        <a href="products.php">العودة إلى المنتجات</a>

    </div>

</div>

</body>
</html>
