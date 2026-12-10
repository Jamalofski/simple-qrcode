<?php

namespace SimpleSoftwareIO\QrCode\DataTypes;

use InvalidArgumentException;
use Stringable;

/**
 * Writes a phone number for a tel URI (RFC 3966), which sms URIs share.
 */
trait NormalizesPhoneNumbers
{
    /**
     * Removes what a tel URI does not take and keeps what phones read: digits, +, * and #,
     * the visual separators -, . and parentheses, the letters of a vanity number, the pauses
     * and extensions.
     *
     * @param mixed $phoneNumber
     * @return string
     *
     * @throws InvalidArgumentException
     */
    protected function normalizePhoneNumber($phoneNumber)
    {
        if ($phoneNumber instanceof Stringable) {
            $phoneNumber = (string) $phoneNumber;
        }

        if (! is_string($phoneNumber) && ! is_int($phoneNumber)) {
            throw new InvalidArgumentException('The phone number must be a string.');
        }

        $number = (string) $phoneNumber;

        // The 0 of a national number is not dialed after a country code: +44 (0)20 is +4420.
        if (str_starts_with(ltrim($number), '+')) {
            $number = str_replace('(0)', '', $number);
        }

        // A tel URI takes no space, and some readers stop at the first one; nor does it take
        // a slash. It is ASCII: the other dashes become hyphens.
        $number = preg_replace(['/[\s\p{Z}\/]+/u', '/\p{Pd}/u'], ['', '-'], $number);

        if ($number === null) {
            throw new InvalidArgumentException('The phone number is not valid UTF-8.');
        }

        if (! preg_match('/[0-9A-Za-z]/', $number)) {
            throw new InvalidArgumentException('The phone number has no digit to dial: '.var_export($phoneNumber, true).' is not valid.');
        }

        // A bare # starts the fragment of a URI, which readers drop.
        return str_replace('#', '%23', $number);
    }
}
