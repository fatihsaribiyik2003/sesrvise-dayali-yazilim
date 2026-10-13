<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

abstract class CheckoutTestCase extends TestCase
{
    use RefreshDatabase;

    public function createApplication(): \Illuminate\Foundation\Application
    {
        $app = parent::createApplication();
        $app['env'] = 'testing';
        $app['config']->set([
            'app.env' => 'testing', 'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:', 'database.connections.sqlite.url' => null,
            'session.driver' => 'array', 'cache.default' => 'array', 'mail.default' => 'array',
            'hashing.bcrypt.rounds' => 4,
            'services.iyzico' => ['api_key' => 'test-key', 'secret_key' => 'test-secret', 'base_url' => 'https://sandbox-api.iyzipay.com'],
        ]);
        $app['db']->purge();
        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Mail::fake();
        session()->flush();
    }

    protected function fakeCheckoutGateway(): void
    {
        Http::fake(function ($request) {
            $conversation = $request->data()['conversationId'];
            return Http::response(['status' => 'success', 'conversationId' => $conversation,
                'token' => 'test-checkout-token', 'paymentPageUrl' => 'https://sandbox-api.iyzipay.com/checkoutform/test',
                'signature' => hash_hmac('sha256', $conversation.':test-checkout-token', 'test-secret')]);
        });
    }
}
