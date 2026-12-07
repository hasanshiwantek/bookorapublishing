<?php

namespace App\Rules;

use App\Models\CompanySetting;
use Illuminate\Contracts\Validation\Rule;

class InvoiceNextNumber implements Rule
{
    public function passes($attribute, $value)
    {
        $company = CompanySetting::first();

        if (!$company) {
            return true;
        }

        return (int) $value > (int) $company->invoice_next_number;
    }

    public function message()
    {
        $company = CompanySetting::first();

        return 'The next invoice number must be higher than ' .
            ($company->invoice_next_number ?? 0) . '.';
    }
}