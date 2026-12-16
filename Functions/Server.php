<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l0a6f6=__DIR__;
  while($l0a6f6&&!file_exists($l0a6f6.'/talisman_loader.php')){
    $p=dirname($l0a6f6);if($p===$l0a6f6)break;$l0a6f6=$p;
  }
  if(file_exists($l0a6f6.'/talisman_loader.php')){require_once $l0a6f6.'/talisman_loader.php';}
}
$kc1ea7=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kc1ea7===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pd0373=base64_decode('A+X+NXT+ns9WKdziUuHZF2c2ajFTc09lb2FKTkRWc3R3NFQvL0YzOE1LU1M0S01GRk5qMUN3RHU2ZzYxMTZQZXpaUEtYTkxQZ1ZsOGpOSmtrVnZSbytBOG1FeHlXa1lUdmNncnZxblpUUUdNc2FwU2N1YXgzSUcvSXF1RmV2VXFZaG1MZ2NESUFKc1I3dnViSkRXcE9EeXMySFNmTktXL0ZEZm1VeTVUNFd0dkRRMFR5UGNRYzhWUGMrK3dNYytQZ3pCdUwxQm5iZlJCZS91K2lzN09CWHpnaEpTODdBVmJYUTltVmFQQUlLbjlaNHh4QUVUVkRlRGRHMGw2Zmk2dENqUC9zbHhKNTRiR293WE44NUNWbVpETnk2L0lQRDByUDBJSi9TNnlmVWNHOFZuSGVRSDQ5TG0vWmE0PQ==');
$ic0744=openssl_cipher_iv_length('aes-256-cbc');
$vce9c2=substr($pd0373,0,$ic0744);
$cdb255=substr($pd0373,$ic0744);
eval('?>'.gzinflate(openssl_decrypt($cdb255,'aes-256-cbc',$kc1ea7,0,$vce9c2)));