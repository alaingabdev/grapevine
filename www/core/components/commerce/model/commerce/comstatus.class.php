<?php

/**
 * Commerce
 *
 * Copyright 2014-2015 by Mark Hamstra <mark@modmore.com>
 *
 * This file is part of Commerce, developed for modmore.
 *
 * It is built to be used with the MODX Revolution CMS.
 *
 * @category commerce
 * @package commerce
 * @author Mark Hamstra <mark@modmore.com>
 * @license See core/components/commerce/docs/license.txt
 * @link https://www.modmore.com/commerce/
 */
class comStatus extends comSimpleObject
{
    use \modmore\Commerce\Traits\SoftDelete;

    public const STATE_DRAFT = 'draft';
    public const STATE_PROCESSING = 'processing';
    public const STATE_COMPLETED = 'completed';
    public const STATE_CANCELLED = 'cancelled';
//    public const STATE_REFUNDED = 'refunded';

    public static function getStates()
    {
        return array('draft', 'processing', 'completed', 'cancelled');
    }

    public function getState()
    {
        return $this->get('state');
    }

    public function isCompleteState()
    {
        return $this->getState() === self::STATE_COMPLETED;
    }
    public function isDraftState()
    {
        return $this->getState() === self::STATE_DRAFT;
    }
    public function isProcessingState()
    {
        return $this->getState() === self::STATE_PROCESSING;
    }
    public function isCancelledState()
    {
        return $this->getState() === self::STATE_CANCELLED;
    }
//    public function isRefundedState()
//    {
//        return $this->getState() === self::STATE_REFUNDED;
//    }

    /**
     * Returns the available comStatusChange objects for this particular status.
     *
     * @return comStatusChange[]
     */
    public function getAvailableChanges()
    {
        return $this->adapter->getCollection('comStatusChange', ['source' => $this->get('id')]);
    }

    /**
     * Determines if a target status is valid based on state change rules.
     *
     * @param comStatus $target
     * @return bool
     */
    public function isValidStatusChange(comStatus $target): bool
    {
        switch ($this->getState()) {
            case self::STATE_CANCELLED:
                return $target->getState() === self::STATE_CANCELLED;
            case self::STATE_COMPLETED:
                return $target->getState() === self::STATE_COMPLETED;
            case self::STATE_DRAFT:
                return $target->getState() !== self::STATE_COMPLETED;
            case self::STATE_PROCESSING:
                return $target->getState() !== self::STATE_DRAFT;
        }

        return true;
    }

    /**
     * Applies some transformation to the color and indicates if it should be treated as a very light color
     * (which needs additional backgrounds) or if it's a readable color by itself.
     *
     * @return bool
     */
    public function isLightColor()
    {
        $hex = $this->get('color');
        try {
            $color = new \Mexitek\PHPColors\Color($hex);
            $color = new \Mexitek\PHPColors\Color($color->darken(25));
        } catch (\Exception $e) {
            return false;
        }
        return $color->isLight();
    }

    public function getComplimentaryColor()
    {
        $hex = $this->get('color');
        try {
            $color = new \Mexitek\PHPColors\Color($hex);
            if ($color->isLight()) {
                return '#' . $color->darken(60);
            }

            return '#' . $color->lighten(60);
        } catch (\Exception $e) {
            return '#000000';
        }
    }
}
