<?php
require_once 'config.php'; require_login(); verify_csrf();
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $old=(string)($_POST['old_password']??''); $new=(string)($_POST['new_password']??''); $confirm=(string)($_POST['confirm_password']??'');
    $stmt=db()->prepare('SELECT password_hash FROM users WHERE id=?'); $stmt->execute([$_SESSION['user']['id']]); $hash=$stmt->fetchColumn();
    if (!password_verify($old,(string)$hash)) $error='كلمة المرور الحالية غير صحيحة.';
    elseif (strlen($new)<8) $error='كلمة المرور الجديدة لازم تكون 8 أحرف على الأقل.';
    elseif ($new!==$confirm) $error='تأكيد كلمة المرور غير مطابق.';
    else { $up=db()->prepare('UPDATE users SET password_hash=? WHERE id=?'); $up->execute([password_hash($new,PASSWORD_DEFAULT),$_SESSION['user']['id']]); flash('تم تغيير كلمة المرور.'); header('Location: dashboard.php'); exit; }
}
header_html('تغيير كلمة المرور');
?>
<div class="card narrow"><h1>تغيير كلمة المرور</h1><?php if($error):?><div class="error"><?=e($error)?></div><?php endif;?>
<form method="post"><?=csrf_field()?>
<label>كلمة المرور الحالية<input type="password" name="old_password" required></label>
<label>كلمة المرور الجديدة<input type="password" name="new_password" minlength="8" required></label>
<label>تأكيد كلمة المرور<input type="password" name="confirm_password" minlength="8" required></label>
<button class="primary">حفظ كلمة المرور</button></form></div>
<?php footer_html(); ?>
