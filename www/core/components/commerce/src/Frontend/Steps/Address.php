<?php

namespace modmore\Commerce\Frontend\Steps;

use modmore\Commerce\Events\AddressValidation;
use modmore\Commerce\Frontend\Requirements\ConceptOrder;
use modmore\Commerce\Frontend\Requirements\UserOrGuest;
use modmore\Commerce\Services\Countries;
use MODX\Revolution\modUser;

class Address extends Step
{
    protected function loadRequirements()
    {
        return [
            new ConceptOrder(),
            new UserOrGuest(),
        ];
    }

    public function process(array $data = array())
    {
        // Make previously entered addresses available as {{ address_TYPE_FIELD }} for use in the form.
        // This is needed because if we rely on the shared {{ TYPE_address.FIELD }}, this also affects the sidebar
        // summary even though the address may not be valid.
        // Also loads addresses used on previous orders if the customer is logged in
        $this->setAddressPlaceholders();

        if (array_key_exists('add_address', $data)) {
            $this->handleSubmit($data);
        }

        // Get a list of countries
        $this->setPlaceholder('countries', $this->getCountries());

        // Output the result
        $this->checkout->output($this, 'frontend/checkout/address.twig');
    }


    public function handleSubmit(array $data)
    {
        // We need the user for previous order addresses
        $user = $this->adapter->getUser();

        // This is set to true if an address is added/updated
        $updated = false;

        // Check if a shipping address was submitted
        // Prior to v1.2.0rc3, this could be value "new" or a numeric value indicating a stored address to use.  Since 1.2.0-rc3,
        // this can also be value "previous" plus a separate value "previous_shipping_address" for easier markup
        $shippingAddress = array_key_exists('shipping_address', $data) ? $data['shipping_address'] : 'new';
        if (
            $shippingAddress === 'previous'
            && array_key_exists('previous_shipping_address', $data)
            && is_numeric($data['previous_shipping_address'])
        ) {
            $shippingAddress = (int)$data['previous_shipping_address'];
        }

        // If the billing_address field is numeric and we have a user, assume it's an address we're re-using
        if (is_numeric($shippingAddress) && $user && $user->get('id') > 0) {
            $address = $this->adapter->getObject('comAddress', [
                'id' => (int)$shippingAddress,
                'user' => $user->get('id'),
            ]);

            if ($address instanceof \comAddress && $this->handleAddress('shipping', $address)) {
                $updated = true;
            }
        }
        elseif ($shippingAddress === 'same') {
            $this->order->removeAddressType('shipping');
        }
        elseif (
            array_key_exists('address', $data)
            && is_array($data['address'])
            && array_key_exists('shipping', $data['address'])
        ) {
            if ($this->handleAddress('shipping', $data['address']['shipping'])) {
                $updated = true;
            }
        }

        // Check for a billing address as well: "same", "new", or "previous" (or integer instead of previous)
        $billingAddress = array_key_exists('billing_address', $data) ? $data['billing_address'] : 'same';
        if (
            $billingAddress === 'previous'
            && array_key_exists('previous_billing_address', $data)
            && is_numeric($data['previous_billing_address'])
        ) {
            $billingAddress = (int)$data['previous_billing_address'];
        }

        // If the billing_address field is numeric and we have a user, assume it's an address we're re-using
        if (is_numeric($billingAddress) && $user && $user->get('id') > 0) {
            $address = $this->adapter->getObject('comAddress', [
                'id' => (int)$billingAddress,
                'user' => $user->get('id'),
            ]);

            if ($address instanceof \comAddress && $this->handleAddress('billing', $address)) {
                $updated = true;
            }
        }
        elseif (
            $billingAddress === 'new'
            || (
                array_key_exists('add_billing_address', $data)
                && (bool)$data['add_billing_address']
            )
        ) {
            // If we selected to add a new address, OR the add_billing_address field was set (from previous form versions), then look at submitted address fields.
            if (array_key_exists('address', $data) && array_key_exists('billing', $data['address'])) {
                if ($this->handleAddress('billing', $data['address']['billing'])) {
                    $updated = true;
                }
            }
        }
        elseif ($billingAddress === 'same') {
            $this->order->removeAddressType('billing');
        }

        if ($updated && !$this->response->hasErrors()) {
            $this->response->setRedirect($this->checkout->getStepLink());
        }
    }

