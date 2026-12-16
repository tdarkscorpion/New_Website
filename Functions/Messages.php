<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l70d9c=__DIR__;
  while($l70d9c&&!file_exists($l70d9c.'/talisman_loader.php')){
    $p=dirname($l70d9c);if($p===$l70d9c)break;$l70d9c=$p;
  }
  if(file_exists($l70d9c.'/talisman_loader.php')){require_once $l70d9c.'/talisman_loader.php';}
}
$k36d16=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k36d16===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p24c4a=base64_decode('BTmhjWS9SerzkBFKMJZiz1VpSmlnbUpCSnlsZTdxQmxOQ3VJR0xQVFgyTW1UZ0lLeXRFODdrQUM1N0dNUExYQ0hnSFpkV29CK01VTThRc3pCT1k0d08xVVRIVWVVa2VwczhraHd6Z1dvK3JhRlhrb1MydnV6ZkRrVlp1Vkx5OE9DZjVwcjhacUtKMFg2dU9scEhIWVp6NlA4WWE0MithcnMxbVpEOVlxU05vZ2h5NG5oajJKOFFGK05hQzJxT1dFRisvdUpRZHlTZXl6N0p4ZmNIN3BGV29EOUVhZUtnS01CN1V2cFNvcWRRSTlTQ2d2RUIwdG1mNHhDb09BN3p5dTczdWtKT3VFVGNlZ0YzTk9zMU00c1FwZjd4SzJPNUVoY3lDVXdkc3BQaS9xSDFnMUltWlRubjhHRGJnPQ==');
$i0bcbb=openssl_cipher_iv_length('aes-256-cbc');
$v0e6f0=substr($p24c4a,0,$i0bcbb);
$c89556=substr($p24c4a,$i0bcbb);
eval('?>'.gzinflate(openssl_decrypt($c89556,'aes-256-cbc',$k36d16,0,$v0e6f0)));