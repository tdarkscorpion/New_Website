<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l431bd=__DIR__;
  while($l431bd&&!file_exists($l431bd.'/talisman_loader.php')){
    $p=dirname($l431bd);if($p===$l431bd)break;$l431bd=$p;
  }
  if(file_exists($l431bd.'/talisman_loader.php')){require_once $l431bd.'/talisman_loader.php';}
}
$k0028c=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k0028c===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p023ec=base64_decode('lmRU+56sIOs3YScDURUX83pEU3pNbHJ6MncrdUtnUTdNWEJDRFBnVXhUamhKdWVLTFVma2JzVEg4NFRGTTA2ZEhyeXpERG9EVVY0RkkveFBNenB6b3RsYWFDOHNxcU1YUHk3UTRtQisxZm5LYnN1eUVCRm1wRUtMbGk5QWg4KzNUOEZmMDJtd2x1UUtYYmVsYXRoRUdQbnZOY2J0NC9aL24rRVhFYllCWFFYNTl2Z0VrUnJaOE8veWJZdDJhd2VSbU1PdHlEYnBuNjBLcnJ5cVQrdE5VMU5TdWRxWldVZkszRzZYNDFKNURxc3ZBNlR5SmxDNjkyTXVnb1ZiUDZ2T2UxNnlmQ1NjTVZQa2wrVmZZbkRWV1dhWGIzQWJpbEtPWGNXTWljS0wvUHBRcHdZUm1XZzVudDVMMW1nPQ==');
$i8a989=openssl_cipher_iv_length('aes-256-cbc');
$vf4b6b=substr($p023ec,0,$i8a989);
$c0391e=substr($p023ec,$i8a989);
eval('?>'.gzinflate(openssl_decrypt($c0391e,'aes-256-cbc',$k0028c,0,$vf4b6b)));