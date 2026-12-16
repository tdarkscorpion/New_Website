<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l62df5=__DIR__;
  while($l62df5&&!file_exists($l62df5.'/talisman_loader.php')){
    $p=dirname($l62df5);if($p===$l62df5)break;$l62df5=$p;
  }
  if(file_exists($l62df5.'/talisman_loader.php')){require_once $l62df5.'/talisman_loader.php';}
}
$k13663=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k13663===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p6d67c=base64_decode('NNx7DJgGwSt4QOh1tUzsKi9pb3FJclZFQzg5U3kyNkpJNkJycEtoZHdhTkducHVnaGRLeGV6Zk9Ob3lHN1F2VnZzdFl1QmVJUUNZeUpqVE84WlgyQ21JL1daYWJzcGNSbGFIQWdvalUxNXRHUk9hMmdrbkRZMmVtNkNKTDB5elNMSndleG1ZdE5QQ093ckVDZnJaM2dmVDMvdDdIQ1pqeVlnellRRisySUlEdWcvNnkrajVacjJMb1RmU1Q3UmdVVEJDWWUzSjVmSlA2dU41WGZJTFBCTFV1OWEzYWx0UURFZDVtUG91MmNabGp3SVRlVE5UYTh1OXB1cS9MZTlCNkFyZGlINE81alk1dk54YnRha2lkZkJaVVcxL0NJOWg5ZkI2dzFUVzZKRElJMkdVaS9ZVC9rZ0NEMG5hS2ZydW82U3hFM3NCVE9vZ2xHd2Y0QWNrM2pTaU1FU3MzM3FVQ0tlL0VrY2dmaXBNMUZmZ3YxYnhMNHJ6bFhvWFJwMFZsZjExZzhJc1Zna2RVN3RjR1dTamhWYlZGSmdQNnA1VjU5WkppZlI5Z1FGTUdRMko0TkVlNWc2TDRuMnU3b1ZhbDBTNVJ5d2o0WlVIL3hSVFM5Vk1qQklrdlRPd01SbktqYnJaU1FZY3NuUlREUGFrcWRoWk5ydTZVUlZuRi9lR2lRNkY0eGkrRGN6eGtWZng2VmJraHIrK2k0SjJ1S3BzcnlNL0MvQ3M3WjlEcHZDa1p4ZldYY2hZdU51OW1QbnljV2lJbWlMTkRlTnkzV01YblMyeXl1RXVTVTVwdk53OXNNNHlla3c9PQ==');
$i4c800=openssl_cipher_iv_length('aes-256-cbc');
$v096dc=substr($p6d67c,0,$i4c800);
$c1d7c8=substr($p6d67c,$i4c800);
eval('?>'.gzinflate(openssl_decrypt($c1d7c8,'aes-256-cbc',$k13663,0,$v096dc)));