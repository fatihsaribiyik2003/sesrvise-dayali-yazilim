param([string]$BaseUrl='http://localhost:8088')
$ErrorActionPreference='Stop'
$taskEnv=@{}
Get-Content (Join-Path $PSScriptRoot '../.env.microservices') | ForEach-Object {
    if ($_ -match '^([A-Z_]+)=(.*)$') {$taskEnv[$Matches[1]]=$Matches[2]}
}
$taskSuffix=[guid]::NewGuid().ToString('N').Substring(0,10)
$taskCorrelation='smoke-'+$taskSuffix
function Call-Api($Path,$Method='GET',$Body=$null,$Token='',$Key='') {
    $headers=@{Accept='application/json';'X-Correlation-ID'=$taskCorrelation}
    if($Token){$headers.Authorization='Bearer '+$Token}
    if($Key){$headers['X-Idempotency-Key']=$Key}
    $arguments=@{Uri=$BaseUrl+'/api/v1'+$Path;Method=$Method;Headers=$headers;TimeoutSec=15}
    if($null -ne $Body){$arguments.ContentType='application/json';$arguments.Body=($Body|ConvertTo-Json -Depth 10)}
    return Invoke-RestMethod @arguments
}
function Wait-State($Id,$Expected,$Token) {
    for($i=0;$i -lt 30;$i++) {
        $order=Call-Api ('/orders/'+$Id) 'GET' $null $Token
        if($order.data.status -eq $Expected){return $order}
        Start-Sleep -Seconds 1
    }
    throw "Order did not reach $Expected"
}
$admin=(Call-Api '/auth/login' 'POST' @{email=$taskEnv.ADMIN_EMAIL;password=$taskEnv.ADMIN_PASSWORD}).data.token
$category=(Call-Api '/categories' 'POST' @{name='Smoke toys';slug='smoke-'+$taskSuffix} $admin).data
$product=(Call-Api '/products' 'POST' @{category_id=$category.id;name='Smoke Bear';slug='bear-'+$taskSuffix;sku='SKU-'+$taskSuffix;price='12.34';stock=5} $admin).data
$customer=(Call-Api '/auth/register' 'POST' @{name='Smoke Customer';email=('smoke-'+$taskSuffix+'@example.test');password='smoke-test-password';password_confirmation='smoke-test-password'}).data.token
$shipping=@{name='Smoke Customer';email=('smoke-'+$taskSuffix+'@example.test');phone='5551234567';city='Istanbul';address='Smoke test address'}
foreach($outcome in @('success','failure')) {
    Call-Api '/cart' 'PUT' @{product_id=$product.id;quantity=1} $customer | Out-Null
    $key='smoke-'+$taskSuffix+'-'+$outcome
    $order=(Call-Api '/checkout' 'POST' $shipping $customer $key).data
    $replayed=(Call-Api '/checkout' 'POST' $shipping $customer $key).data
    if($replayed.id -ne $order.id){throw 'Idempotency failed'}
    Wait-State $order.id 'awaiting_payment' $customer | Out-Null
    & docker compose --env-file .env.microservices -f compose.microservices.yaml exec -T -e SAGA_TEST_MODE=1 order-service php bin/verify-payment.php $order.id $outcome
    if($LASTEXITCODE -ne 0){throw 'Saga verification command failed'}
    $expected=if($outcome -eq 'success'){'completed'}else{'compensated'}
    Wait-State $order.id $expected $customer | Out-Null
    Write-Output "PASS: $outcome saga and idempotency ($($order.id))"
}
$current=(Call-Api ('/products/'+$product.id)).data
if($current.stock -ne 4){throw "Stock mismatch: $($current.stock)"}
Write-Output 'PASS: final stock is 4; failed payment reservation was released'
