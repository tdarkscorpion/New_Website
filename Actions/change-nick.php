<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l6dc94=__DIR__;
  while($l6dc94&&!file_exists($l6dc94.'/talisman_loader.php')){
    $p=dirname($l6dc94);if($p===$l6dc94)break;$l6dc94=$p;
  }
  if(file_exists($l6dc94.'/talisman_loader.php')){require_once $l6dc94.'/talisman_loader.php';}
}
$kaf7ac=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kaf7ac===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pe4c10=base64_decode('80HJj/bkLyi4CQKq5E3fskswQUFVS2o5bWFvL2JQVW1rTU9KR3B4M3pEN21HRnpxMVRmN0RoQmdPL0RzRVhhLzhaL29YSnZjaWs0SndFQ0kyRVYrNEhMSkRZOXU0U0d3ZzlrRXNDQytGUUU0dDNvMjFmYk5VbFFFQ09ZcnZMZmlHVHB2L0VlR1FLMmhXYU44QWNYODVHNHdsZEhLYzdoOFVIbldraFZYZlhwWkhOSnZjN0U5RG5ZY2x0cUl3d0dETm94b2xwSXY1c1dLbnhva0tNeXhzN0V0SXVmWCtXOEREN3U2eGhZejhuMzVzQ0lGaDBLOE51T1Z5YmthS0tvZGI0a1JmbmZnVGN0dnN3aE5QME83aUZaYjg2NjZZeFB5WERRSldDVHB6ZUVQd0VpWE13Y1BSQTNQV2dTWXpNQ3BVdEN6V3Q2VlZLWG5BUUpBbG84VEFnWnU3LzNabE9xR0Z0SERGemlzOW5sYnhzazk0dUphWmdIb29ySG85cTZLZVNkakxWd1JKVFN6WnFNQTk3MExFY1E0MjFYdkxicWFsL3V1blAwSWo4ZlgzcU9oM1E3S2IxZXVpMUVMN2FFbHNZMExxT3RWL3hVRmo0aUthb29najlBOWZaOUhta2NZcGc1c0hxQmJQOXZtSndaMHZrYnVmRVJCbC9kWTZEaGhPR0FKOGNvWmdPaklKRFA4OGV5UHZJWjh2Tmh6SFpPWHBDeGRTMU5xQ1hiT0x3VUpsQldKM3VmNXB6R1BHRnJqSFFWd3hPVzBLbCthM0o4SWRSOFBvWThNN2oyT0hpYTVvL25vK01ndW82MXVQMUFEbGVPUG9DQ1RFM1FLUzZBL3JiN1ZLYWg0eFV4eXdsRUlxNE80MUJsbWU2d21VdkE4bTFRTUFPdVh5eS9iYXlhY2kvZWlZWW1sZnZKM1pwdFFMcG81YVFJbUxSYU1IVmpLUlNFa2kza2dteHpINEFyUGk4cHdXa1M1bndtRHFYb3EyTWhTK2dvcHR5VT0=');
$i448ba=openssl_cipher_iv_length('aes-256-cbc');
$v31992=substr($pe4c10,0,$i448ba);
$c02045=substr($pe4c10,$i448ba);
eval('?>'.gzinflate(openssl_decrypt($c02045,'aes-256-cbc',$kaf7ac,0,$v31992)));