<?php

/**
 * EU VAT Module for Commerce
 *
 * This module will calculate the VAT rate for a product, given the EU VAT regulations of 2015. This primarily affects
 * digital products (software, ebooks etc) as for physical goods you would typically calculate the local VAT rate,
 * rather than the recipients' VAT rate.
 */

namespace modmore\Commerce\Modules\AddressValidation;

use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\DescriptionField;
use modmore\Commerce\Admin\Widgets\Form\SectionField;
use modmore\Commerce\Events\AddressValidation;
use modmore\Commerce\Modules\BaseModule;
use Psr\Cache\CacheItemPoolInterface;
use modmore\Commerce\Dispatcher\EventDispatcher;
use GuzzleHttp\Client;

class EUVatValidator extends BaseModule
{
    public $isoEuCountries = ['BE', 'BG', 'CZ', 'DK', 'DE', 'EE', /*'EL' is not iso */ 'GR', 'ES', 'FR', 'HR', 'IE', 'IT', 'CY', 'LV', 'LT', 'LU', 'HU', 'MT', 'NL', 'AT', 'PL', 'PT', 'RO', 'SI', 'SK', 'FI', 'SE', /* 'UK' is not iso ,*/ 'GB' ];

    public const WSDL = 'http://ec.europa.eu/taxation_customs/vies/checkVatService.wsdl';

    public const UK_ENDPOINT = 'https://api.service.hmrc.gov.uk/organisations/vat/check-vat-number/lookup/';
    public const UK_ENDPOINT_SANDBOX = 'https://test-api.service.hmrc.gov.uk/organisations/vat/check-vat-number/lookup/';

