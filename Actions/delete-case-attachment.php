<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l54787=__DIR__;
  while($l54787&&!file_exists($l54787.'/talisman_loader.php')){
    $p=dirname($l54787);if($p===$l54787)break;$l54787=$p;
  }
  if(file_exists($l54787.'/talisman_loader.php')){require_once $l54787.'/talisman_loader.php';}
}
$k2b48b=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k2b48b===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p026b6=base64_decode('6KC3fOXDmqTKs2ebOzQJWW9xV3dDeWRsY2pPaUtYbFRiWWxLS0xlNzhOaDNLQjNzbTJOSkR5RjE1MEZlNFRBYUcwY2NGL3ErSENrUVdweEpwU2xyYUZvbkR0T2ZTWk9BZjhoejR0U2Y3V3YxcW1qdDBwRUJWZjRpUnBlV0xQY3puWERkOHQyQzdzR2hSUzVrNHh0N2I5WGU2UXV6R1BtTEhxazBiMXdySXhLSzRhaE1TbXVYSUtLYklhRjlFMU1TLzlNMGYwU0ljc3JPVDBEUFJ1bENlVCthWVU4UnUveE44U1N4L3ZtOXM3VHlnTk1XU0d6bFp3bXgvL25EWEhLSWZJSEdiRnZJS1JzUVcrZlBVK0t6K0dtdno4bHRmdDY0Rkc3UVhVcXcrWDgzRWlTTjc2WnJwN1BsUFNQcDg3TmhaZnhMelE2VGJLOXgwdHB3');
$i383d7=openssl_cipher_iv_length('aes-256-cbc');
$v7e2b8=substr($p026b6,0,$i383d7);
$c38fcd=substr($p026b6,$i383d7);
eval('?>'.gzinflate(openssl_decrypt($c38fcd,'aes-256-cbc',$k2b48b,0,$v7e2b8)));