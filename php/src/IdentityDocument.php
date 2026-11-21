<?php

namespace Restart\Dni;

/** Un documento de identidad de un país: lo que todo validador debe saber hacer. */
interface IdentityDocument
{
    /** Código ISO 3166-1 alfa-2 del país ("CL"). */
    public function country(): string;

    /** Nombre corto del documento ("RUT"). */
    public function name(): string;

    public function isValid(string $input): bool;

    /** Forma canónica para guardar y comparar, o null si no es válido. */
    public function normalize(string $input): ?string;

    /** Forma legible para mostrar, o null si no es válido. */
    public function format(string $input): ?string;
}
