<?php

namespace modmore\Commerce\Modules\Cart;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use modmore\Commerce\Admin\Widgets\Form\CheckboxField;
use modmore\Commerce\Admin\Widgets\Form\PasswordField;
use modmore\Commerce\Events\Checkout;
use modmore\Commerce\Events\Order;
use modmore\Commerce\Modules\BaseModule;
use modmore\Commerce\Dispatcher\EventDispatcher;

class AutoFillGeoIp extends BaseModule
{
    public function getName()
    {
        return 'commerce.module.autofillgeoip';
    }

    public function getAuthor()
    {
        return 'Mark Hamstra';
    }

    public function getDescription()
    {
        return 'commerce.module.autofillgeoip.description';
    }

    public function initialize(EventDispatcher $dispatcher)
    {
        $dispatcher->addListener(\Commerce::EVENT_CHECKOUT_BEFORE_STEP, array($this, 'processEvent'));
        $dispatcher->addListener(\Commerce::EVENT_ORDER_BEFORE_CALCULATE, array($this, 'processCalculateEvent'));
    }

    public function processEvent(Checkout $event)
    {
        // Try to grab the IP address
        $ip = $this->getClientIp();
        if (!$ip) {
            return;
        }

        // Geolocated it (this grabs from cache if available
        $info = $this->geolocate($ip);
        if (!is_array($info)) {
            return;
        }

        // Make the geolocated info available as placeholders
        $step = $event->getStep();
        $step->setPlaceholder('geolocated', $info);

        // Set the expected address on the order if no address is given yet
        $order = $event->getOrder();
        if (!$order->hasAddress()) {
            if ($this->getConfig('prefill_state', false) && !empty($info['state'])) {
                $order->setExpectedAddress(['state' => $info['state']]);
            }
            if (!empty($info['country'])) {
                $order->setExpectedAddress(['country' => $info['country']]);
            }
        }
    }

    public function processCalculateEvent(Order $event)
    {
        // Try to grab the IP address
        $ip = $this->getClientIp();
        if (!$ip) {
            return;
        }

        // Geolocated it (this grabs from cache if available
        $info = $this->geolocate($ip);
        if (!is_array($info)) {
            return;
        }

        // Set the expected address on the order if no address is given yet
        $order = $event->getOrder();
        if (!$order->hasAddress()) {
            if ($this->getConfig('prefill_state', false) && !empty($info['state'])) {
                $order->setExpectedAddress(['state' => $info['state']]);
            }
            if (!empty($info['country'])) {
                $order->setExpectedAddress(['country' => $info['country']]);
            }
        }
    }

    public function getClientIp()
    {
        $ip = false;
        if (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (isset($_SERVER['HTTP_X_FORWARDED'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED'];
        } elseif (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_FORWARDED_FOR'];
        } elseif (isset($_SERVER['HTTP_FORWARDED'])) {
            $ip = $_SERVER['HTTP_FORWARDED'];
        } elseif (isset($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        }

        $ip = filter_var($ip, FILTER_VALIDATE_IP);

        return $ip;
    }

    /**
     * Returns either false if an error was encountered/no IP was geolocated, or an array with the following keys:
     * - ip
     * - country
     * - state (aka region/province)
     * - lat
     * - long
     *
     * Not all keys may have non-empty values, but all keys are always available.
     *
     * @param $ip
     * @return array|bool
     */
    public function geolocate($ip)
    {
        $cacheKey = md5($ip);

        // Don't geolocate bots or spiders
        if (stripos($_SERVER['HTTP_USER_AGENT'], 'bot') !== false || stripos($_SERVER['HTTP_USER_AGENT'], 'spider') !== false) {
            return false;
        }

        // Check if we have the info cached already
        $cache = $this->adapter->getCacheService('commerce_geolocation');
        $item = $cache->getItem($cacheKey);
        if ($item->isHit()) {
            return $item->get();
        }

        // Look up the approximate location for the user using ipinfo.io
        $url = 'https://ipinfo.io/' . $ip . '/geo';
        if ($token = $this->getConfig('token')) {
            $url .= '?token=' . $token;
        }
        $client = new Client();
        try {
            $res = $client->get($url, [
                'connect_timeout' => 1, // wait at most 1+1 = 2seconds for a response in case ipinfo is down
                'timeout' => 1
            ]);
        } catch (RequestException $e) {
            $request = $e->getRequest();
            $this->adapter->log(1, '[Commerce AutoFillGeoIp] Could not geolocate IP ' . $ip . '; Guzzle returned an exception for request ' . $request->getUri() . ': ' . $e->getMessage());
            return false;
        }

        if ($res->getStatusCode() !== 200) {
            $this->adapter->log(1, '[Commerce AutoFillGeoIp] Could not geolocate IP ' . $ip . '; ipinfo.io returned status code ' . $res->getStatusCode() . ' with body ' . $res->getBody()->getContents());

            return false;
        }

        $body = $res->getBody()->getContents();
        $body = json_decode($body, true);

        $latlong = array_key_exists('loc', $body) ? explode(',', $body['loc']) : false;
        $located = [
            'ip' => array_key_exists('ip', $body) ? $body['ip'] : '',
            'country' => array_key_exists('country', $body) ? $body['country'] : '',
            'state' => array_key_exists('region', $body) ? $body['region'] : '',
            'lat' => is_array($latlong) ? $latlong[0] : '',
            'long' => is_array($latlong) ? $latlong[1] : '',
        ];

        $item->set($located);
        $cache->save($item);

        return $located;
    }

    public function getModuleConfiguration(\comModule $module)
    {
        $fields = [];

        $fields[] = new PasswordField($this->commerce, [
            'name' => 'properties[token]',
            'label' => $this->adapter->lexicon('commerce.module.autofillgeoip.token'),
            'description' => $this->adapter->lexicon('commerce.module.autofillgeoip.token.description'),
            'value' => $module->getProperty('token')
        ]);

        $fields[] = new CheckboxField($this->commerce, [
            'name' => 'properties[prefill_state]',
            'label' => $this->adapter->lexicon('commerce.module.autofillgeoip.prefill_state'),
            'description' => $this->adapter->lexicon('commerce.module.autofillgeoip.prefill_state.description'),
            'value' => (bool)$module->getProperty('prefill_state')
        ]);

        return $fields;
    }
}
