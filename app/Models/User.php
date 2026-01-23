<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Project;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'extension_name',
        'expertise',
        'college_id',
        'department_id',
        'user_type',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'user_type' => 'integer',
    ];

    public function isFaculty(): bool
    {
        return $this->user_type === 1;
    }

    public function isStudent(): bool
    {
        return $this->user_type === 2;
    }

    public function projects()
{
    return $this->hasMany(Project::class, 'student_id');
}

 public function roles()
 {
    return $this->belongsToMany(Role::class);
 }
 public function hasRole($roleName)
 {
    return $this->roles()->where('name', $roleName)->exists();
 }
}
