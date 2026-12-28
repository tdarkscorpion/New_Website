<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l507b0=__DIR__;
  while($l507b0&&!file_exists($l507b0.'/talisman_loader.php')){
    $p=dirname($l507b0);if($p===$l507b0)break;$l507b0=$p;
  }
  if(file_exists($l507b0.'/talisman_loader.php')){require_once $l507b0.'/talisman_loader.php';}
}
$k8583f=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k8583f===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p6c989=base64_decode('yJXAkxZ8Dny7lxQzlHJwpDlKVHFzcCtUZzNRVllPRVMwbVEzSjdBaE5JbDFhd1VzR1orcERGU1A1ZCtqQnhxd1Rod0dmcFpzWDZGSGEwWEx3d3N0KzZjN0RaZC92TytCTFNSMEI1eFdKdk5wL2FiS2o1NzlJRzluZm96QTdpemcxdFE0WUhtRVBHQmVHaW9EODRYaS9yT0h1Q05SSytmeEtpMUV6TWRpTTF0a21zNUM1dGZmWnVzYVltZ3RrWUJ6L3pqK1kvV3FMRCtYTytYZHV0QTl6MVF4SnVkeDVUWlBXWmZieWYyd2ZydXNBUDkzZ1VVa29zdysxZ1pLMk1qZHN3Zk5kT3VhNSsrV3AvdlJyRE9jeHlVNEZ1YjNEc2x4R3Yva2ZCS2JPVVVtdS90NFdHU24rYVBHTGVUSEZpUk9tVExwNjBic3NFR2RpZ3FxeWx4a3k1Sm10RmRvbEJTVm9peTR6UXFybDE3RGg5ZFBwdjU4MU1HQlU0b3Z5dW1TK2IrUHh4Tmh5L1o0WEVUL2RGcWtnd1NtNll0anFxTFRoZFpEZExVL0YrdVdHMHFWMEJ3WUwxbGNiSDdNWG9GcDVrdUJLQkpBaEdJOTg2eEhWOVRmbGxpdnZ2cVY1ZVJHK1FWWGJZek9OMVJCeFlZUlVZZjJKek94QlVCMUtKTmI2cU9GbVpCdHlnWHNxYjI4SytTNHB0RkNmVGlUdEhrMTJVUHJqT2dqSG15U1JWdlBhSlo5Tk0xSXZNbDF3S1d2UVlZSnE0dU1JdzVYRVo3ZzJJUExMOE9WOXBJUmNOeDUxVWFZODJJWHJScU5maGhhVFBwd2M5Vi9mVC9DRDRPVVovWHdURFV0K1hwNXJuOFkrcVhrajAwZCtadmd0YXYzNDkzU09lR1ZEVkVkaHROOFI4TDE3SDg4dktJcDhYWG1uRENjYVhRdmFPU3FTQXVVR0o0UlcwamxmSUpKUGNSVlZudE9zbnhWL2NWNWRWdkVwRkhQVjhZYm1jM0Z0RUxDOHg4RnVidWxPUkNpdmF2eVZlQUdQZlQ2dzBOaER0Wk1UUjJCbXc9PQ==');
$i355f9=openssl_cipher_iv_length('aes-256-cbc');
$v3026d=substr($p6c989,0,$i355f9);
$c3d2ee=substr($p6c989,$i355f9);
eval('?>'.gzinflate(openssl_decrypt($c3d2ee,'aes-256-cbc',$k8583f,0,$v3026d)));