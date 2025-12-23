<?php

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Exceptions\ViewException;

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
class comOrderEmailMessage extends comOrderMessage
{
    public function send()
    {
        $mail = $this->adapter->getService('mail', 'mail.modPHPMailer');
        if (!($mail instanceof modMail || $mail instanceof \MODX\Revolution\Mail\modMail)) {
            $this->adapter->log(1, '[Commerce.comOrderEmailMessage] Could not send email: unable to load modMail');
            return false;
        }

        $placeholders = $this->getPlaceholders();

        /** @var comOrder $order */
        $order = $this->adapter->getObject('comOrder', $this->get('order'));

        try {
            $body = $this->commerce->view()->renderString($this->get('content'), $placeholders);
            $body = $this->adapter->parseMODXTags($body);
        } catch (ViewException $e) {
            $this->adapter->log(1, '[Commerce.comOrderEmailMessage] Could not send email ' . $this->get('id') . ' for order ' . $this->get('order') . ' due to template rendering exception: ' . $e->getMessage());
            return false;
        }

        if ($this->adapter->getOption('commerce.save_sent_message_content', null, true)) {
            $this->set('content', $body);
        }

        try {
            $defaultSubject = $this->adapter->lexicon('commerce.order') . ' ' . $order->get('reference');
            $subject = $this->commerce->view()->renderString($this->getProperty('subject', $defaultSubject), $placeholders);
            $subject = $this->adapter->parseMODXTags($subject);
        } catch (ViewException $e) {
            $this->adapter->log(1, '[Commerce.comOrderEmailMessage] Could not send email ' . $this->get('id') . ' for order ' . $this->get('order') . ' due to template rendering exception in the subject: ' . $e->getMessage());
            return false;
        }

        // Make sure the email instance has been reset
        $mail->reset();

        $from = $this->get('from');
        if (empty($from)) {
            $from = $this->commerce->getOption('commerce.email_from', null, $this->commerce->getOption('emailsender'), true);
        }
        $replyTo = $this->commerce->getOption('commerce.email_reply_to');
        if (empty($replyTo)) {
            $replyTo = $from;
        }
        $mail->address('reply-to', $replyTo);

        $mail->set(modMail::MAIL_BODY, $body);
        $mail->set(modMail::MAIL_FROM, $from);
        $mail->set(modMail::MAIL_FROM_NAME, $this->commerce->getOption('site_name'));
        $mail->set(modMail::MAIL_SUBJECT, $subject);

        $recipients = $this->get('recipient');
        $recipients = array_map('trim', explode(',', $recipients));
        foreach ($recipients as $recipient) {
            if ($recipient !== '' && filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                $mail->address('to', $recipient);
            } else {
                $this->adapter->log(1, 'Invalid recipient email on order email ' . $this->get('id') . ': ' . $recipient);
            }
        }

        $bccs = $this->getProperty('bcc');
        if (!empty($bccs)) {
            $bccs = array_map('trim', explode(',', $bccs));
            foreach ($bccs as $bcc) {
                if ($bcc !== '' && filter_var($bcc, FILTER_VALIDATE_EMAIL)) {
                    $mail->address('bcc', $bcc);
                } else {
                    $this->adapter->log(1, 'Invalid BCC email on order email ' . $this->get('id') . ': ' . $bcc);
                }
            }
        }

        /**
         * If desired and available, attach the invoice to the email
         */
        /** @var \modmore\Commerce\Order\Field\Invoice $field */
        if ($this->getProperty('attach_invoice', false) && $order && $field = $order->getOrderField('invoice')) {
            $invoiceId = $field->getId();
            $invoice = $this->adapter->getObject('comInvoice', ['id' => $invoiceId, 'order' => $order->get('id')]);
            if ($invoice instanceof comInvoice) {
                $invoicePath = $invoice->getPDFPath();
                $mail->attach($invoicePath, $invoice->get('reference') . '.pdf');
            }
        }

        $mail->setHTML(true);
        $this->commerce->dispatcher->dispatch(Commerce::EVENT_SEND_MAIL, new \modmore\Commerce\Events\Mail($mail, $order, $this));

        if (!$mail->send()) {
            $this->adapter->log(1, 'An error occurred while trying to send the email: ' . $mail->mailer->ErrorInfo);
            $mail->reset();
            return false;
        }
        return parent::send();
    }

    public function getModelFields()
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[subject]',
            'label' => $this->adapter->lexicon('commerce.email.subject'),
            'value' => $this->getProperty('subject'),
            'validation' => [
                new Required()
            ]
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'from',
            'label' => $this->adapter->lexicon('commerce.from'),
            'value' => $this->commerce->getOption('emailsender'),
        ]);

        $email = $this->commerce->getOption('emailsender');
        $order = $this->adapter->getObject('comOrder', ['id' => $this->get('order')]);
        if ($order instanceof comOrder && $billingAddress = $order->getBillingAddress()) {
            $email = $billingAddress->get('email');
        }

        $fields[] = new TextField($this->commerce, [
            'name' => 'recipient',
            'label' => $this->adapter->lexicon('commerce.recipient'),
            'value' => $email,
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[bcc]',
            'label' => $this->adapter->lexicon('commerce.bcc'),
            'description' => $this->adapter->lexicon('commerce.bcc.description'),
            'value' => $this->getProperty('bcc'),
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'content',
            'label' => $this->adapter->lexicon('commerce.content'),
            'validation' => [
                new Required(),
                new Length(3, 65535),
            ]
        ]);

        if (!$this->get('sent')) {
            $fields[] = new CheckboxField($this->commerce, [
                'name' => 'properties[send_now]',
                'label' => $this->adapter->lexicon('commerce.message.send_now'),
                'description' => $this->adapter->lexicon('commerce.message.send_now.description'),
                'value' => true,
            ]);
        }

        return $fields;
    }

    public function getMessageContent()
    {
        $values = $this->getPlaceholders();
        $values['message'] = $this->toArray();
        $values['message']['from_name'] = $this->commerce->getOption('site_name');

        try {
            $values['body'] = $this->commerce->view()->renderString($this->get('content'), $values);
            $values['body'] = $this->adapter->parseMODXTags($values['body']);
        } catch (ViewException $e) {
            $values['body'] = $e->getMessage();
        }
        try {
            $values['subject'] = $this->commerce->view()->renderString($this->getProperty('subject', ''), $values);
        } catch (ViewException $e) {
            $values['subject'] = $e->getMessage();
        }

        try {
            return $this->commerce->view()->render('admin/orders/messages/preview_email.twig', $values);
        } catch (ViewException $e) {
            return $e->getMessage();
        }
    }
}
