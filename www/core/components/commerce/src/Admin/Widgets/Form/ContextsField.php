<?php

namespace modmore\Commerce\Admin\Widgets\Form;

class ContextsField extends SelectMultipleField
{
    public function __construct(\Commerce $commerce, array $options = [])
    {
        parent::__construct($commerce, $options);
        $this->getContexts();
    }

    public function getContexts(): void
    {
        $c = $this->adapter->newQuery('modContext');
        $c->sortby('name', 'ASC');

        foreach ($this->adapter->getIterator('modContext', $c) as $ctx) {
            $this->options[] = [
                'value' => $ctx->get('key'),
                'label' => $ctx->get('name') . ' (' . $ctx->get('key') . ')'
            ];
        }
    }
}
