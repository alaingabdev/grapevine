<?php

namespace modmore\Commerce\Dispatcher;

/**
 * This class is a light wrapper around the Symfony Event to help with future
 * backwards compatibility. It should be used as a base for custom event classes
 * being handled by the EventDispatcher in Commerce.
 *
 * For details, {@see EventDispatcher}
 */
class Event extends \Symfony\Contracts\EventDispatcher\Event
{
}
