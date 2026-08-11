<?php
declare(strict_types=1);require_once dirname(__DIR__,2).'/src/bootstrap.php';require_once dirname(__DIR__,2).'/src/auth.php';require_once dirname(__DIR__,2).'/src/csrf.php';require_admin();if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}require_csrf();$phones=array_values(array_unique(array_filter(array_map('normalize_phone',$_POST['phones']??[]))));if($phones){$s=db()->prepare('DELETE FROM phone_numbers WHERE phone IN ('.implode(',',array_fill(0,count($phones),'?')).')');$s->execute($phones);}header('Location: /admin/numbers.php');

