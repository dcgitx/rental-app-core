<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Countries\GetActiveCountries;
use App\Http\Resources\Api\v1\ActiveCountryResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ActiveCountryController
{
    public function __invoke(): JsonResource
    {
        $activeCountries = app(GetActiveCountries::class)->handle();

        return ActiveCountryResource::collection($activeCountries);
    }
}
