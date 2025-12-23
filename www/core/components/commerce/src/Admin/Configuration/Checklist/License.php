<?php

namespace modmore\Commerce\Admin\Configuration\Checklist;

class License extends Check
{
    protected $title = 'commerce.checklist.license';
    protected $fileName = '.pubkey';
    protected $packageName = 'commerce';

    /**
     * Runs the check. This should update $this->title/message/status appropriately.
     *
     * @return void
     */
    public function run()
    {
        // Get the public key from the .pubkey file contained in the package directory
        $pubKeyFile = $this->commerce->config['core_path'] . $this->fileName;
        $key = file_exists($pubKeyFile) ? file_get_contents($pubKeyFile) : '';
        if (strpos($key, '@@') !== false) {
            $pos = strpos($key, '@@');
            $key = substr($key, $pos + 2);
        }

        $provider = false;
        $c = $this->adapter->newQuery('transport.modTransportPackage');
        $c->where(array(
            'signature:LIKE' => $this->packageName . '-%',
        ));
        $c->sortby('installed', 'DESC');
        $c->limit(1);
        $package = $this->adapter->getObject('transport.modTransportPackage', $c);
        if ($package) {
            $provider = $package->getOne('Provider');
        }
        if (!$provider) {
            $provider = $this->adapter->getObject('transport.modTransportProvider', array(
                'service_url' => 'https://rest.modmore.com/'
            ));
        }
        if ($provider) {
            $provider->xpdo->setOption('contentType', 'default');
            // The params that get sent to the provider for verification
            $params = array(
                'key' => $key,
                'package' => $this->packageName,
                'package_data' => base64_encode($this->getShareData()),
            );
            // Fire it off and see what it gets back from the XML..
            $host = $this->adapter->getOption('http_host');
            $path = "license?key=" . urlencode($key) . "&http_host=" . urlencode($host);
            /** @var \modRestResponse|\Psr\Http\Message\ResponseInterface $response */
            $response = $provider->request($path, 'POST', $params);
            $xml = $response instanceof \modRestResponse
                ? $response->toXml()
                : simplexml_load_string($response->getBody()->getContents());
            $valid = (int)$xml->valid;
            if (!$valid) {
                $this->status = 'error';
                $this->message = 'commerce.checklist.license.invalid';
            } elseif ((int)$xml->is_development === 1) {
                $this->status = 'warning';
                $this->message = 'commerce.checklist.license.development';
            }

            // Update the key if that's requested by the server
            $updatePublicKey = (bool)$xml->update_pubkey;
            if ($updatePublicKey > 0) {
                file_put_contents($pubKeyFile, $this->adapter->getOption('http_host') . '@@' . (string)$xml->pubkey);
            }
            file_put_contents($pubKeyFile . '_c', time());
        } else {
            $this->status = 'error';
            $this->message = 'commerce.checklist.license.invalid';
        }
    }

    protected function getShareData()
    {
        $consent = (int)$this->adapter->getOption('commerce.data_consent');
        return $this->commerce->_getShareData($consent);
    }

    public function isRequiredForLive()
    {
        return true;
    }
}
