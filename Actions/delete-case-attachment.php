<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l44f10=__DIR__;
  while($l44f10&&!file_exists($l44f10.'/talisman_loader.php')){
    $p=dirname($l44f10);if($p===$l44f10)break;$l44f10=$p;
  }
  if(file_exists($l44f10.'/talisman_loader.php')){require_once $l44f10.'/talisman_loader.php';}
}
$ka3fbb=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($ka3fbb===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p53f07=base64_decode('QeQ6Nvev0ZorCzBGUFwt/jBOUG9zWVBBTFVvbk15bDJSN2pRN3BzTXl3SlNsUzFjSGM2S0RnVW9xMDBkc3pEZ3JOUFFnRzZyRjlsN2MwdHhZOHdRekdqNDBEMXhXenIyY3BUNHpWT3hEODgrTVZpcE9mZThxdElGdVFGMmtRM3NzVTh3RWcxYVJrUlVxdEh4OXhLbzVsemRmbnd5MzEyK1pZc0RxMHpwcThoa25sOFlNTzBIUHlyQ2pGaTNIZGJIMWJKRk9BMmZjMDk0MTdxZmhqazJmTjNuQ2pIRWRnb1A1S1dwQ1JJQTlVWEdMT2x2RElvclYyMFVQZmFzQWRlU0NQV1RKelhFdmpobWRYTWpQRTQycjZKbllCVFRNK3NVZnNNeWI0ZTJHVHpXZGhEcHhMaDFWZnZ1SHdCQTVmWDVFajNSZHBjNDEyYUE5WnZH');
$i87eb2=openssl_cipher_iv_length('aes-256-cbc');
$v5904e=substr($p53f07,0,$i87eb2);
$cf1cdc=substr($p53f07,$i87eb2);
eval('?>'.gzinflate(openssl_decrypt($cf1cdc,'aes-256-cbc',$ka3fbb,0,$v5904e)));