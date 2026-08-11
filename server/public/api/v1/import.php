<?php
declare(strict_types=1);
require_once dirname(__DIR__,3).'/src/bootstrap.php';require_once dirname(__DIR__,3).'/src/response.php';require_once dirname(__DIR__,3).'/src/api_auth.php';require_api_auth();
if($_SERVER['REQUEST_METHOD']!=='POST')json_response(['ok'=>false,'error'=>'method_not_allowed'],405);
if(!str_contains(strtolower($_SERVER['CONTENT_TYPE']??''),'application/json'))json_response(['ok'=>false,'error'=>'unsupported_media_type'],415);
$raw=file_get_contents('php://input');if($raw===false||strlen($raw)>100000)json_response(['ok'=>false,'error'=>'payload_too_large'],413);
try{$body=json_decode($raw,true,32,JSON_THROW_ON_ERROR);}catch(JsonException $e){json_response(['ok'=>false,'error'=>'invalid_json'],400);}
$numbers=$body['numbers']??null;if(!is_array($numbers))json_response(['ok'=>false,'error'=>'numbers_required'],422);if(count($numbers)>1000)json_response(['ok'=>false,'error'=>'batch_too_large'],413);
$unique=[];$rejected=[];$dupes=0;foreach($numbers as $i=>$n){$p=normalize_phone($n);if($p===null)$rejected[]=$i;elseif(isset($unique[$p]))$dupes++;else$unique[$p]=true;}
$valid=array_keys($unique);$inserted=0;if($valid){$s=db()->prepare('INSERT IGNORE INTO phone_numbers (phone) VALUES '.implode(',',array_fill(0,count($valid),'(?)')));$s->execute($valid);$inserted=$s->rowCount();}
json_response(['ok'=>true,'received'=>count($numbers),'valid_unique'=>count($valid),'duplicate_in_request'=>$dupes,'rejected'=>count($rejected),'inserted'=>$inserted,'existing'=>count($valid)-$inserted,'rejected_indices'=>$rejected]);

