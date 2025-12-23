<?php

namespace modmore\Commerce\Pricing\PriceType\Interfaces;

interface PriceTypeInterface
{
    /**
     * @return string
     */
    public function serialize();

    /**
     * @param \comCurrency $currency
     * @param string $data
     * @return static
     */
    public static function unserialize(\comCurrency $currency, $data);

    /**
     * Return the title for this price type. Automatically checks for a lexicon with the same key.
     *
     * @return string
     */
    public static function getTitle();

    /**
     * Return an array of array field definitions (note: not Field instances) that this price type consists of.
     *
     * Each array can contain the following keys:
     *
     * - type: one of currency, datetime, or number [required]
     * - name: the name by which the fields' value is stored in the serialized JSON value
     * - min: the minimum value (for the number type)
     * - max: the maximum value (for the number type)
     *
     * @param \Commerce $commerce
     * @return array[]
     */
    public static function getFields(\Commerce $commerce);

    /**
     * Return true or false to indicate if the fields repeat or not. When true, the user can add and delete rows, each
     * consisting of the fields you defined in getFields().
     *
     * @return bool
     */
    public static function doFieldsRepeat();

    /**
     * Return true or false to indicate if the multiple instances of this type would be considered good practice or not.
     * Based on this value, the UI will automatically show/hide the button if the price type is used.
     *
     * This should be true when multiple instances may be valid at different times to allow the merchant to pre-configure
     * different sales ahead of time.
     *
     * This should be false if a single instance covers all relevant cases (e.g. Quantity which has repeating rows)
     *
     * @return bool
     */
    public static function allowMultiple();
}
