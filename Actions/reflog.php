<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l0e1b8=__DIR__;
  while($l0e1b8&&!file_exists($l0e1b8.'/talisman_loader.php')){
    $p=dirname($l0e1b8);if($p===$l0e1b8)break;$l0e1b8=$p;
  }
  if(file_exists($l0e1b8.'/talisman_loader.php')){require_once $l0e1b8.'/talisman_loader.php';}
}
$k1a038=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k1a038===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p16dcf=base64_decode('HaTagjsN/eESSEDaCdpRq3ZFWXYvL2UzTHczdURDZmZ1ZlNXeUExSCt2aHVqeEdrdFJseGk5UjdRYlFMUDFEQ1IwYXJnRFB0YXpHTGhMQWo3bVFjMUVxNVFkczFWUWJpYS91UzNuWFZ3WEh4U1BmdXhaeTU4aDl4NkdUZUhjcXRIZUJnOHZ3T1pqbWtWS0ZSZ0R4VVFUZnJNSkRGK2l2eVlGajlrVSt6Q2h3cDRMZWdFVWJTZGVCdTRWOWhkOWk0T3ducTBLRTB3d2o4R01LYmcxdE5UZnVKRXZBN2c1czNUTEV0Vnh1eVBSZlNzM1JyMVlSdE9JZS9uNkttdGpLNWRYYXVXTHVFQWJVd0NkYWhCeGZVU3c3V01ENzNOR1hLSkdTK3Y2L3dzUi9wSTc5QmFTSzE5VS9Uc3B1K3hmVFBTRjBiT1Z0OENSVmJHcW9BUnlxWHRPNEpmUkYxOVp2cnFBc1lhYlAxQndoT1BDUllyTnAvYUV1NnR0R0o2em1TRXEyL2ErbFFQdHNKM085bUlWblA4K2dCeUZuY1NWTjgwaFJxbXJ2djNkM3NiUllpWE1VMkk4RjF2Q2cwUTFGYTZqTjRucVdtNmRMQ0lUbmxyQVF3RWI4WlFQS2d5QU5kRGFLT1JhN0xkV1FlQmVqK2ZIVCtydkMzdFVud1l4VFh2V3l4ZEMvc3hCSlM3dHJ2WWUwdGhSdzMwV01VYTlNRTUxSlVodlVNSTI5cXAyN2RTdHcrOVdkOWxtZnMvT2VJcjJiTXltaEZzTkRLSHRxVzh4L0ZCZmphQW5NVHZvRmR2dXdFWGlMQkxpQWh0T2tMS2FoemlkMGVXeGExcFBwTVBQdG8vRGorKzVuckE2R2E=');
$i861d8=openssl_cipher_iv_length('aes-256-cbc');
$vdfffb=substr($p16dcf,0,$i861d8);
$c02802=substr($p16dcf,$i861d8);
eval('?>'.gzinflate(openssl_decrypt($c02802,'aes-256-cbc',$k1a038,0,$vdfffb)));