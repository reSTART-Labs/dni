/** Un documento de identidad de un país: lo que todo validador debe saber hacer. */
export interface IdentityDocument {
  /** Código ISO 3166-1 alfa-2 del país ("CL"). */
  readonly country: string;
  /** Nombre corto del documento ("RUT"). */
  readonly name: string;
  isValid(input: string): boolean;
  /** Forma canónica para guardar y comparar, o null si no es válido. */
  normalize(input: string): string | null;
  /** Forma legible para mostrar, o null si no es válido. */
  format(input: string): string | null;
  /** Formato mientras se escribe, aunque el valor esté incompleto. */
  mask(input: string): string;
}
