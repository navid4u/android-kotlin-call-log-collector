<?php
declare(strict_types=1);

function admin_header(string $title, string $active = 'dashboard'): void
{
    $items = [
        'dashboard' => ['/admin/', 'داشبورد', '⌂'],
        'numbers' => ['/admin/numbers.php', 'شماره‌ها', '☷'],
        'maintenance' => ['/admin/maintenance.php', 'نگهداری', '⚙'],
    ];
    ?>
    <!doctype html><html lang="fa" dir="rtl"><head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow"><title><?=e($title)?> — CallSync</title>
    <link rel="stylesheet" href="/admin/assets/style.css"></head><body>
    <aside class="sidebar"><a class="brand" href="/admin/"><span class="brand-mark">N</span><span>نیکسا CallSync<small>مرکز مدیریت</small></span></a>
    <nav><?php foreach ($items as $key => [$href,$label,$icon]): ?><a class="<?=$active===$key?'active':''?>" href="<?=$href?>"><span><?=$icon?></span><?=$label?></a><?php endforeach; ?></nav>
    <a class="logout" href="/admin/logout.php">خروج امن</a></aside>
    <div class="shell"><header class="topbar"><div><button class="menu" type="button" aria-label="منو">☰</button><h1><?=e($title)?></h1></div><div class="top-actions"><button class="theme-toggle" type="button" aria-label="تغییر پوسته">◐</button><span class="status"><i></i> سامانه فعال</span></div></header><main>
    <?php
}

function admin_footer(): void
{
    ?><footer>نیکسا CallSync · ذخیره‌سازی حداقلی و امن شماره‌ها <small>طراحی و توسعه <a href="https://navidnasrollahi.ir" target="_blank" rel="noopener">نوید نصرالهی</a></small></footer></main></div>
    <script src="/admin/assets/app.js"></script></body></html><?php
}

function flash_message(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function set_flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
