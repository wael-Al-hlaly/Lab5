
<?php
session_start();
require 'db.php';


if (!isset($_SESSION['user_id']) || $_SESSION['account_type'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $account_type = $_POST['account_type'] ?? '';

    if ($username === '' || $password === '' || $account_type === '') {

        $error = 'يرجى تعبئة جميع الحقول';

    } elseif (!in_array($account_type, ['admin', 'enduser'], true)) {

        $error = 'نوع الحساب غير صحيح';

    } elseif (strlen($password) < 8) {

        $error = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل';

    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {

            $stmt = $pdo->prepare(
                "INSERT INTO users (username, password, account_type)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([
                $username,
                $hashed_password,
                $account_type
            ]);

            $success = 'تم إنشاء الحساب بنجاح';

        } catch (PDOException $e) {

            if ($e->getCode() === '23000') {
                $error = 'اسم المستخدم موجود مسبقاً';
            } else {
                $error = 'حدث خطأ أثناء إنشاء الحساب';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المستخدمين</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="form-card">

        <h2>إدارة المستخدمين</h2>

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

        <form method="POST">

            <label>اسم المستخدم</label>
            <input type="text" name="username" required>

            <label>كلمة السر</label>
            <input type="password" name="password"
                   minlength="8" required>

            <label>نوع الحساب</label>

            <select name="account_type" required>

                <option value="">اختر نوع الحساب</option>

                <option value="admin">admin</option>

                <option value="enduser">enduser</option>

            </select>

            <button type="submit">حفظ المستخدم</button>

        </form>

        <a href="dashboard.php">العودة إلى لوحة التحكم</a>

    </div>

</div>

</body>
</html>
