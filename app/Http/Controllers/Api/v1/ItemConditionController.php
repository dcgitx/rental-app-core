<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\ItemConditions\GetActiveItemConditions;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\v1\ItemConditionResource;

class ItemConditionController extends Controller
{
    public function __invoke()
    {
        $itemConditions = (new GetActiveItemConditions)->handle();

        return ItemConditionResource::collection($itemConditions);
    }
}
