<?php

namespace SimpleSoftwareIO\QrCode\DataTypes;

use InvalidArgumentException;

/**
 * A tel URI: phones offer to call the number.
 */
class PhoneNumber implements DataTypeInterface
{
    use NormalizesPhoneNumbers;

    /**
     * The scheme of a tel URI.
     *
     * @var string
     */
    protected $prefix = 'tel:';

    /**
     * The phone number.
     *
     * @var string
     */
    protected $phoneNumber;

    /**
     * Sets the phone number, without what a tel URI does not take.
     *
     * @param array<int, mixed> $arguments The phone number
     * @return void
     *
     * @throws InvalidArgumentException
     */
    public function create(array $arguments)
    {
        $this->phoneNumber = $this->normalizePhoneNumber($arguments[0] ?? null);
    }

    /**
     * Returns the tel URI.
     *
     * @return string
     */
    public function __toString()
    {
        return $this->prefix.$this->phoneNumber;
    }
}
