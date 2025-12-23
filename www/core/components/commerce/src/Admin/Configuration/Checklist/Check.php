<?php

namespace modmore\Commerce\Admin\Configuration\Checklist;

abstract class Check
{
    protected $title = '';
    protected $message = 'commerce.checklist.success';
    protected $status = 'success';

    /**
     * @var \Commerce
     */
    protected $commerce;
    /**
     * @var \modmore\Commerce\Adapter\AdapterInterface
     */
    protected $adapter;

    /**
     * Runs the check. This should update $this->title/message/status appropriately.
     *
     * @return void
     */
    abstract public function run();

    public function __construct(\Commerce $commerce)
    {
        $this->commerce = $commerce;
        $this->adapter = $commerce->adapter;
    }

    /**
     * The title for the check
     *
     * @return string
     */
    public function getTitle()
    {
        return $this->adapter->lexicon($this->title);
    }

    /**
     * Returns a message to show if it was successful or not.
     *
     * @return string
     */
    public function getMessage()
    {
        return $this->adapter->lexicon($this->message);
    }

    /**
     * Return the status for the check. This should be one of error, warning or success.
     *
     * @return string
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Returns true or false to indicate the check was successful.
     *
     * @return bool
     */
    public function isMet()
    {
        return $this->status === 'success';
    }

    /**
     * Return true or false to indicate if a requirement is critical for launching.
     *
     * @return bool
     */
    public function isRequiredForLive()
    {
        return false;
    }

    public function toArray()
    {
        return [
            'status' => $this->getStatus(),
            'message' => $this->getMessage(),
            'title' => $this->getTitle(),
        ];
    }
}
