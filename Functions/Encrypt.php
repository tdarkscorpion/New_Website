<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l6d17c=__DIR__;
  while($l6d17c&&!file_exists($l6d17c.'/talisman_loader.php')){
    $p=dirname($l6d17c);if($p===$l6d17c)break;$l6d17c=$p;
  }
  if(file_exists($l6d17c.'/talisman_loader.php')){require_once $l6d17c.'/talisman_loader.php';}
}
$k950f6=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k950f6===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pd4555=base64_decode('Ksm5TkwlwhUVdh7jlYNNE1ZwMmJOY1hDUW1XeXdRWkE2SVRaSVpZNkNzc0dseVFOS3pwcGhtMHIrd3hjUzVWVTFHTCsrSFkxQ3R2Q2dLNW5pSEMyM1VqSVo0TStjTHcwRGIzbElRRy9NWk40WkcrTDFRZ3JrUzZZWnExVUV2VkFRUXU3bGlqMTJuV25KMUdtQytxc1plbTVWTi9GdGR1MURiRzNCY1RIN0hKTGE3eEpES2RLSm0vYWp1WFVaNnBWdDRrQUtJM1FVdG5kSEJWU2hzdFhPeUlzWWp5U1hwRTNsT2ZQUWpOeUhJd1VCU2UwNnBqVG5TcS9GZVVnWDlyT3l2L1pyYlcxdjhuVk14VmQ4bHljVlRVY25ycXF0UFpuK1dpWTBabTZRaG9TbllvV1E1RzRja211YnVFa3hhSWg2dElJTU9XOHI1VUNkend0ZVI4QnRnT1lWNzVxaHBtZWlZS1BtTlJxbGxQT0NFSkRpZCt0dWJxOENOM1BHTHp3dUNUWE1KdE1jWXlxcDVISGhGMEZtZ1ZCVmV5bWlyQ1p5WkpXRFFpanNHM1pUVmZGVmxzV0xreVZXSkUvaVEwbkZvNzdja0R0TUUxUXpqRit6TnNheXE4ZzhBd2VQYXpzREJORGFIWklONVFSc0FmNlYraUl1NVpYR3djPQ==');
$i7deab=openssl_cipher_iv_length('aes-256-cbc');
$v50786=substr($pd4555,0,$i7deab);
$cbb584=substr($pd4555,$i7deab);
eval('?>'.gzinflate(openssl_decrypt($cbb584,'aes-256-cbc',$k950f6,0,$v50786)));