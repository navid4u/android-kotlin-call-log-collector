<?php
declare(strict_types=1);require __DIR__.'/../src/phone_normalizer.php';
$c=['09121234567'=>'+989121234567','+989121234567'=>'+989121234567','00989121234567'=>'+989121234567','۰۹۱۲ ۱۲۳ ۴۵۶۷'=>'+989121234567','02112345678'=>null,'Private'=>null];
foreach($c as $i=>$e)if(normalize_phone($i)!==$e){fwrite(STDERR,"FAILED\n");exit(1);}echo "Normalization tests passed\n";
