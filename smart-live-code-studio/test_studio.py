import subprocess,os,time,urllib.request,json,urllib.error,tempfile
root=os.getcwd(); env=dict(os.environ,STUDIO_WORKSPACE=tempfile.mkdtemp()); ps=[subprocess.Popen(['php','-S','127.0.0.1:8764','-t',root],env=env,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL),subprocess.Popen(['php','-S','127.0.0.1:8765','router.php'],env=env,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL)];time.sleep(.5)
def req(url,data=None,headers={},raw=None):
 r=urllib.request.Request(url,data=raw if raw is not None else (json.dumps(data).encode() if data is not None else None),headers=headers);return urllib.request.urlopen(r,timeout=5)
def api(name,d):return json.load(req('http://127.0.0.1:8764/api/'+name+'.php',d,{'Content-Type':'application/json','X-Studio':'1'}))
try:
 for f in ['api/common.php','api/publish.php','api/database.php','api/run.php','router.php']:subprocess.run(['php','-l',f],check=True)
 for f in ['app.js','upgrade.js','sw.js']:subprocess.run(['node','--check',f],check=True);print('PASS syntax',f)
 j=api('publish',{'files':{'index.php':'<?php session_start(); $_SESSION["n"]=($_SESSION["n"]??0)+1; include "inc.php"; echo $_GET["x"]??""; echo $_POST["y"]??""; echo $_SESSION["n"];','inc.php':'<?php echo "OK";','style.css':'body{}'},'entry':'index.php'});u=j['url'];r=req(u+'?x=GET');assert r.read()==b'OKGET1';cookie=r.headers['Set-Cookie'].split(';')[0];print('PASS HTTP GET, include, session cookie');assert req(u,headers={'Cookie':cookie,'Content-Type':'application/x-www-form-urlencoded'},raw=b'y=POST').read()==b'OKPOST2';print('PASS HTTP POST and session persistence');assert req(u.replace('index.php','style.css')).read()==b'body{}';print('PASS static asset');
 for d in [{'files':{'../bad.php':'x'},'entry':'../bad.php'},{'files':{'index.php':'x'},'entry':'missing.php'}]:
  try:api('publish',d);raise AssertionError('accepted')
  except urllib.error.HTTPError as e:assert e.code==400
 print('PASS invalid paths and missing entry');assert api('run',{'files':{'index.php':'<?php echo "legacy";'},'entry':'index.php'})['stdout']=='legacy';print('PASS legacy CLI runner')
 try:req('http://127.0.0.1:8764/api/publish.php');raise AssertionError('accepted')
 except urllib.error.HTTPError as e:assert e.code==403
 print('PASS request guard')
finally:
 for p in ps:p.terminate();p.wait()
