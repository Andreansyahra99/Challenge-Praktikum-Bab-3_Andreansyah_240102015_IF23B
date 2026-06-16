<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Manager = 'manager';
    case Staff = 'staff';
    case Customer = 'customer';

    public function level(): int
    {
        return match ($this) {
            self::Admin => 100,
            self::Manager => 80,
            self::Staff => 50,
            self::Customer => 10,
        };
    }

    public function canManageProducts(): bool
    {
        return in_array($this, [
            self::Admin,
            self::Manager,
            self::Staff,
        ]);
    }

    public function canManageUsers(): bool
    {
        return in_array($this, [
            self::Admin,
            self::Manager,
        ]);
    }
}
