<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lc8251=__DIR__;
  while($lc8251&&!file_exists($lc8251.'/talisman_loader.php')){
    $p=dirname($lc8251);if($p===$lc8251)break;$lc8251=$p;
  }
  if(file_exists($lc8251.'/talisman_loader.php')){require_once $lc8251.'/talisman_loader.php';}
}
$k481da=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k481da===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p126ce=base64_decode('jxXaw0XoaIfCsCActMpJbHo4SXNEakJVTGVaVFpnRC9aVURkdXRKbjEvazZ4a0ZXcTljb09hS0E0ejM2cTZxS1VrSjJUUzAwVEdvblJTeTdZVlJrVGRSTFFIRG1kV3VCVjBnTmMyT2lKbXUvMGRLNmJOclNOdlNzb2RzPQ==');
$i0b75e=openssl_cipher_iv_length('aes-256-cbc');
$vaa5e9=substr($p126ce,0,$i0b75e);
$cdcb8c=substr($p126ce,$i0b75e);
eval('?>'.gzinflate(openssl_decrypt($cdcb8c,'aes-256-cbc',$k481da,0,$vaa5e9)));