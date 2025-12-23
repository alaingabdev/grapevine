<?php

namespace modmore\Commerce\Admin\Order\Messages;

use modmore\Commerce\Admin\Order\Overview;

class Send extends Overview
{
    public $key = 'order/messages/view_content';
    public $title = 'commerce.view_message_content';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_messages', 'commerce_order_messages_send'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $orderId = (int)$this->getOption('order', 0);
        $object = $this->adapter->getObject('comOrderMessage', ['id' => $objectId, 'order' => $orderId, 'sent' => false]);

        if ($object instanceof \comOrderMessage) {
            if ($object->send()) {
                return $this->returnSuccess($this->adapter->lexicon('commerce.message_was_sent'));
            }
            return $this->returnError($this->adapter->lexicon('commerce.message_error_sending'));
        }
        return $this->returnError($this->adapter->lexicon('commerce.message_not_found'));
    }
}
