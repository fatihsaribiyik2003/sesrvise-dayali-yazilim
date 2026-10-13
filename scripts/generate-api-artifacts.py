"""Generate reviewable OpenAPI specs and Postman requests from explicit contracts."""
import json
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
security = [{'bearerAuth': []}]
def field(kind='string', **extra):
    return {'type': kind, **extra}
product = {'category_id':field('integer'), 'name':field(), 'slug':field(), 'sku':field(),
           'price':field('number',minimum=0), 'stock':field('integer',minimum=0), 'description':field(),
           'discount_price':field('number',minimum=0,nullable=True),
           'is_active':field('boolean'), 'images':field('array',items=field())}
shipping = {key:field() for key in ['name','email','phone','city','address']}
contracts = {
 'user': [
  ('post','auth/register',False,{'name':field(),'email':field(format='email'),'password':field(minLength=6),'password_confirmation':field(),'phone':field()},['name','email','password','password_confirmation']),
  ('post','auth/login',False,{'email':field(format='email'),'password':field()},['email','password']),
  ('post','auth/refresh',True,None,[]),('post','auth/logout',True,None,[]),('get','auth/me',True,None,[]),
  ('get','users',True,None,[]),('get','users/{id}',True,None,[]),
  ('post','users',True,{'name':field(),'email':field(format='email'),'password':field(minLength=8),'password_confirmation':field(),'role':field(enum=['admin','customer'])},['name','email','password','password_confirmation','role']),
  ('delete','users/{id}',True,None,[]),
  ('patch','users/{id}',True,{'name':field(),'email':field(format='email'),'phone':field()},[]),
  ('put','users/{id}/role',True,{'role':field(enum=['customer','admin'])},['role'])],
 'product': [
  ('get','products',False,None,[]),('get','products/{product}',False,None,[]),
  ('get','products/by-slug/{slug}',False,None,[]),('get','products/admin/list',True,None,[]),('get','categories/admin/list',True,None,[]),
  ('post','products',True,product,['category_id','name','slug','sku','price','stock']),
  ('patch','products/{product}',True,product,[]),('delete','products/{product}',True,None,[]),
  ('get','categories',False,None,[]),('post','categories',True,{'name':field(),'slug':field(),'parent_id':field('integer',nullable=True),'is_active':field('boolean')},['name','slug']),
  ('patch','categories/{category}',True,{'name':field(),'slug':field(),'parent_id':field('integer',nullable=True),'is_active':field('boolean')},[]),('delete','categories/{category}',True,None,[])],
 'order': [
  ('get','cart',True,None,[]),('put','cart',True,{'product_id':field('integer'),'quantity':field('integer',minimum=1,maximum=1000)},['product_id','quantity']),
  ('delete','cart/{productId}',True,None,[]),('post','checkout',True,shipping,list(shipping)),
  ('post','orders',True,shipping,list(shipping)),('get','orders',True,None,[]),('get','orders/{order}',True,None,[]),
  ('post','orders/{order}/payment',True,{'identity_number':field(pattern='^[0-9]{11}$')},['identity_number']),
  ('post','orders/{order}/cancel',True,None,[]),
  ('patch','orders/{order}/status',True,{'status':field(enum=['shipped','delivered'])},['status'])]
}
collection={'info':{'name':'IkuToys Microservices','schema':'https://schema.getpostman.com/json/collection/v2.1.0/collection.json'},
            'variable':[{'key':'baseUrl','value':'http://localhost:8088'},{'key':'token','value':''}], 'item':[]}
