<?php

namespace App\DTOs;

use App\Enums\RentalStatus;
use App\Enums\RentalTransactionType;

class RentalTransactionDto
{
    public function __construct(
        public int $rentalId,
        public int $rentalItemId,
        public RentalTransactionType $transactionType,

        public ?int $userId = null,
        public ?string $user = null,

        public ?string $comment = null,
        public ?RentalStatus $fromStatus = null,
        public ?RentalStatus $toStatus = null,
    ) {}
}
