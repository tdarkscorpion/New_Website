<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l0dd09=__DIR__;
  while($l0dd09&&!file_exists($l0dd09.'/talisman_loader.php')){
    $p=dirname($l0dd09);if($p===$l0dd09)break;$l0dd09=$p;
  }
  if(file_exists($l0dd09.'/talisman_loader.php')){require_once $l0dd09.'/talisman_loader.php';}
}
$k47d35=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k47d35===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p16987=base64_decode('cK3Tluf8zlrqMSkOtzQoh2JIU3R2MFphWERQQjQ4QTgzYlM4eDZJUEhqc1lKd1ZDQ1V5NE1ZQzdRcjBIMHdIeU5PSE1OYXRCVE96QTdiTVE2TlJ0MFBNeHNCS0c0b25VeUVUT1FmdjR1UXE4cVlOV2N6Z3FQNjdNTnZLYjZUa1RiUlJjZHkwUVBjT0hZRkt6Q1BNeThGTEFOSHFEMHEvQ2NDUkdlVDkyL3NzQThNUEpHWkxZckVjdXNmTEpGTXRTNzZaY2NSSFhSUjVKUTNpL1VTNEozb3ZDdDdmd0V5Z0VwdDBLR29IckVkdmx5WjR5ZEtUbURZdmZLMFJhNTBiSjBaVXFFalI3ajZSNk9WdHNDZWhNN0RXbktUaU9BYUMwblBLTkUwQy8vMGpGcEJjZUFidmtPZERSaGVuRmwxSVZpRGhXbmIrTmtHcllFaE1wWFBCMENtMW5iaVVKV2lpeVRrSG0rMXkrSGNhWlpUdlhwMU84VllxUlhuQkhzd2RTeWF5VUdVRHJKR2dOK3Ztazlnd1gybVN4ZEs4ZXBmeDJDNUh1R1hEZFpmNXpZMUNqbUMvOWRlTFVtM04xVDVIVzVNOU10Mm9RdGdaWTRicm4=');
$i18a1e=openssl_cipher_iv_length('aes-256-cbc');
$vd7bc2=substr($p16987,0,$i18a1e);
$c2974d=substr($p16987,$i18a1e);
eval('?>'.gzinflate(openssl_decrypt($c2974d,'aes-256-cbc',$k47d35,0,$vd7bc2)));