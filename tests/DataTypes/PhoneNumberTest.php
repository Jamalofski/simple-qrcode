<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SimpleSoftwareIO\QrCode\DataTypes\PhoneNumber;

class PhoneNumberTest extends TestCase
{
    public function test_it_generates_the_proper_format_for_calling_a_phone_number()
    {
        $phoneNumber = new PhoneNumber();
        $phoneNumber->create(['555-555-5555']);

        $properFormat = 'tel:555-555-5555';

        $this->assertEquals($properFormat, strval($phoneNumber));
    }

    public static function numbers()
    {
        return [
            'spaces' => ['+48 123 456 789', 'tel:+48123456789'],
            'no-break spaces' => ["+48\u{00A0}123\u{202F}456\u{2007}789", 'tel:+48123456789'],
            'tabs and new lines' => ["+48\t123\n456 789 ", 'tel:+48123456789'],
            'slash' => ['030/1234567', 'tel:0301234567'],
            'trunk prefix after a country code' => ['+44 (0)20 7946 0000', 'tel:+442079460000'],
            'trunk prefix without a country code' => ['(0)20 7946 0000', 'tel:(0)2079460000'],
            'other dashes' => ["+1\u{2011}555\u{2013}555\u{2014}5555", 'tel:+1-555-555-5555'],
            'visual separators of RFC 3966' => ['(555) 555-5555', 'tel:(555)555-5555'],
            'dots' => ['555.555.5555', 'tel:555.555.5555'],
            'integer' => [48123456789, 'tel:48123456789'],
            'service code' => ['*100#', 'tel:*100%23'],
            // Android dials a vanity number with the keypad digits of its letters.
            'vanity number' => ['1-800-Laravel', 'tel:1-800-Laravel'],
            'pauses and a code' => ['+1 800 555 0100,,1234#', 'tel:+18005550100,,1234%23'],
            'extension' => ['+1 800 555 0100;ext=12', 'tel:+18005550100;ext=12'],
            'stringable object' => [new class implements Stringable
            {
                public function __toString(): string
                {
                    return '+33 6 12 34 56 78';
                }
            }, 'tel:+33612345678'],
        ];
    }

    #[DataProvider('numbers')]
    public function test_it_removes_what_a_tel_uri_does_not_take($input, $expected)
    {
        $phoneNumber = new PhoneNumber();
        $phoneNumber->create([$input]);

        $this->assertEquals($expected, strval($phoneNumber));
    }

    public static function invalidNumbers()
    {
        return [
            'missing' => [null],
            'empty' => [''],
            'spaces only' => ['  '],
            'separators only' => [' - '],
            'no digit' => ['*#'],
            'invalid utf-8' => ["555\xFF"],
            'array' => [['555']],
            'float' => [5555555555.0],
        ];
    }

    #[DataProvider('invalidNumbers')]
    public function test_it_rejects_a_number_with_nothing_to_dial($input)
    {
        $this->expectException(InvalidArgumentException::class);

        (new PhoneNumber())->create([$input]);
    }

    public function test_it_rejects_a_missing_argument()
    {
        $this->expectException(InvalidArgumentException::class);

        (new PhoneNumber())->create([]);
    }
}
