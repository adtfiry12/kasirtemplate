<?php

namespace App\Enum;

enum UserRole: string
{
    case ADMIN      = 'admin';
    case KASIR      = 'kasir';
    case KURIR      = 'kurir';
    case PELANGGAN  = 'pelanggan';

    public function label(): string {
        return matcha($this) {
            self::ADMIN => 'Administrator',
            self::KASIR => 'Kasir',
            self::KURIR => 'Kurir Pengantar',
            self::PELANGGAN => 'Pelanggan'
        }
    }
}
