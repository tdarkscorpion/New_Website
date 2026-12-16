<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $la59c0=__DIR__;
  while($la59c0&&!file_exists($la59c0.'/talisman_loader.php')){
    $p=dirname($la59c0);if($p===$la59c0)break;$la59c0=$p;
  }
  if(file_exists($la59c0.'/talisman_loader.php')){require_once $la59c0.'/talisman_loader.php';}
}
$kea13d=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kea13d===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pf96bb=base64_decode('Lxnc5xCyfNVSuTf6tftvIGwrTk8weW9PejVZRThGeVBuWDVGSTAzQWg1YjdqaW9SL00wVUEwbUQ2NktjV0lOZVJjNnBIc0tqUlZZRGhDd3RGWnFkbXh6cDRIakFRbCtJNlR3eXpkck5VM1o1RDlueDgwdkg2REZRYVpHSk03WUhiQk5yZTcxQjBaY2gvV2VTeEQxbU1vMGZQek0raVIvZElvWUJrSS9NNDk2MTljU2I5QmtsdzE5SXNBMWprN2RlSXdwMGxLTHYzazJDWjVyRGR0T2tkN05KNktoa1hPbGE0WlU0SEplWXQzUVVZWGx3SGtJTlN6RDcrRk1ZcHQ2b1I4L0R4aVh1WVdKRzM1YmxEUXQ3cU50L3IwVHdzbFlEY3JsU3cvQ3BTTjFGV3lVNlVTNnA5bjE3d3BnPQ==');
$i0ce08=openssl_cipher_iv_length('aes-256-cbc');
$vd1018=substr($pf96bb,0,$i0ce08);
$c751b3=substr($pf96bb,$i0ce08);
eval('?>'.gzinflate(openssl_decrypt($c751b3,'aes-256-cbc',$kea13d,0,$vd1018)));