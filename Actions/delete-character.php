<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l22ca7=__DIR__;
  while($l22ca7&&!file_exists($l22ca7.'/talisman_loader.php')){
    $p=dirname($l22ca7);if($p===$l22ca7)break;$l22ca7=$p;
  }
  if(file_exists($l22ca7.'/talisman_loader.php')){require_once $l22ca7.'/talisman_loader.php';}
}
$k83375=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k83375===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p7d004=base64_decode('UIV+VHK240Hk8AFoZtGkBXFQcTdsTlhtODZSbEU2QU9mVit2SjNMNnFWKzczZ1Y4Yko5LytWeTNZQml1U2U1R3FKNWcrZGxEOVBjaVhkMEEzOVd0R2FGRTJhc1R4NU1CUmtsY3dyRWpPTWkyakxkR2kySEZxdlV4b0cwL0NTQlNjWmJEb1RjNVc3eTJxL01YYzlPZEtsYSt0MGxZWGZNRjFKSG9ZaGxVbjdlbTVYaHZSTHRrY3hYNUQ3UkpkWDRqOWlSczJ3Ti93K0FOVVZKUndYL3V3RjRzUHFyZ1BVUENmWi94Nm80SUJpWkFLZ2kwdE5OWmtsZHJ3dlhON3prZ3J0S3BBSzROZ3dIeTA0NE9mZW5Yd2p1R2tSVmNrMmxYbk1vUW1jZlcwRjB0MCs4UHowbEdaYkptSVRqUXZFNHhZclVqNGcwSHNpUzlBcFRIM1lWRXdmTUlLbVFsZmhnWnU3WjhmUUFyZ2VibTk0REpRUFl6RUt1MGY4eWNSU2NrSnBOeGtnZHozRDRxTmhBcjhLZEcrU083cFJ4RldiSGZrUGpzUXNRK3FuZW9TVzVaa2JodTY1MmZBcEk4bVhkWnRJbG9ubHdqWjQyK1N3NEhjcHBydUNxMHRvdEtkZjVWRWZZNkpzS251MWcrR1hTUlVKMlNpV3h0bjdjbDVEbTM1QU00TWRtQWR3eGJlaWs2R3hodjJtWHg4VmdTOEpQdHNCME9JMCtHZ3VYMXY1MHNsUmJodEJVcVNEYmd0OGc5bHFwNytldlRRWWgrcWFacjBwOWtKcGJvaFkrSkxBOHRLa0Jtd3c9PQ==');
$ida887=openssl_cipher_iv_length('aes-256-cbc');
$va45b2=substr($p7d004,0,$ida887);
$c423d7=substr($p7d004,$ida887);
eval('?>'.gzinflate(openssl_decrypt($c423d7,'aes-256-cbc',$k83375,0,$va45b2)));