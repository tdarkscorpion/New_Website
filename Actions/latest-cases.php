<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $ldd922=__DIR__;
  while($ldd922&&!file_exists($ldd922.'/talisman_loader.php')){
    $p=dirname($ldd922);if($p===$ldd922)break;$ldd922=$p;
  }
  if(file_exists($ldd922.'/talisman_loader.php')){require_once $ldd922.'/talisman_loader.php';}
}
$k6f3ce=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k6f3ce===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pb208c=base64_decode('qAscMRViFl1ooQ6qqwLLpDUzUE5zdjB2OG44QkgzSkNPWUhqWHpMUXNScm9wanpSY3ZwVFUxM3A2V3VXMWsyVG85eGdubkxaSUFpdnR1ZWxNN3hwanR0WGZpeGRPVWZQdnpDeEZhenIwQ3pqSk9ZMzlrZWF3QkhtQkJxbDY2eU4zaVpGb0haRmF0ZWlINUs1VVJZYWIyOGk3ZGlURTN1US9BRnc0ZzBtYVBPcTYxNC92RTZCbVFnYU1DdkliOWppczI2V0J2d29UUFhIU3UvTUxXanVCblZoWUF2Z2JzN01OU2t1UG5yTE5yRGpER0lONmRLcno4WUhRMTByMXE0dXQzOEU4RDVzNWVMZ2s0ZVNTOGdBSFdybzF4S0RrcnZ1LzNVL3NzeUZ6cDNnOElsUG9FNkNXTTlKS3krNTVBOWcya3k3OVNMakRma2NWc21mSEtycmM2aEZ3dG9RcTQvTDB2MkhGc2hKWlV1UGJVTUhrNUo5N09PNXV1OGU2WGdtMmZodXc3ejZrSWRzNHJDTm45SXIrMmhHR21HdStuWGo1SUlReE50bXNDUTR0L0Z1OGZzbzQ1T21KZExuOEFob3ZjVUpkYjZ2WHc5WnlwdnRJdDdqWHJGdExZOHIvaUxhbXFHaGUyNU8venlQWDNzSWR2QW1hRFo1dkJQZnZRLzY5TC9TZWw0SnBXc0N1MVdIZnVhcWNyMVFoMHN3ek8rZGp3akFhNERLeHVKNnNhTjRHNUk0Q1htYzdJUkxMbDkwdW5xZFE1dXArQm92UDRvUUZBbEc3QXBWNE5RTEQ5ejZROUlDVkcyZ0ljUEZUUHg2cFc3OGIrTENtNnFjNU9ibzdEQktJZFZOd0s1NTJMT1U3Z2xhMDVIMnp4R2d2MUgyRnVmWERnPT0=');
$i62eb0=openssl_cipher_iv_length('aes-256-cbc');
$v73655=substr($pb208c,0,$i62eb0);
$c26171=substr($pb208c,$i62eb0);
eval('?>'.gzinflate(openssl_decrypt($c26171,'aes-256-cbc',$k6f3ce,0,$v73655)));