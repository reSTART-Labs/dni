import { chile } from './countries/chile/rut.ts';
import type { IdentityDocument } from './identity-document.ts';

export type { IdentityDocument } from './identity-document.ts';
export { checkDigit, cleanRut, COMPANY_FROM, maskRut, parseRut, chile, type Rut } from './countries/chile/rut.ts';

const documents = new Map<string, IdentityDocument>([['CL', chile]]);

/**
 * El validador de cada país.
 *
 *     dni('CL').normalize('77.778.177-4'); // "77778177-4"
 */
export function dni(country: string): IdentityDocument {
  const document = documents.get(country.toUpperCase());
  if (!document) throw new Error(`No hay documento de identidad para el país «${country}».`);
  return document;
}

export const supports = (country: string): boolean => documents.has(country.toUpperCase());

export const countries = (): string[] => [...documents.keys()];

/** Suma (o reemplaza) el documento de un país. */
export function register(document: IdentityDocument): void {
  documents.set(document.country.toUpperCase(), document);
}
