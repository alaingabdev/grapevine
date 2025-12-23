<?php

namespace modmore\Commerce\Modules\Cart;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\TextField;
use modmore\Commerce\Events\AddressValidation;
use modmore\Commerce\Events\Checkout;
use modmore\Commerce\Frontend\Steps\Step;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Dispatcher\EventDispatcher;

class UserProfileAddress extends BaseModule
{
    protected $userToAddressMap = [];
    protected $addressToUserMap = [];
    protected $addresses = [];
    protected $order;

    public function getName()
    {
        return 'commerce.module.userprofileaddress';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.userprofileaddress.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_CHECKOUT_BEFORE_STEP, array($this, 'processEvent'));

        if ($this->getConfig('update_profile_address')) {
            $dispatcher->addListener(\Commerce::EVENT_ADDRESS_VALIDATE, array($this, 'validateEvent'));
        }

        $this->userToAddressMap = [
            'fullname' => 'fullname',
            'email' => 'email',
            'phone' => 'phone',
            'mobilephone' => 'mobile',
            'address' => 'address1:address2:address3',
            'city' => 'city',
            'zip' => 'zip',
            'state' => 'state',
            'country' => 'country',
            'comment' => 'notes',
        ];
        $this->addressToUserMap = array_flip($this->userToAddressMap);

        $addresses = $this->getConfig('prefill_address_types');
        $this->addresses = array_map('trim', explode(',', $addresses));
    }

    public function getModuleConfiguration(\comModule $module)
    {
        $fields = [];

        $fields[] = new TextField($this->commerce, [
            'name' => 'properties[prefill_address_types]',
            'label' => $this->adapter->lexicon('commerce.module.userprofileaddress.prefill_address_types'),
            'description' => $this->adapter->lexicon('commerce.module.userprofileaddress.prefill_address_types.description'),
            'value' => $module->getProperty('prefill_address_types', 'shipping, billing')
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[update_profile_address]',
            'label' => $this->adapter->lexicon('commerce.module.userprofileaddress.update_profile_address'),
            'description' => $this->adapter->lexicon('commerce.module.userprofileaddress.update_profile_address.description'),
            'value' => $module->getProperty('update_profile_address', 'shipping')
        ]);

        return $fields;
    }

    public function processEvent(Checkout $event)
    {
        $order = $event->getOrder();

        // If we already have an address, stop here.
        if ($order->hasAddress()) {
            return;
        }

        $this->order = $order;

        // Get the step so we can set placeholders
        $step = $event->getStep();

        // See if we have a user and profile
        $user = $this->adapter->getUser();
        if ($user && $profile = $user->getOne('Profile')) {
            $step->setPlaceholder('user_profile_address_prefilled', 1);

            foreach ($this->userToAddressMap as $userKey => $addressKey) {
                $value = $profile->get($userKey);
                if (!empty($value)) {
                    if (strpos($addressKey, ':') !== false) {
                        $addressKeyParts = explode(':', $addressKey);
                        $values = explode("\n", $value);

                        foreach ($values as $i => $value) {
                            $key = isset($addressKeyParts[$i]) ? $addressKeyParts[$i] : false;
                            if ($key) {
                                $this->_setValue($step, $key, $value);
                            }
                        }
                    } else {
                        $this->_setValue($step, $addressKey, $value);
                    }
                }
            }
        }
    }

    // phpcs:ignore PSR2.Methods.MethodDeclaration.Underscore
    protected function _setValue(Step $step, $key, $value)
    {
        if ($this->order instanceof \comOrder) {
            $this->order->setExpectedAddress([
                $key => $value,
            ]);
        }
        foreach ($this->addresses as $addressType) {
            $step->setPlaceholder('address_' . $addressType . '_' . $key, $value);
        }
    }

    public function validateEvent(AddressValidation $event)
    {
        if ($event->hasAnyErrors()) {
            return;
        }

        $address = $event->getAddress();
        if ($address->getProperty('update_profile', false)) {
            $user = $this->adapter->getUser();
            if ($user && $profile = $user->getOne('Profile')) {
                foreach ($this->addressToUserMap as $addressKey => $userKey) {
                    if (strpos($addressKey, ':') !== false) {
                        $addressKeyParts = explode(':', $addressKey);
                        $value = [];

                        foreach ($addressKeyParts as $addressKeyPart) {
                            $value[] = $address->get($addressKeyPart);
                        }

                        $profile->set($userKey, implode("\n", $value));
                    } else {
                        $value = $address->get($addressKey);
                        $profile->set($userKey, $value);
                    }
                }
                $profile->save();
            }
        }
    }
}
