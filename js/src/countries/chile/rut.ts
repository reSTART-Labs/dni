import type { IdentityDocument } from '../../identity-document.ts';

/** Los RUT de personas jurídicas parten en 50.000.000 (convención del SII; los de personas naturales están bajo esa cifra). */
export const COMPANY_FROM = 50_000_000;

/** RUT/RUN chileno válido: cuerpo numérico y dígito verificador módulo 11 (0-9 o K). Solo se obtiene con parseRut(). */
export interface Rut {
  readonly body: number;
  readonly dv: string;
  /** «77778177-4»: para guardar y comparar. */
  readonly normalized: string;
  /** «77.778.177-4»: para mostrar. */
  readonly formatted: string;
  /** Persona jurídica según el rango del cuerpo (heurística del SII, no una consulta). */
  readonly isCompany: boolean;
}

const thousands = (digits: string) => digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

/** Dígito verificador módulo 11 del cuerpo numérico. */
export function checkDigit(body: string | number): string {
  const digits = String(body);
  let sum = 0;
  let factor = 2;
  for (let i = digits.length - 1; i >= 0; i--) {
    sum += Number(digits[i]) * factor;
    factor = factor === 7 ? 2 : factor + 1;
  }
  const remainder = 11 - (sum % 11);
  return remainder === 11 ? '0' : remainder === 10 ? 'K' : String(remainder);
}

/** Acepta puntos, comas, espacios y guion, con k minúscula; null si no es un RUT válido. */
export function parseRut(input: string): Rut | null {
  // Los ceros a la izquierda no cuentan («0012.345.678-5» es el 12.345.678-5).
  const clean = input.toUpperCase().replace(/[^0-9K]/g, '').replace(/^0+/, '');
  // Al menos un dígito más el verificador; la K solo puede ser el verificador.
  if (clean.length < 2 || clean.length > 9 || !/^\d+[0-9K]$/.test(clean)) return null;

  const digits = clean.slice(0, -1);
  const dv = clean.slice(-1);
  if (checkDigit(digits) !== dv) return null;

  const body = Number(digits);
  return Object.freeze({
    body,
    dv,
    normalized: `${body}-${dv}`,
    formatted: `${thousands(String(body))}-${dv}`,
    isCompany: body >= COMPANY_FROM,
  });
}

/** Solo dígitos y K (la K solo al final), hasta 9 caracteres: lo que queda de lo escrito. */
export function cleanRut(input: string): string {
  const raw = input.toUpperCase().replace(/[^0-9K]/g, '');
  return (raw.slice(0, -1).replace(/K/g, '') + raw.slice(-1)).slice(0, 9);
}

/** Formato mientras se escribe («77.778.177-4»), aunque esté incompleto o sea inválido. */
export function maskRut(input: string): string {
  const clean = cleanRut(input);
  if (clean.length < 2) return clean;
  return `${thousands(clean.slice(0, -1))}-${clean.slice(-1)}`;
}

/** Chile: RUT (empresas) y RUN (personas), con las mismas reglas. */
export const chile: IdentityDocument = Object.freeze({
  country: 'CL',
  name: 'RUT',
  isValid: (input: string) => parseRut(input) !== null,
  normalize: (input: string) => parseRut(input)?.normalized ?? null,
  format: (input: string) => parseRut(input)?.formatted ?? null,
  mask: maskRut,
});
