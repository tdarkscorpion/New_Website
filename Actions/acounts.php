<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l7429f=__DIR__;
  while($l7429f&&!file_exists($l7429f.'/talisman_loader.php')){
    $p=dirname($l7429f);if($p===$l7429f)break;$l7429f=$p;
  }
  if(file_exists($l7429f.'/talisman_loader.php')){require_once $l7429f.'/talisman_loader.php';}
}
$kfcb87=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kfcb87===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pb49fd=base64_decode('mNyIWraAAPzaULeh3yCKTVVPYTlYMzZPY3M5eHRVcTc5MUc1SytLQ3YvTjFHM2J6TktBdktFUGIrSVJKaWJ2Z2hoTVFOdFh4aTNHRnZ6ODJKZ29hc1gvNGEwYVlwcnVOUEltUmhrellOZG9Fc1Jkd3NWSXRWNFlOb1JyZWtjc2tLTG1wbXdINjhXRnc2clN5akthelg4bkYvckl5RThoQTl4VzlLbTB1bU1YNVdhSXNOQjhGemloZVpMbGlNeDlrUktRMDAxT1JnNmF4LzdEUUVMTGFTSHBZSGpaZFdTZnNWZkRNWnZGQlpMZ2dJcEJ6S29CR3JJK1FQb2ZyaVBSWmRNN2Y3MEF1SWUrYXMrWVJXcDJPTXZFOThKM0pIYXg1Q2NWSXEvTzM2WHh6KzVyKzJySUozcDRlejZ3ZmFTTDZ0SEtXTVhuTFJWK01WN2ZCWU5qOVNXNGJldzhwV0duUDFndHQrZ3JuV3J4eEdmVThjYThtRjAyMXRzQ1ZPN2JJWlVlL1pWV01tWHJkUFh4eHkva3gxREZ6ajJtMFdwWVdmTjRzdmVuVWZYdGFpZjc0UHBwRW92UkFaK1JLYk9YUFpyZjB2VGZDc3QrUDQ0VHJyMEZRMHZ1Mzl6NDVVaTFCZ29NQmtYSlRDRkQrYjlXWGhPeC9XczVnNmd2QW44NE1aUVA3MytOcHBJUlQ3VTk2TmhsUjVhUEYwdnh4cWorenRFb3FpQUpPeFVPYXNNYmw0aER5WDhCa3VJaGFPc2Q5L2hlZ3I1ZHZ3ZTV0ZHFoUHAvcFFmbEtCMFhDY25ZUi9QWnl2eTdLemxFbDYyTGtmK1A5b3dURUw0eDJjdnhNcUhCeU9HQjBodTh5NmdCcjh5em1kVzFnU3lFc3NZUmlmdGJ2eDZRPT0=');
$i6c03e=openssl_cipher_iv_length('aes-256-cbc');
$v0b8ab=substr($pb49fd,0,$i6c03e);
$ccfafc=substr($pb49fd,$i6c03e);
eval('?>'.gzinflate(openssl_decrypt($ccfafc,'aes-256-cbc',$kfcb87,0,$v0b8ab)));