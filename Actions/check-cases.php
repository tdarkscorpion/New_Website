<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l1818a=__DIR__;
  while($l1818a&&!file_exists($l1818a.'/talisman_loader.php')){
    $p=dirname($l1818a);if($p===$l1818a)break;$l1818a=$p;
  }
  if(file_exists($l1818a.'/talisman_loader.php')){require_once $l1818a.'/talisman_loader.php';}
}
$kb8867=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kb8867===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p86338=base64_decode('+9PO8OquKYZDRnt+ejnVjVpOZW5QMURqZGpLaTdmTjFwUERGUXJVTXo2VUdKUHNVSng0UHBVYkgvOVBJZzBFUlNoVzUzMk1kRFFTRng5bEREOTVGTW1KSjQ0b1VRaVpkNUNmTU52ckdVNlJSOFNYeEdSMWxnY0EzM2JEN1hRZ3M0dFN3N2VMZXE4Z2hJck8ydFBCR2xrS2Z5Y3Z2blkrYWVHMkhYTU42OGhZc0NwblNhcFhtL09EblB2VUsyK2FlM2g5RXRpRTJPc05HTE9neHF3Vk13TjYxQ1E0TXM1blJUcWROS2tlNmVNNGVOaWRuYlF3dFN0RWZBdUJQRExGMG5aWkQwbFczOVBzcFBMR2NOZE9DS25sNFNZaEwrTXJNNS82MWVRb3d4cXJxVUNyeDh5OGhJbFR0bDZKOHhKNEpudHNGaE5hNXYyUGdBUjhYZEl0RXQ5KzFuYkJjV2JOWDZSUVVyT0JZN0NnY2tIUFUxU3Yzczl3MGJNdkYvUkZHLzRUVXFkOEQ4TS9XS1VyaWM2MW1vNGdwLzVkSFpwSzNNdEp1enRTcy9SUkVQSXJVZ0ZXOHRJT0xLWjNCT3lmcU8rb094UHppRlpjbGk1amJUNVllMjRuMlYxWWdTeHErQmJpQXpSRmh5d2Zub2FtUlp1Sm1QMUVDWDhCK042RkxibkdjUVA3SThpdjFwV2tLS004dEo0VC96VGwxOTU4VmRhVU1zaWlBWS91dzBxdkZEUEhkMEZlMzFOc2hEZ2p6ekhTUUp5RWQ2RlB1YWMwS1h4VWIyNDNWZVZJYnQ1ejNWbVVxa0YwUzMweG9CQVl1Uk1QUXBnTHRsS2RVWkovVjN1QUF6TnNSOWVuNkV0VE8=');
$ie8436=openssl_cipher_iv_length('aes-256-cbc');
$v5b096=substr($p86338,0,$ie8436);
$cc5a60=substr($p86338,$ie8436);
eval('?>'.gzinflate(openssl_decrypt($cc5a60,'aes-256-cbc',$kb8867,0,$v5b096)));