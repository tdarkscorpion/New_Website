<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l2162b=__DIR__;
  while($l2162b&&!file_exists($l2162b.'/talisman_loader.php')){
    $p=dirname($l2162b);if($p===$l2162b)break;$l2162b=$p;
  }
  if(file_exists($l2162b.'/talisman_loader.php')){require_once $l2162b.'/talisman_loader.php';}
}
$kafbcf=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kafbcf===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p848a1=base64_decode('qEK9A75C6b1glDIspHyqSWxiWnA5Rk0zZ0Vvc1N4L1ZuV1pwVEMzWkhqWXhyVHBSMkF5bGsvcVNUSldxRnUwMGNwVE41Qjh6MHh0M3lmYWh2R0VIcGFuMjdzczQrUDZYdnM4ZFAreXJxaVEwSGNxY2xCNGZ3QklUUmpkSkVEQnB6MWVMMDNNdld0QUdoSWJvTW9VZWxuUXNmdjZCcEI0QWVsTDJlYmtEQmg0UXZWV1ExTWY3RFhGSXR4MUZkQ1RtZENvTzNJWXhRQUJjSlFUakNMbDhOOWFlS2xmcHMzeHpMNmN6a0pkaytVZmoxaGE3NTcyS0JxQklFVzh5eHNNbi9qejdSMGpiTkRuckdiWE5JVkVDTkRuTnlMYnpyazJTcDJyNGNieTMyQUhkanA5ZVhHNjdTSGlRTU4zQjZxbEdZUnJhTmJFaklQbllaTGZTczVudndNUjl2dWdXTEMxb29wZkNEblh0WVA4K2ZyREFIbTF0S1pWQ3FTRGxiUHZvcy8xRUNKSGl1ekJBZmZkdUI5aGYxUFlwUitQTG1hWGhzbkw4cGh6V2VOcnlkSjR1amxITmQ4NnZKam83cjVDb0FwZitjb3V0QTJFSHRxTk9oMnlJSnZiTWFjZjhZdEhnRDlud09nZzhFOFd3YSs0OVZoMGtvcEpJb2NtbklDbGtaZmZRY0t3WFUyT2R0cFVKZUc3Qk53eXYyZEF5a1JGa0NNMkFjMU1FZWp4aVNEOFZLc2tjQm52bXJIUTJKZk9JZUwxTXh4UEhiekJkN2NuazdHTllydEtTeEl4OUlGdTEwZ3oveTZHbDRtbHl2b05ENDdZVENQVFNDK2hKNHJaR0daZC9xN1gxT0ZTakRKeXVCaThuNG11T0RtZGFqeWQzZUU3c3NGRkFEdWxCcUxQT1lUNHZsWW5tek5UQnFUUFBNUXZZQjhrQ1B1cGV0ODl2b1JZb3EzbFlETUtjL0hEYmRxYmI2Rzc3eklXM3RUblJzQ0VvM2ZxM2I0Yz0=');
$i82686=openssl_cipher_iv_length('aes-256-cbc');
$v1c7a3=substr($p848a1,0,$i82686);
$cd3ebb=substr($p848a1,$i82686);
eval('?>'.gzinflate(openssl_decrypt($cd3ebb,'aes-256-cbc',$kafbcf,0,$v1c7a3)));