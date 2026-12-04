<?php
// Trusted local development only. open_basedir is not an OS sandbox.
header('Content-Type: application/json'); header('Cache-Control: no-store');
function fail($s,$code=400){http_response_code($code);echo json_encode(['error'=>$s]);exit;}
if(!in_array($_SERVER['REMOTE_ADDR']??'', ['127.0.0.1','::1'],true)||!preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(:\d+)?$/D',$_SERVER['HTTP_HOST']??''))fail('Localhost only',403);
if($_SERVER['REQUEST_METHOD']!=='POST'||($_SERVER['HTTP_X_STUDIO']??'')!=='1'||!str_starts_with($_SERVER['CONTENT_TYPE']??'','application/json'))fail('Invalid request',403);
if(isset($_SERVER['HTTP_ORIGIN'])&&!in_array($_SERVER['HTTP_ORIGIN'],['http://'.$_SERVER['HTTP_HOST'],'https://'.$_SERVER['HTTP_HOST']],true))fail('Origin denied',403);
$raw=file_get_contents('php://input',false,null,0,2000001);if(strlen($raw)>2000000)fail('Project too large',413);$j=json_decode($raw,true);$files=$j['files']??null;$entry=$j['entry']??'';
function validpath($n){return is_string($n)&&preg_match('~^[\w.-]+(?:/[\w.-]+)*$~D',$n)&&!preg_match('~(?:^|/)\.{1,2}(?:/|$)~',$n)&&!preg_match('~(?:^|/)(?:con|prn|aux|nul|com[1-9]|lpt[1-9])(?:\.|/|$)~i',$n)&&!preg_match('~[.](?:/|$)~',$n);}
if(!is_array($files)||count($files)>100||!validpath($entry)||!str_ends_with($entry,'.php')||!isset($files[$entry]))fail('Invalid project or PHP entry');foreach($files as $n=>$v)if(!validpath($n)||!is_string($v))fail('Invalid file');
$root=sys_get_temp_dir().DIRECTORY_SEPARATOR.'studio-'.bin2hex(random_bytes(16));if(!mkdir($root,0700))fail('Workspace unavailable',500);
function clean($d){foreach(scandir($d) as $n){if($n==='.'||$n==='..')continue;$p=$d.DIRECTORY_SEPARATOR.$n;if(is_dir($p)&&!is_link($p))clean($p);else unlink($p);}rmdir($d);}register_shutdown_function(fn()=>clean($root));
foreach($files as $n=>$v){$path=$root.DIRECTORY_SEPARATOR.$n;if(!is_dir(dirname($path)))mkdir(dirname($path),0700,true);if(file_put_contents($path,$v)===false)fail('Write failed',500);}
$php=PHP_BINDIR.DIRECTORY_SEPARATOR.(PHP_OS_FAMILY==='Windows'?'php.exe':'php');if(!is_file($php))fail('PHP CLI not found',500);
$cmd=[$php,'-n','-d','open_basedir='.$root,'-d','memory_limit=64M','-d','max_execution_time=3','-d','allow_url_fopen=0','-d','allow_url_include=0','-d','display_errors=stderr','-d','disable_functions=exec,passthru,shell_exec,system,proc_open,popen,pcntl_exec,putenv,mail,fsockopen,pfsockopen,stream_socket_client,stream_socket_server,socket_create,dl,link,symlink,ini_set,set_time_limit', $root.DIRECTORY_SEPARATOR.$entry];
// File-backed output avoids Windows pipe blocking. Poll process with wall-clock deadline.
$out=$root.'/.studio-out-'.bin2hex(random_bytes(8));$err=$root.'/.studio-err-'.bin2hex(random_bytes(8));$proc=proc_open($cmd,[0=>['pipe','r'],1=>['file',$out,'w'],2=>['file',$err,'w']],$pipes,$root,[]);if(!is_resource($proc))fail('Execution unavailable',500);fclose($pipes[0]);$start=microtime(true);$limited=false;do{usleep(20000);clearstatcache();$s=proc_get_status($proc);if(microtime(true)-$start>5||filesize($out)+filesize($err)>1000000){proc_terminate($proc,9);$limited=true;break;}}while($s['running']);proc_close($proc);echo json_encode(['stdout'=>file_get_contents($out,false,null,0,500000),'stderr'=>file_get_contents($err,false,null,0,500000).($limited?"\nExecution limit reached":'')],JSON_INVALID_UTF8_SUBSTITUTE);
