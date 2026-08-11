<?php
declare(strict_types=1);
require_once dirname(__DIR__,2).'/src/bootstrap.php';
require_once dirname(__DIR__,2).'/src/auth.php';
require_once dirname(__DIR__,2).'/src/admin_view.php';
require_admin();

$pdo = db();
$total = (int)$pdo->query('SELECT COUNT(*) FROM phone_numbers')->fetchColumn();
$dbName = (string)config()['database']['name'];
$dbSizeStmt = $pdo->prepare('SELECT COALESCE(SUM(data_length+index_length),0) FROM information_schema.tables WHERE table_schema=?');
$dbSizeStmt->execute([$dbName]);
$dbBytes = (int)$dbSizeStmt->fetchColumn();
$dbSize = $dbBytes < 1048576 ? number_format($dbBytes/1024,1).' KB' : number_format($dbBytes/1048576,1).' MB';
$first = $pdo->query('SELECT phone FROM phone_numbers ORDER BY phone ASC LIMIT 1')->fetchColumn() ?: '—';
$last = $pdo->query('SELECT phone FROM phone_numbers ORDER BY phone DESC LIMIT 1')->fetchColumn() ?: '—';

admin_header('نمای کلی', 'dashboard');
?>
<section class="hero"><div><p class="eyebrow">وضعیت لحظه‌ای سامانه</p><h2>همه‌چیز آماده دریافت شماره‌هاست</h2><p>داده‌های تکراری در سطح پایگاه داده متوقف می‌شوند و فقط شماره canonical ذخیره می‌شود.</p></div><div class="hero-icon">✓</div></section>
<section class="stats-grid">
 <article class="stat primary"><span class="stat-icon">#</span><div><small>کل شماره‌های یکتا</small><strong><?=number_format($total)?></strong><em>رکورد معتبر</em></div></article>
 <article class="stat"><span class="stat-icon">DB</span><div><small>حجم پایگاه داده</small><strong><?=$dbSize?></strong><em>داده و ایندکس</em></div></article>
 <article class="stat"><span class="stat-icon">API</span><div><small>وضعیت API</small><strong class="healthy">فعال</strong><em>نسخه ۱.۰.۰</em></div></article>
</section>
<section class="content-grid">
 <article class="panel"><div class="panel-head"><div><p class="eyebrow">دامنه داده</p><h3>خلاصه شماره‌ها</h3></div><a class="button ghost" href="/admin/numbers.php">مشاهده همه</a></div>
 <dl class="details"><div><dt>اولین شماره</dt><dd dir="ltr"><?=e((string)$first)?></dd></div><div><dt>آخرین شماره</dt><dd dir="ltr"><?=e((string)$last)?></dd></div><div><dt>ساختار یکتا</dt><dd>Primary Key فعال</dd></div><div><dt>فرمت ذخیره</dt><dd dir="ltr">+989XXXXXXXXX</dd></div></dl></article>
 <article class="panel"><div class="panel-head"><div><p class="eyebrow">سلامت سرویس</p><h3>اجزای زیرساخت</h3></div></div>
 <ul class="health-list"><li><span><i></i>MariaDB</span><b>متصل</b></li><li><span><i></i>PHP API</span><b>آماده</b></li><li><span><i></i>احراز هویت</span><b>فعال</b></li><li><span><i></i>جلوگیری از تکرار</span><b>فعال</b></li></ul></article>
</section>
<?php admin_footer();

