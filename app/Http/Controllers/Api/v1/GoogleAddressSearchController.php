<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleAddressSearchController extends Controller
{
    public function getSuggestions(Request $request): JsonResponse
    {
        $query = $request->input('query');
        $countries = $request->input('countries');

        if (! $query) {
            return response()->json(['error' => 'Query is required'], 400);
        }

        $apiKey = config('services.google.api_key');

        $url = 'https://places.googleapis.com/v1/places:autocomplete';

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'X-Goog-Api-Key' => $apiKey,
                'X-Goog-FieldMask' => 'suggestions.placePrediction.placeId,suggestions.placePrediction.text.text',
            ])->post($url, [
                'input' => $query,
                'includedRegionCodes' => $countries,
            ]);

            $responseData = $response->json();

            // Check if the API call was successful and contains suggestions
            if ($response->successful() && isset($responseData['suggestions'])) {
                $predictions = collect($responseData['suggestions'])->map(function ($suggestion) {
                    $placeId = $suggestion['placePrediction']['placeId'] ?? null;
                    $description = $suggestion['placePrediction']['text']['text'] ?? '';

                    return [
                        'place_id' => $placeId,
                        'description' => $description,
                    ];
                })->filter(function ($item) {
                    return ! empty($item['place_id']) && ! empty($item['description']);
                })->values();

                return response()->json(['predictions' => $predictions]);
            } else {
                // Log the full response data for debugging if not successful or no suggestions
                Log::error('Google Places Autocomplete (New) API call failed or returned no suggestions.', [
                    'status' => $response->status(),
                    'response' => $responseData,
                ]);

                return response()->json(['error' => 'Failed to fetch suggestions from Google Places API.'], $response->status());
            }
        } catch (\Exception $e) {
            Log::error('Exception during Google Places Autocomplete (New) API call: '.$e->getMessage(), [
                'exception' => $e,
                'query' => $query,
            ]);

            return response()->json(['error' => 'An internal server error occurred.'], 500);
        }
    }

    public function getPlaceDetails(Request $request)
    {
        $placeId = $request->input('place_id');

        if (! $placeId) {
            return response()->json(['error' => 'place_id is required'], 400);
        }

        $apiKey = config('services.google.api_key');

        $url = "https://places.googleapis.com/v1/places/{$placeId}";

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'X-Goog-Api-Key' => $apiKey,
                'X-Goog-FieldMask' => 'id,displayName,formattedAddress,addressComponents,location',
            ])->get($url);

            return response()->json($response->json());
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Failed to fetch place details',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
