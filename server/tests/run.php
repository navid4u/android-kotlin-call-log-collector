<?php
declare(strict_types=1);require __DIR__.'/../src/phone_normalizer.php';
$c=[['09121234567','+989121234567'],['+989121234567','+989121234567'],['00989121234567','+989121234567'],['989121234567','+989121234567'],['9121234567','+989121234567'],['۰۹۱۲ ۱۲۳ ۴۵۶۷','+989121234567'],['(0912) 123-4567','+989121234567'],['tel:+98 912.123.4567','+989121234567'],['٠٩١٢١٢٣٤٥٦٧','+989121234567'],['02112345678',null],['Private',null],['+12025550123',null],['*123#',null]];
foreach($c as [$i,$e]){$actual=normalize_phone($i);if($actual!==$e){fwrite(STDERR,"FAILED input=".json_encode($i,JSON_UNESCAPED_UNICODE)." expected=".json_encode($e)." actual=".json_encode($actual)."\n");exit(1);}}echo "Normalization tests passed\n";
