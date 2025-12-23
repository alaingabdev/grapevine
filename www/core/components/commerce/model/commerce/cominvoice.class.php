<?php

use modmore\Commerce\PDF\Writer\FromHtmlWriterInterface;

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
class comInvoice extends comSimpleObject
{
    public function getPDFPath()
    {
        $root = MODX_CORE_PATH . 'export/invoices/' . date('Y', $this->get('created_on')) . '/';
        $fileName = $this->get('file_name');

        // Check if the file already exists
        if (!empty($fileName) && file_exists($root . $fileName) && is_file($root . $fileName)) {
            return $root . $fileName;
        }

        if ($this->getPDF()) {
            $fileName = $this->get('file_name');
            return $root . $fileName;
        }

        return false;
    }


    /**
     * Gets the raw PDF (binary) content; creating it if it's not available.
     *
     * @return bool|string
     */
    public function getPDF()
    {
        $root = MODX_CORE_PATH . 'export/invoices/' . date('Y', $this->get('created_on')) . '/';
        $fileName = $this->get('file_name');

        // Check if the file already exists
        if (!empty($fileName) && file_exists($root . $fileName) && is_file($root . $fileName)) {
            return file_get_contents($root . $fileName);
        }

        $this->xpdo->getCacheManager()->writeTree($root);

        $reference = $this->setReference();
        $hash = base_convert(sprintf('%u', crc32($reference)), 10, 36);
        $fileName =  $reference . '-' . $hash . '.pdf';
        $this->set('file_name', $fileName);
        $this->save();

        $fullPath = $root . $fileName;
        try {
            $writer = $this->commerce->getPDFWriter();
            $writer->setOutputFile($fullPath);
            if ($writer instanceof FromHtmlWriterInterface) {
                $template = $this->getTemplate();
                if (empty($template)) {
                    $this->set('template', $this->adapter->getOption('commerce.invoice_template', null, 'invoice/web.twig'));
                }
                $phs = [
                    'invoice' => $this->toArray(),
                    'data' => $this->get('raw_data'),
                    'site_url' => $this->adapter->makeResourceUrl($this->adapter->getOption('site_start')),
                    'site_name' => $this->adapter->getOption('site_name'),
                    'logo_url' => $this->adapter->getOption('commerce.invoice_logo_url'),
                    'merchant_address' => $this->adapter->getOption('commerce.invoice_merchant_address', null, $this->adapter->getOption('site_name')),
                    'footer_text' => $this->adapter->getOption('commerce.invoice_footer_text'),
                ];

                $html = $this->commerce->view()->render($this->get('template'), $phs);
                $html = $this->adapter->parseMODXTags($html);
                $writer->setSourceHtml($html);
            }

            return $writer->render();
        } catch (\modmore\Commerce\PDF\Exception\PDFException $e) {
            $this->adapter->log(1, get_class($e) . ' generating PDF for invoice ' . $this->get('id') . ': ' . $e->getMessage());
        } catch (\modmore\Commerce\Exceptions\ViewException $e) {
            $this->adapter->log(1, get_class($e) . ' rendering template for invoice ' . $this->get('id') . ': ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Sends the proper headers and contents to trigger a PDF download
     */
    public function downloadPDF()
    {
        $contents = $this->getPDF();

        if ($contents === false) {
            $this->adapter->log(1, 'Error getting PDF invoice ' . $this->get('id') . ' for ' . $this->get('order'));
            return false;
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $this->get('reference') . '.pdf"');
        echo $contents;
        @session_write_close();
        exit();
    }

    /**
     * Returns (and generates if not set) the reference for the order.
     *
     * @return string
     */
    public function setReference()
    {
        $ref = $this->get('reference');
        if ($ref !== '') {
            return $ref;
        }

        $increment = $this->get('reference_incr');
        if ($increment === 0) {
            $increment = $this->getHighestReferenceIncrement();
            $increment++;
        }

        $phs = $this->toArray();
        $phs['increment'] = $increment;
        $phs['received_on'] = $phs['created_on'] > 0 ? $phs['created_on'] : time();

        $templateString = $this->commerce->getOption('commerce.invoice_reference_template', null, 'INV-{{- increment|str_pad_left(5, \'0\') -}}');
        try {
            $reference = $this->commerce->view()->renderString($templateString, $phs);
        } catch (\modmore\Commerce\Exceptions\ViewException $e) {
            $this->adapter->log(1, 'Could not generate or render invoice_reference_template. ' . get_class($e) . ' with message: ' . $e->getMessage());
            return '';
        }

        $this->set('reference', $reference);
        $this->set('reference_incr', $increment);

        return $reference;
    }

    private function getHighestReferenceIncrement()
    {
        $c = $this->adapter->newQuery('comInvoice');
        $c->select($this->adapter->getSelectColumns('comInvoice', 'comInvoice', '', ['reference_incr']));
        $c->where([
            'test' => $this->get('test'),
            'AND:reference_incr:>' => 0,
        ]);

        if ($this->commerce->getOption('commerce.invoice_increment_reset_yearly', null, false)) {
            $year = $this->get('created_on') > 0
                ? date('Y', $this->get('created_on'))
                : date('Y');
            $c->andCondition([
                'created_on:>=' => mktime(0, 0, 0, 1, 1, $year),
                'AND:created_on:<' => mktime(0, 0, 0, 1, 1, $year + 1)
            ]);
        }

        $c->sortby('reference_incr', 'DESC');
        $c->sortby('created_on', 'DESC');
        $c->sortby('id', 'DESC');

        $c->limit(1);

        $start = (int)$this->adapter->getOption('commerce.invoice_increment_start', null, 1, true) - 1; //-1 to account for $increment++ in calling code

        $c->prepare();
        $query = $c->toSQL();
        $stmt = $this->adapter->query($query);
        if ($stmt && $increment = $stmt->fetchColumn()) {
            return max($increment, $start);
        }

        return $start;
    }

    public function setFromOrder(comOrder $order)
    {
        $this->set('order', $order->get('id'));
        $this->set('created_on', time());
        $this->set('test', $order->get('test'));
        $this->set('currency', $order->get('currency'));
        $this->set('context', $order->get('context'));

        $data = [
            'order' => $order->toArray(),
        ];

        if ($billing = $order->getBillingAddress()) {
            $data['billing_address'] = $billing->toArray();
        }
        if ($shipping = $order->getShippingAddress()) {
            $data['shipping_address'] = $shipping->toArray();
        }

        $data['taxes'] = $order->getTaxTotals();
        $data['state'] = $order->getState();
        $data['status'] = $order->getStatus()->toArray();
        $data['items'] = $this->getItems($order);
        $data['transactions'] = $this->getTransactions($order);
        $data['shipments'] = $this->getShipments($order);
        $data['order_fields'] = $this->getOrderFields($order);

        $this->set('raw_data', $data);
        return $data;
    }

    /**
     * @param comOrder $order
     * @return array
     */
    private function getItems(comOrder $order)
    {
        $items = [];
        foreach ($order->getItems() as $item) {
            $ta = $item->toArray();
            if ($product = $item->getProduct()) {
                $ta['product'] = $product->toArray();
            }
            $ta['adjustments'] = [];
            foreach ($item->getPriceAdjustments(comOrderItemAdjustment::class) as $adj) {
                $ta['adjustments'][] = $adj->toArray();
            }
            $items[] = $ta;
        }

        return $items;
    }

    /**
     * @param comOrder $order
     * @return array
     */
    private function getTransactions(comOrder $order)
    {
        $data = [];
        $transactions = $order->getTransactions();
        foreach ($transactions as $transaction) {
            if ($transaction->isCompleted()) {
                $traa = $transaction->toArray();
                if ($method = $transaction->getMethod()) {
                    $traa['method'] = $method->toArray();
                }
                $data[] = $traa;
            }
        }
        return $data;
    }

    private function getShipments(comOrder $order)
    {
        $data = [];
        $shipments = $order->getShipments();
        foreach ($shipments as $shipment) {
            $sta = $shipment->toArray();
            if ($method = $shipment->getShippingMethod()) {
                $sta['method'] = $method->toArray();
            }
            $data[] = $sta;
        }
        return $data;
    }

    private function getOrderFields(comOrder $order)
    {
        $data = [];
        $fields = $order->getOrderFields();
        foreach ($fields as $fld) {
            $rendered = $fld->renderForCustomer();
            if (!empty($rendered)) {
                $data[$fld->getName()] = $rendered;
            }
        }
        return $data;
    }

    protected function getTemplate()
    {
        $template = $this->get('template');
        if (empty($template)) {
            $template = $this->adapter->getOption('commerce.invoice_template', null, 'invoice/web.twig');
            $this->set('template', $template);
        }
        return $template;
    }
}
