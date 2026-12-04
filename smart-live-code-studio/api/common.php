<?php
header('Content-Type: application/json');header('Cache-Control: no-store');
function fail($m,$c=400){http_response_code($c);echo json_encode(['error'=>$m]);exit;}
if(!in_array($_SERVER['REMOTE_ADDR']??'', ['127.0.0.1','::1'],true)||!preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(:\d+)?$/D',$_SERVER['HTTP_HOST']??''))fail('Local only',403);
if($_SERVER['REQUEST_METHOD']!=='POST'||($_SERVER['HTTP_X_STUDIO']??'')!=='1'||!str_starts_with($_SERVER['CONTENT_TYPE']??'','application/json'))fail('Invalid request',403);
if(isset($_SERVER['HTTP_ORIGIN'])&&!in_array($_SERVER['HTTP_ORIGIN'],['http://'.$_SERVER['HTTP_HOST'],'https://'.$_SERVER['HTTP_HOST']],true))fail('Origin denied',403);
if(isset($_SERVER["HTTP_SEC_FETCH_SITE"]) && !in_array($_SERVER["HTTP_SEC_FETCH_SITE"],["same-origin","none"],true))fail("Cross-site request denied",403);
$raw=file_get_contents('php://input',false,null,0,8000001);if(strlen($raw)>8000000)fail('Too large',413);$j=json_decode($raw,true);if(!is_array($j))fail('Invalid JSON');
function pathok($n){return is_string($n)&&strlen($n)<240&&preg_match('~^[a-zA-Z0-9_-][a-zA-Z0-9_.-]*(/[a-zA-Z0-9_-][a-zA-Z0-9_.-]*)*$~D',$n)&&!preg_match('~(?:^|/)(?:con|prn|aux|nul|com[1-9]|lpt[1-9])(?:\.|/|$)~i',$n)&&!preg_match('~[.](?:/|$)~',$n);}