for service, entries in contracts.items():
    spec={'openapi':'3.0.3','info':{'title':f'IkuToys {service} Service','version':'1.0.0'},'servers':[{'url':'http://localhost:8088'}],
          'components':{'securitySchemes':{'bearerAuth':{'type':'http','scheme':'bearer','bearerFormat':'JWT'}},
              'schemas':{'Error':{'type':'object','required':['message'],'properties':{'message':field(),'errors':{'type':'object','additionalProperties':{'type':'array','items':field()}}}}}},'paths':{}}
    folder={'name':service,'item':[]}
    for version in ['v1','v2']:
        for method,path,protected,properties,required in entries:
            full=f'/api/{version}/{path}'
            params=[]
            for piece in path.split('/'):
                if piece.startswith('{'):
                    params.append({'name':piece[1:-1],'in':'path','required':True,'schema':field()})
            if method=='get' and path in ['products','users','orders']:
                params += [{'name':'per_page','in':'query','schema':field('integer',minimum=1,maximum=100)},
                           {'name':'page','in':'query','schema':field('integer',minimum=1)}]
            if path=='products' and method=='get':
                params += [{'name':'search','in':'query','schema':field()},{'name':'category_id','in':'query','schema':field('integer')}]
            if path in ['checkout','orders'] and method=='post':
                params.append({'name':'X-Idempotency-Key','in':'header','required':True,'schema':field(minLength=8,maxLength=128)})
            status='204' if method=='delete' else ('201' if method=='post' and path in ['auth/register','products','categories','orders','checkout'] else '200')
            operation={'summary':f'{method.upper()} {path}','operationId':f'{service}_{version}_{method}_{path.replace("/","_").replace("{","").replace("}","")}',
                       'parameters':params,'responses':{status:{'description':'Success'},'401':{'description':'Authentication required'},
                        '403':{'description':'Insufficient role or ownership'},'404':{'description':'Resource not found'},
                        '409':{'description':'State or idempotency conflict'},'422':{'description':'Validation error'},'503':{'description':'Dependency unavailable'}}}
            if protected:operation['security']=security
            for code,response in operation['responses'].items():
                if int(code)>=400:response['content']={'application/json':{'schema':{'$ref':'#/components/schemas/Error'}}}
            if properties is not None:
                operation['requestBody']={'required':True,'content':{'application/json':{'schema':{'type':'object','properties':properties,'required':required}}}}
            spec['paths'].setdefault(full,{})[method]=operation
            headers=[{'key':'Accept','value':'application/json'},{'key':'X-Correlation-ID','value':'postman-test'}]
            if protected:headers.append({'key':'Authorization','value':'Bearer {{token}}'})
            if path in ['checkout','orders'] and method=='post':headers.append({'key':'X-Idempotency-Key','value':'{{$guid}}'})
            # Executable negative contract checks use existing seed identifiers.
            resolved=re.sub(r'\{[^}]+\}','1',full).replace('/by-slug/1','/by-slug/demo-bear')
            request={'method':method.upper(),'header':headers,'url':'{{baseUrl}}'+resolved}
            if properties is not None:
                headers.append({'key':'Content-Type','value':'application/json'})
                example={key:(1 if value['type'] in ['integer','number'] else [] if value['type']=='array' else True if value['type']=='boolean' else 'example') for key,value in properties.items()}
                example.update({k:v for k,v in {'email':'customer@example.com','password':'test-password','password_confirmation':'test-password','role':'customer','phone':'5551234567','identity_number':'11111111111'}.items() if k in example})
                if path in ['auth/register','auth/login']:example['email']='invalid-email'
                request['body']={'mode':'raw','raw':json.dumps(example,ensure_ascii=False,indent=2)}
            expected=401 if protected else 422 if path in ['auth/register','auth/login'] else 200
            tests=[f'pm.test("Exact contract status {expected}", () => pm.expect(pm.response.code).to.eql({expected}));',
                   'pm.test("JSON response", () => { pm.expect(pm.response.headers.get("Content-Type")).to.include("application/json"); pm.response.json(); });',
                   'pm.test("Correlation ID present", () => pm.expect(pm.response.headers.get("X-Correlation-ID")).to.exist);']
            if path in ['auth/login','auth/register','auth/refresh']:
                tests.append('if (pm.response.code < 300) pm.collectionVariables.set("token", pm.response.json().data.token);')
            folder['item'].append({'name':f'{version} {method.upper()} {path}','request':request,'event':[{'listen':'test','script':{'type':'text/javascript','exec':tests}}]})
    if service=='product':
        spec['components']['securitySchemes']['serviceKey']={'type':'apiKey','in':'header','name':'X-Service-Key'}
        spec['paths']['/api/internal/v1/prices']={'post':{'summary':'Private batch quote for Order service; not exposed by gateway',
            'servers':[{'url':'http://product-service'}],'security':[{'serviceKey':[]}],
            'requestBody':{'required':True,'content':{'application/json':{'schema':{'type':'object','required':['product_ids'],
                'properties':{'product_ids':field('array',minItems=1,maxItems=100,uniqueItems=True,items=field('integer',minimum=1))}}}}},
            'responses':{'200':{'description':'Canonical prices and names'},'401':{'description':'Missing service key'},'422':{'description':'Invalid ids or unavailable product'}}}}
    if service=='order':
        spec['paths']['/api/payment/callback']={'post':{'summary':'Verified provider callback','requestBody':{'required':True,'content':{'application/x-www-form-urlencoded':{'schema':{'type':'object','properties':{'token':field()},'required':['token']}}}},'responses':{'200':{'description':'Provider result processed'},'404':{'description':'Unknown token'},'503':{'description':'Provider verification incomplete'}}}}
        folder['item'].append({'name':'Unknown callback token cannot change payment','request':{'method':'POST','url':'{{baseUrl}}/api/payment/callback','header':[{'key':'Accept','value':'application/json'},{'key':'Content-Type','value':'application/json'}],'body':{'mode':'raw','raw':'{"token":"nonexistent-contract-test-token"}'}},'event':[{'listen':'test','script':{'type':'text/javascript','exec':['pm.test("Unknown provider token rejected",()=>pm.expect(pm.response.code).to.eql(404));']}}]})
    (ROOT/'services'/f'{service}-service'/'openapi.json').write_text(json.dumps(spec,ensure_ascii=False,indent=2),encoding='utf-8')
    collection['item'].append(folder)
collection['info']['description']='Executable public API and denied/invalid contract coverage for every business endpoint, both versions. Keep token empty. Positive authorized workflows, Saga, outages and concurrency: scripts/integration-test.py. No real payment provider charge is tested here.'
collection['item'].append({'name':'Gateway and API documentation','item':[{'name':path,'request':{'method':'GET','url':'{{baseUrl}}'+path},'event':[{'listen':'test','script':{'type':'text/javascript','exec':['pm.test("Available",()=>pm.expect(pm.response.code).to.eql(200));','pm.test("JSON",()=>pm.response.json());']}}]} for path in ['/health','/api/docs/user','/api/docs/product','/api/docs/order']]})
(ROOT/'docs'/'postman-collection.json').write_text(json.dumps(collection,ensure_ascii=False,indent=2),encoding='utf-8')
