<?php

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\SectionField;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;

/**
 * Commerce
 *
 * Copyright 2014-2015 by Mark Hamstra <mark@modmore.com>
 *
 * This file is part of Commerce, developed for modmore.
 *
 * It is built to be used with the MODX Revolution CMS.
 *
 * @category commerce
 * @package commerce
 * @author Mark Hamstra <mark@modmore.com>
 * @license See core/components/commerce/docs/license.txt
 * @link https://www.modmore.com/commerce/
 */
class comStatusChangeActionEmail extends comStatusChangeAction
{
    /**
     * Get the recipient for the email. This method can be overridden in a custom status change action.
     *
     * @param comOrder $order
     * @return mixed|string|null
     */
    public function getRecipient(comOrder $order)
    {
        $recipient = $this->getProperty('recipient', false);
        if (!$recipient && $billingAddress = $order->getBillingAddress()) {
            $recipient = $billingAddress->get('email');
        }
        return $recipient;
    }

    /**
     * Prepare the email for sending. This actually creates a comOrderMessage object that handles the actual
     * sending of the email.
     *
     * @param comOrder $order
     * @param comStatus $oldStatus
     * @param comStatus $newStatus
     * @param comStatusChange $statusChange
     *
     * @return bool;
     */
    public function process(comOrder $order, comStatus $oldStatus, comStatus $newStatus, comStatusChange $statusChange)
    {
        $recipient = $this->getRecipient($order);

        $from = $this->getProperty('from');
        if (empty($from)) {
            $from = $this->commerce->getOption('emailsender');
        }

        /**
         * Create an email message assigned to the order
         * @var comOrderEmailMessage $message
         */
        $message = $this->adapter->newObject('comOrderEmailMessage');
        $message->fromArray([
            'order' => $order->get('id'),
            'message_key' => $this->getProperty('message_key') ?? '',
            'content' => $this->getProperty('content'),
            'recipient' => $recipient,
            'from' => $from,
            'created_on' => time(),
            'created_by' => 0,
        ]);
        $message->setProperties([
            'subject' => $this->getProperty('subject'),
            'bcc' => $this->getProperty('bcc', ''),
            'attach_invoice' => (bool)$this->getProperty('attach_invoice', false),
        ]);

        if (!$message->save()) {
            $this->adapter->log(1, '[' . __CLASS__ . '] Failed saving order message with data: ' . json_encode($message->toArray()));
            return false;
        }

        if ($this->getProperty('send_async') && $this->commerce->scheduler()->isAvailable()) {
            $this->commerce->scheduler()->run('comOrderMessage::sendAsync', [
                'id' => $message->get('id')
            ]);
        } else {
            $message->send();
        }


        return true;
    }

    public function getModelFields()
    {
        $fields = [];

        $fields[] = new SectionField($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.email.settings'),
            'description' => $this->adapter->lexicon('commerce.email.settings_description'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[subject]',
            'label' => $this->adapter->lexicon('commerce.email.subject'),
            'value' => $this->getProperty('subject'),
            'validation' => [
                new Required()
            ]
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[from]',
            'label' => $this->adapter->lexicon('commerce.from'),
            'value' => $this->getProperty('from')
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[recipient]',
            'label' => $this->adapter->lexicon('commerce.recipient'),
            'description' => $this->adapter->lexicon('commerce.recipient.description'),
            'value' => $this->getProperty('recipient'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[bcc]',
            'label' => $this->adapter->lexicon('commerce.bcc'),
            'description' => $this->adapter->lexicon('commerce.bcc.description'),
            'value' => $this->getProperty('bcc'),
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'properties[content]',
            'label' => $this->adapter->lexicon('commerce.content'),
            'description' => $this->adapter->lexicon('commerce.content_description'),
            'validation' => [
                new Required(),
                new Length(3, 65535),
            ],
            'value' => $this->getProperty('content'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[attach_invoice]',
            'label' => $this->adapter->lexicon('commerce.attach_invoice'),
            'description' => $this->adapter->lexicon('commerce.attach_invoice.description'),
            'value' => $this->getProperty('attach_invoice'),
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[send_async]',
            'label' => $this->adapter->lexicon('commerce.send_async'),
            'description' => $this->adapter->lexicon('commerce.send_async.description'),
            'value' => $this->getProperty('send_async', false),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[message_key]',
            'label' => $this->adapter->lexicon('commerce.message_key'),
            'description' => $this->adapter->lexicon('commerce.message_key.description'),
            'value' => $this->getProperty('message_key')
        ]);

        return array_merge(parent::getModelFields(), $fields);
    }
}
