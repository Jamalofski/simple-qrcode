<?php

namespace SimpleSoftwareIO\QrCode\DataTypes;

use InvalidArgumentException;

/**
 * Writes a phone number as the digits of a tel URI (RFC 3966), which sms URIs share.
 */
trait NormalizesPhoneNumbers
{
    /**
     * Removes the visual separators and checks what is left.
     *
     * @param mixed $phoneNumber
     * @return string
     *
     * @throws InvalidArgumentException
     */
    protected function normalizePhoneNumber($phoneNumber)
    {
        if (! is_string($phoneNumber) && ! is_int($phoneNumber)) {
            throw new InvalidArgumentException('The phone number must be a string.');
        }

        $number = (string) $phoneNumber;

        if (str_starts_with(ltrim($number), '+')) {
            $number = str_replace('(0)', '', $number);
        }

        $number = preg_replace('/[\s\p{Z}\p{Pd}.()\/]+/u', '', $number);

        if ($number === null) {
            throw new InvalidArgumentException('The phone number is not valid UTF-8.');
        }

        if ($number === '') {
            throw new InvalidArgumentException('The phone number is empty.');
        }

        if (! preg_match('/^(?:\+[0-9]+|[0-9*#]*[0-9][0-9*#]*)$/', $number)) {
            throw new InvalidArgumentException("{$phoneNumber} is not a valid phone number. Use digits, a leading +, and * or # in a number without +; write letters as their keypad digits.");
        }

        return str_replace('#', '%23', $number);
    }
}
