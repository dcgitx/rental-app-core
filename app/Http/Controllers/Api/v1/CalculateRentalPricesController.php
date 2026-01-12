<?php

namespace App\Http\Controllers\Api\v1;

use App\Actions\Rentals\GetRentalPrices;
use App\Actions\Utils\GetIpInfo;
use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CalculateRentalPricesController extends Controller
{
    public function __invoke(Request $request, GetIpInfo $getIpInfo)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:rental_items,id'],
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'after_or_equal:from_date'],
            'discount_code' => ['nullable', 'string'],
        ]);

        $ipInfo = $getIpInfo->handle($request);

        $vatRate = Country::where('iso_2_name', $ipInfo['country'])
            ->where('is_active', true)
            ->first()->vat_rate;

        $prices = app(GetRentalPrices::class)->handle($validated, $vatRate);

        return response()->json($prices);
    }
}
