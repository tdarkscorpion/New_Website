<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l61132=__DIR__;
  while($l61132&&!file_exists($l61132.'/talisman_loader.php')){
    $p=dirname($l61132);if($p===$l61132)break;$l61132=$p;
  }
  if(file_exists($l61132.'/talisman_loader.php')){require_once $l61132.'/talisman_loader.php';}
}
$ke3bf7=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($ke3bf7===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p68d59=base64_decode('wTUCHyQQMMZlw0aVbt/dSFl2Uy9uL3l4aGdvZ3NPa2pEYVRGWmJnKzNkOVNiVjVKRUMzc0VrVVdYSnBDeXBPb0F1eWJta3ZFUkdZbUkwTjhDQUFRTG0rWEdXRmJIcGt6QWkwTGcrWVZGRk90bmpsaktvNzdYdWlyYjAvZk5xaS8xZXNQYU1ZbXJyRFVSNjdIVTIybkxPQjBmZ0Y0dENWVlV1eEw4RG1NdUFwdGhTTStXQTBYd2xKbElDSXlJeXJockpSMlI2VzFzUjlLTlZJN0VTRU5nUzl3TkxjN2tDdmUxbVgzbVl5ZTBaNCtiZmlTdEFhVkdoeGRKdjZncGNad25BWWY4V0lvU3F4NFZtaU4ySHZRNmZyZVhWNmZVTjFIbnZvTUMvanozL2krL3VTTURTa3l5VDgwbkJFOVE5QlpIOG9rTGZDZXFGNDllVGFrU0pXQmphcUF6VlpSU01WSnFmeW9aWjFGYk9oRHpnYkRYQkZKYkpsYk9KK3hBWFVSVytod2FOVFZQb2kraXMrQi9aQ0ZaVmVEQ1pwMlc4Uk1ucXU4UE15ZExaejhVQVN0ZHMrVXlXQ25kcXJkbGlQaXBLSVFvVWlYU0dkaWh5dVFONGxaSHFPOS9QMW1JaFJUU2hCZXlQbFNyL3dGclVRN0dMM2tlS2hGSnlzZi8wbFhwSGVpTnNPdWJMaUtISFpaM29qdExvbk42TDIweWo5RkRCb093eDFmYjMrdkt3TTdmWnh1NDF2ZHBqTkxicHdkK0hNNHVyVC85M0pTUEZnMW1qYlFBcWF0eU8rZHNFWEtmNm9Zcm50MjVrQjROQ2kwSmNPcHBzWHFRSUtvTHZBRXJSV0U0c0xxWDFnb2lITlo=');
$i0e98c=openssl_cipher_iv_length('aes-256-cbc');
$v9032f=substr($p68d59,0,$i0e98c);
$c9c905=substr($p68d59,$i0e98c);
eval('?>'.gzinflate(openssl_decrypt($c9c905,'aes-256-cbc',$ke3bf7,0,$v9032f)));