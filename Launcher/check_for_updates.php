<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l7aae7=__DIR__;
  while($l7aae7&&!file_exists($l7aae7.'/talisman_loader.php')){
    $p=dirname($l7aae7);if($p===$l7aae7)break;$l7aae7=$p;
  }
  if(file_exists($l7aae7.'/talisman_loader.php')){require_once $l7aae7.'/talisman_loader.php';}
}
$k018ec=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k018ec===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pcea3a=base64_decode('du1hy4dXbvlW1P8xY6qvZFMrQmM3OFdzbzY3SWJRN1Q1bXpmTlAyOXZGNzhtVmZhdW9zSjczTHJ5Q0RyOTQ0TXNiU2hhTkVqcXl4V1U0Ymx2SVF6VGswM0VzaFYwNDN2TzF1ekNxZGZqejVjYi9aWGNndzlLU3pkSERGam5Ca3EvQlFrWTJKSzJPYUhUaklEaVVjMjZ1ejlnNDlTQ1JpRGgwMnRyc0FPSnNYMHY2RWtqUkJueXZqMkZmdkhiYmcxY3lpRjkvWDhGbS9paTNBTC80bld6QTh3UFBmdFJJRDdWdnNyYlB5TEJUWEtSbkdTMGJuNGFRMnRGUHNuOG1IRWlKVFBNVnM5WlhJZ2Fla0w4RCtZcXFTNjZjengzL1pYV0UrSFN6QWIyUWllMmNPNW0zYmRSUXRNQjlIajVEdGhFekFUYkFXaUVqL1pWdmRWZnEzRVRvZ1A2ZkIwbUxRNEZMSlJwVVBXQzM5QVpEVVZaWm9oTUdHUElzY1NzWlRjejNMUk1hUGJVUVFhSnByYk5ySFkvQzVTdHVIN2NJdmlJRmU1MXRsbHZSNHBJOHZKd0hUZXdOQW00MXd3WXpHblpINUoxS2hlaHVPa3NHSkhOeVNQS1ZnMXdsT05rUnBGNzZ2cmN3aXY0MjlXR0NhM01PL3czN3QvVjMrNG1sNCtwSHllT0VqU3NISklhRXFMOVB1N240UGNBaHEyc0R1dUs1S3BoYm5ydW9TK05RMXF2VVlUSlZ1Wm1ZUUlaMlh0aWdrdllDcFdvUU95ZjJJT0xCdzVSR0RZVUtCUVNYRGp6dXZjNzJINnJsN3hmbVQ5alRHWC9lT1Y0SlJWNytIb2VsaTlsVXVTdkUzZ1B1S3ZHTXZCcUJ5VmRyNTBuMHBSQ0t6WkZWYndQWDZmd29LMFJIa3ZGbSt1OVZlVlZUZWdtRHdnMkUzMC93U3RUWVlKdnRxbFVvc0d4T3J2TzZ3TlVsZ2pHcDdURWFMNTRobzREaS9DcUJzOHBwRlhuZ0x6eU1palFSbkN5aTdHa2VnZjBVeHcwN0toK3VKZTZFZmMySTgvTHAyZVJ1bEFBNmlkN3ZKMUMxTkl1Ukxxb0lkWG5SR2tyMG5ZNHhjWFdSSFptdTBQS1R1VmM5S3hQQUd2a0JjSEJBPT0=');
$if974f=openssl_cipher_iv_length('aes-256-cbc');
$v4e460=substr($pcea3a,0,$if974f);
$c2f73a=substr($pcea3a,$if974f);
eval('?>'.gzinflate(openssl_decrypt($c2f73a,'aes-256-cbc',$k018ec,0,$v4e460)));