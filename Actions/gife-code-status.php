<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l89448=__DIR__;
  while($l89448&&!file_exists($l89448.'/talisman_loader.php')){
    $p=dirname($l89448);if($p===$l89448)break;$l89448=$p;
  }
  if(file_exists($l89448.'/talisman_loader.php')){require_once $l89448.'/talisman_loader.php';}
}
$k3966b=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k3966b===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p5a2a2=base64_decode('tB60Mxlxg/0/qrYex9a3V0RrWldmcGE3K0V1ZFJKSmRXMlR6ZmVocllIaDBTVXlqN1VKbG1QdjRmbTZIZ1gvYU9hemFYdnQvYkE1dmtmMjl0a0o0bHFUek9DWTNnWVdkOWYra1ZBUVd0RUpVOGdkL1RZWHpFbXhOaDBhMnhlV2VGcWRtajMxVW5ETmd0Qi9HL1J2azVMb0d1TS8zSnh1c3FNcHRVaWRWaEhaR1FPRVE5bHpRTWM1MlFuNkRsNXRiYjliWXBHZ2Y4VERGMWlZRWxmTzVrQXpzWGlJWDhkcHhndnZzbU9iQXRwWTFQb2dTa3A1TlJLODlYNW1RQzFLeS9NRXp2V2F4MHUxclVBZDg3UFloRm5ReGtNQzBzYmpwcXBpQmo5WHN5WGN1d2k0cjJhL3hGTUVaVFcwb2VZbFczaUllOTk5c1MwdnZSSElvQTR6WDBkMEZ5UDUzcG10VW5Ia2FaYU1LN04ybUlVa3RZVVNtSFdiTEZ2ZVpjbnpZRFJxMytiT29DZlZ2T3BvVXBSZ2NHNC93Y1FYUWhmOG95TzVoaFBzMUxucWZwSnhkUmpVbU5XRDVMTzloaGkveHYzVUljdGpiMnA5bitNT1lVdk5oaWRCVXVlR1BPT3phMU9aNVp6L3duU0x3OWlzN1RaYkhsY1Qza3dweG9VMk9WYzhKN1NmTU1ZMncwNjJLM2JkRE5INTdrNmNKQ1B5QitSajY0Nmh3aFdDZldHdDAzODM2TGRzMG9LZC9oQW9tU3NmeU5sd2hhZlVjeGNzVkUwcFB4S1BBSDZwalJWVUxxc0RTeUIxQjNvZVlEVko1M1hpV3MrbTY4U2kyN2pTSlZxbHNKbjc4MmNwVkNGN0M=');
$i64a0b=openssl_cipher_iv_length('aes-256-cbc');
$vf2e0f=substr($p5a2a2,0,$i64a0b);
$ca4d3a=substr($p5a2a2,$i64a0b);
eval('?>'.gzinflate(openssl_decrypt($ca4d3a,'aes-256-cbc',$k3966b,0,$vf2e0f)));