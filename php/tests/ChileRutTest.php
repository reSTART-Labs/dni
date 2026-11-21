<?php

namespace Restart\Dni\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Restart\Dni\Countries\Chile\Rut;
use Restart\Dni\Dni;

/** Los mismos casos que el paquete de TypeScript: fixtures/cl.json. */
final class ChileRutTest extends TestCase
{
    private static function fixture(): array
    {
        return json_decode(file_get_contents(__DIR__.'/../../fixtures/cl.json'), true, flags: JSON_THROW_ON_ERROR);
    }

    public static function cases(): iterable
    {
        foreach (self::fixture()['cases'] as $case) {
            yield json_encode($case['input']) => [$case];
        }
    }

    public static function masks(): iterable
    {
        foreach (self::fixture()['masks'] as $case) {
            yield json_encode($case['input']) => [$case['input'], $case['mask']];
        }
    }

    #[DataProvider('cases')]
    public function test_shared_case(array $case): void
    {
        $cl = Dni::for('cl');

        $this->assertSame($case['valid'], $cl->isValid($case['input']));
        $this->assertSame($case['normalized'], $cl->normalize($case['input']));
        $this->assertSame($case['formatted'], $cl->format($case['input']));
        $this->assertSame($case['company'], Rut::parse($case['input'])?->isCompany());
    }

    #[DataProvider('masks')]
    public function test_mask(string $input, string $expected): void
    {
        $this->assertSame($expected, Rut::mask($input));
    }

    public function test_check_digit(): void
    {
        $this->assertSame('4', Rut::checkDigit('77778177'));
        $this->assertSame('K', Rut::checkDigit(10000013));
        $this->assertSame('0', Rut::checkDigit(10000004));
    }

    public function test_value_object(): void
    {
        $rut = Rut::parse('77.778.177-4');

        $this->assertSame(77778177, $rut->body);
        $this->assertSame('4', $rut->dv);
        $this->assertSame('77778177-4', (string) $rut);
        $this->assertTrue($rut->equals(Rut::parse('777781774')));
    }

    public function test_unknown_country(): void
    {
        $this->assertFalse(Dni::supports('AR'));
        $this->assertSame(['CL'], Dni::countries());

        $this->expectException(InvalidArgumentException::class);
        Dni::for('AR');
    }
}
