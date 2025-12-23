
<?php
include "../config/db.php";

$from   = $_POST['from_account'];
$to     = $_POST['to_account'];
$amount = $_POST['amount'];

if ($from == $to) {
    die(" لا يمكن التحويل لنفس الحساب");
}

$pdo->beginTransaction();

try {
    $stmt = $pdo->prepare("SELECT balance FROM accounts WHERE id=?");
    $stmt->execute([$from]);
    $sender = $stmt->fetch();

    if ($sender['balance'] < $amount) {
        throw new Exception("الرصيد غير كافي");
    }

    $pdo->prepare(
        "UPDATE accounts SET balance = balance - ? WHERE id=?"
    )->execute([$amount, $from]);

    $pdo->prepare(
        "UPDATE accounts SET balance = balance + ? WHERE id=?"
    )->execute([$amount, $to]);

    $pdo->prepare(
        "INSERT INTO transactions (from_account, to_account, amount)
         VALUES (?,?,?)"
    )->execute([$from, $to, $amount]);

    $pdo->commit();

    header("Location: transactions.php");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    echo " فشلت العملية: " . $e->getMessage();
}