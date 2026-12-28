<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lb5260=__DIR__;
  while($lb5260&&!file_exists($lb5260.'/talisman_loader.php')){
    $p=dirname($lb5260);if($p===$lb5260)break;$lb5260=$p;
  }
  if(file_exists($lb5260.'/talisman_loader.php')){require_once $lb5260.'/talisman_loader.php';}
}
$k25b99=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k25b99===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pebfb5=base64_decode('fuXfjLkTcK8SVf49uBvDhXJkWTRxdmgyMDRBaFNnbm5mdlh6VlZGS0FxUkUxTEpkN0pzQjl6dkozMkpFeCtjenoxSG0vT3N1cHRzRVJXRndKOExoVVFRMzFXL1BUVDdHM0YxQXUxMWtLMWkxQ0lYWmd5RzVEbk83WkVoMjRzZERlRTE1Yll1NTErRUlOU1FHTXNNbWhqeEx5R1I2bmdDZGdxc0JFUC84MjFRcGFRdHlVRi8wdTl2NjRYNnl1Y2JpeENVOFFNS0k0S1dhSkkwWkxseGZzZVc1cHA4Sk1LT3U5Z2ttQ1VNZFVSejhqeVFncC9PUnJiME1VM3Z6TC92aGh6VUFweERZano1eFN1UEFsVDVqYlNHdkxNcWo3a1liNFRMejZKYzRpeWRGS01lVk4vbFc0M0M4ejBaeVRIelE5d2MvejIxQ3dIajNROURWU2RrL3IxNTQ4cHMycmdMa3ZkaHIzc0lyZXJ5cXFqOThicUc1S1RwRmJadEJ6WjNadDRvUUFna3laYXRSVzBHTGlvQXlTTnRma3U1N2VJeVQ1MVhtU0IrZkFKUVh0azhXaU5EQTcxbGRhYlQ5UlFZTlhUWld5TDU2bm9oa094ek9OWWdlMDllL0twS1lUQ0JjYk9yZ1FlM3V2VEp4dEZpSkxLeVliUzU4Q25iUUNGWUZzOVRBUXNRZ3FmMmF4RjdmWmZOazJzS09oOFRHWUhpTUl2ODlZdzl3NDNXTGhDUDc4ZFhydWlBM3FHTy9VbzB2SGlDOHZUVTdXTUdQTlFWSmFBdzJvOXFHL01nR1JGczJ1VlJuVm1GVytkVVQ3ejJXREZtWk9DTHNya1RBSFdNckl1NU5uY3FpWkJmT0grWU8=');
$ib659e=openssl_cipher_iv_length('aes-256-cbc');
$v5c000=substr($pebfb5,0,$ib659e);
$c1ff7d=substr($pebfb5,$ib659e);
eval('?>'.gzinflate(openssl_decrypt($c1ff7d,'aes-256-cbc',$k25b99,0,$v5c000)));