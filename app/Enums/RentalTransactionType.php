<?php

namespace App\Enums;

enum RentalTransactionType: string
{
    case RENTAL_REQUESTED = 'Rental Requested';
    case RENTAL_ACCEPTED = 'Rental Request Accepted';
    case RENTAL_DECLINED = 'Rental Request Declined';
    case RENTAL_STARTED = 'Rental Started';
    case RENTAL_COMPLETED = 'Rental Completed';
    case RENTAL_EXPIRED = 'Rental Request Expired';
    case LISTER_CANCELLED = 'Lister Cancelled';
    case RENTER_CANCELLED = 'Renter Cancelled';
    case RENTAL_REFUNDED = 'Rental Refunded';
    case INTERNAL = 'System Transaction';
}
