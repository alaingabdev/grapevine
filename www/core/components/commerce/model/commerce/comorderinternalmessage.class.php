<?php

use modmore\Commerce\Admin\Widgets\Form\HiddenField;
use modmore\Commerce\Admin\Widgets\Form\TextareaField;
use modmore\Commerce\Admin\Widgets\Form\Validation\Length;
use modmore\Commerce\Admin\Widgets\Form\Validation\Required;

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
class comOrderInternalMessage extends comOrderMessage
{
    public function getModelFields()
    {
        $fields = [];

        $user = $this->adapter->getUser();
        $fields[] = new HiddenField($this->commerce, [
            'name' => 'from',
            'value' => $user ? $user->get('username') : ''
        ]);

        $fields[] = new TextareaField($this->commerce, [
            'name' => 'content',
            'label' => $this->adapter->lexicon('commerce.content'),
            'validation' => [
                new Required(),
                new Length(3, 65535),
            ]
        ]);

        return $fields;
    }
}
