<?php

namespace App\Rules;

use App\Models\discountCodes;
use Illuminate\Contracts\Validation\Rule;

class ValidPromoCode implements Rule
{
    public function passes($attribute, $value)
    {
        if ($value === null || trim((string) $value) === '') {
            return true;
        }

        return discountCodes::findUsable($value) !== null;
    }

    public function message()
    {
        return __('checkout.invalid_promo');
    }
}
