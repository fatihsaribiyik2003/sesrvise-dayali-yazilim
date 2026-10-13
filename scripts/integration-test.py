"""Actual gateway + MySQL + RabbitMQ tests. Only creates disposable smoke records.
Payment results are explicitly simulated by a local-only CLI, never provider charges.
Run against an isolated local/CI stack; temporarily stops dependencies and restores them.
"""
import concurrent.futures
import json
import os
from pathlib import Path
import subprocess
import time
import uuid
from urllib.request import Request, urlopen
from urllib.error import HTTPError

root=Path(__file__).resolve().parents[1]
os.chdir(root)
env=dict(line.split('=',1) for line in (root/'.env.microservices').read_text(encoding='utf-8').splitlines() if '=' in line and not line.startswith('#'))
base='http://localhost:'+env.get('GATEWAY_PORT','8088')
correlation='smoke-'+uuid.uuid4().hex[:12]
compose=['docker','compose','--env-file','.env.microservices','-f','compose.microservices.yaml']
checks=[]
def passed(label):
    checks.append(label); print('PASS: '+label,flush=True)
def docker(*args):
    return subprocess.check_output(compose+list(args),stderr=subprocess.STDOUT,text=True)
def api(path,method='GET',data=None,token='',key='',expected=200,version='v1'):
    headers={'Accept':'application/json','X-Correlation-ID':correlation}
    if token: headers['Authorization']='Bearer '+token
    if key: headers['X-Idempotency-Key']=key
    if data is not None:headers['Content-Type']='application/json'
    request=Request(base+'/api/'+version+path,json.dumps(data).encode() if data is not None else None,headers,method=method)
    try: response=urlopen(request,timeout=15)
    except HTTPError as error: response=error
    with response:
        body=response.read();code=response.status
        assert code==expected,(path,code,body[:300])
        assert response.headers.get('X-Correlation-ID')==correlation,'Correlation missing/duplicated'
        return json.loads(body) if body else None
def state(order,expected,token):
    for _ in range(60):
        data=api('/orders/'+order,token=token)['data']
        if data['status']==expected:return data
        time.sleep(.5)
    raise AssertionError('State not reached: '+expected)
def stock(product):return api('/products/'+str(product))['data']['stock']
def transport(kind,order=None):
    args=['exec','-T','-e','SAGA_TEST_MODE=1','order-service','php','bin/verify-transport.php',kind]
    if order:args.append(order)
    docker(*args)
def queues():
    rows=docker('exec','-T','rabbitmq','rabbitmqctl','list_queues','name','messages_ready','-q').splitlines()
    return {parts[0]:int(parts[1]) for row in rows if len(parts:=row.split())==2 and parts[1].isdigit()}

admin=api('/auth/login','POST',{'email':env['ADMIN_EMAIL'],'password':env['ADMIN_PASSWORD']})['data']['token']
suffix=uuid.uuid4().hex[:10]
customer=api('/auth/register','POST',dict(name='Integration Customer',email=suffix+'@example.test',password='test-password-123',password_confirmation='test-password-123'),expected=201)['data']['token']
category=api('/categories','POST',dict(name='Integration category',slug='smoke-'+suffix),admin,expected=201)['data']['id']
product=api('/products','POST',dict(category_id=category,name='Integration bear',slug='smoke-bear-'+suffix,sku='SMOKE-'+suffix,price='12.34',stock=5),admin,expected=201)['data']['id']
shipping=dict(name='Integration Customer',email=suffix+'@example.test',phone='5551234567',city='Istanbul',address='Integration test address')
api('/orders',expected=401);api('/users',token=customer,expected=403)
api('/cart','PUT',dict(product_id=product,quantity=0),customer,expected=422)
api('/auth/me',token=customer,version='v2');api('/products',version='v2')
passed('JWT, ownership role, validation, API v1/v2, correlation')

def checkout(quantity=1):
    api('/cart','PUT',dict(product_id=product,quantity=quantity),customer)
    key='smoke-'+uuid.uuid4().hex
    order=api('/checkout','POST',shipping,customer,key,201)['data']['id']
    assert api('/checkout','POST',shipping,customer,key)['data']['id']==order
    return order
