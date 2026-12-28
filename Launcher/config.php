<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $la103f=__DIR__;
  while($la103f&&!file_exists($la103f.'/talisman_loader.php')){
    $p=dirname($la103f);if($p===$la103f)break;$la103f=$p;
  }
  if(file_exists($la103f.'/talisman_loader.php')){require_once $la103f.'/talisman_loader.php';}
}
$k7e840=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k7e840===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p45971=base64_decode('ds0JuGPJfe0/rlb3vKwp4lY3eVFqWjBLVmF4NW5aRDFTeUN1OGNiZWJRU2JxMEk5eGRzZ0dJOXRMRmdiYzBJTkdEU2lQQUdiOUdHMFRSQXBlY3Z2TnAyL2lWNXE5Y3daKzZvQXovUWVZcVUxQTcrVGdyNU9iMUJEYy93MWhQMkJudGtEVnFDOTlaWE1HLzZvZzhXY0FkanNBWGdycG5scjR2OUVsb1Y3bXdFV2kxS2J4OHFPZ2gzSlBKL3BOYkRYU1dmbzFJd3phUnVKU1J3dzZRbjIzajZ0SzNYUy9zMEJZWXBKY1VuV1k0MEFnTGFSclA0RjQ1MXpWSEZzVmRWYmRyUzRsb0V4dTBjdjduaStxR2tQSzk1SUFwa0k5TnhIMnhMekQ2UE5OMmtLOWw4eXkxSm5JaEhqRTJnPQ==');
$iea826=openssl_cipher_iv_length('aes-256-cbc');
$vf1ae6=substr($p45971,0,$iea826);
$c91b08=substr($p45971,$iea826);
eval('?>'.gzinflate(openssl_decrypt($c91b08,'aes-256-cbc',$k7e840,0,$vf1ae6)));