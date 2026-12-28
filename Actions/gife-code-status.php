<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $laeba6=__DIR__;
  while($laeba6&&!file_exists($laeba6.'/talisman_loader.php')){
    $p=dirname($laeba6);if($p===$laeba6)break;$laeba6=$p;
  }
  if(file_exists($laeba6.'/talisman_loader.php')){require_once $laeba6.'/talisman_loader.php';}
}
$k2b553=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k2b553===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pcc76f=base64_decode('Nv84WjU1r2tUWpbpG5sNl0o3UFNJTThpL2duTVFNZnZpY3ZiR3NWVThmUGprOFRJMFlvRDF2NnJiRlFreDRzUlM4WnVKZTdFMWhnaXlwZUFqQlpERnBwTEpWbmlCK0lqcVBTK3pvTENwcFcxa1N0MkNhRFhZN014REFCaWJPM080blV2eWdxd3MzekdaN3Z4T3dyK1RNNHI5WlRKY0IyWEtKd21wU3VHcEVJMUFWRTVxalc4VWx3ZStCTFFtcm4wM2JQbWljYkxkV2w0YldBK0hDUjR2Wkh6ZUxXbHdYSG1oemZ4cUhOaTVyU3BlYVZMWkw1b3VIVHdBUTdyMHY3ZHFGVWJlbmZvWDBsWmVranIrQ2NWSWx1dkJxeEtHZ1lpVlc2blVwQU1GOUF0MEZFYlRmMnN1Z3NycVlCRmc2TDcrRkJlc1dTay9ySitvUE1WSDBOYlN6MFhQUFFaNXBlcUszNXhwNDBnNDVuQU9BTnorbzUvSTk0RHBhZjQ4R2Z1ZWJ6Rm9vUFVNcnJsbzBqMzRiVVZYZGxOdHoxWjJCUklXTU41V2hudUNQQm5LSEl6WVhqVU1EOU1kc3BGczI0SHZ0dEtaajh3VlZHRmo5VUsyK25hY29teXdZVVFyTExmL09aY0xTUytyMjBGMXgvZHI4cUVscWkyTkpYWVFLMDVIcVVGVTFZWTltTUJwWHNrTmZpeERMV0EzU2dwSEp1RXoxUGJtVGNMTCtKNDQxUXM1ZVJXbC9tOHd3SVNTUVVaMmJJdG5TcyswWTNVb0JFakdKR21SZ3gxSXZLaDZQN1YwQ0hjZnh3TFh3Z1JVcjRId0hSaDJRMmlJS3FBYk40bkU1NlVGamRKUWN6eWIzTUM=');
$i7b91f=openssl_cipher_iv_length('aes-256-cbc');
$v2e702=substr($pcc76f,0,$i7b91f);
$ccfb8c=substr($pcc76f,$i7b91f);
eval('?>'.gzinflate(openssl_decrypt($ccfb8c,'aes-256-cbc',$k2b553,0,$v2e702)));