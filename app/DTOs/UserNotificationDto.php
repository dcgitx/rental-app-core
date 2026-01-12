<?php

namespace App\DTOs;

class UserNotificationDto
{
    public function __construct(

        public int $userId,

        public string $title,

        public ?int $rentalId = null,

        public ?string $description = null,

        public ?string $redirectUrl = null,

    ) {}
}
