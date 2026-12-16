<?php
/* PROTECTED BY TALISMAN CLOUDFLARE EDGE ENCRYPTION v3.0 */
if(!function_exists('_talisman_runtime_key')){
  $lad387=__DIR__;
  while($lad387&&!file_exists($lad387.'/talisman_loader.php')){
    $p=dirname($lad387);if($p===$lad387)break;$lad387=$p;
  }
  if(file_exists($lad387.'/talisman_loader.php')){require_once $lad387.'/talisman_loader.php';}
}
$k56ddc=function_exists('_talisman_runtime_key')?_talisman_runtime_key():false;
if($k56ddc===false){header('HTTP/1.1 403 Forbidden');die('403 Security Error: Execution Locked by Cloudflare License Authority.');}
$ped9ae=base64_decode('/FV1BZ4WtVEaq2g16rWpMGNTUUNHSHZLVENta1grTyt3Uk5kcXZIRHlBN2FkcG0yek5jcHo2WUg1aitsOVNmNGh5d1hYczA4Vmw0dnljdi9qRjhCZU9KM2c5aTlDVmNNWE50UVdDWUlVTXBRcCttV1cweHNIelVMejh4V0tKY3lwc28vNU9wclZXbThBMHp5SkpHSklOcW9uRmRtbENNZEdVc29EcUJicUZJSUR6b2RCSG9ONzBya1F2bEIzK0pwWVFKaHZJMjdKaDRyK0hBbFNCK2QvUkVNZEJ2ME02U3NpY0ZhaXRzeG9YcHhIRDVwcWUrZlk2SjUvTDVTQVAwZ1R2NEQwNGRvMlB3eXNDOFlzTDNDTkNLMXM2U3dNcGJ0MzN4YTJHZUpNVFowN1lNck5VcE9oalpZUGdUQWFpRjFBelVzMTltVlpuTDdkVFA1WW9wVjA2aUNRb3JuWkhGS0Q5KzkxKzFPNGhpakdmeExzRldNaU5KRXJJTk4xL1BVMUVvVURSbFlwWVU0WTNpSFAydlNUNGJKbG9MMTArNFJaalUwQWZmWFN4Sjhpbk9BbEYxaUxWcnBMdnV2bUk1eTdRSDdQTEpWV2E0K1I4OFpENkM1ZEZBbDZheEpnOEdBSTFyekNsb2dhVWZMMTlaK2VQNkhSV1FudlM3TnpUcEVJT3ZvRkxaQVFaNXZGTk5wV0pNQUtpdVNid1hNaEVoM2dMYXo0eUtsRjRIMkFaLzArZ1VNUDRLTVhyK1lVM3NFTWJxUk52SzdtOURua3dVOFp3RjRydjFkV05IZzQyRExUTU9XU0NZT0E1dXF3T2kweEpLQ3pFTWhKampsMGp6NkRrNGpiVU1qcHhScTBBeHpHRStMM0Y5MjJTL3FsT3g0aHVvRWxnM29qaEU4c2U4bEpPU21FY0FzOGxGYlQzajZVMlh0L0JTdVpDMjV4aDQ5ajA1Unk2cUFQZUZQRUJuMUpjcFNxa0xVRitRUWszQm5EQ2ZvSGJ0cElzUnQ4a3hzTmdtRnVGeU0vajdRMzVyaTBTNkx6OFMyZ3ZFTUMzZ21ja3gvcXNBRzFudXlZckF2UDNWVHZzSjRDUGhtMjMySXU5NjFkWTNYMis5MUVYSTlLaXNneHd1T0xRSWtHRC9mR1FGaks0eUtleEErcXV0dEpKVFhpMTd0bzFmdWZiS21rOXl2UGF3NE8wZWlVTEQxYnI5cFJsN3NPKzRHQ1E4T1o5cmt6ZC9oWFZqTDI3WE1zbVJFbVVOSlNxbHQvWWh6U0lOcXowM0lPVnU3R3Uyeg==');
$ib3e6f=openssl_cipher_iv_length('aes-256-cbc');
$v133d8=substr($ped9ae,0,$ib3e6f);
$c71ff7=substr($ped9ae,$ib3e6f);
eval('?>'.gzinflate(openssl_decrypt($c71ff7,'aes-256-cbc',$k56ddc,0,$v133d8)));