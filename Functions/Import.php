<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lb07aa=__DIR__;
  while($lb07aa&&!file_exists($lb07aa.'/talisman_loader.php')){
    $p=dirname($lb07aa);if($p===$lb07aa)break;$lb07aa=$p;
  }
  if(file_exists($lb07aa.'/talisman_loader.php')){require_once $lb07aa.'/talisman_loader.php';}
}
$ka37f3=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($ka37f3===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p0a467=base64_decode('qWhO6n5YLosq8vO6z12fJURHSXhvWXpPam9TenoxdGREYk5hbXlIenJxUDd4MWNrVU03OU0zTEprTlFVeitkditVR1BkQXNQakdvNkFXRFZSYVJDcytmdWNhdHl2OGtyUm1HTkN2T2orRGF4UjhyeUNhUWs1Z1Fvc3oxbTNTYVhmSUdyaE9aS3E1UFUvcEIvTjRhVmZoK1BSMThmenVMOGVlZS9zVEszV3dZY252REdWWHNBY25LK0NWVmRsc1RaVTRDUDJzMXpuNkVuQlNpNmVpdm84aFk4M1VMS25iZnllV1FJTUNKN21JUFBLd3ZpdnIwRSs3VTJ4dnZFaWQ1YkJNTUtaMEk0UDZIVmVHdXBxWGZHbU43OS84UjRCczRESktzT2ZmZGMrVzgzRTZ3bHZTYXV1eEgwRU5yNUZYQkxZVVpHVnF3aXhWRGwvZHF3emhZbjdxUHJSVHFsOGMwcVFqUmZ1bGk3Z0pEeU9JK3pVc0c5M1FrdXZLZjNYNEJxRm1MQ3N6QWVaUDI3anNBeVNyc0poV0JUaXpLakhabWtpSUdnSUY2QWVMUXo4eDN3eUJSWm9IL3NMaEJhL1VTdlRRRS9EN3lHMDVMTXBSdzArMVZJaEh3SUVNZFBybDUxSlFlQmlUZ3g5MjEvNnQ4SkdMd2tjQ2lLc1FhdXBLM2VhZCsyem1zSHh2Rm1tQUI4');
$i5f4dd=openssl_cipher_iv_length('aes-256-cbc');
$v9a2c4=substr($p0a467,0,$i5f4dd);
$c1f00e=substr($p0a467,$i5f4dd);
eval('?>'.gzinflate(openssl_decrypt($c1f00e,'aes-256-cbc',$ka37f3,0,$v9a2c4)));