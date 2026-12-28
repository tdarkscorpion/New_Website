<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l7a82b=__DIR__;
  while($l7a82b&&!file_exists($l7a82b.'/talisman_loader.php')){
    $p=dirname($l7a82b);if($p===$l7a82b)break;$l7a82b=$p;
  }
  if(file_exists($l7a82b.'/talisman_loader.php')){require_once $l7a82b.'/talisman_loader.php';}
}
$k53d37=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k53d37===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p1d8b3=base64_decode('gAJyaM4SNo4aBWTOP5K3LmpickxrSzl5Zk1uTmowRndoUC9yWEsycHVQQUZUd1oyVVdROE8yd0R0dmNWckNBMDI2RmlGRGJKNS9tNUZ4TVR1MVFqV2lCaWx3eXVxWEdiNkZwK0R2cWVTMUpXU2Z4VkgyN2VQN09FdmhwWEhQaGJqTWNmVWRMaTBPOXdFYVVLNzF0eVlvUjNqVWZrNzM1SFp3a3F6dDJpKytvVE4xLytVckhMNERiaFdQZWdyY0RBTjBWQi92Yit2VzdtVmlVV1pkamUyS2NkN1NUckQ1bjNTOTdNRDR4UnNlRUtDdkhkVnhtWjFJNnlmVTU3YkMxUCs4NDlwdEhrV1UvYm04ZzZ0TmQ2WFJ0QTZlc1VFY3J6SUZHVWljVC9aeFpSZDMxOEcxWGFnNk5OVW0wPQ==');
$idb57a=openssl_cipher_iv_length('aes-256-cbc');
$v544ea=substr($p1d8b3,0,$idb57a);
$ca438b=substr($p1d8b3,$idb57a);
eval('?>'.gzinflate(openssl_decrypt($ca438b,'aes-256-cbc',$k53d37,0,$v544ea)));