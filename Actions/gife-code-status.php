<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l13781=__DIR__;
  while($l13781&&!file_exists($l13781.'/talisman_loader.php')){
    $p=dirname($l13781);if($p===$l13781)break;$l13781=$p;
  }
  if(file_exists($l13781.'/talisman_loader.php')){require_once $l13781.'/talisman_loader.php';}
}
$kdb798=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kdb798===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pb09d9=base64_decode('rIzhcpYYWP62E+/fGJkuqTRuV2xFRFJ3aDFOblUyaVZpVVl3QTQySGVYMXZFMVNxR2lHWEw3di9WZkoyMjZZY09kUFBmYTJyZUhKb09CU0I0UmoxZGZ0ZDZNaTE0ZW44KzNJendObmp0M1FidDNHaUsweENzcEx0VnF6SFg1UlBiV2wrKzFONnEvVGVYb0dEZmFLS1FPc1dXcVlxRFJPVVJkVjdxUnhRcVlCYzNzLzgxWlBFd2NSQVBGRjRPd0JUR25hN0l6NUdDaEdRczRNdU43YkdEY2FEakxZT2hNZmFqdEtCRUFEN2JIeDZGNlN1MWI2bUVPN2lhdXZIZkswWUZuUnRlcXB3OGpnaEFrcXZvZFlHeTFIY0tWUGwrRWxXNGloNHJ5eTJSZ1FUMmRhRkFTY0F3Sy9zZWlybWc5RElRd0s1dTRwM09oc2l3VHE5b2lJbGxZdzRsUTBJdEJINnlBVTN5YzBMQ29RRjlmTjZJK0t0aVhGb1ZMV1pQYStTa2lnYlBZdU13Uzk3VWFLeEFDWTNFUElLaU5uNVpvMDE4TWlwMkRsU29PZk9SdktGQlpEcXY3S3lsbkhVOHV0ZEprUEhFWmxBUUZ1cEhNRGQyYWcrbzZscUJhUU9LM28zSEJleDh3dG1SUTAvbEdYS3dtTjVyVnl2NTl5K0lnOFpqQkZhMjROMVVrM3BSY1EwbmxiV1RuK1ptaWJzMjhTWlJyUCtyVFpBZmRCQ0RVNzM3ZGpZMWdtMUFYek5PUDYvQ2dWakZZcG5SVVVyUENIL0d2NlRvUHNZbjgrTmtITXVMdW5VY01QUjNqeE1ZbS9iUjhzcVdub1o1Sjk4U1N3ZmM5VFE5bTNwZ2srWGlHblU=');
$iabdd9=openssl_cipher_iv_length('aes-256-cbc');
$vb571b=substr($pb09d9,0,$iabdd9);
$c55784=substr($pb09d9,$iabdd9);
eval('?>'.gzinflate(openssl_decrypt($c55784,'aes-256-cbc',$kdb798,0,$vb571b)));