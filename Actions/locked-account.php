<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l19a29=__DIR__;
  while($l19a29&&!file_exists($l19a29.'/talisman_loader.php')){
    $p=dirname($l19a29);if($p===$l19a29)break;$l19a29=$p;
  }
  if(file_exists($l19a29.'/talisman_loader.php')){require_once $l19a29.'/talisman_loader.php';}
}
$kcc7a9=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kcc7a9===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pbfef7=base64_decode('FS7YWTMU1J/oH/FZ71K0Y0x3dmlncnhxUzdoMExkZWhuTDZNbW9NNisxcGh6V1ZKSWZhK2FsNlFIWVFmeUk1bEkrRjNyK2xjckd1dnROczF0bXcySUZqdGxkeE14ajNvamdZY0pacEFlMzVyaEl2bTRmT2g4cmI1N0JvbDNZNUNOOGdYVVhEazFNYVRXRW5ZNzBza0dTdHRuVCtRMHdGbEpGQmRtUnhtTmhtTjAxQ0YrbHJrM0MxZ21qMSs2VExmRVdMczVqQWg2WTB4aW1XNE1kby8veTZEZ1YrZVRlQkRTSnIrMXlsK0p5Q2R0NmlIZmN1UFY1QVNIRWFJVGJQWThSOCs0QW82V1V1QzhZMmNsZ1U3WENQV1hKQ0pBMEpEb2xRNU5ubDN2STNPOFNJTXAzSmdOMU9ybGI5KzVqcFNLYUkzUUYyTVo0YmFqL2tKSERVdXlHVDhvYlROeC9WYnFVRXpXcnI0YW90MGtFUkdraE9odkEwRTNlRFcyemVtKzlNV2dacGNCYTNUc3grSCtGcWZ5OXdjR2VUYm0zMXBvSnRoamY2dTZ0a2FMWTVOWFhaNmpldXJTdG84RmcrMDAxaDRsYmJNcDVNVllzSzlmMUxCZkg5ZVBWMlRXc0pYbzdCdDNpQ2VtcHR1Yk96RVZxYk1MSnVRajZUak92S2Z6NWIrbnA2VkJYcTRqV1B0Y1ZvY09QUWJiYnc4NklqZS9RZU1KNWFQa25veXdiY1hzVDJ3bU9PQzBsSlFGMk92WFJTdWVnMUxZMnhuK2FOYms0K1FkU1JJVHJhUWxLWFJrOEVmQzloWG9yQ2xFSytuaUVESkdiTlprNlIwT3k5alN1ODJ0dTNSY1QzSEloTi9hWnU5SmRHdkdLbVZHbVFhc1N0WlNiQ3VTeGZCWVZkazhGRHQ2RTI2aGZrb0tmTVNOaU91QzkzSE9VOElQOWVsM1c0NU1XYnFRYUNxWXJ0Y1ovQjJ1YisrMDBXcUMxcFZMRjZPbElJSjVGVT0=');
$ic14fd=openssl_cipher_iv_length('aes-256-cbc');
$vbec26=substr($pbfef7,0,$ic14fd);
$cefe1a=substr($pbfef7,$ic14fd);
eval('?>'.gzinflate(openssl_decrypt($cefe1a,'aes-256-cbc',$kcc7a9,0,$vbec26)));