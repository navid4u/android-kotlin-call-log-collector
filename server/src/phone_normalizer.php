<?php
declare(strict_types=1);
function normalize_phone(mixed $input): ?string {
 if(!is_string($input))return null;
 $input=strtr(trim($input),['۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9']);
 $input=preg_replace('/^tel:/i','',$input)??'';
 $input=preg_replace('/[\s()\-\.\x{200c}\x{200f}\x{202a}-\x{202e}]+/u','',$input)??'';
 if(preg_match('/^09[0-9]{9}$/D',$input))$input='+98'.substr($input,1);
 elseif(preg_match('/^00989[0-9]{9}$/D',$input))$input='+'.substr($input,2);
 elseif(preg_match('/^989[0-9]{9}$/D',$input))$input='+'.$input;
 elseif(preg_match('/^9[0-9]{9}$/D',$input))$input='+98'.$input;
 return preg_match('/^\+989[0-9]{9}$/D',$input)?$input:null;
}
