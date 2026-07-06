<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'google_id',
        'usertype',
        'password',
        'otp',
        'otp_expire_at',
        'email_verified_at',
        'is_verified',
    ];

    /**
     * Hidden fields
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp', // security ke liye hide karna better hai
    ];

    /**
     * Casted fields
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'otp_expire_at'     => 'datetime',
        'is_verified'       => 'boolean',
    ];
}