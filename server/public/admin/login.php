<?php
declare(strict_types=1);require_once dirname(__DIR__,2).'/src/bootstrap.php';require_once dirname(__DIR__,2).'/src/auth.php';start_admin_session();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){$a=config()['admin'];if(hash_equals((string)$a['username'],(string)($_POST['username']??''))&&password_verify((string)($_POST['password']??''),(string)$a['password_hash'])){session_regenerate_id(true);$_SESSION['admin']=true;header('Location: /admin/');exit;}$error='نام کاربری یا گذرواژه نادرست است.';}
?><!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><link rel="stylesheet" href="/admin/assets/style.css"><main class="login"><h1>CallSync</h1><?php if($error):?><p class="error"><?=e($error)?></p><?php endif?><form method="post"><label>نام کاربری<input name="username" required></label><label>گذرواژه<input type="password" name="password" required></label><button>ورود</button></form></main></html>

