<?php

namespace SimpleSoftwareIO\QrCode\DataTypes;

use InvalidArgumentException;

/**
 * A geo URI (RFC 5870): phones open the location in a map application.
 */
class Geo implements DataTypeInterface
{
    /**
     * The scheme of a geo URI.
     *
     * @var string
     */
    protected $prefix = 'geo:';

    /**
     * The separator between the latitude and the longitude.
     *
     * @var string
     */
    protected $separator = ',';

    /**
     * The latitude, in decimal notation.
     *
     * @var string
     */
    protected $latitude;

    /**
     * The longitude, in decimal notation.
     *
     * @var string
     */
    protected $longitude;

    /**
     * Sets the latitude and the longitude.
     *
     * @param array<int, mixed> $arguments The latitude, then the longitude
     * @return void
     * @throws InvalidArgumentException
     */
    public function create(array $arguments)
    {
        if (! isset($arguments[0], $arguments[1])) {
            throw new InvalidArgumentException('geo() takes a latitude and a longitude.');
        }

        $this->latitude = $this->coordinate($arguments[0], 'latitude', 90);
        $this->longitude = $this->coordinate($arguments[1], 'longitude', 180);
    }

    /**
     * Returns the geo URI.
     *
     * @return string
     */
    public function __toString()
    {
        return $this->prefix.$this->latitude.$this->separator.$this->longitude;
    }

    /**
     * Checks a coordinate in decimal degrees and writes it in decimal notation.
     *
     * @param mixed $value
     * @param string $name
     * @param int $limit
     * @return string
     * @throws InvalidArgumentException
     */
    protected function coordinate($value, string $name, int $limit): string
    {
        $number = is_string($value) ? trim($value) : $value;

        if (! is_int($number) && ! is_float($number) && ! (is_string($number) && is_numeric($number))) {
            throw new InvalidArgumentException("The {$name} must be a number. ".var_export($value, true).' is not valid.');
        }

        $number = (float) $number;

        if (! is_finite($number)) {
            throw new InvalidArgumentException("The {$name} must be a finite number. ".var_export($value, true).' is not valid.');
        }

        if (abs($number) > $limit) {
            throw new InvalidArgumentException("The {$name} must be between -{$limit} and {$limit}. ".var_export($value, true).' is not valid.');
        }

        return $this->decimal($number);
    }

    /**
     * Writes a number in decimal notation, with the fewest digits that give it back:
     * RFC 5870 does not read -1.0E-5, which PHP writes for small numbers.
     *
     * @param float $number
     * @return string
     */
    private function decimal(float $number): string
    {
        if ($number == 0) {
            return '0';
        }

        for ($precision = 0; $precision < 17; $precision++) {
            if ((float) sprintf("%.{$precision}e", $number) === $number) {
                break;
            }
        }

        [$mantissa, $exponent] = explode('e', sprintf("%.{$precision}e", abs($number)));
        $digits = str_replace('.', '', $mantissa);
        $point = 1 + (int) $exponent;

        if ($point <= 0) {
            $digits = str_repeat('0', 1 - $point).$digits;
            $point = 1;
        } else {
            $digits = str_pad($digits, $point, '0');
        }

        $fraction = rtrim(substr($digits, $point), '0');

        return ($number < 0 ? '-' : '').substr($digits, 0, $point).($fraction === '' ? '' : '.'.$fraction);
    }
}
