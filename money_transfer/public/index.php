<?php 
include "../config/db.php";
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تحويل أموال</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">
    <h2>💸 نظام تحويل أموال</h2>

    <form action="transfer.php" method="POST">

        <label>من حساب</label>
        <select name="from_account" required>
            <?php
            $accounts = $pdo->query("SELECT * FROM accounts");
            foreach ($accounts as $acc) {
                echo "<option value='{$acc['id']}'>
                        {$acc['name']} - {$acc['balance']} ريال
                      </option>";
            }
            ?>
        </select>

        <label>إلى حساب</label>
        <select name="to_account" required>
            <?php
            $accounts = $pdo->query("SELECT * FROM accounts");
            foreach ($accounts as $acc) {
                echo "<option value='{$acc['id']}'>
                        {$acc['name']}
                      </option>";
            }
            ?>
        </select>

        <label>المبلغ</label>
        <input type="number" name="amount" step="0.01" required>

        <button type="submit">تحويل</button>
    </form>
</div>

</body>
</html>