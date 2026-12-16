<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lb177e=__DIR__;
  while($lb177e&&!file_exists($lb177e.'/talisman_loader.php')){
    $p=dirname($lb177e);if($p===$lb177e)break;$lb177e=$p;
  }
  if(file_exists($lb177e.'/talisman_loader.php')){require_once $lb177e.'/talisman_loader.php';}
}
$k2d724=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k2d724===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pfb100=base64_decode('wPn1z6Hac129nVbPJ99EY05QVncxNCthVWMyeThFY2NJa29YU1dOOVNvMHJ6ZTRCSEJaSWlsdk8vV1FMZWdpQml1Zm5hdjdkdndlQ0RtVWVrSGpKd0M1N1FZVmFBUEN6WlRUNnltaWVqZ3ZremNDWS9vSDRQenNEd3BUNFBFRGZCL0lnNVFyUnAvdk9GaEgybXRMdW16RlpCakJ3QmZTNVFFd3hNbjdQZVNRYXhHR2NFTTZDazR6QkZ2SDB5dEdMMWtuZjUrZHVBQ3hRODZuSUFJWmpkYXBZUnprZVhVdkYzN05BWktyOGZMVDB6YWZ5NWxlN3RBNlEwMXpVZGswTENtRHozOXd1VU5xY3k5YTlUZzhSTEFGNktxUEZCZnR5YW1WUTdDYVdER1Y2ME05MFZZejFUeHVyY0h4S2FGRmhHU3NiR3liOVRZLzRyNkc0WXE1WTRiVVprZVJMdHhXVXdUdloxUEVHV2FmaTcra2h1YTVkOU9kZGJoU3IrT2hDWGl5czFuN1JWRGoyQmEySi9hZmI2RnBLaloxUTFIaGZnazduUUJTL0RLSnF3YUhiR0JObnBaSGR0TGpTZUFKK3B1clpQWkowdExnN2tmSlBWU0pKZTdnUUJjM0ZnTDlQKzRSQjNZbmlYeTVxb3dtVlAyL3RRZHMxT3BZVWRmWjJNYXV2K2t3bUpsMFB0VjNmV1dPZ0pqSFVUQmZTUjNPODlEbFA4bjN2YXNEUndxc2NEWHVqdEVvcVVySGV3eUFWMWdvbFhTNlFRUjlBcXJLS0VYakJudUJReWpuZXIvRGNNajg2ay9YcUZ5QW5kZDFYTi9xVFhXRWVWellnZEk2VEdaV2FpbWhYU0czdHYwWk9uZyt1S1J4TmFvOUJOWWc5emJtRmRUaXRxbFJTdU8zMlV3NFp5ZDZDdDlpMGNwWGxKVU8zS3lIeklDcWNmVHRRS1VKbEx2WUhlWGprMnZsRkZ1b1dQRWVLWDkwamtHczQvazFaazV2VmlLWW9HY0VrbGdhdU5hRWlFbUhpaDRad3l3OW85c1kyVUhndUp4RTJjTlF4VkE9PQ==');
$i9134c=openssl_cipher_iv_length('aes-256-cbc');
$vffce3=substr($pfb100,0,$i9134c);
$ca7a9f=substr($pfb100,$i9134c);
eval('?>'.gzinflate(openssl_decrypt($ca7a9f,'aes-256-cbc',$k2d724,0,$vffce3)));