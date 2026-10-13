"""Render Compose from explicit service boundaries; values remain env references."""
from pathlib import Path
import json
root=Path(__file__).resolve().parents[1]
def env(name): return '${'+name+':?Set '+name+'}'
base={'APP_ENV':'${APP_ENV:-local}','APP_DEBUG':'false','APP_KEY':env('MICROSERVICES_APP_KEY'),
      'LOG_CHANNEL':'stderr','DB_CONNECTION':'mysql','DB_PORT':3306,'CACHE_DRIVER':'redis',
      'REDIS_CLIENT':'phpredis','INTERNAL_API_TOKEN':env('INTERNAL_API_TOKEN'),
      'USER_SERVICE_URL':'http://user-service','PRODUCT_SERVICE_URL':'http://product-service',
      'RABBITMQ_HOST':'rabbitmq','RABBITMQ_PORT':5672,'RABBITMQ_VHOST':'/'}
ready={'test':['CMD','php','-r',"exit(@file_get_contents('http://localhost/api/ready') === false ? 1 : 0);"],
       'interval':'15s','timeout':'5s','retries':5,'start_period':'40s'}
worker_ready={'test':['CMD','php','-r',"exit(is_file('/tmp/worker-ready') && time()-(int)file_get_contents('/tmp/worker-ready')<90 ? 0 : 1);"],
              'interval':'30s','timeout':'5s','retries':3,'start_period':'90s'}
services={}
services['frontend']={'build':{'context':'.','dockerfile':'frontend/Dockerfile'},'restart':'unless-stopped','networks':['services']}
services['content-service']={'image':'ikutoys-content','profiles':['content'],
    'build':{'context':'.','dockerfile':'infra/php/Dockerfile','target':'runtime','args':{'SERVICE_PATH':'.'}},
    'restart':'unless-stopped','networks':['services'],'env_file':[{'path':'.env','required':False}],
    'environment':{'APP_ENV':'local','APP_DEBUG':'false','LOG_CHANNEL':'stderr','APP_URL':'${FRONTEND_ORIGIN:-http://localhost:8088}',
        'DB_HOST':'host.docker.internal','DB_PORT':'${LEGACY_DB_PORT:-3308}','COMMERCE_SERVICES_ENABLED':'true',
        'COMMERCE_GATEWAY_URL':'${FRONTEND_ORIGIN:-http://localhost:8088}','SESSION_COOKIE':'ikutoys_content_session'},
    'extra_hosts':['host.docker.internal:host-gateway']}
