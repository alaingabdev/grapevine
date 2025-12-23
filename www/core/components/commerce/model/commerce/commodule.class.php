<?php

use modmore\Commerce\Exceptions\InvalidModuleException;
use modmore\Commerce\Modules\ModuleInterface;

/**
 * Commerce
 *
 * Copyright 2014-2015 by Mark Hamstra <mark@modmore.com>
 *
 * This file is part of Commerce, developed for modmore.
 *
 * It is built to be used with the MODX Revolution CMS.
 *
 * @category commerce
 * @package commerce
 * @author Mark Hamstra <mark@modmore.com>
 * @license See core/components/commerce/docs/license.txt
 * @link https://www.modmore.com/commerce/
 */
class comModule extends comSimpleObject
{
    /**
     * @return ModuleInterface
     * @throws InvalidModuleException
     */
    public function loadModule(): ModuleInterface
    {
        $classPath = $this->get('class_path');
        $classPath = str_replace(['{core_path}', '{base_path}'], [MODX_CORE_PATH, MODX_BASE_PATH], $classPath);
        if (file_exists($classPath)) {
            include_once $classPath;
        }

        $className = $this->get('class_name');
        if (class_exists($this->get('class_name'))) {
            $class = new $className($this->commerce);
            if (!($class instanceof ModuleInterface)) {
                throw new InvalidModuleException('Class ' . $className . ' does not implement the ModuleInterface');
            }
            $class->setConfiguration($this->getProperties());
            return $class;
        }

        throw new InvalidModuleException('Class ' . $className . ' could not be loaded - perhaps not autoloadable or the configured path (' . $classPath . ') is invalid.');
    }
}
