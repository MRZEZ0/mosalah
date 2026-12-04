<?php
require_once 'config.php';
if (logged_in()) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = db()->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([trim((string)($_POST['username'] ?? ''))]);
    $user = $stmt->fetch();
    if ($user && password_verify((string)($_POST['password'] ?? ''), $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$user['id'], 'username'=>$user['username'], 'name'=>$user['name'], 'role'=>$user['role']];
        header('Location: dashboard.php'); exit;
    }
    $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
}
header_html('تسجيل الدخول');
?>
<section class="login card"><h1>تسجيل الدخول</h1><p class="muted">ادخل بيانات حسابك للمتابعة</p>
<?php if ($error): ?><div class="error"><?=e($error)?></div><?php endif; ?>
<form method="post"><?=csrf_field()?>
<label>اسم المستخدم<input name="username" required autocomplete="username"></label>
<label>كلمة المرور<input type="password" name="password" required autocomplete="current-password"></label>
<button class="primary">دخول</button></form></section>
<?php footer_html(); ?>
