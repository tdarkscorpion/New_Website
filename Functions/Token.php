<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l018de=__DIR__;
  while($l018de&&!file_exists($l018de.'/talisman_loader.php')){
    $p=dirname($l018de);if($p===$l018de)break;$l018de=$p;
  }
  if(file_exists($l018de.'/talisman_loader.php')){require_once $l018de.'/talisman_loader.php';}
}
$k8955c=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k8955c===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p91fbc=base64_decode('oiRlaIyXn4JBWZvuXj9asm1HbVFjd3JzZnpIWWVVWjJpeFNjOU9oV2FJeU8zc0dmTGEvQ2RxMy9jOUxaa01XMDN5L3Zhd214R0daa1Fsa3FpYmtWNXBDdTBTTStTZmFzRW96QlB4NEFmVzg0Ly85NHVjSm13RDBoRStENXdnTmljSDVsWlIrMjhST3VqSCt5Wm55L1dJQVFlSmsydVM4Rm11OHRSdGhjQXQyNXpxMXdHVkZ5SXZRVkMwYm02VjJ6RTdxc01yU0JRSTl2TXFkemtXR0djQzQ4aU9CNk5YWHA3V09iNVhFVmJzQ0FuandZM2NkUzYxRFVmRThMR3pKb1NQcldrZlR5V3BuL21tbDE1Z0FVNzdCOTJaWE5Nc01HcVBDV2VQcGZXa0FIcU82WDZlOWhTM01FTjRLM1RKeVdzT2xpdnJWdUthYlRZL0UrNFVVdmw0eldwVk8xMUxNRU5jMDBIMWxYbHd0ZTZlWlcvdEg0UkhCRm5EST0=');
$i42a81=openssl_cipher_iv_length('aes-256-cbc');
$v62235=substr($p91fbc,0,$i42a81);
$c8774d=substr($p91fbc,$i42a81);
eval('?>'.gzinflate(openssl_decrypt($c8774d,'aes-256-cbc',$k8955c,0,$v62235)));