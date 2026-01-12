<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Users\UserAddresses\StoreUserAddress;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserAddressRequest;
use App\Http\Resources\Api\v1\UserAddressResource;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class UserAddressController extends Controller
{
    public function index()
    {
        $addresses = UserAddress::where('user_id', Auth::id())
            ->withCount('rentalItems')
            ->withTrashed()
            ->orderBy('created_at', 'desc')->get();

        return UserAddressResource::collection($addresses);
    }

    public function store(Request $request, StoreUserAddressRequest $requestValidated, StoreUserAddress $storeUserAddress): Response
    {
        $storeUserAddress->handle($request, $requestValidated->validated(), Auth::id());

        $redirect = session()->pull('redirect_after_address', '/');

        return response()->noContent();

    }
}
