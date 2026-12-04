<?php
require __DIR__.'/common.php';
$files=$j['files']??null;$entry=$j['entry']??'';if(!is_array($files)||count($files)>200||!pathok($entry)||!isset($files[$entry]))fail('Invalid project');foreach($files as $n=>$v)if(!pathok($n)||!is_string($v))fail('Invalid path or content');
$base=getenv('STUDIO_WORKSPACE')?:sys_get_temp_dir().DIRECTORY_SEPARATOR.'smart-studio-http';if(!is_dir($base)&&!mkdir($base,0700,true))fail('Workspace unavailable',500);
$id=bin2hex(random_bytes(16));$root=$base.DIRECTORY_SEPARATOR.$id;if(!mkdir($root,0700))fail('Workspace unavailable',500);
foreach($files as $n=>$v){$f=$root.DIRECTORY_SEPARATOR.$n;if(!is_dir(dirname($f))&&!mkdir(dirname($f),0700,true))fail('Folder conflict');if(preg_match("/\.(png|jpe?g|gif|webp|ico|woff2?|ttf)$/i",$n)){if(!str_starts_with($v,"base64:"))fail("Invalid asset");$v=base64_decode(substr($v,7),true);if($v===false)fail("Invalid asset");}if(file_put_contents($f,$v)===false)fail('Write failed',500);}
echo json_encode(['url'=>'http://127.0.0.1:8765/'.$id.'/'.$entry,'id'=>$id]);
