<?php

namespace Restart\Dni\Countries\Chile;

use Restart\Dni\IdentityDocument;

/** Chile: RUT (empresas) y RUN (personas), con las mismas reglas. */
final class RutDocument implements IdentityDocument
{
    public function country(): string
    {
        return 'CL';
    }

    public function name(): string
    {
        return 'RUT';
    }

    public function isValid(string $input): bool
    {
        return Rut::parse($input) !== null;
    }

    public function normalize(string $input): ?string
    {
        return Rut::parse($input)?->normalized();
    }

    public function format(string $input): ?string
    {
        return Rut::parse($input)?->formatted();
    }

    public function parse(string $input): ?Rut
    {
        return Rut::parse($input);
    }
}
