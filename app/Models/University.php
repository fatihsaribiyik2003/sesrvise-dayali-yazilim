<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class University extends Model
{
        use SoftDeletes;
protected $guarded = [];

    protected function casts(): array
    {
        return [
            'discount_headers' => 'array',
        ];
    }

    public function programs()
    {
        return $this->hasMany(Program::class);
    }
}

