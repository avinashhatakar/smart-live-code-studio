import subprocess, urllib.request, urllib.error, json, time, uuid, tempfile, zipfile, pathlib
p=subprocess.Popen(['php','-S','127.0.0.1:8764'],stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL);time.sleep(.5)
def api(n,d):
 r=urllib.request.Request('http://127.0.0.1:8764/api/'+n+'.php',json.dumps(d).encode(),{'Content-Type':'application/json','X-Studio':'1'});return json.load(urllib.request.urlopen(r,timeout=15))
try:
 id=str(uuid.uuid4())
 for op in ['init','sync','stage','commit','status','log','branches','diff']:
  r=api('git',{'id':id,'op':op,'files':{'index.html':'hello'},'message':'test'});assert r.get('exit',0)==0,r;print('PASS Git '+op)
 for n,d in [('git',{'id':id,'op':'shell'}),('git',{'id':id,'op':'sync','files':{'../bad':'x'}}),('project-ai',{'mode':'online','model':'test','prompt':'test'})]:
  try:api(n,d);raise AssertionError('accepted')
  except urllib.error.HTTPError as e:assert e.code==400;print('PASS rejection '+n)
finally:p.terminate();p.wait()
with tempfile.TemporaryDirectory() as t:
 z=pathlib.Path(t)/'test.zip'
 with zipfile.ZipFile(z,'w',zipfile.ZIP_DEFLATED) as f:f.writestr('index.html','<h1>test</h1>');f.writestr('assets/a.png',bytes(range(256)))
 subprocess.run(['node','test_import.cjs',str(z)],check=True)
