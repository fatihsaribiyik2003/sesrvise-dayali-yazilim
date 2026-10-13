<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
Route::post('/payment/callback',[PaymentController::class,'callback']);
Route::get('/health',fn()=>response()->json(['status'=>'ok','service'=>'order']));
Route::get('/documentation',fn()=>response()->file(base_path('openapi.json')));
Route::prefix('{version}')->where(['version'=>'v1|v2'])->middleware('identity')->group(function(){
    Route::get('/cart',[OrderController::class,'cart']);
    Route::put('/cart',[OrderController::class,'putCart']);
    Route::delete('/cart/{productId}',[OrderController::class,'deleteCart'])->whereNumber('productId');
    Route::post('/checkout',[OrderController::class,'store']);
    Route::post('/orders',[OrderController::class,'store']);
    Route::get('/orders',[OrderController::class,'index']);
    Route::get('/orders/{order}',[OrderController::class,'show']);
    Route::post('/orders/{order}/payment',[PaymentController::class,'initialize']);
    Route::post('/orders/{order}/cancel',[OrderController::class,'cancel']);
    Route::patch('/orders/{order}/status',[OrderController::class,'updateStatus'])->middleware('identity:admin');
});

Route::get('/ready', \App\Http\Controllers\ReadinessController::class)->withoutMiddleware('throttle:api');
