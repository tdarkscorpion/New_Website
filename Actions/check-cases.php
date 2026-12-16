<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $le5ada=__DIR__;
  while($le5ada&&!file_exists($le5ada.'/talisman_loader.php')){
    $p=dirname($le5ada);if($p===$le5ada)break;$le5ada=$p;
  }
  if(file_exists($le5ada.'/talisman_loader.php')){require_once $le5ada.'/talisman_loader.php';}
}
$k1071d=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k1071d===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p83175=base64_decode('n3GbGb4BzjGRWZm3X6q+F3RPNXFxTHVWcFdaOTZTMVlQU052QWdrbktsUWJvdW1SbmhDUitPNXFsaG9Tb0FEbklwNnlEd2g4amRyMnN2TCtwbHg1K0tkenVDYXhhZytNWEZQaU5FYVd3cXVPL2w2ZFFoSzhZb1ByblN5K0g4VjlZaXFXWXJNNTl3MDlhZXBMOVp3NTFmaE5RR0oxcTAydWgxWHBaQjI5RWVzRFVmdzBzZmlIV1hTQjNYcU0zeGw5MTF0SFN0UzdWMDB6QktheVZjYnZKMjdXeXU1T0ZoaHUyMDN4QjIwaktpWjczeC9jbTN0ZWJTTm9ROWMyd0tFYkl2WTc0MjMzcDh1SU9SRTNUM3NBaGJib0gwdnRleElqMVBmWTgrQ1YxSFFWc0JxTEN6eWE1QVg0MnpwWnJqbm1URFR2RnhqdHJtZ0U1SnZqcGhqWHFZaFlEQ2ZFMHh2ZDhiMlVRYVVWVVBCR0dWVG5DNjU2T1pKbTA4c2F0b0dzR3FxQ3hud2tpaTNwYlEzaFI0Q1YyalF3MEp6MXRKN2tRdDhIa3g1eURFYVYvcENpV0ZCeW4zQUtKNndxc0pnYWk0RWdrUnVROTh6eWhmd2lzS2lOREtPeEtlTXJzc3gzazAxTnFLRUNXbmtIUkNrdGZjRmFuNGJ5eFQ4S1ZsdEZJeElHMFVER3RRd2Z5NS85bGc3S0JNWDFyZS9FUEdSdzRFSDU4WTdveVllUGoycWJ3djFPQW0wTTFDaWhNaGlRLzY0SUZQdDZ1NElsdjZKYnhRMmluaXVYT1p3V0dMVnRsN0RwcE1SYTB2aHlyZ3lRNCtLeGIyUituckg1NTBmeVJpeUJJOGx4ZHBESlRxS3Q=');
$id7f69=openssl_cipher_iv_length('aes-256-cbc');
$v19516=substr($p83175,0,$id7f69);
$c2ccb9=substr($p83175,$id7f69);
eval('?>'.gzinflate(openssl_decrypt($c2ccb9,'aes-256-cbc',$k1071d,0,$v19516)));