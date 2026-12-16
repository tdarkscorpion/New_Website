<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l59f7c=__DIR__;
  while($l59f7c&&!file_exists($l59f7c.'/talisman_loader.php')){
    $p=dirname($l59f7c);if($p===$l59f7c)break;$l59f7c=$p;
  }
  if(file_exists($l59f7c.'/talisman_loader.php')){require_once $l59f7c.'/talisman_loader.php';}
}
$k40da4=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k40da4===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p2b76b=base64_decode('piyIqFpMtqbVR6EnpSMU5kVISllXRThwdGRlQVE4RGo3ckY1TFhQQXNOZVJvSFM4YnRRTlp1dVVoSkhhREx1NUpaTmRWTjdCeHBXSWxJNnhGTXU0UmJpN3F5WDVDd1d5OHFxU2lVTUQ2ak0rV0lVak1Fcng1RVlLL1NoK2gwbzVkNWhPOWN2Ti9UdUhFYm5pNG9UQU9ZL0hJMmNQZUZCY2ZxWnh6Ym1oYnd0N29KKzNHS1NZU2tEL1FIVm9iV3JnLytuN3ErNDhJYldnRVExTGhWM05heEt5UFZmY3kyMnRGaUhxOThTOENZSFZKb3JpVWhDK0JFdW9WbTFzbkhRSldSdmkwTmxjc2dJNElJc1dNZ3VnK1JOY0Q1NFRMa3YrVkRNYk9UV3ZQL2ZjR2RFRVJQZXZHcUpSanBpNTk3R2RBMHdpaUtWcWoycWdBTDZMREJ1SzYzU2RpTDdFRXJQMkFQZEdBZk9YRHVmVFg2QUlBUDIyTDlNT2VVdk9zdW95Qm5pVGNUSE91Qmt3R1pTM1VDaUp5N0RDZ3pmVENQRVlEYTZLcVZHY29DeFVabFZkSzA0YmRBbERxUGJLTm1mMTNBekJWbGVxMUFDN2xuS01MSzlJWUwzNFlHNlhJVGVSWURHMno0MDcyZUE2Mi9NRjZvTHJ6VGx3WTFBdnV3U1JQSkhiTGFwL0FDQ3hKZ0tHb1VNMlRzMHR3YkdUVDNyM1E4bEQvM2tSNTdkNWFZL1A5UWhvU3NTc3ZQcG1BeHpHeHc1RWlqL1g0VE1hYWd2YU4xTlFQTXI5WXNLWlB4SWpqV053VGxMNDVpR3BQd2U3Z3BSWDM3N0s5bXpZQm1vQU9MZTllbzFKSVRVY0VuQ2k=');
$i7a420=openssl_cipher_iv_length('aes-256-cbc');
$v14830=substr($p2b76b,0,$i7a420);
$ca603f=substr($p2b76b,$i7a420);
eval('?>'.gzinflate(openssl_decrypt($ca603f,'aes-256-cbc',$k40da4,0,$v14830)));