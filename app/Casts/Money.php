<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

/**
 * Cast the given value.
 *
 * @implements CastsAttributes<float|int, float|int>
 */
class Money implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): int|float
    {
        return is_numeric($value) ? $value / 100 : 0.0;
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): int|float
    {
        return (int) round(((float) $value) * 100);
        // return intval(str_replace(',', '', number_format((float) $value * 100)));
    }
}
