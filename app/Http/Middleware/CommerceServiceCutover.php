<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class CommerceServiceCutover
{
    public function handle(Request $request,Closure $next)
    {
        if(!config('services.commerce.enabled',true))return $next($request);
        $path=$request->path();
        $commerce=$path==='/' || preg_match('~^(urunler|urunlerimiz|odeme|dashboard|hesabim|microservices|admin/(products|categories|orders|users)|filament-admin/(products|categories|orders|users))(/|$)~',$path);
        if($request->is('livewire/update'))foreach($request->input('components',[]) as $component){
            $snapshot=json_decode($component['snapshot']??'{}',true);
            if(preg_match('~^(frontend\.(dashboard|home\.(index|products|product-detail|payment))|admin\.(products|categories|orders|users))~',$snapshot['memo']['name']??''))$commerce=true;
        }
        if(!$commerce)return $next($request);
        if(!$request->isMethod('GET') && !$request->isMethod('HEAD'))return response()->json(['message'=>'Commerce is owned by the service APIs'],410);
        return redirect()->away(rtrim(config('services.commerce.gateway'),' /').($path==='/'?'/':'/'.$path));
    }
}
