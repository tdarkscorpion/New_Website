<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $ld4827=__DIR__;
  while($ld4827&&!file_exists($ld4827.'/talisman_loader.php')){
    $p=dirname($ld4827);if($p===$ld4827)break;$ld4827=$p;
  }
  if(file_exists($ld4827.'/talisman_loader.php')){require_once $ld4827.'/talisman_loader.php';}
}
$k01e43=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k01e43===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p65b98=base64_decode('oFh3pY+elun923bgJgObe2pNVjNqQlNhUTJ4WEplbWFYTnB5V2p0TDdTeWdXZS9WQnNpd0ZPcGhwTks1TVlwaUczMVNQWXRqVVdUaHcxcGoveXdDZGR6R083NDVNeHpEK3hSbm0ydmV4VGRNZXUyM0w4aUdVN2VscDRTUnVFdlFUQUhBMW0vOVp0WVBCQThzSXE2aHpaVVpRbkRIQmNTSnJPQVM3Z0Vyc1dmNi92b2NBME55aEE1cTNlV3NWc3lUellvL2Z2LzJDY0Vjcm5aSEF0eFY3NEQvWE1SejJTZ0dZV2RSNklMc05QNXptQXdaeXVSeTlHakdaWEtZSk43Z285NnFxS2hydWxWRWxOV0xxMVowZlkwZUw4WWVTamtPN3ZTSHJ1cUs0TDhSOXNhUmNmZlBVcGZMQ3p0czl0QkxORkJETXZ2YWV5a1MyY0IwTGhoak9RQ2JWVm5NZmREalpKZEFZV3lubU5aR2I1V3pQMXUxTWV3Z3hxRkIyek1STDcwTDdUQnVmNDhpODVmcmpjSC9EVXRqamt4SE81R2RuV1hPTFp6L2srWDhaTUt5Mk9EQm0wUi9iV1AzMmRacFp2RFl0ZlRVZk45NTdNTm1CbUZTVlZ5TGlmTmhwN0tUN2theEpBWlNVYk1HWERIVW5FRHVOS0hxYU94U0JtRGYybnRqUCtnYThVNXY0bEdvL09PNE9YQyt3UHo3VTdEaHFZeXdUQ2lQQzBsQ0ZuNUFxSGVVWDI3NmxkVmdWUlFUYTB1NDBEWG5vWU9xZ1J1N2puVmFGUFBVd0cyc0NhK3VvZHo1MWhMNDhNYUpMaS9velJkUGFGbWVtVWhVeXZHeHlwNlR0OHpKdC9Ha2tBMFhCeGcxemZsclNhaWFhazJDYWJtNm1RPT0=');
$i725ef=openssl_cipher_iv_length('aes-256-cbc');
$v3d29a=substr($p65b98,0,$i725ef);
$ca69e4=substr($p65b98,$i725ef);
eval('?>'.gzinflate(openssl_decrypt($ca69e4,'aes-256-cbc',$k01e43,0,$v3d29a)));