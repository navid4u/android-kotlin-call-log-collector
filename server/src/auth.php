<?php
declare(strict_types=1);
function start_admin_session():void{if(session_status()===PHP_SESSION_NONE){session_name('callsync_admin');session_set_cookie_params(['httponly'=>true,'secure'=>(($_SERVER['HTTPS']??'')==='on'),'samesite'=>'Strict','path'=>'/admin']);session_start();}}
function require_admin():void{start_admin_session();if(empty($_SESSION['admin'])){header('Location: /admin/login');exit;}}
function e(string $v):string{return htmlspecialchars($v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}

