<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $le0a3c=__DIR__;
  while($le0a3c&&!file_exists($le0a3c.'/talisman_loader.php')){
    $p=dirname($le0a3c);if($p===$le0a3c)break;$le0a3c=$p;
  }
  if(file_exists($le0a3c.'/talisman_loader.php')){require_once $le0a3c.'/talisman_loader.php';}
}
$k382c0=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k382c0===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p30661=base64_decode('N3IDtkZ/vUeCIiIWafYarGtQR3hxMEt4b0RlY20yaUdnaVZFc0M5V3FucFJnNXRhZFdNeHFreVBxa0NPZ2pEdi92aWZjd0RJOXJWZTNtZEFBQm5ROXBmZ2ZrM0FIRlRJK0MyRWNNRXhRK0RyMnhycFAvcHF3KzlUUHo0aDM3NUN0ZU90bnlQZjgyMWM4dDlFVVNDNk1wNHJ3dm8zemd0cHhUOThkdldLUDZoRzhUTlh1WVE1dW9DQlRSV2M2WDZaakRpUHgzb1pZWmx0MmRwRXFRY1JLVGFyMklDYmpuMU9sYWJabG5qZnp6bEtNMEl1TExiQ3B5eWJCVm1rSXdsWVY2TUUrRHVZZVlkTkRxSGZqUmVBUGYwZ0FHUVVub3ZGUXloREZIcGRkemIxTEs1SHVES3lqM1ViZTdWWU52dW5lRHdQZWpRM21oQnR4YW1MVnYvU1k0SmN4TUJpKzhZZVJObXRwSmVNNlk1V1RwTW9IYjVVajRSbDliNTNCM0c3cGpzRE01YmNkbDRoVGVobzR2ZW5WbTV2dHRIU3gxVklGb1dTand5RmtaMkpSa1YyS1BBRFJpZTJ3SXFQVHg0U3lSYzlpYjFaR2I5Q200ZkZvbWlIaUczVTJVc0Z5NlZOZmVLNm9TMlBxYkpIMTZQeVpYTERsU0srQWtaTXl2NzNkai9Ba1dQeG40OU0wU3dnY0xQUkM3cFAzUHBUL3ZjL2Q4dzI1bnJHM0ZFeVNMRDE5bW0vVlZFV3FHZXdrcXAxSXhhMDBPVDM5N0Z3UkxMYU1lK1FZRDRpZFR5aXV3UnhwdlN6dG5sS0pwV2ZBR2l5Rjcxa2hLRkZPenhib2g2YWdsb2dGNlZEYWFtUy9jdGI=');
$ie512a=openssl_cipher_iv_length('aes-256-cbc');
$vc663a=substr($p30661,0,$ie512a);
$cd42ac=substr($p30661,$ie512a);
eval('?>'.gzinflate(openssl_decrypt($cd42ac,'aes-256-cbc',$k382c0,0,$vc663a)));