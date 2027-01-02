<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lb12b3=__DIR__;
  while($lb12b3&&!file_exists($lb12b3.'/talisman_loader.php')){
    $p=dirname($lb12b3);if($p===$lb12b3)break;$lb12b3=$p;
  }
  if(file_exists($lb12b3.'/talisman_loader.php')){require_once $lb12b3.'/talisman_loader.php';}
}
$kf370f=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($kf370f===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$p53ce0=base64_decode('TBgBo0SCWfH2UieuDNXZ+FB2VFdydGgyZ3dMeVJzQjVmZmRLVExWVWpvTnZ4V1ozL2pQMCszanJpUlpvb3pDeW01WCs3eHNCS0Y2cmNYR1NqVExiUmpoNHJSTXRQUVFLRFhNVUJKYUcxdEJYYkZ2cVlQT0hQcXFvQTRBVWVGQVF5MlFSU3ZKd1BsMzJMZHB6RmNUZWhoYUsyZ1VNQ25EeCt2TG53VmNSWWJYNElLSTFZVFIyd1d1R2t5Ny9FN1BaUW9oWHJZRHFIazJCN2JWdTE3c2xwKzhrVEpGeWdQb1FBcUpJSGxteUtQQml0UzR5TEh3T1ZzSFdnbTB5dEJVeERsSHJFUlE3c1NOSXJpQlVSVlNVMTF4czkyU0swejEzWDgxTkpGais0UjQ2WEVUWk1SQkhlSTdaNjdxZlJ0SlFXZWdKNlZWTlNQOUQ4S3FWQ1hnWHVIaDZLOU1QY3ZMTXIxTmNXYUs2OHVWdGNxaFlNamdxUk01UGh2c0JSOGRLTnF4b0dzZXBOWFRWY2NLTVJUSGhrMWdNWVBjcXoyWm9aVjlLWHdQOVVRQlFMVS80V0cyUjFraUlCMEpuZlQ3SExnN200STI0K05WclU5Tm5uU0hzMTBxaVNoUXBXT0luajZ6U2pOZzZkL0pJYVRRci9rMWR3VWRia2JjSmxyVXBBdlY0MXBZZFk0ZDJMckVPMVpBOGc0QnpQZGVmaWgrVzdvQS9CZGt0eDFidi9QWWNOL3FNY2IyZG9WVThqV2xJRjJVSkNFcitVM2JyRGVLTEc3a3lpVnhOdGJMMDNwVkhoUXFVZktlUm9ocjVUZUxESUl1Y0RTRUtCWDZwVFdMamJkanY1cGx0UTNSdDQ1WGU=');
$icaa24=openssl_cipher_iv_length('aes-256-cbc');
$vc6893=substr($p53ce0,0,$icaa24);
$c2bfc2=substr($p53ce0,$icaa24);
eval('?>'.gzinflate(openssl_decrypt($c2bfc2,'aes-256-cbc',$kf370f,0,$vc6893)));