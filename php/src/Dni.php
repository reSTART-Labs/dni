<?php

namespace Restart\Dni;

use InvalidArgumentException;
use Restart\Dni\Countries\Chile\RutDocument;

/**
 * Punto de entrada: el validador de cada país.
 *
 *     Dni::for('CL')->normalize('77.778.177-4'); // "77778177-4"
 */
final class Dni
{
    /** @var array<string, class-string<IdentityDocument>> */
    private static array $documents = [
        'CL' => RutDocument::class,
    ];

    /** @var array<string, IdentityDocument> */
    private static array $instances = [];

    public static function for(string $country): IdentityDocument
    {
        $code = strtoupper($country);
        $class = self::$documents[$code] ?? throw new InvalidArgumentException("No hay documento de identidad para el país «{$country}».");

        return self::$instances[$code] ??= new $class;
    }

    public static function supports(string $country): bool
    {
        return isset(self::$documents[strtoupper($country)]);
    }

    /** @return list<string> */
    public static function countries(): array
    {
        return array_keys(self::$documents);
    }

    /** Suma (o reemplaza) el documento de un país. */
    public static function register(string $country, string $class): void
    {
        if (! is_subclass_of($class, IdentityDocument::class)) {
            throw new InvalidArgumentException("{$class} debe implementar ".IdentityDocument::class.'.');
        }
        $code = strtoupper($country);
        self::$documents[$code] = $class;
        unset(self::$instances[$code]);
    }
}
