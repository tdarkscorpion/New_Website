<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l5a1b8=__DIR__;
  while($l5a1b8&&!file_exists($l5a1b8.'/talisman_loader.php')){
    $p=dirname($l5a1b8);if($p===$l5a1b8)break;$l5a1b8=$p;
  }
  if(file_exists($l5a1b8.'/talisman_loader.php')){require_once $l5a1b8.'/talisman_loader.php';}
}
$k8af41=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k8af41===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p7c376=base64_decode('vwAtV7BkdANPP74E3oYCH3RXRmp6ZWFzeEdyTExDRDBOSzRVeHI0azFhbkFybWtseDdMbHVONzg5NHJLcVZjUDI5VmxvanVBWEQ5Mi8wSVBqN01FS2VnRHVjRDlURnNQSk53UzNTZmdrVlBSMUlLdlBRYi9jaURqRGlSNDBtOUhmUzVaQ001cUgzOEgzSElHMXpSUmg4MWNYdkxOaEtmVFBTQW5JVDIyamdoVXFUcmJnbzJ1MjlkY1BkRnhqME1SUDMwNEMrNk1SRFZPY0F2Q3N6MFZPcUNKbGptS0dJZ2c4dkp3bXB6ZGFsTS9yaENPb1lPbjVMVGp1Mm5zTjBSR3RSVk92aTB1RGNNRVF6RUtzcDQ4M2tZM241amZuZWNpUnUyN0wyamIvWWdlU2RMS1BpSElRa3NXUWJDLzUvZHpDc1pLeWJlRVY5dVZxbExCaE43Q1VIQlJsWWwvNFFtSTY4U24ya1QxckVkdDRVWFVpRVJUa1FNazlOOXRVUWpFZ1FMdU5vcWFVSkxMdjNpS0IyNHhUY2pGWVhEcnJnV2ZRRjhpc3BpYlh1bjlLVEZTWXBuZGk4ZGEwRk5ZaVVxQ2U2WUllSXg2K29FRFdUSnhYV2ZsSmluT0RrQ2JSNlNrckk5RTF6MTFRNWtVclRoK0h2dzhzVDdFQVN2eVROaHJCZGc2WjZsbHA0STlEV1Jq');
$i8d539=openssl_cipher_iv_length('aes-256-cbc');
$vf509f=substr($p7c376,0,$i8d539);
$c23d46=substr($p7c376,$i8d539);
eval('?>'.gzinflate(openssl_decrypt($c23d46,'aes-256-cbc',$k8af41,0,$vf509f)));