<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l91404=__DIR__;
  while($l91404&&!file_exists($l91404.'/talisman_loader.php')){
    $p=dirname($l91404);if($p===$l91404)break;$l91404=$p;
  }
  if(file_exists($l91404.'/talisman_loader.php')){require_once $l91404.'/talisman_loader.php';}
}
$kbf52b=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kbf52b===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p3da4d=base64_decode('WX9Ei/InsJFgEqPL+8wAylVZd2lzdnA4bVZCczI1R1NSTXU3aEsxR3BGM0Z3UlRreHhDT3RiQ2tXdWRRVnhaZGw4VktJdHR4S2krVklMNllLVXdmMHpmT21NektyNkN5a2NBN3YzOGdGeFoxTFJzU0FvNWVNaGoyME9FPQ==');
$i20738=openssl_cipher_iv_length('aes-256-cbc');
$v61b24=substr($p3da4d,0,$i20738);
$c3af18=substr($p3da4d,$i20738);
eval('?>'.gzinflate(openssl_decrypt($c3af18,'aes-256-cbc',$kbf52b,0,$v61b24)));