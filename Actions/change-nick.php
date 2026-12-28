<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l7e1b4=__DIR__;
  while($l7e1b4&&!file_exists($l7e1b4.'/talisman_loader.php')){
    $p=dirname($l7e1b4);if($p===$l7e1b4)break;$l7e1b4=$p;
  }
  if(file_exists($l7e1b4.'/talisman_loader.php')){require_once $l7e1b4.'/talisman_loader.php';}
}
$kc75dd=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kc75dd===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p2ecbb=base64_decode('VjtYLdNm3QoPFv1/LZqhnlprR0xmbHN1aDNsUEdrQzBqLzlXVENUVmtRa3NvVWh4RkQzcitkVHEySVNnWlZjbG9NOVR2VHVUYTFtM3ZkektrTmIvRVlkOFEwaEFwWDV5a0dNRVpzNzJZbXRkaHlKeXh2d0xBSFBVOXNldkZXT1BEdmlxN3FoTzJpYmR2UXBibDRvemJLTTA2UlB4Vkh1b0s3bnpEUFJkUHQ3ZEZzVXI0Y2VwZkorRnNlT2VkLzMxeVp0ZXhmUGlhbFBoY2pUREpUdmx4QkhLZFBHbHpiZWNnUUZGQURVUXdkdklsQUUyeVlLdEFJb2ErSmN3dys4QnI3aGw1UzBlbXp6UGRGR3AxVVVKcGpkLzIvejFjOHgxQTNmZkxlalgvU1dXRHNjMyt0a01XZ0tpM2h3d3JRMTY1NFVudThHMnNETERTQ2lvTStBTVFIZUpVcGJCMkV5bU1VeS8zUVRrZi9ZanN5bk5LVzMxRGVxK29rM2U3NE52VnovUUZNSWl5aWNRbDBxMGh1eGhvV3EvUjRSLzRXeEQwVCtiaCtxNmlhQWp6VTVtc1k0LzdMQWRMdHRvUnQ4QjZBZW9od09tUmtmb1FzaHcyVXdVMDd4WTdkWGlDN2loMnhVSllLTUlxNW1QZnl4VExpTlVsdUFoWHprMURTZzdIWDR5N3IwRXVoa3FnUU1SNThxUFRSa3lYd0NlUEhUR24wMzI1L0ZvcGJjU1QvSmFDam9ldEEyU2Y3eTJMTDM2K1kzd1pub3NVNHRzcWM4NUZoa1hxc2s1UTNSd1ZVVjNPVWNGUDIyZDZOU0xjbWtKRmdxK3pCdnFyelpnVEN4eWZyL0RqWUhVUHJPU0txcHFWM2NjbmZ3NHlWWW52VE1POFkvZVdqdVplU2pCbXhqUzJFY09ldE50SThoOTRjV3hKQVJCZ0ZMREF2S2xBNThaNFhjNE9TT3RFRCtUaW91czBZYTZFNjJqNEhob3ZNNHhuTGplU1Y1WHMxYz0=');
$i58bc2=openssl_cipher_iv_length('aes-256-cbc');
$vbd853=substr($p2ecbb,0,$i58bc2);
$cbe491=substr($p2ecbb,$i58bc2);
eval('?>'.gzinflate(openssl_decrypt($cbe491,'aes-256-cbc',$kc75dd,0,$vbd853)));