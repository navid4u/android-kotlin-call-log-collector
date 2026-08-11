<?php
declare(strict_types=1);

require_once __DIR__.'/../src/bootstrap.php';

$base = rtrim((string)getenv('CALLSYNC_BASE_URL'), '/');
$token = (string)getenv('CALLSYNC_API_TOKEN');
if ($base === '' || $token === '') {
    fwrite(STDERR, "Set CALLSYNC_BASE_URL and CALLSYNC_API_TOKEN.\n"); exit(2);
}

$phones = ['+989000009801','+989000009802','+989000009803'];
function call_api(string $method,string $url,string $token='',?array $json=null):array {
    $ch=curl_init($url);$headers=[];
    if($token!=='')$headers[]='Authorization: Bearer '.$token;
    if($json!==null){$headers[]='Content-Type: application/json';curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($json));}
    curl_setopt_array($ch,[CURLOPT_CUSTOMREQUEST=>$method,CURLOPT_HTTPHEADER=>$headers,CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>30,CURLOPT_SSL_VERIFYPEER=>true]);
    $body=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);if($body===false)throw new RuntimeException(curl_error($ch));curl_close($ch);return [$status,json_decode($body,true)];
}
function check(bool $ok,string $message):void{if(!$ok)throw new RuntimeException($message);echo "PASS: $message\n";}

$pdo=db();$delete=$pdo->prepare('DELETE FROM phone_numbers WHERE phone IN (?,?,?)');$delete->execute($phones);
try {
    [$status]=call_api('GET',$base.'/api/v1/health');check($status===401,'unauthorized health is rejected');
    [$status,$health]=call_api('GET',$base.'/api/v1/health',$token);check($status===200&&!empty($health['ok']),'authorized health succeeds');
    $payload=['numbers'=>[$phones[0],$phones[0],'09000009802','02112345678']];
    [$status,$first]=call_api('POST',$base.'/api/v1/numbers/import',$token,$payload);check($status===200&&$first['inserted']===2&&$first['existing']===0&&$first['rejected']===1,'first import normalizes, deduplicates and rejects');
    [$status,$second]=call_api('POST',$base.'/api/v1/numbers/import',$token,$payload);check($status===200&&$second['inserted']===0&&$second['existing']===2,'repeated import is idempotent');

    $multi=curl_multi_init();$handles=[];
    for($i=0;$i<8;$i++){$ch=curl_init($base.'/api/v1/numbers/import');curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$token,'Content-Type: application/json'],CURLOPT_POSTFIELDS=>json_encode(['numbers'=>[$phones[2]]]),CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>30,CURLOPT_SSL_VERIFYPEER=>true]);curl_multi_add_handle($multi,$ch);$handles[]=$ch;}
    do{$code=curl_multi_exec($multi,$running);if($running)curl_multi_select($multi,1.0);}while($running&&$code===CURLM_OK);
    foreach($handles as $ch){check((int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE)===200,'concurrent request succeeds');curl_multi_remove_handle($multi,$ch);curl_close($ch);}curl_multi_close($multi);
    $countStmt=$pdo->prepare('SELECT COUNT(*) FROM phone_numbers WHERE phone IN (?,?,?)');$countStmt->execute($phones);check((int)$countStmt->fetchColumn()===3,'concurrency creates exactly one row per phone');
    echo "Integration suite completed successfully.\n";
} finally {
    $delete->execute($phones);
}
