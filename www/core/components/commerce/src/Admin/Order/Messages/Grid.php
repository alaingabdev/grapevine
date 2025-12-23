<?php

namespace modmore\Commerce\Admin\Order\Messages;

use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class Grid extends GridWidget
{
    public $key = 'order-messages';
    public $defaultSort = 'created_on';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comOrderMessage');
        $c->where([
            'order' => (int)$this->getOption('order', 0)
        ]);

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'DESC' ? 'DESC' : 'ASC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount('comOrderMessage', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comOrderMessage[] $collection */
        $collection = $this->adapter->getCollection('comOrderMessage', $c);

        foreach ($collection as $status) {
            $items[] = $this->prepareItem($status);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('class_key', $this->adapter->lexicon('commerce.class_key'), true),
            new Column('recipient', $this->adapter->lexicon('commerce.recipient'), true),
            new Column('from', $this->adapter->lexicon('commerce.from'), true),
            new Column('sent', $this->adapter->lexicon('commerce.sent'), true, true),
            new Column('created_on', $this->adapter->lexicon('commerce.created_on'), true),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

        $defaultMsgType = $this->adapter->getOption('commerce.default_message_type', null, 'comOrderEmailMessage', true);
        $addButton = [
            'name' => 'create-message',
            'title' => $this->adapter->lexicon('commerce.create_message'),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('order/messages/create', ['order' => $this->getOption('order'), 'class_key' => $defaultMsgType]),
            'button_class' => 'commerce-ajax-modal',
            'icon_class' => 'envelope',
            'modal_title' => $this->adapter->lexicon('commerce.send_message'),
            'position' => 'top',
        ];

        $descendants = $this->adapter->getDescendants('comOrderMessage');
        if (count($descendants) > 0) {
            $addButton['menu'] = [];

            foreach ($descendants as $descClass) {
                $addButton['menu'][] = [
                    'url' => $this->adapter->makeAdminUrl('order/messages/create', ['order' => $this->getOption('order'), 'class_key' => $descClass]),
                    'title' => $this->adapter->lexicon('commerce.send_' . $descClass),
                    'modal' => true,
                ];
            }
        }
        $toolbar[] = $addButton;

        $toolbar[] = [
            'name' => 'limit',
            'title' => $this->adapter->lexicon('commerce.limit'),
            'type' => 'textfield',
            'value' => ((int)$options['limit'] === 10) ? '' : (int)$options['limit'],
            'position' => 'bottom',
            'width' => 'four wide',
        ];

        return $toolbar;
    }

    public function prepareItem(\comOrderMessage $message)
    {
        $item = $message->toArray();

        $item['class_key'] = $this->adapter->lexicon('commerce.' . $item['class_key']);

        if ($item['sent']) {
            $item['sent'] = date('Y-m-d H:i:s', $item['sent_on']);
            if ($item['sent_by'] > 0) {
                $user = $this->adapter->getObject('modUser', ['id' => $item['sent_by']]);
                $sentBy = $user ? $user->get('username') : '#' . $item['sent_by'];
                $item['sent'] .= ' (' . $this->encode($sentBy) . ')';
            }
        } else {
            $item['sent'] = $this->adapter->lexicon('commerce.message_not_sent');
        }

        $item['created_on'] = date('Y-m-d H:i:s', $item['created_on']);


        $item['actions'] = [];

        $viewContentUrl = $this->adapter->makeAdminUrl('order/messages/view_content', ['id' => $item['id'], 'order' => $item['order']]);
        $item['actions'][] = (new Action())
            ->setUrl($viewContentUrl)
            ->setTitle($this->adapter->lexicon('commerce.view_message_content'));

        if (!$message->get('sent')) {
            $sendUrl = $this->adapter->makeAdminUrl('order/messages/send', ['id' => $item['id'], 'order' => $item['order']]);
            $item['actions'][] = (new Action())
                ->setUrl($sendUrl)
                ->setTitle($this->adapter->lexicon('commerce.order.send_message'));

            $editUrl = $this->adapter->makeAdminUrl('order/messages/update', ['id' => $item['id'], 'order' => $item['order']]);
            $item['actions'][] = (new Action())
                ->setUrl($editUrl)
                ->setTitle($this->adapter->lexicon('commerce.order.edit_message'));
        }

        return $item;
    }
}