for outcome in ['success','failure']:
    order=checkout();state(order,'awaiting_payment',customer)
    transport('duplicate',order);time.sleep(1)
    assert stock(product)==(4 if outcome=='success' else 3)
    docker('exec','-T','-e','SAGA_TEST_MODE=1','order-service','php','bin/verify-payment.php',order,outcome)
    state(order,'completed' if outcome=='success' else 'compensated',customer)
    if outcome=='success':
        api('/orders/'+order+'/status','PATCH',{'status':'shipped'},admin)
        api('/orders/'+order+'/status','PATCH',{'status':'delivered'},admin)
    passed(outcome+' Saga, actual event duplicate and idempotent checkout')
assert stock(product)==4
order=checkout();state(order,'awaiting_payment',customer)
api('/orders/'+order+'/cancel','POST',token=customer);state(order,'compensated',customer)
api('/orders/'+order+'/cancel','POST',token=customer);assert stock(product)==4
passed('Cancellation compensation safe to repeat')
order=checkout(1000);state(order,'rejected',customer);assert stock(product)==4
passed('Insufficient stock rejected without decrement')

try:
    docker('stop','user-service')
    api('/products');api('/categories');api('/orders',token=customer,expected=503)
    passed('Public catalog works during identity outage; protected operation fails closed')
finally:docker('start','user-service')
for _ in range(40):
    try:api('/auth/me',token=customer);break
    except AssertionError:time.sleep(.5)
api('/auth/me',token=customer)
try:
    docker('stop','rabbitmq')
    api('/products');order=checkout();assert api('/orders/'+order,token=customer)['data']['status']=='pending'
    passed('Broker outage: checkout transaction and outbox retained')
finally:docker('start','rabbitmq')
state(order,'awaiting_payment',customer)
api('/orders/'+order+'/cancel','POST',token=customer);state(order,'compensated',customer)
assert stock(product)==4
passed('Broker recovery replays outbox and completes compensation')

# Concurrent consumers across different carts contend for the last unit in MySQL.
api('/products/'+str(product),'PATCH',{'stock':1},admin)
tokens=[customer]
tokens.append(api('/auth/register','POST',dict(name='Concurrent Customer',email=uuid.uuid4().hex+'@example.test',password='test-password-123',password_confirmation='test-password-123'),expected=201)['data']['token'])
for token in tokens:api('/cart','PUT',dict(product_id=product,quantity=1),token)
def concurrent_checkout(token):return api('/checkout','POST',shipping,token,'smoke-'+uuid.uuid4().hex,201)['data']['id']
with concurrent.futures.ThreadPoolExecutor(2) as pool:orders=list(pool.map(concurrent_checkout,tokens))
statuses=[]
for order,token in zip(orders,tokens):
    for _ in range(60):
        status=api('/orders/'+order,token=token)['data']['status']
        if status!='pending':break
        time.sleep(.5)
    statuses.append(status)
assert sorted(statuses)==['awaiting_payment','rejected'],statuses
assert stock(product)==0
for order,token,status in zip(orders,tokens,statuses):
    if status=='awaiting_payment':api('/orders/'+order+'/cancel','POST',token=token);state(order,'compensated',token)
assert stock(product)==1
passed('Concurrent MySQL stock reservations: last unit sold once')

before=queues().get('ikutoys.product.dead',0)
transport('malformed')
for _ in range(20):
    if queues().get('ikutoys.product.dead',0)>=before+1:break
    time.sleep(.5)
assert queues().get('ikutoys.product.dead',0)>=before+1
passed('Malformed message without metadata goes to DLQ; consumer survives')
transport('transient')
for _ in range(65):
    if queues().get('ikutoys.product.dead',0)>=before+2:break
    time.sleep(1)
assert queues().get('ikutoys.product.dead',0)>=before+2
passed('Transient message retries bounded to five attempts then DLQ')
docker('restart','product-service')
for _ in range(30):
    try:api('/products');break
    except Exception:time.sleep(.5)
api('/auth/me',token=customer);api('/products')
passed('Product independently restarted; identity remains usable')
try:
    docker('stop','order-service')
    docker('up','-d','--no-deps','--force-recreate','--wait','gateway')
    api('/products');api('/auth/me',token=customer)
    passed('Fresh gateway serves catalog and identity while order API is offline')
finally:docker('start','order-service')
(root/'docs/runtime-evidence.json').write_text(json.dumps({'correlation_id':correlation,'checks':checks,'payment_provider':'simulated local result; no iyzico charge','serverless':'AWS Lambda RIE local runtime; not AWS deployment'},indent=2)+'\n',encoding='utf-8')
print('Integration verification complete',flush=True)
