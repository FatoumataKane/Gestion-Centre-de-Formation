<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; //  import correct
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id', // on remplace 'role' par 'role_id'
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    // Relation avec Role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}
