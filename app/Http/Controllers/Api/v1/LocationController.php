<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Utils\GetIpInfo;
use App\Http\Resources\Api\v1\LocationResource;
use Illuminate\Http\Request;

class LocationController
{
    public function __invoke(Request $request)
    {
        $ipInfo = app(GetIpInfo::class)->handle($request);

        return new LocationResource($ipInfo);

        /* return response()->json([
             'lat' => $ipInfo['latitude'] ?? null,
             'lng' => $ipInfo['longitude'] ?? null,
             'source' => 'ip',
         ]);*/
    }
}
