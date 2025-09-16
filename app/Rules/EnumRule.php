<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class EnumRule implements Rule
{
    public function __construct(protected array $enumValues)
    {
    }

    public function passes($attribute, $value)
    {
        // Update will submit an enum, create will submit a string that is then cast to an enum
        return in_array($value->value ?? $value, $this->enumValues);
    }

    public function message()
    {
        return 'The selected :attribute is invalid.';
    }
}
