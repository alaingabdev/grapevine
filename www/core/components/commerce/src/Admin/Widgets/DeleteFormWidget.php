<?php

namespace modmore\Commerce\Admin\Widgets;

use modmore\Commerce\Admin\Widgets\Form\HiddenField;

class DeleteFormWidget extends Widget
{
    protected $classKey;
    /** @var \comSimpleObject */
    protected $record;
    protected $formAction;

    public function generate(array $options = [])
    {
        if (array_key_exists('_handleSubmit', $options) && array_key_exists('_widget', $options) && $options['_widget'] === $this->key) {
            $csrfToken = array_key_exists('csrf_delete_token', $options) ? (string)$options['csrf_delete_token'] : false;
            $this->commerce->csrf->check($this->getCsrfKey(), $csrfToken);

            if ($this->deleteRecord()) {
                $this->afterDelete();
                $generated = $this->commerce->view()->render('admin/widgets/messages/success.twig', ['message' => $this->adapter->lexicon('commerce.object_deleted')]);

                if (
                    !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
                    && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
                ) {
                    if (array_key_exists('_returnData', $options) && $options['_returnData']) {
                        $data = [
                            'html' => $generated,
                            'meta' => $this->getMeta(),
                            'record' => $this->record->toArray(),
                        ];
                        echo json_encode($data);
                    } else {
                        echo $generated;
                    }
                    @session_write_close();
                    exit();
                }

                return $generated;
            }

            return $this->commerce->view()->render('admin/widgets/messages/failure.twig', ['message' => $this->adapter->lexicon('commerce.object_error_deleting')]);
        }

        return $this->generateForm();
    }

    public function generateForm()
    {
        $fields = [];
        $fields[] = new HiddenField($this->commerce, [
            'name' => 'id',
            'value' => $this->record->get('id'),
        ]);
        $fields[] = new HiddenField($this->commerce, [
            'name' => 'csrf_delete_token',
            'value' => $this->commerce->csrf->get($this->getCsrfKey()),
        ]);


        $phs = array_merge($this->getMeta(), [
            'values' => [],
            'fields' => $fields,
            'action' => $this->getFormAction(),
            'record' => $this->record->toArray(),
            'soft_delete' => $this->isSoftDelete(),
        ]);

        return $this->commerce->view()->render('admin/widgets/form-delete.twig', $phs);
    }

    /**
     * @return string
     */
    public function getCsrfKey()
    {
        return 'delete_' . $this->classKey . '_' . $this->record->get('id');
    }

    public function isSoftDelete()
    {
        return method_exists($this->record, 'setRemovable');
    }

    public function setRecord(\comSimpleObject $record)
    {
        $this->record = $record;
    }

    public function setClassKey($key)
    {
        $this->classKey = $key;
    }

    public function setFormAction($url)
    {
        $this->formAction = $url;
    }

    public function getFormAction()
    {
        return $this->formAction;
    }

    public function getTitle()
    {
        if ($title = $this->getOption('title')) {
            $this->title = $title;
        }
        return $this->adapter->lexicon($this->title, $this->record->toArray());
    }

    public function deleteRecord()
    {
        return $this->record->remove();
    }

    public function afterDelete()
    {
    }
}