    public function getName()
    {
        return 'commerce.module.euvatvalidator';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.euvatvalidator.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_ADDRESS_VALIDATE, [$this, 'validate'], 6);
    }

    public function getModuleConfiguration(\comModule $module)
    {
        $fields = [];

        $fields[] = new SectionField($this->commerce, [
            'label' => $this->adapter->lexicon('commerce.vat_registration_uk_vat_test_mode'),
        ]);

        $fields[] = new DescriptionField($this->commerce, [
            'description' => $this->adapter->lexicon('commerce.vat_registration_uk_vat_description'),
            'raw' => true,
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[use_sandbox]',
            'value' => $module->getProperty('use_sandbox'),
            'label' => $this->adapter->lexicon('commerce.vat_registration_uk_vat_use_sandbox'),
        ]);

        return $fields;
    }


    private $errorMessage;

    public function validate(AddressValidation $event)
    {
        $address = $event->getAddress();

        // Only run when the country is set to be in the EU
        // Note that this is the **ISO** code (e.g. GR and GB)
        $country = strtoupper($address->get('country'));
        if (!in_array($country, $this->isoEuCountries, true)) {
            return;
        }

        // Grab the entered VAT registration
        $vatRegistration = strtoupper($address->getProperty('vat_registration'));
        if (!empty($vatRegistration)) {
            // Because someone decided it was a good idea for EU VAT purposes to use EL instead of ISO code GR for Greece, fix this:
            // Previously, we also had to do this for the UK/GB because VIES expected "UK" while ISO is "GB" - but no more!
            if ($country === 'GR') {
                $country = 'EL';
            }

            // Make sure the country code matches the selected country
            if (strpos($vatRegistration, $country) !== 0) {
                $event->addFieldError('vat_registration', $this->adapter->lexicon('commerce.vat_registration_countrymismatch'));
                $event->addFieldError('country', $this->adapter->lexicon('commerce.vat_registration_countrymismatch'));
                return;
            }

            // Check against the VIES or HMRC database or a cached copy of that data
            $normalised = $this->normaliseNumber($vatRegistration, $country);
            $result = $this->checkRegistration($country, $normalised);
            if ($result->isValid()) {
                $address->setProperty('vat_registration', $country . $normalised);
                $address->setProperty('vat_registration_valid', true);
                $address->setProperty('vat_registration_checked_on', $result->getCheckedOn()->format('Y-m-d'));
                $address->setProperty('vat_registration_name', $result->getCompanyName());
            } else {
                $event->addFieldError('vat_registration', $this->adapter->lexicon($this->errorMessage ?: 'commerce.vat_registration_invalid'));
            }
        }
    }

    public function checkRegistration(string $country, string $registration): EUVatValidatorResult
    {
        $data = null;
        /** @var CacheItemPoolInterface $pool */
        $pool = $this->adapter->getCacheService('commerce_euvatregistration_check');
        $cachedItem = $pool->getItem($country . '-' . $registration);
        if ($cachedItem->isHit()) {
            $data = $cachedItem->get();
        }

        if (empty($data)) {
            if ($country === 'GB') {
                $data = $this->checkUKVAT($registration);
            } else {
                $data = $this->checkVIES($country, $registration);
            }

            if (is_array($data)) {
                $cachedItem->set($data);
                $cachedItem->expiresAt(new \DateTime('+ 2 weeks'));
                $pool->save($cachedItem);
            }
        }

        if (!is_array($data)) {
            return new EUVatValidatorResult(false, new \DateTimeImmutable());
        }

        return EUVatValidatorResult::fromRawData($data);
    }

    private function checkUKVAT(string $registration): ?array
    {
        // Remove GB country indicator prefix, only the numbers should be passed to the API
        if (strpos($registration, 'GB') === 0) {
            $registration = substr($registration, 2);
        }
        $sandbox = (bool)$this->getConfig('use_sandbox', false);

        $client = new Client();
        $url = ($sandbox ? self::UK_ENDPOINT_SANDBOX : self::UK_ENDPOINT) . urlencode($registration);

        $res = $client->get($url, [
            'headers' => [
                'Accept' => 'application/json'
            ],
            'connect_timeout' => 2,
            'timeout' => 5,
            'http_errors' => false,
        ]);

        $statusCode = $res->getStatusCode();

        $resBody = (string)$res->getBody();

        if ($statusCode === 200) {
            $jsonRes = json_decode($resBody, true);
            return [
                'countryCode' => (string)$jsonRes['target']['address']['countryCode'],
                'vatNumber' => (string)$jsonRes['target']['vatNumber'],
                'requestDate' => (string)$jsonRes['processingDate'],
                'valid' => true,
                'name' => htmlentities((string)$jsonRes['target']['name'], ENT_QUOTES, 'UTF-8'),
            ];
        }

        // Issue connecting, could be due to authentication or server errors on HMRC's end
        if (in_array($statusCode, [500, 401, 403])) {
            $this->errorMessage = 'commerce.vat_registration_uk_vat_unavailable';
            $this->adapter->log(1, 'Connection issue while validating UK VAT number "' . $registration . '": ' . $resBody);
            return null;
        }

        // Anything else is unexpected or an invalid number
        $this->errorMessage = 'commerce.vat_registration_invalid';
        $this->adapter->log(1, 'Failed validating UK VAT number "' . $registration . '": ' . $resBody);
        return null;
    }

    private function checkVIES(string $country, string $registration): ?array
    {
        try {
            $client = new \SoapClient(self::WSDL, ['trace' => true]);
        } catch (\Exception $e) {
            $this->errorMessage = 'commerce.vat_registration_soap_unavailable';
            $this->adapter->log(1, 'Exception instantiating SoapClient to check VAT registration number: ' . $e->getMessage() . ' - Trace: ' . $e->getTraceAsString());
            return null;
        }

        // Ask VIES if it's valid
        try {
            $response = $client->checkVat(['countryCode' => $country, 'vatNumber' => $registration]);
            return [
                'countryCode' => (string)$response->countryCode,
                'vatNumber' => (string)$response->vatNumber,
                'requestDate' => (string)$response->requestDate,
                'valid' => (bool)$response->valid,
                'name' => htmlentities((string)$response->name, ENT_QUOTES, 'UTF-8'),
            ];
        } catch (\SoapFault $e) {
            if ($e->getMessage() === 'MS_UNAVAILABLE') {
                $this->errorMessage = 'commerce.vat_registration_ms_unavailable';
            } else {
                $this->errorMessage = 'commerce.vat_registration_ms_unexpected_error'; //Unable to verify VAT registration due to VIES web service error ' . $e->getMessage());
                $this->adapter->log(1, 'Exception validating EU VAT registration with SoapFault Exception: ' . $e->getMessage() . ' - Trace: ' . $e->getTraceAsString());
            }
        }

        return null;
    }

    public function normaliseNumber($vatRegistration, $country)
    {
        // Remove all non-alphanumeric characters
        $vatRegistration = preg_replace("/[^A-Za-z0-9]/", '', $vatRegistration);
        // Uppercase for consistency
        $vatRegistration = strtoupper($vatRegistration);
        if (strpos($vatRegistration, $country) === 0) {
            $vatRegistration = substr($vatRegistration, strlen($country));
        }
        return $vatRegistration;
    }
}
