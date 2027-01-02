<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $le3dbd=__DIR__;
  while($le3dbd&&!file_exists($le3dbd.'/talisman_loader.php')){
    $p=dirname($le3dbd);if($p===$le3dbd)break;$le3dbd=$p;
  }
  if(file_exists($le3dbd.'/talisman_loader.php')){require_once $le3dbd.'/talisman_loader.php';}
}
$kfe9da=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kfe9da===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p9e024=base64_decode('hEoe2asvleUoI6LTKxjwfm9DTVdmcEJHTVJrYXBrVHpGa0VOaTdsWGFRVHNFUXlaYU1JZ0dhQysvNXJXZmFBSmNBcVFHRUpGOUZjN3o3VENEZ21seGI1RGp1NldHcnBIRjRnZW1kVW1DamswNW1lREpDNWlaRUxZT01wcVQ0cGNPWlpxc0Y1SklNUGpGT3N1Z3dlSXMwdGVIWmZaVlpaWGpwOXBNS3ZvT0s0S3p5RXQ1OGllRUhDT1hOWitPNXhXeDNmMGtlNU4zdndjT3p1NnNibithNW91ZGZxamRIV0h2VEZVblo3blFyM1NSUEdtcHN2UnViODRtbElNVWR3ZkxFVDlLc0U2RlYyeko4UzlRaTk3S0RJditXSFUwQ1FhVVhoY2Fob0Z1UisxSEVIWGNRbUlJVUI4dFpHbzBjR1ZuUU9wWEpFMFlaVFpIZlBEbE1ZMDJHd2VKSUNoNnpNWTRBb3RaMHZhKzQxSS9OaDU1d2U3WDlaR1BzMmh4d0d3cExBdU5PQ3JJYnE5V1RCand3eEpqQ2lkelJRQWlwYWpYTkt1cHY5V1A5RXlQQXRRKzc4aFZmRU1uUGdmWHIwUlE2QURka240a0FRSXRTWmlsc1dKd2g0RExEYjlKdE1memRCSUZ1bVFwTVJra2ZacjN3ZU9ZL25MT01zPQ==');
$icc0a4=openssl_cipher_iv_length('aes-256-cbc');
$v911a6=substr($p9e024,0,$icc0a4);
$cda0b3=substr($p9e024,$icc0a4);
eval('?>'.gzinflate(openssl_decrypt($cda0b3,'aes-256-cbc',$kfe9da,0,$v911a6)));