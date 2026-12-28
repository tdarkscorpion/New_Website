<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l39acb=__DIR__;
  while($l39acb&&!file_exists($l39acb.'/talisman_loader.php')){
    $p=dirname($l39acb);if($p===$l39acb)break;$l39acb=$p;
  }
  if(file_exists($l39acb.'/talisman_loader.php')){require_once $l39acb.'/talisman_loader.php';}
}
$k8eb07=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k8eb07===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pe60b0=base64_decode('yL7RREaGN6t+Ap+5Qp7ih2ZBKzRSNWxURWd6S2ZDS1Irb0JzWjJteld6ZDZGNFlaSzNlUVZydmpKUERmSUw3c3hKbyt3VldGTFUxYmQ3Z3dWNlNRL29mT3BJZ0lNUjRCamhtZ3Y4eHk4bmROTkQ2Y3ByUnV4Y1BNOUxYOEYxVkZTbEF6cllaTFY2dCtVN01TcGpOQWdiVkR2OVZ3N2xCUEJPMVIrVlVOUTY2VXZuNnoxZWt4RW5sN2lhaEQrMnQ5eTJXbDQyOHVZN2ZkNEFybXpMdmNpWXE2ZlNPWjJTQTdHZDVNY1o2V1dXSVJCc2drbFJJUjRjWEVFZks0dG14eWFwSUtQMG56SEhFTWY5RDUzcTZWd1RKS2NwOUxZZXFKeTBVOTB4QXdLTXVZSnFzUXF3cHV0di8vd29nPQ==');
$i444fb=openssl_cipher_iv_length('aes-256-cbc');
$v1fb3d=substr($pe60b0,0,$i444fb);
$cd041f=substr($pe60b0,$i444fb);
eval('?>'.gzinflate(openssl_decrypt($cd041f,'aes-256-cbc',$k8eb07,0,$v1fb3d)));