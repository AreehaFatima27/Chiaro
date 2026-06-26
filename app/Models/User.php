<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Match your existing Supabase table
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $timestamps = false; // Your table has created_at but no updated_at

    protected $fillable = [
        'full_name',
        'email',
        'password_hash',
        'role',
        'location',
    ];

    protected $hidden = [
        'password_hash',
    ];

    // Tell Laravel to use 'password_hash' instead of 'password' for auth
    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}