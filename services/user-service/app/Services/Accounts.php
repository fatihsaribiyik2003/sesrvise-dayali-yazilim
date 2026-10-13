<?php
namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\DB;
class Accounts
{
    public function register(array $data): User
    {
        return DB::transaction(function()use($data){
            $user=User::create(collect($data)->only(['name','email','phone','password'])->all());
            $user->assignRole('customer');return $user;
        },3);
    }
}
