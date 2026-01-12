<?php

use Ably\AblyRest;
use App\Http\Controllers\Api\v1\AcceptRentalController;
use App\Http\Controllers\Api\v1\ActiveCountryController;
use App\Http\Controllers\Api\v1\ActiveLanguageController;
use App\Http\Controllers\Api\v1\Auth\GoogleAuthController;
use App\Http\Controllers\Api\v1\Auth\LoginController;
use App\Http\Controllers\Api\v1\Auth\OAuthExchangeController;
use App\Http\Controllers\Api\v1\Auth\PasswordResetController;
use App\Http\Controllers\Api\v1\Auth\RegisterController;
use App\Http\Controllers\Api\v1\CalculateRentalPricesController;
use App\Http\Controllers\Api\v1\CancelRentalController;
use App\Http\Controllers\Api\v1\ContactUsController;
use App\Http\Controllers\Api\v1\ConversationController;
use App\Http\Controllers\Api\v1\DeclineRentalController;
use App\Http\Controllers\Api\v1\FaqController;
use App\Http\Controllers\Api\v1\FavouritesController;
use App\Http\Controllers\Api\v1\GoogleAddressSearchController;
use App\Http\Controllers\Api\v1\ItemCategoryController;
use App\Http\Controllers\Api\v1\ItemConditionController;
use App\Http\Controllers\Api\v1\LocationController;
use App\Http\Controllers\Api\v1\MessageController;
use App\Http\Controllers\Api\v1\PasswordController;
use App\Http\Controllers\Api\v1\ProfileController;
use App\Http\Controllers\Api\v1\RecentItemsController;
use App\Http\Controllers\Api\v1\RentalController;
use App\Http\Controllers\Api\v1\RentalItemController;
use App\Http\Controllers\Api\v1\RequestRentalController;
use App\Http\Controllers\Api\v1\StripeConnectedAccountController;
use App\Http\Controllers\Api\v1\StripeIdentityController;
use App\Http\Controllers\Api\v1\TermsAndConditionsController;
use App\Http\Controllers\Api\v1\UnreadConversationController;
use App\Http\Controllers\Api\v1\UserAddressController;
use App\Http\Controllers\Api\v1\UserNotificationController;
use App\Http\Controllers\Webhooks\StripeWebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

// ------------------------------Stripe-----------------------------------------
Route::post('stripe/platform-webhook', [StripeWebhookController::class, 'handlePlatformWebhook']);
Route::post('stripe/connect-webhook', [StripeWebhookController::class, 'handleConnectWebhook']);

// ------------------------------Application-----------------------------------------

Route::prefix('v1')->group(function () {

    Route::get('/faqs', FaqController::class);
    Route::get('/get-location', LocationController::class);
    Route::get('/recent-items', RecentItemsController::class);
    Route::get('/item-categories', [ItemCategoryController::class, 'index']);
    Route::get('/item-conditions', ItemConditionController::class);
    Route::get('/active-countries', ActiveCountryController::class);
    Route::get('/terms', TermsAndConditionsController::class);
    Route::get('/active-languages', ActiveLanguageController::class);
    Route::post('/contact-us', ContactUsController::class);

    // password reset
    Route::post('/forgot-password', [PasswordResetController::class, 'send']);
    Route::post('/reset-password', [PasswordResetController::class, 'reset']);

    // Public rental Items
    Route::get('rental-item/{rentalItem}', [RentalItemController::class, 'show']);
    Route::post('calculate-rental-price', CalculateRentalPricesController::class);

    // login (token-based)
    Route::post('/login', LoginController::class);

    // register
    Route::post('/register', RegisterController::class);

    // google auth
    Route::middleware('web')->group(function () {
        Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect']);
        Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);
    });

    // token exchange
    Route::post('/auth/oauth/exchange', [OAuthExchangeController::class, 'exchange']);

    // Authenticated
    Route::middleware('auth:sanctum')->group(function () {

        // fetch authenticated user
        Route::get('/auth/me', function (Request $request) {
            return $request->user();
        });

        Route::post('/logout', function (Request $request) {
            $request->user()->tokens()->delete();

            return response()->json(['message' => 'Logged out']);
        });

        // update profile
        Route::patch('/profile/update', [ProfileController::class, 'update']);

        // change password
        Route::put('/profile/password', [PasswordController::class, 'update']);

        // stripe idendity
        Route::post('/stripe/identify', [StripeIdentityController::class, 'handleIdentity']);

        // stripe connected accounts
        Route::post('/stripe/connected-account/create', [StripeConnectedAccountController::class, 'create']);
        Route::post('/stripe/connected-account/show', [StripeConnectedAccountController::class, 'show']);

        // google address lookup
        Route::post('/address/suggestions', [GoogleAddressSearchController::class, 'getSuggestions']);
        Route::post('/address/place-details', [GoogleAddressSearchController::class, 'getPlaceDetails']);

        // Ably auth (SPA)
        Route::get('/ably/auth', function (Request $request) {
            try {
                $ably = new AblyRest([
                    'key' => config('broadcasting.connections.ably.key'),
                ]);

                return response()->json(
                    $ably->auth->createTokenRequest([
                        'clientId' => (string) $request->user()->id,
                    ])
                );
            } catch (\Throwable $e) {
                Log::error('Ably auth failed', [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);

                abort(500, 'Ably auth error');
            }
        });

        Route::post('/logout', function (Request $request) {
            $request->user()->tokens()->delete();

            return response()->noContent();
        });

        // conversations
        Route::get('/conversations', [ConversationController::class, 'index']);
        Route::get('/conversations/{conversation}', [ConversationController::class, 'show']);
        Route::post('/rentals/{rental}/conversations', [ConversationController::class, 'store']);

        // favourites
        Route::get('/favourites', [FavouritesController::class, 'index']);
        Route::post('/favourites/{rentalItem}', [FavouritesController::class, 'store']);
        Route::delete('/favourites/{favourite}', [FavouritesController::class, 'destroy']);

        // messages
        Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store']);

        // rentals
        Route::get('/rentals', [RentalController::class, 'index']);
        Route::get('/rentals/{rental}', [RentalController::class, 'show']);
        Route::post('/rentals/{rental}/accept', AcceptRentalController::class);
        Route::post('/rentals/{rental}/decline', DeclineRentalController::class);
        Route::post('/rentals/{rental}/cancel', CancelRentalController::class);

        // request rental
        Route::post('rental/request', RequestRentalController::class);

        // rental items
        Route::get('/rentalItems', [RentalItemController::class, 'index']);
        Route::post('/rental-item', [RentalItemController::class, 'store']);

        // unread
        Route::get('/has-unread', UnreadConversationController::class);
        Route::post('/conversations/{conversation}/mark-read', [ConversationController::class, 'markRead']);

        // user addresses
        Route::get('/addresses', [UserAddressController::class, 'index']);
        Route::post('/addresses', [UserAddressController::class, 'store']);

        // user notifications
        Route::get('/notifications', [UserNotificationController::class, 'index']);
        Route::post('/notifications/{notification}/mark-read', [UserNotificationController::class, 'markRead']);
    });
});