for domain in ['user','product','order']:
    upper=domain.upper(); name=domain+'-service'; cfg=base.copy()
    cfg.update({'APP_NAME':'IkuToys '+domain,'DB_HOST':domain+'-db','DB_DATABASE':domain+'_db',
                'DB_USERNAME':domain+'_svc','DB_PASSWORD':env(upper+'_DB_PASSWORD'),
                'REDIS_HOST':domain+'-cache','REDIS_PASSWORD':env(upper+'_CACHE_PASSWORD'),
                'CACHE_PREFIX':domain+'_cache_', 'MESSAGING_SERVICE':domain,
                'RABBITMQ_USER':'ikutoys_'+domain,'RABBITMQ_PASSWORD':env(upper+'_BROKER_PASSWORD')})
    if domain=='user':
        cfg.update({'JWT_SECRET':env('JWT_SECRET'),'ADMIN_EMAIL':'${ADMIN_EMAIL:-admin@example.com}','ADMIN_PASSWORD':env('ADMIN_PASSWORD')})
        for key in ['RABBITMQ_HOST','RABBITMQ_PORT','RABBITMQ_VHOST','RABBITMQ_USER','RABBITMQ_PASSWORD','MESSAGING_SERVICE']:cfg.pop(key,None)
    if domain=='order':
        cfg.update({'IYZICO_API_KEY':'${IYZICO_API_KEY:-}','IYZICO_SECRET_KEY':'${IYZICO_SECRET_KEY:-}',
                    'IYZICO_BASE_URL':'${IYZICO_BASE_URL:-https://sandbox-api.iyzipay.com}',
                    'IYZICO_CALLBACK_URL':'${IYZICO_CALLBACK_URL:-}','FUNCTION_TOKEN':env('FUNCTION_TOKEN')})
    services[name]={'image':'ikutoys-microservices-'+name,'build':{'context':'.','dockerfile':'infra/php/Dockerfile',
        'target':'runtime','args':{'SERVICE_PATH':'services/'+name}},'restart':'unless-stopped','networks':['services'],
        'environment':cfg,'depends_on':{domain+'-db':{'condition':'service_healthy'},domain+'-cache':{'condition':'service_healthy'}},
        'healthcheck':ready,'security_opt':['no-new-privileges:true']}
    services[domain+'-migrate']={'image':'ikutoys-microservices-'+name,'networks':['services'],'environment':cfg,
        'command':['sh','-ec','php artisan migrate --force'+(' && php artisan db:seed --force' if domain in ['user','product'] else '')],
        'depends_on':{domain+'-db':{'condition':'service_healthy'},domain+'-cache':{'condition':'service_healthy'}}}
    services[name]['depends_on'][domain+'-migrate']={'condition':'service_completed_successfully'}
    services[domain+'-db']={'image':'mysql:8.4','restart':'unless-stopped','networks':['services'],
        'environment':{'MYSQL_ROOT_PASSWORD':env('MYSQL_ROOT_PASSWORD'),'MYSQL_DATABASE':domain+'_db',
                       'MYSQL_USER':domain+'_svc','MYSQL_PASSWORD':env(upper+'_DB_PASSWORD')},
        'volumes':[domain+'-data:/var/lib/mysql'],'healthcheck':{'test':['CMD-SHELL','mysqladmin ping -h 127.0.0.1 -u root -p"$$MYSQL_ROOT_PASSWORD" --silent'],
                       'interval':'10s','timeout':'5s','retries':10,'start_period':'30s'}}
    services[domain+'-cache']={'image':'redis:7.4-alpine','restart':'unless-stopped','networks':['services'],
        'environment':{'REDIS_PASSWORD':env(upper+'_CACHE_PASSWORD')},
        'command':['sh','-c','exec redis-server --appendonly yes --requirepass "$$REDIS_PASSWORD"'],
        'volumes':[domain+'-cache-data:/data'],'healthcheck':{'test':['CMD-SHELL','REDISCLI_AUTH="$$REDIS_PASSWORD" redis-cli ping | grep -q PONG'],
                        'interval':'10s','timeout':'5s','retries':10}}
    if domain!='user':
        for kind,command in [('consumer','events:consume'),('publisher','events:publish'),
                             ('recovery','payments:reconcile' if domain=='order' else 'stock:check-expired')]:
            services[domain+'-'+kind]={'image':'ikutoys-microservices-'+name,'restart':'unless-stopped','user':'www-data',
                'networks':['services'],'environment':cfg,'command':['php','artisan',command]+([] if kind=='consumer' else ['--loop']),
                'depends_on':{name:{'condition':'service_healthy'},'broker-init':{'condition':'service_completed_successfully'}},'healthcheck':worker_ready}
services['rabbitmq']={'image':'rabbitmq:3.13-management','restart':'unless-stopped','networks':['services'],
    'ports':['127.0.0.1:${RABBITMQ_MANAGEMENT_PORT:-15672}:15672'],
    'environment':{'RABBITMQ_DEFAULT_USER':'${RABBITMQ_USER:-ikutoys}','RABBITMQ_DEFAULT_PASS':env('RABBITMQ_PASSWORD')},
    'volumes':['rabbit-data:/var/lib/rabbitmq'],'healthcheck':{'test':['CMD','rabbitmq-diagnostics','-q','ping'],'interval':'10s','timeout':'5s','retries':10}}
services['broker-init']={'image':'python:3.12-alpine','networks':['services'],
    'volumes':['./scripts/broker-init.py:/init.py:ro'],'command':['python','/init.py'],
    'environment':{'RABBITMQ_USER':'${RABBITMQ_USER:-ikutoys}','RABBITMQ_PASSWORD':env('RABBITMQ_PASSWORD'),
        **{d.upper()+'_BROKER_PASSWORD':env(d.upper()+'_BROKER_PASSWORD') for d in ['product','order','notification']}},
    'depends_on':{'rabbitmq':{'condition':'service_healthy'}}}
