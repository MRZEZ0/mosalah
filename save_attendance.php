<?php
require_once 'config.php'; require_login(); verify_csrf();
if ($_SESSION['user']['role'] !== 'technician') { header('Location: dashboard.php'); exit; }
$status = (string)($_POST['status'] ?? '');
if (!in_array($status, ['worked','absent'], true)) { flash('اختار حالة صحيحة.'); header('Location: dashboard.php'); exit; }
$note = trim((string)($_POST['note'] ?? ''));
if (mb_strlen($note) > 500) $note = mb_substr($note,0,500);
try {
    $stmt = db()->prepare('INSERT INTO attendance (user_id,work_date,status,note) VALUES (?,?,?,?)');
    $stmt->execute([$_SESSION['user']['id'], date('Y-m-d'), $status, $note ?: null]);
    flash('تم حفظ تسجيل اليوم بنجاح.');
} catch (PDOException $e) { flash('تم تسجيل اليوم بالفعل أو حدث خطأ.'); }
header('Location: dashboard.php'); exit;
