<?php

namespace modmore\Commerce\Services;

final class ClassUtility
{
    /**
     * Checks if the provided (fully qualified) class name implements the (fully qualified) interface name.
     *
     * @param string $className
     * @param string $interfaceName
     * @return bool
     */
    public static function implementsInterface($className, $interfaceName)
    {
        $implements = is_string($className) && class_exists($className) ? class_implements($className) : false;
        return $implements !== false && in_array($interfaceName, $implements, true);
    }
}
