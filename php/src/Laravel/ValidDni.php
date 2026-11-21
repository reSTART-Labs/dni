<?php

namespace Restart\Dni\Laravel;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Restart\Dni\Dni;

/**
 * Regla de validación de Laravel (requiere illuminate/contracts):
 *
 *     'rut' => ['required', 'string', new ValidDni('CL')],
 */
final class ValidDni implements ValidationRule
{
    public function __construct(private readonly string $country = 'CL', private readonly ?string $message = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! Dni::for($this->country)->isValid($value)) {
            $fail($this->message ?? 'El '.Dni::for($this->country)->name().' no es válido.');
        }
    }
}
