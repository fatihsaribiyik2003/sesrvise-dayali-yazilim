<?php
// Read-only proof: an application account can use its database and cannot enter others.
$owner=getenv('DB_DATABASE');
$username=getenv('DB_USERNAME');$password=getenv('DB_PASSWORD');
if(!in_array($owner,['user_db','product_db','order_db'],true))throw new RuntimeException('Domain service configuration required');
$own=new PDO('mysql:host='.getenv('DB_HOST').';dbname='.$owner.';charset=utf8mb4',$username,$password,[PDO::ATTR_TIMEOUT=>3]);
if((int)$own->query('SELECT 1')->fetchColumn()!==1)throw new RuntimeException('Own database unavailable');
echo "PASS: $owner is accessible to its owner\n";
foreach(['user','product','order'] as $domain){
    if($domain.'_db'===$owner)continue;
    try{
        new PDO("mysql:host=$domain-db;dbname={$domain}_db;charset=utf8mb4",$username,$password,[PDO::ATTR_TIMEOUT=>3]);
        throw new RuntimeException('Cross-service database access was unexpectedly allowed');
    }catch(PDOException $exception){
        if(!in_array($exception->errorInfo[1]??null,[1044,1045],true))throw new RuntimeException('Isolation check failed for a reason other than access denial');
        echo "PASS: $owner account denied access to {$domain}_db\n";
    }
}
