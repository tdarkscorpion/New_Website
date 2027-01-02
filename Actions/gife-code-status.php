<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l2f0d3=__DIR__;
  while($l2f0d3&&!file_exists($l2f0d3.'/talisman_loader.php')){
    $p=dirname($l2f0d3);if($p===$l2f0d3)break;$l2f0d3=$p;
  }
  if(file_exists($l2f0d3.'/talisman_loader.php')){require_once $l2f0d3.'/talisman_loader.php';}
}
$k97c8d=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k97c8d===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p7d71e=base64_decode('o9jskW7XEmTpHztXNln/gVNqUmdSdXJuVURBcXBBNmQ1d3VkN0dSVjRIR243emNaWEI4c2p3NW91KzJaWndtdW9ONzZIdENvdURnajkvSkwrQmhhSTFoQzJCS3NaaC9BOG1VWU9UUldKUzNJcVRyeEZxMjZFanp0YktURXYzbWNPQ1p5T0xFVW9KRkFFeW5CNCtMYmRjb2tFaUxhVXlzcm9LbmlmbXdJYTJ4RjBQdVBRcmdrQVYybk5PekQzNGNIbERNeW5DaEJnSlUybHJOTDhZVnJqbDFMUTVoWlhOUnZ6UEpjNm4xaUFtOUZrUml2K1IwbXZWQmt3MUJ6VG9mMFQ0S3RFYWF4aUVjTDVtQ081V1VRU2NScUVRQ256d3BZeHgybFBwZStXYnBPcU8rbUhiQjhuWGFOQ0hHelR4YjRmK3R2TDBKczdjek1NLzErY1J4eCsrS2o3STM5ZnJmOEFTQlJNSVI1blgzR25qUkNVNjRlSGhWNUpJNENTLzdleFRBTUtoL2hQdE5MRHVMbkpYWC9WZnFSTGNuWTljQzA2V1BHdElyRXZEUmFvcjFOSDBZcDdFMlV3MjZORENGY014M0VSZFdNb2hEb2NtNHVLRUhSeXNMcGFKRWhEK0FHaDF2U1JyOWVhcU9MWVNQUXdsbHRVNG9yZGVTTDN5M2V3YTV2Y3dIYlh0N0toOWptYXBSUWtaVWNBTmhhRVkzU0ZkbmoxMFNuNmFPd3hURGdLa09rSVh6TTNSVGpobTg3NHpWdk5JUGphQTBjSmNpMi81bFFROGczUnpuLzNLYlNCbHZTSHFSY2loNWhyTTNaWjczL081cFg3Wk9va2V1QnpqUStsYWRaNFFzR2pDUEo=');
$i49439=openssl_cipher_iv_length('aes-256-cbc');
$va5964=substr($p7d71e,0,$i49439);
$c503cc=substr($p7d71e,$i49439);
eval('?>'.gzinflate(openssl_decrypt($c503cc,'aes-256-cbc',$k97c8d,0,$va5964)));