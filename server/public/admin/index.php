<?php
declare(strict_types=1);require_once dirname(__DIR__,2).'/src/bootstrap.php';require_once dirname(__DIR__,2).'/src/auth.php';require_admin();$total=(int)db()->query('SELECT COUNT(*) FROM phone_numbers')->fetchColumn();
?><!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width"><link rel="stylesheet" href="/admin/assets/style.css"><header><b>CallSync</b><nav><a href="/admin/">داشبورد</a><a href="/admin/numbers.php">شماره‌ها</a><a href="/admin/logout.php">خروج</a></nav></header><main><h1>داشبورد</h1><section class="card"><small>کل شماره‌های یکتا</small><strong><?=number_format($total)?></strong><p>وضعیت پایگاه داده: فعال</p></section></main></html>

