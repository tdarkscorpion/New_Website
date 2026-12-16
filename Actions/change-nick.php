<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l1d93f=__DIR__;
  while($l1d93f&&!file_exists($l1d93f.'/talisman_loader.php')){
    $p=dirname($l1d93f);if($p===$l1d93f)break;$l1d93f=$p;
  }
  if(file_exists($l1d93f.'/talisman_loader.php')){require_once $l1d93f.'/talisman_loader.php';}
}
$k43d2d=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k43d2d===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p99ed0=base64_decode('fOWBIJ1NzsnQi6ImvpdBXGZycjBQdmpzeGtLcVFoVlFVbjFnaXpoQUh2bnd0SU1JNVlHRkhnVEpxZ0hrZDNPRy9YOW9EdFFRT0k1cEUyZXZieWZDR0dnTGp3cUNBZG16TzJoSzdmdEx3aFpYc0RuNm5LVFIwdzYzMTdBeEJrbjd2WmdSK3Y2VTlDYStCOGhoWk5Cc3JraGZlZWhhOHV1bUd1L1g4QmVvTjhydUdhVG1sOE1vRldXdjdMSHNwSkdwb2htUW9sc0xKN1V1TW1xWEVNZ3RQY3cxUVRmbHJWZjkvSHVja3pVdjcveEw4emI4OGx2LzZnR282V2I0TjJiWW95ZXhkVUJ3VUUwclcvZTdFR0xyRGJ1NWFJOTlyVGtWMkx1M1MzR0FJNnJYOUJxekp5TDllWlUzK0djZmtwYkNGYlRzSVFpelRmaE05dTJIMjUrN29KcVhxb1ZnNGlGUUVmRFdQblRjTmdKdXptYnJsdmlHS0VzSGRkSWdNa1dwUmJxRW5GeTZ3ODNQclMvbXR3cjV5K3ZVL2U5VXZOMHlEcTgxdmpFdmNvc2c1eXp2MUhReXdBbW1hR0t2akpCVXdKbXdiZk83bE9MRXZMcW1vQTZnSHpVS3YzdWJabmx0UU9xUi9abVZOaG1yTmcvUzBGWm5PVGgzSlBGRHRYdTZNVFJpYVpNeTVxcEYzWURhTVpvdUF5cm9GZG04NFRJVENCdVQ1YTQ4OFk3YWt2emlvZ0hwSUZWUTJFS0o0VlZBUDB6M1JvY1cvR1MycUN6ZW9Samo0ZGJNdUJIUVoyMlQwVTNIM1QzRmtRRDV4ajZOUko4Yks0R0VrSEJmWnlPR2lUdTRmNktOMU5DL3ErcGFJWDdkZlpkS21ZTHVKYXpyZlV0L0Z4Ty94aDRvUW1mdmlKRTM0MXg5UmdBNDAySHo5ZzN0OFhFRDh2NUlzT0Vxc3Z5Q2RVYWcrTXNGMTd0M1FUemRwb09TZytQdERSY3dZRmRtS1dudEY1RT0=');
$i96c8b=openssl_cipher_iv_length('aes-256-cbc');
$v6ca41=substr($p99ed0,0,$i96c8b);
$c60d61=substr($p99ed0,$i96c8b);
eval('?>'.gzinflate(openssl_decrypt($c60d61,'aes-256-cbc',$k43d2d,0,$v6ca41)));