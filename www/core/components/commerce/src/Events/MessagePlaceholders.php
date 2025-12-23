<?php

namespace modmore\Commerce\Events;

use comOrderMessage;

/**
 * The MessagePlaceholders event is used for adding additional placeholders to templates in order messages.
 *
 * @package modmore\Commerce\Events
 */
class MessagePlaceholders extends OrderPlaceholders
{
    /** @var comOrderMessage  */
    protected $message;

    public function __construct(comOrderMessage $message, \comOrder $order)
    {
        parent::__construct($order);
        $this->message = $message;
    }

    /**
     * @return comOrderMessage
     */
    public function getMessage(): comOrderMessage
    {
        return $this->message;
    }
}
