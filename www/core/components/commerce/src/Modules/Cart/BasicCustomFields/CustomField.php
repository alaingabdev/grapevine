<?php

namespace modmore\Commerce\Modules\Cart\BasicCustomFields;

use modmore\Commerce\Frontend\Steps\Account;
use modmore\Commerce\Frontend\Steps\Address;
use modmore\Commerce\Frontend\Steps\Cart;
use modmore\Commerce\Frontend\Steps\Payment;
use modmore\Commerce\Frontend\Steps\Shipping;
use modmore\Commerce\Frontend\Steps\Step;

final class CustomField
{
    public const STEP_ANY = '*';
    public const STEP_CART = 'cart';
    public const STEP_ACCOUNT = 'account';
    public const STEP_ADDRESS = 'address';
    public const STEP_SHIPPING = 'shipping';
    public const STEP_PAYMENT = 'payment';

    /**
     * @var string
     */
    private $name = 'custom_field';
    /**
     * @var string
     */
    private $type = 'text';
    /**
     * @var string
     */
    private $step = '*';
    /**
     * @var bool
     */
    private $required = false;

    public function __construct(array $info)
    {
        if (isset($info['name'])) {
            $this->name = trim((string)$info['name']);
        }
        if (isset($info['type'])) {
            $this->type = (string)$info['type'];
        }
        if (isset($info['step']) && in_array($info['step'], self::availableSteps(), true)) {
            $this->step = (string)$info['step'];
        }
        if (isset($info['required'])) {
            $this->required = (bool)$info['required'];
        }
    }

    public function mayExistOnStep(Step $step): bool
    {
        if ($this->step === self::STEP_ANY) {
            return true;
        }

        switch ($this->step) {
            case self::STEP_CART:
                return $step instanceof Cart;
            case self::STEP_ACCOUNT:
                return $step instanceof Account;
            case self::STEP_ADDRESS:
                return $step instanceof Address;
            case self::STEP_SHIPPING:
                return $step instanceof Shipping;
            case self::STEP_PAYMENT:
                return $step instanceof Payment;
        }

        return false;
    }

    public function normaliseValue($value)
    {
        switch ($this->getType()) {
            case 'text':
                return !empty($value) ? (string)$value : null;

            case 'integer':
                return is_numeric($value) ? (int)$value : null;

            case 'number':
            case 'float':
                return is_numeric($value) ? (float)$value : null;

            case 'date':
                if (!empty($value) && $date = strtotime($value . ' 12:00:00')) {
                    return date('Y-m-d', $date);
                }
                return null; // invalid or not set

            case 'time':
                if (!empty($value) && $date = strtotime(date('Y-m-d') . ' ' . $value)) {
                    return date('H:i:s', $date);
                }
                return null; // invalid or not set
        }

        return null; // invalid type
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * @return string
     */
    public function getStep(): string
    {
        return $this->step;
    }

    /**
     * @return bool
     */
    public function isRequired(): bool
    {
        return $this->required;
    }

    public static function availableSteps(): array
    {
        return [
            self::STEP_ANY,
            self::STEP_CART,
            self::STEP_ACCOUNT,
            self::STEP_ADDRESS,
            self::STEP_SHIPPING,
            self::STEP_PAYMENT,
        ];
    }
}
