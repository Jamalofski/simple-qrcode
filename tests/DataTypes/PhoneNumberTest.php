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

        $properFormat = 'tel:5555555555';

        $this->assertEquals($properFormat, strval($phoneNumber));
    }

    public static function formattedNumbers()
    {
        return [
            'spaces' => ['+48 123 456 789', 'tel:+48123456789'],
            'no-break spaces' => ["+48\u{00A0}123\u{202F}456\u{2007}789", 'tel:+48123456789'],
            'tabs and new lines' => ["+48\t123\n456 789 ", 'tel:+48123456789'],
            'hyphens and dashes' => ["+1-555\u{2013}555\u{2011}5555", 'tel:+15555555555'],
            'dots' => ['555.555.5555', 'tel:5555555555'],
            'parentheses' => ['(555) 555-5555', 'tel:5555555555'],
            'slash' => ['030/1234567', 'tel:0301234567'],
            'trunk prefix after a country code' => ['+44 (0)20 7946 0000', 'tel:+442079460000'],
            'trunk prefix without a country code' => ['(0)20 7946 0000', 'tel:02079460000'],
            'integer' => [48123456789, 'tel:48123456789'],
            'service code' => ['*100#', 'tel:*100%23'],
        ];
    }

    #[DataProvider('formattedNumbers')]
    public function test_it_removes_visual_separators($input, $expected)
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
            'separators only' => [' - '],
            'plus only' => ['+'],
            'plus not first' => ['48+123'],
            'star after plus' => ['+48*123'],
            'no digit' => ['*#'],
            'letters' => ['1-800-Laravel'],
            'extension' => ['555-555-5555 ext. 12'],
            'semicolon' => ['5555555555;ext=12'],
            'invalid utf-8' => ["555\xFF"],
            'array' => [['555']],
        ];
    }

    #[DataProvider('invalidNumbers')]
    public function test_it_rejects_invalid_numbers($input)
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
