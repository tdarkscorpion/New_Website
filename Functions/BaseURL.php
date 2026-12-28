<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l9b318=__DIR__;
  while($l9b318&&!file_exists($l9b318.'/talisman_loader.php')){
    $p=dirname($l9b318);if($p===$l9b318)break;$l9b318=$p;
  }
  if(file_exists($l9b318.'/talisman_loader.php')){require_once $l9b318.'/talisman_loader.php';}
}
$kc4674=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kc4674===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p4d63f=base64_decode('Fb9Yl++e/ekY/+RXQ7Dna3JLZ3gxd0RpY25DOEJIcEdHeFIrcVVpM0dwNWEzZko0SmNhcG9kT3A4eTZBYm1vUUdKNlNnbDZ5NC8zYkVrOTNCb3ZCSFFUT0dWR2xNMThwb1pSc29lMGVyZXVZZXdza1pwc3ZjemhxdVBMREttSGRtaHhwSHE0eEdvNHBLMkZKSC9HdXFhQWNxSXpxZ1FOSy8zRU1EcGFXczUrQ1pZV3RjL1ZCb1RFQVBnTFp5aTUxTUVBQnkxTkljNnlKVi9Wd3dQbURLWG1TVXEyZVZUd1hzenE1UW1USlBJMjYzOGoxOXVicSs5bHlJU0dvRzR3Q1lPUGs1c0NWOFRFOUhVZjhhVll4NDdmU1cvcGdmMnh5UEJYNGJqS0I4dnkyYng3VHJCNCtyNElUMlBCaE1vVU9UMUZNMHZzZHdaanlJKzNOaUdTWFJsVUJNaXM2aXFlYklsQ1duOXQrSVpscVY4UEMrTTh6eUNrLzZ5WTkveXByVkRjRjRrT0hHcW9sM3N6aVhkRFlGb01jQjd4M0dhL0gvNWhjOUJCTDFITzJTL2VNZlh2dzJlWThpWHN5N0ZNeTd0ZXhETUZVWEtQbEJyTXNEQ3lpVzZZWWEyOGF6Z0hMa2hhalp2NVlJTmZ4R3dyaExYTUtKOHd3c0k2NWMwelUrcUNrL3lOenA2YjFJbGw3a1hKd1FEZXc3NnpJanhQVEdrTXMwVWRYRFdSSUlDcW9GVTVVWUZEMVhiay9SbHljSzhvUDZGeWNvRlJuY1hFdDhiUzlJYSs3QmkwcnJZclVXMHc4eWJHZndRaW5yRzcybm91TmFsVys4eXdmWVFLV0lKSHQzUkxKRWNvbVhpNGo=');
$i6bbc5=openssl_cipher_iv_length('aes-256-cbc');
$v4e494=substr($p4d63f,0,$i6bbc5);
$ce7534=substr($p4d63f,$i6bbc5);
eval('?>'.gzinflate(openssl_decrypt($ce7534,'aes-256-cbc',$kc4674,0,$v4e494)));