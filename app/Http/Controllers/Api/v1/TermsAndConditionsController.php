<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\TermsAndConditions;

class TermsAndConditionsController extends Controller
{
    public function __invoke()
    {
        $terms = TermsAndConditions::where('is_active', true)->first();

        return response()->json([
            'path' => $terms?->path,
        ]);
    }
}
