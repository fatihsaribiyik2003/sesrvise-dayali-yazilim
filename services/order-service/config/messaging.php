<?php
return ['service'=>env('MESSAGING_SERVICE','order'),'host'=>env('RABBITMQ_HOST','rabbitmq'),'user'=>env('RABBITMQ_USER','ikutoys'),
    'password'=>env('RABBITMQ_PASSWORD'),'vhost'=>env('RABBITMQ_VHOST','/')];
