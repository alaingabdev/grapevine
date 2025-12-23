<?php

use modmore\Commerce\Admin\Widgets\Form\DescriptionField;
use modmore\Commerce\Services\Markdown;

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
class comOrderTemplatedEmailMessage extends comOrderEmailMessage
{
    public function send()
    {
        // Grab the twig-wrappd template and save it on the message
        $this->set('content', $this->getWrappedMessageTemplate());
        $this->save();

        // Hand off to the default email message for the actual sending logic
        return parent::send();
    }

    public function getModelFields()
    {
        $fields = parent::getModelFields();

        $contentIdx = null;
        $contentField = null;

        foreach ($fields as $key => $field) {
            if ($field->getName() === 'content') {
                $contentIdx = $key;
                $contentField = $field;
            }
        }

        if ($contentField) {
            $contentField->setDescription($this->adapter->lexicon('commerce.templatedmessage.content_description'));

            // Add info on using markdown
            array_splice($fields, $contentIdx + 1, 0, [
                new DescriptionField($this->commerce, [
                    'raw' => true,
                    'label' => $this->adapter->lexicon('commerce.templatedmessage.markdown'),
                    'description' => $this->adapter->lexicon('commerce.templatedmessage.markdown_tips'),
                ])
            ]);
        }

        return $fields;
    }

    public function getMessageContent()
    {
        if (!$this->get('sent')) {
            $this->set('content', $this->getWrappedMessageTemplate());
        }
        return parent::getMessageContent();
    }

    /**
     * @return mixed|string
     */
    public function getWrappedMessageTemplate()
    {
        $message = Markdown::text($this->get('content'));

        $template = $this->adapter->getOption('commerce.templated_message_template', null, 'emails/message.twig', true);
        return <<<TWIG
{% extends "{$template}" %}
{% block message_content %}{$message}{% endblock %}
{% block subject %}{{ subject }}{% endblock %}
TWIG;
    }
}
