<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ValidateVatNumber implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string = null): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (blank($value) || ! app()->environment('production')) {
            return;
        }

        try {
            $response = Http::timeout(5)
                ->connectTimeout(3)
                ->get('https://vat.abstractapi.com/v1/validate', [
                    'api_key' => config('services.abstract_api.validate_vat_key'),
                    'vat_number' => $value,
                ]);

            if ($response->status() === 400) {
                Log::info('Invalid VAT number '.$value, ['status' => $response->status(), 'body' => $response->body()]);

                $message = 'Invalid VAT number.';

                $fail($message);

                return;
            }

            if (! $response->ok()) {
                Log::info('VAT service failed for '.$value, ['status' => $response->status(), 'body' => $response->body()]);

                $fail('Unable to reach the VAT validation service. You can add your VAT number in your profile later.');

                return;
            }

            return;
        } catch (\Throwable $e) {
            Log::warning('VAT validation error for: '.$value.' '.$e->getMessage());
            $fail('Unable to reach the VAT validation service. You can add your VAT number in your profile later.');
        }
    }
}
