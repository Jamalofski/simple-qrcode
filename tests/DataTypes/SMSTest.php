<?php

use PHPUnit\Framework\TestCase;
use SimpleSoftwareIO\QrCode\DataTypes\SMS;

class SMSTest extends TestCase
{
    protected $sms;

    public function setUp(): void
    {
        $this->sms = new SMS();
    }

    public function test_it_generates_a_proper_format_with_a_phone_number()
    {
        $this->sms->create(['555-555-5555']);

        $properFormat = 'sms:5555555555';

        $this->assertEquals($properFormat, strval($this->sms));
    }

    public function test_it_generate_a_proper_format_with_a_message()
    {
        $this->sms->create([null, 'foo']);

        $properFormat = 'sms:&body=foo';

        $this->assertEquals($properFormat, strval($this->sms));
    }

    public function test_it_generates_a_proper_format_with_a_phone_number_and_message()
    {
        $this->sms->create(['555-555-5555', 'foo']);

        $properFormat = 'sms:5555555555&body=foo';

        $this->assertEquals($properFormat, strval($this->sms));
    }

    public function test_it_percent_encodes_reserved_characters_in_the_message()
    {
        $this->sms->create(['+48123456789', 'Kod: A&B #7?']);

        $properFormat = 'sms:+48123456789&body=Kod%3A%20A%26B%20%237%3F';

        $this->assertEquals($properFormat, strval($this->sms));
    }

    public function test_it_percent_encodes_percent_signs_and_plus_signs_in_the_message()
    {
        $this->sms->create(['555-555-5555', '100% + 5']);

        $properFormat = 'sms:5555555555&body=100%25%20%2B%205';

        $this->assertEquals($properFormat, strval($this->sms));
    }

    public function test_it_percent_encodes_unicode_in_the_message_as_utf8()
    {
        $this->sms->create(['555-555-5555', 'Zażółć 👍']);

        $properFormat = 'sms:5555555555&body=Za%C5%BC%C3%B3%C5%82%C4%87%20%F0%9F%91%8D';

        $this->assertEquals($properFormat, strval($this->sms));
    }

    public function test_it_keeps_an_empty_message()
    {
        $this->sms->create(['555-555-5555', '']);

        $properFormat = 'sms:5555555555&body=';

        $this->assertEquals($properFormat, strval($this->sms));
    }

    public function test_it_removes_visual_separators_from_the_phone_number()
    {
        $this->sms->create(['+48 (0) 123-456 789', 'foo']);

        $properFormat = 'sms:+48123456789&body=foo';

        $this->assertEquals($properFormat, strval($this->sms));
    }

    public function test_it_treats_an_empty_phone_number_as_none()
    {
        $this->sms->create(['', 'foo']);

        $properFormat = 'sms:&body=foo';

        $this->assertEquals($properFormat, strval($this->sms));
    }

    public function test_it_rejects_an_invalid_phone_number()
    {
        $this->expectException(InvalidArgumentException::class);

        $this->sms->create(['555-CALL-NOW!', 'foo']);
    }
}
