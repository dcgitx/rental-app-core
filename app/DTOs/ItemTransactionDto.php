<?php

namespace App\DTOs;

use App\Enums\ItemStatus;
use App\Enums\ItemTransactionType;

class ItemTransactionDto
{
    public function __construct(
        public int $rentalItemId,

        public ItemTransactionType $type,

        public ?ItemStatus $fromStatus = null,

        public ?ItemStatus $toStatus = null,

        public ?string $comment = null,

        public ?int $userId = null,

        public ?string $user = null,

    ) {}
}
