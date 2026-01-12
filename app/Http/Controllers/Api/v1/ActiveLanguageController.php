<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Users\UserLanguages\GetActiveUserLanguages;
use App\Http\Resources\Api\v1\ActiveLanguageResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ActiveLanguageController
{
    public function __invoke(): JsonResource
    {
        $languages = app(GetActiveUserLanguages::class)->handle();

        return ActiveLanguageResource::collection($languages);
    }
}
