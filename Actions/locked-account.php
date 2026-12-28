<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l32f19=__DIR__;
  while($l32f19&&!file_exists($l32f19.'/talisman_loader.php')){
    $p=dirname($l32f19);if($p===$l32f19)break;$l32f19=$p;
  }
  if(file_exists($l32f19.'/talisman_loader.php')){require_once $l32f19.'/talisman_loader.php';}
}
$k85241=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k85241===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$padf7a=base64_decode('3nNfe/lLSOm8zPunE9NtpzBzR0hsM01hZWxuSUs4bTZKQkY4VGdvYnRVVGtFcHlsN0ZhWkpNUTVCeGVxb3VKR0hQQzNrY2tHQVFtRisrNkxwYlIvRCt6T1BGaEtmbGxDeG1RS0N4a1dsNXdUNEREeWdpOWJxa3pvU2ZlSVYzZ2I3aDk1OU9BR0NGcE84cFB4YTJ3M0VTUzNSL2FRWDhwaXVWVlBkRFJyY3pTZnJsZDkvR201OU9DY0UzT3VaRGZBZmRGZ2hQdG9qMno1ZExCbW10RmJpWnVCUElKTUMwc1MrWHVJZ05pSURyMWZLMVg5anJMbUNDY283c1VNeGdtM0ExalNabzhicFJORmloNkdmeUJXbEdDSWE2dld6QWRReVg5aVhwNnNhVXhwbVMvQUdEeXpuOVYvakR1V09EemhLRVVOaWFMZVo2TC82cWNqcmxXVzh6Mnl4VnhGRk9jL3dWSFBCK1hWNnNEdlQ5OGc3WitjWW56WU1YcHFlNXEyb3VDUWZtc2djTkZ4T2QxU21OVWFqanZqam5OSnc1M0xISFNnWHp0MktYalJNREloTTZ5OC9rTXNsVWdwK3RNbnpWemVDc0pocHFiWGFZYXhkV2lhSzVmWXUzMUMyMkVLeC8yV0R1SlFKakZKdXhkVENxNElhTHVwY0YxUG4zenBrdWJpR1pkVHhkZkNPRENzMmdmUFpMTVpCYitXV2kvTktwSmpQRHIxTXI0QXpkQXdiWGUwUXJuSTVDVWY1Q3VweHd5amVNcTFtN0FjL1VKcytwaisrcWNRTFlXNmF4VER1M3hrUVcrMVk3R2tuOS9DMURBSkRrMDZlbVlkcXFVZ0lqKytjcnZxY1BKdytVTDhNamlpY0tzTkhZZm1xS21NVlZ1bEhHaTU5ZmZyaUhSUUpqQjdOYXdLcG9KQWNKVXNBOGNvOC9uSE93WXZubFE4d2pwQk5mb3hVUkJMLzdyTi9Pc0NjVUpZOHRnNXJBbk1odGlOK3UzNWVFYz0=');
$ib5f19=openssl_cipher_iv_length('aes-256-cbc');
$v11283=substr($padf7a,0,$ib5f19);
$cba220=substr($padf7a,$ib5f19);
eval('?>'.gzinflate(openssl_decrypt($cba220,'aes-256-cbc',$k85241,0,$v11283)));