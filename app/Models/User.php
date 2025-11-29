<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relationship dengan StockMovement
     */
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Relationship dengan ActivityLog
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Cek apakah user adalah Super Admin
     */
    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    /**
     * Cek apakah user adalah Admin Gudang
     */
    public function isAdminGudang()
    {
        return $this->role === 'admin_gudang';
    }

    /**
     * Cek apakah user adalah Kasir
     */
    public function isKasir()
    {
        return $this->role === 'kasir';
    }

    /**
     * Get role label dalam bahasa Indonesia
     */
    public function getRoleLabel()
    {
        return match($this->role) {
            'super_admin' => 'Super Admin',
            'admin_gudang' => 'Admin Gudang',
            'kasir' => 'Kasir',
            default => 'Tidak Diketahui'
        };
    }
}
