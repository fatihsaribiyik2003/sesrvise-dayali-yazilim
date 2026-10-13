<?php
namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class UserAdministration
{
    public function changeRole(int $id,string $role): User
    {
        return DB::transaction(function()use($id,$role){
            $this->lockAdministrators();
            $user=User::lockForUpdate()->findOrFail($id);
            abort_if($user->hasRole('admin') && $role!=='admin' && User::role('admin')->count()<=1,409,'The last administrator cannot be demoted');
            $user->syncRoles([$role]);return $user;
        },3);
    }
    public function disable(int $id): void
    {
        DB::transaction(function()use($id){
            $this->lockAdministrators();$user=User::lockForUpdate()->findOrFail($id);
            abort_if($user->hasRole('admin') && User::role('admin')->count()<=1,409,'The last administrator cannot be disabled');
            $user->delete();
        },3);
    }
    private function lockAdministrators(): void
    {
        // Serialize demotion/disable across all administrators, not just one user.
        Role::where('name','admin')->where('guard_name','api')->lockForUpdate()->firstOrFail();
    }
}
