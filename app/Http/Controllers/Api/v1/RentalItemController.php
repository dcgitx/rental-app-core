<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\RentalItems\GetListingsByUser;
use App\Actions\RentalItems\GetReservedDatesForItem;
use App\Actions\RentalItems\StoreRentalItem;
use App\Http\Requests\StoreRentalItemRequest;
use App\Http\Resources\Api\v1\RentalItemCardResource;
use App\Http\Resources\Api\v1\RentalItemDetailResource;
use App\Models\RentalItem;
use App\Models\UserFavourite;
use Illuminate\Support\Facades\Auth;

class RentalItemController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = app(GetListingsByUser::class)->handle(Auth::id());

        return RentalItemCardResource::collection($items->paginate(12));
    }

    /**
     * Display the specified resource.
     */
    public function show(RentalItem $rentalItem, GetReservedDatesForItem $getReservedDatesForItem)
    {
        $user = auth('sanctum')->user();

        $favouriteId = $user
        ? UserFavourite::where('user_id', $user->id)
            ->where('rental_item_id', $rentalItem->id)
            ->value('id')
        : null;

        return response()->json([
            'rentalItem' => new RentalItemDetailResource($rentalItem),
            'unavailableDates' => $getReservedDatesForItem->handle($rentalItem->id),
            'favouriteId' => $favouriteId]);
    }

    public function store(StoreRentalItemRequest $request, StoreRentalItem $action)
    {
        $item_images = $request['item_images'];

        $action->handle($request->validated(), $item_images);

        return response()->noContent();
    }
}
