<?php
namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
class ImportLegacyUsers extends Command
{
    protected $signature='legacy:import-users {file} {--map=}';
    protected $description='Import identities idempotently; preserve existing service credentials';
    public function handle(): int
    {
        $payload=json_decode(file_get_contents($this->argument('file')),true,512,JSON_THROW_ON_ERROR);
        validator($payload,['schema_version'=>'required|in:1','users'=>'required|array','users.*.legacy_id'=>'required|integer|min:1|distinct',
            'users.*.email'=>'required|email|distinct','users.*.name'=>'required|string','users.*.password'=>'required|string'])->validate();
        $map=DB::transaction(function()use($payload){
            $map=[];
            foreach($payload['users'] as $row){
                $user=User::withTrashed()->where('legacy_id',$row['legacy_id'])->orWhere('email',$row['email'])->first();
                if(!$user){
                    abort_unless(Hash::isHashed($row['password']),422,'Legacy password must be a hash');
                    $user=new User();$user->forceFill(collect($row)->only(['name','email','phone','password','email_verified_at','deleted_at'])->all());$user->save();
                    $roles=array_values(array_intersect($row['roles']??[],['admin','editor','customer']));
                    foreach($roles?:['customer'] as $role)Role::findOrCreate($role,'api');
                    $user->syncRoles($roles?:['customer']);
                }
                abort_if($user->legacy_id && (int)$user->legacy_id!==$row['legacy_id'],409,'Legacy identity conflict');
                $user->forceFill(['legacy_id'=>$row['legacy_id']])->save();$map[$row['legacy_id']]=$user->id;
            }
            return $map;
        },3);
        file_put_contents($this->option('map')?:dirname($this->argument('file')).'/user-map.json',json_encode($map,JSON_THROW_ON_ERROR));
        $this->info('Identity mapping complete: '.count($map));return self::SUCCESS;
    }
}
