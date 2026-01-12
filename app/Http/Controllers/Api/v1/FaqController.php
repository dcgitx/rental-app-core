<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\v1\FaqResource;
use App\Models\Faq;

class FaqController extends Controller
{
    public function __invoke()
    {
        $faqs = Faq::where('is_active', true)->orderBy('sequence')->get();

        return FaqResource::collection($faqs);
    }
}
