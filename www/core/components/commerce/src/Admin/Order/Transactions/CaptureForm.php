<?php

namespace modmore\Commerce\Admin\Order\Transactions;

use comTransaction;
use modmore\Commerce\Admin\Widgets\Form\DescriptionField;
use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\NumberField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Number;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;
use modmore\Commerce\Admin\Widgets\FormWidget;
use modmore\Commerce\Gateways\Exceptions\TransactionException;
use modmore\Commerce\Gateways\Interfaces\AuthorizationGatewayInterface;
use modmore\Commerce\Pricing\Price;

/**
 * Class Form
 * @package modmore\Commerce\Admin\Order\Transactions
 *
 * @property $record \comTransaction
 */
class CaptureForm extends FormWidget
{
    protected $classKey = 'comTransaction';
    public $key = 'capture-transaction-form';
    public $title = '';

    /** @var comTransaction */
    protected $record;

    public function getFields(array $options = array())
    {
        $fields = [];

        $order = $this->adapter->getObject('comOrder', [
            'id' => (int)$this->record->get('order'),
            'test' => $this->commerce->isTestMode(),
        ]);
        if (!$order) {
            throw new \RuntimeException('Invalid request, missing order.');
        }

        if (!$this->record->isAuthorized()) {
            throw new \RuntimeException('Transaction is not an authorization.');
        }

        $fields[] = new HiddenField($this->commerce, [
            'name' => 'id',
            'validation' => [
                new Required(),
            ]
        ]);

        $fields[] = new DescriptionField($this->commerce, [
            'description' => $this->adapter->lexicon('commerce.capture_transaction.description')
        ]);

        $fields[] = new NumberField($this->commerce, [
            'name' => 'do_capture_amount',
            'input_class' => 'commerce-field-currency',
            'label' => $this->adapter->lexicon('commerce.capture_amount'),
            'description' => $this->adapter->lexicon('commerce.capture_amount.description'),
            'validation' => [
                new Number(0, $this->record->get('amount_chargeable')),
            ],
            'value' => $order->get('total_due'),
        ]);

        $fields[] = new TextField($this->commerce, [
            'name' => 'do_capture_note',
            'label' => $this->adapter->lexicon('commerce.capture_note'),
            'description' => $this->adapter->lexicon('commerce.capture_note.description'),
        ]);

        return $fields;
    }

    public function getFormAction(array $options = array()): string
    {
        return $this->adapter->makeAdminUrl('order/transactions/capture', ['id' => $this->record->get('id'), 'order' => $this->record->get('order')]);
    }

    public function handleSubmit(array $values)
    {
        $order = $this->adapter->getObject('comOrder', [
            'id' => (int)$this->record->get('order'),
            'test' => $this->commerce->isTestMode(),
        ]);
        if (!$order) {
            return $this->renderError('Order not found.');
        }

        $method = $this->record->getMethod();
        if (!$method) {
            return $this->renderError('Payment method not found.');
        }
        $gateway = $method->getGatewayInstance();
        if (!($gateway instanceof AuthorizationGatewayInterface)) {
            return $this->renderError('Gateway does not support auth/capture flows.');
        }

        if (!$this->validate($values)) {
            $values['hasErrors'] = 1;
            return $this->generateForm($values);
        }

        $this->record->log('Attempting charge for ' . $this->commerce->formatValue((int)$values['do_capture_amount'], 'financial') . ' from dashboard with note: "' . $values['do_capture_note'] . '"', \comTransactionLog::SOURCE_DASHBOARD);

        $result = $gateway->captureAuthorization(
            $this->record,
            new Price($this->record->getCurrency(), (int)$values['do_capture_amount']),
            [
                'source' => 'admin',
                'note' => (string)($values['do_capture_note'] ?? ''),
            ]
        );

        $expires = $result->getAuthorizationExpiration();
        $this->record->set('amount_authorized_expires', $expires ? $expires->getTimestamp() : 0);
        $this->record->set('amount_chargeable', $result->getAmountChargeable());
        $this->record->set('amount_charged', $result->getAmountCharged());

        $this->record->setProperties($result->getExtraInformation());
        $success = false;
        if ($result->getAmountCharged() > 0) {
            $this->record->set('amount', $result->getAmountCharged());
            $this->record->markCompleted();
            $success = true;
        } else {
            $this->record->markFailed('Failed to charge authorization, see log for details.');
        }

        $this->record->save();
        $order->calculate();

        if (!$success) {
            return $this->renderError('Failed charging authorization. Payment not received');
        }
        return $this->commerce->view()->render('admin/widgets/messages/success.twig', [
            'message' => 'Captured authorization', // @todo i18n
        ]);
    }

    private function renderError(string $message)
    {
        return $this->commerce->view()->render('admin/widgets/messages/failure.twig', [
            'message' => $message
        ]);
    }
}
