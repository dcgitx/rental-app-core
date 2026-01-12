<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\RentalCategories\GetActiveRentalCategoriesWithCountOfItems;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\v1\ItemCategoryResource;

class ItemCategoryController extends Controller
{
    public function index()
    {
        return ItemCategoryResource::collection((new GetActiveRentalCategoriesWithCountOfItems)->handle());
    }
}
