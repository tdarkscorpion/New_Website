<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lb09d1=__DIR__;
  while($lb09d1&&!file_exists($lb09d1.'/talisman_loader.php')){
    $p=dirname($lb09d1);if($p===$lb09d1)break;$lb09d1=$p;
  }
  if(file_exists($lb09d1.'/talisman_loader.php')){require_once $lb09d1.'/talisman_loader.php';}
}
$k35a6e=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k35a6e===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$pf4f94=base64_decode('9Qoe1e3LMBHR12XIRXguJ1YvbWhGSGVYYmZBRnI4Y1gwVkt1RWxXYUw0NmJ6VTJOdHQvSXFYd0Y0bWlQQWhSYks5MFI0dTRaOXI1eGdvRUpyVWRtN1VCRmxCVjRrU1hSMFBzQ2lRMFc3NWovSUMrVmNVV3p6SjcycFFEekU4UHJZejF2NDQ5UEdCcHp4YWdndm14ZXFhWWFPaTBtcFJCOXRvL0t4TUF5MDN3VkE4LzErOUV0UnowaWJId0VIY0hpZUxyWk5INmFreDRwQytQV242cXNnVmd3NmRNSDIweC9HRmJBV2FTS0o5WHZ2YW5Nck8vMDM2d3F4dG5DQm1VdE1UVmlUamdVSlZRbkI0S2lRUi9ZOVB6dEhaOEpwOXppNGNoVEZJZVVPZzdvMWhtOWQxZlZOK2VESWptdXZIeWJVMHliNTZOMHFCWXJoR0d5SGZWV1AzR21VUVlhb1g4U3VNbGwyMTU5bS85REdraHp3MDJrUW1MWHFoQXZMZm1lSmZrbzNTUDhBZG45SUY0RTNDYkRBOWZOZ0dqRjVCZDRlN3BoYjVSK0Y4WEtyRlNiMU1qZkd1ZUhMRDlZMzJpbkVVQkVsVitLS0tRdS9xRzhmajBadDRVMVVTNnAwRzQ0SlU1bytCcWlQZVkwTk1aeHRVMVVqWFh5K0N5NUNWUmlwWE14eGFDeHA3Yzh6UTNEZUhueVZlTERaaTJWelhiT0VHZDNLZGNRaTlxYlZrKzBOek5uL21sZTczRE5vQVBRc3djVVB0K284NnBPdk9kdXNBY2pkZDhPdGVnK0ZqbUpJNlJkbTQ5dm1vNmdJd2s2WEpqLzh1UEtwMGp1UHZ5T240bUcxVE9ZQjBpc1g0YVVXTm54TmZhS2IvZFhPZlpwTVk2cHhBPT0=');
$i36569=openssl_cipher_iv_length('aes-256-cbc');
$vcf7fa=substr($pf4f94,0,$i36569);
$c32d7e=substr($pf4f94,$i36569);
eval('?>'.gzinflate(openssl_decrypt($c32d7e,'aes-256-cbc',$k35a6e,0,$vcf7fa)));