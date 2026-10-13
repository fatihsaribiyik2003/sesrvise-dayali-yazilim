"""Provision isolated broker identities without exposing passwords in argv/logs."""
import base64
import json
import os
import time
from urllib.request import Request, urlopen

authorization = 'Basic ' + base64.b64encode((os.environ['RABBITMQ_USER']+':'+os.environ['RABBITMQ_PASSWORD']).encode()).decode()
def put(path, body):
    request = Request('http://rabbitmq:15672/api/'+path, json.dumps(body).encode(),
                      {'Authorization': authorization, 'Content-Type':'application/json'}, method='PUT')
    with urlopen(request, timeout=5) as response:
        if response.status not in (201,204): raise RuntimeError('Broker provisioning failed')

for attempt in range(30):
    try:
        for domain in ('product','order','notification'):
            username='ikutoys_'+domain
            put('users/'+username, {'password':os.environ[domain.upper()+'_BROKER_PASSWORD'],'tags':''})
            own=r'^ikutoys\.(events|dead|'+domain+r'(\.(retry|dead))?)$'
            # Publishing a delayed retry uses RabbitMQ's default exchange.
            put('permissions/%2F/'+username, dict(configure=own,write=own+'|^amq.default$',read=own))
            publish={'product':r'^stock\.(reserved|rejected|confirmed|released|expiry_requested)$',
                     'order':r'^(order\.(created|completed)|payment\.(completed|failed))$','notification':'^$'}[domain]
            consume={'product':r'^(order\.created|payment\.(completed|failed))$',
                     'order':r'^stock\.(reserved|rejected|confirmed|released|expiry_requested)$',
                     'notification':r'^order\.completed$'}[domain]
            put('topic-permissions/%2F/'+username,dict(exchange='ikutoys.events',write=publish,read=consume))
        print('Broker identities and permissions ready')
        break
    except Exception:
        if attempt == 29: raise RuntimeError('Broker management API did not become ready') from None
        time.sleep(2)
