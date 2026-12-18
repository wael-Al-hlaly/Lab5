
<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$isAdmin = $_SESSION['account_type'] === 'admin';

if (isset($_GET['delete']) && $isAdmin) {

    $id = (int) $_GET['delete'];

    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if ($product) {

        $delete = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $delete->execute([$id]);

        if (!empty($product['image']) &&
            is_file('uploads/' . $product['image'])) {
            unlink('uploads/' . $product['image']);
        }
    }

    header('Location: products.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>واجهة المنتجات</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>المنتجات</h1>

    <?php if ($isAdmin): ?>
        <a href="dashboard.php">العودة إلى لوحة التحكم</a>
        <a href="add_product.php">إضافة منتج جديد</a>
    <?php else: ?>
        <h3>مرحباً بك في متجرنا</h3>
        <a href="logout.php">تسجيل الخروج</a>
    <?php endif; ?>

    <div class="cards">

        <?php if (empty($products)): ?>

            <p class="empty">لا توجد منتجات حالياً</p>

        <?php else: ?>

            <?php foreach ($products as $product): ?>

                <article class="card">

                    <div class="card-img">

                        <?php if (!empty($product['image'])): ?>

                            <img src="uploads/<?= htmlspecialchars($product['image']) ?>"
                                 alt="صورة المنتج">

                        <?php else: ?>

                            <span>لا توجد صورة</span>

                        <?php endif; ?>

                    </div>

                    <div class="card-body">

                        <h3>
                            <?= htmlspecialchars($product['product_name']) ?>
                        </h3>

                        <p>السعر: <?= htmlspecialchars($product['price']) ?></p>

                        <p>كوبون الخصم: <?= htmlspecialchars($product['discount_coupon']) ?></p>

                        <p>المبلغ المتبقي: <?= htmlspecialchars($product['remaining_amount']) ?></p>

                        <?php if ($isAdmin): ?>

                            <a class="delete"
                               href="products.php?delete=<?= $product['id'] ?>"
                               onclick="return confirm('هل تريد حذف هذا المنتج؟')">
                               حذف
                            </a>

                            <a href="edit_product.php?id=<?= $product['id'] ?>">
                                تعديل
                            </a>

                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
