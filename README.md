# dni

Documentos de identidad por país —validar, normalizar y formatear— para PHP y TypeScript, con las mismas reglas en ambos.
Hoy: **Chile (RUT/RUN)**. Sumar un país es implementar `IdentityDocument` y registrarlo.

```
fixtures/   casos compartidos (entrada → válido, normalizado, formateado, empresa); los usan los tests de ambos lenguajes
php/        restart-labs/dni      (Composer, PHP ≥ 8.2, sin dependencias)
js/         @restart-labs/dni     (npm en GitHub Packages, ESM + tipos, sin dependencias)
```

## Reglas del RUT

- Acepta puntos, comas, espacios, guion y `k` minúscula; los ceros a la izquierda no cuentan.
- Cuerpo de 1 a 8 dígitos y dígito verificador módulo 11 (`0`-`9` o `K`); la K solo puede ser el verificador; `0-0` no es un RUT.
- **Normalizado** (para guardar y comparar): `77778177-4`. **Formateado** (para mostrar): `77.778.177-4`.
- **Máscara** (mientras se escribe): formatea lo que haya, aunque esté incompleto.
- `isCompany`: cuerpo ≥ 50.000.000 (convención del SII para personas jurídicas). Es una heurística, no una consulta al SII.

Validar el dígito verificador dice que el RUT está **bien escrito**; si la empresa existe o está activa lo dice el SII.

## PHP

```bash
composer config repositories.dni vcs https://github.com/reSTART-Labs/dni.git
composer require restart-labs/dni
```

```php
use Restart\Dni\Dni;
use Restart\Dni\Countries\Chile\Rut;

Dni::for('CL')->isValid('77.778.177-4');   // true
Dni::for('CL')->normalize('77.778.177-4'); // "77778177-4"
Dni::for('CL')->format('777781774');       // "77.778.177-4"
Rut::checkDigit('77778177');               // "4"
Rut::mask('7777817');                      // "777.781-7"
Rut::parse('77.778.177-4')?->isCompany();  // true

// Laravel (requiere illuminate/contracts)
'rut' => ['required', 'string', new \Restart\Dni\Laravel\ValidDni('CL')],
```

En un deploy, Composer necesita un token de GitHub con lectura del repo: `COMPOSER_AUTH={"github-oauth":{"github.com":"<token>"}}`.

## TypeScript

```bash
# .npmrc del proyecto
@restart-labs:registry=https://npm.pkg.github.com
//npm.pkg.github.com/:_authToken=${NPM_TOKEN}

npm install @restart-labs/dni
```

```ts
import { dni, maskRut, parseRut, checkDigit } from '@restart-labs/dni';

dni('CL').normalize('77.778.177-4'); // "77778177-4"
dni('CL').mask('7777817');           // "777.781-7" (para un input con máscara)
parseRut('77.778.177-4')?.isCompany; // true
```

`NPM_TOKEN`: token de GitHub con `read:packages`.

## Desarrollo

```bash
docker run --rm -v "$PWD":/app -w /app composer:2 sh -c 'composer install && vendor/bin/phpunit'
cd js && npm install && npm test && npm run typecheck
```

Un caso nuevo va en `fixtures/<país>.json` y lo prueban los dos lenguajes. Para publicar: etiqueta `vX.Y.Z`
(Composer la lee del repo; la acción `Publish npm` publica el paquete de npm con esa versión).
