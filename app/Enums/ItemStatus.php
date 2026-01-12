<?php

namespace App\Enums;

enum ItemStatus: string
{
    case PENDING_REVIEW = 'Pending Review';
    case PENDING_ADMIN_REVIEW = 'Pending Admin Review';
    case ITEM_REJECTED = 'Item Rejected';
    case ACTIVE = 'Active';
    case ON_RENTAL = 'On Rental';
    case INACTIVE = 'Inactive';
}
