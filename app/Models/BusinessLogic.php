<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusinessLogic extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name'];

    public function locations()
    {
        return $this->belongsToMany(Location::class, 'location_business_logic');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_business_logic');
    }
}
