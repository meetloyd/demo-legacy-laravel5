<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Old pattern: $fillable instead of $guarded
    protected $fillable = [
        'first_name', 'last_name', 'email', 'password', 'role',
    ];

    protected $hidden = ['password', 'remember_token'];

    // Old accessor syntax (pre-PHP 8 / pre-Laravel 9)
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    // Deprecated: using $dates instead of $casts
    protected $dates = ['email_verified_at', 'created_at', 'updated_at'];

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Deprecated helper: str_slug
    public function getSlugAttribute()
    {
        return str_slug($this->full_name);
    }
}
