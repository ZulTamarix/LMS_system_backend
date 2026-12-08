<?php

namespace App\Models\User;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasApiTokens;
    
    protected $table = 'user'; // 👈 database name
    protected $fillable = [
        'usr_role',
        
        'usr_name',
        'usr_phoneNo',
        'usr_email',
        'usr_company',
        'usr_username',
        'usr_password',
        'usr_status',
    ];

    
    // 👇 Sort 'role' in asc order 'GLOBALLY'
    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('usr_role', 'desc');
        });
    }
}
