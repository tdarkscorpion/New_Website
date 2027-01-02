<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l06080=__DIR__;
  while($l06080&&!file_exists($l06080.'/talisman_loader.php')){
    $p=dirname($l06080);if($p===$l06080)break;$l06080=$p;
  }
  if(file_exists($l06080.'/talisman_loader.php')){require_once $l06080.'/talisman_loader.php';}
}
$k2655b=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k2655b===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p9b644=base64_decode('f82ZHcWO53gwzJExj0wGRlhzVFBwZFdsbHVXQW1RMVBwdThySlVDM2tUTUFDUmhIY1kvYWpjTm12bHpac0VoRGJnQzUyclVZai9FanpMeURwNXRmUGdBSHVPS2xNN3hoTkZSOGZLWXdYRzE0bzVNMzBtdGVNSFJJVWpJMkFOTjdoU2ZtWk5ad1dZTkxRR2JUMXlzM0FFaTA5MWllZDg1K0hTOWdveFRPWVJ0TkV1WmZYNk5WUFpUalhUYWtMSDdDWUEvcUNZTFkzTWFtQ2J1QVF1c2JibEl2em5kVGdFNm1WTVVmWjZVMFVWZ3dYQitnL3Yvd3VZMy9EMEIxK1IrR2FFRWphRjJ6U2ZGYlVrbmhhZjJseVJkMnhZekl2aE91anc5L0JkeGpCOVhDd2tWV1dKTWdidHNwT3VIdVlTNms5eTZIaU11K3FsVG5EQ2kva2hoVS9NdUNWQkZLUE5scWNHRXlqalZsd0hmaTlpeFlPNWlCTmw4eU9qSHowbmVuYzRCczNjV25sckM5OStOWmZDdFBGeWp0R0o4TTkzZVhPQ3RqU2JRSjZnMzFOVncrUTF5b2RLRWhMYmJNRmJ5MTNnVWt2Kzh3c2ZGSTAwOGpSS2FqZmw1TXZsTXBoNjN3MFRFSEF5MzRoUjdjN1dZVmpkd3RwWDB0THBnamlFci90MkloMHQrbGJiM0s3ODVRcWhxNmFuc3Q2LzVPTTVkNCtHS3dlNnNKS3JQdElaaUxsS1FNSUh1RlR1aXZvOXlOUDhTa21uQithS0NWdmJWdlhkVitsendNcTAvQS8wQy9zYzVXaVlwVTlSRWNRR3BJRi9aYVpqUzhPakZsNHpYSHBVYVhDY3JOTXljYWExZUllQWN1UnN3WHZCa1BkdWJtT09pODhVNHloTjVNWjRsZGF0QWxXRk8wNGtGWVdWSUo2QmZVMlFlbjBhSkFweXVqcTN0cWJyOEhXL2QrSnJVVHZ2cElVeGlDSnJ2RmcwZThRMkttT01QQU5yND0=');
$iaf240=openssl_cipher_iv_length('aes-256-cbc');
$v968b6=substr($p9b644,0,$iaf240);
$c39784=substr($p9b644,$iaf240);
eval('?>'.gzinflate(openssl_decrypt($c39784,'aes-256-cbc',$k2655b,0,$v968b6)));