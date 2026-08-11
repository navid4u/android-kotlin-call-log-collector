<?php
declare(strict_types=1);
require_once dirname(__DIR__,3).'/src/bootstrap.php';require_once dirname(__DIR__,3).'/src/response.php';require_once dirname(__DIR__,3).'/src/api_auth.php';require_api_auth();
try{db()->query('SELECT 1');json_response(['ok'=>true,'service'=>'CallSync API','version'=>CALLSYNC_VERSION]);}catch(Throwable $e){error_log('health failure request_id='.request_id());json_response(['ok'=>false,'error'=>'service_unavailable','request_id'=>request_id()],503);}

