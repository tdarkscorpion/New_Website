<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $l9a9ec=__DIR__;
  while($l9a9ec&&!file_exists($l9a9ec.'/talisman_loader.php')){
    $p=dirname($l9a9ec);if($p===$l9a9ec)break;$l9a9ec=$p;
  }
  if(file_exists($l9a9ec.'/talisman_loader.php')){require_once $l9a9ec.'/talisman_loader.php';}
}
$k80110=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k80110===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p97902=base64_decode('I5hYVq5Wq0cgw2xaaMBrnEdFSkN1dFI3SlQrSEJLeUhna0F2WE5YSlRoR3gwa1RjZk1mMFYrSDFyamFTWlpmdmlPaytpSTdvQWNkRXNCOWdyUUREVktJdW01NklRN2l6Q09TdGpObE1vUlp2V0g2Y01XZ1JieXJPNit0MWpRNmloVnFhSWIwOXBFeTZiUG4wSlRxcWZuL2tmV1R1SlB6ZkxYbVU0SitxWWd5OVpkeXFhZUl5VTB4MnVJemw3V1E1S3hQRmYzVXYxN0gzR0NQam5qN0h0cDlFekxTSCs0MXBnUHgwa0QrakRaT01ORDR1SS91MEY5TVZqeUNtZWFGOGtvM0pGajBvQXlUVTArVlB4cHhQUFNlUC9jMm1QTDQwMDJ6T2l4c2pranFlNWYzS0I1MjBtbUZwNW9kaXVydFpuVGpob3ExOWtROVg5QVJBUVozUEQ2M3J4ZWVxK0pJVi94VDFOTGE4OGhPbzNaWGVZSlBoODBqUEdSbmM4andzWjVXa3g2OXdUZzg0SnVaT1pXWUJIeEFkL2hRVzNRNG43ZkVjdkovZVZDK2RSTXJsUXE2Z3dJaldrMzV6T0hCQURjY1RxeEhqSWhJWjZFUXZXYjlBY0c4OFJ5YWpXQUhWYzd1a0NJQXdHUnZMTE0vb3R4dXBNQjVodmhmSGFOOEVYL1VtU05selpCbDhweGc5QlU2L3I0TUlUdW9TN0NhMlByMHdUNUNjUzVLOHg1UXV4dVplYkN0YUhJS3FYNzJUQ05sNUZBZU14U2NvcUdiUjlWejhJU1dCcHJkaXFUQVhUZ2NVL3Azb0JiZE9MbjAvUS85b1Nudm8xdmRDQitpWDRPaFZ6dm5rNUJUdk8wZjY=');
$i5deb2=openssl_cipher_iv_length('aes-256-cbc');
$vee2b7=substr($p97902,0,$i5deb2);
$cc7438=substr($p97902,$i5deb2);
eval('?>'.gzinflate(openssl_decrypt($cc7438,'aes-256-cbc',$k80110,0,$vee2b7)));