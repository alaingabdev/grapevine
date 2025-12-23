<?php

namespace modmore\Commerce\Services;

use modmore\Commerce\Services\Csrf\StorageInterface;

class Csrf
{
    /**
     * @var \Commerce
     */
    protected $commerce;
    /**
     * @var \modmore\Commerce\Adapter\AdapterInterface
     */
    protected $adapter;
    /**
     * @var StorageInterface
     */
    protected $storage;

    public function __construct(\Commerce $commerce, StorageInterface $storage)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
        $this->storage = $storage;
    }

    public function get($key)
    {
        $token = $this->storage->get($key);
        if ($token === false) {
            $token = $this->generate($key);
        }

        if ($this->isExpired($token)) {
            $token = $this->generate($key);
        }

        return $token;
    }

    public function generate($key)
    {
        $parts = [];

        // Generation time
        $parts[] = time();

        // User name
        $user = $this->adapter->getUser();
        if ($user) {
            $parts[] = $user->get('id');
        }

        // Random bytes
        $parts[] = bin2hex(openssl_random_pseudo_bytes(64));

        $token = implode('--', $parts);
        $token = base64_encode($token);

        $this->storage->set($key, $token);

        return $token;
    }

    public function check($key, $token)
    {
        $expected = $this->storage->get($key);
        if ($expected !== $token) {
            throw new Csrf\InvalidTokenException();
        }
    }

    private function isExpired($token)
    {
        $token = base64_decode($token);
        $token = explode('--', $token);
        $timestamp = reset($token);

        // Make sure we have a timestamp
        if (!is_numeric($timestamp)) {
            return true;
        }

        // Make sure it's no older than 1 day
        $ttl = 24 * 60 * 60; // tokens valid for 1 day
        if ($timestamp + $ttl < time()) {
            return true;
        }

        // And also isn't in the future
        if ($timestamp > time()) {
            return true;
        }

        return false;
    }
}
