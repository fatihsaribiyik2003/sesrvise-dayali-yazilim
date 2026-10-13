<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;
class UserAdministrationTest extends TestCase
{
    use RefreshDatabase;
    public function test_last_administrator_cannot_be_demoted_or_disabled(): void
    {
        Role::findOrCreate('admin','api');Role::findOrCreate('customer','api');
        $admin=User::factory()->create();$admin->assignRole('admin');
        $this->withToken(auth('api')->login($admin));
        $this->putJson('/api/v1/users/'.$admin->id.'/role',['role'=>'customer'])->assertConflict();
        $this->deleteJson('/api/v1/users/'.$admin->id)->assertConflict();
        $this->assertFalse($admin->fresh()->trashed());
        $this->assertTrue($admin->fresh()->hasRole('admin'));
    }
    public function test_disabled_user_cannot_refresh_a_token(): void
    {
        $user=User::factory()->create();$token=auth('api')->login($user);$user->delete();
        $this->withToken($token)->postJson('/api/v1/auth/refresh')->assertUnauthorized();
    }
}
