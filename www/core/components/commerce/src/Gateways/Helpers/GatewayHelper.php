<?php

namespace modmore\Commerce\Gateways\Helpers;

use comOrder;
use comTransaction;
use modmore\Commerce\Adapter\AdapterInterface;

class GatewayHelper
{
    /**
     * Generates the notification URL for webhook support
     *
     * @param comTransaction $transaction
     * @return mixed|string
     */
    public static function getNotifyURL(comTransaction $transaction)
    {
        $notifyUrl = $transaction->commerce->config['assets_url']  . 'notify.php?transaction=' . $transaction->get('id');
        return self::fixRelativeUrl($transaction->adapter, $notifyUrl);
    }

    /**
     * Generates the notification URL for webhook support
     *
     * @param \comPaymentMethod $method
     * @return mixed|string
     */
    public static function getSharedNotifyURL(\comPaymentMethod $method)
    {
        $notifyUrl = $method->commerce->config['assets_url']  . 'notify.php?method=' . $method->get('id');
        return self::fixRelativeUrl($method->adapter, $notifyUrl);
    }

    /**
     * If needed, prepends the proper site_url to the URL.
     *
     * @param AdapterInterface $adapter
     * @param string $url
     * @return string
     */
    private static function fixRelativeUrl(AdapterInterface $adapter, string $url): string
    {
        if (strpos($url, 'http') !== 0) {
            $url = $adapter->getOption('site_url') . ltrim($url, '/');
            $baseUrl = $adapter->getOption('base_url');
            // Prevent duplicate subfolders
            if ($baseUrl !== '/') {
                $replace = trim($baseUrl, '/') . '/' . trim($baseUrl, '/');
                $replaceWith = trim($baseUrl, '/');
                $url = str_replace($replace, $replaceWith, $url);
            }
        }
        return $url;
    }

    public static function getReturnUrl(comTransaction $transaction)
    {
        $checkoutResource = $transaction->commerce->getOption('commerce.checkout_resource', null, 3);
        return $transaction->commerce->adapter->makeResourceUrl($checkoutResource, '', [
            'step' => 'payment',
            'transaction' => $transaction->get('id'),
        ], 'full');
    }

    public static function getDescription(comOrder $order)
    {
        $idOrRef = $order->get('reference');
        if (empty($idOrRef)) {
            $idOrRef = '#' . $order->get('id');
        }
        return $order->adapter->lexicon('commerce.transaction_description', [
            'order' => $idOrRef,
            'site_name' => $order->commerce->getOption('site_name')
        ]);
    }

    public static function getCancelUrl(comTransaction $transaction)
    {
        $checkoutResource = $transaction->commerce->getOption('commerce.checkout_resource', null, 3);
        return $transaction->commerce->adapter->makeResourceUrl($checkoutResource, '', [
            'transaction' => $transaction->get('id'),
            'cancel_transaction' => 1,
        ], 'full');
    }

    /**
     * Normalizes names, passed by reference, so firstName, lastName and fullName are all filled appropriately.
     *
     * @param string $firstName
     * @param string $lastName
     * @param string $fullName
     */
    public static function normalizeNames(&$firstName, &$lastName, &$fullName)
    {
        if (empty($firstName) && empty($lastName) && !empty($fullName)) {
            $tmpName = explode(' ', $fullName);
            $firstName = array_shift($tmpName);
            $lastName = implode(' ', $tmpName);
        } elseif (empty($fullName) && !empty($firstName) && !empty($lastName)) {
            $fullName = $firstName . ' ' . $lastName;
        }
    }
}
