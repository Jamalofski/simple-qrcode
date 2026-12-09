<?php

namespace SimpleSoftwareIO\QrCode\DataTypes;

use InvalidArgumentException;

/**
 * An sms URI: phones open a text message to the number, the message filled in.
 */
class SMS implements DataTypeInterface
{
    use NormalizesPhoneNumbers;

    /**
     * The scheme of an sms URI.
     *
     * @var string
     */
    protected $prefix = 'sms:';

    /**
     * The separator between the phone number and the message. Android readers, ZXing among
     * them, read the message only in a query, after ?. iPhones read it after &body=, which the
     * separator keeps.
     *
     * @var string
     */
    protected $separator = '?&body=';

    /**
     * The phone number, if any.
     *
     * @var string|null
     */
    protected $phoneNumber;

    /**
     * The message, if any.
     *
     * @var string|null
     */
    protected $message;

    /**
     * Sets the phone number and the message.
     *
     * @param array<int, mixed> $arguments The phone number, then the message
     * @return void
     *
     * @throws InvalidArgumentException
     */
    public function create(array $arguments)
    {
        $this->setProperties($arguments);
    }

    /**
     * Returns the sms URI.
     *
     * @return string
     */
    public function __toString()
    {
        return $this->buildSMSString();
    }

    /**
     * Sets the phone number and the message that are given. The phone number loses what a tel URI does not take.
     *
     * @param array<int, mixed> $arguments
     * @return void
     *
     * @throws InvalidArgumentException
     */
    protected function setProperties(array $arguments)
    {
        if (isset($arguments[0]) && $arguments[0] !== '') {
            $this->phoneNumber = $this->normalizePhoneNumber($arguments[0]);
        }
        if (isset($arguments[1])) {
            $this->message = $arguments[1];
        }
    }

    /**
     * Builds the sms URI. The message is percent-encoded (RFC 3986).
     *
     * @return string
     */
    protected function buildSMSString()
    {
        $sms = $this->prefix.$this->phoneNumber;

        if (isset($this->message)) {
            $sms .= $this->separator.rawurlencode($this->message);
        }

        return $sms;
    }
}
