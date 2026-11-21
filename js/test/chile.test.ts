import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { describe, it } from 'node:test';
import { checkDigit, countries, dni, maskRut, parseRut, supports } from '../src/index.ts';

/** Los mismos casos que el paquete de PHP: fixtures/cl.json. */
const fixture = JSON.parse(readFileSync(new URL('../../fixtures/cl.json', import.meta.url), 'utf8')) as {
  cases: { input: string; valid: boolean; normalized: string | null; formatted: string | null; company: boolean | null }[];
  masks: { input: string; mask: string }[];
};

describe('Chile (RUT)', () => {
  for (const c of fixture.cases) {
    it(`caso ${JSON.stringify(c.input)}`, () => {
      const cl = dni('cl');
      assert.equal(cl.isValid(c.input), c.valid);
      assert.equal(cl.normalize(c.input), c.normalized);
      assert.equal(cl.format(c.input), c.formatted);
      assert.equal(parseRut(c.input)?.isCompany ?? null, c.company);
    });
  }

  for (const m of fixture.masks) {
    it(`máscara ${JSON.stringify(m.input)}`, () => assert.equal(maskRut(m.input), m.mask));
  }

  it('dígito verificador', () => {
    assert.equal(checkDigit('77778177'), '4');
    assert.equal(checkDigit(10000013), 'K');
    assert.equal(checkDigit(10000004), '0');
  });

  it('países', () => {
    assert.deepEqual(countries(), ['CL']);
    assert.equal(supports('AR'), false);
    assert.throws(() => dni('AR'));
  });
});
