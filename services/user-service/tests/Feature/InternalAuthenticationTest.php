<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class InternalAuthenticationTest extends TestCase
{
    use RefreshDatabase;
    public function test_internal_validation_requires_service_key(): void
    {
        config(['services.internal.token'=>'internal-test-key']);
        $user=User::factory()->create();$token=auth('api')->login($user);
        $this->withToken($token)->getJson('/api/internal/validate')->assertUnauthorized();
    }
    public function test_internal_validation_does_not_use_public_rate_limit(): void
    {
        config(['services.internal.token'=>'internal-test-key']);
        $user=User::factory()->create();$token=auth('api')->login($user);
        for($i=0;$i<65;$i++)$this->withToken($token)->withHeader('X-Service-Key','internal-test-key')
            ->getJson('/api/internal/validate')->assertOk();
    }
}
