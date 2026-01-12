<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Users\UserFavourites\StoreUserFavourite;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\v1\FavouriteResource;
use App\Models\RentalItem;
use App\Models\UserFavourite;
use Illuminate\Support\Facades\Auth;

class FavouritesController extends Controller
{
    public function index()
    {
        $favourites = UserFavourite::with('rentalItem')
            ->where('user_id', Auth::id())
            ->get();

        return FavouriteResource::collection($favourites);
    }

    public function store(RentalItem $rentalItem)
    {
        $favourite = app(StoreUserFavourite::class)->handle(Auth::user(), $rentalItem);

        return response()->json($favourite->id);
    }

    public function destroy(UserFavourite $favourite)
    {
        abort_unless($favourite->user_id === Auth::id(), 403);

        $favourite->delete();

        return response()->noContent();
    }
}
