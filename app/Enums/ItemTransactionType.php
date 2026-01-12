<?php

namespace App\Enums;

enum ItemTransactionType: string
{
    case ADMIN_APPROVAL_REQUIRED = 'Admin approval Required';
    case ITEM_CREATED = 'Item Created';
    case ITEM_ADMIN_APPROVED = 'Item Admin Approved';
    case ITEM_ADMIN_REJECTED = 'Item Admin Rejected';
    case ITEM_AUTO_APPROVED = 'Item Auto Approved';
    case ITEM_AUTO_REJECTED = 'Item Auto Rejected';
    case ITEM_STATUS_CHANGED = 'Item Status Changed';
    case RENTAL_REQUESTED = 'Rental Requested';
    case RENTAL_REQUEST_REJECTED = 'Rental Request Rejected';
}
