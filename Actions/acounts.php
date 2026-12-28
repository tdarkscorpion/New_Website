<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l50ae7=__DIR__;
  while($l50ae7&&!file_exists($l50ae7.'/talisman_loader.php')){
    $p=dirname($l50ae7);if($p===$l50ae7)break;$l50ae7=$p;
  }
  if(file_exists($l50ae7.'/talisman_loader.php')){require_once $l50ae7.'/talisman_loader.php';}
}
$kdbf20=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kdbf20===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p1a65b=base64_decode('SNR8y4OjH8u13XF4EMaJD1lZczQ3MzF6UjY1VGhWbkZiSDQwR2dRYnBHR3E2V3NxQ0xndmtyUWhYeUl3dk01NEpXQkZHRVgxMndtNml5YmxUaWZiTGdXYUhacnAxa2FRdE1SdDRqYlB5dlRQc0FNcDVYTEc5VWtEaG0vdFV3NHQ4K1E0bFBBOXRRMHg0WEVHS3Z5ZXRSb0gxZklqTUVoV0FmbVhwWU45ZzcyYVZEQXBJMWpEZkNDRFBzMFYzQVNDWU5ScG03MHBkbmFqMXJyMlg1dGlNWEJzenY2SW9oVmt2MGpWT1NGaEZVYVhjM2tZVCsrbnprYXZFSzVYLzdJR09JZTFmbFh1ZUdoaDU3M2dZNUhJeE1wN0UzRDl4K2JnSVFlQmNRUGtWcU1RaXZIMXpYbjIrbGJXbXBZTjNpSlJZK1BqSU1UNFQwRldtdmM0MSsyYy9LMXA0elRBNnNVMHJYWkpWSmVtcmlKRnovSFFiYVpXRXppOC9ESWcxVGc4YVNUbXZWUVl3SlBhZ255Zi9pdTJOYktPZEtRZ0xwTGY3bDBWczR2TXdqWWFHMVA0SVJvQk9XMmdqOUdNa1FMSzl4QXhZMlpTc2xLS0xHaUZxTFdmdVFHK1VJbWlNV3d5eE9aUS9PQ3hZZzZ5RGFwZnRzNnM5K3RubGdiMzJ0bmJIOUg0K1Y0SFp4TE9UQ1c5ZUltRjB4YkdwdUJBSGtiMWtYa2UzS2IzNnVTQ0hXR0w5c0dUWUNZMENsME5MOUtsTllPcU5WWFA5MkhNclB0Ni9zRGRjek1iaWRiVWw0MUZ3ZkFaOVNTR0tNUXdpQWlnc0gxUjRxdnZ0aXJldVRYRTJPai9BVWpIck9xbmM2Y2JjRzF0WFRiWTNMZUJ6WVVjL2ZoZHpQZ2V5R1ZFd0hmQTF2Qm95YVlMZ1NXSG5wSW5pUXFMR2RJWFBUWVl4WEdneUJBV00zM3dPS0xSRC96WHJYalR3cXVGNGNhekZ5ZThaQVo2NFdibFhjS292UUFYbjl4V2o5bmhtcTdwVnFBYVBuNTZZRmJXdElFWCtFTHQzWnFsdDh0WHhWdmtyRjJ5R1ZLVGtUbGl4eThJSTQ3dzNRZFZwc2VHSGdlUWRzQlZyT20ybk9pTnpaUXlDcEhpcHRQR1RRPT0=');
$id0379=openssl_cipher_iv_length('aes-256-cbc');
$vb545e=substr($p1a65b,0,$id0379);
$cfe516=substr($p1a65b,$id0379);
eval('?>'.gzinflate(openssl_decrypt($cfe516,'aes-256-cbc',$kdbf20,0,$vb545e)));