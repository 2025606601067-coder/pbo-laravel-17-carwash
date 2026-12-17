<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case PETUGAS = 'petugas';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Administrator Studio',
            self::PETUGAS => 'Petugas Detailing & Bay',
        };
    }
}