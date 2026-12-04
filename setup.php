<?php
require_once 'config.php';
try {
    $pdo = db();
    $users = [
        ['admin', 'admin12345', 'المدير', 'admin'],
        ['mohamed', 'Mohamed123', 'محمد كوري', 'technician'],
        ['youssef', 'Youssef123', 'يوسف إبراهيم', 'technician'],
    ];
    $stmt = $pdo->prepare('INSERT IGNORE INTO users (username,password_hash,name,role) VALUES (?,?,?,?)');
    foreach ($users as $u) $stmt->execute([$u[0], password_hash($u[1], PASSWORD_DEFAULT), $u[2], $u[3]]);
    echo '<meta charset="utf-8"><div dir="rtl" style="font-family:Arial;padding:30px"><h2>تم تجهيز الحسابات</h2><p>احذف ملف setup.php الآن من الاستضافة لأسباب أمنية.</p><p>المدير: admin / admin12345</p><p>محمد: mohamed / Mohamed123</p><p>يوسف: youssef / Youssef123</p><a href="index.php">افتح الموقع</a></div>';
} catch (Throwable $e) { http_response_code(500); echo 'تأكد من إعداد قاعدة البيانات في config.php ثم استورد schema.sql. الخطأ: '.htmlspecialchars($e->getMessage()); }
