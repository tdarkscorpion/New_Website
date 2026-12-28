<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l4f99b=__DIR__;
  while($l4f99b&&!file_exists($l4f99b.'/talisman_loader.php')){
    $p=dirname($l4f99b);if($p===$l4f99b)break;$l4f99b=$p;
  }
  if(file_exists($l4f99b.'/talisman_loader.php')){require_once $l4f99b.'/talisman_loader.php';}
}
$k06272=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k06272===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p58edf=base64_decode('AOAOi0EetI33Y2z8Pmlf7UppMDhzSG4vTUx6cGl4akxnMHJtTUQ5RE5zM01sbjYvWGljdzBRYVIwejlwVHF3STJCL3ZIdkhjdnJSQ3JxajZkK1RmdzJGWkorQkZ4TzdSVEpGbnVuanM2czhIOW5kKytIRjNWenQ2bWU4QSt6MDRxTFlKMmc2eXZJdG95dGZEK3dUMVJoSUlHTzVYN3hrUDBNaDBmK25FRUpkalp3elp5TVBQOVJzZWlscjZBRC8yR3FLL0d5UUxxQkxuL0hnUlh6Q0U1dWlza2szQmZHaW9iMTdhR1FWUnBCQzhDU0FKaUYxbmI1KytCOFl0dGI1c3lXS2xpWkYvdWdLcUhWN3BOYU00SzdVVERnaTBId0taZzFVRDFvTGZSd3ZrdVhGTE94U01YZnBiS3IzQ0lraFNFQTl4cDkzcUV6M3FHZmZlZkRkMjRPNE5jL04wRkZyMUdLS0pFSXhaeERMZzBHSS9EV0x5citzVXpaSDc0Z2RWSjVJcWVVN082NzgvRGM4ZWt2emd1d0dueDFSck1DdDdBTE9icjVHZ3l0bkMyZXAzN2pCLzdkdFBraG53Wjg1bHJocXA5UlVTQkJYLy9HRHh0STFJQ0dxQUlEa0xPdTJ5ZVk4QlF5MTBpNXo1ODVSUzFNQytyaTBqb3dhdXhibU5aQmFBT0Z3Z3RTU1NtM2piWE85aHN1TzBLamFkdC93SGgxN0JwYjY2bzZQd2lvaVFPdWdBU25xcmk4SVd4dzVTb3o4dXFSWEE0ZVdOZVhlOUcvYjBtc05xQWQ2WUNEd3NOTmJlRyt3OVRLemszWFZvVURlc0VROGk0TGtZZUo3Vm1tcGJOTHNjY0w3d0RyOVdIbGtTZzBtWG43Y05CRWNmUmF0YUJIQVN5TmZRVk9WTnNId0prTTdoaVdYTjkvMlR2UGxnNlU2MmJiV0YxTHVzd1FhQUZuRU9vcFgzQVRsWld6c0d4WklkVXk4UHI1K0xpSFVVang0aFFuND0=');
$i34ecc=openssl_cipher_iv_length('aes-256-cbc');
$v1b0ed=substr($p58edf,0,$i34ecc);
$c0a7b9=substr($p58edf,$i34ecc);
eval('?>'.gzinflate(openssl_decrypt($c0a7b9,'aes-256-cbc',$k06272,0,$v1b0ed)));