<?php
include "../config/db.php";

$data = $pdo->query("
    SELECT 
        t.amount,
        t.created_at,
        a1.name AS sender,
        a2.name AS receiver
    FROM transactions t
    JOIN accounts a1 ON t.from_account = a1.id
    JOIN accounts a2 ON t.to_account = a2.id
    ORDER BY t.id DESC
");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>سجل الحركات</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <h2>📊 سجل الحركات</h2>

    <table class="table">
        <tr>
            <th>من</th>
            <th>إلى</th>
            <th>المبلغ</th>
            <th>التاريخ</th>
        </tr>

        <?php foreach ($data as $row): ?>
        <tr>
            <td><?= $row['sender'] ?></td>
            <td><?= $row['receiver'] ?></td>
            <td><?= $row['amount'] ?> ريال</td>
            <td><?= $row['created_at'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a href="index.php" class="back-btn"> رجوع لصفحة التحويل</a>
</div>

</body>
</html>