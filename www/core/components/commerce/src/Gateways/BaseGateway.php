<?php

namespace modmore\Commerce\Gateways;

use comOrder;
use comTransaction;
use modmore\Commerce\Adapter\AdapterInterface;
use modmore\Commerce\Gateways\Exceptions\TransactionException;
use modmore\Commerce\Gateways\Helpers\GatewayHelper;
use modmore\Commerce\Gateways\Interfaces\GatewayInterface;
use modmore\Commerce\Gateways\Interfaces\TransactionInterface;
use modmore\Commerce\Gateways\Interfaces\WebhookTransactionInterface;
use modmore\Commerce\Gateways\Omnipay\OmnipayGateway;
use Omnipay\Common\AbstractGateway;
use Omnipay\Common\CreditCard;
use Omnipay\Common\Item;
use Omnipay\Common\Message\AbstractResponse;
use Omnipay\Common\Message\ResponseInterface;

/**
 * The base Gateway class, defining some primal functionality and what methods are available by default.
 *
 * These gateways will interact with
 *
 * Class BaseGateway
 * @package modmore\Commerce\Gateways
 * @deprecated Use Omnipay\Gateway or a custom GatewayInterface implementation
 */
class BaseGateway extends OmnipayGateway
{
    /**
     * The name of the Omnipay gateway this Commerce gateway implements. This gets passed to Omnipay::create.
     */
    protected $omnipayGateway = false;

    /**
     * @var \Commerce
     */
    protected $commerce;
    /**
     * @var AdapterInterface
     */
    protected $adapter;

    /**
     * The comPaymentMethod object currently using this gateway class.
     *
     * @var \comPaymentMethod
     */
    protected $method;

    /**
     * @var \comTransaction
     */
    protected $transaction;
    /**
     * @var \comOrder
     */
    protected $order;

    /**
     * @var AbstractGateway
     */
    protected $instance;

    /**
     * @param \Commerce $commerce
     * @param \comPaymentMethod $method
     */
    public function __construct(\Commerce $commerce, \comPaymentMethod $method)
    {
        $this->gatewayName = $this->omnipayGateway;
        parent::__construct($commerce, $method);
    }

    public function view(comOrder $order)
    {
        return $this->getPaymentForm($order);
    }

    public function submit(comTransaction $transaction, array $data)
    {
        $this->setTransaction($transaction);
        $response = $this->purchase($data);
        if ($response instanceof ResponseInterface) {
            return OmnipayGateway::responseToTransaction($response);
        }
        throw new TransactionException('purchase() not implemented in legacy gateway');
    }

    public function returned(comTransaction $transaction, array $data)
    {
        $this->setTransaction($transaction);
        $response = $this->completePurchase($data);
        if ($response instanceof ResponseInterface) {
            return OmnipayGateway::responseToTransaction($response);
        }
        throw new TransactionException('completePurchase() not implemented in legacy gateway');
    }

    public function webhook(comTransaction $transaction, array $data)
    {
        $this->setTransaction($transaction);
        $response = $this->handleNotification($data);
        if ($response instanceof ResponseInterface) {
            return OmnipayGateway::responseToTransaction($response);
        }
        throw new TransactionException('handleNotification() not implemented in legacy gateway');
    }

    /**
     * @deprecated Transactions are now passed into the relevant methods instead.
     * @param \comTransaction $transaction
     */
    public function setTransaction(\comTransaction $transaction)
    {
        $this->transaction = $transaction;
        $this->order = $this->transaction->getOrder();
    }

    /**
     * The getPaymentForm method can be used by derivative payment gateways to add additional markup and scripting
     * to the checkout form. This is injected inline in the payment methods, so should be taken care off to not
     * block the page rendering (especially in the case of external js libraries) and should be as library agnostic
     * as reasonably possible.
     *
     * For an example of how this could be used see the Stripe gateway.
     *
     * @param \comOrder $order
     * @return string
     * @deprecated
     * @see GatewayInterface::view()
     */
    public function getPaymentForm(\comOrder $order)
    {
        return '';
    }

    /**
     * The Purchase method attempts to charge a customer. This acts as a proxy to the OmniPay Gateway's purchase()
     * method, while automatically injecting the right options (including payment amount, address details etc).
     *
     * @param array $options
     * @return bool|ResponseInterface
     */
    public function purchase(array $options = [])
    {
        if ($this->instance->supportsPurchase()) {
            $options = $this->preparePurchaseOptions($options);
            try {
                return $this->instance->purchase($options)->send();
            } catch (\Exception $e) {
                throw new TransactionException($e->getMessage(), $e->getCode(), $e);
            }
        }
        return false;
    }

    /**
     * The completePurchase method is called to verify a transaction in your typical two-step payment gateway where
     * step 1 is the transaction set up through purchase(), followed by an off-site redirect, and then the user
     * being redirected back to the site where this method is called.
     *
     * This method will automatically make the transaction as successful if the payment response was successful.
     *
     * @param array $options
     * @return bool|AbstractResponse
     */
    public function completePurchase(array $options = [])
    {
        if ($this->instance->supportsCompletePurchase()) {
            $options = $this->preparePurchaseOptions($options);
            /** @var AbstractResponse $response */
            try {
                return $this->instance->completePurchase($options)->send();
            } catch (\Exception $e) {
                throw new TransactionException($e->getMessage(), $e->getCode(), $e);
            }
        }
        return false;
    }

