<?php
declare(strict_types=1);
require_once dirname(__DIR__,2).'/src/bootstrap.php';
require_once dirname(__DIR__,2).'/src/auth.php';
start_admin_session();
if (!empty($_SESSION['admin'])) { header('Location: /admin/'); exit; }
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $a=config()['admin'];
 if(hash_equals((string)$a['username'],trim((string)($_POST['username']??''))) && password_verify((string)($_POST['password']??''),(string)$a['password_hash'])){
  session_regenerate_id(true);$_SESSION['admin']=true;header('Location: /admin/');exit;
 }
 usleep(350000);$error='نام کاربری یا گذرواژه صحیح نیست.';
}
?><!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>ورود — CallSync</title><link rel="stylesheet" href="/admin/assets/style.css"></head>
<body class="login-page"><button class="theme-toggle login-theme" type="button" aria-label="تغییر پوسته">◐</button><main class="login-card"><div class="login-brand"><span class="brand-mark">N</span><div><h1>نیکسا CallSync</h1><p>مرکز مدیریت شماره‌ها</p></div></div><div class="login-copy"><h2>خوش آمدید</h2><p>برای مشاهده و مدیریت امن داده‌ها وارد شوید.</p></div>
<?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif?>
<form method="post" autocomplete="on"><label>نام کاربری<input name="username" autocomplete="username" required autofocus></label><label>گذرواژه<input type="password" name="password" autocomplete="current-password" required></label><button class="button primary wide">ورود به داشبورد</button></form><p class="privacy-note">اطلاعات ورود با Session امن محافظت می‌شود.<br><small>طراحی و توسعه نوید نصرالهی · navidnasrollahi.ir</small></p></main><script src="/admin/assets/app.js"></script></body></html>
