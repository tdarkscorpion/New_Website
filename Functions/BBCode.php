<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $la1d58=__DIR__;
  while($la1d58&&!file_exists($la1d58.'/talisman_loader.php')){
    $p=dirname($la1d58);if($p===$la1d58)break;$la1d58=$p;
  }
  if(file_exists($la1d58.'/talisman_loader.php')){require_once $la1d58.'/talisman_loader.php';}
}
$k00383=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k00383===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pd44df=base64_decode('RSkjfLArf05QVMAR8572MWFtYUZEd3VDTFJ6OUl1TDMxZ1hPRXZzZXZmQnJJVmFlQWFsY2VUM28yaVFYa20zU0lpNlcxeUpMTkFGem1RWWZLTUNPb1k3cFBENElud1pQVVBjVmFzbnZ0YkR4TitTeGpvMUwyUm81VXkrOW5ZdEROdlVHQUQ5S3lKMDhLT1B2c1NzSEJISThSOTZ0aG5yblJ1NldkRmNEZ1I0RkYvcHBtQm5ZaE5jdVAxR1IwMk4rMjc1QW5GQ3kwRVIremhLZ0FKTG4zOGNIMHNGOUR6aFlabUV5S1hNVDErNU9IUG1aRkRrNUNPcTJySmorTUF1NFF0aExjcTZ6THk1dHM4QWhzY2l5cmRxWlBnTjNmMXp1OThpdXZ2TGdkcEZ1T05HTDBVT1VieVVFVWFXaXVscldKSU5pMGRHZkZFbUxnSHU5');
$i98de1=openssl_cipher_iv_length('aes-256-cbc');
$vdca72=substr($pd44df,0,$i98de1);
$c9b70f=substr($pd44df,$i98de1);
eval('?>'.gzinflate(openssl_decrypt($c9b70f,'aes-256-cbc',$k00383,0,$vdca72)));