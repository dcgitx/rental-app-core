<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\RentalItems\GetRecentItemsApi;
use App\Http\Resources\Api\v1\RentalItemCardResource;
use Illuminate\Http\Request;

class RecentItemsController
{
    public function __invoke(Request $request)
    {
        $items = app(GetRecentItemsApi::class)->handle($request);

        return RentalItemCardResource::collection($items);
    }
}
