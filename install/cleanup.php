<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $ld1123=__DIR__;
  while($ld1123&&!file_exists($ld1123.'/talisman_loader.php')){
    $p=dirname($ld1123);if($p===$ld1123)break;$ld1123=$p;
  }
  if(file_exists($ld1123.'/talisman_loader.php')){require_once $ld1123.'/talisman_loader.php';}
}
$kcb04d=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kcb04d===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p07c12=base64_decode('KNfNsxUFtQqOiUPlEiE5q1BjRXNUeUlRalg4cnMvODYrM2QyVTF3Um9ycjlWQU1MZVNvaWdsTVdCOXphZzdvZTlEQ0tWSDBhR0E3cnhYMWc5ZkdqemgrOURhcVBxaElLUEx1NzIxb3Y1MTdlMUNPYWlSa2xrRWhkUjFiKzVHZGNiWDJIcmhpOERvVUpYOElkaXNuTTRnV1NzYU5aOTg2ME1IQmkzQURRd2lnKzRZeDgrSFhaWmltVjkxWXJ2K2tWYkVWdU5MWW1jNUdnM0tsRGRSWGQ4NTVTZnQxSEdEeHF2Rk50SGNtY0FnRlhqM1BtNmU5TUZKTmcwZTEzNTdPVkZFTmRKVDQwT2lZZUJVTG9Hd3pTb3JIRFRCV21tM09xWVplVmJTYWdMRWRvWHhPeThxN1VVTDBaNWhqcVhYK0pxRXJwK2NNNG1YSDdWMHZaSWdrSDB6UnpPQmt0eTRsNHR0aDY3My9HOXVJd3Y2bnRHczFQWXNGSUQ0d3NuZk5SckRRWVhwWkM2TEVNZGZCVkVuV3BIVENJUFNSOWxaTVN2d3Y5b1lqQ25zSE16Z3FGSnpzYXFXaUdNYm5zME1TbE82eGVoYkJtMHdZNGt2bkFsU01qWHMwU3E1dVh4SHJad0dHUlhqZDA1Y0F0U0ZRbXVRVFpZd2ZjOHRHQlc4S0MzTWNEQW1aYXBScWRnNldRLzV1OGhDd1E1Y09BbEg1SjlUd29JNnU4dnYrb2hUQUhmNGFLN3BvMkZQaGpJNlhPT3prcHRlNUxxZHNESWxjaEkyc3JyYTNlazFtd3Zja0hhYjYwMXBOSFVGUVpHUkVhbWdUVUFrSjdGc2Vxb1pmT3ljS2o2VWRtOGZCWjBncWN4bmlNNDVVT2lTY0I1RFd4RGZJNTN1NmpTeDYxb01XRmJGTXBOeCtTWWVxNEVFbXN6WCtsME1kdXRoMkNBZzVhRE4vckZFVHpNV1ZneFU1Q2NTRVpnYTJuT0RJQzJwUmFGbko2TEQ2VlFjYUsyREZlcy83YURSbWM5a1QreEpUcw==');
$i3d9d9=openssl_cipher_iv_length('aes-256-cbc');
$vdbbf6=substr($p07c12,0,$i3d9d9);
$c5faa7=substr($p07c12,$i3d9d9);
eval('?>'.gzinflate(openssl_decrypt($c5faa7,'aes-256-cbc',$kcb04d,0,$vdbbf6)));