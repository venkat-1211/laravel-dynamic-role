<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Location extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name'];

    public function businessLogics()
    {
        return $this->belongsToMany(BusinessLogic::class, 'location_business_logic');
    }

    public function clients()
    {
        return $this->belongsToMany(Client::class, 'client_location');
    }
}
