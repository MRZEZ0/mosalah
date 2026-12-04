<?php
require_once 'config.php'; require_login();
$me = $_SESSION['user'];
if ($me['role'] === 'admin') {
    $rows = db()->query("SELECT a.*,u.name,u.username FROM attendance a JOIN users u ON u.id=a.user_id ORDER BY a.work_date DESC,a.created_at DESC LIMIT 250")->fetchAll();
    $summary = db()->query("SELECT u.name, SUM(CASE WHEN a.status='worked' THEN CASE WHEN a.work_date IS NOT NULL THEN 1 ELSE 0 END ELSE 0 END) AS work_days, SUM(CASE WHEN a.status='absent' THEN 1 ELSE 0 END) AS absent_days FROM users u LEFT JOIN attendance a ON a.user_id=u.id WHERE u.role='technician' GROUP BY u.id ORDER BY u.id")->fetchAll();
    header_html('لوحة الإدارة');
?>
<h1>لوحة الإدارة</h1>
<p class="muted">متابعة الحضور والإجازات وسجل الفنيين.</p>
<div class="cards">
<?php foreach ($summary as $s): ?><div class="card"><h3><?=e($s['name'])?></h3><div class="stats"><span>أيام الحضور <b><?= (int)$s['work_days']?></b></span><span>أيام الغياب <b><?= (int)$s['absent_days']?></b></span></div></div><?php endforeach; ?>
</div>
<div class="card"><h2>سجل الحضور</h2><div class="table-wrap"><table><thead><tr><th>الفني</th><th>التاريخ</th><th>الحالة</th><th>الحساب</th><th>ملاحظة</th></tr></thead><tbody>
<?php foreach ($rows as $r): $holiday=day_off_for($r['username'],$r['work_date']); $credit=$r['status']==='worked'?($holiday?2:1):0; ?>
<tr><td><?=e($r['name'])?></td><td><?=e($r['work_date'])?></td><td><span class="pill <?=$r['status']==='worked'?'green':'red'?>"><?=$r['status']==='worked'?'اشتغل':'منزلش'?></span></td><td><?=$credit?> يوم</td><td><?=e((string)$r['note'])?></td></tr>
<?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="5">لا توجد سجلات حتى الآن.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="card"><h2>جدول الإجازات</h2><p>التبادل يبدأ من السبت 5 ديسمبر 2026: الأسبوع الأول محمد الجمعة ويوسف السبت، ثم يتبادلان كل أسبوع.</p></div>
<?php
} else {
    $today = date('Y-m-d');
    $stmt = db()->prepare('SELECT * FROM attendance WHERE user_id=? AND work_date=?');
    $stmt->execute([$me['id'],$today]); $existing=$stmt->fetch();
    $recent = db()->prepare('SELECT * FROM attendance WHERE user_id=? ORDER BY work_date DESC LIMIT 20');
    $recent->execute([$me['id']]); $history=$recent->fetchAll();
    $off = day_off_for($me['username'],$today);
    header_html('تسجيل الحضور');
?>
<h1>أهلاً <?=e($me['name'])?></h1>
<div class="card">
<h2>تسجيل حضور اليوم</h2><p>تاريخ اليوم: <strong><?=e($today)?></strong></p>
<?php if ($off): ?><div class="notice">النهارده يوم إجازتك حسب جدول التبادل. لو اشتغلت هيتحسب لك يومين.</div><?php endif; ?>
<?php if ($existing): ?><p>تم تسجيل اليوم بالفعل: <span class="pill <?=$existing['status']==='worked'?'green':'red'?>"><?=$existing['status']==='worked'?'اشتغلت':'منزلتش'?></span></p><p class="muted">لو محتاج تصحيح التسجيل، تواصل مع المدير.</p>
<?php else: ?>
<form method="post" action="save_attendance.php"><?=csrf_field()?>
<label>حالة اليوم<select name="status" required><option value="worked">اشتغلت النهارده</option><option value="absent">منزلتش النهارده</option></select></label>
<label>ملاحظة (اختياري)<textarea name="note" maxlength="500" placeholder="اكتب ملاحظة لو حابب"></textarea></label>
<button class="primary">حفظ تسجيل اليوم</button></form>
<?php endif; ?>
</div>
<div class="card"><h2>آخر تسجيلاتي</h2><div class="table-wrap"><table><thead><tr><th>التاريخ</th><th>الحالة</th><th>الحساب</th></tr></thead><tbody>
<?php foreach($history as $r): $holiday=day_off_for($me['username'],$r['work_date']); $credit=$r['status']==='worked'?($holiday?2:1):0; ?>
<tr><td><?=e($r['work_date'])?></td><td><?=$r['status']==='worked'?'اشتغلت':'منزلتش'?></td><td><?=$credit?> يوم</td></tr>
<?php endforeach; ?>
<?php if(!$history): ?><tr><td colspan="3">لسه مفيش تسجيلات.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php } footer_html(); ?>
