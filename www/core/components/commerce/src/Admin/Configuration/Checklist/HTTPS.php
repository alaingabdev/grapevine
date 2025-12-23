<?php

namespace modmore\Commerce\Admin\Configuration\Checklist;

class HTTPS extends Check
{
    protected $title = 'commerce.checklist.https';

    public function isRequiredForLive()
    {
        return true;
    }

    /**
     * Runs the check. This should update $this->title/message/status appropriately.
     *
     * @return void
     */
    public function run()
    {
        $checkoutResource = $this->adapter->getOption('commerce.checkout_resource', null, $this->adapter->getOption('site_start'));
        $url = $this->adapter->makeResourceUrl($checkoutResource, '', ['step' => 'cart'], 'full');
        if (strpos($url, 'http://') !== false) {
            $this->status = 'warning';
            $this->message = $this->adapter->lexicon('commerce.checklist.https_generated_link_fail', ['resource' => $checkoutResource]);
            $url = str_replace('http://', 'https://', $url);
        }

        // Protocol relative URLs indicate https support - but need to be changed for our curl check.
        if (strpos($url, '//') === 0) {
            $url = 'https://' . substr($url, 2);
        }

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_HEADER, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_TIMEOUT_MS, 1000);
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT_MS, 1000);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($curl, CURLOPT_RANGE, '0-0');
        curl_setopt($curl, CURLOPT_URL, $url);

        curl_exec($curl);
        if ($errNo = curl_errno($curl)) {
            $this->status = 'error';
            $this->message = $this->adapter->lexicon('commerce.checklist.https_curl_fail', [
                'url' => $url,
                'error' => $errNo,
                'message' => curl_error($curl)
            ]);
        } else {
            $ch_info = curl_getinfo($curl);
            $http_code = $ch_info['http_code'];

            if (!in_array($http_code, [200, 302], true)) {
                $this->status = 'error';
                $this->message = $this->adapter->lexicon('commerce.checklist.https_status_fail', [
                    'code' => $http_code,
                    'url' => $url,
                ]);
            }
        }
    }
}
