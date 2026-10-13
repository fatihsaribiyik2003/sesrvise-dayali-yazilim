<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::findOrCreate('customer', 'api');
        Role::findOrCreate('admin', 'api');
    }

    private function register(string $version = 'v1'): string
    {
        return $this->postJson("/api/$version/auth/register", [
            'name' => 'Customer', 'email' => 'customer@example.com', 'phone' => '5551234567',
            'password' => 'test-password', 'password_confirmation' => 'test-password', 'role' => 'admin',
        ])->assertCreated()->assertJsonPath('data.user.roles.0', 'customer')->json('data.token');
    }

    public function test_registration_hashes_password_and_never_grants_admin(): void
    {
        $this->register();
        $this->assertTrue(Hash::check('test-password', User::first()->password));
        $this->assertFalse(User::first()->hasRole('admin'));
    }

    public function test_login_rejects_wrong_password_and_accepts_correct_password(): void
    {
        $this->register();
        $this->postJson('/api/v1/auth/login', ['email' => 'customer@example.com', 'password' => 'wrong'])->assertUnauthorized();
        $this->postJson('/api/v1/auth/login', ['email' => 'customer@example.com', 'password' => 'test-password'])
            ->assertOk()->assertJsonStructure(['data' => ['token']]);
    }

    public function test_customer_cannot_list_users_or_change_roles(): void
    {
        $token = $this->register();
        $this->withToken($token)->getJson('/api/v1/users')->assertForbidden();
        $this->withToken($token)->putJson('/api/v1/users/1/role', ['role' => 'admin'])->assertForbidden();
    }

    public function test_profile_ownership_is_enforced(): void
    {
        $token = $this->register();
        $other = User::factory()->create();
        $this->withToken($token)->patchJson('/api/v1/users/1', ['name' => 'Updated'])->assertOk();
        $this->withToken($token)->getJson('/api/v1/users/'.$other->id)->assertForbidden();
        $this->withToken($token)->patchJson('/api/v1/users/'.$other->id, ['name' => 'Stolen'])->assertForbidden();
    }

    public function test_v2_login_persists_last_login(): void
    {
        $this->register('v2');
        $this->postJson('/api/v2/auth/login', ['email' => 'customer@example.com', 'password' => 'test-password'])
            ->assertOk()->assertJsonPath('api_version', 'v2');
        $this->assertNotNull(User::first()->last_login_at);
    }

    public function test_logout_invalidates_token(): void
    {
        $token = $this->register();
        $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();
        $this->withToken($token)->getJson('/api/v1/auth/me')->assertUnauthorized();
    }

    public function test_refresh_invalidates_old_token(): void
    {
        $token = $this->register();
        $new = $this->withToken($token)->postJson('/api/v1/auth/refresh')->assertOk()->json('data.token');
        $this->assertNotEmpty($new);
        $this->app['auth']->forgetGuards();
        $this->app['tymon.jwt']->unsetToken();
        $this->withToken($new)->getJson('/api/v1/auth/me')->assertOk();
        $this->app['auth']->forgetGuards();
        $this->app['tymon.jwt']->unsetToken();
        $this->withToken($token)->getJson('/api/v1/auth/me')->assertUnauthorized();
    }

    public function test_correlation_id_is_propagated(): void
    {
        $this->withHeader('X-Correlation-ID', 'test-123')->getJson('/api/health')
            ->assertOk()->assertHeader('X-Correlation-ID', 'test-123');
        $this->getJson('/api/internal/validate')->assertUnauthorized();
    }
}
