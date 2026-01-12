<?php

namespace App\Http\Api\v1\Controllers;

use App\Actions\RentalCategories\GetActiveRentalCategoriesWithCountOfItems;
use App\Actions\RentalItems\GetRecentlyCreatedItems;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class WelcomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(
        Request $request,
        GetActiveRentalCategoriesWithCountOfItems $getActiveCategoriesWithCountOfItems,
        GetRecentlyCreatedItems $getRencentlyCreatedItems
    ): JsonResponse {

        $recentItems = $getRencentlyCreatedItems->handle();
        $categories = $getActiveCategoriesWithCountOfItems->handle();
        // return JsonResponse($recentItems, $categories);

        // return Inertia::render('Welcome', compact('categories', 'recentItems'));
    }
}
