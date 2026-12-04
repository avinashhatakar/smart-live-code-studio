import subprocess, urllib.request, urllib.error, json, time, uuid
p=subprocess.Popen(['php','-S','127.0.0.1:8764'],stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL);time.sleep(.5)
def api(n,d):
 r=urllib.request.Request('http://127.0.0.1:8764/api/'+n+'.php',json.dumps(d).encode(),{'Content-Type':'application/json','X-Studio':'1'});return json.load(urllib.request.urlopen(r,timeout=15))
try:
 id=str(uuid.uuid4())
 for op in ['init','sync','stage','commit','branch-create','checkout','merge','branches']:
  r=api('git',{'id':id,'op':op,'branch':'feature','files':{'index.html':'hello'}});assert r.get('exit',0)==0,r;print('PASS Git '+op)
 for n,d in [('git',{'id':id,'op':'checkout','branch':'--force'}),('crud',{'op':'delete','table':'bad;drop','database':'test'}),('crud',{'op':'update','table':'users','database':'test','key':'id','id':'1','values':{'name':[]}})]:
  try:api(n,d);raise AssertionError('accepted')
  except urllib.error.HTTPError as e:assert e.code==400;print('PASS invalid input '+n)
finally:p.terminate();p.wait()
