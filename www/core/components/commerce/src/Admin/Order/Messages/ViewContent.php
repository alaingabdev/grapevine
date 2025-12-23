<?php

namespace modmore\Commerce\Admin\Order\Messages;

use modmore\Commerce\Admin\Order\Overview;
use modmore\Commerce\Admin\Sections\SimpleSection;
use modmore\Commerce\Admin\Widgets\HtmlWidget;
use modmore\Commerce\Admin\Widgets\TextWidget;

class ViewContent extends Overview
{
    public $key = 'order/messages/view_content';
    public $title = 'commerce.view_message_content';
    public static $permissions = ['commerce', 'commerce_order', 'commerce_order_messages'];

    public function setUp()
    {
        $objectId = (int)$this->getOption('id', 0);
        $orderId = (int)$this->getOption('order', 0);
        $object = $this->adapter->getObject('comOrderMessage', ['id' => $objectId, 'order' => $orderId]);

        $section = new SimpleSection($this->commerce, [
            'title' => $this->title
        ]);
        if ($object instanceof \comOrderMessage) {
            if ($order = $object->getOne('Order')) {
                $this->commerce->setWorkingContext($order->get('context'), true);
            }
            $section->addWidget((new HtmlWidget($this->commerce, ['html' => $object->getMessageContent()]))->setUp());
            $this->commerce->switchLanguage($this->adapter->getOption('manager_language'));
        } else {
            $section->addWidget((new TextWidget($this->commerce, ['text' => 'Message not found.']))->setUp());
        }
        $this->addSection($section);
        return $this;
    }
}
