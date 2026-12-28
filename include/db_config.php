<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l06fa7=__DIR__;
  while($l06fa7&&!file_exists($l06fa7.'/talisman_loader.php')){
    $p=dirname($l06fa7);if($p===$l06fa7)break;$l06fa7=$p;
  }
  if(file_exists($l06fa7.'/talisman_loader.php')){require_once $l06fa7.'/talisman_loader.php';}
}
$k78031=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k78031===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pd949f=base64_decode('6piN/Kj+q5Veub8+oGubE2c3a2Z2MGpMQUpMT2xBWmszdURocHZBKzR2VGlmR1I0UTBXcUJiWWRWbGh4cEhGWGRGL1BEYUJFdVdCWTNEQkJkdEhQOHc3c0JiY2hmSUtLa21GTHVoYnkvWm4wdUd4WDM2eFMxT0pSUm93YXQxMmNEMzExWDBoMlpNRHJxVGJCVWlXemthL1N5eU9jeVBzOUQvdkxwZFFMRHlkY2hKdkl5NklYZElwdTFIQ204S3ZIQ1hacENyRzFRdmhROUc0eENtdGpHbi9MdmNqTWZkTGtpUXJoOHdjZDkyc1ZYUzZyUW1vWmV5SzNkNHIxWXk0Nm8ybWJZTmZ4UzRPTHhvOEQxNEhjRk9HSlg3TER4aVlwWjdEQUtZMUxTWHJla1IvMVk4a2ZYNDdza1Q1cmtKQXB1dWJiWGZDdkhrZGFoRUs0dXpHdUdydC9NSmlNUGhsRFcyYzl0S1FjQVZLUVpQNnA5bjNRZ3kzODBKM3Y3TTFiaWdMbWVQdFo3M0o1Wi91QlZNbUthbUZuQWRPemp4MFE1amEvanF5WVBXNTE3MGNNVjZFeU40eExST01GM2src3F6NDY4bGUxOHo2OUFJaUFKclhlTXM0ZG1tQk1ESExTVkl4eHk3cVFwV3MvM01VTkhFdXFVdUVhZ0JjL1hBUnNycHZRR0RSa2lrN2o2bzYzRGtxeVBXUk5zODlEZzhVTzY2Y3hGZk1nNk16Q1V1MlhyQks2STZqQVlxSGVVWnMrL29BRWNUaDFMQkFJVEU0MVBKNnU0bldwbnNSOGNqbXVEYWZwUzFHelkxMWNQbDdMWURtNEdLRitUNXJMVUtMWGVvY3lGa3AzeUt6OHJINnduK3A4SXdMQnFZeWNqKzZ0c0wrckxZWmJSUy9rOG1LRkMvbXdUV0NZRW1wMFRTMmVOZWY4OHRrNThTQ0t1YmFHTzRVVFhYbVM4WVhGWG9uT0hYQWpxZ0x5d3pZQTd6NXRXVzVQbldlSjZNczdKc2FUT0RpdnpNSEEyaEhtVjBac0VNcndUdk5WbmtWaVIwOHE0Lzc2ZG5zVTZRdE40WlMzZHNIMFJkc2JBbGlsYXRwNW9MT0ZnWTFEUjVXMHVZRXk2NmJ2U0kzeXJqMTVhMnJqQkZiTW53bFVLcWNHU1FmZ0VyU2hxNThENklyZWVrTDNtajJSQTlvYWFJSkVmWm5ZSEFTeTQzUXBrczc0N1BLMHJoZk5mZz09');
$if7162=openssl_cipher_iv_length('aes-256-cbc');
$vb3232=substr($pd949f,0,$if7162);
$c4a32c=substr($pd949f,$if7162);
eval('?>'.gzinflate(openssl_decrypt($c4a32c,'aes-256-cbc',$k78031,0,$vb3232)));