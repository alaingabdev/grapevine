<?php

namespace modmore\Commerce\Modules\AddressValidation;

class EUVatValidatorResult
{
    /**
     * @var bool
     */
    private $valid;
    /**
     * @var \DateTimeImmutable
     */
    private $checkedOn;
    /**
     * @var string
     */
    private $companyName;

    public function __construct(bool $valid, \DateTimeImmutable $checkedOn, string $companyName = '')
    {
        $this->valid = $valid;
        $this->checkedOn = $checkedOn;
        $this->companyName = $companyName;
    }

    public static function fromRawData(array $data)
    {
        $valid = array_key_exists('valid', $data) && is_bool($data['valid']) ? $data['valid'] : false;
        $checkedOn = array_key_exists('requestDate', $data) ? self::parseDate($data['requestDate']) : new \DateTimeImmutable();
        $companyName = array_key_exists('name', $data) && is_string($data['name']) ? $data['name'] : '';

        return new static($valid, $checkedOn, $companyName);
    }

    private static function parseDate(string $date): \DateTimeImmutable
    {
        try {
            return new \DateTimeImmutable($date);
        } catch (\Exception $e) {
        }
        return new \DateTimeImmutable();
    }

    /**
     * @return bool
     */
    public function isValid(): bool
    {
        return $this->valid;
    }

    /**
     * @return \DateTimeImmutable
     */
    public function getCheckedOn(): \DateTimeImmutable
    {
        return $this->checkedOn;
    }

    /**
     * @return string
     */
    public function getCompanyName(): string
    {
        return $this->companyName;
    }
}
