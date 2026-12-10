<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SimpleSoftwareIO\QrCode\DataTypes\Geo;

class GeoTest extends TestCase
{
    private function geo(array $arguments): string
    {
        $geo = new Geo();
        $geo->create($arguments);

        return (string) $geo;
    }

    public function test_it_generates_the_proper_format_for_a_geo_coordinate()
    {
        $this->assertSame('geo:10.254,-30.254', $this->geo([10.254, -30.254]));
    }

    public static function coordinates(): array
    {
        return [
            'integers' => [52, 0, 'geo:52,0'],
            'float without decimals' => [52.0, -1.0, 'geo:52,-1'],
            'small float' => [51.4779, -0.00001, 'geo:51.4779,-0.00001'],
            'very small float' => [1.0E-10, -2.5E-7, 'geo:0.0000000001,-0.00000025'],
            // 14 significant digits, as PHP wrote them before: the codes that read stay the same.
            'precision of PHP' => [37.82221412345678, -122.481769, 'geo:37.822214123457,-122.481769'],
            'float noise' => [0.1 + 0.2, 48 + 51 / 60 + 24 / 3600, 'geo:0.3,48.856666666667'],
            'negative zero' => [-0.0, 0.0, 'geo:0,0'],
            'limits' => [-90, 180, 'geo:-90,180'],
            'numeric strings' => [' +52.5 ', '-1e-5', 'geo:52.5,-0.00001'],
            'decimal strings are kept' => [' 48.85661400 ', '-0.00001000', 'geo:48.85661400,-0.00001000'],
            'stringable objects' => [self::stringable('48.8566'), self::stringable('2.3522'), 'geo:48.8566,2.3522'],
        ];
    }

    private static function stringable(string $value): Stringable
    {
        return new class($value) implements Stringable
        {
            public function __construct(private string $value)
            {
            }

            public function __toString(): string
            {
                return $this->value;
            }
        };
    }

    #[DataProvider('coordinates')]
    public function test_coordinates_are_written_in_decimal_notation($latitude, $longitude, string $expected)
    {
        $this->assertSame($expected, $this->geo([$latitude, $longitude]));
    }

    public static function invalidArguments(): array
    {
        return [
            'no argument' => [[], 'geo() takes a latitude and a longitude.'],
            'no longitude' => [[52], 'geo() takes a latitude and a longitude.'],
            'null latitude' => [[null, 0], 'geo() takes a latitude and a longitude.'],
            'text' => [['north', 0], "The latitude must be a number. 'north' is not valid."],
            'boolean' => [[0, true], 'The longitude must be a number. true is not valid.'],
            'empty string' => [['', 0], "The latitude must be a number. '' is not valid."],
            'NAN' => [[NAN, 0], 'The latitude must be a finite number. NAN is not valid.'],
            'INF' => [[0, -INF], 'The longitude must be a finite number. -INF is not valid.'],
            'string overflowing a float' => [['1e400', 0], "The latitude must be a finite number. '1e400' is not valid."],
            'latitude out of range' => [[90.5, 0], 'The latitude must be between -90 and 90. 90.5 is not valid.'],
            'longitude out of range' => [[0, '-181'], "The longitude must be between -180 and 180. '-181' is not valid."],
            'stringable that is not a number' => [[self::stringable('north'), 0], "The latitude must be a number. 'north' is not valid."],
        ];
    }

    #[DataProvider('invalidArguments')]
    public function test_invalid_arguments_throw(array $arguments, string $message)
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        $this->geo($arguments);
    }
}
