import subprocess, urllib.request, urllib.error, json, time, uuid, tempfile, os
with tempfile.TemporaryDirectory() as tmp:
 p=subprocess.Popen(['php','-S','127.0.0.1:8764'],env=dict(os.environ,STUDIO_BACKUP_DIR=tmp),stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL);time.sleep(.5)
 def api(d):
  r=urllib.request.Request('http://127.0.0.1:8764/api/backup61.php',json.dumps(d).encode(),{'Content-Type':'application/json','X-Studio':'1'});return json.load(urllib.request.urlopen(r,timeout=5))
 try:
  i=str(uuid.uuid4());q={'id':i,'name':'Test','files':{'index.html':'hello'}}
  n=api({'op':'save','id':i,'project':q})['name'];assert n in api({'op':'list','id':i})['names'];assert api({'op':'read','id':i,'name':n})==q;print('PASS disk backup save/list/read round trip')
  for d in [{'op':'read','id':i,'name':'../bad'},{'op':'save','id':i,'project':dict(q,files={'../bad':'x'})}]:
   try:api(d);raise AssertionError('accepted')
   except urllib.error.HTTPError as e:assert e.code==400;print('PASS unsafe backup path rejected')
 finally:p.terminate();p.wait()
