<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'superAdmin', 'customer'] as $role) {
            Role::findOrCreate($role, 'api');
        }
        if ($password = env('ADMIN_PASSWORD')) {
            $user = User::firstOrCreate(['email' => env('ADMIN_EMAIL', 'admin@example.com')], [
                'name' => 'Administrator', 'password' => $password,
            ]);
            if($user->wasRecentlyCreated)$user->syncRoles(['admin']);
        }
    }
}
