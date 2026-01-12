<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\v1\RentalResource;
use App\Models\Rental;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{
    public function index(): ResourceCollection
    {
        $userId = Auth::id();

        $rentals = Rental::with('rentalItem')->where(function ($q) use ($userId) {
            $q->where('requestor_id', $userId)
                ->orWhere('item_owner_id', $userId);
        })->get();

        return RentalResource::collection($rentals);
    }

    public function show(Rental $rental): JsonResponse
    {
        foreach (
            UserNotification::where('rental_id', $rental->id)
                ->where('is_read', false)->get() as $notification
        ) {
            $notification->update(['is_read' => true]);
        }

        $rental = $rental->load(['rentalItem', 'transactions']);

        return response()->json($rental);
    }
}
