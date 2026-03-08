<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends Model
{
    use SoftDeletes;

    public function meetings()
    {
        return $this->hasMany(Meeting::class, 'id_organization');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'id_organization');
    }
}
