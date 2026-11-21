<?php

namespace Restart\Dni\Countries\Chile;

use Stringable;

/**
 * RUT/RUN chileno: cuerpo numérico y dígito verificador módulo 11 (0-9 o K).
 * Inmutable; solo se construye con parse(), así que siempre es válido.
 */
final class Rut implements Stringable
{
    /** Los RUT de personas jurídicas parten en 50.000.000 (convención del SII; los de personas naturales están bajo esa cifra). */
    public const COMPANY_FROM = 50_000_000;

    private function __construct(public readonly int $body, public readonly string $dv) {}

    /** Acepta puntos, comas, espacios y guion, con k minúscula; null si no es un RUT válido. */
    public static function parse(string $input): ?self
    {
        // Los ceros a la izquierda no cuentan («0012.345.678-5» es el 12.345.678-5).
        $clean = ltrim(strtoupper((string) preg_replace('/[^0-9Kk]/', '', $input)), '0');

        // Al menos un dígito más el verificador; la K solo puede ser el verificador.
        if (strlen($clean) < 2 || strlen($clean) > 9 || ! preg_match('/^\d+[0-9K]$/', $clean)) {
            return null;
        }

        $body = substr($clean, 0, -1);
        $dv = substr($clean, -1);
        if (self::checkDigit($body) !== $dv) {
            return null;
        }

        return new self((int) $body, $dv);
    }

    /** Dígito verificador módulo 11 del cuerpo numérico. */
    public static function checkDigit(string|int $body): string
    {
        $sum = 0;
        $factor = 2;
        foreach (array_reverse(str_split((string) $body)) as $digit) {
            $sum += (int) $digit * $factor;
            $factor = $factor === 7 ? 2 : $factor + 1;
        }

        return match ($remainder = 11 - ($sum % 11)) {
            11 => '0',
            10 => 'K',
            default => (string) $remainder,
        };
    }

    /**
     * Formato mientras se escribe («77.778.177-4»), aunque esté incompleto o sea inválido: solo dígitos y K
     * (la K solo al final), hasta 9 caracteres.
     */
    public static function mask(string $input): string
    {
        $raw = strtoupper((string) preg_replace('/[^0-9Kk]/', '', $input));
        $clean = substr(str_replace('K', '', substr($raw, 0, -1)).substr($raw, -1), 0, 9);
        if (strlen($clean) < 2) {
            return $clean;
        }

        $body = (string) preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', substr($clean, 0, -1));

        return $body.'-'.substr($clean, -1);
    }

    /** Sin puntos, con guion y K mayúscula: «77778177-4». Para guardar y comparar. */
    public function normalized(): string
    {
        return $this->body.'-'.$this->dv;
    }

    /** Con puntos de miles: «77.778.177-4». Para mostrar. */
    public function formatted(): string
    {
        return number_format($this->body, 0, ',', '.').'-'.$this->dv;
    }

    /** Persona jurídica según el rango del cuerpo (heurística del SII, no una consulta). */
    public function isCompany(): bool
    {
        return $this->body >= self::COMPANY_FROM;
    }

    public function equals(self $other): bool
    {
        return $this->body === $other->body;
    }

    public function __toString(): string
    {
        return $this->normalized();
    }
}
