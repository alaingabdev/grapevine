<?php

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
class comStatusChangeActionInvoice extends comStatusChangeAction
{
    public function process(comOrder $order, comStatus $oldStatus, comStatus $newStatus, comStatusChange $statusChange)
    {
        /** @var comInvoice $invoice */
        $invoice = $this->adapter->newObject('comInvoice');
        $invoice->set('template', $this->getTemplate($order, 'invoice/web.twig'));
        $invoice->set('order', $order->get('id'));
        $invoice->setFromOrder($order);
        $reference = $invoice->setReference();

        if ($invoice->save()) {
            $order->setOrderField(
                new \modmore\Commerce\Order\Field\Invoice(
                    $this->commerce,
                    'invoice',
                    [
                        'id' => $invoice->get('id'),
                        'reference' => $reference,
                    ]
                )
            );
        }

        return true;
    }

    public function getModelFields()
    {
        $fields = [];

        return $fields;
    }

    /**
     * @todo enable module-based defining of template
     *
     * @param comOrder $order
     * @param $default
     * @return string
     */
    private function getTemplate(comOrder $order, $default)
    {
        return $this->adapter->getOption('commerce.invoice_template', null, $default);
    }
}
