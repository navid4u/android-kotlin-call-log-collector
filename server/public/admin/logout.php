<?php
declare(strict_types=1);require_once dirname(__DIR__,2).'/src/auth.php';start_admin_session();$_SESSION=[];session_destroy();header('Location: /admin/login');