services['gateway']={'image':'nginx:1.28-alpine','restart':'unless-stopped','networks':['services'],
    'ports':['127.0.0.1:${GATEWAY_PORT:-8080}:80'],
    'environment':{'INTERNAL_API_TOKEN':env('INTERNAL_API_TOKEN'),'FRONTEND_ORIGIN':'${FRONTEND_ORIGIN:-http://localhost:8080}',
        'NGINX_ENVSUBST_OUTPUT_DIR':'/etc/nginx','NGINX_ENVSUBST_FILTER':'^(INTERNAL_API_TOKEN|FRONTEND_ORIGIN)$'},
    'volumes':['./gateway/nginx.conf.template:/etc/nginx/templates/nginx.conf.template:ro'],
    'depends_on':{'frontend':{'condition':'service_started'}},
    'healthcheck':{'test':['CMD','wget','-q','-O','/dev/null','http://127.0.0.1/health'],
                  'interval':'15s','timeout':'5s','retries':5,'start_period':'10s'}}
notify_env={k:v for k,v in services['order-service']['environment'].items() if k in ['APP_ENV','APP_DEBUG','APP_KEY','LOG_CHANNEL','FUNCTION_TOKEN','RABBITMQ_HOST','RABBITMQ_PORT','RABBITMQ_VHOST']}
notify_env.update({'RABBITMQ_USER':'ikutoys_notification','RABBITMQ_PASSWORD':env('NOTIFICATION_BROKER_PASSWORD'),'MESSAGING_SERVICE':'notification'})
services['notification-consumer']={'image':'ikutoys-microservices-order-service','restart':'unless-stopped','user':'www-data','networks':['services'],
    'environment':notify_env,'command':['php','artisan','events:notifications'],'healthcheck':worker_ready,
    'depends_on':{'broker-init':{'condition':'service_completed_successfully'},'order-confirmation':{'condition':'service_started'}}}
services['order-confirmation']={'build':'./functions/order-confirmation','restart':'unless-stopped','networks':['services'],
    'environment':{'FUNCTION_TOKEN':env('FUNCTION_TOKEN'),'SMTP_HOST':'mailpit','SMTP_PORT':1025},
    'volumes':['notification-data:/data'],'depends_on':['mailpit']}
services['mailpit']={'image':'axllent/mailpit:v1.27','restart':'unless-stopped','networks':['services'],'ports':['127.0.0.1:${MAILPIT_PORT:-8025}:8025']}
services['loki']={'image':'grafana/loki:3.5.4','profiles':['observability'],'networks':['services'],
    'command':['-config.file=/etc/loki/config.yaml'],'volumes':['./observability/loki.yaml:/etc/loki/config.yaml:ro','loki-data:/loki']}
services['alloy']={'image':'grafana/alloy:v1.20.1','profiles':['observability'],'networks':['services'],
    'command':['run','--storage.path=/var/lib/alloy/data','/etc/alloy/config.alloy'],
    'volumes':['./observability/config.alloy:/etc/alloy/config.alloy:ro','/var/run/docker.sock:/var/run/docker.sock:ro','alloy-data:/var/lib/alloy/data'],
    'depends_on':['loki']}
services['grafana']={'image':'grafana/grafana:11.6.1','profiles':['observability'],'networks':['services'],
    'ports':['127.0.0.1:${GRAFANA_PORT:-3000}:3000'],'environment':{'GF_SECURITY_ADMIN_PASSWORD':env('GRAFANA_PASSWORD')},
    'volumes':['./observability/grafana-datasource.yaml:/etc/grafana/provisioning/datasources/loki.yaml:ro',
       './observability/grafana-dashboards.yaml:/etc/grafana/provisioning/dashboards/ikutoys.yaml:ro',
       './observability/dashboard.json:/var/lib/grafana/dashboards/ikutoys.json:ro','grafana-data:/var/lib/grafana'], 'depends_on':['loki']}
volumes={name:None for name in ['user-data','product-data','order-data','rabbit-data','notification-data','loki-data','grafana-data','alloy-data',
                               'user-cache-data','product-cache-data','order-cache-data']}
def dump(value,indent=0):
    lines=[]
    for key,item in value.items():
        prefix=' '*indent+str(key)+':'
        if isinstance(item,dict): lines.append(prefix);lines.extend(dump(item,indent+2))
        elif item is None:lines.append(prefix+' {}')
        else:lines.append(prefix+' '+json.dumps(item,ensure_ascii=False))
    return lines
document={'name':'ikutoys-microservices','services':services,'networks':{'services':{}},'volumes':volumes}
(root/'compose.microservices.yaml').write_text('# Generated by scripts/generate-compose.py\n'+'\n'.join(dump(document))+'\n',encoding='utf-8')
