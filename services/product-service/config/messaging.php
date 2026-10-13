<?php
return ['service'=>env('MESSAGING_SERVICE','product'),'host'=>env('RABBITMQ_HOST','rabbitmq'),'user'=>env('RABBITMQ_USER','ikutoys'),
    'password'=>env('RABBITMQ_PASSWORD'),'vhost'=>env('RABBITMQ_VHOST','/')];
