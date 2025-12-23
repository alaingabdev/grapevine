<?php

namespace modmore\Commerce\Admin\Order\Messages;

use modmore\Commerce\Admin\Order\Overview;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Widgets\TextWidget;

class Update extends Overview
{
    public $key = 'order/messages/update';
    public $title = 'commerce.order.edit_message';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_messages_send'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $orderId = (int)$this->getOption('order', 0);
        $exists = $this->adapter->getCount('comOrderMessage', ['id' => $objectId, 'order' => $orderId, 'sent' => false]);

        if ($exists) {
            $section = new SimpleSection($this->commerce, [
                'title' => $this->title
            ]);
            $section->addWidget((new Form($this->commerce, ['isUpdate' => true, 'id' => $objectId]))->setUp());
            $this->addSection($section);
            return $this;
        }

        return $this->returnError($this->adapter->lexicon('commerce.item_not_found'));
    }
}
