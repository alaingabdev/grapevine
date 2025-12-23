<?php

namespace modmore\Commerce\Admin\Configuration\Statuses\Change\Actions;

use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;

class Grid extends GridWidget
{
    public $key = 'statuses-change-actions';
    public $title = 'commerce.statuschangeactions';
    public $defaultSort = 'sortorder';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comStatusChangeAction');
        $c->where(['status_change' => (int)$this->getOption('status_change', 0)]);

        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'DESC' ? 'DESC' : 'ASC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount('comStatusChangeAction', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comStatusChangeAction[] $collection */
        $collection = $this->adapter->getCollection('comStatusChangeAction', $c);

        foreach ($collection as $status) {
            $items[] = $this->prepareItem($status);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('sortorder', $this->adapter->lexicon('commerce.sortorder'), true),
            new Column('name', $this->adapter->lexicon('commerce.name'), true, true),
            new Column('class_key', $this->adapter->lexicon('commerce.class_key'), true),
            new Column('description', $this->adapter->lexicon('commerce.description'), true),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];
        $statusChange = (int)$this->getOption('status_change', 0);

        $addButton = [
            'name' => 'add-status-changeaction',
            'title' => $this->adapter->lexicon('commerce.statuschangeaction.add'),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('configuration/statuses/change/actions/create', ['status_change' => $statusChange, 'class_key' => 'comStatusChangeActionEmail']),
            'button_class' => 'commerce-ajax-modal',
            'icon_class' => 'icon-bolt',
            'modal_title' => $this->adapter->lexicon('commerce.statuschangeaction.add'),
            'position' => 'top',
        ];

        $descendants = $this->adapter->getDescendants('comStatusChangeAction');
        if (count($descendants) > 0) {
            $addButton['menu'] = [];

            foreach ($descendants as $descClass) {
                if (class_exists($descClass) && $descClass::$visibleType) {
                    $addButton['menu'][] = [
                        'url' => $this->adapter->makeAdminUrl(
                            'configuration/statuses/change/actions/create',
                            ['status_change' => $statusChange, 'class_key' => $descClass]
                        ),
                        'title' => $this->adapter->lexicon('commerce.add_' . $descClass),
                        'modal' => true,
                    ];
                }
            }
        }

        $toolbar[] = $addButton;

        $toolbar[] = [
            'name' => 'edit-status-change',
            'title' => $this->adapter->lexicon('commerce.statuschange.edit'),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('configuration/statuses/change/update', ['id' => $statusChange]),
            'button_class' => 'commerce-ajax-modal',
            'icon_class' => 'icon-edit',
            'modal_title' => $this->adapter->lexicon('commerce.statuschange.edit'),
            'position' => 'top',
        ];

        $toolbar[] = [
            'name' => 'delete-status-change',
            'title' => $this->adapter->lexicon('commerce.statuschange.delete'),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('configuration/statuses/change/delete', ['id' => $statusChange]),
            'button_class' => 'commerce-ajax-modal',
            'icon_class' => 'icon-trash',
            'modal_title' => $this->adapter->lexicon('commerce.statuschange.delete'),
            'position' => 'top',
        ];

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

    public function prepareItem(\comStatusChangeAction $status)
    {
        $item = $status->toArray();

        $updateUrl = $this->adapter->makeAdminUrl('configuration/statuses/change/actions/update', ['id' => $item['id']]);
        $item['name'] = '<a href="' . $updateUrl . '" class="commerce-ajax-modal">' . $this->encode($item['name']) . '</a>';
        if (!$item['active']) {
            $item['name'] .= ' (' . $this->adapter->lexicon('commerce.inactive') . ')';
        }
        $item['class_key'] = $this->adapter->lexicon('commerce.' . $item['class_key']);

        $item['actions'] = [];

        $item['actions'][] = (new Action())
            ->setUrl($updateUrl)
            ->setTitle($this->adapter->lexicon('commerce.statuschangeaction.edit'))
            ->setIcon('icon-edit');

        $item['actions'][] = (new Action())
            ->setUrl($this->adapter->makeAdminUrl('configuration/statuses/change/actions/delete', ['id' => $item['id']]))
            ->setTitle($this->adapter->lexicon('commerce.statuschangeaction.delete'))
            ->setIcon('icon-trash');

        return $item;
    }
}
