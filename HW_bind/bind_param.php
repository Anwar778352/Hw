<?php
//  bindParam يأخذ القيمة الحالية للمتغير وقت التنفيذ

$pdo = new PDO("mysql:host=localhost;dbname=anwar", "root", "");

$name = "Anwar";

// تحضير الاستعلام
$stmt = $pdo->prepare("INSERT INTO users (name) VALUES (:name)");

// ربط المتغير نفسه
$stmt->bindParam(':name', $name);

// تغيير المتغير قبل التنفيذ
$name = "khaled";

// تنفيذ الاستعلام
$stmt->execute();

// النتيجة: سيتم إدخال "khaled"
?>