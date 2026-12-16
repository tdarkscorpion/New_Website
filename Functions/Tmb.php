<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l1651e=__DIR__;
  while($l1651e&&!file_exists($l1651e.'/talisman_loader.php')){
    $p=dirname($l1651e);if($p===$l1651e)break;$l1651e=$p;
  }
  if(file_exists($l1651e.'/talisman_loader.php')){require_once $l1651e.'/talisman_loader.php';}
}
$k41a6f=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k41a6f===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p76fc3=base64_decode('i0bYY0J+laSGoMnE42aHU3pZaXkxeFhmWlBIUFkyQXo1dzNLWGpWS096ckZxUFU0eEtiNlM5Y3BGVGxOeE5WWnI3NXc2d3R5Y1p5ODF2RnJaOG9abzJOREVuS1R6QTdGdjZxbHFsN3dIRU5JbEFpK2tHeUdqaDlPUlNhR1ZLZVcyK2pjUjhwcDJya2svUjlIK0ZBWEh0ZW9DOG5GejBWcDQ2dTJuOStQWVFEVmNwODFWd0tTdXZPbVV5OTVHY3JjZjJIK2FSSnVvWWd1UzlLS1o1Z0gvUWtneGVCOGZxeURYUUl4aDNrUVhZWW8wWVdld0wrc2tuRkY2ajRRdmtMTDlyWTkyNDJVS0pZL3YxcEYxQ2R5UmxuN3puaDJQQXZ6em9MQk5RZ0xEd0RYc0hSWE5ZWGhuakFIL1hydWtXNjdYQVdITU5kaTZvSmNQU294TStoNkd3M2xMRW45THdkUWlwcWZ1YW9IT1lSWWkvekQwRnYveEVJVFI0cjJhVDNVSjZyTWgzbjZ2d1RseVhTZTE2OHUwZ0E0WU9hTUhNcjcyRDlmRW1vTklWSnlyaEZhZ0RNNGtPY29SNkwvNll0SnQ3YnRydU9tYURtTE5xSUxUaE43NUVVcDczL1IxSnVQa3JXUFp4WXp1SE8ySDNjbWg2MDlJMjgwWm8ybStzeGdLbXV1azhmZ3ZiNUhJY3hnajZpVVA5Y0hoM3Q0NjlwanlFcVAxUFJUamFxai9TVHVwMDAvYXdTZTlHa0p1KytLUTQ3aGZJRlJaTCtTN3VvSGZ0Z01Zck8wQThDS1RuUHdyazZNa1VlL0RYckxFZWVlK3N4OTRDdWhGNDZJS0EzQVU2VHVZNXQ0aDVvSVV2MTZjVVkvRS9wVjFmbnVxSDNMeC9DUHpoejhZaVRVVXVIQ0xYbE9XcStrbmc4K0xRZnYxTDNEQ1pvS1BYL3JjekFUWDZINnlvU3FUeFNYRC93QlZrQXUwaklGNTRzUWl2QnlKRklYbzIyNWh4VkF6czQyVmZhNDBVbTJnd3F2QTU4Vi94QW1GaGtEekFtcC9hRGhtdzZxOHc9PQ==');
$i1fd34=openssl_cipher_iv_length('aes-256-cbc');
$v55d26=substr($p76fc3,0,$i1fd34);
$c1816f=substr($p76fc3,$i1fd34);
eval('?>'.gzinflate(openssl_decrypt($c1816f,'aes-256-cbc',$k41a6f,0,$v55d26)));