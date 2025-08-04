<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable {
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'last_login_at',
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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at'     => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    /**
     * Get the sales created by this user.
     */
    public function sales() {
        return $this->hasMany(Sale::class);
    }

    /**
     * Get the inventory transactions created by this user.
     */
    public function inventoryTransactions() {
        return $this->hasMany(InventoryTransaction::class);
    }

    /**
     * Get the cash registers opened by this user.
     */
    public function openedCashRegisters() {
        return $this->hasMany(CashRegister::class, 'opened_by');
    }

    /**
     * Get the cash registers closed by this user.
     */
    public function closedCashRegisters() {
        return $this->hasMany(CashRegister::class, 'closed_by');
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $role): bool {
        return $this->role === $role;
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool {
        return $this->hasRole('admin');
    }

    /**
     * Check if user is manager.
     */
    public function isManager(): bool {
        return $this->hasRole('manager');
    }

    /**
     * Check if user is cashier.
     */
    public function isCashier(): bool {
        return $this->hasRole('cashier');
    }
}
