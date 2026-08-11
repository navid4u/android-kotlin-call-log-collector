<?php
declare(strict_types=1);
require_once dirname(__DIR__,2).'/src/bootstrap.php';require_once dirname(__DIR__,2).'/src/auth.php';require_admin();

function export_digits(string $v):string{return strtr(trim($v),['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9']);}
function export_bound(string $v):?string{$v=preg_replace('/[\s()\-]/u','',export_digits($v))??'';if(str_starts_with($v,'09'))$v='+98'.substr($v,1);elseif(str_starts_with($v,'0098'))$v='+'.substr($v,2);return preg_match('/^\+989[0-9]{0,9}$/',$v)?$v:null;}

$where=[];$args=[];$all=!empty($_GET['all']);
if(!$all){
 if($exact=normalize_phone($_GET['exact']??'')){$where[]='phone=?';$args[]=$exact;}
 elseif($prefix=export_bound((string)($_GET['prefix']??''))){$where[]='phone LIKE ?';$args[]=$prefix.'%';}
 if($from=export_bound((string)($_GET['from']??''))){$where[]='phone>=?';$args[]=$from;}
 if($to=export_bound((string)($_GET['to']??''))){$where[]='phone<=?';$args[]=$to;}
}

set_time_limit(0);header('Content-Type: text/csv; charset=utf-8');header('X-Content-Type-Options: nosniff');header('Content-Disposition: attachment; filename="niksa-callsync-'.($all?'all':'filtered').'-'.gmdate('Ymd-His').'.csv"');
$out=fopen('php://output','wb');if($out===false){http_response_code(500);exit;}
fwrite($out,"\xEF\xBB\xBF");fputcsv($out,['phone']);
$pdo=db();$pdo->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY,false);$stmt=$pdo->prepare('SELECT phone FROM phone_numbers'.($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY phone ASC');$stmt->execute($args);
while($row=$stmt->fetch(PDO::FETCH_NUM)){fputcsv($out,$row);if(ftell($out)%65536<128)flush();}
fclose($out);
