<?php
require __DIR__.'/common.php';
$mode=$j['mode']??'local';$model=$j['model']??'';$prompt=$j['prompt']??'';
if(!in_array($mode,['local','online'],true)||!is_string($model)||!preg_match('~^[a-zA-Z0-9_.:/-]{1,100}$~D',$model)||!is_string($prompt)||strlen($prompt)>120000||!trim($prompt))fail('Invalid AI request');

$url='http://127.0.0.1:11434/api/generate';$headers=['Content-Type: application/json'];$payload=['model'=>$model,'prompt'=>$prompt,'stream'=>false,'format'=>'json','options'=>['num_predict'=>8192]];
if($mode==='online'){$key=getenv('STUDIO_OPENAI_KEY');if(!$key)fail('Online AI disabled: configure STUDIO_OPENAI_KEY in Apache environment');$url='https://api.openai.com/v1/chat/completions';$headers[]='Authorization: Bearer '.$key;$payload=['model'=>$model,'messages'=>[['role'=>'user','content'=>$prompt]],'response_format'=>['type'=>'json_object']];}
if(!function_exists('curl_init'))fail('PHP curl required');
$c=curl_init($url);curl_setopt_array($c,[CURLOPT_POST=>true,CURLOPT_HTTPHEADER=>$headers,CURLOPT_POSTFIELDS=>json_encode($payload),CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>180,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROXY=>'']);$raw=curl_exec($c);$status=curl_getinfo($c,CURLINFO_HTTP_CODE);curl_close($c);if($status!==200||!is_string($raw))fail('AI provider unavailable or request rejected',502);$r=json_decode($raw,true);$out=$mode==='local'?($r['response']??null):($r['choices'][0]['message']['content']??null);if(!is_string($out))fail('Invalid provider response',502);echo json_encode(['response'=>$out]);
