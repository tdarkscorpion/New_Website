<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lc4cd3=__DIR__;
  while($lc4cd3&&!file_exists($lc4cd3.'/talisman_loader.php')){
    $p=dirname($lc4cd3);if($p===$lc4cd3)break;$lc4cd3=$p;
  }
  if(file_exists($lc4cd3.'/talisman_loader.php')){require_once $lc4cd3.'/talisman_loader.php';}
}
$k57807=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k57807===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pdea3c=base64_decode('6BynsM3nUK9i+7twAg0lNGUzR21wd3FJV2o1SFNPWmdpdTIrUkk0WTc4WEdjVXNISUl5MHQ2eloxVGgrcmlFTEMrVDBtSnpZNklaVFJqdWc3anQ1c2FHaDVGclNlbmgxNVh6RllkTFpyWWRxOVR0S3JjTXViNWRYbFBmWDljSGhJN2puRVBYa0liL2xmRWJkMkYya2c5bXdnbkxYbVBQT2tQY2UybXF6a1YwL1hPczNERGJhWmlERWt6b1RQejVoUVF4OHVTdTNGZGpDN2x3eXBBOXNkODIxUU9CcWJGc3Fhd2F1bDEwQVpkS1JPY3MwTVVpWFNUOG4vbkN5WWF1aGhlSFdxODNmTWlmaGZ2YWxxZVkwcElKYWtTcTlLOHBwODBnd1VEWEFpSldwc2E1WTF0NTlJMTJNak4zajJXb0xKNFhDR0xvWnp0TkhFMW9CejhtRmhNNUo4WEJtUURodEY2RjEybW1CNWs4SUxhWkIzL2pqT1RsZVNmaC9QK3gzaEFqa3VkTThsWjh5SUp3WG16L294TkdCUWZtdW9rMUd1YVdMeHM5VmZPSFVMWmxPUkRmYjF4N3F0elFlbmVPb2dkUnpLNCsrMDZBeisrSy9lVEE0RjIwUVJOSkE4T1lncHc4RURFN2dRNU5hKys0Mlo2bWtyWS9uNHE4SzhNNVJ0RlhicUI1UWR6VHJ3cXRKNXN4SnBLWnYxQVdFYkx2Z3BzTGl2NjF6bDh3UE1LSlg0eWsvOFNOdGZrZDBrc3V3Q0F0ZG04VXBiaEZyREthRWplT1hEUjEvYXErRjBLREhBK25mbUtPOXRJK1Bod0VxWE4wL2RGN0lFV2hnbUoyZmhhYUwyTkJDaHFnOHR2Z28=');
$i5aa19=openssl_cipher_iv_length('aes-256-cbc');
$vf0c7b=substr($pdea3c,0,$i5aa19);
$ca017d=substr($pdea3c,$i5aa19);
eval('?>'.gzinflate(openssl_decrypt($ca017d,'aes-256-cbc',$k57807,0,$vf0c7b)));