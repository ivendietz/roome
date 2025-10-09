<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class IsMasterPassword implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $masterPassword = config('app.master_admin_password');
        if ($value !== $masterPassword) {
            $fail('Das eingegebene Passwort ist falsch. Bitte versuchen Sie es erneut.');
        }
    }
}
