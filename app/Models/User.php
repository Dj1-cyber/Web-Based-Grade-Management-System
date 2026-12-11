<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Mass Assignable Attributes
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_photo',
        'must_change_password',
    ];

    /**
     * Hidden Attributes
     */
    #[Hidden([
        'password',
        'remember_token',
    ])]

    /**
     * Attribute Casts
     */
protected function casts(): array
{
    return [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'must_change_password' => 'boolean',
    ];
}

    /**
     * User has one Student profile
     */
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    /**
     * User has one Teacher profile
     */
    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    /**
     * Check Admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check Registrar
     */
    public function isRegistrar(): bool
    {
        return $this->role === 'registrar';
    }

    /**
     * Check Teacher
     */
    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    /**
     * Check Student
     */
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }
}

