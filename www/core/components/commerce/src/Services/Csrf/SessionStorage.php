<?php

namespace modmore\Commerce\Services\Csrf;

class SessionStorage implements StorageInterface
{
    public function get($key)
    {
        if (array_key_exists('csrf_tokens', $_SESSION) && array_key_exists($key, $_SESSION['csrf_tokens'])) {
            return $_SESSION['csrf_tokens'][$key];
        }
        return false;
    }

    public function set($key, $token)
    {
        if (!array_key_exists('csrf_tokens', $_SESSION)) {
            $_SESSION['csrf_tokens'] = [];
        }

        $_SESSION['csrf_tokens'][$key] = $token;
    }
}
