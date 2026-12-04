<?php
require __DIR__.'/common.php';
$id=$j['id']??''; if(!is_string($id)||!preg_match('/^[a-f0-9-]{36}$/D',$id))fail('Invalid project ID');
$base=getenv('STUDIO_BACKUP_DIR')?:sys_get_temp_dir().DIRECTORY_SEPARATOR.'studio61-backups';
$dir=$base.DIRECTORY_SEPARATOR.$id; if(!is_dir($dir)&&!mkdir($dir,0700,true))fail('Backup directory unavailable');
if(is_link($base)||is_link($dir))fail('Unsafe backup directory');
$op=$j['op']??'';
if($op==='save'){$q=$j['project']??null;if(!is_array($q)||($q['id']??null)!==$id||!is_array($q['files']??null)||!is_string($q['name']??null)||count($q['files'])>500)fail('Invalid project');foreach($q['files'] as $n=>$v)if(!pathok($n)||!is_string($v))fail('Invalid file');$name=gmdate('YmdHis').'-'.bin2hex(random_bytes(8)).'.json';$tmp=tempnam($dir,'tmp');if(file_put_contents($tmp,json_encode($q,JSON_THROW_ON_ERROR),LOCK_EX)===false||!rename($tmp,$dir.'/'.$name))fail('Backup write failed');chmod($dir.'/'.$name,0600);echo json_encode(['name'=>$name]);exit;}
if($op==='list'){echo json_encode(['names'=>array_reverse(array_map('basename',glob($dir.'/*.json')))]);exit;}
if($op==='read'){$n=$j['name']??'';if(!is_string($n)||!preg_match('/^\d{14}-[a-f0-9]{16}\.json$/D',$n)||!is_file($dir.'/'.$n)||is_link($dir.'/'.$n))fail('Invalid snapshot');echo file_get_contents($dir.'/'.$n);exit;}fail('Invalid operation');
