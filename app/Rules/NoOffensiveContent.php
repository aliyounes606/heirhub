<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoOffensiveContent implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $badWords = ['كلمة_سيئة_1', 'كلمة_سيئة_2'];

        foreach ($badWords as $word) {
            if (stripos($value, $word) !== false) {
                $fail("الحقل :attribute يحتوي على كلمات غير لائقة، وهذا يخالف سياسة المنصة.");
                return;
            }
        }
    }
}
