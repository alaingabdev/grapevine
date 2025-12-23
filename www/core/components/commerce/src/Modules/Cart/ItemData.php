<?php

namespace modmore\Commerce\Modules\Cart;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Events\Admin\OrderItemDetail;
use modmore\Commerce\Events\Cart\Item;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Dispatcher\EventDispatcher;

class ItemData extends BaseModule
{
    public function getName()
    {
        return 'commerce.module.itemdata';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.itemdata.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_ITEM_ADDED_TO_CART, array($this, 'productAddedToCart'));
        $dispatcher->addListener(\Commerce::EVENT_DASHBOARD_ORDER_ITEM_DETAIL, array($this, 'showOnDetailRow'));
    }

    public function productAddedToCart(Item $event)
    {
        $item = $event->getItem();
        $fields = $this->getAllowedFields();

        foreach ($fields as $fld) {
            $v = $event->getOption($fld);

            // Link always has to be numeric (pointing to a resource ID), otherwise we can't be sure it isn't
            // forged to go somewhere evil.
            if (strtolower($fld) === 'link') {
                if (!is_numeric($v)) {
                    $v = null;
                } else {
                    $v = $this->adapter->makeResourceUrl($v, '', [], 'full');
                }
            }

            // Store the received value
            if ($v !== null) {
                if ($fld === 'price') {
                    $item->set($fld, $v);
                    $item->set('is_manual_price', true);
                } elseif (array_key_exists($fld, $item->_fieldMeta)) {
                    $item->set($fld, $v);
                } else {
                    $item->setProperty($fld, $v);
                }
            }
        }
        $item->save();
    }

    public function showOnDetailRow(OrderItemDetail $event)
    {
        if (!$this->getConfig('show_in_admin', true)) {
            return;
        }

        $item = $event->getItem();
        $fields = $this->getAllowedFields();
        $output = [];

        foreach ($fields as $fld) {
            // Skip some fields that are already visible in the table
            if (in_array($fld, ['link', 'price', 'name', 'sku'], true)) {
                continue;
            }

            // Grab the field value, either from the item or from the item properties
            $v = array_key_exists($fld, $item->_fieldMeta) ? $item->get($fld) : $item->getProperty($fld);
            if ($v !== null && $v !== '') {
                // Turn booleans into a nice yes/no
                if (is_bool($v)) {
                    $v = $v ? $this->adapter->lexicon('commerce.yes') : $this->adapter->lexicon('commerce.no');
                }
                // Pretty print arrays as JSON - nested list might be nicer, but this is only a stop-gap for arbitrary data
                // If you're relying heavily on specific data formats, build a custom module that outputs it nicer!
                elseif (is_array($v)) {
                    $v = '<pre>' . json_encode($v, JSON_PRETTY_PRINT) . '</pre>';
                }


                $name = $fld;
                if ($this->adapter->lexicon('commerce.' . $fld) !== 'commerce.' . $fld) {
                    $name = $this->adapter->lexicon('commerce.' . $fld);
                } else {
                    $name = str_replace(['-','_','.'], ' ', ucfirst($name));
                }

                $output[] = '<li>' . $name . ': <b>' . $v . '</b>';
            }
        }

        if (count($output) > 0) {
            $output = '<div class="commerce-itemdata"><ul>' . implode("\n", $output) . '</ul></div>';
            $event->addRow($output);
        }
    }


    public function getModuleConfiguration(\comModule $module)
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[allowed_fields]',
            'label' => $this->adapter->lexicon('commerce.module.itemdata.allowed_fields'),
            'description' => $this->adapter->lexicon('commerce.module.itemdata.allowed_fields.description'),
            'value' => $module->getProperty('allowed_fields', 'link, comment')
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[show_in_admin]',
            'label' => $this->adapter->lexicon('commerce.module.itemdata.show_in_admin'),
            'description' => $this->adapter->lexicon('commerce.module.itemdata.show_in_admin.description'),
            'value' => $module->getProperty('show_in_admin', true)
        ]);

        return $fields;
    }

    /**
     * @return array
     */
    protected function getAllowedFields()
    {
        $fields = $this->getConfig('allowed_fields');
        $fields = array_map('trim', explode(',', $fields));

        return $fields;
    }
}
