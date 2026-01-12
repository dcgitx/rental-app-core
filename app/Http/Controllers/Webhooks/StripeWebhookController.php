<?php

namespace App\Http\Controllers\Webhooks;

use App\Actions\Rentals\StoreRental;
use App\Actions\Stripe\Payments\In\StoreInboundPayment;
use App\Actions\Stripe\Webhooks\ProcessIdentityWebhook;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Stripe\Event;
use Stripe\Webhook;

class StripeWebhookController
{
    public function __construct(
        public StoreRental $storeRental,
        public StoreInboundPayment $storeInboundPayment,
        public ProcessIdentityWebhook $processIdentityWebhook,
    ) {}

    public function handlePlatformWebhook(Request $request): Response|JsonResponse
    {
        $event = $this->validateRequest(
            $request,
            config('services.stripe.platform_webhook_secret')
        );

        if (! $event instanceof Event) {
            return $event;
        }

        switch ($event->type) {
            case 'payment_intent.amount_capturable_updated':
                $intent = $event->data->object;

                $metadata = $intent->metadata->toArray();
                $metadataEnv = $metadata['env'] ?? null;

                if ($metadataEnv !== config('app.env')) {
                    Log::info('Ignoring PaymentIntent due to env mismatch', [
                        'payment_intent' => $intent->id,
                        'metadata_env' => $metadataEnv,
                        'app_env' => config('app.env'),
                    ]);
                    break;
                }

                $payment = $this->storeInboundPayment->handle($intent);

                $this->storeRental->handle($payment, $metadata);
                break;

            case str_starts_with($event->type, 'identity'):
                $this->processIdentityWebhook->handle($event->data->object);
                break;

            default:
                Log::debug('Unhandled Stripe Event:', ['event' => $event->type]);
                break;
        }

        return response()->json(['message' => 'Webhook received'], Response::HTTP_OK);
    }

    public function handleConnectWebhook(Request $request): Response|JsonResponse
    {
        $event = $this->validateRequest($request, config('services.stripe.connect_webhook_secret'));

        if (! $event instanceof Event) {
            return $event;
        }

        switch ($event->type) {

            case str_starts_with($event->type, 'account'):
                Log::info('accounts webhook received');
                $account = $event->data->object;

                $user = User::where('stripe_account_id', $account->id)->first();
                if (! $user) {
                    break;
                }

                if ($account->charges_enabled && $account->payouts_enabled) {
                    // Account verified and active
                    $user->update(['can_list' => true]);

                    Log::info('Stripe account verified and active', [
                        'account_id' => $account->id,
                        'user_id' => $user->id,
                    ]);
                } else {
                    // Account disabled or under review
                    if ($user->can_list) {
                        $user->update(['can_list' => false]);
                    }

                    Log::warning('Stripe account disabled or restricted', [
                        'account_id' => $account->id,
                        'user_id' => $user->id,
                        'charges_enabled' => $account->charges_enabled,
                        'payouts_enabled' => $account->payouts_enabled,
                    ]);
                }
                break;
            default:
                Log::debug('Unhandled Stripe Event:', ['event' => $event->type]);
                break;
        }

        return response()->json(['message' => 'Connect Webhook received'], Response::HTTP_OK);
    }

    private function validateRequest(Request $request, string $endpointSecret): Event|JsonResponse
    {
        try {
            return Webhook::constructEvent(
                $request->getContent(),
                $request->header('Stripe-Signature'),
                $endpointSecret
            );
        } catch (\UnexpectedValueException $e) {
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }
    }
}
