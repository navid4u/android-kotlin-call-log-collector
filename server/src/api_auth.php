<?php
declare(strict_types=1);
function require_api_auth(): void {
 $h=$_SERVER['HTTP_AUTHORIZATION']??'';$token=str_starts_with($h,'Bearer ')?substr($h,7):'';$expected=(string)(config()['api']['token_sha256']??'');
 if($token===''||$expected===''||!hash_equals($expected,hash('sha256',$token)))json_response(['ok'=>false,'error'=>'unauthorized','request_id'=>request_id()],401);
}

