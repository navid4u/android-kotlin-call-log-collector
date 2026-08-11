<?php
declare(strict_types=1);
function csrf_token():string{return $_SESSION['csrf']??=bin2hex(random_bytes(32));}
function require_csrf():void{if(!hash_equals($_SESSION['csrf']??'',(string)($_POST['csrf']??''))){http_response_code(403);exit('درخواست نامعتبر است.');}}