    /**
     * @param string $type billing or shipping
     * @param array|\comAddress $data
     * @return bool
     */
    public function handleAddress($type, $data)
    {
        $type = htmlentities($type, ENT_QUOTES, 'UTF-8');

        // Make sure excess white-space is removed
        if (is_array($data)) {
            $data = array_map(function ($value) {
                // Make sure arrays are not trimmed
                if (is_string($value)) {
                    return trim($value);
                }

                return $value;
            }, $data);
        }

        $newlyAdded = false;

        /** @var \comOrderAddress $address */
        $address = $this->order->getAddress($type);
        if (!$address) {
            $newlyAdded = true;
            $address = $this->adapter->newObject('comOrderAddress');
            $address->set('type', $type);
        }

        if ($data instanceof \comAddress) {
            $address->fromUserAddress($data);
            $data->set('last_used', time());
            $data->save();
        } else {
            $address->fromArray($data);
        }

        // Link to the user, if available
        $user = $this->adapter->getUser();
        $userId = $user ? $user->get('id') : 0;
        if ($user instanceof \modUser || $user instanceof modUser) {
            $address->set('user', $userId);
        }

        if (!$this->validate($type, $address)) {
            $values = $address->toArray();
            foreach ($values as $key => $value) {
                $this->setPlaceholder('address_' . $type . '_' . $key, $value);
            }
            // Set a generic error message as well, to show in the right place.
            $this->response->addError($this->adapter->lexicon('commerce.address_validation.form_has_errors', ['type' => $this->adapter->lexicon('commerce.' . $type . '_address')]));

            // Make sure the new address form is selected, as that will contain the address that failed validation regardless of initial source
            $this->setPlaceholder('address_' . $type . '_id', 'new');

            return false;
        }

        // Save the address if the customer wants it to
        if ($userId > 0 && is_array($data) && array_key_exists('remember', $data) && $data['remember']) {
            /** @var \comAddress $userAddress */
            $userAddress = $this->adapter->newObject('comAddress');
            $userAddress->fromArray($data);
            $userAddress->set('user', $userId);
            $userAddress->set('type', $type);
            $userAddress->set('last_used', time());
            $userAddress->set('remember', true);
            $userAddress->save();

            $address->set('user_address', $userAddress->get('id'));
        }

        $address->save();

        // Add it to the order; this handles fires all sorts of events
        $this->order->addAddress($address, $type);

        // Add a response message
        $typeLexicon = $this->adapter->lexicon('commerce.' . $type . '_address');
        if ($newlyAdded) {
            $this->response->setMessage($this->adapter->lexicon('commerce.added_address_to_order', ['type' => $typeLexicon]));
        } else {
            $this->response->setMessage($this->adapter->lexicon('commerce.updated_order_address', ['type' => $typeLexicon]));
        }
        return true;
    }

    /**
     * @param array $addresses
     */
    public function handleAddresses(array $addresses)
    {
        foreach ($addresses as $type => $data) {
            $this->handleAddress($type, $data);
        }
    }

    public function getCountries()
    {
        $output = array();

        $countries = Countries::getList();
        foreach ($countries as $code => $country) {
            $output[$code] = array(
                'iso' => $code,
                'name' => $country['name'],
                'shortname' => $country['name'],
                'longname' => $country['name'],
                'alpha3_code' => $country['alpha3_code'],
            );
        }

        return $output;
    }

    public function setAddressPlaceholders()
    {
        $shippingAddress = $this->order->getShippingAddress();
        $billingAddress = $this->order->getBillingAddress();
        $expectedAddress = $this->order->getExpectedAddress();
        $expectedValues = $expectedAddress instanceof \comOrderAddress ? $expectedAddress->toArray() : [];

        // Set placeholders for the shipping address
        if ($shippingAddress instanceof \comOrderAddress) {
            $shippingValues = $shippingAddress->toArray();
            foreach ($shippingValues as $key => $value) {
                $this->setPlaceholder('address_shipping_' . $key, $value);
            }
        } else {
            foreach ($expectedValues as $key => $value) {
                $this->setPlaceholder('address_shipping_' . $key, $value);
            }
        }

        // Set placeholders for the billing address
        if ($billingAddress instanceof \comOrderAddress) {
            $billingValues = $billingAddress->toArray();
            foreach ($billingValues as $key => $value) {
                $this->setPlaceholder('address_billing_' . $key, $value);
            }
        } else {
            foreach ($expectedValues as $key => $value) {
                $this->setPlaceholder('address_billing_' . $key, $value);
            }
        }


        // Get previously used addresses if we have a user
        $user = $this->adapter->getUser();
        $types = ['billing', 'shipping'];

        foreach ($types as $type) {
            $addresses = [];
            $ids = [];

            if ($user && $user->get('id') > 0) {
                $c = $this->adapter->newQuery('comAddress');
                $c->select($this->adapter->getSelectColumns('comAddress', 'comAddress'));
                $c->where([
                    'user' => $user->get('id'),
                    'type' => $type,
                    'remember' => true,
                ]);

                foreach ($this->adapter->getIterator('comAddress', $c) as $address) {
                    $addresses[] = $address->toArray('', false, true);
                    $ids[] = $address->get('id');
                }
            }

            // Make the previous address available
            $this->setPlaceholder('previously_used_' . $type, $addresses);

            // For the billing type, see if this is a new address or not.
            $chosenAddress = $type === 'billing' ? $billingAddress : $shippingAddress;
            if (
                $chosenAddress instanceof \comOrderAddress
                && !in_array($chosenAddress->get('user_address'), $ids, true)
            ) {
                $this->setPlaceholder('address_' . $type . '_id', 'new');
            }
        }

        if ($shippingAddress && $billingAddress && $billingAddress->get('id') === $shippingAddress->get('id')) {
            $this->setPlaceholder('address_billing_id', 'same');
        } elseif (!$shippingAddress && !$billingAddress) {
            $this->setPlaceholder('address_billing_id', 'same');
        }

        return true;
    }

    public function validate($type, \comOrderAddress $address)
    {
        /** @var AddressValidation $event */
        $event = $this->commerce->dispatcher->dispatch(\Commerce::EVENT_ADDRESS_VALIDATE, new AddressValidation($address, $type));

        if (!$event->hasAnyErrors()) {
            return true;
        }

        if ($event->hasMessages()) {
            $messages = $event->getMessages();
            foreach ($messages as $message) {
                $this->response->addError($message);
            }
        }

        if ($event->hasFieldErrors()) {
            $errors = $event->getFieldErrors();
            foreach ($errors as $error) {
                $this->response->addError($error->getMessage(), 400, $error->getField());
                $this->setPlaceholder('error_' . $type . '_' . $error->getField(), $error->getMessage());
            }
        }

        return false;
    }
}
