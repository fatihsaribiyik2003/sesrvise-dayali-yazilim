"""Create local secrets once; never change credentials of existing database volumes."""
import argparse
import base64
import os
import secrets
from pathlib import Path

parser=argparse.ArgumentParser()
parser.add_argument('--port',type=int,default=8088)
args=parser.parse_args()
root=Path(__file__).resolve().parents[1]
target=root/'.env.microservices'
if target.exists():
    print('Existing configuration preserved')
else:
    values=dict(APP_ENV='local',MICROSERVICES_APP_KEY='base64:'+base64.b64encode(os.urandom(32)).decode(),
                ADMIN_EMAIL='admin@example.com',GATEWAY_PORT=str(args.port),FRONTEND_ORIGIN=f'http://localhost:{args.port}',
                IYZICO_API_KEY='',IYZICO_SECRET_KEY='',IYZICO_BASE_URL='https://sandbox-api.iyzipay.com',IYZICO_CALLBACK_URL='')
    for key in ['MYSQL_ROOT_PASSWORD','ADMIN_PASSWORD','FUNCTION_TOKEN','GRAFANA_PASSWORD','JWT_SECRET',
                'USER_DB_PASSWORD','PRODUCT_DB_PASSWORD','ORDER_DB_PASSWORD','RABBITMQ_PASSWORD','INTERNAL_API_TOKEN',
                'USER_CACHE_PASSWORD','PRODUCT_CACHE_PASSWORD','ORDER_CACHE_PASSWORD','PRODUCT_BROKER_PASSWORD',
                'ORDER_BROKER_PASSWORD','NOTIFICATION_BROKER_PASSWORD']:
        values[key]=secrets.token_urlsafe(32)
    target.write_text('\n'.join(f'{k}={v}' for k,v in values.items())+'\n',encoding='utf-8')
    print('Created private .env.microservices. Read ADMIN_PASSWORD locally to sign in.')