    /**
     * Handles webhook/notify url responses. The $data array contains any GET or POST variables that might have been
     * passed along, while transaction and order information is available in $this->transaction and $this->order.
     *
     * Not every gateway has to implement this feature. Gateways like PayPal redirect the user back to the site with
     * a few added url parameters for verification, and gateways like Stripe are confirmed immediately in the purchase()
     * call. Gateways that do need to handle notifications are those that might take longer to confirm (bitcoin, bank
     * transfer, direct debit) which happens asynchronously to the users visit.
     *
     * This method is assumed to check the status of the transaction, and if it was successful (or the status is
     * different from the stored status) to update that. The $this->markTransactionSuccessful method is provided
     * as recommended convenience method to consistently mark transactions paid.
     *
     * After a transaction is marked paid, $order->calculate() needs to be called which will progress it to the next
     * status where necessary.
     *
     * @param array $data
     * @return bool|\Omnipay\Common\Message\AbstractResponse
     * @deprecated
     * @see WebhookTransactionInterface
     */
    public function handleNotification(array $data = array())
    {
        return true;
    }

    /**
     * Prepares an array containing all information necessary to tell OmniPay to charge the customer. This includes
     * the transaction amount, items in the order, a description etc.
     *
     * @param array $options
     * @return array
     * @deprecated
     * @see OmnipayGateway::_prepareRequestOptions()
     */
    public function preparePurchaseOptions(array $options = [])
    {
        return $this->_prepareRequestOptions($this->transaction, $options);
    }

    /**
     * Generates the OmniPay "CreditCard" object (array), that really just contains the billing details
     * in this case. Theoretically, this object could also include raw credit card details, however that would make
     * PCI DSS compliance a royal pain in the butt, so we actively discourage that and do not provide out of the box
     * support for stuff like that.
     *
     * @param array $options
     * @return CreditCard
     * @deprecated
     * @see OmnipayGateway::_prepareCard()
     */
    public function preparePurchaseCard(array $options = [])
    {
        return $this->_prepareCard($this->order);
    }

    /**
     * @param $firstname
     * @param $lastname
     * @param $name
     * @deprecated
     */
    protected function normalizeNames(&$firstname, &$lastname, &$name)
    {
        GatewayHelper::normalizeNames($firstname, $lastname, $name);
    }

    /**
     * Turns the list of order items into an Omnipay specific format that can be used in certain gateways (for example
     * in PayPal Express) to show a list of the order items that are included.
     *
     * The shipping costs are automatically added as additional item as well to ensure the calculation is correct.
     *
     * @param array $options
     * @return array[]|Item[]
     * @deprecated
     * @see OmnipayGateway::_prepareItems()
     */
    public function preparePurchaseItems(array $options = [])
    {
        return $this->_prepareItems($this->order);
    }

    /**
     * @param \comOrderItem $item
     * @param array $options
     * @return Item
     * @deprecated
     * @see OmnipayGateway::_prepareItem()
     */
    protected function getItemItem(\comOrderItem $item, array $options = [])
    {
        return $this->_prepareItem($item);
    }

    /**
     * @param \comOrderShipment $shipment
     * @param array $options
     * @return null|Item
     * @deprecated
     * @see OmnipayGateway::_prepareShipmentItem()
     */
    protected function getShipmentItem(\comOrderShipment $shipment, array $options = [])
    {
        return $this->_prepareShipmentItem($shipment);
    }

    /**
     * @param array $options
     * @return null|Item
     * @deprecated
     * @see OmnipayGateway::_prepareTransactionItem()
     */
    protected function getTransactionItem(array $options = [])
    {
        return $this->_prepareTransactionItem($this->order);
    }

    /**
     * Allows a refund to be processed via the payment gateway. Currently not fully implemented.
     *
     * @param array $options
     * @return bool|\Omnipay\Common\Message\RequestInterface
     * @deprecated Will be (re-)implemented in the future as a new GatewayInterface
     */
    public function refund(array $options = [])
    {
        if ($this->instance->supportsRefund()) {
            return $this->instance->refund($options);
        }
        return false;
    }

    /**
     * Used for getting properties (gateway settings) that have been set, but can also retrieve other information
     * that is stored in the payment method properties. Shorthand for $this->method->getProperty.
     *
     * @param string $key
     * @param null $default
     * @return null
     * @deprecated Use $this->method->getProperty, or $(this->)transaction->getProperty.
     */
    public function getProperty($key, $default = null)
    {
        return $this->method->getProperty($key, $default);
    }

    /**
     * Returns the comPaymentMethod used by the gateway.
     *
     * @return \comPaymentMethod
     * @deprecated
     */
    public function getMethod()
    {
        return $this->method;
    }

    /**
     * No longer used; remove from code.
     *
     * @param ResponseInterface $response
     * @deprecated No longer needed; simply return a TransactionInterface from the right method that's marked as successful
     */
    public function markTransactionSuccessful(ResponseInterface $response)
    {
        // Gateways no longer need to do any succesful/failure processing; they just need to return their response.
    }

    /**
     * No longer used; remove from code.
     *
     * @param AbstractResponse $response
     * @deprecated No longer needed; simply return a TransactionInterface from the right method that's marked as cancelled
     */
    public function markTransactionCancelled(AbstractResponse $response)
    {
        // Gateways no longer need to do any cancellation processing; they just need to return their response.
    }

    /**
     * Extract important information about the payment that should be stored with the transaction properties.
     *
     * Return an array of key => value pairs.
     *
     * @param ResponseInterface $response
     * @return array
     * @deprecated This is now transaction-specific, per TransactionInterface->getExtraInformation
     * @see TransactionInterface::getExtraInformation()
     */
    public function getTransactionInfo(ResponseInterface $response)
    {
        return [];
    }

    /**
     * @return mixed|string
     * @deprecated
     * @see GatewayHelper::getNotifyURL()
     */
    public function getNotifyUrl()
    {
        return GatewayHelper::getNotifyURL($this->transaction);
    }
}
