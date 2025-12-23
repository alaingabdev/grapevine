<?php

namespace modmore\Commerce\Gateways;

use Commerce;
use comOrder;
use comPaymentMethod;
use comTransaction;
use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\Field;
use modmore\Commerce\Gateways\Exceptions\TransactionException;
use modmore\Commerce\Gateways\Interfaces\AuthorizationGatewayInterface;
use modmore\Commerce\Gateways\Interfaces\CapturedTransactionInterface;
use modmore\Commerce\Gateways\Interfaces\GatewayInterface;
use modmore\Commerce\Gateways\Manual\CapturedManualTransaction;
use modmore\Commerce\Gateways\Manual\ManualTransaction;
use modmore\Commerce\Pricing\Price;

/**
 * @package modmore\Commerce\Gateways
 */
class Manual implements GatewayInterface, AuthorizationGatewayInterface
{
    private Commerce $commerce;
    private comPaymentMethod $method;
    private bool $useAuthorization;

    public function __construct(Commerce $commerce, comPaymentMethod $method)
    {
        $this->commerce = $commerce;
        $this->method = $method;
        $this->useAuthorization = (bool)$method->getProperty('use_authorization', false);
    }

    /**
     * No need to show anything on a Manual gateway.
     *
     * @param comOrder $order
     * @return string
     */
    public function view(comOrder $order): string
    {
        return '';
    }

    /**
     * The Manual Gateway always returns a successful transaction, using the comTransaction.id as reference.
     *
     * @param comTransaction $transaction
     * @param array $data
     * @return ManualTransaction
     */
    public function submit(comTransaction $transaction, array $data): ManualTransaction
    {
        $transaction->log('Manual payment submitted; marking as ' . ($this->useAuthorization ? 'authorized' : 'paid') . '.', \comTransactionLog::SOURCE_GATEWAY);
        return new ManualTransaction(
            $transaction,
            $this->useAuthorization,
        );
    }

    /**
     * The Manual Gateway always returns a successful transaction, using the comTransaction.id as reference.
     * @param comTransaction $transaction
     *
     * @param array $data
     * @return ManualTransaction
     */
    public function returned(comTransaction $transaction, array $data): ManualTransaction
    {
        return new ManualTransaction(
            $transaction,
            $this->useAuthorization,
        );
    }

    /**
     * No properties needed for the Manual gateway.
     *
     * @param comPaymentMethod $method
     * @return Field[]
     */
    public function getGatewayProperties(comPaymentMethod $method): array
    {
        return [
            new CheckboxField($this->commerce, [
                'name' => 'properties[use_authorization]',
                'label' => $this->commerce->adapter->lexicon('commerce.gateway.use_authorization'),
                'description' => $this->commerce->adapter->lexicon('commerce.gateway.use_authorization.manual_description'),
                'value' => $method->getProperty('use_authorization'),
            ]),
            new CheckboxField($this->commerce, [
                'name' => 'properties[allow_automatic_capture]',
                'label' => $this->commerce->adapter->lexicon('commerce.gateway.manual.allow_automatic_capture'),
                'description' => $this->commerce->adapter->lexicon('commerce.gateway.manual.allow_automatic_capture.description'),
                'value' => $method->getProperty('allow_automatic_capture'),
            ]),
        ];
    }

    public function captureAuthorization(
        comTransaction $transaction,
        Price $amount,
        array $data = []
    ): ManualTransaction {

        if ($transaction->isAuthorized()) {
            $transaction->set('amount', $amount->getInteger());
            $transaction->save();
            return new ManualTransaction(
                $transaction,
                $this->useAuthorization,
                true
            );
        }

        throw new TransactionException('Transaction already captured or not authorized.');
    }
}
