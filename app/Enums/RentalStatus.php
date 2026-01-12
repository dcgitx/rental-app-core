<?php

namespace App\Enums;

enum RentalStatus: string
{
    case PENDING = 'pending';
    case BOOKED = 'booked';
    case DECLINED = 'declined';
    case STARTED = 'started';
    case COMPLETED = 'completed';
    case EXPIRED = 'expired';
    case LISTER_CANCELLED = 'lister cancelled';
    case RENTER_CANCELLED = 'renter cancelled';
    case REFUNDED = 'refunded';

    public function canMessage(): bool
    {
        return match ($this) {
            self::PENDING,
            self::BOOKED,
            self::STARTED => true,

            self::COMPLETED,
            self::DECLINED,
            self::EXPIRED,
            self::LISTER_CANCELLED,
            self::RENTER_CANCELLED,
            self::REFUNDED => false,
        };
    }

    public static function isMessagable(): array
    {
        return collect(self::cases())
            ->filter(fn($status) => $status->canMessage())
            ->map(fn($status) => $status->value)
            ->all();
    }
}
