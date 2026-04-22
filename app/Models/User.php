<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Always eager load role untuk performa di laptop kentang
     * Menghindari N+1 query problem
     *
     * @var array<int, string>
     */
    protected $with = ['role'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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

    // Relasi ke Role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Helper untuk pengecekan role (optimized untuk laptop kentang)
    public function isAdmin(): bool
    {
        // Cache role_id check untuk menghindari query berulang
        if (!$this->role_id)
            return false;
        return $this->role && $this->role->name === 'Administrator';
    }

    public function isStaffProduksi(): bool
    {
        if (!$this->role_id)
            return false;
        return $this->role && $this->role->name === 'Staff Produksi';
    }

    public function isKasir(): bool
    {
        if (!$this->role_id)
            return false;
        return $this->role && $this->role->name === 'Kasir';
    }
}
