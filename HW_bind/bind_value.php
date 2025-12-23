<?php
// bindValue يأخذ القيمة وقت الربط

$pdo = new PDO("mysql:host=localhost;dbname=anwar", "root", "");

$name = "Anwar";

// تحضير الاستعلام
$stmt = $pdo->prepare("INSERT INTO users (name) VALUES (:name)");

// ربط القيمة مباشرة
$stmt->bindValue(':name', $name);

// تغيير المتغير بعد الربط
$name = "khaled";

// تنفيذ الاستعلام
$stmt->execute();

// النتيجة: سيتم إدخال "Anwar" وليس "khaled"
?>