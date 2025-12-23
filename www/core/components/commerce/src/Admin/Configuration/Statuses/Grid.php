<?php

namespace modmore\Commerce\Admin\Configuration\Statuses;

use modmore\Commerce\Admin\Util\Action;
use modmore\Commerce\Admin\Util\Column;
use modmore\Commerce\Admin\Widgets\GridWidget;
use modmore\Commerce\Exceptions\ViewException;

class Grid extends GridWidget
{
    public $key = 'statuses';
    public $defaultSort = 'sortorder';

    public function getItems(array $options = array())
    {
        $items = [];

        $c = $this->adapter->newQuery('comStatus');
        $c->where([
            'removed' => false,
        ]);
        $c->sortby('FIELD(state, "new", "processing", "completed", "refunded", "cancelled")');
        $sortby = array_key_exists('sortby', $options) && !empty($options['sortby']) ? $this->adapter->escape($options['sortby']) : $this->defaultSort;
        $sortdir = array_key_exists('sortdir', $options) && strtoupper($options['sortdir']) === 'DESC' ? 'DESC' : 'ASC';
        $c->sortby($sortby, $sortdir);

        $count = $this->adapter->getCount('comStatus', $c);
        $this->setTotalCount($count);

        $c->limit($options['limit'], $options['start']);
        /** @var \comStatus[] $collection */
        $collection = $this->adapter->getCollection('comStatus', $c);

        foreach ($collection as $status) {
            $items[] = $this->prepareItem($status);
        }

        return $items;
    }

    public function getColumns(array $options = array())
    {
        return [
            new Column('name', $this->adapter->lexicon('commerce.status_label'), true, true),
            new Column('status_changes', $this->adapter->lexicon('commerce.statuschanges'), false, true),
            new Column('state', $this->adapter->lexicon('commerce.state'), true),
            new Column('sortorder', $this->adapter->lexicon('commerce.sortorder'), true),
        ];
    }

    public function getTopToolbar(array $options = array())
    {
        $toolbar = [];

        $toolbar[] = [
            'name' => 'add-status',
            'title' => $this->adapter->lexicon('commerce.add_status'),
            'type' => 'button',
            'link' => $this->adapter->makeAdminUrl('configuration/statuses/create'),
            'button_class' => 'commerce-ajax-modal',
            'icon_class' => 'info circle',
            'modal_title' => $this->adapter->lexicon('commerce.new_status'),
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

    public function prepareItem(\comStatus $status)
    {
        $item = $status->toArray();

        // Calculate the reverse color so we can show it nicely as a "tag" of sorts.
        $style = 'font-weight: bold; border-color: ' . $this->encode($item['color']) . '; color: ' . $this->encode($item['color']) . ';';
        if ($status->isLightColor()) {
            $style .= 'background-color: #444;';
        }

        $item['state'] = $this->adapter->lexicon('commerce.state_' . $item['state']);

        $updateUrl = $this->adapter->makeAdminUrl('configuration/statuses/update', ['id' => $item['id']]);
        $item['name'] = '<a href="' . $updateUrl . '" class="commerce-ajax-modal ui basic label" style="' . $style . '">' . $this->encode($item['name']) . '</a> <nobr style="color: #6a6a6a;">(#' . $item['id'] . ')</nobr>';
        $item['status_changes'] = $this->getChangesColumn($status);

        $item['actions'] = [];
        $item['actions'][] = (new Action())
            ->setUrl($updateUrl)
            ->setTitle($this->adapter->lexicon('commerce.edit_status'))
            ->setIcon('icon-edit');

        if ($this->commerce->getOption('commerce.draft_status') == $status->get('id')) {
            $item['name'] .= '<br><span>' . $this->adapter->lexicon('commerce.status_is_default_draft') . '</span>';
        } elseif ($status->isDraftState()) {
            $setDraftUrl = $this->adapter->makeAdminUrl('configuration/statuses/set_draft_status', ['status' => $item['id']]);

            $item['actions'][] = (new Action())
                ->setUrl($setDraftUrl)
                ->setTitle($this->adapter->lexicon('commerce.status_set_default_draft'))
                ->setIcon('icon-check');
        }

        $item['actions'][] = (new Action())
            ->setUrl($this->adapter->makeAdminUrl('configuration/statuses/change/create', ['source' => $item['id']]))
            ->setTitle($this->adapter->lexicon('commerce.status.add_change'))
            ->setModalTitle($this->adapter->lexicon('commerce.status.add_change_title', ['source' => $status->get('name')]))
            ->setIcon('icon-link');

        $item['actions'][] = (new Action())
            ->setUrl($this->adapter->makeAdminUrl('configuration/statuses/change/overview', ['id' => $item['id']]))
            ->setTitle($this->adapter->lexicon('commerce.statuschange.manage'))
            ->setIcon('icon-list');

        $item['actions'][] = (new Action())
            ->setUrl($this->adapter->makeAdminUrl('configuration/statuses/delete', ['id' => $item['id']]))
            ->setTitle($this->adapter->lexicon('commerce.delete_status'))
            ->setIcon('icon-trash');

        return $item;
    }

    /**
     * @param \comStatus $status
     * @return string
     */
    public function getChangesColumn(\comStatus $status)
    {
        $item = $status->toArray();
        $draftStatus = $this->commerce->getOption('commerce.draft_status');
        $output = '';

        $c = $this->adapter->newQuery('comStatusChange');
        $c->leftJoin('comStatus', 'Target');
        $c->select($this->adapter->getSelectColumns('comStatusChange', 'comStatusChange'));
        $c->select($this->adapter->getSelectColumns('comStatus', 'Target', 'target_'));
        $c->where(['source' => $item['id']]);
        $c->sortby('sortorder', 'ASC');
        /** @var \comStatusChange[] $changes */
        $changes = $this->adapter->getCollection('comStatusChange', $c);

        if (count($changes) > 0) {
            $output .= '<ol class="c-status-changes">';
            foreach ($changes as $change) {
                $changeFields = $change->toArray('', false, true);
                if ($changeFields['id'] == $this->commerce->getOption('commerce.paid_status_change')) {
                    $changeFields['is_paid_default'] = true;
                }
                if ($draftStatus == $status->get('id')) {
                    $changeFields['set_paid_change'] = $this->adapter->makeAdminUrl('configuration/statuses/set_paid_change', ['change' => $change->get('id')]);
                }

                $target = $change->getTargetStatus();
                $targetStyle = 'border-color: ' . $this->encode($changeFields['target_color']) . '; color: ' . $this->encode($changeFields['target_color']) . ';';
                if ($target->isLightColor()) {
                    $targetStyle .= 'background-color: #444;';
                }
                $changeFields['target_style'] = $targetStyle;

                $changeFields['actions'] = $change->getAvailableActions();
                try {
                    $output .= $this->commerce->view()->render('admin/statuses/change.twig', $changeFields);
                } catch (ViewException $e) {
                    $output .= $e->getMessage();
                }
            }
            $output .= '</ol>';
        } else {
            $url = $this->adapter->makeAdminUrl('configuration/statuses/change/create', ['source' => $item['id']]);
            $output .= $this->adapter->lexicon('commerce.none_yet') . ' <a href="' . $url . '" class="commerce-ajax-modal">' . $this->encode($this->adapter->lexicon('commerce.status.add_change')) . '</a>';
        }

        return $output;
    }
}
