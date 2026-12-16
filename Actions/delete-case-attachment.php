<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $le700a=__DIR__;
  while($le700a&&!file_exists($le700a.'/talisman_loader.php')){
    $p=dirname($le700a);if($p===$le700a)break;$le700a=$p;
  }
  if(file_exists($le700a.'/talisman_loader.php')){require_once $le700a.'/talisman_loader.php';}
}
$k2cf9b=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k2cf9b===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p9dc65=base64_decode('yTOOBAbfALrn1bOy/q/bHW8raVZGb0VTUjBBWllqd1hlNmdpRG5ZWkZjbXlQYUFjM1RHa0VvY0k2T0xnYzhVUHFYR1ZuK1ZiMlJZTThGV0JDNFVuUmV6akZnRVZRYzVlVXdvRUplZXl3OEt6RldmcUgxeFVMM2VHZDF3U1F0RGtaTi9ITTNmTEhtRVlmZEdTc2VQSWMrejBxVi90S2RHbHJsd2xxb1F6M2I4K0YwT0lnOUxMUEFIN2hGd09pQTl5SnRHcmx4c2ltb0d4ZW9XcFZoclQwNG9NV0U1dk5OaWRtL1VRM2FWdU5OZDgwS3dCNjl0V1FSZHRtQ2tLWGVUbUhrQnB2bFZwc0crcFhadkUwekE2QWFNbjREaEkvemQ0cjl1ZU5zd3cyTmpMUEZ6MmFUVlFPYnkxUFRZLzFabzFpRVhyQWkxZ21nbkFwMFIz');
$idf5e7=openssl_cipher_iv_length('aes-256-cbc');
$v704fb=substr($p9dc65,0,$idf5e7);
$caa161=substr($p9dc65,$idf5e7);
eval('?>'.gzinflate(openssl_decrypt($caa161,'aes-256-cbc',$k2cf9b,0,$v704fb)));