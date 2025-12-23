<?php

namespace modmore\Commerce\Dispatcher;

final class EventDispatcher extends \Symfony\Component\EventDispatcher\EventDispatcher
{
    /**
     * Dispatch an event.
     *
     * In Symfony 4.3, the order of the parameters here changed. Previously, the signature
     * was ($eventName, $eventInstance). As of 4.3, that changed to ($eventInstance, $eventName)
     * with a backwards compatibility layer that was available until 5.0.
     *
     * Because we previously had modules type-hinting directly at the Symfony EventDispatcher
     * class when writing a module, we can't use a proxy class: we have to keep extending
     * the Symfony class directly to avoid breaking all modules. The signature change in 5.0
     * is incompatible, so we're stuck at 4.4.
     *
     * To get out of this immediate pickle without causing deprecation notices all over,
     * this extended class was added in Commerce 1.3. Commerce modules can (and should!)
     * now start type-hinting against this new EventDispatcher class, which defines
     * the event parameters in the "wrong" order of $eventName, $eventInstance. Those
     * are then passed in the reverse order to Symfony's 4.4 dispatcher without warnings.
     *
     * When Commerce 2.0 comes around, we'll be able to upgrade the Symfony dispatcher to
     * a new version **and no longer extend the Symfony dispatcher, but proxy it** with
     * whatever syntax we'd like to use.
     *
     * At that point, modules using the old type hint will break, but they hopefully have
     * enough time to update before then.
     *
     * The same, though less severe, is true for the Event classes.
     *
     * Previously, event classes extended {@see \Symfony\Component\EventDispatcher\Event}, which
     * is deprecated in favour of {@see \Symfony\Contracts\EventDispatcher\Event}. As of
     * Commerce 1.3, all core events extend the new Contracts Event class. As we've always
     * encouraged custom event classes for each event and type-hinting for those, this should
     * not cause issues with extensions but is still worth being aware off.
     *
     * With Commerce 2.0 when we update to a newer version of the EventDispatcher, the
     * {@see \Symfony\Component\EventDispatcher\Event} class will no longer be available, so any
     * extensions with custom events will need to adopt {@see Event} as a base by then.
     *
     * @template T of Event|\Symfony\Contracts\EventDispatcher\Event|\Symfony\Component\EventDispatcher\Event
     * @param string $event
     * @param T $eventInstance
     * @return T
     */
    public function dispatch($event /*, Event $eventInstance*/)
    {
        $eventName = $event;
        $eventInstance = func_get_arg(1) ?? new Event();
        return parent::dispatch($eventInstance, $eventName);
    }
}
