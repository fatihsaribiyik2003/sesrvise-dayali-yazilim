<?php
namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class UserAdministration
{
    public function changeRole(int $id,string $role,?User $actor=null): User
    {
        return DB::transaction(function()use($id,$role,$actor){
            $this->lockAdministrators();
            $user=User::lockForUpdate()->findOrFail($id);
            $isSuperAdmin=$actor && $actor->hasRole('superAdmin','api');
            abort_if(!$isSuperAdmin && $user->hasRole('admin') && $role!=='admin' && User::role('admin')->count()<=1,409,'The last administrator cannot be demoted');
            abort_if($user->hasRole('superAdmin') && $role!=='superAdmin' && User::role('superAdmin')->count()<=1,409,'The last superAdmin cannot be demoted');
            $user->syncRoles([$role]);return $user;
        },3);
    }
    public function disable(int $id,?User $actor=null): void
    {
        DB::transaction(function()use($id,$actor){
            $this->lockAdministrators();$user=User::lockForUpdate()->findOrFail($id);
            $isSuperAdmin=$actor && $actor->hasRole('superAdmin','api');
            abort_if(!$isSuperAdmin && $user->hasRole('admin') && User::role('admin')->count()<=1,409,'The last administrator cannot be disabled');
            abort_if($user->hasRole('superAdmin') && User::role('superAdmin')->count()<=1,409,'The last superAdmin cannot be disabled');
            $user->delete();
        },3);
    }
    private function lockAdministrators(): void
    {
        // Serialize demotion/disable across all administrators, not just one user.
        Role::where('name','admin')->where('guard_name','api')->lockForUpdate()->firstOrFail();
    }
}
